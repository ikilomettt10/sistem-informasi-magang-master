Berikut adalah draf panduan kolaborasi yang sudah disederhanakan, disesuaikan dengan alur cepat (jalan pintas) yang kita diskusikan, dan diformat khusus agar rapi saat kamu *copy-paste* ke dalam file `README.md` di GitHub.

***

# Panduan Kolaborasi Git - Sistem Informasi Magang

Repositori ini menggunakan strategi **3 Branch** untuk mempermudah kolaborasi tim pengembangan Sistem Informasi Monitoring Magang berbasis Laravel.

### Struktur Branch
* **`main`**: Branch utama yang berisi kode stabil dan final. **Dilarang keras** melakukan *coding* atau edit file langsung di branch ini. Branch ini dikunci (Protected) dan hanya bisa menerima kode melalui *Pull Request*.
* **`rouf`**: Ruang kerja khusus untuk Rouf.
* **`ardian`**: Ruang kerja khusus untuk Ardian.

---

## TAHAP 1: Persiapan Proyek (Setup Awal)

*Bagian A hanya dilakukan oleh Pemilik Repositori (Rouf).*

**A. Inisialisasi Repositori (Sudah Selesai)**
1. Membuat repositori di GitHub.
2. Melakukan `git init`, `add`, `commit`, dan `push` folder Laravel lokal ke branch `main`.
3. Membuat branch `rouf` dan `ardian`.
4. Mengaktifkan *Branch Protection Rule* pada `main` (Wajib Pull Request & 1 Approval).
5. Mengundang kolaborator ke repositori.

**B. Persiapan di Komputer Kolaborator (Oleh Ardian)**
Ardian wajib menjalankan perintah berikut di terminal komputernya untuk memulai pengerjaan:
```bash
# 1. Unduh proyek ke komputer lokal
git clone URL_REPO_GITHUB.git

# 2. Masuk ke folder proyek
cd sistem-informasi-mki-master-1

# 3. Instal dependensi framework Laravel
composer install

# 4. Siapkan file environment
cp .env.example .env
php artisan key:generate
```
*(Catatan: Buat database di MySQL lokal dan sesuaikan nama database pada file `.env`)*

---

## TAHAP 2: Siklus Kerja Harian (Coding)

Ini adalah alur wajib yang dilakukan sehari-hari saat menulis kode. Pastikan selalu bekerja di branch masing-masing!

**1. Masuk ke Branch Pribadi**
Buka terminal VS Code dan pastikan kamu berada di ruang kerjamu:
```bash
# Untuk Rouf:
git checkout rouf

# Untuk Ardian:
git checkout ardian
```

**2. Tulis Kode dan Simpan Perubahan**
Setelah selesai mengerjakan fitur atau perbaikan, simpan ke Git lokal:
```bash
git add .
git commit -m "Deskripsikan perubahan di sini (contoh: Membuat fitur login admin)"
```

**3. Unggah ke GitHub**
Kirim hasil kerjamu ke branch pribadimu di server GitHub:
```bash
git push origin nama-branch-kamu
```

---

## TAHAP 3: Memadukan Kode (Pull Request)

Lakukan tahap ini setiap kali satu fitur selesai dikerjakan agar kode segera terpusat di `main` dan tidak terlalu lama menumpuk.

1. Buka halaman repositori di GitHub.
2. Klik tombol **Compare & pull request** yang muncul setelah kamu melakukan *push*.
3. Pastikan arah penggabungan sudah benar: `base: main` <- `compare: rouf` (atau `ardian`).
4. Beri judul yang jelas dan klik **Create pull request**.
5. **Review & Approve:** Minta rekan kerjamu untuk membuka Pull Request tersebut, melihat perubahan di tab *Files changed*, lalu memberikan **Approve**.
6. Setelah di-approve, tombol **Merge pull request** akan berwarna hijau. Klik tombol tersebut untuk memadukan kodemu ke `main`.

---

## TAHAP 4: Sinkronisasi Wajib (Jalan Pintas)

**SANGAT PENTING:** Setelah kode berhasil di-merge ke `main` di GitHub, **kedua anggota tim** wajib memperbarui kode di laptop masing-masing agar tidak terjadi bentrok (*conflict*).

Jalankan perintah ini di terminal VS Code sambil tetap berada di dalam branch pribadi (`rouf` atau `ardian`):

```bash
# 1. Tarik dan otomatis gabungkan pembaruan dari main GitHub ke branch kamu
git pull origin main

# 2. Unggah hasil pembaruan tersebut agar branch pribadimu di GitHub ikut terupdate
git push origin nama-branch-kamu
```
Setelah langkah ini, komputermu sudah memiliki versi kode yang paling baru dan kamu siap kembali ke **Tahap 2** untuk membuat fitur selanjutnya.

---

### ⚠️ Aturan Emas (Golden Rules)
1. **Jangan pernah *coding* di branch `main`.** Akses branch `main` di lokal (`git checkout main`) hanya digunakan jika ingin mendemonstrasikan aplikasi yang sudah stabil (misalnya saat bimbingan Tugas Akhir).
2. Jika menemui *error* merah saat melakukan `git push` bertuliskan `[rejected] fetch first`, itu artinya branch-mu tertinggal. Lakukan `git pull origin nama-branch-kamu` terlebih dahulu, lalu lakukan `git push` kembali.
3. Selalu komunikasikan file apa yang sedang dikerjakan agar tidak mengedit baris kode yang sama di waktu yang bersamaan.
