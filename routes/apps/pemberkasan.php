<?php

use App\Http\Controllers\Administrator\Pemberkasan\PemberkasanAkhirController;
use App\Http\Controllers\Administrator\Pemberkasan\PemberkasanController;
use App\Http\Controllers\Administrator\Pemberkasan\PemberkasanExportController;
use App\Http\Controllers\Administrator\Pemberkasan\PemberkasanMonitoringController;
use Illuminate\Support\Facades\Route;

Route::prefix('pemberkasan')->middleware('can:read-pemberkasan')->group(function () {
    Route::get('', [PemberkasanController::class, 'index'])->name('apps.pemberkasan');
    Route::get('export', [PemberkasanExportController::class, 'export'])->name('apps.pemberkasan.export');
    Route::get('{mahasiswa}', [PemberkasanController::class, 'show'])->name('apps.pemberkasan.show');
    Route::post('{mahasiswa}/upload-akhir', [PemberkasanAkhirController::class, 'uploadAkhir'])
        ->name('apps.pemberkasan.upload-akhir')
        ->middleware('can:update-pemberkasan');
    Route::post('{mahasiswa}/ajukan-akhir', [PemberkasanAkhirController::class, 'ajukanAkhir'])
        ->name('apps.pemberkasan.ajukan-akhir')
        ->middleware('can:update-pemberkasan');
    Route::post('{mahasiswa}/verifikasi-akhir', [PemberkasanAkhirController::class, 'verifikasiAkhir'])
        ->name('apps.pemberkasan.verifikasi-akhir')
        ->middleware('can:validate-pemberkasan');
    Route::post('{mahasiswa}/verifikasi-akhir-semua', [PemberkasanAkhirController::class, 'verifikasiSemuaAkhir'])
        ->name('apps.pemberkasan.verifikasi-akhir-semua')
        ->middleware('can:validate-pemberkasan');
    Route::get('{mahasiswa}/dokumen/{jenisDokumen}/lihat', [PemberkasanAkhirController::class, 'lihatDokumenAkhir'])
        ->name('apps.pemberkasan.lihat-dokumen');
    Route::get('{mahasiswa}/dokumen/{jenisDokumen}/embed', [PemberkasanAkhirController::class, 'embedDokumenAkhir'])
        ->name('apps.pemberkasan.embed-dokumen');
});

Route::prefix('pemberkasan-monitoring')->middleware('can:read-pemberkasan')->group(function () {
    Route::get('', [PemberkasanMonitoringController::class, 'index'])->name('apps.pemberkasan-monitoring');
    Route::get('{kelompokMagang}', [PemberkasanMonitoringController::class, 'show'])
        ->name('apps.pemberkasan-monitoring.show');
});
