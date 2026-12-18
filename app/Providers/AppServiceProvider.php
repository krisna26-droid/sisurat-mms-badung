<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use App\Models\BerkasSurat;
use App\Policies\BerkasPolicy;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $permissions = [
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

        foreach ($permissions as $slug) {
            Gate::define($slug, fn(User $user): bool => $user->is_active && $user->hasPermission($slug));
            Gate::policy(BerkasSurat::class, BerkasPolicy::class);
        }
    }
}
