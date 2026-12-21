<?php

namespace App\Providers;

use App\Models\BerkasSurat;
use App\Models\User;
use App\Policies\BerkasPolicy;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Daftar slug hak akses yang didaftarkan sebagai Gate (PRD bagian 4).
     * Sumber kebenaran pemetaan peran → hak akses tetap tabel role_permission.
     */
    public const PERMISSIONS = [
        'dashboard.lihat',
        'dashboard.pantau-semua',
        'nomor.ajukan',
        'surat-keluar.unggah',
        'surat-masuk.catat',
        'arsip.lihat',
        'berkas.akses',
        'surat.batalkan',
        'pengguna.kelola',
        'profil.password',
    ];

    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::defaultView('pagination.default');

        Gate::policy(BerkasSurat::class, BerkasPolicy::class);

        foreach (self::PERMISSIONS as $slug) {
            Gate::define($slug, fn (User $user): bool => $user->is_active && $user->hasPermission($slug));
        }
    }
}
