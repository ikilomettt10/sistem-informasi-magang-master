<?php

use App\Http\Controllers\Administrator\Role\RoleController;
use Illuminate\Support\Facades\Route;

Route::prefix('roles')->middleware('can:read-roles')->group(function () {
    Route::get('', [RoleController::class, 'index'])->name('apps.roles');
    Route::get('{role}/change', [RoleController::class, 'change'])
        ->name('apps.roles.change')
        ->middleware('can:read-permissions');
    Route::post('{role}/change-permission', [RoleController::class, 'changePermissions'])
        ->name('apps.roles.change-permissions')
        ->middleware('can:change-permissions');
});
