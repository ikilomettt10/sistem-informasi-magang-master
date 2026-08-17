<?php

namespace App\Services;

use App\Services\Concerns\BuildsDashboardDosenCharts;
use App\Services\Concerns\BuildsDashboardMahasiswa;
use App\Services\Concerns\BuildsDashboardMonitoringCharts;
use App\Services\Concerns\BuildsDashboardRoles;
use Illuminate\Http\Request;

/**
 * Facade dashboard: payload per role + data chart.
 * Implementasi dipindah ke Concerns agar file ini tetap ringkas.
 */
class DashboardService
{
    use BuildsDashboardDosenCharts;
    use BuildsDashboardMahasiswa;
    use BuildsDashboardMonitoringCharts;
    use BuildsDashboardRoles;

    public function __construct(private DashboardQueryService $query)
    {
    }

    /**
     * @return array<string, mixed>
     */
    public function dataForRole(Request $request): array
    {
        $role = session('switchRoles');

        return match ($role) {
            'Mahasiswa' => $this->mahasiswaRole(),
            'Koordinator_Magang', 'Super_Admin' => $this->monitoringRole($request),
            'Koordinator_Prodi' => $this->koordinatorProdiRole($request),
            'Koordinator_Jurusan' => $this->koordinatorJurusanRole($request),
            'Admin_prodi' => $this->adminProdiRole($request),
            'Dosen_Pembimbing' => $this->dosenPembimbingRole($request),
            'Pembimbing_Lapang' => $this->pembimbingLapangRole($request),
            default => [],
        };
    }
}
