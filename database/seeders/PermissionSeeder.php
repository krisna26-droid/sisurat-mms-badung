<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            ['slug' => 'dashboard.lihat', 'nama' => 'Lihat Dashboard', 'deskripsi' => 'Melihat halaman dashboard'],
            ['slug' => 'dashboard.pantau-semua', 'nama' => 'Pantau Seluruh Arsip', 'deskripsi' => 'Melihat ringkasan dan daftar tertunda seluruh pengguna'],
            ['slug' => 'nomor.ajukan', 'nama' => 'Ajukan Nomor Surat', 'deskripsi' => 'Mengajukan nomor surat keluar'],
            ['slug' => 'surat-keluar.unggah', 'nama' => 'Unggah Berkas Surat Keluar', 'deskripsi' => 'Mengunggah berkas surat keluar'],
            ['slug' => 'surat-masuk.catat', 'nama' => 'Catat Surat Masuk', 'deskripsi' => 'Mencatat dan mengunggah surat masuk'],
            ['slug' => 'arsip.lihat', 'nama' => 'Lihat dan Cari Arsip', 'deskripsi' => 'Melihat dan mencari seluruh arsip surat'],
            ['slug' => 'berkas.akses', 'nama' => 'Akses Berkas Surat', 'deskripsi' => 'Pratinjau dan unduh berkas surat'],
            ['slug' => 'surat.batalkan', 'nama' => 'Batalkan Surat', 'deskripsi' => 'Membatalkan surat keluar atau surat masuk'],
            ['slug' => 'pengguna.kelola', 'nama' => 'Kelola Pengguna', 'deskripsi' => 'Menambah, mengubah, menonaktifkan, dan mereset password akun'],
            ['slug' => 'profil.password', 'nama' => 'Ganti Password Sendiri', 'deskripsi' => 'Mengganti password akun sendiri'],
        ];

        foreach ($permissions as $item) {
            Permission::updateOrCreate(['slug' => $item['slug']], $item);
        }

        $admin = Role::where('slug', 'admin')->firstOrFail();
        $petugas = Role::where('slug', 'petugas')->firstOrFail();

        $semuaId = Permission::pluck('id')->all();
        $admin->permissions()->sync($semuaId);

        $hakPetugas = Permission::whereIn('slug', [
            'dashboard.lihat',
            'nomor.ajukan',
            'surat-keluar.unggah',
            'surat-masuk.catat',
            'arsip.lihat',
            'berkas.akses',
            'profil.password',
        ])->pluck('id')->all();
        $petugas->permissions()->sync($hakPetugas);
    }
}
