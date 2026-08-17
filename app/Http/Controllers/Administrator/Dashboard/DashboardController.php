<?php

namespace App\Http\Controllers\Administrator\Dashboard;

use App\Http\Controllers\Controller;
use App\Services\DashboardService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(private DashboardService $dashboardService)
    {
    }

    public function index(Request $request)
    {
        $data = [
            'title' => 'Dashboard',
            'breadcrumbs' => [
                [
                    'title' => 'Dashboard',
                    'is_active' => true,
                ],
            ],
        ];

        $data = array_merge($data, $this->dashboardService->dataForRole($request));

        return view('administrator.dashboard.index', $data);
    }

    public function getRegistrationData(Request $request): JsonResponse
    {
        return response()->json($this->dashboardService->registrationChartData($request));
    }

    public function getStudentData(Request $request): JsonResponse
    {
        return response()->json($this->dashboardService->studentChartData($request));
    }

    // ─── Monitoring Charts ───────────────────────────────────────────

    public function getPerformanceData(Request $request): JsonResponse
    {
        return response()->json($this->dashboardService->performanceChartData($request));
    }

    public function getExamProgressData(Request $request): JsonResponse
    {
        return response()->json($this->dashboardService->examProgressChartData($request));
    }

    public function getActivityData(Request $request): JsonResponse
    {
        return response()->json($this->dashboardService->activityChartData($request));
    }

    public function getVisitasiData(Request $request): JsonResponse
    {
        return response()->json($this->dashboardService->visitasiChartData($request));
    }

    public function getYearlyTrendData(Request $request): JsonResponse
    {
        return response()->json($this->dashboardService->yearlyTrendChartData($request));
    }

    // ─── Dosen Pembimbing Charts ─────────────────────────────────────

    public function getDosenLogbookBimbinganData(Request $request): JsonResponse
    {
        return response()->json($this->dashboardService->dosenLogbookBimbinganChartData($request));
    }

    public function getDosenExamProgressData(Request $request): JsonResponse
    {
        return response()->json($this->dashboardService->dosenExamProgressChartData($request));
    }

    public function getDosenNilaiData(Request $request): JsonResponse
    {
        return response()->json($this->dashboardService->dosenNilaiChartData($request));
    }

    public function getDosenVisitasiData(Request $request): JsonResponse
    {
        return response()->json($this->dashboardService->dosenVisitasiChartData($request));
    }

    // ─── Pembimbing Lapang Charts ────────────────────────────────────

    public function getPemblapLogbookData(Request $request): JsonResponse
    {
        return response()->json($this->dashboardService->pemblapLogbookChartData($request));
    }

    public function getPemblapNilaiData(Request $request): JsonResponse
    {
        return response()->json($this->dashboardService->pemblapNilaiChartData($request));
    }
}
