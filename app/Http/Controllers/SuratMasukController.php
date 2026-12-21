<?php

namespace App\Http\Controllers;

use App\Exceptions\OperasiSuratDitolak;
use App\Http\Requests\StoreSuratMasukRequest;
use App\Models\BerkasSurat;
use App\Models\JenisSurat;
use App\Models\SuratMasuk;
use App\Services\BerkasService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Throwable;

class SuratMasukController extends Controller
{
    public function create(): View
    {
        $zonaWaktu = (string) config('penomoran.zona_waktu', 'Asia/Makassar');

        return view('surat-masuk.create', [
            'jenisSuratList' => JenisSurat::aktif()->orderBy('nama')->get(),
            'hariIni' => Carbon::now($zonaWaktu)->toDateString(),
            'maksBerkas' => BerkasSurat::MAKS_BERKAS,
            'maksUkuranKb' => BerkasSurat::MAKS_UKURAN_KB,
        ]);
    }

    /**
     * Peringatan dini duplikat berdasarkan nomor surat asal + pengirim (FR-08).
     */
    public function cekDuplikat(Request $request): JsonResponse
    {
        $nomor = trim((string) $request->query('nomor_surat_asal', ''));
        $pengirim = trim((string) $request->query('pengirim', ''));

        if ($nomor === '' || $pengirim === '' || mb_strlen($nomor) > 100 || mb_strlen($pengirim) > 255) {
            return response()->json(['duplikat' => false, 'surat' => null]);
        }

        $surat = SuratMasuk::where('nomor_surat_asal', $nomor)
            ->where('pengirim', $pengirim)
            ->latest('id')
            ->first(['id', 'tanggal_diterima', 'status']);

        return response()->json([
            'duplikat' => $surat !== null,
            'surat' => $surat ? [
                'tanggal_diterima' => $surat->tanggal_diterima?->translatedFormat('d F Y'),
                'status' => $surat->statusLabel(),
                'url' => route('surat-masuk.show', $surat),
            ] : null,
        ]);
    }

    public function store(StoreSuratMasukRequest $request, BerkasService $berkasService): RedirectResponse
    {
        try {
            $surat = $berkasService->arsipkanSuratMasuk(
                $request->validated(),
                $request->file('berkas', []),
                $request->user()
            );
        } catch (OperasiSuratDitolak $e) {
            return back()->withInput()->with('error', $e->getMessage());
        } catch (Throwable $e) {
            Log::error('Gagal menyimpan surat masuk.', [
                'user_id' => $request->user()->id,
                'error' => $e->getMessage(),
            ]);

            return back()
                ->withInput()
                ->with('error', 'Surat masuk gagal disimpan. Silakan coba lagi.');
        }

        return redirect()
            ->route('surat-masuk.show', $surat)
            ->with('status', 'Surat masuk dan berkasnya berhasil dicatat serta diarsipkan.');
    }

    public function show(SuratMasuk $suratMasuk): View
    {
        $suratMasuk->load(['jenisSurat', 'pencatat', 'pembatal', 'berkas.pengunggah']);

        return view('surat-masuk.show', [
            'surat' => $suratMasuk,
        ]);
    }
}
