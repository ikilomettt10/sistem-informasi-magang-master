<?php

use App\Http\Controllers\Administrator\KelompokMagang\KelompokMagangMonitoringController;
use App\Http\Controllers\Administrator\PembatalanPendaftaran\PembatalanPendaftaranController;
use App\Http\Controllers\Administrator\PendaftaranMagangAdministrator\PendaftaranMagangAdministratorController;
use App\Http\Controllers\Administrator\PendaftaranMagangMahasiswa\DokumenPendaftaranController;
use App\Http\Controllers\Administrator\PendaftaranMagangMahasiswa\PemberkasanPendaftaranController;
use App\Http\Controllers\Administrator\PendaftaranMagangMahasiswa\PendaftaranMagangMahasiswaController;
use App\Http\Controllers\Administrator\PendaftaranMagangMahasiswa\UndanganDanMulaiMagangController;
use App\Http\Controllers\Administrator\PendaftaranMagangMahasiswa\VerifikasiPemberkasanController;
use App\Http\Controllers\Administrator\PengunduranAnggotaKelompok\PengunduranAnggotaKelompokController;
use App\Http\Controllers\Administrator\PlottingDospem\PlottingDospemController;
use Illuminate\Support\Facades\Route;

Route::prefix('pendaftaran-magang-mahasiswa')->middleware('can:read-pendaftaran-magang-mahasiswa')->group(function () {
    Route::get('', [PendaftaranMagangMahasiswaController::class, 'index'])->name('apps.pendaftaran-magang-mahasiswa');
    Route::get('undangan/{undanganKelompokMagang}/show', [VerifikasiPemberkasanController::class, 'showUndangan'])
        ->name('apps.pendaftaran-magang-mahasiswa.undangan.show');
    Route::post('undangan/{undanganKelompokMagang}/terima', [UndanganDanMulaiMagangController::class, 'terimaUndangan'])
        ->name('apps.pendaftaran-magang-mahasiswa.undangan.terima')
        ->middleware('can:update-pendaftaran-magang-mahasiswa');
    Route::post('undangan/{undanganKelompokMagang}/tolak', [UndanganDanMulaiMagangController::class, 'tolakUndangan'])
        ->name('apps.pendaftaran-magang-mahasiswa.undangan.tolak')
        ->middleware('can:update-pendaftaran-magang-mahasiswa');
    Route::post('{perusahaan}/store', [PendaftaranMagangMahasiswaController::class, 'store'])
        ->name('apps.pendaftaran-magang-mahasiswa.store')
        ->middleware('can:create-pendaftaran-magang-mahasiswa');
    Route::get('{perusahaan}/create', [PendaftaranMagangMahasiswaController::class, 'create'])
        ->name('apps.pendaftaran-magang-mahasiswa.create')
        ->middleware('can:create-pendaftaran-magang-mahasiswa');
    Route::get('{kelompokMagang}/show', [VerifikasiPemberkasanController::class, 'show'])->name('apps.pendaftaran-magang-mahasiswa.show');
    Route::get('{kelompokMagang}/mahasiswa/{mahasiswa}/dokumen/{jenisDokumen}/unduh', [DokumenPendaftaranController::class, 'unduhDokumen'])
        ->name('apps.pendaftaran-magang-mahasiswa.unduh-dokumen');
    Route::get('{kelompokMagang}/mahasiswa/{mahasiswa}/dokumen/{jenisDokumen}/lihat', [DokumenPendaftaranController::class, 'lihatDokumen'])
        ->name('apps.pendaftaran-magang-mahasiswa.lihat-dokumen');
    Route::post('{kelompokMagang}/update', [PemberkasanPendaftaranController::class, 'update'])
        ->name('apps.pendaftaran-magang-mahasiswa.update')
        ->middleware('can:update-pendaftaran-magang-mahasiswa');
    Route::post('{kelompokMagang}/ajukan-pemberkasan', [PemberkasanPendaftaranController::class, 'ajukanPemberkasan'])
        ->name('apps.pendaftaran-magang-mahasiswa.ajukan-pemberkasan')
        ->middleware('can:update-pendaftaran-magang-mahasiswa');
    Route::post('{kelompokMagang}/simpan-mulai-magang', [UndanganDanMulaiMagangController::class, 'simpanMulaiMagang'])
        ->name('apps.pendaftaran-magang-mahasiswa.simpan-mulai-magang')
        ->middleware('can:update-pendaftaran-magang-mahasiswa');
    Route::post('{kelompokMagang}/setujui', [VerifikasiPemberkasanController::class, 'setujuiPendaftaran'])
        ->name('apps.pendaftaran-magang-mahasiswa.setujui')
        ->middleware('can:acc-pendaftaran-magang-mahasiswa');
    Route::post('{kelompokMagang}/tolak', [VerifikasiPemberkasanController::class, 'tolakPendaftaran'])
        ->name('apps.pendaftaran-magang-mahasiswa.tolak')
        ->middleware('can:reject-pendaftaran-magang-mahasiswa');
    Route::get('{kelompokMagang}/cari-mahasiswa', [UndanganDanMulaiMagangController::class, 'searchMahasiswa'])
        ->name('apps.pendaftaran-magang-mahasiswa.cari-mahasiswa')
        ->middleware('can:update-pendaftaran-magang-mahasiswa');
    Route::post('{kelompokMagang}/invite', [UndanganDanMulaiMagangController::class, 'invite'])
        ->name('apps.pendaftaran-magang-mahasiswa.invite')
        ->middleware('can:update-pendaftaran-magang-mahasiswa');
});

Route::prefix('pendaftaran-magang-administrator')->middleware('can:read-pendaftaran-magang-administrator')->group(function () {
    Route::get('', [PendaftaranMagangAdministratorController::class, 'index'])->name('apps.pendaftaran-magang-administrator');
    Route::get('{kelompokMagang}/show', [PendaftaranMagangAdministratorController::class, 'show'])->name('apps.pendaftaran-magang-administrator.show');
    Route::get('{kelompokMagang}/mahasiswa/{mahasiswa}/dokumen/{jenisDokumen}/embed', [PendaftaranMagangAdministratorController::class, 'embedDokumen'])
        ->name('apps.pendaftaran-magang-administrator.embed-dokumen');
    Route::post('{kelompokMagang}/simpan-rentang-magang', [PendaftaranMagangAdministratorController::class, 'simpanRentangMagang'])
        ->name('apps.pendaftaran-magang-administrator.simpan-rentang-magang');
    Route::post('{kelompokMagang}/simpan-verifikasi-pemberkasan', [PendaftaranMagangAdministratorController::class, 'simpanVerifikasiPemberkasan'])
        ->name('apps.pendaftaran-magang-administrator.simpan-verifikasi-pemberkasan')
        ->middleware('can:acc-pendaftaran-magang-mahasiswa');
    Route::post('{kelompokMagang}/verifikasi-semua-berkas', [PendaftaranMagangAdministratorController::class, 'verifikasiSemuaBerkas'])
        ->name('apps.pendaftaran-magang-administrator.verifikasi-semua-berkas')
        ->middleware('can:acc-pendaftaran-magang-mahasiswa');
    Route::post('{kelompokMagang}/simpan-tahap-1', [PendaftaranMagangAdministratorController::class, 'simpanTahap1'])
        ->name('apps.pendaftaran-magang-administrator.simpan-tahap-1')
        ->middleware('can:acc-pendaftaran-magang-mahasiswa');
    Route::post('{kelompokMagang}/simpan-tahap-2', [PendaftaranMagangAdministratorController::class, 'simpanTahap2'])
        ->name('apps.pendaftaran-magang-administrator.simpan-tahap-2')
        ->middleware('can:acc-pendaftaran-magang-mahasiswa');
});

Route::prefix('plotting-dospem')->middleware('can:read-plotting-dospem')->group(function () {
    Route::get('', [PlottingDospemController::class, 'index'])->name('apps.plotting-dospem');
    Route::get('{kelompokMagang}/show', [PlottingDospemController::class, 'show'])->name('apps.plotting-dospem.show');
    Route::post('{kelompokMagang}/plotting', [PlottingDospemController::class, 'plotting'])
        ->name('apps.plotting-dospem.plotting')
        ->middleware('can:update-plotting-dospem');
    Route::post('publikasikan-semua', [PlottingDospemController::class, 'publikasikanSemua'])
        ->name('apps.plotting-dospem.publikasikan-semua')
        ->middleware('can:publish-plotting-dospem');
    Route::post('{kelompokMagang}/publikasikan', [PlottingDospemController::class, 'publikasikan'])
        ->name('apps.plotting-dospem.publikasikan')
        ->middleware('can:publish-plotting-dospem');
});

Route::prefix('kelompok-magang')->middleware('can:read-kelompok-magang')->group(function () {
    Route::get('', [KelompokMagangMonitoringController::class, 'index'])->name('apps.kelompok-magang');
    Route::get('{kelompokMagang}/show', [KelompokMagangMonitoringController::class, 'show'])
        ->name('apps.kelompok-magang.show');
});

Route::prefix('pembatalan-pendaftaran')->group(function () {
    Route::post('{kelompokMagang}/store', [PembatalanPendaftaranController::class, 'ajukan'])
        ->name('apps.pembatalan-pendaftaran.store')
        ->middleware('can:create-pembatalan-pendaftaran');

    Route::middleware('can:read-pembatalan-pendaftaran')->group(function () {
        Route::get('', [PembatalanPendaftaranController::class, 'index'])->name('apps.pembatalan-pendaftaran');
        Route::get('{pembatalanPendaftaran}/show', [PembatalanPendaftaranController::class, 'show'])
            ->name('apps.pembatalan-pendaftaran.show');
        Route::get('{pembatalanPendaftaran}/unduh-bukti', [PembatalanPendaftaranController::class, 'unduhBukti'])
            ->name('apps.pembatalan-pendaftaran.unduh-bukti');
        Route::post('{pembatalanPendaftaran}/verifikasi', [PembatalanPendaftaranController::class, 'verifikasi'])
            ->name('apps.pembatalan-pendaftaran.verifikasi')
            ->middleware('can:acc-pembatalan-pendaftaran');
    });
});

Route::prefix('pengunduran-anggota')->group(function () {
    Route::post('{kelompokMagang}/ajukan', [PengunduranAnggotaKelompokController::class, 'ajukan'])
        ->name('apps.pengunduran-anggota.ajukan')
        ->middleware('can:create-pengunduran-anggota');

    Route::post('{kelompokMagang}/unduh-template-frmg050', [PengunduranAnggotaKelompokController::class, 'unduhTemplateFrMg050'])
        ->name('apps.pengunduran-anggota.unduh-template-frmg050')
        ->middleware('can:create-pengunduran-anggota');

    Route::get('{pengunduranAnggotaKelompok}/unduh-bukti', [PengunduranAnggotaKelompokController::class, 'unduhBukti'])
        ->name('apps.pengunduran-anggota.unduh-bukti');

    Route::post('{pengunduranAnggotaKelompok}/tandai-dibaca', [PengunduranAnggotaKelompokController::class, 'tandaiDibaca'])
        ->name('apps.pengunduran-anggota.tandai-dibaca')
        ->middleware('can:create-pengunduran-anggota');

    Route::middleware('can:read-pengunduran-anggota')->group(function () {
        Route::get('', [PengunduranAnggotaKelompokController::class, 'index'])->name('apps.pengunduran-anggota');
        Route::get('{pengunduranAnggotaKelompok}/show', [PengunduranAnggotaKelompokController::class, 'show'])
            ->name('apps.pengunduran-anggota.show');
        Route::post('{pengunduranAnggotaKelompok}/verifikasi', [PengunduranAnggotaKelompokController::class, 'verifikasi'])
            ->name('apps.pengunduran-anggota.verifikasi')
            ->middleware('can:acc-pengunduran-anggota');
    });
});
