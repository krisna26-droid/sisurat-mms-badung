<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PasswordController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\SuratKeluarController;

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
