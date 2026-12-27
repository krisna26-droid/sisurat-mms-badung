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
   git clone https://github.com/krisna26-droid/sisurat-mms-badung.git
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
   APP_URL=http://127.0.0.1:8001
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

## Alur Masuk

- `/` halaman pembuka publik. Pengguna yang sudah masuk langsung diarahkan ke dashboard.
- `/login` tetap dapat dibuka langsung. Halaman terproteksi tanpa sesi diarahkan ke sini, lalu kembali ke tujuan semula setelah masuk.
- Logout mengakhiri sesi dan kembali ke halaman pembuka.

---

## Impor Buku Agenda

Memindahkan catatan surat keluar dari buku agenda manual tanpa menerbitkan nomor baru. Berkas CSV memuat data asli, jadi simpan di `storage/app/private` (diabaikan Git).

```bash
php artisan arsip:impor-agenda storage/app/private/agenda-surat-keluar-2026.csv            # periksa saja
php artisan arsip:impor-agenda storage/app/private/agenda-surat-keluar-2026.csv --simpan   # simpan
```

- Kolom: `no,nomor_surat,tanggal_pengiriman,tanggal_surat,tujuan,perihal,kode_jenis,kategori,catatan`.
- Surat masuk ke arsip dengan status Terarsip tanpa berkas, dan nomor berikutnya melanjutkan nomor terakhir di buku.
- Bila ada nomor yang sudah dipakai surat lain, tidak ada data yang disimpan. Perintah aman dijalankan ulang.

---

## Panduan Tampilan

- Lambang resmi: `public/images/logo.png` (berkas asli, jangan diubah). Tampilan memakai turunan yang diperkecil: `logo-256.webp`, `logo-180.png`, dan `favicon.ico`. Bila lambang diganti, buat ulang ketiganya.
- Token warna, bentuk, dan kelas komponen (`btn`, `field-input`, `panel`, `table-data`, `status`, `alert`) ada di `resources/css/app.css`. Jangan menulis kode warna langsung di view.
- Huruf: Plus Jakarta Sans, disajikan dari `resources/fonts` (tanpa CDN).
- Ikon: Lucide lewat `<x-icon name="..." />`. Menu utama hanya diatur di `resources/views/components/nav-menu.blade.php`.
- Setelah mengubah view atau CSS, jalankan `npm run build` (atau `npm run dev` saat pengembangan).

---

## Pengujian

```bash
# Cepat (SQLite in-memory, sesuai phpunit.xml)
php artisan test

# Wajib sebelum rilis: jalankan juga di MySQL/MariaDB.
# SQLite menganggap nama kolom yang salah sebagai teks biasa, sehingga bug seperti
# kolom yang tidak ada bisa lolos di SQLite tetapi error di MySQL.
# Buat dulu database kosong sisurat_test (utf8mb4_unicode_ci), lalu (PowerShell):
$env:DB_CONNECTION="mysql"; $env:DB_DATABASE="sisurat_test"; php artisan test
```

---

## Checklist Go-Live (Shared Hosting)

- PHP 8.2+ dengan ekstensi `pdo_mysql`, `mbstring`, `fileinfo`, `openssl`.
- `.env` produksi: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` sesuai domain (https), `SESSION_SECURE_COOKIE=true` bila memakai HTTPS.
- Batas unggah PHP minimal `upload_max_filesize=5M` dan `post_max_size=26M` (5 berkas × 5 MB). Di cPanel: *MultiPHP INI Editor*.
- `php artisan migrate --force --seed` sekali saja. Di produksi, seeder membuat akun `admin` dengan password acak yang dicetak di terminal (tidak ada akun demo `petugas`). Segera ganti lewat menu Ganti Password.
- Format nomor mengikuti buku agenda MMS: `14/MMS/II/2026` untuk surat umum dan `15/SK/MMS/II/2026` untuk Surat Keputusan, satu urutan untuk semua surat, reset ke `01` setiap 1 Januari.
- K-03: bila go-live masih di tahun yang sama dengan buku agenda, isi `PENOMORAN_COUNTER_AWAL` dengan nomor terakhir di buku dan `PENOMORAN_TAHUN_COUNTER_AWAL` dengan tahunnya, **sebelum** nomor pertama diterbitkan. Nilai ini hanya dipakai saat tabel `penomoran_counter` masih kosong, jadi jangan menguji penomoran di database produksi sebelum go-live. Bila go-live di tahun berikutnya, biarkan kosong.
- `npm run build`, lalu `php artisan config:cache route:cache view:cache`.
- Folder `storage/` dan `bootstrap/cache/` harus dapat ditulis. Berkas surat tersimpan di `storage/app/private` dan hanya dapat dibuka lewat aplikasi; jangan jalankan `php artisan storage:link` untuk berkas ini.

---

## Status Modul

- [x] **M1 Fondasi** — Migration, model imutabel, konfigurasi penomoran, seeder RBAC & admin awal
- [x] **M2 Akses** — Login (rate limit 5/menit), logout, middleware akun aktif, RBAC Gate & Policy, halaman galat berbahasa Indonesia
- [x] **M3 Pengguna** — Kelola akun, proteksi admin aktif terakhir, pencabutan sesi & cookie "Ingat saya"
- [x] **M4 Penomoran** — Penerbitan atomik (`SELECT ... FOR UPDATE`), idempotensi token, reset tahunan WITA
- [x] **M5 Arsip Surat Keluar** — Unggah 1–5 berkas privat, validasi MIME dari isi berkas, pembatalan khusus Admin
- [x] **M6 Surat Masuk** — Pencatatan atomik beserta berkas, peringatan duplikat
- [x] **M7 Arsip & Dashboard** — Pencarian/filter arsip, dashboard per peran
- [ ] **Pengujian lapangan** — Black Box Testing di hosting, uji perbandingan waktu penomoran, UAT
