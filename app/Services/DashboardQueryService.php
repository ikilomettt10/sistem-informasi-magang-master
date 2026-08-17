<?php

namespace App\Services;

use App\Models\Dosen;
use App\Models\KelompokMagang;
use App\Models\Mahasiswa;
use App\Models\PeriodeMagang;
use App\Models\ProgramStudi;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class DashboardQueryService
{
    public function activePeriodeIds(?int $jurusanId = null): Collection
    {
        return PeriodeMagang::query()
            ->where('is_active', true)
            ->when($jurusanId, fn (Builder $q) => $q->where('id_jurusan', $jurusanId))
            ->pluck('id');
    }

    public function resolvePeriodeFilterMeta(Request $request, ?int $jurusanId = null): array
    {
        $key = (string) $request->query('periode', '');

        if ($key !== '' && str_contains($key, '|')) {
            [$semester, $tahun] = explode('|', $key, 2);
            $exists = PeriodeMagang::query()
                ->where('semester', $semester)
                ->where('tahun_akademik', $tahun)
                ->when($jurusanId, fn (Builder $q) => $q->where('id_jurusan', $jurusanId))
                ->exists();

            if ($exists) {
                return [
                    'key' => $semester.'|'.$tahun,
                    'semester' => $semester,
                    'tahun_akademik' => $tahun,
                    'label' => trim($semester.' '.$tahun),
                ];
            }
        }

        $active = PeriodeMagang::query()
            ->where('is_active', true)
            ->when($jurusanId, fn (Builder $q) => $q->where('id_jurusan', $jurusanId))
            ->orderByDesc('id')
            ->first();

        if ($active) {
            return [
                'key' => $active->semester.'|'.$active->tahun_akademik,
                'semester' => $active->semester,
                'tahun_akademik' => $active->tahun_akademik,
                'label' => $active->label,
            ];
        }

        $fallback = PeriodeMagang::query()
            ->when($jurusanId, fn (Builder $q) => $q->where('id_jurusan', $jurusanId))
            ->orderByDesc('id')
            ->first();

        if ($fallback) {
            return [
                'key' => $fallback->semester.'|'.$fallback->tahun_akademik,
                'semester' => $fallback->semester,
                'tahun_akademik' => $fallback->tahun_akademik,
                'label' => $fallback->label,
            ];
        }

        return [
            'key' => '',
            'semester' => null,
            'tahun_akademik' => null,
            'label' => '-',
        ];
    }

    public function resolvePeriodeIdsFromRequest(Request $request, ?int $jurusanId = null): Collection
    {
        $meta = $this->resolvePeriodeFilterMeta($request, $jurusanId);

        if (! $meta['semester'] || ! $meta['tahun_akademik']) {
            return collect();
        }

        return PeriodeMagang::query()
            ->where('semester', $meta['semester'])
            ->where('tahun_akademik', $meta['tahun_akademik'])
            ->when($jurusanId, fn (Builder $q) => $q->where('id_jurusan', $jurusanId))
            ->pluck('id');
    }

    public function periodeOptionsForScope(?int $jurusanId = null): Collection
    {
        return PeriodeMagang::query()
            ->when($jurusanId, fn (Builder $q) => $q->where('id_jurusan', $jurusanId))
            ->orderByDesc('tahun_akademik')
            ->orderByDesc('id')
            ->get()
            ->unique(fn (PeriodeMagang $item) => $item->semester.'|'.$item->tahun_akademik)
            ->values()
            ->map(fn (PeriodeMagang $item) => [
                'key' => $item->semester.'|'.$item->tahun_akademik,
                'label' => $item->label,
                'is_active' => (bool) $item->is_active,
            ]);
    }

    public function countMahasiswaScoped(
        ?Collection $prodiIds = null,
        ?string $tahunAkademik = null
    ): int {
        return Mahasiswa::query()
            ->when(
                $prodiIds?->isNotEmpty(),
                fn (Builder $q) => $q->whereIn('id_program_studi', $prodiIds)
            )
            ->when($tahunAkademik, fn (Builder $q) => $q->where('tahun_akademik', $tahunAkademik))
            ->count();
    }

    public function countKelompokAktif(Collection $periodeIds, ?Collection $prodiIds = null): int
    {
        if ($periodeIds->isEmpty()) {
            return 0;
        }

        return KelompokMagang::query()
            ->whereIn('status', ['pengajuan', 'berjalan'])
            ->whereIn('id_periode_magang', $periodeIds)
            ->when(
                $prodiIds?->isNotEmpty(),
                fn (Builder $q) => $q->whereHas(
                    'mahasiswas',
                    fn (Builder $inner) => $inner->whereIn('id_program_studi', $prodiIds)
                )
            )
            ->count();
    }

    public function countMahasiswaSudahMendaftar(
        Collection $periodeIds,
        ?Collection $prodiIds = null,
        ?string $tahunAkademik = null
    ): int {
        if ($periodeIds->isEmpty()) {
            return 0;
        }

        return Mahasiswa::query()
            ->whereNotNull('id_kelompok_magang')
            ->when(
                $prodiIds?->isNotEmpty(),
                fn (Builder $q) => $q->whereIn('id_program_studi', $prodiIds)
            )
            ->when($tahunAkademik, fn (Builder $q) => $q->where('tahun_akademik', $tahunAkademik))
            ->whereHas('kelompokMagang', function (Builder $query) use ($periodeIds) {
                $query->whereIn('id_periode_magang', $periodeIds);
            })
            ->count();
    }

    public function countMahasiswaByKelompokQuery(
        Collection $periodeIds,
        callable $constrain,
        ?Collection $prodiIds = null,
        ?string $tahunAkademik = null
    ): int {
        if ($periodeIds->isEmpty()) {
            return 0;
        }

        return Mahasiswa::query()
            ->whereNotNull('id_kelompok_magang')
            ->when(
                $prodiIds?->isNotEmpty(),
                fn (Builder $q) => $q->whereIn('id_program_studi', $prodiIds)
            )
            ->when($tahunAkademik, fn (Builder $q) => $q->where('tahun_akademik', $tahunAkademik))
            ->whereHas('kelompokMagang', function (Builder $query) use ($periodeIds, $constrain) {
                $query->whereIn('status', ['pengajuan', 'berjalan'])
                    ->whereIn('id_periode_magang', $periodeIds);
                $constrain($query);
            })
            ->count();
    }

    public function countMahasiswaMagang(
        Collection $periodeIds,
        ?Collection $prodiIds = null,
        ?string $tahunAkademik = null
    ): int {
        $today = now()->toDateString();

        return $this->countMahasiswaByKelompokQuery(
            $periodeIds,
            function (Builder $q) use ($today) {
                $q->whereNotNull('mulai_magang')
                    ->where('mulai_magang', '<=', $today)
                    ->where(function (Builder $inner) use ($today) {
                        $inner->whereNull('akhir_magang')
                            ->orWhere('akhir_magang', '>=', $today);
                    });
            },
            $prodiIds,
            $tahunAkademik
        );
    }

    public function countMahasiswaSelesaiPemberkasanAkhir(
        Collection $periodeIds,
        ?Collection $prodiIds = null,
        ?string $tahunAkademik = null
    ): int {
        if ($periodeIds->isEmpty()) {
            return 0;
        }

        return Mahasiswa::query()
            ->when(
                $prodiIds?->isNotEmpty(),
                fn (Builder $q) => $q->whereIn('id_program_studi', $prodiIds)
            )
            ->when($tahunAkademik, fn (Builder $q) => $q->where('tahun_akademik', $tahunAkademik))
            ->whereHas('magang', function (Builder $q) use ($periodeIds) {
                $q->whereIn('id_periode_magang', $periodeIds)
                    ->where('status_pemberkasan_akhir', 'disetujui');
            })
            ->count();
    }

    public function countMahasiswaSelesaiMagang(
        Collection $periodeIds,
        ?Collection $prodiIds = null,
        ?string $tahunAkademik = null
    ): int {
        if ($periodeIds->isEmpty()) {
            return 0;
        }

        return Mahasiswa::query()
            ->when(
                $prodiIds?->isNotEmpty(),
                fn (Builder $q) => $q->whereIn('id_program_studi', $prodiIds)
            )
            ->when($tahunAkademik, fn (Builder $q) => $q->where('tahun_akademik', $tahunAkademik))
            ->whereHas('magang', function (Builder $q) use ($periodeIds) {
                $q->whereIn('id_periode_magang', $periodeIds)
                    ->where(function (Builder $inner) {
                        $inner->where('is_completed', true)
                            ->orWhere('status_pemberkasan_akhir', 'disetujui');
                    });
            })
            ->count();
    }

    /**
     * @return array{prodi_ids: Collection|null, jurusan_id: int|null}
     */
    public function resolveChartScope(): array
    {
        return match (session('switchRoles')) {
            'Koordinator_Magang' => [
                'prodi_ids' => ($jurusanId = $this->resolveUserJurusanId())
                    ? ProgramStudi::query()->where('jurusan_id', $jurusanId)->pluck('id')
                    : collect(),
                'jurusan_id' => $this->resolveUserJurusanId(),
            ],
            'Koordinator_Prodi' => [
                'prodi_ids' => ($id = $this->resolveUserProdiId()) ? collect([$id]) : null,
                'jurusan_id' => $this->resolveUserJurusanId(),
            ],
            'Admin_prodi', 'Koordinator_Jurusan' => [
                'prodi_ids' => ($jurusanId = $this->resolveUserJurusanId())
                    ? ProgramStudi::query()->where('jurusan_id', $jurusanId)->pluck('id')
                    : null,
                'jurusan_id' => $this->resolveUserJurusanId(),
            ],
            default => [
                'prodi_ids' => null,
                'jurusan_id' => null,
            ],
        };
    }

    public function programStudiForChart(?Collection $prodiIds): Collection
    {
        return ProgramStudi::query()
            ->orderBy('nama')
            ->when(
                $prodiIds?->isNotEmpty(),
                fn (Builder $q) => $q->whereIn('id', $prodiIds)
            )
            ->get();
    }

    public function resolveUserProdiId(): ?int
    {
        return resolveUserProdiId(getInfoLogin());
    }

    public function resolveUserJurusanId(): ?int
    {
        return resolveUserJurusanId(getInfoLogin());
    }

    public function resolveUserProdiName(): ?string
    {
        $userable = getInfoLogin()->userable;
        if (! $userable instanceof Dosen) {
            return null;
        }

        $userable->loadMissing('programStudi');

        return $userable->programStudi?->nama;
    }

    public function resolveUserJurusanName(): ?string
    {
        $userable = getInfoLogin()->userable;
        if (! $userable instanceof Dosen) {
            return null;
        }

        $userable->loadMissing(['jurusan', 'programStudi.jurusan']);

        return $userable->jurusan?->nama
            ?? $userable->programStudi?->jurusan?->nama;
    }
}
