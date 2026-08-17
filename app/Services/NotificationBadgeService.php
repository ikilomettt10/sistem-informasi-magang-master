<?php

namespace App\Services;

use App\Models\KelompokMagang;
use App\Models\PembatalanPendaftaran;
use App\Models\PengunduranAnggotaKelompok;

class NotificationBadgeService
{
    public function __construct(
        private PendaftaranMagangAdministratorService $pendaftaranAdminService,
        private PlottingDospemService $plottingDospemService,
        private SuratIzinProdiService $suratIzinProdiService,
        private PemberkasanService $pemberkasanService,
    ) {
    }

    /**
     * @return array<string, int|array<string, int>>
     */
    public function forCurrentRole(): array
    {
        if (! getInfoLogin()) {
            return [];
        }

        return match (activeRole()) {
            'Koordinator_Magang', 'Super_Admin' => $this->forKoordinatorMagang(),
            'Admin_prodi' => $this->forAdminProdi(),
            default => [],
        };
    }

    /**
     * @return array{
     *     monitoring_magang: int,
     *     pendaftaran_magang: int,
     *     pendaftaran_tabs: array<string, int>,
     *     plotting_dospem: int,
     *     plotting_tabs: array<string, int>,
     *     pembatalan_pendaftaran: int,
     *     pengunduran_anggota: int,
     *     pemberkasan: int
     * }
     */
    public function forKoordinatorMagang(): array
    {
        $jurusanId = isActiveRole('Koordinator_Magang') ? resolveUserJurusanId() : null;
        $pendaftaranTabs = $this->pendaftaranAdminService->countActionableTabs($jurusanId);
        $plottingBelum = $this->plottingDospemService->countBelumTerplot($jurusanId);
        $pendaftaran = (int) (
            ($pendaftaranTabs[KelompokMagang::STATUS_MENUNGGU_PERSETUJUAN] ?? 0)
            + ($pendaftaranTabs[PendaftaranMagangAdministratorService::TAB_PEMBERKASAN_TAHAP_1] ?? 0)
            + ($pendaftaranTabs[PendaftaranMagangAdministratorService::TAB_PEMBERKASAN_TAHAP_2] ?? 0)
        );
        $pemberkasan = $this->pemberkasanService->countPendingForVerifier('koordinator', $jurusanId);
        $pembatalan = $this->countPembatalanMenunggu($jurusanId);
        $pengunduran = $this->countPengunduranMenunggu($jurusanId);

        return [
            'pendaftaran_magang' => $pendaftaran,
            'pendaftaran_tabs' => $pendaftaranTabs,
            'plotting_dospem' => $plottingBelum,
            'plotting_tabs' => [
                PlottingDospemService::TAB_BELUM_TERPLOT => $plottingBelum,
            ],
            'pembatalan_pendaftaran' => $pembatalan,
            'pengunduran_anggota' => $pengunduran,
            'pemberkasan' => $pemberkasan,
            // Notifikasi aksi menunggu di bawah Monitoring Magang
            // (pendaftaran/pembatalan = kelompok; pengunduran = mahasiswa)
            'monitoring_magang' => $pendaftaran + $plottingBelum + $pembatalan + $pengunduran + $pemberkasan,
        ];
    }

    /**
     * @return array{
     *     monitoring_magang: int,
     *     surat_izin_prodi: int,
     *     surat_izin_tabs: array<string, int>,
     *     pemberkasan: int
     * }
     */
    public function forAdminProdi(): array
    {
        $jurusanId = resolveUserJurusanId();
        $suratMenunggu = $this->suratIzinProdiService->countMenunggu($jurusanId);
        $pemberkasan = $this->pemberkasanService->countPendingForVerifier('admin', $jurusanId);

        return [
            'surat_izin_prodi' => $suratMenunggu,
            'surat_izin_tabs' => [
                SuratIzinProdiService::TAB_MENUNGGU => $suratMenunggu,
            ],
            'pemberkasan' => $pemberkasan,
            'monitoring_magang' => $suratMenunggu + $pemberkasan,
        ];
    }

    /**
     * Jumlah pengajuan pembatalan menunggu verifikasi (hitungan per kelompok).
     */
    public function countPembatalanMenunggu(?int $jurusanId = null): int
    {
        return PembatalanPendaftaran::query()
            ->where('status', PembatalanPendaftaran::STATUS_DIAJUKAN)
            ->when(
                $jurusanId,
                fn ($q) => $q->whereHas(
                    'kelompokMagang.mahasiswas.programStudi',
                    fn ($sq) => $sq->where('jurusan_id', $jurusanId)
                )
            )
            ->count();
    }

    /**
     * Jumlah pengajuan pengunduran menunggu verifikasi.
     */
    public function countPengunduranMenunggu(?int $jurusanId = null): int
    {
        return PengunduranAnggotaKelompok::query()
            ->where('status', PengunduranAnggotaKelompok::STATUS_DIAJUKAN)
            ->when(
                $jurusanId,
                fn ($q) => $q->whereHas(
                    'mahasiswa.programStudi',
                    fn ($sq) => $sq->where('jurusan_id', $jurusanId)
                )
            )
            ->count();
    }
}
