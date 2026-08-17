<?php

use App\Http\Controllers\Administrator\JadwalUjian\JadwalUjianController;
use App\Http\Controllers\Administrator\Logbook\LogbookController;
use App\Http\Controllers\Administrator\Pembimbingan\PembimbinganController;
use App\Http\Controllers\Administrator\Penilaian\PenilaianCetakController;
use Illuminate\Support\Facades\Route;

Route::prefix('cetak')->group(function () {
    Route::get('logbook/pdf', [LogbookController::class, 'cetakPdf'])->name('apps.cetak.logbook.pdf')->middleware('can:read-logbook');
    Route::get('pembimbingan/pdf', [PembimbinganController::class, 'cetakPdf'])->name('apps.cetak.pembimbingan.pdf')->middleware('can:read-pembimbingan');
    Route::middleware('can:read-jadwal-ujian')->group(function () {
        Route::get('jadwal-ujian/{ujianMagang}/pdf', [JadwalUjianController::class, 'cetakPdf'])->name('apps.cetak.jadwal-ujian.pdf');
        Route::get('jadwal-ujian/{ujianMagang}/surat-revisi', [JadwalUjianController::class, 'cetakSuratRevisi'])->name('apps.cetak.jadwal-ujian.surat-revisi');
        Route::get('jadwal-ujian/{ujianMagang}/berita-acara', [JadwalUjianController::class, 'cetakBeritaAcara'])->name('apps.cetak.jadwal-ujian.berita-acara');
    });
    Route::middleware('can:read-penilaian')->group(function () {
        Route::get('penilaian/{magang}/rekapitulasi', [PenilaianCetakController::class, 'cetakRekapitulasi'])->name('apps.cetak.penilaian.rekapitulasi');
        Route::get('penilaian/{magang}/pemb-lap', [PenilaianCetakController::class, 'cetakPenilaianPembLap'])->name('apps.cetak.penilaian.pemb-lap');
        Route::get('penilaian/{magang}/ujian', [PenilaianCetakController::class, 'cetakPenilaianUjian'])->name('apps.cetak.penilaian.ujian');
        Route::get('penilaian/{magang}/dosen', [PenilaianCetakController::class, 'cetakPenilaianDosen'])->name('apps.cetak.penilaian.dosen');
    });
});
