<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSuratKeluarRequest;
use App\Models\BerkasSurat;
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
    public function create(NomorSuratService $nomorSuratService): View
    {
        $zonaWaktu = (string) config('penomoran.zona_waktu', 'Asia/Makassar');

        $jenisSuratList = JenisSurat::aktif()->orderBy('nama')->get()
            ->each(fn (JenisSurat $jenis) => $jenis->setAttribute('segmen_nomor', $nomorSuratService->segmenJenis($jenis->kode)));

        return view('surat-keluar.create', [
            'jenisSuratList' => $jenisSuratList,
            'tokenPengajuan' => (string) Str::uuid(),
            'tanggalHariIni' => Carbon::now($zonaWaktu)->translatedFormat('d F Y'),
            'contohFormat' => $nomorSuratService->contohFormat(),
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
            ->with('status', $surat->wasRecentlyCreated
                ? 'Nomor surat berhasil diterbitkan. Unggah dokumennya setelah surat selesai ditandatangani.'
                : 'Pengajuan ini sudah diproses sebelumnya. Berikut nomor yang telah terbit.');
    }

    public function show(SuratKeluar $suratKeluar): View
    {
        $suratKeluar->load(['jenisSurat', 'pengaju', 'pembatal', 'berkas.pengunggah']);

        return view('surat-keluar.show', [
            'surat' => $suratKeluar,
            'maksBerkas' => BerkasSurat::MAKS_BERKAS,
            'maksUkuranKb' => BerkasSurat::MAKS_UKURAN_KB,
        ]);
    }
}
