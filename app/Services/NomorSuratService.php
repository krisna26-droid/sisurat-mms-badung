<?php

namespace App\Services;

use App\Exceptions\OperasiSuratDitolak;
use App\Models\JenisSurat;
use App\Models\PenomoranCounter;
use App\Models\SuratKeluar;
use App\Models\User;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;

class NomorSuratService
{
    /**
     * Terbitkan nomor surat keluar secara atomik (FR-05, FR-06).
     *
     * Urutan dijaga dengan mengunci baris penomoran_counter (SELECT ... FOR UPDATE), sehingga
     * permintaan bersamaan selalu antre dan tidak pernah menghasilkan nomor kembar.
     * Token pengajuan (UUID) membuat pengiriman ulang mengembalikan surat yang sama.
     *
     * Tanggal surat boleh diisi pengguna (default hari ini) selama masih di bulan & tahun yang sama
     * dengan pengambilan nomor, sesuai praktik buku agenda. Bulan romawi selalu mengikuti tanggal pengambilan.
     *
     * @param  array{token_pengajuan: string, kategori: string, jenis_surat_id: int|string, perihal: string, tujuan: string, keterangan?: string|null, tanggal_surat?: string|null}  $data
     *
     * @throws OperasiSuratDitolak bila tanggal surat di luar bulan pengambilan nomor
     */
    public function terbitkanNomor(array $data, User $pengaju): SuratKeluar
    {
        // Jalur cepat untuk klik ganda yang datang setelah pengajuan pertama selesai.
        $sudahAda = SuratKeluar::where('token_pengajuan', $data['token_pengajuan'])->first();
        if ($sudahAda) {
            return $sudahAda;
        }

        $sekarang = $this->sekarang();
        $lingkup = (string) config('penomoran.lingkup_default', 'KELUAR');
        $tanggalSurat = $this->tentukanTanggalSurat($data['tanggal_surat'] ?? null, $sekarang);

        // Baris counter tahun berjalan disiapkan DI LUAR transaksi penerbitan. Membuatnya di dalam
        // transaksi setelah SELECT ... FOR UPDATE yang kosong memicu gap lock dan deadlock di InnoDB.
        $this->pastikanCounterTersedia($lingkup, $sekarang->year);

        return DB::transaction(function () use ($data, $pengaju, $sekarang, $lingkup, $tanggalSurat): SuratKeluar {
            $counter = PenomoranCounter::where('lingkup', $lingkup)
                ->where('tahun', $sekarang->year)
                ->lockForUpdate()
                ->firstOrFail();

            // Dicek ulang setelah memegang kunci: pengajuan paralel dengan token yang sama
            // pasti sudah selesai di sini, sehingga cukup kembalikan hasilnya.
            $sudahAda = SuratKeluar::where('token_pengajuan', $data['token_pengajuan'])
                ->lockForUpdate()
                ->first();
            if ($sudahAda) {
                return $sudahAda;
            }

            $noUrut = (int) $counter->nomor_terakhir + 1;
            $jenisSurat = JenisSurat::findOrFail($data['jenis_surat_id']);

            $surat = SuratKeluar::create([
                'token_pengajuan' => $data['token_pengajuan'],
                'lingkup' => $lingkup,
                'tahun' => $sekarang->year,
                'no_urut' => $noUrut,
                'nomor_surat' => $this->susunNomor($this->formatUrut($noUrut), $jenisSurat->kode, $data['kategori'], $sekarang),
                'kategori' => $data['kategori'],
                'jenis_surat_id' => $jenisSurat->id,
                'perihal' => $data['perihal'],
                'tujuan' => $data['tujuan'],
                'tanggal_surat' => $tanggalSurat,
                'keterangan' => $data['keterangan'] ?? null,
                'status' => SuratKeluar::STATUS_MENUNGGU,
                'diajukan_oleh' => $pengaju->id,
            ]);

            $counter->update(['nomor_terakhir' => $noUrut]);

            return $surat;
        }, 3);
    }

    /**
     * Contoh format nomor untuk antarmuka, tanpa memesan nomor apa pun.
     * Hasilnya memuat penanda {SEGMEN} (diisi "SK/" atau kosong sesuai jenis yang dipilih)
     * dan {KODE}, yang diganti oleh skrip pratinjau di halaman Ajukan Nomor.
     */
    public function contohFormat(string $kategori = 'internal'): string
    {
        $padding = max(1, (int) config('penomoran.padding_digit', 2));

        return $this->susunNomor(str_repeat('#', $padding), '{KODE}', $kategori, $this->sekarang(), '{SEGMEN}');
    }

    /**
     * Contoh nomor surat umum yang diurai per bagian untuk halaman pembuka, tanpa memesan nomor.
     * Mengikuti penomoran.pola_format sehingga penjelasannya tidak bisa berbeda dari nomor yang terbit.
     *
     * @return array<int, array{nilai: string, label: string}>
     */
    public function contohBagianNomor(): array
    {
        $label = [
            '{NO}' => 'Nomor urut',
            '{KODE_JENIS}' => 'Jenis surat',
            '{KATEGORI}' => 'Kategori',
            '{BULAN_ROMAWI}' => 'Bulan',
            '{BULAN}' => 'Bulan',
            '{TAHUN}' => 'Tahun',
        ];

        // {SEGMEN_JENIS} kosong pada surat umum, jadi dibuang sebelum pola diurai.
        $pola = str_replace('{SEGMEN_JENIS}', '', (string) config('penomoran.pola_format'));
        $nomor = $this->susunNomor($this->formatUrut(1), 'UND', 'internal', $this->sekarang(), '');

        return array_map(
            fn (string $bagian, string $nilai): array => ['nilai' => $nilai, 'label' => $label[$bagian] ?? 'Kode majelis'],
            explode('/', $pola),
            explode('/', $nomor)
        );
    }

    /**
     * Segmen kode jenis di dalam nomor, mis. "SK/" untuk Surat Keputusan; kosong untuk jenis lain.
     */
    public function segmenJenis(string $kodeJenis): string
    {
        $kode = strtoupper(trim($kodeJenis));
        $kodeDalamNomor = array_map('strtoupper', (array) config('penomoran.kode_dalam_nomor', []));

        return in_array($kode, $kodeDalamNomor, true) ? $kode . '/' : '';
    }

    /**
     * Bentuk nomor untuk surat yang sudah tercatat di buku agenda, tanpa memesan nomor.
     */
    public function susunNomorAgenda(int $noUrut, string $kodeJenis, string $kategori, CarbonInterface $tanggal): string
    {
        return $this->susunNomor($this->formatUrut($noUrut), $kodeJenis, $kategori, $tanggal);
    }

    private function tentukanTanggalSurat(?string $tanggal, CarbonInterface $sekarang): string
    {
        if ($tanggal === null || trim($tanggal) === '') {
            return $sekarang->toDateString();
        }

        $tanggalSurat = Carbon::createFromFormat('Y-m-d', $tanggal, $sekarang->getTimezone())->startOfDay();

        // Dicek ulang di sini untuk pengajuan yang dikirim tepat saat pergantian bulan.
        if ($tanggalSurat->year !== $sekarang->year || $tanggalSurat->month !== $sekarang->month) {
            throw new OperasiSuratDitolak('Tanggal surat harus di bulan yang sama dengan pengambilan nomor ('
                . $sekarang->translatedFormat('F Y') . ').');
        }

        return $tanggalSurat->toDateString();
    }

    private function sekarang(): CarbonInterface
    {
        return Carbon::now((string) config('penomoran.zona_waktu', 'Asia/Makassar'));
    }

    /**
     * Buat baris counter tahun berjalan bila belum ada (INSERT IGNORE, aman untuk permintaan bersamaan).
     * K-02: setiap tahun baru mulai dari 0 (nomor pertama 01).
     * K-03: nilai awal go-live hanya dipakai untuk tahun yang ditetapkan di PENOMORAN_TAHUN_COUNTER_AWAL
     * dan hanya bila lingkup ini belum pernah punya counter sama sekali.
     */
    private function pastikanCounterTersedia(string $lingkup, int $tahun): void
    {
        $sudahAda = PenomoranCounter::where('lingkup', $lingkup)->where('tahun', $tahun)->exists();
        if ($sudahAda) {
            return;
        }

        $pernahAdaSebelumnya = PenomoranCounter::where('lingkup', $lingkup)->exists();
        $tahunNilaiAwal = config('penomoran.tahun_counter_awal');
        $pakaiNilaiAwal = ! $pernahAdaSebelumnya && $tahunNilaiAwal !== null && (int) $tahunNilaiAwal === $tahun;
        $nilaiAwal = $pakaiNilaiAwal ? max(0, (int) config('penomoran.nilai_awal_counter', 0)) : 0;

        PenomoranCounter::query()->insertOrIgnore([
            'lingkup' => $lingkup,
            'tahun' => $tahun,
            'nomor_terakhir' => $nilaiAwal,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function formatUrut(int $noUrut): string
    {
        $padding = max(1, (int) config('penomoran.padding_digit', 2));

        return str_pad((string) $noUrut, $padding, '0', STR_PAD_LEFT);
    }

    private function susunNomor(
        string $noUrut,
        string $kodeJenis,
        string $kategori,
        CarbonInterface $tanggal,
        ?string $segmenJenis = null
    ): string {
        $pola = (string) config('penomoran.pola_format', '{NO}/{SEGMEN_JENIS}MMS/{BULAN_ROMAWI}/{TAHUN}');
        $romawi = config('penomoran.bulan_romawi', []);

        $pengganti = [
            '{NO}' => $noUrut,
            '{SEGMEN_JENIS}' => $segmenJenis ?? $this->segmenJenis($kodeJenis),
            '{KODE_JENIS}' => strtoupper($kodeJenis),
            '{KATEGORI}' => strtoupper($kategori),
            '{BULAN_ROMAWI}' => $romawi[$tanggal->month] ?? (string) $tanggal->month,
            '{BULAN}' => str_pad((string) $tanggal->month, 2, '0', STR_PAD_LEFT),
            '{TAHUN}' => (string) $tanggal->year,
        ];

        return strtr($pola, $pengganti);
    }
}
