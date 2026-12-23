@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    @php
        $tenggat = \App\Models\SuratKeluar::TENGGAT_UNGGAH_HARI;
        $urlTunggu = route('arsip.index', ['tipe' => 'keluar', 'status' => 'menunggu_unggahan']);
        $angka = fn (int $n) => number_format($n, 0, ',', '.');
    @endphp

    <x-page-header title="{{ $bisaPantauSemua ? 'Pemantauan surat' : 'Pekerjaan surat Anda' }}"
                   description="{{ $sekarang->translatedFormat('l, d F Y') }}">
        {{-- Di ponsel kedua tindakan ini sudah ada di bilah bawah --}}
        <x-slot:actions class="max-md:hidden">
            @can('surat-masuk.catat')
                <a href="{{ route('surat-masuk.create') }}" class="btn btn-secondary"><x-icon name="inbox" />Catat Surat Masuk</a>
            @endcan
            @can('nomor.ajukan')
                <a href="{{ route('surat-keluar.create') }}" class="btn btn-primary"><x-icon name="file-plus" />Ajukan Nomor Surat</a>
            @endcan
        </x-slot:actions>
    </x-page-header>

    @if ($totalLewatTenggat > 0)
        <div class="alert alert-warning mb-6">
            <x-icon name="alert-triangle" />
            <p class="flex-1">
                <span class="font-bold">{{ $totalLewatTenggat }} surat keluar</span>
                {{ $bisaPantauSemua ? 'belum diunggah berkasnya' : 'milik Anda belum diunggah berkasnya' }}
                lebih dari {{ $tenggat }} hari sejak nomor terbit.
            </p>
        </div>
    @endif

    @if ($bisaPantauSemua && $statistik)
        @php
            $ringkasan = [
                ['Surat keluar', $statistik['surat_keluar'], route('arsip.index', ['tipe' => 'keluar'] + $statistik['rentang'])],
                ['Surat masuk', $statistik['surat_masuk'], route('arsip.index', ['tipe' => 'masuk'] + $statistik['rentang'])],
                ['Keluar dibatalkan', $statistik['batal_keluar'], route('arsip.index', ['tipe' => 'keluar', 'status' => 'dibatalkan'] + $statistik['rentang'])],
                ['Masuk dibatalkan', $statistik['batal_masuk'], route('arsip.index', ['tipe' => 'masuk', 'status' => 'dibatalkan'] + $statistik['rentang'])],
            ];
            if (auth()->user()->can('pengguna.kelola')) {
                $ringkasan[] = ['Pengguna aktif', $statistik['pengguna_aktif'], route('pengguna.index', ['status' => 'aktif'])];
            }
        @endphp
        <section class="mb-8" aria-labelledby="judul-ringkasan">
            <h2 id="judul-ringkasan" class="section-title mb-3">Ringkasan Tahun {{ $tahunIni }}</h2>
            <ul class="grid grid-cols-2 gap-px overflow-hidden rounded-panel border border-line bg-line sm:auto-cols-fr sm:grid-flow-col sm:grid-cols-none">
                @foreach ($ringkasan as [$label, $nilai, $url])
                    <li class="bg-surface max-sm:last:odd:col-span-2">
                        <a href="{{ $url }}" class="block h-full px-4 py-3.5 -outline-offset-2 hover:bg-brand-50 sm:px-5">
                            <span class="block text-[0.8125rem] text-muted">{{ $label }}</span>
                            <span class="mt-0.5 block text-2xl font-bold tabular-nums text-ink">{{ $angka($nilai) }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif

    <div class="grid items-start gap-8 xl:grid-cols-[minmax(0,1fr)_22rem]">
        {{-- Surat yang butuh tindakan --}}
        <section id="daftar-tunggu" class="panel min-w-0 scroll-mt-20" aria-labelledby="judul-tunggu">
            <div class="panel-header">
                <div>
                    <h2 id="judul-tunggu" class="section-title">
                        {{ $bisaPantauSemua ? 'Surat Menunggu Unggahan Berkas' : 'Surat Anda yang Menunggu Unggahan' }}
                    </h2>
                    <p class="meta">{{ $bisaPantauSemua ? 'Semua petugas, dari yang paling lama' : 'Unggah hasil pindai atau foto surat yang sudah ditandatangani' }}</p>
                </div>
                @if ($totalTunggu > 0)
                    <span class="shrink-0 text-xl font-bold tabular-nums text-ink">{{ $angka($totalTunggu) }}<span class="sr-only"> surat</span></span>
                @endif
            </div>

            @if ($daftarTunggu->isEmpty())
                <x-empty-state icon="check-circle" title="Tidak ada yang tertunda"
                               :message="$bisaPantauSemua ? 'Semua surat keluar yang bernomor sudah memiliki berkas arsip.' : 'Semua surat keluar Anda sudah diarsipkan.'" />
            @else
                <ul class="divide-y divide-line">
                    @foreach ($daftarTunggu as $item)
                        <li class="flex flex-col gap-3 px-4 py-3.5 sm:flex-row sm:items-center sm:justify-between sm:px-5">
                            <div class="min-w-0">
                                <p class="flex flex-wrap items-baseline gap-x-3">
                                    <a href="{{ route('surat-keluar.show', $item) }}" class="nomor-surat text-[0.9375rem] text-brand-700 hover:underline">{{ $item->nomor_surat }}</a>
                                    @if ($item->lewatTenggatUnggah())
                                        <span class="text-[0.8125rem] font-semibold text-late">Lewat {{ $tenggat }} hari</span>
                                    @endif
                                </p>
                                <p class="mt-0.5 text-sm font-medium break-words text-ink">{{ $item->perihal }}</p>
                                <p class="meta">
                                    {{ $bisaPantauSemua ? 'Diajukan ' . ($item->pengaju?->nama ?? '-') : 'Kepada ' . $item->tujuan }},
                                    terbit {{ $item->created_at->diffForHumans() }}
                                </p>
                            </div>
                            @can('unggah', $item)
                                <a href="{{ route('surat-keluar.show', $item) }}#berkas" class="btn btn-secondary btn-sm shrink-0 self-start sm:self-center">
                                    <x-icon name="upload" />Unggah Berkas
                                </a>
                            @else
                                <a href="{{ route('surat-keluar.show', $item) }}" class="btn btn-secondary btn-sm shrink-0 self-start sm:self-center">Lihat</a>
                            @endcan
                        </li>
                    @endforeach
                </ul>
                @if ($totalTunggu > $daftarTunggu->count())
                    <p class="border-t border-line px-5 py-3 text-sm">
                        <a href="{{ $urlTunggu }}" class="link">Lihat {{ $totalTunggu - $daftarTunggu->count() }} lainnya di arsip</a>
                    </p>
                @endif
            @endif
        </section>

        <div class="grid min-w-0 items-start gap-8 md:max-xl:grid-cols-2 *:min-w-0">
            <section aria-labelledby="judul-nomor-terakhir" class="border-t-[3px] border-brand-500 pt-3">
                <h2 id="judul-nomor-terakhir" class="section-title">Nomor surat keluar terakhir</h2>
                @if ($suratTerakhir)
                    <p class="nomor-surat mt-2 text-2xl font-bold break-all {{ $suratTerakhir->isDibatalkan() ? 'text-muted line-through' : 'text-ink' }}">{{ $suratTerakhir->nomor_surat }}</p>
                    <p class="mt-1 text-sm break-words">{{ $suratTerakhir->perihal }}</p>
                    <p class="meta">{{ $suratTerakhir->tanggal_surat?->translatedFormat('d F Y') }}{{ $suratTerakhir->isDibatalkan() ? ', dibatalkan' : '' }}</p>
                    <div class="mt-3 flex gap-2">
                        <button type="button" data-copy="{{ $suratTerakhir->nomor_surat }}" class="btn btn-secondary btn-sm">
                            <x-icon name="copy" /><span data-copy-label>Salin nomor</span>
                        </button>
                        <a href="{{ route('surat-keluar.show', $suratTerakhir) }}" class="btn btn-ghost btn-sm">Lihat detail</a>
                    </div>
                @else
                    <p class="mt-2 text-sm">Belum ada surat keluar yang diterbitkan.</p>
                @endif
            </section>

            <section aria-labelledby="judul-aktivitas">
                <h2 id="judul-aktivitas" class="section-title border-b border-line-strong pb-2.5">{{ $bisaPantauSemua ? 'Aktivitas Surat Terbaru' : 'Surat Terakhir Anda' }}</h2>
                @if ($aktivitasTerbaru->isEmpty())
                    <p class="py-4 text-sm text-muted">Surat yang diajukan atau dicatat akan muncul di sini.</p>
                @else
                    <ul class="divide-y divide-line">
                        @foreach ($aktivitasTerbaru as $akt)
                            <li>
                                <a href="{{ $akt['url'] }}" class="group block py-3">
                                    <span class="meta flex justify-between gap-2"><span>{{ $akt['tipe'] }}</span><span>{{ $akt['waktu']?->diffForHumans() }}</span></span>
                                    <span class="nomor-surat mt-0.5 block text-sm break-all {{ $akt['status'] === 'dibatalkan' ? 'text-muted line-through' : 'text-ink group-hover:text-brand-700' }}">{{ $akt['nomor'] }}</span>
                                    <span class="block truncate text-sm">{{ $akt['perihal'] }}</span>
                                    <span class="meta block truncate">{{ $akt['pihak'] }}{{ $bisaPantauSemua ? ', oleh ' . $akt['oleh'] : '' }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>
        </div>
    </div>
@endsection
