<?php

use App\Http\Controllers\Administrator\Dashboard\DashboardController;
use Illuminate\Support\Facades\Route;

Route::prefix('dashboard')->group(function () {
    Route::get('', [DashboardController::class, 'index'])->name('apps.dashboard');
    Route::get('get-registration-data', [DashboardController::class, 'getRegistrationData'])
        ->name('apps.dashboard.get-registration-data');
    Route::get('get-student-data', [DashboardController::class, 'getStudentData'])
        ->name('apps.dashboard.get-student-data');

    // Monitoring charts
    Route::get('get-performance-data', [DashboardController::class, 'getPerformanceData'])
        ->name('apps.dashboard.get-performance-data');
    Route::get('get-exam-progress-data', [DashboardController::class, 'getExamProgressData'])
        ->name('apps.dashboard.get-exam-progress-data');
    Route::get('get-activity-data', [DashboardController::class, 'getActivityData'])
        ->name('apps.dashboard.get-activity-data');
    Route::get('get-visitasi-data', [DashboardController::class, 'getVisitasiData'])
        ->name('apps.dashboard.get-visitasi-data');
    Route::get('get-yearly-trend-data', [DashboardController::class, 'getYearlyTrendData'])
        ->name('apps.dashboard.get-yearly-trend-data');

    // Dosen Pembimbing charts
    Route::get('get-dosen-logbook-bimbingan-data', [DashboardController::class, 'getDosenLogbookBimbinganData'])
        ->name('apps.dashboard.get-dosen-logbook-bimbingan-data');
    Route::get('get-dosen-exam-progress-data', [DashboardController::class, 'getDosenExamProgressData'])
        ->name('apps.dashboard.get-dosen-exam-progress-data');
    Route::get('get-dosen-nilai-data', [DashboardController::class, 'getDosenNilaiData'])
        ->name('apps.dashboard.get-dosen-nilai-data');
    Route::get('get-dosen-visitasi-data', [DashboardController::class, 'getDosenVisitasiData'])
        ->name('apps.dashboard.get-dosen-visitasi-data');

    // Pembimbing Lapang charts
    Route::get('get-pemblap-logbook-data', [DashboardController::class, 'getPemblapLogbookData'])
        ->name('apps.dashboard.get-pemblap-logbook-data');
    Route::get('get-pemblap-nilai-data', [DashboardController::class, 'getPemblapNilaiData'])
        ->name('apps.dashboard.get-pemblap-nilai-data');
});
