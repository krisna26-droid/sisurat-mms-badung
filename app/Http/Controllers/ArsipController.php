<?php

namespace App\Http\Controllers;

use App\Http\Requests\ArsipFilterRequest;
use App\Models\JenisSurat;
use App\Models\SuratKeluar;
use App\Models\SuratMasuk;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;

/**
 * Arsip bersama surat keluar & surat masuk (FR-09, FR-11, K-09).
 */
class ArsipController extends Controller
{
    private const PER_HALAMAN = 10;

    public function index(ArsipFilterRequest $request): View
    {
        $filter = $request->validated();
        $tipe = $filter['tipe'] ?? 'keluar';
        $q = trim((string) ($filter['q'] ?? ''));

        if ($tipe === 'masuk') {
            $query = SuratMasuk::with(['jenisSurat', 'pencatat'])->withCount('berkas');
            $kolomCari = ['nomor_surat_asal', 'perihal', 'pengirim'];
            $kolomTanggal = 'tanggal_diterima';
            $statusValid = array_keys(SuratMasuk::STATUS_LABEL);
        } else {
            $query = SuratKeluar::with(['jenisSurat', 'pengaju'])->withCount('berkas');
            $kolomCari = ['nomor_surat', 'perihal', 'tujuan'];
            $kolomTanggal = 'tanggal_surat';
            $statusValid = array_keys(SuratKeluar::STATUS_LABEL);
        }

        $this->terapkanFilter($query, $filter, $q, $kolomCari, $kolomTanggal, $statusValid);

        $daftarSurat = $query
            ->orderByDesc($kolomTanggal)
            ->orderByDesc('id')
            ->paginate(self::PER_HALAMAN)
            ->withQueryString();

        $filterAktif = collect($filter)
            ->except(['tipe', 'page'])
            ->filter(fn ($nilai) => $nilai !== null && $nilai !== '')
            ->count();

        return view('arsip.index', [
            'tipe' => $tipe,
            'filter' => $filter,
            'filterAktif' => $filterAktif,
            'jenisSuratList' => JenisSurat::orderBy('nama')->get(),
            'daftarSurat' => $daftarSurat,
            'totalKeluar' => SuratKeluar::count(),
            'totalMasuk' => SuratMasuk::count(),
        ]);
    }

    /**
     * @param  array<string, mixed>  $filter
     * @param  array<int, string>  $kolomCari
     * @param  array<int, string>  $statusValid
     */
    private function terapkanFilter(
        Builder $query,
        array $filter,
        string $q,
        array $kolomCari,
        string $kolomTanggal,
        array $statusValid
    ): void {
        if ($q !== '') {
            // Wildcard LIKE dari input pengguna di-escape agar "%" atau "_" dicari sebagai teks biasa.
            $like = '%' . addcslashes($q, '\\%_') . '%';

            $query->where(function (Builder $sub) use ($kolomCari, $like): void {
                foreach ($kolomCari as $kolom) {
                    $sub->orWhere($kolom, 'like', $like);
                }
            });
        }

        if (! empty($filter['kategori'])) {
            $query->where('kategori', $filter['kategori']);
        }

        if (! empty($filter['jenis_surat_id'])) {
            $query->where('jenis_surat_id', (int) $filter['jenis_surat_id']);
        }

        if (! empty($filter['status']) && in_array($filter['status'], $statusValid, true)) {
            $query->where('status', $filter['status']);
        }

        // Kolom DATE dibandingkan langsung (tanpa fungsi DATE()) agar index tetap terpakai.
        // Batas akhir memakai "< hari berikutnya" supaya tanggal akhir ikut terhitung di semua driver.
        if (! empty($filter['tanggal_awal'])) {
            $query->where($kolomTanggal, '>=', $filter['tanggal_awal']);
        }

        if (! empty($filter['tanggal_akhir'])) {
            $query->where($kolomTanggal, '<', Carbon::parse($filter['tanggal_akhir'])->addDay()->toDateString());
        }
    }
}
