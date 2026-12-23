<?php

namespace App\Http\Controllers;

use App\Models\SuratKeluar;
use App\Models\SuratMasuk;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class DashboardController extends Controller
{
    private const BATAS_DAFTAR_TUNGGU = 10;

    private const BATAS_AKTIVITAS = 5;

    public function index(Request $request): View
    {
        $user = $request->user();
        $sekarang = Carbon::now((string) config('penomoran.zona_waktu', 'Asia/Makassar'));
        $tahunIni = $sekarang->year;
        $batasTenggat = now()->subDays(SuratKeluar::TENGGAT_UNGGAH_HARI);
        $bisaPantauSemua = $user->can('dashboard.pantau-semua');

        $suratTerakhir = SuratKeluar::with('jenisSurat')->latest('id')->first();

        // Admin memantau seluruh surat tertunda; Petugas hanya miliknya sendiri (PRD 5.6).
        $queryTunggu = SuratKeluar::menungguUnggahan()
            ->when(! $bisaPantauSemua, fn ($q) => $q->where('diajukan_oleh', $user->id));

        $daftarTunggu = (clone $queryTunggu)
            ->with(['jenisSurat', 'pengaju'])
            ->orderBy('created_at')
            ->orderBy('id')
            ->limit(self::BATAS_DAFTAR_TUNGGU)
            ->get();

        $totalTunggu = (clone $queryTunggu)->count();
        $totalLewatTenggat = (clone $queryTunggu)->where('created_at', '<', $batasTenggat)->count();

        $statistik = null;

        if ($bisaPantauSemua) {
            $awalTahun = $sekarang->copy()->startOfYear()->toDateString();
            $akhirTahun = $sekarang->copy()->endOfYear()->toDateString();
            $awalTahunDepan = $sekarang->copy()->addYear()->startOfYear()->toDateString();
            $masukTahunIni = fn () => SuratMasuk::where('tanggal_diterima', '>=', $awalTahun)
                ->where('tanggal_diterima', '<', $awalTahunDepan);

            $statistik = [
                'surat_keluar' => SuratKeluar::where('tahun', $tahunIni)->count(),
                'surat_masuk' => $masukTahunIni()->count(),
                'batal_keluar' => SuratKeluar::where('tahun', $tahunIni)
                    ->where('status', SuratKeluar::STATUS_DIBATALKAN)
                    ->count(),
                'batal_masuk' => $masukTahunIni()
                    ->where('status', SuratMasuk::STATUS_DIBATALKAN)
                    ->count(),
                'pengguna_aktif' => User::where('is_active', true)->count(),
                'rentang' => ['tanggal_awal' => $awalTahun, 'tanggal_akhir' => $akhirTahun],
            ];
        }

        return view('dashboard.index', [
            'user' => $user,
            'sekarang' => $sekarang,
            'tahunIni' => $tahunIni,
            'bisaPantauSemua' => $bisaPantauSemua,
            'suratTerakhir' => $suratTerakhir,
            'daftarTunggu' => $daftarTunggu,
            'totalTunggu' => $totalTunggu,
            'totalLewatTenggat' => $totalLewatTenggat,
            'statistik' => $statistik,
            // Admin melihat aktivitas semua pengguna; Petugas hanya surat yang ia ajukan atau catat.
            'aktivitasTerbaru' => $this->aktivitasTerbaru($bisaPantauSemua ? null : $user->id),
        ]);
    }

    /**
     * Gabungan 5 surat keluar/masuk terbaru, diurutkan berdasarkan waktu pencatatan.
     *
     * @param  int|null  $userId  batasi pada surat milik pengguna ini
     * @return Collection<int, array<string, mixed>>
     */
    private function aktivitasTerbaru(?int $userId): Collection
    {
        $keluar = SuratKeluar::with('pengaju')
            ->when($userId !== null, fn ($q) => $q->where('diajukan_oleh', $userId))
            ->latest('created_at')
            ->latest('id')
            ->limit(self::BATAS_AKTIVITAS)
            ->get()
            ->map(fn (SuratKeluar $s) => [
                'tipe' => 'Surat Keluar',
                'nomor' => $s->nomor_surat,
                'perihal' => $s->perihal,
                'pihak' => 'Kepada ' . $s->tujuan,
                'status' => $s->status,
                'status_label' => $s->statusLabel(),
                'oleh' => $s->pengaju?->nama ?? '-',
                'waktu' => $s->created_at,
                'url' => route('surat-keluar.show', $s),
            ]);

        $masuk = SuratMasuk::with('pencatat')
            ->when($userId !== null, fn ($q) => $q->where('dicatat_oleh', $userId))
            ->latest('created_at')
            ->latest('id')
            ->limit(self::BATAS_AKTIVITAS)
            ->get()
            ->map(fn (SuratMasuk $s) => [
                'tipe' => 'Surat Masuk',
                'nomor' => $s->nomor_surat_asal,
                'perihal' => $s->perihal,
                'pihak' => 'Dari ' . $s->pengirim,
                'status' => $s->status,
                'status_label' => $s->statusLabel(),
                'oleh' => $s->pencatat?->nama ?? '-',
                'waktu' => $s->created_at,
                'url' => route('surat-masuk.show', $s),
            ]);

        return $keluar->concat($masuk)
            ->sortByDesc(fn (array $a) => $a['waktu']?->getTimestamp() ?? 0)
            ->take(self::BATAS_AKTIVITAS)
            ->values();
    }
}
