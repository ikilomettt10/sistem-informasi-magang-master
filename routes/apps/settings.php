<?php

use App\Http\Controllers\Administrator\Penilaian\SettingPenilaianController;
use App\Http\Controllers\Administrator\Setting\SettingController;
use Illuminate\Support\Facades\Route;

Route::prefix('settings')->middleware('can:viewAny,App\Models\Setting')->group(function () {
    Route::get('', [SettingController::class, 'index'])->name('apps.settings');
    Route::get('{setting}/show', [SettingController::class, 'show'])->name('apps.settings.show');
    Route::post('{setting}/update', [SettingController::class, 'update'])
        ->name('apps.settings.update')
        ->middleware('can:update,setting');
});

Route::prefix('setting-penilaian')->middleware('can:viewAny,App\Models\Setting')->group(function () {
    Route::post('bobot/update', [SettingPenilaianController::class, 'updateBobot'])
        ->name('apps.setting-penilaian.bobot.update');
    Route::post('kriteria/store', [SettingPenilaianController::class, 'storeKriteria'])
        ->name('apps.setting-penilaian.kriteria.store');
    Route::get('kriteria/{kriteriaPenilaian}/show', [SettingPenilaianController::class, 'showKriteria'])
        ->name('apps.setting-penilaian.kriteria.show');
    Route::post('kriteria/{kriteriaPenilaian}/update', [SettingPenilaianController::class, 'updateKriteria'])
        ->name('apps.setting-penilaian.kriteria.update');
    Route::post('kriteria/{kriteriaPenilaian}/destroy', [SettingPenilaianController::class, 'destroyKriteria'])
        ->name('apps.setting-penilaian.kriteria.destroy');
});
