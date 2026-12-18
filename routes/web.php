<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PasswordController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\SuratKeluarController;
use App\Http\Controllers\BerkasController;
use App\Http\Controllers\PembatalanController;
use App\Http\Controllers\SuratMasukController;
use App\Http\Controllers\ArsipController;

Route::get('/', fn() => redirect()->route('dashboard'));

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

Route::middleware(['auth', 'active'])->group(function (): void {
    Route::post('/logout', LogoutController::class)->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->middleware('can:dashboard.lihat')
        ->name('dashboard');

    Route::get('/profil/password', [PasswordController::class, 'edit'])
        ->middleware('can:profil.password')
        ->name('profil.password.edit');

    Route::put('/profil/password', [PasswordController::class, 'update'])
        ->middleware('can:profil.password')
        ->name('profil.password.update');

    Route::get('/surat-keluar/ajukan', [SuratKeluarController::class, 'create'])
        ->middleware('can:nomor.ajukan')
        ->name('surat-keluar.create');

    Route::post('/surat-keluar', [SuratKeluarController::class, 'store'])
        ->middleware('can:nomor.ajukan')
        ->name('surat-keluar.store');

    Route::get('/surat-keluar/{suratKeluar}', [SuratKeluarController::class, 'show'])
        ->middleware('can:arsip.lihat')
        ->name('surat-keluar.show');

    Route::post('/surat-keluar/{suratKeluar}/berkas', [BerkasController::class, 'storeSuratKeluar'])
        ->middleware('can:surat-keluar.unggah')
        ->name('berkas.surat-keluar.store');

    Route::post('/surat-keluar/{suratKeluar}/batal', [PembatalanController::class, 'batalkanSuratKeluar'])
        ->middleware('can:surat.batalkan')
        ->name('surat-keluar.batal');

    Route::post('/surat-masuk/{suratMasuk}/batal', [PembatalanController::class, 'batalkanSuratMasuk'])
        ->middleware('can:surat.batalkan')
        ->name('surat-masuk.batal');

    Route::get('/berkas/{berkasSurat}', [BerkasController::class, 'show'])
        ->middleware('can:berkas.akses')
        ->name('berkas.show');

    Route::get('/berkas/{berkasSurat}/unduh', [BerkasController::class, 'download'])
        ->middleware('can:berkas.akses')
        ->name('berkas.unduh');

    Route::get('/surat-masuk/catat', [SuratMasukController::class, 'create'])
        ->middleware('can:surat-masuk.catat')
        ->name('surat-masuk.create');

    Route::get('/surat-masuk/cek-duplikat', [SuratMasukController::class, 'cekDuplikat'])
        ->middleware('can:surat-masuk.catat')
        ->name('surat-masuk.cek-duplikat');

    Route::post('/surat-masuk', [SuratMasukController::class, 'store'])
        ->middleware('can:surat-masuk.catat')
        ->name('surat-masuk.store');

    Route::get('/surat-masuk/{suratMasuk}', [SuratMasukController::class, 'show'])
        ->middleware('can:arsip.lihat')
        ->name('surat-masuk.show');

    Route::get('/arsip', [ArsipController::class, 'index'])
        ->middleware('can:arsip.lihat')
        ->name('arsip.index');
});

Route::middleware('can:pengguna.kelola')->prefix('pengguna')->name('pengguna.')->group(function (): void {
    Route::get('/', [PenggunaController::class, 'index'])->name('index');
    Route::get('/create', [PenggunaController::class, 'create'])->name('create');
    Route::post('/', [PenggunaController::class, 'store'])->name('store');
    Route::get('/{pengguna}/edit', [PenggunaController::class, 'edit'])->name('edit');
    Route::put('/{pengguna}', [PenggunaController::class, 'update'])->name('update');
    Route::patch('/{pengguna}/status', [PenggunaController::class, 'toggleStatus'])->name('status');
    Route::patch('/{pengguna}/password', [PenggunaController::class, 'resetPassword'])->name('password');
});
