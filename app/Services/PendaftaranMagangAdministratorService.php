<?php

namespace App\Services;

use App\Models\KelompokMagang;
use App\Services\Concerns\BuildsPendaftaranMagangAdminIndex;
use App\Services\Concerns\ManagesPendaftaranMagangAdminSimpan;

/**
 * Facade pendaftaran magang (sisi administrator).
 * Implementasi di Concerns.
 */
class PendaftaranMagangAdministratorService
{
    use BuildsPendaftaranMagangAdminIndex;
    use ManagesPendaftaranMagangAdminSimpan;

    public function __construct(
        protected KelompokMagangService $kelompokMagangService,
        protected PemberkasanPendaftaranService $pemberkasanPendaftaranService,
    ) {}

    /** @return array<string, string> */
    public static function magangTabs(): array
    {
        return [
            KelompokMagang::STATUS_MENUNGGU_PERSETUJUAN => 'Menunggu Persetujuan',
            self::TAB_PEMBERKASAN_TAHAP_1 => 'Pengajuan Tahap 1',
            self::TAB_PEMBERKASAN_TAHAP_2 => 'Pengajuan Tahap 2',
            self::TAB_DISETUJUI_LENGKAP => 'Selesai Pendaftaran',
            self::TAB_SEMUA => 'Semua',
        ];
    }
}
