<?php

use App\Http\Controllers\Administrator\Penilaian\PenilaianController;
use App\Http\Controllers\Administrator\Penilaian\PenilaianFormController;
use Illuminate\Support\Facades\Route;

Route::prefix('penilaian')->middleware('can:read-penilaian')->group(function () {
    Route::get('', [PenilaianController::class, 'index'])->name('apps.penilaian');
    Route::get('export-excel', [PenilaianController::class, 'exportExcel'])->name('apps.penilaian.export-excel');
    Route::get('filter/dosen', [PenilaianController::class, 'filterDosen'])->name('apps.penilaian.filter.dosen');
    Route::get('filter/kelompok', [PenilaianController::class, 'filterKelompok'])->name('apps.penilaian.filter.kelompok');
    Route::get('{magang}/rekapitulasi', [PenilaianController::class, 'rekapitulasiPenilaian'])->name('apps.rekapitulasi-penilaian');
    Route::get('{magang}/pemb-lap', [PenilaianFormController::class, 'penilaianPembLap'])->name('apps.penilaian-pemb-lap');
    Route::post('{magang}/pemb-lap/store', [PenilaianFormController::class, 'storePenilaianPembLap'])->name('apps.penilaian-pemb-lap.store')->middleware('can:create-penilaian');
    Route::get('{magang}/ujian', [PenilaianFormController::class, 'penilaianUjian'])->name('apps.penilaian-ujian');
    Route::post('{magang}/ujian/store', [PenilaianFormController::class, 'storePenilaianUjian'])->name('apps.penilaian-ujian.store')->middleware('can:create-penilaian');
    Route::get('{magang}/dosen', [PenilaianFormController::class, 'penilaianDosen'])->name('apps.penilaian-dosen');
    Route::post('{magang}/dosen/store', [PenilaianFormController::class, 'storePenilaianDosen'])->name('apps.penilaian-dosen.store')->middleware('can:create-penilaian');
    Route::post('{magang}/approve', [PenilaianController::class, 'approve'])->name('apps.penilaian.approve')->middleware('can:validate-penilaian');
    Route::post('{magang}/reset-approval', [PenilaianController::class, 'resetApproval'])->name('apps.penilaian.reset-approval')->middleware('can:validate-penilaian');
});
