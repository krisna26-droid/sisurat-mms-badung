<?php

namespace App\Http\Controllers;

use App\Http\Requests\BatalkanSuratRequest;
use App\Models\SuratKeluar;
use App\Models\SuratMasuk;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class PembatalanController extends Controller
{
    public function batalkanSuratKeluar(BatalkanSuratRequest $request, SuratKeluar $suratKeluar): RedirectResponse
    {
        if ($suratKeluar->status === SuratKeluar::STATUS_DIBATALKAN) {
            return back()->with('status', 'Surat ini sudah berstatus Dibatalkan.');
        }

        Gate::authorize('batalkan', $suratKeluar);

        $suratKeluar->update([
            'status' => SuratKeluar::STATUS_DIBATALKAN,
            'dibatalkan_oleh' => $request->user()->id,
            'dibatalkan_pada' => now(),
            'alasan_batal' => $request->string('alasan_batal')->toString(),
        ]);

        return redirect()
            ->route('surat-keluar.show', $suratKeluar)
            ->with('status', 'Surat keluar berhasil ditandai sebagai Dibatalkan. Nomor tidak akan dipakai ulang.');
    }

    public function batalkanSuratMasuk(BatalkanSuratRequest $request, SuratMasuk $suratMasuk): RedirectResponse
    {
        if ($suratMasuk->status === SuratMasuk::STATUS_DIBATALKAN) {
            return back()->with('status', 'Surat masuk ini sudah berstatus Dibatalkan.');
        }

        Gate::authorize('batalkan', $suratMasuk);

        $suratMasuk->update([
            'status' => SuratMasuk::STATUS_DIBATALKAN,
            'dibatalkan_oleh' => $request->user()->id,
            'dibatalkan_pada' => now(),
            'alasan_batal' => $request->string('alasan_batal')->toString(),
        ]);

        return back()->with('status', 'Surat masuk berhasil ditandai sebagai Dibatalkan.');
    }
}
