<?php

namespace App\Http\Controllers\Administrator\Dashboard;

use App\Http\Controllers\Controller;
use App\Services\DashboardService;

class DashboardMahasiswaController extends Controller
{
    public function __construct(private DashboardService $dashboardService)
    {
    }

    public function mahasiswaRole(): array
    {
        return $this->dashboardService->mahasiswaRole();
    }
}
