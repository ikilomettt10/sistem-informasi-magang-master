<?php

use App\Http\Controllers\Administrator\Dosen\DosenController;
use App\Http\Controllers\Administrator\JenisDokumen\JenisDokumenController;
use App\Http\Controllers\Administrator\Jurusan\JurusanController;
use App\Http\Controllers\Administrator\KuotaDosen\KuotaDosenController;
use App\Http\Controllers\Administrator\Mahasiswa\MahasiswaController;
use App\Http\Controllers\Administrator\PeriodeMagang\PeriodeMagangController;
use App\Http\Controllers\Administrator\ProgramStudi\ProgramStudiController;
use Illuminate\Support\Facades\Route;

Route::prefix('jurusan')->middleware('can:read-jurusan')->group(function () {
    Route::get('', [JurusanController::class, 'index'])->name('apps.jurusan');
    Route::post('store', [JurusanController::class, 'store'])
        ->name('apps.jurusan.store')
        ->middleware('can:create-jurusan');
    Route::get('{jurusan}/show', [JurusanController::class, 'show'])->name('apps.jurusan.show');
    Route::post('{jurusan}/update', [JurusanController::class, 'update'])
        ->name('apps.jurusan.update')
        ->middleware('can:update-jurusan');
    Route::get('{jurusan}/destroy', [JurusanController::class, 'destroy'])
        ->name('apps.jurusan.delete')
        ->middleware('can:delete-jurusan');
});

Route::prefix('program-studi')->middleware('can:read-program-studi')->group(function () {
    Route::get('', [ProgramStudiController::class, 'index'])->name('apps.program-studi');
    Route::get('dosen-options', [ProgramStudiController::class, 'dosenOptions'])
        ->name('apps.program-studi.dosen-options');
    Route::post('store', [ProgramStudiController::class, 'store'])
        ->name('apps.program-studi.store')
        ->middleware('can:create-program-studi');
    Route::get('{programStudi}/show', [ProgramStudiController::class, 'show'])->name('apps.program-studi.show');
    Route::post('{programStudi}/update', [ProgramStudiController::class, 'update'])
        ->name('apps.program-studi.update')
        ->middleware('can:update-program-studi');
    Route::get('{programStudi}/destroy', [ProgramStudiController::class, 'destroy'])
        ->name('apps.program-studi.delete')
        ->middleware('can:delete-program-studi');
});

Route::prefix('mahasiswa')->middleware('can:read-mahasiswa')->group(function () {
    Route::get('', [MahasiswaController::class, 'index'])->name('apps.mahasiswa');
    Route::post('store', [MahasiswaController::class, 'store'])
        ->name('apps.mahasiswa.store')
        ->middleware('can:create-mahasiswa');
    Route::get('{mahasiswa}/show', [MahasiswaController::class, 'show'])->name('apps.mahasiswa.show');
    Route::post('{mahasiswa}/update', [MahasiswaController::class, 'update'])
        ->name('apps.mahasiswa.update')
        ->middleware('can:update-mahasiswa');
    Route::get('{mahasiswa}/destroy', [MahasiswaController::class, 'destroy'])
        ->name('apps.mahasiswa.delete')
        ->middleware('can:delete-mahasiswa');
    Route::post('import', [MahasiswaController::class, 'import'])
        ->name('apps.mahasiswa.import')
        ->middleware('can:import-mahasiswa');
    Route::get('export', [MahasiswaController::class, 'exportExcel'])->name('apps.mahasiswa.export');
});

Route::prefix('dosen')->middleware('can:read-dosen')->group(function () {
    Route::get('', [DosenController::class, 'index'])->name('apps.dosen');
    Route::post('store', [DosenController::class, 'store'])
        ->name('apps.dosen.store')
        ->middleware('can:create-dosen');
    Route::get('{dosen}/show', [DosenController::class, 'show'])->name('apps.dosen.show');
    Route::post('{dosen}/update', [DosenController::class, 'update'])
        ->name('apps.dosen.update')
        ->middleware('can:update-dosen');
    Route::get('{dosen}/destroy', [DosenController::class, 'destroy'])
        ->name('apps.dosen.delete')
        ->middleware('can:delete-dosen');
    Route::post('import', [DosenController::class, 'import'])
        ->name('apps.dosen.import')
        ->middleware('can:import-dosen');
    Route::get('export', [DosenController::class, 'exportExcel'])->name('apps.dosen.export');
});

Route::prefix('jenis-dokumen')->middleware('can:read-jenis-dokumen')->group(function () {
    Route::get('', [JenisDokumenController::class, 'index'])->name('apps.jenis-dokumen');
    Route::post('store', [JenisDokumenController::class, 'store'])
        ->name('apps.jenis-dokumen.store')
        ->middleware('can:create-jenis-dokumen');
    Route::get('{jenisDokumen}/show', [JenisDokumenController::class, 'show'])->name('apps.jenis-dokumen.show');
    Route::post('{jenisDokumen}/update', [JenisDokumenController::class, 'update'])
        ->name('apps.jenis-dokumen.update')
        ->middleware('can:update-jenis-dokumen');
    Route::get('{jenisDokumen}/destroy', [JenisDokumenController::class, 'destroy'])
        ->name('apps.jenis-dokumen.delete')
        ->middleware('can:delete-jenis-dokumen');
});

Route::prefix('periode-magang')->middleware('can:read-periode-magang')->group(function () {
    Route::get('', [PeriodeMagangController::class, 'index'])->name('apps.periode-magang');
    Route::post('store', [PeriodeMagangController::class, 'store'])
        ->name('apps.periode-magang.store')
        ->middleware('can:create-periode-magang');
    Route::get('{periodeMagang}/show', [PeriodeMagangController::class, 'show'])->name('apps.periode-magang.show');
    Route::post('{periodeMagang}/update', [PeriodeMagangController::class, 'update'])
        ->name('apps.periode-magang.update')
        ->middleware('can:update-periode-magang');
    Route::get('{periodeMagang}/destroy', [PeriodeMagangController::class, 'destroy'])
        ->name('apps.periode-magang.delete')
        ->middleware('can:delete-periode-magang');
    Route::get('{periodeMagang}/change', [PeriodeMagangController::class, 'change'])
        ->name('apps.periode-magang.change')
        ->middleware('can:change-periode-magang');
});

Route::prefix('kuota-dosen')->middleware('can:read-kuota')->group(function () {
    Route::get('', [KuotaDosenController::class, 'index'])->name('apps.kuota-dosen');
    Route::post('create-all', [KuotaDosenController::class, 'createAll'])
        ->name('apps.kuota-dosen.create-all')
        ->middleware('can:update-kuota');
    Route::get('{kuotaDosen}/show', [KuotaDosenController::class, 'show'])->name('apps.kuota-dosen.show');
    Route::post('{kuotaDosen}/update', [KuotaDosenController::class, 'update'])
        ->name('apps.kuota-dosen.update')
        ->middleware('can:update-kuota');
});
