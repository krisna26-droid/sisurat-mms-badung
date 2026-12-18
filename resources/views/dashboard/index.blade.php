@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="space-y-6">
    {{-- Header Sapaan --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Halo, {{ auth()->user()->nama_lengkap }}</h1>
            <p class="mt-1 text-sm text-slate-600">
                {{ $sekarang->translatedFormat('l, d F Y') }} &middot; Majelis Madya Subak Kabupaten Badung
            </p>
        </div>
        <div class="flex flex-wrap gap-2">
            @can('nomor.ajukan')
                <a href="{{ route('surat-keluar.create') }}"
                   class="inline-flex items-center justify-center rounded-lg bg-[#173F33] px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-[#113127]">
                    + Ajukan Nomor Surat
                </a>
            @endcan
            @can('surat-masuk.catat')
                <a href="{{ route('surat-masuk.create') }}"
                   class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50">
                    + Catat Surat Masuk
                </a>
            @endcan
        </div>
    </div>

    {{-- Kartu Nomor Surat Keluar Terakhir --}}
    <div class="rounded-xl border border-[#173F33]/20 bg-[#173F33] p-5 text-white shadow-sm">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-medium uppercase tracking-wider text-emerald-200">Nomor Surat Keluar Terakhir Terbit</p>
                @if ($suratTerakhir)
                    <p class="mt-1 font-mono text-xl font-bold tracking-tight sm:text-2xl {{ $suratTerakhir->status === 'dibatalkan' ? 'line-through opacity-75' : '' }}">
                        {{ $suratTerakhir->nomor_surat }}
                    </p>
                    <p class="mt-1 text-xs text-emerald-100/90">
                        {{ $suratTerakhir->perihal }} &middot; {{ $suratTerakhir->tanggal_surat?->translatedFormat('d M Y') }}
                    </p>
                @else
                    <p class="mt-1 text-lg font-semibold text-emerald-100">Belum ada surat keluar diterbitkan.</p>
                @endif
            </div>
            @if ($suratTerakhir)
                <a href="{{ route('surat-keluar.show', $suratTerakhir) }}"
                   class="inline-flex shrink-0 items-center justify-center rounded-lg bg-white/15 px-4 py-2 text-xs font-semibold text-white hover:bg-white/25">
                    Lihat Detail
                </a>
            @endif
        </div>
    </div>

    {{-- Statistik Tahun Berjalan (Khusus Admin / dashboard.pantau-semua) --}}
    @if ($bisaPantauSemua && $statistik)
        <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
            <a href="{{ route('arsip.index', ['tipe' => 'keluar']) }}"
               class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm transition hover:border-[#173F33]/40">
                <p class="text-xs font-medium text-slate-500">Surat Keluar ({{ $tahunIni }})</p>
                <p class="mt-2 text-2xl font-bold text-slate-900">{{ number_format($statistik['surat_keluar'], 0, ',', '.') }}</p>
            </a>

            <a href="{{ route('arsip.index', ['tipe' => 'masuk']) }}"
               class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm transition hover:border-[#173F33]/40">
                <p class="text-xs font-medium text-slate-500">Surat Masuk ({{ $tahunIni }})</p>
                <p class="mt-2 text-2xl font-bold text-slate-900">{{ number_format($statistik['surat_masuk'], 0, ',', '.') }}</p>
            </a>

            <a href="{{ route('arsip.index', ['tipe' => 'keluar', 'status' => 'menunggu_unggahan']) }}"
               class="rounded-xl border border-amber-200 bg-amber-50/50 p-4 shadow-sm transition hover:border-amber-400">
                <p class="text-xs font-medium text-amber-800">Menunggu Unggahan</p>
                <p class="mt-2 text-2xl font-bold text-amber-700">{{ number_format($statistik['menunggu_unggahan'], 0, ',', '.') }}</p>
            </a>

            <a href="{{ route('arsip.index', ['tipe' => 'keluar', 'status' => 'dibatalkan']) }}"
               class="rounded-xl border border-red-200 bg-red-50/40 p-4 shadow-sm transition hover:border-red-400">
                <p class="text-xs font-medium text-red-700">Dibatalkan ({{ $tahunIni }})</p>
                <p class="mt-2 text-2xl font-bold text-red-700">{{ number_format($statistik['dibatalkan'], 0, ',', '.') }}</p>
            </a>
        </div>
    @endif

    {{-- Pemantauan Menunggu Unggahan --}}
    @if ($bisaPantauSemua)
        <div class="rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Surat Menunggu Unggahan Berkas</h2>
                    <p class="text-xs text-slate-500">Surat keluar yang sudah bernomor namun belum diunggah berkas finalnya.</p>
                </div>
                <a href="{{ route('arsip.index', ['tipe' => 'keluar', 'status' => 'menunggu_unggahan']) }}"
                   class="text-xs font-semibold text-[#173F33] hover:underline">
                    Lihat Semua
                </a>
            </div>

            @if ($semuaMenungguUnggahan->isEmpty())
                <p class="px-5 py-6 text-sm text-slate-500">Semua surat keluar sudah memiliki berkas arsip.</p>
            @else
                <div class="divide-y divide-slate-100">
                    @foreach ($semuaMenungguUnggahan as $item)
                        @php $lewatTenggat = $item->created_at->lt($batasTenggat); @endphp
                        <div class="flex flex-col gap-2 px-5 py-3.5 sm:flex-row sm:items-center sm:justify-between">
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-mono text-xs font-semibold text-slate-900">{{ $item->nomor_surat }}</span>
                                    @if ($lewatTenggat)
                                        <span class="rounded-full bg-red-100 px-2 py-0.5 text-[11px] font-semibold text-red-700">
                                            &gt; 7 Hari
                                        </span>
                                    @endif
                                </div>
                                <p class="mt-0.5 truncate text-sm text-slate-700">{{ $item->perihal }}</p>
                                <p class="text-xs text-slate-500">
                                    Pemohon: {{ $item->pembuat?->nama_lengkap ?? '-' }} &middot; Diajukan {{ $item->created_at->diffForHumans() }}
                                </p>
                            </div>
                            <a href="{{ route('surat-keluar.show', $item) }}"
                               class="inline-flex shrink-0 items-center justify-center rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                Buka / Unggah
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- 5 Aktivitas Surat Terbaru --}}
        <div class="rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                <h2 class="text-base font-bold text-slate-900">Aktivitas Surat Terbaru</h2>
                <a href="{{ route('arsip.index') }}" class="text-xs font-semibold text-[#173F33] hover:underline">
                    Buka Arsip
                </a>
            </div>

            @if ($aktivitasTerbaru->isEmpty())
                <p class="px-5 py-6 text-sm text-slate-500">Belum ada aktivitas surat tercatat.</p>
            @else
                <div class="divide-y divide-slate-100">
                    @foreach ($aktivitasTerbaru as $akt)
                        <a href="{{ $akt['url'] }}" class="flex flex-col gap-1 px-5 py-3.5 hover:bg-slate-50 sm:flex-row sm:items-center sm:justify-between">
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="rounded bg-slate-100 px-2 py-0.5 text-[11px] font-semibold text-slate-700">
                                        {{ $akt['tipe'] }}
                                    </span>
                                    <span class="font-mono text-xs font-semibold {{ $akt['status'] === 'dibatalkan' ? 'text-slate-400 line-through' : 'text-slate-900' }}">
                                        {{ $akt['nomor'] }}
                                    </span>
                                </div>
                                <p class="mt-1 truncate text-sm text-slate-800">{{ $akt['perihal'] }}</p>
                                <p class="text-xs text-slate-500">{{ $akt['pihak'] }} &middot; oleh {{ $akt['pembuat'] }}</p>
                            </div>
                            <span class="shrink-0 text-xs text-slate-400">{{ $akt['created_at']->diffForHumans() }}</span>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    @else
        {{-- Khusus Petugas: Daftar Surat Keluar Milik Sendiri yang Menunggu Unggahan --}}
        <div class="rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                <div>
                    <h2 class="text-base font-bold text-slate-900">
                        Surat Anda yang Menunggu Unggahan
                        @if ($totalTungguSaya > 0)
                            <span class="ml-1.5 rounded-full bg-amber-100 px-2 py-0.5 text-xs font-semibold text-amber-800">{{ $totalTungguSaya }}</span>
                        @endif
                    </h2>
                    <p class="text-xs text-slate-500">Unggah hasil pindai atau foto surat yang telah ditandatangani untuk melengkapi arsip.</p>
                </div>
            </div>

            @if ($tungguUnggahanSaya->isEmpty())
                <p class="px-5 py-6 text-sm text-slate-500">Tidak ada surat keluar Anda yang menunggu unggahan berkas.</p>
            @else
                <div class="divide-y divide-slate-100">
                    @foreach ($tungguUnggahanSaya as $item)
                        @php $lewatTenggat = $item->created_at->lt($batasTenggat); @endphp
                        <div class="flex flex-col gap-2 px-5 py-3.5 sm:flex-row sm:items-center sm:justify-between">
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-mono text-xs font-semibold text-slate-900">{{ $item->nomor_surat }}</span>
                                    @if ($lewatTenggat)
                                        <span class="rounded-full bg-red-100 px-2 py-0.5 text-[11px] font-semibold text-red-700">
                                            &gt; 7 Hari
                                        </span>
                                    @endif
                                </div>
                                <p class="mt-0.5 truncate text-sm text-slate-700">{{ $item->perihal }}</p>
                                <p class="text-xs text-slate-500">Tujuan: {{ $item->tujuan }} &middot; {{ $item->created_at->diffForHumans() }}</p>
                            </div>
                            <a href="{{ route('surat-keluar.show', $item) }}"
                               class="inline-flex shrink-0 items-center justify-center rounded-lg bg-[#173F33] px-3.5 py-1.5 text-xs font-semibold text-white hover:bg-[#113127]">
                                Unggah Berkas
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    @endif
</div>
@endsection