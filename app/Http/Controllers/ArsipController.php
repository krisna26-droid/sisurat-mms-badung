<?php

namespace App\Http\Controllers;

use App\Http\Requests\ArsipFilterRequest;
use App\Models\JenisSurat;
use App\Models\SuratKeluar;
use App\Models\SuratMasuk;
use Illuminate\View\View;

class ArsipController extends Controller
{
    public function index(ArsipFilterRequest $request): View
    {
        $filter = $request->validated();
        $tipe = $filter['tipe'] ?? 'keluar';
        $q = isset($filter['q']) ? trim($filter['q']) : null;

        $jenisSuratList = JenisSurat::orderBy('nama')->get();
        $totalKeluar = SuratKeluar::count();
        $totalMasuk = SuratMasuk::count();

        if ($tipe === 'masuk') {
            $query = SuratMasuk::with(['jenisSurat', 'pembuat'])
                ->withCount('berkas');

            if ($q !== null && $q !== '') {
                $query->where(function ($sub) use ($q) {
                    $sub->where('nomor_surat_asal', 'like', "%{$q}%")
                        ->orWhere('perihal', 'like', "%{$q}%")
                        ->orWhere('pengirim', 'like', "%{$q}%");
                });
            }

            if (! empty($filter['kategori'])) {
                $query->where('kategori', $filter['kategori']);
            }

            if (! empty($filter['jenis_surat_id'])) {
                $query->where('jenis_surat_id', $filter['jenis_surat_id']);
            }

            if (! empty($filter['status']) && in_array($filter['status'], ['terarsip', 'dibatalkan'], true)) {
                $query->where('status', $filter['status']);
            }

            if (! empty($filter['tanggal_awal'])) {
                $query->whereDate('tanggal_diterima', '>=', $filter['tanggal_awal']);
            }

            if (! empty($filter['tanggal_akhir'])) {
                $query->whereDate('tanggal_diterima', '<=', $filter['tanggal_akhir']);
            }

            $daftarSurat = $query
                ->orderByDesc('tanggal_diterima')
                ->orderByDesc('id')
                ->paginate(10)
                ->withQueryString();
        } else {
            $query = SuratKeluar::with(['jenisSurat', 'pembuat'])
                ->withCount('berkas');

            if ($q !== null && $q !== '') {
                $query->where(function ($sub) use ($q) {
                    $sub->where('nomor_surat', 'like', "%{$q}%")
                        ->orWhere('perihal', 'like', "%{$q}%")
                        ->orWhere('tujuan', 'like', "%{$q}%");
                });
            }

            if (! empty($filter['kategori'])) {
                $query->where('kategori', $filter['kategori']);
            }

            if (! empty($filter['jenis_surat_id'])) {
                $query->where('jenis_surat_id', $filter['jenis_surat_id']);
            }

            if (! empty($filter['status'])) {
                $query->where('status', $filter['status']);
            }

            if (! empty($filter['tanggal_awal'])) {
                $query->whereDate('tanggal_surat', '>=', $filter['tanggal_awal']);
            }

            if (! empty($filter['tanggal_akhir'])) {
                $query->whereDate('tanggal_surat', '<=', $filter['tanggal_akhir']);
            }

            $daftarSurat = $query
                ->orderByDesc('tanggal_surat')
                ->orderByDesc('id')
                ->paginate(10)
                ->withQueryString();
        }

        return view('arsip.index', [
            'tipe' => $tipe,
            'filter' => $filter,
            'jenisSuratList' => $jenisSuratList,
            'daftarSurat' => $daftarSurat,
            'totalKeluar' => $totalKeluar,
            'totalMasuk' => $totalMasuk,
        ]);
    }
}
