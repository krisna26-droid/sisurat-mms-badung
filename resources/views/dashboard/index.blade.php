@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    @php
        $jam = $sekarang->hour;
        $salam = $jam < 11 ? 'Selamat pagi' : ($jam < 15 ? 'Selamat siang' : ($jam < 19 ? 'Selamat sore' : 'Selamat malam'));
        $urlTunggu = route('arsip.index', ['tipe' => 'keluar', 'status' => 'menunggu_unggahan']);
    @endphp

    <x-page-header title="{{ $salam }}, {{ $user->nama }}"
                   description="{{ $sekarang->translatedFormat('l, d F Y') }} · {{ $bisaPantauSemua ? 'Pemantauan seluruh surat Majelis Madya Subak Kabupaten Badung' : 'Ringkasan pekerjaan surat Anda' }}">
        <x-slot:actions>
            @can('surat-masuk.catat')
                <a href="{{ route('surat-masuk.create') }}" class="btn btn-secondary">
                    <x-icon name="inbox" />Catat Surat Masuk
                </a>
            @endcan
            @can('nomor.ajukan')
                <a href="{{ route('surat-keluar.create') }}" class="btn btn-primary">
                    <x-icon name="file-plus" />Ajukan Nomor Surat
                </a>
            @endcan
        </x-slot:actions>
    </x-page-header>

    {{-- Hal yang butuh tindakan diletakkan paling atas --}}
    @if ($totalLewatTenggat > 0)
        <div class="alert alert-warning mb-6 items-center">
            <x-icon name="alert-triangle" />
            <p class="flex-1">
                <span class="font-semibold">{{ $totalLewatTenggat }} surat keluar</span>
                {{ $bisaPantauSemua ? 'belum diunggah berkasnya' : 'milik Anda belum diunggah berkasnya' }}
                lebih dari {{ \App\Models\SuratKeluar::TENGGAT_UNGGAH_HARI }} hari sejak nomor terbit.
            </p>
            <a href="#daftar-tunggu" class="shrink-0 text-sm font-semibold text-amber-900 underline-offset-2 hover:underline">Lihat daftar</a>
        </div>
    @endif

    <div class="grid gap-6 lg:grid-cols-3 [&>*]:min-w-0">
        {{-- Kolom utama --}}
        <div class="space-y-6 lg:col-span-2">
            @if ($bisaPantauSemua && $statistik)
                <section class="card" aria-labelledby="judul-ringkasan">
                    <div class="card-header">
                        <h2 id="judul-ringkasan" class="card-title">Ringkasan Tahun {{ $tahunIni }}</h2>
                        <a href="{{ route('arsip.index') }}" class="text-xs font-semibold text-brand-700 hover:underline">Buka arsip</a>
                    </div>
                    <dl class="grid grid-cols-2 divide-slate-100 sm:grid-cols-4 sm:divide-x">
                        <a href="{{ route('arsip.index', ['tipe' => 'keluar'] + $statistik['rentang']) }}" class="group border-b border-slate-100 p-5 hover:bg-slate-50 sm:border-b-0">
                            <dt class="text-xs font-medium text-slate-500">Surat keluar</dt>
                            <dd class="mt-1.5 text-2xl font-semibold tabular-nums text-slate-900">{{ number_format($statistik['surat_keluar'], 0, ',', '.') }}</dd>
                            <dd class="mt-0.5 text-xs text-slate-400 group-hover:text-brand-700">nomor terbit</dd>
                        </a>
                        <a href="{{ route('arsip.index', ['tipe' => 'masuk'] + $statistik['rentang']) }}" class="group border-b border-l border-slate-100 p-5 hover:bg-slate-50 sm:border-b-0 sm:border-l-0">
                            <dt class="text-xs font-medium text-slate-500">Surat masuk</dt>
                            <dd class="mt-1.5 text-2xl font-semibold tabular-nums text-slate-900">{{ number_format($statistik['surat_masuk'], 0, ',', '.') }}</dd>
                            <dd class="mt-0.5 text-xs text-slate-400 group-hover:text-brand-700">tercatat</dd>
                        </a>
                        <a href="{{ $urlTunggu }}" class="group p-5 hover:bg-slate-50">
                            <dt class="text-xs font-medium text-slate-500">Menunggu unggahan</dt>
                            <dd class="mt-1.5 text-2xl font-semibold tabular-nums {{ $totalTunggu > 0 ? 'text-amber-700' : 'text-slate-900' }}">{{ number_format($totalTunggu, 0, ',', '.') }}</dd>
                            <dd class="mt-0.5 text-xs text-slate-400 group-hover:text-brand-700">semua tahun</dd>
                        </a>
                        <div class="border-l border-slate-100 p-5 sm:border-l-0">
                            <dt class="text-xs font-medium text-slate-500">Dibatalkan</dt>
                            <dd class="mt-1.5 text-2xl font-semibold tabular-nums text-slate-900">{{ number_format($statistik['batal_keluar'] + $statistik['batal_masuk'], 0, ',', '.') }}</dd>
                            <dd class="mt-0.5 text-xs text-slate-400">
                                <a href="{{ route('arsip.index', ['tipe' => 'keluar', 'status' => 'dibatalkan'] + $statistik['rentang']) }}" class="hover:text-brand-700 hover:underline">{{ $statistik['batal_keluar'] }} keluar</a>
                                ·
                                <a href="{{ route('arsip.index', ['tipe' => 'masuk', 'status' => 'dibatalkan'] + $statistik['rentang']) }}" class="hover:text-brand-700 hover:underline">{{ $statistik['batal_masuk'] }} masuk</a>
                            </dd>
                        </div>
                    </dl>
                </section>
            @endif

            {{-- Daftar surat menunggu unggahan --}}
            <section id="daftar-tunggu" class="card scroll-mt-20" aria-labelledby="judul-tunggu">
                <div class="card-header">
                    <div>
                        <h2 id="judul-tunggu" class="card-title">
                            {{ $bisaPantauSemua ? 'Surat Menunggu Unggahan Berkas' : 'Surat Anda yang Menunggu Unggahan' }}
                        </h2>
                        <p class="mt-0.5 text-xs text-slate-500">
                            {{ $bisaPantauSemua ? 'Seluruh petugas · diurutkan dari yang paling lama' : 'Unggah hasil pindai atau foto surat yang sudah ditandatangani.' }}
                        </p>
                    </div>
                    @if ($totalTunggu > 0)
                        <span class="badge badge-warning">{{ $totalTunggu }}</span>
                    @endif
                </div>

                @if ($daftarTunggu->isEmpty())
                    <x-empty-state icon="check-circle" title="Tidak ada yang tertunda"
                                   :message="$bisaPantauSemua ? 'Semua surat keluar yang bernomor sudah memiliki berkas arsip.' : 'Semua surat keluar Anda sudah diarsipkan.'" />
                @else
                    <ul class="divide-y divide-slate-100">
                        @foreach ($daftarTunggu as $item)
                            <li class="flex flex-col gap-3 px-5 py-3.5 sm:flex-row sm:items-center sm:justify-between">
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <a href="{{ route('surat-keluar.show', $item) }}" class="nomor-surat text-sm font-semibold text-slate-900 hover:text-brand-700">{{ $item->nomor_surat }}</a>
                                        @if ($item->lewatTenggatUnggah())
                                            <span class="badge badge-danger">&gt; {{ \App\Models\SuratKeluar::TENGGAT_UNGGAH_HARI }} hari</span>
                                        @endif
                                    </div>
                                    <p class="mt-0.5 truncate text-sm text-slate-700">{{ $item->perihal }}</p>
                                    <p class="mt-0.5 text-xs text-slate-500">
                                        @if ($bisaPantauSemua)
                                            {{ $item->pengaju?->nama ?? '-' }} ·
                                        @else
                                            Kepada {{ $item->tujuan }} ·
                                        @endif
                                        nomor terbit {{ $item->created_at->diffForHumans() }}
                                    </p>
                                </div>
                                @can('unggah', $item)
                                    <a href="{{ route('surat-keluar.show', $item) }}#berkas" class="btn btn-primary btn-sm shrink-0 self-start sm:self-center">
                                        <x-icon name="upload" />Unggah Berkas
                                    </a>
                                @else
                                    <a href="{{ route('surat-keluar.show', $item) }}" class="btn btn-secondary btn-sm shrink-0 self-start sm:self-center">Lihat</a>
                                @endcan
                            </li>
                        @endforeach
                    </ul>
                    @if ($totalTunggu > $daftarTunggu->count())
                        <div class="border-t border-slate-100 px-5 py-3 text-right">
                            <a href="{{ $urlTunggu }}" class="text-xs font-semibold text-brand-700 hover:underline">
                                Lihat {{ $totalTunggu - $daftarTunggu->count() }} lainnya di arsip
                            </a>
                        </div>
                    @endif
                @endif
            </section>
        </div>

        {{-- Kolom samping --}}
        <div class="space-y-6">
            <section class="overflow-hidden rounded-xl bg-brand-800 text-white" aria-labelledby="judul-nomor-terakhir">
                <div class="p-5">
                    <h2 id="judul-nomor-terakhir" class="text-xs font-medium text-brand-200">Nomor surat keluar terakhir terbit</h2>
                    @if ($suratTerakhir)
                        <p class="nomor-surat mt-2 text-lg font-semibold break-all {{ $suratTerakhir->isDibatalkan() ? 'line-through opacity-70' : '' }}">
                            {{ $suratTerakhir->nomor_surat }}
                        </p>
                        <p class="mt-1 line-clamp-2 text-sm text-brand-100/90">{{ $suratTerakhir->perihal }}</p>
                        <p class="mt-1 text-xs text-brand-200/80">
                            {{ $suratTerakhir->tanggal_surat?->translatedFormat('d F Y') }}
                            @if ($suratTerakhir->isDibatalkan()) · Dibatalkan @endif
                        </p>
                    @else
                        <p class="mt-2 text-sm text-brand-100">Belum ada surat keluar yang diterbitkan.</p>
                    @endif
                </div>
                @if ($suratTerakhir)
                    <div class="flex border-t border-white/10">
                        <button type="button" data-copy="{{ $suratTerakhir->nomor_surat }}"
                                class="flex flex-1 cursor-pointer items-center justify-center gap-2 py-2.5 text-xs font-medium text-brand-100 hover:bg-white/5">
                            <x-icon name="copy" class="size-4" /><span data-copy-label>Salin nomor</span>
                        </button>
                        <a href="{{ route('surat-keluar.show', $suratTerakhir) }}"
                           class="flex flex-1 items-center justify-center gap-2 border-l border-white/10 py-2.5 text-xs font-medium text-brand-100 hover:bg-white/5">
                            Lihat detail<x-icon name="chevron-right" class="size-4" />
                        </a>
                    </div>
                @endif
            </section>

            @if ($bisaPantauSemua)
                <section class="card" aria-labelledby="judul-aktivitas">
                    <div class="card-header">
                        <h2 id="judul-aktivitas" class="card-title">Aktivitas Surat Terbaru</h2>
                    </div>
                    @if ($aktivitasTerbaru->isEmpty())
                        <x-empty-state icon="clock" title="Belum ada aktivitas" message="Surat yang diajukan atau dicatat akan muncul di sini." />
                    @else
                        <ul class="divide-y divide-slate-100">
                            @foreach ($aktivitasTerbaru as $akt)
                                <li>
                                    <a href="{{ $akt['url'] }}" class="block px-5 py-3 hover:bg-slate-50">
                                        <div class="flex items-center justify-between gap-2 text-xs text-slate-500">
                                            <span class="inline-flex items-center gap-1.5">
                                                <x-icon :name="$akt['tipe'] === 'Surat Keluar' ? 'file-plus' : 'inbox'" class="size-3.5" />{{ $akt['tipe'] }}
                                            </span>
                                            <span>{{ $akt['waktu']?->diffForHumans() }}</span>
                                        </div>
                                        <p class="nomor-surat mt-1 truncate text-xs font-semibold {{ $akt['status'] === 'dibatalkan' ? 'text-slate-400 line-through' : 'text-slate-900' }}">{{ $akt['nomor'] }}</p>
                                        <p class="mt-0.5 truncate text-sm text-slate-700">{{ $akt['perihal'] }}</p>
                                        <p class="mt-0.5 truncate text-xs text-slate-500">{{ $akt['pihak'] }} · oleh {{ $akt['oleh'] }}</p>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </section>
            @else
                <section class="card p-5" aria-labelledby="judul-alur">
                    <h2 id="judul-alur" class="card-title">Alur surat keluar</h2>
                    <ol class="mt-3 space-y-3 text-sm text-slate-600">
                        <li class="flex gap-3"><span class="flex size-6 shrink-0 items-center justify-center rounded-full bg-brand-50 text-xs font-semibold text-brand-800">1</span>Ajukan nomor, nomor langsung terbit.</li>
                        <li class="flex gap-3"><span class="flex size-6 shrink-0 items-center justify-center rounded-full bg-brand-50 text-xs font-semibold text-brand-800">2</span>Cetak dan tandatangani surat dengan nomor tersebut.</li>
                        <li class="flex gap-3"><span class="flex size-6 shrink-0 items-center justify-center rounded-full bg-brand-50 text-xs font-semibold text-brand-800">3</span>Unggah pindaian atau foto surat agar status menjadi Terarsip.</li>
                    </ol>
                </section>
            @endif
        </div>
    </div>
@endsection
