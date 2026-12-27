<?php

namespace App\Console\Commands;

use App\Exceptions\OperasiSuratDitolak;
use App\Models\PenomoranCounter;
use App\Models\User;
use App\Services\ImporAgendaService;
use Illuminate\Console\Command;

class ImporAgenda extends Command
{
    protected $signature = 'arsip:impor-agenda
        {berkas : Lokasi berkas CSV}
        {--pengguna=admin : Username yang tercatat sebagai pencatat}
        {--simpan : Simpan ke database. Tanpa opsi ini data hanya diperiksa}';

    protected $description = 'Memindahkan catatan surat keluar dari buku agenda manual ke arsip';

    public function handle(ImporAgendaService $layanan): int
    {
        $path = $this->argument('berkas');
        if (! is_file($path)) {
            $this->error("Berkas tidak ditemukan: {$path}");

            return self::FAILURE;
        }

        $pencatat = User::where('username', $this->option('pengguna'))->where('is_active', true)->first();
        if ($pencatat === null) {
            $this->error("Pengguna aktif \"{$this->option('pengguna')}\" tidak ditemukan. Pakai --pengguna=username.");

            return self::FAILURE;
        }

        ['baris' => $baris, 'galat' => $galat] = $layanan->baca($path);
        if ($galat !== [] || $baris === []) {
            $this->error('Isi berkas belum benar. Tidak ada data yang disimpan.');
            array_map(fn (string $pesan) => $this->line("  {$pesan}"), $galat);

            return self::FAILURE;
        }

        $banding = $layanan->bandingkan($baris);
        $this->line('Jumlah surat di berkas : ' . count($baris));
        $this->line('Siap disimpan          : ' . count($banding['baru']));
        $this->line('Sudah pernah diimpor   : ' . $banding['sudah_ada']);
        $this->line('Nomor bentrok          : ' . count($banding['bentrok']));

        if ($banding['bentrok'] !== []) {
            $this->error('Nomor urut berikut sudah dipakai surat lain di database. Tidak ada data yang disimpan.');
            $this->table(['ID', 'Nomor di database', 'Perihal', 'Status'], array_map(
                fn ($s) => [$s->id, $s->nomor_surat, $s->perihal, $s->statusLabel()],
                $banding['bentrok']
            ));

            return self::FAILURE;
        }

        if (! $this->option('simpan')) {
            $this->info('Pemeriksaan selesai, belum ada yang disimpan. Tambahkan --simpan untuk menyimpan.');

            return self::SUCCESS;
        }

        try {
            $jumlah = $layanan->simpan($baris, $pencatat);
        } catch (OperasiSuratDitolak $e) {
            $this->error($e->getMessage());

            return self::FAILURE;
        }

        $this->info("{$jumlah} surat keluar disimpan ke arsip.");
        foreach (PenomoranCounter::orderBy('tahun')->get() as $counter) {
            $this->line("Nomor terakhir tahun {$counter->tahun}: {$counter->nomor_terakhir}");
        }

        return self::SUCCESS;
    }
}
