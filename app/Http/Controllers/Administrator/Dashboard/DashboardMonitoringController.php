<?php

namespace App\Http\Controllers\Administrator\Dashboard;

use App\Http\Controllers\Controller;
use App\Services\DashboardService;
use Illuminate\Http\Request;

class DashboardMonitoringController extends Controller
{
    public function __construct(private DashboardService $dashboardService)
    {
    }

    public function monitoringRole(Request $request): array
    {
        return $this->dashboardService->monitoringRole($request);
    }

    public function koordinatorProdiRole(Request $request): array
    {
        return $this->dashboardService->koordinatorProdiRole($request);
    }

    public function koordinatorJurusanRole(Request $request): array
    {
        return $this->dashboardService->koordinatorJurusanRole($request);
    }

    public function adminProdiRole(Request $request): array
    {
        return $this->dashboardService->adminProdiRole($request);
    }

    public function dosenPembimbingRole(Request $request): array
    {
        return $this->dashboardService->dosenPembimbingRole($request);
    }

    public function pembimbingLapangRole(Request $request): array
    {
        return $this->dashboardService->pembimbingLapangRole($request);
    }
}
