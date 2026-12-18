<?php

namespace App\Services;

use App\Models\JenisSurat;
use App\Models\PenomoranCounter;
use App\Models\SuratKeluar;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;

class NomorSuratService
{
    public function terbitkanNomor(array $data, User $pengaju): SuratKeluar
    {
        // Cegah penerbitan ganda akibat klik berulang atau muat ulang halaman
        $sudahAda = SuratKeluar::where('token_pengajuan', $data['token_pengajuan'])->first();
        if ($sudahAda) {
            return $sudahAda;
        }

        return DB::transaction(function () use ($data, $pengaju): SuratKeluar {
            // Cek ulang di dalam transaksi untuk proteksi paralel dengan token sama
            $sudahAda = SuratKeluar::where('token_pengajuan', $data['token_pengajuan'])->first();
            if ($sudahAda) {
                return $sudahAda;
            }

            $zonaWaktu = (string) config('penomoran.zona_waktu', 'Asia/Makassar');
            $sekarang = Carbon::now($zonaWaktu);
            $tahun = $sekarang->year;
            $lingkup = (string) config('penomoran.lingkup_default', 'KELUAR');

            $counter = $this->ambilDanKunciCounter($lingkup, $tahun);
            $noUrut = $counter->nomor_terakhir + 1;

            $jenisSurat = JenisSurat::findOrFail($data['jenis_surat_id']);
            $nomorSurat = $this->susunNomor($noUrut, $jenisSurat->kode, $data['kategori'], $sekarang);

            $surat = SuratKeluar::create([
                'token_pengajuan' => $data['token_pengajuan'],
                'lingkup' => $lingkup,
                'tahun' => $tahun,
                'no_urut' => $noUrut,
                'nomor_surat' => $nomorSurat,
                'kategori' => $data['kategori'],
                'jenis_surat_id' => $jenisSurat->id,
                'perihal' => $data['perihal'],
                'tujuan' => $data['tujuan'],
                'tanggal_surat' => $sekarang->toDateString(),
                'keterangan' => $data['keterangan'] ?? null,
                'status' => SuratKeluar::STATUS_MENUNGGU,
                'diajukan_oleh' => $pengaju->id,
            ]);

            $counter->update(['nomor_terakhir' => $noUrut]);

            return $surat;
        }, 3);
    }

    private function ambilDanKunciCounter(string $lingkup, int $tahun): PenomoranCounter
    {
        $counter = PenomoranCounter::where('lingkup', $lingkup)
            ->where('tahun', $tahun)
            ->lockForUpdate()
            ->first();

        if ($counter) {
            return $counter;
        }

        // Nilai awal counter go-live hanya dipakai jika belum pernah ada counter sama sekali untuk lingkup ini;
        // pergantian tahun berikutnya otomatis reset ke 0 (sehingga nomor pertama = 001).
        $pernahAdaSebelumnya = PenomoranCounter::where('lingkup', $lingkup)->exists();
        $nilaiAwal = $pernahAdaSebelumnya ? 0 : (int) config('penomoran.nilai_awal_counter', 0);

        try {
            PenomoranCounter::create([
                'lingkup' => $lingkup,
                'tahun' => $tahun,
                'nomor_terakhir' => $nilaiAwal,
            ]);
        } catch (QueryException) {
            // Jika 2 request bersamaan membuat baris tahun baru, lanjut kunci baris yang sudah terbuat
        }

        return PenomoranCounter::where('lingkup', $lingkup)
            ->where('tahun', $tahun)
            ->lockForUpdate()
            ->firstOrFail();
    }

    private function susunNomor(int $noUrut, string $kodeJenis, string $kategori, Carbon $tanggal): string
    {
        $pola = (string) config('penomoran.pola_format', '{NO}/{KODE_JENIS}/MMS-BDG/{BULAN_ROMAWI}/{TAHUN}');
        $padding = max(1, (int) config('penomoran.padding_digit', 3));
        $romawi = config('penomoran.bulan_romawi', []);

        $pengganti = [
            '{NO}' => str_pad((string) $noUrut, $padding, '0', STR_PAD_LEFT),
            '{KODE_JENIS}' => strtoupper($kodeJenis),
            '{KATEGORI}' => strtoupper($kategori),
            '{BULAN_ROMAWI}' => $romawi[$tanggal->month] ?? (string) $tanggal->month,
            '{BULAN}' => str_pad((string) $tanggal->month, 2, '0', STR_PAD_LEFT),
            '{TAHUN}' => (string) $tanggal->year,
        ];

        return strtr($pola, $pengganti);
    }
}
