<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::where('slug', 'admin')->firstOrFail();
        $petugasRole = Role::where('slug', 'petugas')->firstOrFail();

        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'role_id' => $adminRole->id,
                'nama' => 'Administrator MMS Badung',
                'password' => 'Admin1234',
                'is_active' => true,
            ]
        );

        // Akun contoh Petugas untuk pengujian lokal
        User::updateOrCreate(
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
