<?php

namespace App\Services;

use App\Exceptions\OperasiSuratDitolak;
use App\Models\JenisSurat;
use App\Models\PenomoranCounter;
use App\Models\SuratKeluar;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Ramsey\Uuid\Uuid;

/**
 * Memindahkan catatan surat keluar dari buku agenda manual ke arsip digital.
 *
 * Nomor disalin apa adanya dari buku, bukan diterbitkan ulang. Seluruh baris disimpan dalam satu
 * transaksi: bila satu baris bermasalah, tidak ada yang tersimpan. Aman dijalankan berulang karena
 * tiap baris punya token tetap, sehingga baris yang sudah masuk dilewati.
 */
class ImporAgendaService
{
    public const KOLOM = [
        'no', 'nomor_surat', 'tanggal_pengiriman', 'tanggal_surat', 'tujuan', 'perihal', 'kode_jenis', 'kategori', 'catatan',
    ];

    public function __construct(private readonly NomorSuratService $nomorSuratService) {}

    /**
     * Baca dan periksa seluruh isi berkas CSV.
     *
     * @return array{baris: array<int, array<string, string>>, galat: array<int, string>}
     */
    public function baca(string $path): array
    {
        $berkas = fopen($path, 'r');
        $judul = fgetcsv($berkas, escape: '');

        if ($judul !== self::KOLOM) {
            fclose($berkas);

            return ['baris' => [], 'galat' => ['Judul kolom harus: ' . implode(',', self::KOLOM)]];
        }

        $baris = [];
        $galat = [];
        $kodeJenis = JenisSurat::pluck('kode')->all();

        for ($noBaris = 2; ($isi = fgetcsv($berkas, escape: '')) !== false; $noBaris++) {
            if ($isi === [null]) {
                continue;
            }
            if (count($isi) !== count(self::KOLOM)) {
                $galat[] = "Baris {$noBaris}: jumlah kolom tidak sesuai.";

                continue;
            }

            $data = array_map('trim', array_combine(self::KOLOM, $isi));
            $pesan = $this->periksa($data, $kodeJenis);

            if (isset($baris[$data['no']])) {
                $pesan[] = 'nomor urut tercatat dua kali.';
            }

            foreach ($pesan as $teks) {
                $galat[] = "Baris {$noBaris} (no. {$data['no']}): {$teks}";
            }

            $baris[$data['no']] = $data;
        }

        fclose($berkas);

        return ['baris' => array_values($baris), 'galat' => $galat];
    }

    /**
     * Pisahkan baris yang baru, yang sudah pernah diimpor, dan yang nomornya sudah dipakai surat lain.
     *
     * @param  array<int, array<string, string>>  $baris
     * @return array{baru: array<int, array<string, string>>, sudah_ada: int, bentrok: array<int, SuratKeluar>}
     */
    public function bandingkan(array $baris): array
    {
        $hasil = ['baru' => [], 'sudah_ada' => 0, 'bentrok' => []];

        foreach ($baris as $data) {
            $tahun = Carbon::parse($data['tanggal_surat'])->year;
            $ada = SuratKeluar::where(fn ($q) => $q
                ->where('lingkup', $this->lingkup())->where('tahun', $tahun)->where('no_urut', (int) $data['no']))
                ->orWhere('nomor_surat', $data['nomor_surat'])
                ->first();

            if ($ada === null) {
                $hasil['baru'][] = $data;
            } elseif ($ada->token_pengajuan === $this->token($data)) {
                $hasil['sudah_ada']++;
            } else {
                $hasil['bentrok'][] = $ada;
            }
        }

        return $hasil;
    }

    /**
     * Simpan baris baru dan majukan penghitung agar nomor berikutnya melanjutkan buku agenda.
     *
     * @param  array<int, array<string, string>>  $baris
     * @return int jumlah surat yang disimpan
     *
     * @throws OperasiSuratDitolak bila ada nomor yang sudah dipakai surat lain
     */
    public function simpan(array $baris, User $pencatat): int
    {
        return DB::transaction(function () use ($baris, $pencatat): int {
            $nomorTertinggi = [];
            foreach ($baris as $data) {
                $tahun = Carbon::parse($data['tanggal_surat'])->year;
                $nomorTertinggi[$tahun] = max($nomorTertinggi[$tahun] ?? 0, (int) $data['no']);
            }

            // Penghitung dikunci lebih dulu agar tidak ada nomor yang terbit di sela-sela impor.
            $penghitung = [];
            foreach ($nomorTertinggi as $tahun => $nomor) {
                PenomoranCounter::query()->insertOrIgnore([
                    'lingkup' => $this->lingkup(),
                    'tahun' => $tahun,
                    'nomor_terakhir' => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $penghitung[$tahun] = PenomoranCounter::where('lingkup', $this->lingkup())
                    ->where('tahun', $tahun)
                    ->lockForUpdate()
                    ->firstOrFail();
            }

            $banding = $this->bandingkan($baris);
            if ($banding['bentrok'] !== []) {
                throw new OperasiSuratDitolak('Ada nomor yang sudah dipakai surat lain. Tidak ada data yang disimpan.');
            }

            $jenis = JenisSurat::pluck('id', 'kode');
            foreach ($banding['baru'] as $data) {
                $kirim = Carbon::parse($data['tanggal_pengiriman']);

                (new SuratKeluar())->forceFill([
                    'token_pengajuan' => $this->token($data),
                    'lingkup' => $this->lingkup(),
                    'tahun' => Carbon::parse($data['tanggal_surat'])->year,
                    'no_urut' => (int) $data['no'],
                    'nomor_surat' => $data['nomor_surat'],
                    'kategori' => $data['kategori'],
                    'jenis_surat_id' => $jenis[$data['kode_jenis']],
                    'perihal' => $data['perihal'],
                    'tujuan' => $data['tujuan'],
                    'tanggal_surat' => $data['tanggal_surat'],
                    'keterangan' => trim("Disalin dari buku agenda. Tanggal pengiriman: {$kirim->translatedFormat('d F Y')}. {$data['catatan']}"),
                    'status' => SuratKeluar::STATUS_TERARSIP,
                    'diajukan_oleh' => $pencatat->id,
                    'diarsipkan_pada' => now(),
                    'created_at' => $kirim->startOfDay(),
                ])->save();
            }

            foreach ($penghitung as $tahun => $counter) {
                if ($counter->nomor_terakhir < $nomorTertinggi[$tahun]) {
                    $counter->update(['nomor_terakhir' => $nomorTertinggi[$tahun]]);
                }
            }

            return count($banding['baru']);
        });
    }

    /**
     * @param  array<string, string>  $data
     * @param  array<int, string>  $kodeJenis
     * @return array<int, string>
     */
    private function periksa(array $data, array $kodeJenis): array
    {
        $validator = Validator::make($data, [
            'no' => ['required', 'integer', 'min:1'],
            'tanggal_pengiriman' => ['required', 'date_format:Y-m-d'],
            'tanggal_surat' => ['required', 'date_format:Y-m-d'],
            'tujuan' => ['required', 'max:255'],
            'perihal' => ['required', 'max:255'],
            'kode_jenis' => ['required', 'in:' . implode(',', $kodeJenis)],
            'kategori' => ['required', 'in:internal,eksternal'],
            'catatan' => ['max:500'],
        ]);

        if ($validator->fails()) {
            return $validator->errors()->all();
        }

        // Nomor dibandingkan dengan pola resmi supaya salah ketik nomor, bulan, atau jenis SK langsung ketahuan.
        $seharusnya = $this->nomorSuratService->susunNomorAgenda(
            (int) $data['no'],
            $data['kode_jenis'],
            $data['kategori'],
            Carbon::parse($data['tanggal_surat'])
        );

        return $seharusnya === $data['nomor_surat']
            ? []
            : ["nomor {$data['nomor_surat']} tidak cocok dengan isinya, seharusnya {$seharusnya}."];
    }

    /**
     * @param  array<string, string>  $data
     */
    private function token(array $data): string
    {
        return Uuid::uuid5(Uuid::NAMESPACE_URL, "agenda-mms:{$this->lingkup()}:{$data['nomor_surat']}")->toString();
    }

    private function lingkup(): string
    {
        return (string) config('penomoran.lingkup_default', 'KELUAR');
    }
}
