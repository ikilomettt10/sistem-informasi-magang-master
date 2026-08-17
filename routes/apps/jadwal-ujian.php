<?php

use App\Http\Controllers\Administrator\JadwalUjian\JadwalUjianController;
use App\Http\Controllers\Administrator\JadwalUjian\RevisiUjianController;
use Illuminate\Support\Facades\Route;

Route::prefix('jadwal-ujian')->middleware('can:read-jadwal-ujian')->group(function () {
    Route::get('', [JadwalUjianController::class, 'index'])->name('apps.jadwal-ujian');
    Route::get('{ujianMagang}/show', [JadwalUjianController::class, 'show'])->name('apps.jadwal-ujian.show');
    Route::get('{ujianMagang}/api', [JadwalUjianController::class, 'apiShow'])->name('apps.jadwal-ujian.api');
    Route::get('export-excel', [JadwalUjianController::class, 'exportExcel'])->name('apps.jadwal-ujian.export-excel');
    Route::get('filter/dosen', [JadwalUjianController::class, 'filterDosen'])->name('apps.jadwal-ujian.filter.dosen');
    Route::post('store', [JadwalUjianController::class, 'store'])->name('apps.jadwal-ujian.store')->middleware('can:create-jadwal-ujian');
    Route::post('{ujianMagang}/update', [JadwalUjianController::class, 'update'])->name('apps.jadwal-ujian.update')->middleware('can:update-jadwal-ujian');
    Route::post('{ujianMagang}/destroy', [JadwalUjianController::class, 'destroy'])->name('apps.jadwal-ujian.destroy')->middleware('can:delete-jadwal-ujian');
    Route::post('{ujianMagang}/validate', [JadwalUjianController::class, 'validateUjian'])->name('apps.jadwal-ujian.validate')->middleware('can:validate-jadwal-ujian');
    Route::post('{ujianMagang}/update-schedule', [JadwalUjianController::class, 'updateSchedule'])->name('apps.jadwal-ujian.update-schedule')->middleware('can:update-jadwal-ujian');
    Route::get('{ujianMagang}/reject', [JadwalUjianController::class, 'reject'])->name('apps.jadwal-ujian.reject')->middleware('can:validate-jadwal-ujian');
    Route::get('{ujianMagang}/cancel', [JadwalUjianController::class, 'cancel'])->name('apps.jadwal-ujian.cancel')->middleware('can:validate-jadwal-ujian');
    Route::post('{ujianMagang}/mark-as-revisi', [JadwalUjianController::class, 'markAsRevisi'])->name('apps.jadwal-ujian.mark-as-revisi')->middleware('can:manage-revisi-ujian');
    Route::get('{ujianMagang}/revisi', [RevisiUjianController::class, 'index'])->name('apps.jadwal-ujian.revisi');
    Route::post('{ujianMagang}/revisi/store', [RevisiUjianController::class, 'store'])->name('apps.jadwal-ujian.revisi.store')->middleware('can:manage-revisi-ujian');
    Route::post('{ujianMagang}/revisi/{revisiUjian}/setujui', [RevisiUjianController::class, 'setujui'])->name('apps.jadwal-ujian.revisi.setujui')->middleware('can:manage-revisi-ujian');
    Route::post('{ujianMagang}/revisi/{revisiUjian}/destroy', [RevisiUjianController::class, 'destroy'])->name('apps.jadwal-ujian.revisi.destroy')->middleware('can:manage-revisi-ujian');
    Route::post('{ujianMagang}/publish', [RevisiUjianController::class, 'publish'])->name('apps.jadwal-ujian.publish')->middleware('can:manage-revisi-ujian');
    Route::post('{ujianMagang}/unpublish', [RevisiUjianController::class, 'unpublish'])->name('apps.jadwal-ujian.unpublish')->middleware('can:manage-revisi-ujian');
    Route::post('{ujianMagang}/approve-koordinator', [JadwalUjianController::class, 'approveKoordinator'])->name('apps.jadwal-ujian.approve-koordinator')->middleware('can:validate-jadwal-ujian');
});
