<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::where('slug', 'admin')->firstOrFail();
        $petugasRole = Role::where('slug', 'petugas')->firstOrFail();
        $produksi = app()->isProduction();

        // firstOrCreate: menjalankan ulang seeder TIDAK boleh mereset password akun yang sudah dipakai.
        $passwordAdmin = $produksi ? Str::password(14, symbols: false) : 'Admin1234';

        $admin = User::firstOrCreate(
            ['username' => 'admin'],
            [
                'role_id' => $adminRole->id,
                'nama' => 'Administrator MMS Badung',
                'password' => $passwordAdmin,
                'is_active' => true,
            ]
        );

        if ($admin->wasRecentlyCreated && $produksi) {
            $this->command?->warn("Akun admin dibuat dengan password sementara: {$passwordAdmin}");
            $this->command?->warn('Segera masuk dan ganti password melalui menu Ganti Password.');
        }

        // Akun contoh Petugas hanya untuk pengembangan/pengujian lokal, tidak dibuat di produksi.
        if (! $produksi) {
            User::firstOrCreate(
                ['username' => 'petugas'],
                [
                    'role_id' => $petugasRole->id,
                    'nama' => 'Petugas MMS Badung',
                    'password' => 'Petugas1234',
                    'is_active' => true,
                ]
            );
        }
    }
}
