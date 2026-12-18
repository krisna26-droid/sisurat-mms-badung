<?php

namespace App\Http\Controllers;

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
        Gate::authorize('unggah', $suratKeluar);

        try {
            $berkasService->simpanUntukSuratKeluar(
                $suratKeluar,
                $request->file('berkas', []),
                $request->user()
            );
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

        $disk = Storage::disk('local');
        if (! $disk->exists($berkasSurat->path)) {
            Log::error('Berkas surat hilang dari storage.', [
                'berkas_id' => $berkasSurat->id,
                'path' => $berkasSurat->path,
            ]);
            abort(404);
        }

        return $disk->response($berkasSurat->path, $berkasSurat->nama_asli, [
            'Content-Type' => $berkasSurat->mime_type,
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function download(BerkasSurat $berkasSurat): StreamedResponse
    {
        Gate::authorize('akses', $berkasSurat);

        $disk = Storage::disk('local');
        if (! $disk->exists($berkasSurat->path)) {
            Log::error('Berkas surat hilang dari storage saat unduh.', [
                'berkas_id' => $berkasSurat->id,
                'path' => $berkasSurat->path,
            ]);
            abort(404);
        }

        return $disk->download($berkasSurat->path, $berkasSurat->nama_asli, [
            'Content-Type' => $berkasSurat->mime_type,
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
