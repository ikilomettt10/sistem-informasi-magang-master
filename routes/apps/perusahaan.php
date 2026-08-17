<?php

use App\Http\Controllers\Administrator\Perusahaan\PerusahaanController;
use Illuminate\Support\Facades\Route;

Route::prefix('perusahaan')->middleware('can:read-perusahaan')->group(function () {
    Route::get('', [PerusahaanController::class, 'index'])->name('apps.perusahaan');
    Route::post('store', [PerusahaanController::class, 'store'])
        ->name('apps.perusahaan.store')
        ->middleware('can:create-perusahaan');
    Route::post('import', [PerusahaanController::class, 'import'])
        ->name('apps.perusahaan.import')
        ->middleware('can:import-perusahaan');
    Route::get('export', [PerusahaanController::class, 'exportExcel'])->name('apps.perusahaan.export');
    Route::get('galeri/{galeri}/destroy', [PerusahaanController::class, 'destroyGaleri'])
        ->name('apps.perusahaan.galeri.delete')
        ->middleware('can:update-perusahaan');
    Route::get('{perusahaan}/show', [PerusahaanController::class, 'show'])->name('apps.perusahaan.show');
    Route::post('{perusahaan}/update', [PerusahaanController::class, 'update'])
        ->name('apps.perusahaan.update')
        ->middleware('can:update-perusahaan');
    Route::get('{perusahaan}/destroy', [PerusahaanController::class, 'destroy'])
        ->name('apps.perusahaan.delete')
        ->middleware('can:delete-perusahaan');
});
