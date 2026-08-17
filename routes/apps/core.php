<?php

use App\Http\Controllers\Administrator\Profile\ProfileController;
use App\Http\Controllers\Auth\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('switching', [AuthController::class, 'switching'])->name('apps.switching');
Route::get('switcher/{role}', [AuthController::class, 'switcher'])->name('apps.switcher');
Route::get('profile', [ProfileController::class, 'index'])->name('apps.profile');
Route::post('{user}/update', [ProfileController::class, 'update'])->name('apps.profile.update');
Route::post('{user}/updatePassword', [ProfileController::class, 'updatePassword'])->name('apps.profile.update-password');
