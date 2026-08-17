<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\VerifikasiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('verify/{token}', [VerifikasiController::class, 'show'])->name('verify');

Route::middleware('guest')->group(function () {
    Route::get('', [AuthController::class, 'index'])->name('login');
    Route::get('login', [AuthController::class, 'index']);
    Route::post('login', [AuthController::class, 'authenticate'])
        ->middleware('throttle:5,1')
        ->name('login.process');

    Route::get('forgot-password', [PasswordResetController::class, 'showForgotForm'])
        ->name('password.request');
    Route::post('forgot-password', [PasswordResetController::class, 'sendResetLink'])
        ->middleware('throttle:5,1')
        ->name('password.email');
    Route::get('reset-password/{token}', [PasswordResetController::class, 'showResetForm'])
        ->name('password.reset');
    Route::post('reset-password', [PasswordResetController::class, 'reset'])
        ->middleware('throttle:5,1')
        ->name('password.update');
});

Route::post('logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::prefix('apps')->middleware('auth')->group(function () {
    require __DIR__.'/apps/core.php';
    require __DIR__.'/apps/users.php';
    require __DIR__.'/apps/roles.php';
    require __DIR__.'/apps/dashboard.php';
    require __DIR__.'/apps/daftar-perusahaan.php';
    require __DIR__.'/apps/perusahaan.php';
    require __DIR__.'/apps/pendaftaran-magang.php';
    require __DIR__.'/apps/logbook.php';
    require __DIR__.'/apps/pembimbingan.php';
    require __DIR__.'/apps/cetak.php';
    require __DIR__.'/apps/jadwal-ujian.php';
    require __DIR__.'/apps/penilaian.php';
    require __DIR__.'/apps/visitasi.php';
    require __DIR__.'/apps/pemberkasan.php';
    require __DIR__.'/apps/master.php';
    require __DIR__.'/apps/settings.php';
    require __DIR__.'/apps/misc.php';
});
