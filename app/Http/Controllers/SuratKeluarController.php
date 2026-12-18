<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSuratKeluarRequest;
use App\Models\JenisSurat;
use App\Models\SuratKeluar;
use App\Services\NomorSuratService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class SuratKeluarController extends Controller
{
    public function create(): View
    {
        $zonaWaktu = (string) config('penomoran.zona_waktu', 'Asia/Makassar');

        return view('surat-keluar.create', [
            'jenisSuratList' => JenisSurat::aktif()->orderBy('nama')->get(),
            'tokenPengajuan' => (string) Str::uuid(),
            'tanggalHariIni' => Carbon::now($zonaWaktu)->translatedFormat('d F Y'),
        ]);
    }

    public function store(StoreSuratKeluarRequest $request, NomorSuratService $nomorSuratService): RedirectResponse
    {
        try {
            $surat = $nomorSuratService->terbitkanNomor(
                $request->validated(),
                $request->user()
            );
        } catch (Throwable $e) {
            Log::error('Gagal menerbitkan nomor surat keluar.', [
                'user_id' => $request->user()->id,
                'error' => $e->getMessage(),
            ]);

            return back()
                ->withInput()
                ->with('error', 'Nomor gagal diterbitkan. Silakan coba lagi.');
        }

        return redirect()
            ->route('surat-keluar.show', $surat)
            ->with('status', 'Nomor surat berhasil diterbitkan. Jangan lupa unggah dokumen setelah surat selesai ditandatangani.');
    }

    public function show(SuratKeluar $suratKeluar): View
    {
        $suratKeluar->load(['jenisSurat', 'pengaju', 'pembatal', 'berkas.pengunggah']);

        return view('surat-keluar.show', [
            'surat' => $suratKeluar,
        ]);
    }
}
