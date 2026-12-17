<?php

namespace Database\Seeders;

use App\Models\JenisSurat;
use Illuminate\Database\Seeder;

class JenisSuratSeeder extends Seeder
{
    public function run(): void
    {
        $daftar = [
            ['kode' => 'UND', 'nama' => 'Surat Undangan'],
            ['kode' => 'ST', 'nama' => 'Surat Tugas'],
            ['kode' => 'SKET', 'nama' => 'Surat Keterangan'],
            ['kode' => 'SK', 'nama' => 'Surat Keputusan'],
            ['kode' => 'SP', 'nama' => 'Surat Pemberitahuan'],
            ['kode' => 'SPER', 'nama' => 'Surat Permohonan'],
        ];

        foreach ($daftar as $jenis) {
            JenisSurat::updateOrCreate(
                ['kode' => $jenis['kode']],
                ['nama' => $jenis['nama'], 'is_active' => true]
            );
        }
    }
}
