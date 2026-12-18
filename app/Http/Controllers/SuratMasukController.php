<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSuratMasukRequest;
use App\Models\JenisSurat;
use App\Models\SuratMasuk;
use App\Services\BerkasService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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
        ]);
    }

    public function cekDuplikat(Request $request): JsonResponse
    {
        $nomor = trim((string)$request->query('nomor_surat_asal', ''));
        $pengirim = trim((string)$request->query('pengirim', ''));

        $duplikat = $nomor !== '' && $pengirim !== ''
            && SuratMasuk::where('nomor_surat_asal', $nomor)
            ->where('pengirim', $pengirim)
            ->exists();

        return response()->json(['duplikat' => $duplikat]);
    }

    public function store(StoreSuratMasukRequest $request, BerkasService $berkasService): RedirectResponse
    {
        $data = $request->validated();

        try {
            $surat = DB::transaction(function () use ($data, $request, $berkasService): SuratMasuk {
                $suratMasuk = SuratMasuk::create([
                    'nomor_surat_asal' => $data['nomor_surat_asal'],
                    'pengirim' => $data['pengirim'],
                    'kategori' => $data['kategori'],
                    'jenis_surat_id' => $data['jenis_surat_id'] ?? null,
                    'perihal' => $data['perihal'],
                    'tanggal_surat' => $data['tanggal_surat'],
                    'tanggal_diterima' => $data['tanggal_diterima'],
                    'keterangan' => $data['keterangan'] ?? null,
                    'status' => SuratMasuk::STATUS_TERARSIP,
                    'dicatat_oleh' => $request->user()->id,
                ]);

                $berkasService->simpanUntukSuratMasuk(
                    $suratMasuk,
                    $request->file('berkas', []),
                    $request->user()
                );

                return $suratMasuk;
            });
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
