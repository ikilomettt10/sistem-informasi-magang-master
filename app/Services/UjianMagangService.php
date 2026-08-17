<?php

namespace App\Services;

use App\Services\Concerns\BuildsUjianMagangCetak;
use App\Services\Concerns\BuildsUjianMagangIndex;
use App\Services\Concerns\ManagesUjianMagangPengajuan;
use App\Services\Concerns\ManagesUjianMagangRevisi;

/**
 * Domain service untuk UjianMagang. Dipakai UI Jadwal Ujian.
 * Implementasi di Concerns agar mudah di-maintain.
 *
 * @see \App\Http\Controllers\Administrator\JadwalUjian\JadwalUjianController
 * @see docs/NAMING.md
 */
class UjianMagangService
{
    use BuildsUjianMagangIndex;
    use ManagesUjianMagangPengajuan;
    use BuildsUjianMagangCetak;
    use ManagesUjianMagangRevisi;
}
