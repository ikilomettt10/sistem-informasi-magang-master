<?php

namespace App\Services;

use App\Http\Requests\Pemberkasan\PemberkasanExportRequest;
use App\Models\Dosen;
use App\Models\KelompokMagang;
use App\Models\Mahasiswa;
use App\Models\PeriodeMagang;
use App\Models\ProgramStudi;
use App\Models\SuratIzinProdi;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * Aggregasi data export pemberkasan (PDF/Excel). HTTP thin di PemberkasanExportController.
 */
class PemberkasanExportService
{
    /**
     * @return array{
     *     mahasiswaRows: Collection,
     *     dosenRows: Collection,
     *     rekap: array<string, mixed>,
     *     periodeLabel: string,
     *     filename: string
     * }
     */
    public function buildExportPayload(PemberkasanExportRequest $request): array
    {
        $filters = $this->resolveFilters($request);

        return [
            'mahasiswaRows' => $this->buildMahasiswaRows($filters),
            'dosenRows' => $this->buildDosenRows($filters),
            'rekap' => $this->buildRekap($filters),
            'periodeLabel' => $this->activePeriodeLabel(),
            'filename' => $this->buildFilename($request->validated('tipe')),
        ];
    }

    /**
     * @return array{
     *     id_jurusan: int|null,
     *     id_program_studi: int|null,
     *     prodi_ids: Collection|null,
     *     periode_ids: Collection
     * }
     */
    public function resolveFilters(PemberkasanExportRequest $request): array
    {
        $role = activeRole();
        $idJurusan = $request->validated('id_jurusan');
        $idProdi = $request->validated('id_program_studi');

        if ($role === 'Admin_prodi') {
            $userable = getInfoLogin()->userable;
            abort_unless($userable instanceof Dosen, 403);

            $scopedJurusanId = resolveUserJurusanId();
            if (! $scopedJurusanId) {
                $userable->loadMissing('programStudi');
                $scopedJurusanId = $userable->programStudi?->jurusan_id;
            }
            abort_unless($scopedJurusanId, 403);

            $idJurusan = (int) $scopedJurusanId;
            $idProdi = $request->validated('id_program_studi');

            if ($idProdi) {
                $prodi = ProgramStudi::find($idProdi);
                if (! $prodi || (int) $prodi->jurusan_id !== $idJurusan) {
                    abort(403);
                }
            }
        }

        if ($role === 'Koordinator_Magang' && $idProdi) {
            // koordinator Magang boleh filter prodi mana pun yang ada di sistem
        }

        if ($idProdi && $idJurusan) {
            $prodi = ProgramStudi::find($idProdi);
            if ($prodi && (int) $prodi->jurusan_id !== (int) $idJurusan) {
                $idProdi = null;
            }
        }

        $prodiIds = null;
        if ($idProdi) {
            $prodiIds = collect([(int) $idProdi]);
        } elseif ($idJurusan) {
            $prodiIds = ProgramStudi::query()
                ->where('jurusan_id', $idJurusan)
                ->pluck('id');
        }

        $periodeIds = PeriodeMagang::query()
            ->where('is_active', true)
            ->when($idJurusan, fn (Builder $q) => $q->where('id_jurusan', $idJurusan))
            ->when(
                $prodiIds?->isNotEmpty() && ! $idJurusan,
                function (Builder $q) use ($prodiIds) {
                    $jurusanIds = ProgramStudi::query()
                        ->whereIn('id', $prodiIds)
                        ->pluck('jurusan_id')
                        ->unique()
                        ->filter();
                    $q->whereIn('id_jurusan', $jurusanIds);
                }
            )
            ->pluck('id');

        return [
            'id_jurusan' => $idJurusan ? (int) $idJurusan : null,
            'id_program_studi' => $idProdi ? (int) $idProdi : null,
            'prodi_ids' => $prodiIds,
            'periode_ids' => $periodeIds,
        ];
    }

    public function buildMahasiswaRows(array $filters): Collection
    {
        return $this->mahasiswaQuery($filters)->get()->map(function (Mahasiswa $mahasiswa) {
            $kelompok = $mahasiswa->kelompokMagang;
            $magang = $mahasiswa->magang;

            return [
                'nama' => $mahasiswa->nama_mhs ?? '-',
                'nim' => $mahasiswa->nim ?? '-',
                'kelas' => $mahasiswa->kelas ?? '-',
                'telp' => $mahasiswa->telp ?? '-',
                'email' => $mahasiswa->email ?? '-',
                'jurusan' => $mahasiswa->programStudi?->jurusan?->nama ?? '-',
                'prodi' => $mahasiswa->programStudi?->nama ?? '-',
                'peran' => $kelompok
                    ? kelompokMagangKeanggotaanLabel((int) $mahasiswa->id, $kelompok, $mahasiswa)
                    : '-',
                'perusahaan' => $kelompok?->perusahaan?->nama_perusahaan ?? '-',
                'tahap_1' => ($kelompok?->status_pemberkasan_pendaftaran ?? '') === 'disetujui',
                'tahap_2' => ($kelompok?->status_pemberkasan_tahap_2 ?? '') === KelompokMagang::PEMBERKASAN_TAHAP_2_DISETUJUI,
                'pemberkasan_akhir' => (bool) $magang?->isPemberkasanAkhirTerverifikasi(),
                'selesai_magang' => (bool) $magang?->isSelesaiMagang(),
            ];
        });
    }

    public function buildDosenRows(array $filters): Collection
    {
        $kelompokQuery = KelompokMagang::query()
            ->with(['dosen', 'perusahaan', 'mahasiswas'])
            ->whereNotNull('id_dosen')
            ->whereNotNull('id_perusahaan')
            ->when(
                $filters['periode_ids'] instanceof Collection && $filters['periode_ids']->isNotEmpty(),
                fn (Builder $q) => $q->whereIn('id_periode_magang', $filters['periode_ids'])
            )
            ->when(
                $filters['prodi_ids'] instanceof Collection && $filters['prodi_ids']->isNotEmpty(),
                fn (Builder $q) => $q->whereHas(
                    'mahasiswas',
                    fn (Builder $inner) => $inner->whereIn('id_program_studi', $filters['prodi_ids'])
                )
            );

        $rows = collect();

        $kelompokQuery->get()
            ->groupBy(fn (KelompokMagang $kelompok) => $kelompok->id_dosen.'-'.$kelompok->id_perusahaan)
            ->each(function (Collection $items) use (&$rows) {
                /** @var KelompokMagang $first */
                $first = $items->first();
                $dosen = $first->dosen;
                if (! $dosen) {
                    return;
                }

                $mahasiswaCount = $items->sum(fn (KelompokMagang $kelompok) => $kelompok->mahasiswas->count());

                $rows->push([
                    'nama_dosen' => $dosen->nama_dosen ?? '-',
                    'jenis_nomor' => $this->jenisNomorLabel($dosen->jenis_nomor),
                    'nomor' => $dosen->nip ?? '-',
                    'jumlah_mahasiswa' => $mahasiswaCount,
                    'perusahaan' => $first->perusahaan?->nama_perusahaan ?? '-',
                ]);
            });

        return $rows->sortBy('nama_dosen')->values();
    }

    /**
     * @return array<string, mixed>
     */
    public function buildRekap(array $filters): array
    {
        $prodiIds = $filters['prodi_ids'] instanceof Collection ? $filters['prodi_ids'] : null;
        $periodeIds = $filters['periode_ids'] instanceof Collection
            ? $filters['periode_ids']
            : collect();

        $kelompokBase = KelompokMagang::query()
            ->when(
                $periodeIds->isNotEmpty(),
                fn (Builder $q) => $q->whereIn('id_periode_magang', $periodeIds)
            )
            ->when(
                $prodiIds?->isNotEmpty(),
                fn (Builder $q) => $q->whereHas(
                    'mahasiswas',
                    fn (Builder $inner) => $inner->whereIn('id_program_studi', $prodiIds)
                )
            );

        $totalPengajuan = (clone $kelompokBase)
            ->where(function (Builder $q) {
                $q->whereIn('status', ['pengajuan', 'berjalan', 'selesai'])
                    ->orWhereIn('status_pendaftaran_magang', ['menunggu_persetujuan', 'disetujui', 'ditolak']);
            })
            ->count();

        $kelompokAktif = (clone $kelompokBase)
            ->whereIn('status', ['pengajuan', 'berjalan'])
            ->count();

        $totalMahasiswa = Mahasiswa::query()
            ->when(
                $prodiIds?->isNotEmpty(),
                fn (Builder $q) => $q->whereIn('id_program_studi', $prodiIds)
            )
            ->count();

        $kelompokDenganDosen = (clone $kelompokBase)->whereNotNull('id_dosen');
        $totalDistribusiDosen = (clone $kelompokDenganDosen)->count();
        $kelompokSudahDosen = $totalDistribusiDosen;
        $kelompokBelumDosen = (clone $kelompokBase)->whereNull('id_dosen')->count();

        $totalDosenAktif = (clone $kelompokDenganDosen)
            ->get()
            ->pluck('id_dosen')
            ->unique()
            ->filter()
            ->count();

        $skSudah = SuratIzinProdi::query()
            ->when(
                $prodiIds?->isNotEmpty(),
                fn (Builder $q) => $q->whereIn('id_program_studi', $prodiIds)
            )
            ->when(
                $filters['id_jurusan'],
                fn (Builder $q) => $q->whereHas(
                    'programStudi',
                    fn (Builder $inner) => $inner->where('jurusan_id', $filters['id_jurusan'])
                )
            )
            ->count();

        $skBelum = (clone $kelompokBase)
            ->where('status', 'pengajuan')
            ->where('status_pendaftaran_magang', 'disetujui')
            ->where('status_pemberkasan_pendaftaran', 'disetujui')
            ->whereStatusPemberkasanTahap2(KelompokMagang::PEMBERKASAN_TAHAP_2_DISETUJUI)
            ->whereDoesntHave('suratIzinProdi')
            ->count();

        return [
            'total_pengajuan' => $totalPengajuan,
            'total_kelompok_aktif' => $kelompokAktif,
            'total_mahasiswa' => $totalMahasiswa,
            'total_dosen_aktif' => $totalDosenAktif,
            'total_distribusi_dosen' => $totalDistribusiDosen,
            'kelompok_belum_dosen' => $kelompokBelumDosen,
            'kelompok_sudah_dosen' => $kelompokSudahDosen,
            'sk_belum_terbit' => $skBelum,
            'sk_sudah_terbit' => $skSudah,
            'terakhir_diperbarui' => now()->format('d/m/Y'),
        ];
    }

    public function activePeriodeLabel(): string
    {
        $periode = PeriodeMagang::query()
            ->where('is_active', true)
            ->orderByDesc('id')
            ->first();

        if (! $periode) {
            return 'Semua';
        }

        return $periode->tahun_akademik ?: $periode->label;
    }

    public function buildFilename(string $tipe): string
    {
        $label = Str::of($this->activePeriodeLabel())
            ->replace('/', '-')
            ->replace(' ', '-')
            ->trim('-')
            ->toString();

        $ext = $tipe === 'pdf' ? 'pdf' : 'xlsx';

        return 'Pemberkasan-Magang-'.$label.'.'.$ext;
    }

    protected function mahasiswaQuery(array $filters): Builder
    {
        return Mahasiswa::query()
            ->with([
                'programStudi.jurusan',
                'kelompokMagang.perusahaan',
                'kelompokMagang.dosen',
                'magang.pemberkasans',
            ])
            ->when(
                $filters['prodi_ids'] instanceof Collection && $filters['prodi_ids']->isNotEmpty(),
                fn (Builder $q) => $q->whereIn('id_program_studi', $filters['prodi_ids'])
            )
            ->orderBy('nama_mhs');
    }

    protected function jenisNomorLabel(?string $jenis): string
    {
        return match ($jenis) {
            Dosen::JENIS_NOMOR_NIPPPK => 'NIPPPK',
            Dosen::JENIS_NOMOR_NIK => 'NIK',
            default => 'NIP',
        };
    }
}
