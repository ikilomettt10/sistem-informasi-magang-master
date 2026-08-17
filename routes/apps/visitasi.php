<?php

use App\Http\Controllers\Administrator\Visitasi\VisitasiController;
use Illuminate\Support\Facades\Route;

Route::prefix('visitasi')->middleware('can:read-visitasi')->group(function () {
    Route::get('', [VisitasiController::class, 'index'])->name('apps.visitasi');
    Route::get('export-excel', [VisitasiController::class, 'exportExcel'])->name('apps.visitasi.export-excel');

    Route::get('kelompok', [VisitasiController::class, 'kelompokByPerusahaan'])->name('apps.visitasi.kelompok');

    Route::get('dosen/{dosen}', [VisitasiController::class, 'detailDosen'])->name('apps.visitasi.dosen');
    Route::post('store', [VisitasiController::class, 'store'])->middleware('can:create-visitasi')->name('apps.visitasi.store');
    Route::post('{visitasi}/destroy', [VisitasiController::class, 'destroy'])->middleware('can:delete-visitasi')->name('apps.visitasi.destroy');
    Route::post('{visitasi}/publish', [VisitasiController::class, 'publish'])->middleware('can:publish-visitasi')->name('apps.visitasi.publish');
    Route::post('{visitasi}/unpublish', [VisitasiController::class, 'unpublish'])->middleware('can:publish-visitasi')->name('apps.visitasi.unpublish');
    Route::post('publish-semua', [VisitasiController::class, 'publishSemua'])->middleware('can:publish-visitasi')->name('apps.visitasi.publish-semua');

    Route::get('detail/{visitasi}', [VisitasiController::class, 'detailPerusahaan'])->name('apps.visitasi.perusahaan');
    Route::post('{visitasi}/update', [VisitasiController::class, 'update'])->middleware('can:update-visitasi')->name('apps.visitasi.update');
    Route::get('{visitasi}/show', [VisitasiController::class, 'show'])->name('apps.visitasi.show');
    Route::delete('{visitasi}/delete-image/{key}', [VisitasiController::class, 'deleteImage'])->middleware('can:update-visitasi')->name('apps.visitasi.delete-image');
});
