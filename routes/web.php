<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PasswordController;
use Illuminate\Support\Facades\Route;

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
});
