<?php

namespace App\Http\Controllers;

use App\Exceptions\OperasiSuratDitolak;
use App\Http\Requests\UnggahBerkasRequest;
use App\Models\BerkasSurat;
use App\Models\SuratKeluar;
use App\Services\BerkasService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class BerkasController extends Controller
{
    public function storeSuratKeluar(
        UnggahBerkasRequest $request,
        SuratKeluar $suratKeluar,
        BerkasService $berkasService
    ): RedirectResponse {
        // Kiriman ulang setelah unggahan pertama berhasil: arahkan ke detail, bukan halaman 403.
        if (! $suratKeluar->isMenungguUnggahan()) {
            return redirect()
                ->route('surat-keluar.show', $suratKeluar)
                ->with('error', $suratKeluar->isDibatalkan()
                    ? 'Surat ini sudah dibatalkan sehingga berkas tidak dapat diunggah.'
                    : 'Berkas surat ini sudah diunggah sebelumnya.');
        }

        Gate::authorize('unggah', $suratKeluar);

        try {
            $berkasService->simpanUntukSuratKeluar(
                $suratKeluar,
                $request->file('berkas', []),
                $request->user()
            );
        } catch (OperasiSuratDitolak $e) {
            return redirect()->route('surat-keluar.show', $suratKeluar)->with('error', $e->getMessage());
        } catch (Throwable $e) {
            Log::error('Gagal mengunggah berkas surat keluar.', [
                'surat_keluar_id' => $suratKeluar->id,
                'user_id' => $request->user()->id,
                'error' => $e->getMessage(),
            ]);

            return back()->with('error', 'Berkas gagal disimpan. Silakan coba lagi.');
        }

        return redirect()
            ->route('surat-keluar.show', $suratKeluar)
            ->with('status', 'Berkas surat berhasil diunggah. Status surat kini Terarsip.');
    }

    public function show(BerkasSurat $berkasSurat): StreamedResponse
    {
        Gate::authorize('akses', $berkasSurat);

        $disk = $this->diskDenganBerkas($berkasSurat);

        // Hanya PDF/JPG/PNG yang bisa tersimpan (dicek dari isi biner), dan nosniff mencegah
        // browser menafsirkan berkas sebagai HTML/skrip.
        return $disk->response($berkasSurat->path, $berkasSurat->nama_asli, $this->headerAman($berkasSurat));
    }

    public function download(BerkasSurat $berkasSurat): StreamedResponse
    {
        Gate::authorize('akses', $berkasSurat);

        $disk = $this->diskDenganBerkas($berkasSurat);

        return $disk->download($berkasSurat->path, $berkasSurat->nama_asli, $this->headerAman($berkasSurat));
    }

    /**
     * @return \Illuminate\Contracts\Filesystem\Filesystem&\Illuminate\Filesystem\FilesystemAdapter
     */
    private function diskDenganBerkas(BerkasSurat $berkasSurat)
    {
        $disk = Storage::disk('local');

        if (! $disk->exists($berkasSurat->path)) {
            Log::error('Berkas surat hilang dari storage.', [
                'berkas_id' => $berkasSurat->id,
                'path' => $berkasSurat->path,
            ]);
            abort(404);
        }

        return $disk;
    }

    /**
     * @return array<string, string>
     */
    private function headerAman(BerkasSurat $berkasSurat): array
    {
        return [
            'Content-Type' => $berkasSurat->mime_type,
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store, max-age=0',
        ];
    }
}
