<?php

use App\Http\Controllers\Administrator\Logbook\LogbookController;
use Illuminate\Support\Facades\Route;

Route::prefix('logbook')->middleware('can:read-logbook')->group(function () {
    Route::get('', [LogbookController::class, 'index'])->name('apps.logbook');
    Route::get('export-excel', [LogbookController::class, 'exportExcel'])->name('apps.logbook.export-excel');
    Route::get('filter/dosen', [LogbookController::class, 'filterDosen'])->name('apps.logbook.filter.dosen');
    Route::get('filter/kelompok', [LogbookController::class, 'filterKelompok'])->name('apps.logbook.filter.kelompok');
    Route::get('mahasiswa/{mahasiswa}', [LogbookController::class, 'detailMahasiswa'])->name('apps.logbook.mahasiswa');
    Route::get('{logbook}/show', [LogbookController::class, 'show'])->name('apps.logbook.show');
    Route::post('store', [LogbookController::class, 'store'])->name('apps.logbook.store')->middleware('can:create-logbook');
    Route::post('{logbook}/update', [LogbookController::class, 'update'])->name('apps.logbook.update')->middleware('can:update-logbook');
    Route::post('{logbook}/destroy', [LogbookController::class, 'destroy'])->name('apps.logbook.destroy')->middleware('can:delete-logbook');
    Route::post('{logbook}/validate', [LogbookController::class, 'validateLogbook'])->name('apps.logbook.validate')->middleware('can:validate-logbook');
    Route::post('{mahasiswa}/approve-all', [LogbookController::class, 'approveAll'])->name('apps.logbook.approve-all')->middleware('can:validate-logbook');
    Route::post('{mahasiswa}/publish', [LogbookController::class, 'publishLogbook'])->name('apps.logbook.publish')->middleware('can:validate-logbook');
    Route::post('{mahasiswa}/unpublish', [LogbookController::class, 'unpublishLogbook'])->name('apps.logbook.unpublish')->middleware('can:validate-logbook');
});
