<?php

namespace App\Http\Controllers;

use App\Http\Requests\BatalkanSuratRequest;
use App\Models\SuratKeluar;
use App\Models\SuratMasuk;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

/**
 * Pembatalan khusus Administrator (FR-12 / K-07). Data dan nomor tetap tersimpan permanen
 * dengan status Dibatalkan beserta alasan wajib; tidak ada penghapusan.
 */
class PembatalanController extends Controller
{
    public function batalkanSuratKeluar(BatalkanSuratRequest $request, SuratKeluar $suratKeluar): RedirectResponse
    {
        if ($suratKeluar->isDibatalkan()) {
            return redirect()->route('surat-keluar.show', $suratKeluar)->with('status', 'Surat ini sudah berstatus Dibatalkan.');
        }

        Gate::authorize('batalkan', $suratKeluar);

        $berhasil = DB::transaction(function () use ($request, $suratKeluar): bool {
            $terkunci = SuratKeluar::whereKey($suratKeluar->getKey())->lockForUpdate()->firstOrFail();

            if ($terkunci->isDibatalkan()) {
                return false;
            }

            $terkunci->update([
                'status' => SuratKeluar::STATUS_DIBATALKAN,
                'dibatalkan_oleh' => $request->user()->id,
                'dibatalkan_pada' => now(),
                'alasan_batal' => $request->string('alasan_batal')->toString(),
            ]);

            return true;
        });

        return redirect()
            ->route('surat-keluar.show', $suratKeluar)
            ->with('status', $berhasil
                ? 'Surat keluar ditandai Dibatalkan. Nomornya tetap tercatat dan tidak akan dipakai ulang.'
                : 'Surat ini sudah dibatalkan oleh Administrator lain.');
    }

    public function batalkanSuratMasuk(BatalkanSuratRequest $request, SuratMasuk $suratMasuk): RedirectResponse
    {
        if ($suratMasuk->isDibatalkan()) {
            return redirect()->route('surat-masuk.show', $suratMasuk)->with('status', 'Surat masuk ini sudah berstatus Dibatalkan.');
        }

        Gate::authorize('batalkan', $suratMasuk);

        $berhasil = DB::transaction(function () use ($request, $suratMasuk): bool {
            $terkunci = SuratMasuk::whereKey($suratMasuk->getKey())->lockForUpdate()->firstOrFail();

            if ($terkunci->isDibatalkan()) {
                return false;
            }

            $terkunci->update([
                'status' => SuratMasuk::STATUS_DIBATALKAN,
                'dibatalkan_oleh' => $request->user()->id,
                'dibatalkan_pada' => now(),
                'alasan_batal' => $request->string('alasan_batal')->toString(),
            ]);

            return true;
        });

        return redirect()
            ->route('surat-masuk.show', $suratMasuk)
            ->with('status', $berhasil
                ? 'Surat masuk ditandai Dibatalkan. Data dan berkasnya tetap tersimpan.'
                : 'Surat masuk ini sudah dibatalkan oleh Administrator lain.');
    }
}
