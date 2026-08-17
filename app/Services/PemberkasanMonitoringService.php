<?php

namespace App\Services;

use App\Models\Dosen;
use App\Models\JenisDokumen;
use App\Models\KelompokMagang;
use App\Models\Mahasiswa;
use App\Models\PeriodeMagang;
use App\Models\ProgramStudi;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class PemberkasanMonitoringService
{
    public function __construct(private PemberkasanService $pemberkasanService)
    {
    }

    /**
     * @param  array{periode?: string, status?: string, program_studi?: string}  $filters
     * @return array{
     *     kelompokList: Collection,
     *     periodeOptions: Collection,
     *     prodiOptions: Collection,
     *     isKoordinatorProdi: bool
     * }
     */
    public function listForIndex(array $filters): array
    {
        abort_unless(in_array(activeRole(), ['Koordinator_Prodi', 'Koordinator_Jurusan'], true), 403);

        $scope = $this->resolveScope();
        $query = KelompokMagang::query()
            ->with(['mahasiswaKetua', 'mahasiswas', 'periodeMagang', 'perusahaan'])
            ->withCount('mahasiswas')
            ->when(
                $scope['prodi_ids']?->isNotEmpty(),
                fn (Builder $q) => $q->whereHas(
                    'mahasiswas',
                    fn (Builder $inner) => $inner->whereIn('id_program_studi', $scope['prodi_ids'])
                )
            );

        $filterPeriode = $filters['periode'] ?? null;
        if (filled($filterPeriode) && $filterPeriode !== 'semua') {
            $query->where('id_periode_magang', $filterPeriode);
        }

        $filterStatus = $filters['status'] ?? null;
        if (filled($filterStatus) && $filterStatus !== 'semua') {
            $query->where('status', $filterStatus);
        }

        $filterProdi = $filters['program_studi'] ?? null;
        if (filled($filterProdi) && $filterProdi !== 'semua') {
            $prodiId = (int) $filterProdi;
            if ($scope['prodi_ids'] && ! $scope['prodi_ids']->contains($prodiId)) {
                abort(403);
            }

            $query->whereHas(
                'mahasiswas',
                fn (Builder $inner) => $inner->where('id_program_studi', $prodiId)
            );
        }

        $kelompokList = $query
            ->orderBy('nama_kelompok')
            ->get();

        $kelompokList->each(function (KelompokMagang $kelompok) {
            $kelompok->syncStatusSelesai();
            $kelompok->refresh();
        });

        $periodeOptions = PeriodeMagang::query()
            ->with('jurusan')
            ->when(
                $scope['jurusan_id'],
                fn (Builder $q) => $q->where('id_jurusan', $scope['jurusan_id'])
            )
            ->orderByDesc('is_active')
            ->orderByDesc('id')
            ->get();

        $prodiOptions = $scope['prodi_ids']?->isNotEmpty()
            ? ProgramStudi::query()->whereIn('id', $scope['prodi_ids'])->orderBy('nama')->get()
            : collect();

        return [
            'kelompokList' => $kelompokList,
            'periodeOptions' => $periodeOptions,
            'prodiOptions' => $prodiOptions,
            'isKoordinatorProdi' => activeRole() === 'Koordinator_Prodi',
        ];
    }

    /**
     * @return array{kelompok: KelompokMagang, anggotaSections: Collection}
     */
    public function detailForShow(KelompokMagang $kelompokMagang): array
    {
        abort_unless(in_array(activeRole(), ['Koordinator_Prodi', 'Koordinator_Jurusan'], true), 403);
        $this->assertKelompokInScope($kelompokMagang);

        $kelompokMagang->syncStatusSelesai();
        $kelompokMagang->refresh();

        $kelompokMagang->load([
            'mahasiswaKetua',
            'mahasiswas.programStudi.jurusan',
            'mahasiswas.magang.pemberkasans.jenisDokumen',
            'perusahaan.pembimbingLapang',
            'dosen',
            'pembimbingLapang',
            'periodeMagang',
        ]);

        $anggotaSections = $kelompokMagang->mahasiswas
            ->sortBy(fn (Mahasiswa $m) => (int) $m->id === (int) $kelompokMagang->id_mahasiswa_ketua ? 0 : 1)
            ->values()
            ->map(function (Mahasiswa $mahasiswa) use ($kelompokMagang) {
                $magang = $mahasiswa->magang;
                $doc = $this->pemberkasanService->buildDokumenList($magang);
                $docAkhir = JenisDokumen::dokumenAkhirQuery()
                    ->when(
                        $magang?->id,
                        fn ($query) => $query->with([
                            'pemberkasans' => fn ($relation) => $relation->where('id_magang', $magang->id),
                        ])
                    )
                    ->get();

                return [
                    'mahasiswa' => $mahasiswa,
                    'nama' => $mahasiswa->nama_mhs,
                    'jabatan' => kelompokMagangKeanggotaanLabel((int) $mahasiswa->id, $kelompokMagang, $kelompokMagang->mahasiswaKetua),
                    'magang' => $magang,
                    'doc' => $doc,
                    'docAkhir' => $docAkhir,
                    'akhirContext' => [
                        'diajukan' => filled($magang?->diajukan_pemberkasan_akhir_at),
                        'window_aktif' => false,
                        'can_ajukan' => false,
                        'can_upload_any' => false,
                        'can_verifikasi' => false,
                        'has_revisi' => (bool) $magang?->pemberkasans?->contains(fn ($item) => $item->isRevisiAkhir()),
                        'uploaded' => 0,
                        'total' => 0,
                    ],
                ];
            });

        return [
            'kelompok' => $kelompokMagang,
            'anggotaSections' => $anggotaSections,
        ];
    }

    /**
     * @return array{prodi_ids: Collection, jurusan_id: mixed}
     */
    public function resolveScope(): array
    {
        $userable = getInfoLogin()?->userable;
        abort_unless($userable instanceof Dosen, 403);

        $userable->loadMissing('programStudi');

        if (activeRole() === 'Koordinator_Prodi') {
            $prodiId = $userable->id_program_studi;

            return [
                'prodi_ids' => $prodiId ? collect([(int) $prodiId]) : collect(),
                'jurusan_id' => $userable->programStudi?->jurusan_id,
            ];
        }

        $jurusanId = $userable->programStudi?->jurusan_id;

        return [
            'prodi_ids' => $jurusanId
                ? ProgramStudi::query()->where('jurusan_id', $jurusanId)->pluck('id')
                : collect(),
            'jurusan_id' => $jurusanId,
        ];
    }

    public function assertKelompokInScope(KelompokMagang $kelompokMagang): void
    {
        $scope = $this->resolveScope();
        if ($scope['prodi_ids']->isEmpty()) {
            abort(403);
        }

        $inScope = $kelompokMagang->mahasiswas()
            ->whereIn('id_program_studi', $scope['prodi_ids'])
            ->exists();

        abort_unless($inScope, 403);
    }
}
