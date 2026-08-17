<?php

namespace App\Services;

use App\Models\Dosen;
use App\Models\KelompokMagang;
use App\Models\KuotaDosen;
use App\Models\Mahasiswa;
use App\Models\PeriodeMagang;
use App\Models\ProgramStudi;
use Illuminate\Support\Collection;
use RuntimeException;

class PlottingDospemService
{
    public function __construct(
        protected KelompokMagangService $kelompokMagangService,
    ) {}
    public const TAB_BELUM_TERPLOT = 'belum_terplot';

    public const TAB_SUDAH_TERPLOT = 'sudah_terplot';

    /**
     * @param  array{status?: string, program_studi?: string, periode?: string}  $filters
     * @return array{
     *     status: string,
     *     filterProdi: string,
     *     filterPeriode: string,
     *     kelompokList: Collection,
     *     prodi: Collection,
     *     periode: Collection
     * }
     */
    public function listForIndex(array $filters): array
    {
        $status = $filters['status'] ?? self::TAB_BELUM_TERPLOT;
        if (! in_array($status, [self::TAB_BELUM_TERPLOT, self::TAB_SUDAH_TERPLOT], true)) {
            $status = self::TAB_BELUM_TERPLOT;
        }

        $filterProdi = $filters['program_studi'] ?? 'semua';
        $filterPeriode = $filters['periode'] ?? 'semua';

        $query = KelompokMagang::with([
            'perusahaan',
            'mahasiswas.programStudi',
            'mahasiswaKetua.programStudi',
            'dosen',
            'periodeMagang',
        ])
            ->whereIn('status', ['pengajuan', 'berjalan'])
            ->where('status_pendaftaran_magang', KelompokMagang::STATUS_DISETUJUI)
            ->where('status_pemberkasan_pendaftaran', KelompokMagang::PEMBERKASAN_DISETUJUI)
            ->whereStatusPemberkasanTahap2(KelompokMagang::PEMBERKASAN_TAHAP_2_DISETUJUI);

        if (isActiveRole('Koordinator_Magang')) {
            $jurusanId = resolveUserJurusanId();
            abort_unless($jurusanId, 403, 'Akun Koordinator Magang belum tertaut ke data dosen/jurusan.');
            $query->whereHas('mahasiswas.programStudi', fn ($q) => $q->where('jurusan_id', $jurusanId));
        } elseif ($filterProdi !== 'semua' && $filterProdi) {
            $query->whereHas('mahasiswas', fn ($q) => $q->where('id_program_studi', $filterProdi));
        }

        if ($filterPeriode !== 'semua' && $filterPeriode) {
            $query->where('id_periode_magang', $filterPeriode);
        }

        if ($status === self::TAB_BELUM_TERPLOT) {
            $query->whereNull('id_dosen');
        } else {
            $query->whereNotNull('id_dosen');
        }

        $periodeQuery = PeriodeMagang::with('jurusan')->where('is_active', true);
        $prodiQuery = ProgramStudi::query()->orderBy('nama');

        if (isActiveRole('Koordinator_Magang')) {
            $jurusanId = resolveUserJurusanId();
            if ($jurusanId) {
                $periodeQuery->where('id_jurusan', $jurusanId);
                $prodiQuery->where('jurusan_id', $jurusanId);
            }
        }

        return [
            'status' => $status,
            'filterProdi' => $filterProdi,
            'filterPeriode' => $filterPeriode,
            'kelompokList' => $query->latest()->get(),
            'prodi' => $prodiQuery->get(),
            'periode' => $periodeQuery->get(),
        ];
    }

    public function isEligibleForPlotting(KelompokMagang $kelompok): bool
    {
        return $kelompok->status_pendaftaran_magang === KelompokMagang::STATUS_DISETUJUI
            && ($kelompok->status_pemberkasan_pendaftaran ?? null) === KelompokMagang::PEMBERKASAN_DISETUJUI
            && ($kelompok->status_pemberkasan_tahap_2 ?? null) === KelompokMagang::PEMBERKASAN_TAHAP_2_DISETUJUI
            && in_array($kelompok->status, ['pengajuan', 'berjalan'], true);
    }

    public function countBelumTerplot(?int $jurusanId = null): int
    {
        return KelompokMagang::query()
            ->whereIn('status', ['pengajuan', 'berjalan'])
            ->where('status_pendaftaran_magang', KelompokMagang::STATUS_DISETUJUI)
            ->where('status_pemberkasan_pendaftaran', KelompokMagang::PEMBERKASAN_DISETUJUI)
            ->whereStatusPemberkasanTahap2(KelompokMagang::PEMBERKASAN_TAHAP_2_DISETUJUI)
            ->whereNull('id_dosen')
            ->when(
                $jurusanId,
                fn ($q) => $q->whereHas(
                    'mahasiswas.programStudi',
                    fn ($sq) => $sq->where('jurusan_id', $jurusanId)
                )
            )
            ->count();
    }

    public function belongsToKoordinatorJurusan(KelompokMagang $kelompok, int $jurusanId): bool
    {
        return $kelompok->mahasiswas()
            ->whereHas('programStudi', fn ($q) => $q->where('jurusan_id', $jurusanId))
            ->exists();
    }

    public function canPlotDosenPembimbing(KelompokMagang $kelompok): bool
    {
        return $this->isEligibleForPlotting($kelompok) && $kelompok->id_dosen === null;
    }

    public function canEditPlottingDosen(KelompokMagang $kelompok): bool
    {
        return $this->isEligibleForPlotting($kelompok) && $kelompok->id_dosen !== null;
    }

    public function canAssignDosenPembimbing(KelompokMagang $kelompok): bool
    {
        return $this->canPlotDosenPembimbing($kelompok) || $this->canEditPlottingDosen($kelompok);
    }

    public function canPublikasikanPlotting(KelompokMagang $kelompok): bool
    {
        return $this->isEligibleForPlotting($kelompok)
            && $kelompok->id_dosen !== null
            && $kelompok->plotting_dipublikasikan_pada === null;
    }

    public function resolveProgramStudiKelompok(KelompokMagang $kelompok): ?ProgramStudi
    {
        $kelompok->loadMissing(['mahasiswaKetua.programStudi', 'mahasiswas.programStudi']);

        return $kelompok->mahasiswaKetua?->programStudi
            ?? $kelompok->mahasiswas->first()?->programStudi;
    }

    public function countKuotaDosenTerpakai(int $idDosen, int $idPeriodeMagang, ?int $exceptKelompokId = null): int
    {
        return Mahasiswa::query()
            ->whereHas('kelompokMagang', function ($query) use ($idDosen, $idPeriodeMagang, $exceptKelompokId) {
                $query->where('id_dosen', $idDosen)
                    ->where('id_periode_magang', $idPeriodeMagang)
                    ->whereIn('status', ['pengajuan', 'berjalan'])
                    ->when(
                        $exceptKelompokId,
                        fn ($q) => $q->where('kelompok_magangs.id', '!=', $exceptKelompokId)
                    );
            })
            ->count();
    }

    /**
     * @return array<int, array{id: int, nama: string, total: int, terpakai: int, sisa: int}>
     */
    public function buildOpsiDosenPembimbing(KelompokMagang $kelompok): array
    {
        $periodeId = $kelompok->id_periode_magang;

        if (! $periodeId) {
            return [];
        }

        return KuotaDosen::query()
            ->with('dosen')
            ->where('id_periode_magang', $periodeId)
            ->where('jumlah_kuota', '>', 0)
            ->get()
            ->map(function (KuotaDosen $kuota) use ($periodeId, $kelompok) {
                $total = (int) $kuota->jumlah_kuota;
                $terpakai = $this->countKuotaDosenTerpakai(
                    (int) $kuota->id_dosen,
                    (int) $periodeId,
                    (int) $kelompok->id
                );
                $sisa = max(0, $total - $terpakai);

                return [
                    'id' => (int) $kuota->id_dosen,
                    'nama' => $kuota->dosen?->nama_dosen ?? 'Dosen #'.$kuota->id_dosen,
                    'total' => $total,
                    'terpakai' => $terpakai,
                    'sisa' => $sisa,
                ];
            })
            ->sortBy('nama')
            ->values()
            ->all();
    }

    public function processPlottingDosenPembimbing(KelompokMagang $kelompok, int $idDosen): void
    {
        if (! $this->canAssignDosenPembimbing($kelompok)) {
            throw new RuntimeException('Plotting dosen pembimbing tidak dapat dilakukan pada tahap ini.');
        }

        $kuota = KuotaDosen::query()
            ->where('id_dosen', $idDosen)
            ->where('id_periode_magang', $kelompok->id_periode_magang)
            ->first();

        if (! $kuota) {
            throw new RuntimeException('Dosen belum memiliki kuota pada periode ini.');
        }

        $jumlahAnggota = $this->kelompokMagangService->countAnggotaAktif($kelompok);
        if ($jumlahAnggota < 1) {
            throw new RuntimeException('Kelompok belum memiliki anggota.');
        }

        $sisa = (int) $kuota->jumlah_kuota
            - $this->countKuotaDosenTerpakai(
                (int) $idDosen,
                (int) $kelompok->id_periode_magang,
                (int) $kelompok->id
            );

        if ($sisa < $jumlahAnggota) {
            throw new RuntimeException(
                "Sisa kuota dosen tidak mencukupi. Dibutuhkan {$jumlahAnggota}, sisa {$sisa}."
            );
        }

        if (! Dosen::whereKey($idDosen)->exists()) {
            throw new RuntimeException('Dosen pembimbing tidak ditemukan.');
        }

        $kelompok->update([
            'id_dosen' => $idDosen,
            // Opsi A: ganti dosen setelah publish → reset publikasi
            'plotting_dipublikasikan_pada' => null,
        ]);
    }

    public function processPublikasiPlottingDosen(KelompokMagang $kelompok): void
    {
        if (! $this->canPublikasikanPlotting($kelompok)) {
            throw new RuntimeException('Publikasi plotting tidak dapat dilakukan pada tahap ini.');
        }

        $kelompok->update([
            'plotting_dipublikasikan_pada' => now(),
        ]);
    }

    /**
     * Publikasikan semua kelompok yang sudah terplot tapi belum dipublikasikan
     * (mengikuti filter list index).
     *
     * @param  array{program_studi?: string, periode?: string}  $filters
     */
    public function publikasikanSemua(array $filters = []): int
    {
        $data = $this->listForIndex([
            'status' => self::TAB_SUDAH_TERPLOT,
            'program_studi' => $filters['program_studi'] ?? 'semua',
            'periode' => $filters['periode'] ?? 'semua',
        ]);

        $count = 0;

        foreach ($data['kelompokList'] as $kelompok) {
            if (! $this->canPublikasikanPlotting($kelompok)) {
                continue;
            }

            $this->processPublikasiPlottingDosen($kelompok);
            $count++;
        }

        return $count;
    }
}
