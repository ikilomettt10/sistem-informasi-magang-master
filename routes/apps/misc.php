<?php

use App\Http\Controllers\Administrator\Panduan\PanduanController;
use App\Http\Controllers\Administrator\PersyaratanMagang\PersyaratanMagangController;
use App\Http\Controllers\Administrator\ProfileDosen\ProfileDosenController;
use App\Http\Controllers\Administrator\SuratIzinProdi\SuratIzinProdiController;
use Illuminate\Support\Facades\Route;

Route::get('guide', [PanduanController::class, 'index'])->name('apps.guide');

Route::prefix('persyaratan-magang')->group(function () {
    Route::get('', [PersyaratanMagangController::class, 'index'])->name('apps.persyaratan-magang');
    Route::get('{mahasiswa}', [PersyaratanMagangController::class, 'show'])->name('apps.persyaratan-magang.show');
    Route::post('{mahasiswa}/validasi', [PersyaratanMagangController::class, 'validasi'])
        ->name('apps.persyaratan-magang.validasi');
});

Route::prefix('surat-izin-prodi')->middleware('can:read-surat-izin-prodi')->group(function () {
    Route::get('', [SuratIzinProdiController::class, 'index'])->name('apps.surat-izin-prodi');
    Route::get('{kelompokMagang}', [SuratIzinProdiController::class, 'show'])->name('apps.surat-izin-prodi.show');
    Route::post('{kelompokMagang}/terbitkan', [SuratIzinProdiController::class, 'terbitkan'])
        ->name('apps.surat-izin-prodi.terbitkan')
        ->middleware('can:create-surat-izin-prodi');
    Route::post('{kelompokMagang}/update-nomor', [SuratIzinProdiController::class, 'updateNomor'])
        ->name('apps.surat-izin-prodi.update-nomor')
        ->middleware('can:update-surat-izin-prodi');
    Route::get('{kelompokMagang}/unduh', [SuratIzinProdiController::class, 'unduh'])
        ->name('apps.surat-izin-prodi.unduh');
});

Route::prefix('profile-dosen')->group(function () {
    Route::get('', [ProfileDosenController::class, 'index'])->name('apps.profile-dosen');
});

Route::get('coming-soon', function () {
    return view('errors.coming-soon');
})->name('apps.coming-soon');
