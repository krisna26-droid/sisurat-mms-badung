<?php

namespace App\Services;

use App\Models\BerkasSurat;
use App\Models\SuratKeluar;
use App\Models\SuratMasuk;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class BerkasService
{
    /**
     * @param  array<int, UploadedFile>  $files
     */
    public function simpanUntukSuratKeluar(SuratKeluar $surat, array $files, User $pengunggah): void
    {
        $pathTersimpan = [];

        try {
            $dataBerkas = $this->tulisKeStorage($files, 'keluar', (int) $surat->tahun, $pathTersimpan);

            DB::transaction(function () use ($surat, $dataBerkas, $pengunggah): void {
                foreach ($dataBerkas as $item) {
                    BerkasSurat::create([
                        'surat_keluar_id' => $surat->id,
                        'surat_masuk_id' => null,
                        'nama_asli' => $item['nama_asli'],
                        'path' => $item['path'],
                        'mime_type' => $item['mime_type'],
                        'ukuran_byte' => $item['ukuran_byte'],
                        'hash_sha256' => $item['hash_sha256'],
                        'diunggah_oleh' => $pengunggah->id,
                    ]);
                }

                $surat->update([
                    'status' => SuratKeluar::STATUS_TERARSIP,
                    'diarsipkan_pada' => now(),
                ]);
            });
        } catch (Throwable $e) {
            $this->bersihkanBerkas($pathTersimpan);
            throw $e;
        }
    }

    /**
     * @param  array<int, UploadedFile>  $files
     */
    public function simpanUntukSuratMasuk(SuratMasuk $surat, array $files, User $pengunggah): void
    {
        $pathTersimpan = [];
        $tahun = (int)$surat->tanggal_diterima->year;

        try {
            $dataBerkas = $this->tulisKeStorage($files, 'masuk', $tahun, $pathTersimpan);

            foreach ($dataBerkas as $item) {
                BerkasSurat::create([
                    'surat_keluar_id' => null,
                    'surat_masuk_id' => $surat->id,
                    'nama_asli' => $item['nama_asli'],
                    'path' => $item['path'],
                    'mime_type' => $item['mime_type'],
                    'ukuran_byte' => $item['ukuran_byte'],
                    'hash_sha256' => $item['hash_sha256'],
                    'diunggah_oleh' => $pengunggah->id,
                ]);
            }
        } catch (Throwable $e) {
            $this->bersihkanBerkas($pathTersimpan);
            throw $e;
        }
    }

    /**
     * @param  array<int, UploadedFile>  $files
     * @param  array<int, string>  $pathTersimpan
     * @return array<int, array<string, mixed>>
     */
    private function tulisKeStorage(array $files, string $tipe, int $tahun, array &$pathTersimpan): array
    {
        $disk = Storage::disk('local');
        $hasil = [];

        foreach ($files as $file) {
            $mime = (string)$file->getMimeType();
            $ext = match ($mime) {
                'application/pdf' => 'pdf',
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                default => strtolower($file->extension() ?: 'bin'),
            };

            $namaAcak = Str::uuid()->toString() . '.' . $ext;
            $folder = "surat/{$tipe}/{$tahun}";
            $path = $disk->putFileAs($folder, $file, $namaAcak);

            if ($path === false) {
                throw new \RuntimeException('Gagal menyimpan berkas ke penyimpanan.');
            }

            $pathTersimpan[] = $path;

            $hasil[] = [
                'nama_asli' => $this->sanitasiNama($file->getClientOriginalName()),
                'path' => $path,
                'mime_type' => $mime,
                'ukuran_byte' => (int) $file->getSize(),
                'hash_sha256' => (string) hash_file('sha256', $file->getRealPath()),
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
            Storage::disk('local')->delete($paths);
        }
    }

    private function sanitasiNama(string $nama): string
    {
        $bersih = basename($nama);
        $bersih = preg_replace('/[^\pL\pN\s.\-_()]/u', '_', $bersih) ?? 'berkas';
        $bersih = trim($bersih);

        return Str::limit($bersih !== '' ? $bersih : 'berkas', 255, '');
    }
}
