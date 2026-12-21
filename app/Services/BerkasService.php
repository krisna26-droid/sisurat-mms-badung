<?php

namespace App\Services;

use App\Exceptions\OperasiSuratDitolak;
use App\Models\BerkasSurat;
use App\Models\SuratKeluar;
use App\Models\SuratMasuk;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class BerkasService
{
    private const DISK = 'local';

    /**
     * Unggah 1–5 berkas final surat keluar dan ubah status menjadi Terarsip (FR-07).
     *
     * @param  array<int, UploadedFile>  $files
     *
     * @throws OperasiSuratDitolak bila surat sudah tidak menunggu unggahan
     */
    public function simpanUntukSuratKeluar(SuratKeluar $surat, array $files, User $pengunggah): void
    {
        $pathTersimpan = [];

        try {
            $dataBerkas = $this->tulisKeStorage($files, 'keluar', (int) $surat->tahun, $pathTersimpan);

            DB::transaction(function () use ($surat, $dataBerkas, $pengunggah): void {
                // Kunci baris surat: dua unggahan bersamaan (klik ganda / dua perangkat)
                // tidak boleh sama-sama lolos dan menghasilkan lebih dari 5 berkas.
                $terkunci = SuratKeluar::whereKey($surat->getKey())->lockForUpdate()->firstOrFail();

                if (! $terkunci->isMenungguUnggahan()) {
                    throw new OperasiSuratDitolak($terkunci->isDibatalkan()
                        ? 'Surat ini sudah dibatalkan sehingga berkas tidak dapat diunggah.'
                        : 'Berkas surat ini sudah diunggah sebelumnya.');
                }

                $this->buatBaris($dataBerkas, $pengunggah, suratKeluarId: $terkunci->id);

                $terkunci->update([
                    'status' => SuratKeluar::STATUS_TERARSIP,
                    'diarsipkan_pada' => now(),
                ]);
            });
        } catch (Throwable $e) {
            $this->bersihkanBerkas($pathTersimpan);
            throw $e;
        }

        $surat->refresh();
    }

    /**
     * Catat surat masuk beserta 1–5 berkasnya dalam satu transaksi atomik (FR-08, K-08).
     * Bila penyimpanan basis data gagal, berkas yang terlanjur ditulis dihapus kembali.
     *
     * @param  array<string, mixed>  $data  data tervalidasi dari StoreSuratMasukRequest
     * @param  array<int, UploadedFile>  $files
     */
    public function arsipkanSuratMasuk(array $data, array $files, User $pencatat): SuratMasuk
    {
        $pathTersimpan = [];
        $tahun = (int) substr((string) $data['tanggal_diterima'], 0, 4);

        try {
            $dataBerkas = $this->tulisKeStorage($files, 'masuk', $tahun, $pathTersimpan);

            return DB::transaction(function () use ($data, $dataBerkas, $pencatat): SuratMasuk {
                $surat = SuratMasuk::create([
                    'nomor_surat_asal' => $data['nomor_surat_asal'],
                    'pengirim' => $data['pengirim'],
                    'kategori' => $data['kategori'],
                    'jenis_surat_id' => $data['jenis_surat_id'] ?? null,
                    'perihal' => $data['perihal'],
                    'tanggal_surat' => $data['tanggal_surat'],
                    'tanggal_diterima' => $data['tanggal_diterima'],
                    'keterangan' => $data['keterangan'] ?? null,
                    'status' => SuratMasuk::STATUS_TERARSIP,
                    'dicatat_oleh' => $pencatat->id,
                ]);

                $this->buatBaris($dataBerkas, $pencatat, suratMasukId: $surat->id);

                return $surat;
            });
        } catch (Throwable $e) {
            $this->bersihkanBerkas($pathTersimpan);
            throw $e;
        }
    }

    /**
     * @param  array<int, array<string, mixed>>  $dataBerkas
     */
    private function buatBaris(array $dataBerkas, User $pengunggah, ?int $suratKeluarId = null, ?int $suratMasukId = null): void
    {
        foreach ($dataBerkas as $item) {
            BerkasSurat::create([
                'surat_keluar_id' => $suratKeluarId,
                'surat_masuk_id' => $suratMasukId,
                'nama_asli' => $item['nama_asli'],
                'path' => $item['path'],
                'mime_type' => $item['mime_type'],
                'ukuran_byte' => $item['ukuran_byte'],
                'hash_sha256' => $item['hash_sha256'],
                'diunggah_oleh' => $pengunggah->id,
            ]);
        }
    }

    /**
     * Tulis berkas ke disk privat dengan nama UUID acak.
     *
     * @param  array<int, UploadedFile>  $files
     * @param  array<int, string>  $pathTersimpan  diisi path yang berhasil ditulis (untuk pembersihan)
     * @return array<int, array<string, mixed>>
     */
    private function tulisKeStorage(array $files, string $tipe, int $tahun, array &$pathTersimpan): array
    {
        if ($files === [] || count($files) > BerkasSurat::MAKS_BERKAS) {
            throw new OperasiSuratDitolak('Jumlah berkas harus 1 sampai ' . BerkasSurat::MAKS_BERKAS . '.');
        }

        $disk = Storage::disk(self::DISK);
        $hasil = [];

        foreach ($files as $file) {
            // MIME dibaca dari isi biner (finfo), bukan dari ekstensi atau header klien.
            $mime = (string) $file->getMimeType();
            $ext = match ($mime) {
                'application/pdf' => 'pdf',
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                default => throw new OperasiSuratDitolak('Tipe berkas harus PDF, JPG/JPEG, atau PNG.'),
            };

            $hash = (string) hash_file('sha256', $file->getRealPath());
            $path = $disk->putFileAs("surat/{$tipe}/{$tahun}", $file, Str::uuid()->toString() . '.' . $ext);

            if ($path === false) {
                throw new RuntimeException('Gagal menyimpan berkas ke penyimpanan.');
            }

            $pathTersimpan[] = $path;

            $hasil[] = [
                'nama_asli' => $this->sanitasiNama($file->getClientOriginalName(), $ext),
                'path' => $path,
                'mime_type' => $mime,
                'ukuran_byte' => (int) $file->getSize(),
                'hash_sha256' => $hash,
            ];
        }

        return $hasil;
    }

    /**
     * @param  array<int, string>  $paths
     */
    private function bersihkanBerkas(array $paths): void
    {
        if ($paths !== []) {
            Storage::disk(self::DISK)->delete($paths);
        }
    }

    private function sanitasiNama(string $nama, string $ext): string
    {
        $bersih = basename(str_replace('\\', '/', $nama));
        $bersih = preg_replace('/[^\pL\pN\s.\-_()]/u', '_', $bersih) ?? '';
        $bersih = trim(preg_replace('/\s+/u', ' ', $bersih) ?? '', " .");

        if ($bersih === '') {
            $bersih = 'berkas.' . $ext;
        }

        return Str::limit($bersih, 200, '');
    }
}
