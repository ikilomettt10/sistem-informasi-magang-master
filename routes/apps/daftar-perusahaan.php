<?php

use App\Http\Controllers\Administrator\DaftarPerusahaan\DaftarPerusahaanController;
use Illuminate\Support\Facades\Route;

Route::prefix('daftar-perusahaan')->middleware('can:read-daftar-perusahaan')->group(function () {
    Route::get('', [DaftarPerusahaanController::class, 'index'])->name('apps.daftar-perusahaan');
    Route::get('{perusahaan}/show', [DaftarPerusahaanController::class, 'show'])->name('apps.daftar-perusahaan.show');
});
