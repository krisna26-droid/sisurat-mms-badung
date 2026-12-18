<?php

namespace App\Http\Controllers;

use App\Models\SuratKeluar;
use App\Models\SuratMasuk;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $sekarang = Carbon::now('Asia/Makassar');
        $tahunIni = $sekarang->year;
        $batasTenggat = $sekarang->copy()->subDays(7);
        $bisaPantauSemua = $user->can('dashboard.pantau-semua');

        $suratTerakhir = SuratKeluar::with('jenisSurat')
            ->latest('id')
            ->first();

        $tungguUnggahanSaya = SuratKeluar::with('jenisSurat')
            ->where('created_by', $user->id)
            ->where('status', 'menunggu_unggahan')
            ->orderBy('created_at')
            ->limit(10)
            ->get();

        $totalTungguSaya = SuratKeluar::where('created_by', $user->id)
            ->where('status', 'menunggu_unggahan')
            ->count();

        $statistik = null;
        $semuaMenungguUnggahan = collect();
        $aktivitasTerbaru = collect();

        if ($bisaPantauSemua) {
            $batalKeluar = SuratKeluar::where('tahun', $tahunIni)
                ->where('status', 'dibatalkan')
                ->count();
            $batalMasuk = SuratMasuk::whereYear('tanggal_diterima', $tahunIni)
                ->where('status', 'dibatalkan')
                ->count();

            $statistik = [
                'surat_keluar' => SuratKeluar::where('tahun', $tahunIni)->count(),
                'surat_masuk' => SuratMasuk::whereYear('tanggal_diterima', $tahunIni)->count(),
                'menunggu_unggahan' => SuratKeluar::where('status', 'menunggu_unggahan')->count(),
                'dibatalkan' => $batalKeluar + $batalMasuk,
            ];

            $semuaMenungguUnggahan = SuratKeluar::with(['jenisSurat', 'pembuat'])
                ->where('status', 'menunggu_unggahan')
                ->orderBy('created_at')
                ->limit(15)
                ->get();

            $keluarTerbaru = SuratKeluar::with('pembuat')
                ->latest('created_at')
                ->limit(5)
                ->get()
                ->map(fn(SuratKeluar $s) => [
                    'tipe' => 'Surat Keluar',
                    'nomor' => $s->nomor_surat,
                    'perihal' => $s->perihal,
                    'pihak' => $s->tujuan,
                    'status' => $s->status,
                    'pembuat' => $s->pembuat?->nama_lengkap ?? '-',
                    'created_at' => $s->created_at,
                    'url' => route('surat-keluar.show', $s),
                ]);

            $masukTerbaru = SuratMasuk::with('pembuat')
                ->latest('created_at')
                ->limit(5)
                ->get()
                ->map(fn(SuratMasuk $s) => [
                    'tipe' => 'Surat Masuk',
                    'nomor' => $s->nomor_surat_asal,
                    'perihal' => $s->perihal,
                    'pihak' => $s->pengirim,
                    'status' => $s->status,
                    'pembuat' => $s->pembuat?->nama_lengkap ?? '-',
                    'created_at' => $s->created_at,
                    'url' => route('surat-masuk.show', $s),
                ]);

            $aktivitasTerbaru = $keluarTerbaru
                ->concat($masukTerbaru)
                ->sortByDesc('created_at')
                ->take(5)
                ->values();
        }

        return view('dashboard.index', [
            'sekarang' => $sekarang,
            'tahunIni' => $tahunIni,
            'batasTenggat' => $batasTenggat,
            'bisaPantauSemua' => $bisaPantauSemua,
            'suratTerakhir' => $suratTerakhir,
            'tungguUnggahanSaya' => $tungguUnggahanSaya,
            'totalTungguSaya' => $totalTungguSaya,
            'statistik' => $statistik,
            'semuaMenungguUnggahan' => $semuaMenungguUnggahan,
            'aktivitasTerbaru' => $aktivitasTerbaru,
        ]);
    }
}
