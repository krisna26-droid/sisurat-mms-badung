# SiSurat MMS Badung

[https://img.shields.io/badge/Laravel-12.x-FF2D20?style=flat&logo=laravel&logoColor=white]
[https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=flat&logo=php&logoColor=white]
[https://img.shields.io/badge/MySQL-InnoDB-4479A1?style=flat&logo=mysql&logoColor=white]
[https://img.shields.io/badge/Tailwind_CSS-Vite-06B6D4?style=flat&logo=tailwindcss&logoColor=white]

**Sistem Digital Penomoran dan Pengarsipan Surat** untuk **Majelis Madya Subak Kabupaten Badung**.

Aplikasi web internal ini menggantikan pencatatan buku agenda manual agar pegawai dapat menerbitkan nomor surat keluar secara otomatis dan mengarsipkan surat masuk maupun surat keluar secara digital dari mana saja (laptop, komputer, maupun perangkat seluler).

---

## Fitur Utama

- **Penomoran Surat Keluar Otomatis & Anti-Duplikasi** — Nomor surat diterbitkan otomatis dan berurutan secara atomik (`SELECT ... FOR UPDATE`) setelah pengguna mengisi data surat (kategori, jenis, perihal, tujuan), tanpa alur persetujuan berjenjang.
- **Pengarsipan Digital Surat Keluar & Surat Masuk** — Unggah foto/dokumen surat (PDF, JPG/JPEG, PNG) ke penyimpanan privat terautentikasi; mendukung pengambilan foto langsung dari kamera HP.
- **Imutabilitas Data** — Nomor surat, data surat, dan berkas arsip yang sudah tersimpan tidak dapat diubah atau dihapus untuk menjaga ketertiban dan keabsahan administrasi.
- **Arsip & Pencarian Cepat** — Penelusuran surat masuk dan surat keluar berdasarkan nomor surat, perihal, pengirim/tujuan, kategori, jenis surat, status, dan rentang tanggal.
- **Hak Akses Berbasis Peran (RBAC)** — Pemisahan kewenangan antara **Administrator** dan **Petugas** melalui relasi `users` → `roles` → `permissions` dengan pengecekan di sisi server (Middleware, Gate, dan Policy).
- **Dashboard Pemantauan** — Akses cepat pengajuan nomor, daftar surat yang masih menunggu unggahan dokumen, serta ringkasan seluruh arsip bagi Administrator.
- **Responsif (Mobile-First)** — Nyaman digunakan oleh pegawai yang sedang bertugas di luar kantor.

> **Batasan Ruang Lingkup:** Sistem ini khusus mengelola penomoran dan pengarsipan surat **Majelis Madya Subak Kabupaten Badung** dan tidak mencakup penomoran surat Dinas Kebudayaan maupun instansi lain.

---

## Peran Pengguna (RBAC)

| Peran | Hak Akses Utama |
| :--- | :--- |
| **Administrator** | Mengelola akun pengguna (tambah, ubah, aktif/nonaktif, reset password), memantau seluruh arsip dan surat tertunda, mengajukan nomor surat, mencatat & mengunggah surat masuk/keluar, serta melihat dan mencari arsip. |
| **Petugas** | Mengajukan nomor surat keluar, mengunggah dokumen surat keluar, mencatat & mengunggah surat masuk, serta melihat dan mencari arsip sesuai hak akses. |

---

## Teknologi yang Digunakan

- **Backend:** PHP 8.2+, Laravel 12
- **Frontend:** Blade Template, HTML5, CSS (Tailwind CSS via Vite)
- **Database:** MySQL (InnoDB, `utf8mb4_unicode_ci`) & phpMyAdmin
- **Zona Waktu & Bahasa:** `Asia/Makassar` (WITA), Bahasa Indonesia (`id`)

---

## Instalasi Lokal

### Prasyarat
- PHP >= 8.2 (beserta ekstensi standar Laravel 12)
- Composer
- Node.js & NPM
- MySQL (Laragon / XAMPP)

### Langkah Setup
1. **Clone repository**
   ```bash
   git clone [https://github.com/krisna26-droid/sisurat-mms-badung.git](https://github.com/krisna26-droid/sisurat-mms-badung.git)
   cd sisurat-mms-badung
   ```

2. **Install dependensi PHP & frontend**
   ```bash
   composer install
   npm install
   ```

3. **Salin file konfigurasi lingkungan**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Buat database MySQL** bernama `sisurat_mms_badung` (`utf8mb4_unicode_ci`) melalui phpMyAdmin, lalu sesuaikan `.env`:
   ```env
   APP_NAME="SiSurat MMS Badung"
   APP_URL=[http://127.0.0.1:8001](http://127.0.0.1:8001)
   APP_TIMEZONE=Asia/Makassar
   APP_LOCALE=id
   APP_FALLBACK_LOCALE=id

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=sisurat_mms_badung
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Jalankan migrasi & seeder**
   ```bash
   php artisan migrate --seed
   ```

6. **Jalankan server pengembangan**
   ```bash
   php artisan serve --port=8001
   npm run dev
   ```
   Akses aplikasi di `http://127.0.0.1:8001`.

---

## Roadmap Modul Pengembangan

- [x] **Setup Awal** — Inisialisasi Laravel 12, MySQL, Vite, dan repository GitHub
- [ ] **M1 Fondasi** — Migration basis data, Eloquent models, konfigurasi penomoran, seeder RBAC & admin awal, layout dasar
- [ ] **M2 Akses** — Login, logout, middleware akun aktif, RBAC (Gate & Policy), halaman galat
- [ ] **M3 Pengguna** — Kelola akun pengguna oleh Administrator
- [ ] **M4 Penomoran** — Pengajuan nomor surat keluar & penerbitan nomor otomatis secara atomik
- [ ] **M5 Arsip Surat Keluar** — Unggah berkas privat & validasi isi berkas
- [ ] **M6 Surat Masuk** — Pencatatan surat masuk beserta unggahan dokumen
- [ ] **M7 Arsip & Dashboard** — Pencarian/filter arsip, detail & streaming berkas aman, dashboard peran
- [ ] **Pengujian** — Black Box Testing, uji perbandingan waktu penomoran, dan User Acceptance Testing (UAT)