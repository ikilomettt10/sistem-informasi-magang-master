<?php

use App\Http\Controllers\Administrator\Pembimbingan\PembimbinganController;
use Illuminate\Support\Facades\Route;

Route::prefix('pembimbingan')->middleware('can:read-pembimbingan')->group(function () {
    Route::get('', [PembimbinganController::class, 'index'])->name('apps.pembimbingan');
    Route::get('export-excel', [PembimbinganController::class, 'exportExcel'])->name('apps.pembimbingan.export-excel');
    Route::get('filter/dosen', [PembimbinganController::class, 'filterDosen'])->name('apps.pembimbingan.filter.dosen');
    Route::get('filter/kelompok', [PembimbinganController::class, 'filterKelompok'])->name('apps.pembimbingan.filter.kelompok');
    Route::get('mahasiswa/{mahasiswa}', [PembimbinganController::class, 'detailMahasiswa'])->name('apps.pembimbingan.mahasiswa');
    Route::get('{pembimbingan}/show', [PembimbinganController::class, 'show'])->name('apps.pembimbingan.show');
    Route::post('store', [PembimbinganController::class, 'store'])->name('apps.pembimbingan.store')->middleware('can:create-pembimbingan');
    Route::post('{pembimbingan}/update', [PembimbinganController::class, 'update'])->name('apps.pembimbingan.update')->middleware('can:update-pembimbingan');
    Route::post('{pembimbingan}/destroy', [PembimbinganController::class, 'destroy'])->name('apps.pembimbingan.destroy')->middleware('can:delete-pembimbingan');
    Route::post('{pembimbingan}/validate', [PembimbinganController::class, 'validatePembimbingan'])->name('apps.pembimbingan.validate')->middleware('can:validate-pembimbingan');
    Route::post('{mahasiswa}/approve-all', [PembimbinganController::class, 'approveAll'])->name('apps.pembimbingan.approve-all')->middleware('can:validate-pembimbingan');
    Route::post('{mahasiswa}/publish', [PembimbinganController::class, 'publishPembimbingan'])->name('apps.pembimbingan.publish')->middleware('can:validate-pembimbingan');
    Route::post('{mahasiswa}/unpublish', [PembimbinganController::class, 'unpublishPembimbingan'])->name('apps.pembimbingan.unpublish')->middleware('can:validate-pembimbingan');
});
