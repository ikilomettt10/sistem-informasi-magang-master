# Sistem Informasi Magang

Aplikasi web berbasis Laravel untuk mengelola seluruh alur magang mahasiswa, mulai dari pendaftaran, monitoring kegiatan, hingga pemberkasan dan penilaian akhir. Sistem ini mendukung multi-peran dengan hak akses berbeda untuk administrator kampus, dosen, pembimbing lapangan, dan mahasiswa.

## Fitur Utama

### Master Data
- Jurusan dan Program Studi
- Data Mahasiswa dan Dosen
- Data Perusahaan mitra magang
- Jenis Dokumen
- Kuota Dosen per periode magang

### Pendaftaran & Monitoring Magang
- Periode Magang (pengaturan periode aktif)
- Persyaratan Magang dan Surat Izin Prodi
- Pendaftaran Magang (administrator dan mahasiswa)
- Plotting Dosen Pembimbing
- Kelompok Magang
- Pembatalan Pendaftaran dan Pengunduran Anggota
- Visitasi ke lokasi magang

### Kegiatan Magang
- Logbook harian dengan validasi pembimbing lapangan
- Pembimbingan oleh dosen pembimbing
- Jadwal dan pengelolaan Ujian Magang
- Penilaian magang (kriteria, bobot, dan rekapitulasi)

### Pemberkasan
- Pengumpulan dan verifikasi dokumen magang
- Monitoring pemberkasan untuk koordinator prodi dan jurusan
- Ekspor data (PDF/Excel)

### Lainnya
- Daftar Perusahaan untuk mahasiswa memilih lokasi magang
- Manajemen Pengguna dan Role (RBAC)
- Pengaturan Aplikasi (nama, logo, email, template dokumen)
- Panduan penggunaan sistem
- Lupa password melalui email
- Switch role untuk pengguna dengan lebih dari satu peran

## Peran Pengguna

| Peran | Keterangan singkat |
|---|---|
| **Super Admin** | Akses penuh termasuk manajemen role dan pengaturan aplikasi |
| **Koordinator Magang** | Mengelola periode, pendaftaran, plotting, monitoring, dan penilaian |
| **Koordinator Jurusan** | Monitoring pemberkasan tingkat jurusan |
| **Koordinator Prodi** | Monitoring pemberkasan dan persetujuan penilaian tingkat prodi |
| **Admin Prodi** | Persyaratan magang, surat izin prodi, dan pemberkasan prodi |
| **Dosen Pembimbing** | Validasi pembimbingan, ujian, dan penilaian mahasiswa bimbingan |
| **Pembimbing Lapang** | Validasi logbook mahasiswa di perusahaan |
| **Mahasiswa** | Pendaftaran magang, logbook, pembimbingan, ujian, dan pemberkasan |

## Teknologi

- **Backend:** PHP 8.2+, Laravel 11
- **Database:** MySQL
- **Frontend:** Bootstrap 5, Vite, jQuery, DataTables, ApexCharts
- **Paket utama:**
  - [spatie/laravel-permission](https://github.com/spatie/laravel-permission) — manajemen role & permission
  - [barryvdh/laravel-dompdf](https://github.com/barryvdh/laravel-dompdf) — ekspor PDF
  - [maatwebsite/excel](https://github.com/SpartnerNL/Laravel-Excel) — ekspor Excel
  - [simplesoftwareio/simple-qrcode](https://github.com/SimpleSoftwareIO/simple-qrcode) — QR Code

## Persyaratan

- PHP >= 8.2 dengan ekstensi: BCMath, Ctype, Fileinfo, JSON, Mbstring, OpenSSL, PDO, Tokenizer, XML
- Composer
- Node.js & npm
- MySQL 5.7+ / MariaDB 10.3+
- Web server (Apache/Nginx) atau [Laragon](https://laragon.org/) untuk pengembangan lokal

## Instalasi

```bash
# 1. Clone repositori
git clone <URL_REPO>.git
cd sistem-informasi-mki-master-1

# 2. Instal dependensi PHP
composer install

# 3. Instal dependensi frontend
npm install

# 4. Salin dan konfigurasi environment
cp .env.example .env
php artisan key:generate
```

Edit file `.env` dan sesuaikan koneksi database:

```env
DB_DATABASE=sistem_informasi_magang
DB_USERNAME=root
DB_PASSWORD=
```

Buat database kosong di MySQL, lalu jalankan migrasi dan seeder:

```bash
php artisan migrate
php artisan db:seed
php artisan storage:link
```

Build aset frontend:

```bash
# Produksi
npm run build

# Pengembangan (hot reload)
npm run dev
```

Akses aplikasi melalui web server lokal, misalnya `http://sistem-informasi-mki-master-1.test` (Laragon) atau `http://localhost`.

### Konfigurasi Email

Fitur lupa password membutuhkan konfigurasi SMTP di file `.env`. Untuk pengujian lokal, gunakan [Mailpit](https://github.com/axllent/mailpit) atau set `MAIL_MAILER=log`.

## Akun Default (Development)

Setelah menjalankan seeder, tersedia akun Super Admin awal. Lihat kredensial di `database/seeders/UserSeeder.php`.

| Field | Nilai |
|---|---|
| Username | `root` |
| Email | `root@gmail.com` |

> **Catatan:** Ganti password default sebelum deploy ke lingkungan produksi.

## Struktur Direktori Penting

```
app/
├── Http/Controllers/     # Controller per modul
├── Models/               # Model Eloquent
├── Policies/             # Kebijakan otorisasi
├── Services/             # Logika bisnis
└── Support/              # Helper navigasi & utilitas

database/
├── migrations/           # Skema database
└── seeders/              # Data awal (role, permission, setting)

resources/
├── views/                # Blade templates
└── scss/                 # Stylesheet

routes/
└── apps/                 # Route per modul aplikasi
```

## Kolaborasi Git

Repositori menggunakan strategi branch untuk kolaborasi tim:

| Branch | Keterangan |
|---|---|
| `main` | Kode stabil. Hanya menerima perubahan melalui Pull Request |
| `rouf` | Branch kerja Rouf |
| `ardian` | Branch kerja Ardian |

### Alur kerja harian

```bash
# Pindah ke branch pribadi
git checkout rouf   # atau: git checkout ardian

# Simpan perubahan
git add .
git commit -m "Deskripsi perubahan"
git push origin nama-branch-kamu
```

### Sinkronisasi setelah merge ke main

```bash
git pull origin main
git push origin nama-branch-kamu
```

### Aturan penting
1. Jangan melakukan coding langsung di branch `main`.
2. Jika `git push` ditolak (`rejected`), jalankan `git pull origin nama-branch-kamu` terlebih dahulu.
3. Komunikasikan file yang sedang dikerjakan agar tidak terjadi konflik.

## Lisensi

Proyek ini menggunakan lisensi [MIT](https://opensource.org/licenses/MIT).
