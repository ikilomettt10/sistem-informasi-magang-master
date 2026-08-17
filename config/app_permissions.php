<?php

/**
 * =============================================================================
 * FILE INI: config/app_permissions.php  (buatan project Magang)
 * =============================================================================
 *
 * JANGAN DIBINGUNGKAN dengan config/permission.php (paket Spatie).
 *
 * | File                     | Siapa punya | Untuk apa                                      |
 * |--------------------------|-------------|------------------------------------------------|
 * | permission.php           | Paket Spatie| Pengaturan library (cache, model, nama tabel)  |
 * | app_permissions.php (INI)| Project Magang | Daftar hak akses + pembagian per role (seeder) |
 *
 * Cara pakai singkat:
 * 1. "catalog"  = semua permission yang boleh ada di sistem (nama + label).
 * 2. "roles"    = permission apa saja yang diberikan ke tiap role.
 * 3. Super_Admin tidak perlu ditulis di "roles" — RoleSeeder memberi SEMUA permission.
 *
 * Akses di kode: config('app_permissions.catalog') / config('app_permissions.roles')
 *
 * Setelah mengubah file ini, jalankan di server:
 *   php artisan db:seed --class=PermissionSeeder
 *   php artisan db:seed --class=RoleSeeder
 *   php artisan permission:cache-reset
 *
 * Catatan: RoleSeeder memakai syncPermissions() — daftar di sini MENGGANTI
 * permission role di database (bukan hanya menambah).
 */
return [

    /*
    |--------------------------------------------------------------------------
    | Katalog permission
    |--------------------------------------------------------------------------
    | Daftar lengkap permission aplikasi. Dipakai PermissionSeeder untuk
    | membuat/memastikan record di tabel permissions.
    |
    | name         = kode teknis (dipakai di route middleware can:...)
    | display_name = label yang tampil di UI kelola hak akses
    */
    'catalog' => [
        ['name' => 'read-dashboard', 'display_name' => 'Lihat Dashboard'],
        ['name' => 'manage-magang', 'display_name' => 'Kelola Magang'],
        ['name' => 'view-magang', 'display_name' => 'Lihat Magang'],
        ['name' => 'read-visitasi', 'display_name' => 'Lihat Visitasi'],
        ['name' => 'create-visitasi', 'display_name' => 'Buat Visitasi'],
        ['name' => 'update-visitasi', 'display_name' => 'Ubah Visitasi'],
        ['name' => 'delete-visitasi', 'display_name' => 'Hapus Visitasi'],
        ['name' => 'publish-visitasi', 'display_name' => 'Publish Visitasi'],
        ['name' => 'create-logbook', 'display_name' => 'Buat Logbook'],
        ['name' => 'update-logbook', 'display_name' => 'Ubah Logbook'],
        ['name' => 'delete-logbook', 'display_name' => 'Hapus Logbook'],
        ['name' => 'validate-logbook', 'display_name' => 'Validasi Logbook'],
        ['name' => 'read-logbook', 'display_name' => 'Lihat Logbook'],
        ['name' => 'read-pemberkasan', 'display_name' => 'Lihat Pemberkasan'],
        ['name' => 'update-pemberkasan', 'display_name' => 'Ubah Pemberkasan'],
        ['name' => 'validate-pemberkasan', 'display_name' => 'Validasi Pemberkasan'],
        ['name' => 'read-surat-izin-prodi', 'display_name' => 'Lihat Surat Izin Prodi'],
        ['name' => 'create-surat-izin-prodi', 'display_name' => 'Buat Surat Izin Prodi'],
        ['name' => 'update-surat-izin-prodi', 'display_name' => 'Ubah Surat Izin Prodi'],
        ['name' => 'create-pembimbingan', 'display_name' => 'Buat Pembimbingan'],
        ['name' => 'update-pembimbingan', 'display_name' => 'Ubah Pembimbingan'],
        ['name' => 'delete-pembimbingan', 'display_name' => 'Hapus Pembimbingan'],
        ['name' => 'validate-pembimbingan', 'display_name' => 'Validasi Pembimbingan'],
        ['name' => 'read-pembimbingan', 'display_name' => 'Lihat Pembimbingan'],
        ['name' => 'read-penilaian', 'display_name' => 'Lihat Penilaian'],
        ['name' => 'create-penilaian', 'display_name' => 'Input Penilaian'],
        ['name' => 'update-penilaian', 'display_name' => 'Edit Penilaian'],
        ['name' => 'validate-penilaian', 'display_name' => 'Validasi Penilaian'],
        ['name' => 'read-setting', 'display_name' => 'Lihat Pengaturan'],
        ['name' => 'update-setting', 'display_name' => 'Ubah Pengaturan'],
        ['name' => 'read-jurusan', 'display_name' => 'Lihat Jurusan'],
        ['name' => 'create-jurusan', 'display_name' => 'Buat Jurusan'],
        ['name' => 'update-jurusan', 'display_name' => 'Ubah Jurusan'],
        ['name' => 'delete-jurusan', 'display_name' => 'Hapus Jurusan'],
        ['name' => 'read-program-studi', 'display_name' => 'Lihat Program Studi'],
        ['name' => 'create-program-studi', 'display_name' => 'Buat Program Studi'],
        ['name' => 'update-program-studi', 'display_name' => 'Ubah Program Studi'],
        ['name' => 'delete-program-studi', 'display_name' => 'Hapus Program Studi'],
        ['name' => 'read-mahasiswa', 'display_name' => 'Lihat Mahasiswa'],
        ['name' => 'create-mahasiswa', 'display_name' => 'Tambah Mahasiswa'],
        ['name' => 'update-mahasiswa', 'display_name' => 'Ubah Mahasiswa'],
        ['name' => 'delete-mahasiswa', 'display_name' => 'Hapus Mahasiswa'],
        ['name' => 'import-mahasiswa', 'display_name' => 'Import Mahasiswa'],
        ['name' => 'read-dosen', 'display_name' => 'Lihat Dosen'],
        ['name' => 'create-dosen', 'display_name' => 'Tambah Dosen'],
        ['name' => 'update-dosen', 'display_name' => 'Ubah Dosen'],
        ['name' => 'delete-dosen', 'display_name' => 'Hapus Dosen'],
        ['name' => 'import-dosen', 'display_name' => 'Import Dosen'],
        ['name' => 'read-perusahaan', 'display_name' => 'Lihat Perusahaan'],
        ['name' => 'create-perusahaan', 'display_name' => 'Tambah Perusahaan'],
        ['name' => 'update-perusahaan', 'display_name' => 'Ubah Perusahaan'],
        ['name' => 'delete-perusahaan', 'display_name' => 'Hapus Perusahaan'],
        ['name' => 'import-perusahaan', 'display_name' => 'Import Perusahaan'],
        ['name' => 'read-jenis-dokumen', 'display_name' => 'Lihat Jenis Dokumen'],
        ['name' => 'create-jenis-dokumen', 'display_name' => 'Buat Jenis Dokumen'],
        ['name' => 'update-jenis-dokumen', 'display_name' => 'Ubah Jenis Dokumen'],
        ['name' => 'delete-jenis-dokumen', 'display_name' => 'Hapus Jenis Dokumen'],
        ['name' => 'read-kuota', 'display_name' => 'Lihat Kuota'],
        ['name' => 'update-kuota', 'display_name' => 'Ubah Kuota'],
        ['name' => 'read-periode-magang', 'display_name' => 'Lihat Periode Magang'],
        ['name' => 'create-periode-magang', 'display_name' => 'Tambah Periode Magang'],
        ['name' => 'update-periode-magang', 'display_name' => 'Ubah Periode Magang'],
        ['name' => 'delete-periode-magang', 'display_name' => 'Hapus Periode Magang'],
        ['name' => 'change-periode-magang', 'display_name' => 'Pilih Periode Magang'],
        ['name' => 'read-daftar-perusahaan', 'display_name' => 'Lihat Daftar Perusahaan'],
        ['name' => 'read-pendaftaran-magang-mahasiswa', 'display_name' => 'Lihat Pendaftaran Magang Mahasiswa'],
        ['name' => 'read-pendaftaran-magang-administrator', 'display_name' => 'Lihat Pendaftaran Magang Administrator'],
        ['name' => 'create-pendaftaran-magang-mahasiswa', 'display_name' => 'Buat Pendaftaran Magang Mahasiswa'],
        ['name' => 'update-pendaftaran-magang-mahasiswa', 'display_name' => 'Ubah Pendaftaran Magang Mahasiswa'],
        ['name' => 'acc-pendaftaran-magang-mahasiswa', 'display_name' => 'Setujui Pendaftaran Magang Mahasiswa'],
        ['name' => 'reject-pendaftaran-magang-mahasiswa', 'display_name' => 'Tolak Pendaftaran Magang Mahasiswa'],
        ['name' => 'read-plotting-dospem', 'display_name' => 'Lihat Plotting Dospem'],
        ['name' => 'update-plotting-dospem', 'display_name' => 'Ubah Plotting Dospem'],
        ['name' => 'publish-plotting-dospem', 'display_name' => 'Publish Plotting Dospem'],
        ['name' => 'read-kelompok-magang', 'display_name' => 'Lihat Kelompok Magang'],
        ['name' => 'read-pembatalan-pendaftaran', 'display_name' => 'Lihat Pembatalan Pendaftaran'],
        ['name' => 'create-pembatalan-pendaftaran', 'display_name' => 'Ajukan Pembatalan Pendaftaran'],
        ['name' => 'acc-pembatalan-pendaftaran', 'display_name' => 'Verifikasi Pembatalan Pendaftaran'],
        ['name' => 'read-pengunduran-anggota', 'display_name' => 'Lihat Pengunduran Anggota Kelompok'],
        ['name' => 'create-pengunduran-anggota', 'display_name' => 'Ajukan Pengunduran Anggota Kelompok'],
        ['name' => 'acc-pengunduran-anggota', 'display_name' => 'Verifikasi Pengunduran Anggota'],
        ['name' => 'read-jadwal-ujian', 'display_name' => 'Lihat Jadwal Ujian'],
        ['name' => 'create-jadwal-ujian', 'display_name' => 'Buat Jadwal Ujian'],
        ['name' => 'update-jadwal-ujian', 'display_name' => 'Ubah Jadwal Ujian'],
        ['name' => 'delete-jadwal-ujian', 'display_name' => 'Hapus Jadwal Ujian'],
        ['name' => 'validate-jadwal-ujian', 'display_name' => 'Validasi Jadwal Ujian'],
        ['name' => 'manage-revisi-ujian', 'display_name' => 'Kelola Revisi Ujian'],
        ['name' => 'read-users', 'display_name' => 'Lihat Users'],
        ['name' => 'create-users', 'display_name' => 'Tambah Users'],
        ['name' => 'update-users', 'display_name' => 'Ubah Users'],
        ['name' => 'delete-users', 'display_name' => 'Hapus Users'],
        ['name' => 'read-permissions', 'display_name' => 'Baca Hak Akses'],
        ['name' => 'change-permissions', 'display_name' => 'Ubah Hak Akses'],
        ['name' => 'read-roles', 'display_name' => 'Lihat Role'],
        ['name' => 'create-roles', 'display_name' => 'Buat Role'],
        ['name' => 'update-roles', 'display_name' => 'Ubah Role'],
        ['name' => 'delete-roles', 'display_name' => 'Hapus Role'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Pembagian permission per role
    |--------------------------------------------------------------------------
    | Key = nama role (harus sama dengan di database roles).
    | Value = daftar name permission dari "catalog" di atas.
    |
    | Super_Admin sengaja tidak ada di sini — RoleSeeder memberi semua permission.
    */
    'roles' => [
        'Koordinator_Magang' => [
            'read-dashboard',
            'manage-magang',
            'view-magang',
            'read-pendaftaran-magang-mahasiswa',
            'read-pendaftaran-magang-administrator',
            'read-visitasi',
            'create-visitasi',
            'update-visitasi',
            'delete-visitasi',
            'publish-visitasi',
            'create-logbook',
            'update-logbook',
            'delete-logbook',
            'validate-logbook',
            'read-logbook',
            'read-pemberkasan',
            'validate-pemberkasan',
            'create-pembimbingan',
            'update-pembimbingan',
            'delete-pembimbingan',
            'validate-pembimbingan',
            'read-pembimbingan',
            'read-penilaian',
            'create-penilaian',
            'update-penilaian',
            'validate-penilaian',
            'read-jadwal-ujian',
            'create-jadwal-ujian',
            'update-jadwal-ujian',
            'delete-jadwal-ujian',
            'validate-jadwal-ujian',
            'manage-revisi-ujian',
            'read-setting',
            'update-setting',
            'read-jurusan',
            'update-jurusan',
            'read-program-studi',
            'create-program-studi',
            'update-program-studi',
            'delete-program-studi',
            'read-mahasiswa',
            'create-mahasiswa',
            'update-mahasiswa',
            'delete-mahasiswa',
            'import-mahasiswa',
            'read-dosen',
            'create-dosen',
            'update-dosen',
            'delete-dosen',
            'import-dosen',
            'read-perusahaan',
            'create-perusahaan',
            'update-perusahaan',
            'delete-perusahaan',
            'import-perusahaan',
            'read-jenis-dokumen',
            'create-jenis-dokumen',
            'update-jenis-dokumen',
            'delete-jenis-dokumen',
            'read-kuota',
            'update-kuota',
            'read-periode-magang',
            'update-periode-magang',
            'acc-pendaftaran-magang-mahasiswa',
            'reject-pendaftaran-magang-mahasiswa',
            'read-plotting-dospem',
            'update-plotting-dospem',
            'publish-plotting-dospem',
            'read-kelompok-magang',
            'read-pembatalan-pendaftaran',
            'acc-pembatalan-pendaftaran',
            'read-pengunduran-anggota',
            'acc-pengunduran-anggota',
            'read-users',
            'create-users',
            'update-users',
        ],

        'Koordinator_Jurusan' => [
            'read-dashboard',
            'view-magang',
            'read-logbook',
            'read-pembimbingan',
            'read-jadwal-ujian',
            'read-visitasi',
            'read-penilaian',
            'read-pemberkasan',
            'read-jurusan',
            'read-program-studi',
            'read-dosen',
            'read-perusahaan',
        ],

        'Koordinator_Prodi' => [
            'read-dashboard',
            'view-magang',
            'read-kuota',
            'update-kuota',
            'read-periode-magang',
            'read-pendaftaran-magang-mahasiswa',
            'read-pendaftaran-magang-administrator',
            'read-logbook',
            'read-pembimbingan',
            'read-jadwal-ujian',
            'read-visitasi',
            'read-penilaian',
            'validate-penilaian',
            'read-pemberkasan',
        ],

        // Admin_prodi: no perusahaan CRUD (Koordinator Magang + Super Admin only)
        'Admin_prodi' => [
            'read-dashboard',
            'view-magang',
            'read-periode-magang',
            'read-pemberkasan',
            'validate-pemberkasan',
            'read-surat-izin-prodi',
            'create-surat-izin-prodi',
            'update-surat-izin-prodi',
            'read-mahasiswa',
            'create-mahasiswa',
            'update-mahasiswa',
            'delete-mahasiswa',
            'import-mahasiswa',
            'read-dosen',
            'create-dosen',
            'update-dosen',
            'delete-dosen',
            'import-dosen',
            'read-jenis-dokumen',
            'create-jenis-dokumen',
            'update-jenis-dokumen',
            'delete-jenis-dokumen',
            'read-kuota',
            'update-kuota',
        ],

        'Dosen_Pembimbing' => [
            'read-dashboard',
            'view-magang',
            'read-logbook',
            'validate-logbook',
            'read-pembimbingan',
            'validate-pembimbingan',
            'read-jadwal-ujian',
            'create-jadwal-ujian',
            'update-jadwal-ujian',
            'validate-jadwal-ujian',
            'manage-revisi-ujian',
            'read-penilaian',
            'create-penilaian',
            'update-penilaian',
            'read-visitasi',
            'update-visitasi',
        ],

        'Pembimbing_Lapang' => [
            'read-dashboard',
            'view-magang',
            'read-logbook',
            'validate-logbook',
            'read-penilaian',
            'create-penilaian',
            'update-penilaian',
        ],

        'Mahasiswa' => [
            'read-dashboard',
            'read-daftar-perusahaan',
            'read-pendaftaran-magang-mahasiswa',
            'create-pendaftaran-magang-mahasiswa',
            'update-pendaftaran-magang-mahasiswa',
            'create-pembatalan-pendaftaran',
            'create-pengunduran-anggota',
            'create-logbook',
            'update-logbook',
            'delete-logbook',
            'read-logbook',
            'create-pembimbingan',
            'update-pembimbingan',
            'delete-pembimbingan',
            'read-pembimbingan',
            'read-jadwal-ujian',
            'create-jadwal-ujian',
            'update-jadwal-ujian',
            'read-pemberkasan',
            'update-pemberkasan',
            'read-penilaian',
        ],
    ],

];
