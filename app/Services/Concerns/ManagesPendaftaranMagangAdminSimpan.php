<?php

namespace App\Services\Concerns;

use App\Models\KelompokMagang;
use App\Services\KelompokMagangService;
use App\Services\PemberkasanPendaftaranService;
use Carbon\Carbon;
use RuntimeException;

/**
 * @property-read KelompokMagangService $kelompokMagangService
 * @property-read PemberkasanPendaftaranService $pemberkasanPendaftaranService
 */
trait ManagesPendaftaranMagangAdminSimpan
{
    public function simpanRentangMagang(KelompokMagang $kelompok, string $mulaiMagang, string $akhirMagang): void
    {
        if ($kelompok->status !== 'pengajuan') {
            throw new RuntimeException('Rentang magang tidak dapat diubah.');
        }

        if ($this->kelompokMagangService->isPendaftaranDisetujui($kelompok)) {
            throw new RuntimeException('Tanggal magang tidak dapat diubah karena pendaftaran sudah disetujui.');
        }

        if ($this->pemberkasanPendaftaranService->isPemberkasanPendaftaranDisetujui($kelompok)) {
            throw new RuntimeException('Tanggal magang tidak dapat diubah karena pemberkasan pendaftaran sudah diverifikasi.');
        }

        $mulai = Carbon::parse($mulaiMagang);
        $akhir = Carbon::parse($akhirMagang);

        if ($akhir->lt($mulai)) {
            throw new RuntimeException('Tanggal akhir magang harus sama atau setelah tanggal mulai.');
        }

        $kelompok->update([
            'mulai_magang' => $mulai,
            'akhir_magang' => $akhir,
        ]);
    }

    /**
     * @return array{flash_key: string, message: string, status: string}
     */
    public function simpanTahap1(KelompokMagang $kelompok): array
    {
        if (! $this->kelompokMagangService->isPendaftaranDisetujui($kelompok)) {
            throw new RuntimeException('Pendaftaran kelompok belum disetujui.');
        }

        $statusPemberkasan = $kelompok->status_pemberkasan_pendaftaran ?? KelompokMagang::PEMBERKASAN_BELUM;
        if ($statusPemberkasan === KelompokMagang::PEMBERKASAN_DISETUJUI) {
            return [
                'flash_key' => 'swal_success',
                'message' => 'Berhasil disimpan',
                'status' => BuildsPendaftaranMagangAdminIndex::TAB_PEMBERKASAN_TAHAP_2,
            ];
        }

        if ($statusPemberkasan === KelompokMagang::PEMBERKASAN_BELUM) {
            throw new RuntimeException('Kelompok belum mengajukan pemberkasan tahap 1.');
        }

        $this->pemberkasanPendaftaranService->syncKelompokPemberkasanStatus($kelompok);
        $kelompok->refresh();

        if (($kelompok->status_pemberkasan_pendaftaran ?? KelompokMagang::PEMBERKASAN_BELUM) === KelompokMagang::PEMBERKASAN_DISETUJUI) {
            return [
                'flash_key' => 'swal_success',
                'message' => 'Berhasil disimpan',
                'status' => BuildsPendaftaranMagangAdminIndex::TAB_PEMBERKASAN_TAHAP_2,
            ];
        }

        return [
            'flash_key' => 'swal_warning',
            'message' => 'Berhasil disimpan. Verifikasi tahap 1 belum lengkap; lengkapi semua dokumen wajib terlebih dahulu.',
            'status' => BuildsPendaftaranMagangAdminIndex::TAB_PEMBERKASAN_TAHAP_1,
        ];
    }

    /**
     * @return array{flash_key: string, message: string, status: string}
     */
    public function simpanTahap2(KelompokMagang $kelompok): array
    {
        if (! $this->kelompokMagangService->isPendaftaranDisetujui($kelompok)) {
            throw new RuntimeException('Pendaftaran kelompok belum disetujui.');
        }

        if (($kelompok->status_pemberkasan_pendaftaran ?? KelompokMagang::PEMBERKASAN_BELUM) !== KelompokMagang::PEMBERKASAN_DISETUJUI) {
            throw new RuntimeException('Verifikasi tahap 1 belum disetujui.');
        }

        $statusTahap2 = $kelompok->status_pemberkasan_tahap_2 ?? KelompokMagang::PEMBERKASAN_TAHAP_2_BELUM;
        if ($statusTahap2 === KelompokMagang::PEMBERKASAN_TAHAP_2_DISETUJUI) {
            $this->ensureStatusBerjalanAfterTahap2($kelompok);

            return [
                'flash_key' => 'swal_success',
                'message' => 'Berhasil disimpan',
                'status' => BuildsPendaftaranMagangAdminIndex::TAB_DISETUJUI_LENGKAP,
            ];
        }

        if ($statusTahap2 === KelompokMagang::PEMBERKASAN_TAHAP_2_BELUM) {
            throw new RuntimeException('Kelompok belum mengajukan pemberkasan tahap 2.');
        }

        $this->pemberkasanPendaftaranService->syncKelompokPemberkasanTahap2Status($kelompok);
        $kelompok->refresh();

        if (($kelompok->status_pemberkasan_tahap_2 ?? KelompokMagang::PEMBERKASAN_TAHAP_2_BELUM) === KelompokMagang::PEMBERKASAN_TAHAP_2_DISETUJUI) {
            $this->ensureStatusBerjalanAfterTahap2($kelompok);

            return [
                'flash_key' => 'swal_success',
                'message' => 'Berhasil disimpan',
                'status' => BuildsPendaftaranMagangAdminIndex::TAB_DISETUJUI_LENGKAP,
            ];
        }

        return [
            'flash_key' => 'swal_warning',
            'message' => 'Berhasil disimpan. Verifikasi tahap 2 belum lengkap; lengkapi semua dokumen wajib terlebih dahulu.',
            'status' => BuildsPendaftaranMagangAdminIndex::TAB_PEMBERKASAN_TAHAP_2,
        ];
    }

    private function ensureStatusBerjalanAfterTahap2(KelompokMagang $kelompok): void
    {
        if (($kelompok->status_pemberkasan_tahap_2 ?? KelompokMagang::PEMBERKASAN_TAHAP_2_BELUM) === KelompokMagang::PEMBERKASAN_TAHAP_2_DISETUJUI
            && $kelompok->status !== 'berjalan') {
            $kelompok->update(['status' => 'berjalan']);
        }
    }
}
