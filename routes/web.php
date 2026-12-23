<?php

use App\Http\Controllers\ArsipController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\BerkasController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\PembatalanController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\SuratKeluarController;
use App\Http\Controllers\SuratMasukController;
use Illuminate\Support\Facades\Route;

// Halaman publik; pengguna yang sudah masuk diarahkan ke dashboard (lihat bootstrap/app.php).
Route::middleware('guest')->group(function (): void {
    Route::get('/', BerandaController::class)->name('beranda');
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

/*
| Seluruh rute operasional wajib login dan akun aktif (PRD bagian 7).
| Tidak ada rute ubah/hapus untuk surat maupun berkas (Proposal 1.5.1).
*/
Route::middleware(['auth', 'active'])->group(function (): void {
    Route::post('/logout', LogoutController::class)->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->middleware('can:dashboard.lihat')
        ->name('dashboard');

    // Profil: ganti password mandiri (FR-13)
    Route::middleware('can:profil.password')->group(function (): void {
        Route::get('/profil/password', [PasswordController::class, 'edit'])->name('profil.password.edit');
        Route::put('/profil/password', [PasswordController::class, 'update'])->name('profil.password.update');
    });

    // Surat keluar: pengajuan nomor, detail, unggah berkas, pembatalan
    Route::get('/surat-keluar/ajukan', [SuratKeluarController::class, 'create'])
        ->middleware('can:nomor.ajukan')
        ->name('surat-keluar.create');

    Route::post('/surat-keluar', [SuratKeluarController::class, 'store'])
        ->middleware('can:nomor.ajukan')
        ->name('surat-keluar.store');

    Route::get('/surat-keluar/{suratKeluar}', [SuratKeluarController::class, 'show'])
        ->middleware('can:arsip.lihat')
        ->whereNumber('suratKeluar')
        ->name('surat-keluar.show');

    Route::post('/surat-keluar/{suratKeluar}/berkas', [BerkasController::class, 'storeSuratKeluar'])
        ->middleware('can:surat-keluar.unggah')
        ->whereNumber('suratKeluar')
        ->name('berkas.surat-keluar.store');

    Route::post('/surat-keluar/{suratKeluar}/batal', [PembatalanController::class, 'batalkanSuratKeluar'])
        ->middleware('can:surat.batalkan')
        ->whereNumber('suratKeluar')
        ->name('surat-keluar.batal');

    // Surat masuk: pencatatan, cek duplikat, detail, pembatalan
    Route::get('/surat-masuk/catat', [SuratMasukController::class, 'create'])
        ->middleware('can:surat-masuk.catat')
        ->name('surat-masuk.create');

    Route::get('/surat-masuk/cek-duplikat', [SuratMasukController::class, 'cekDuplikat'])
        ->middleware(['can:surat-masuk.catat', 'throttle:60,1'])
        ->name('surat-masuk.cek-duplikat');

    Route::post('/surat-masuk', [SuratMasukController::class, 'store'])
        ->middleware('can:surat-masuk.catat')
        ->name('surat-masuk.store');

    Route::get('/surat-masuk/{suratMasuk}', [SuratMasukController::class, 'show'])
        ->middleware('can:arsip.lihat')
        ->whereNumber('suratMasuk')
        ->name('surat-masuk.show');

    Route::post('/surat-masuk/{suratMasuk}/batal', [PembatalanController::class, 'batalkanSuratMasuk'])
        ->middleware('can:surat.batalkan')
        ->whereNumber('suratMasuk')
        ->name('surat-masuk.batal');

    // Berkas privat: pratinjau & unduh lewat controller terautentikasi
    Route::get('/berkas/{berkasSurat}', [BerkasController::class, 'show'])
        ->middleware('can:berkas.akses')
        ->whereNumber('berkasSurat')
        ->name('berkas.show');

    Route::get('/berkas/{berkasSurat}/unduh', [BerkasController::class, 'download'])
        ->middleware('can:berkas.akses')
        ->whereNumber('berkasSurat')
        ->name('berkas.unduh');

    // Arsip bersama (K-09)
    Route::get('/arsip', [ArsipController::class, 'index'])
        ->middleware('can:arsip.lihat')
        ->name('arsip.index');

    // Manajemen pengguna (khusus Administrator)
    Route::middleware('can:pengguna.kelola')
        ->prefix('pengguna')
        ->name('pengguna.')
        ->group(function (): void {
            Route::get('/', [PenggunaController::class, 'index'])->name('index');
            Route::get('/tambah', [PenggunaController::class, 'create'])->name('create');
            Route::post('/', [PenggunaController::class, 'store'])->name('store');
            Route::get('/{pengguna}/edit', [PenggunaController::class, 'edit'])->whereNumber('pengguna')->name('edit');
            Route::put('/{pengguna}', [PenggunaController::class, 'update'])->whereNumber('pengguna')->name('update');
            Route::patch('/{pengguna}/status', [PenggunaController::class, 'toggleStatus'])->whereNumber('pengguna')->name('status');
            Route::patch('/{pengguna}/reset-password', [PenggunaController::class, 'resetPassword'])->whereNumber('pengguna')->name('password');
        });
});
