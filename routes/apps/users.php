<?php

use App\Http\Controllers\Administrator\User\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('users')->middleware('can:read-users')->group(function () {
    Route::get('', [UserController::class, 'index'])->name('apps.users');
    Route::get('export', [UserController::class, 'exportExcel'])->name('apps.users.export');
    Route::post('store', [UserController::class, 'store'])->name('apps.users.store');
    Route::get('{user}/show', [UserController::class, 'show'])->name('apps.users.show');
    Route::post('{user}/update', [UserController::class, 'update'])
        ->name('apps.users.update')
        ->middleware('can:update-users');
    Route::get('{user}/delete', [UserController::class, 'destroy'])
        ->name('apps.users.delete')
        ->middleware('can:delete-users');
    Route::post('login-as/{user}', [UserController::class, 'loginAsUser'])
        ->name('apps.login-as-user');
});
