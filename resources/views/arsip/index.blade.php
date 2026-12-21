@extends('layouts.app')

@section('title', 'Arsip Surat')

@section('content')
    @php
        $keluar = $tipe === 'keluar';
        $labelTipe = $keluar ? 'surat keluar' : 'surat masuk';
        $statusPilihan = $keluar ? \App\Models\SuratKeluar::STATUS_LABEL : \App\Models\SuratMasuk::STATUS_LABEL;
    @endphp

    <x-page-header title="Arsip Surat" description="Arsip bersama surat keluar dan surat masuk. Data yang sudah tersimpan tidak dapat diubah atau dihapus.">
        <x-slot:actions>
            @can('surat-masuk.catat')
                <a href="{{ route('surat-masuk.create') }}" class="btn btn-secondary"><x-icon name="inbox" />Catat Surat Masuk</a>
            @endcan
            @can('nomor.ajukan')
                <a href="{{ route('surat-keluar.create') }}" class="btn btn-primary"><x-icon name="file-plus" />Ajukan Nomor</a>
            @endcan
        </x-slot:actions>
    </x-page-header>

    {{-- Tab tipe arsip --}}
    <div class="mb-5 border-b border-slate-200">
        <nav class="-mb-px flex gap-6" aria-label="Tipe arsip">
            @foreach (['keluar' => ['Surat Keluar', $totalKeluar], 'masuk' => ['Surat Masuk', $totalMasuk]] as $kunci => [$judul, $jumlah])
                <a href="{{ route('arsip.index', ['tipe' => $kunci]) }}" @if ($tipe === $kunci) aria-current="page" @endif
                   class="inline-flex items-center gap-2 border-b-2 px-0.5 pb-3 text-sm font-semibold {{ $tipe === $kunci ? 'border-brand-800 text-brand-800' : 'border-transparent text-slate-500 hover:border-slate-300 hover:text-slate-800' }}">
                    {{ $judul }}
                    <span class="rounded-full px-2 py-0.5 text-xs font-medium tabular-nums {{ $tipe === $kunci ? 'bg-brand-50 text-brand-800' : 'bg-slate-100 text-slate-600' }}">{{ number_format($jumlah, 0, ',', '.') }}</span>
                </a>
            @endforeach
        </nav>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger mb-5" role="alert">
            <x-icon name="alert-circle" />
            <ul class="space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Pencarian & filter --}}
    <form method="GET" action="{{ route('arsip.index') }}" class="card mb-5 p-4" role="search">
        <input type="hidden" name="tipe" value="{{ $tipe }}">

        <div class="flex gap-2">
            <label for="q" class="sr-only">Cari {{ $labelTipe }}</label>
            <div class="relative flex-1">
                <x-icon name="search" class="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-slate-400" />
                <input type="search" id="q" name="q" value="{{ $filter['q'] ?? '' }}" maxlength="100"
                       placeholder="{{ $keluar ? 'Cari nomor, perihal, tujuan' : 'Cari nomor asal, perihal, pengirim' }}"
                       class="field-input pl-9">
            </div>
            <button type="submit" class="btn btn-primary">Cari</button>
        </div>

        <details class="group mt-3" data-open-desktop @if ($filterAktif > 0 && empty($filter['q'])) open @endif>
            <summary class="inline-flex cursor-pointer items-center gap-1.5 rounded-md text-sm font-medium text-slate-600 hover:text-slate-900 md:hidden">
                <x-icon name="filter" class="size-4" />Filter lanjutan
                @if ($filterAktif > 0)
                    <span class="rounded-full bg-brand-800 px-1.5 text-[11px] font-semibold text-white">{{ $filterAktif }}</span>
                @endif
                <x-icon name="chevron-down" class="size-4 transition group-open:rotate-180" />
            </summary>

            <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-2 md:mt-0 lg:grid-cols-5">
                <div>
                    <label for="kategori" class="field-label text-xs">Kategori</label>
                    <select id="kategori" name="kategori" class="field-input py-2">
                        <option value="">Semua kategori</option>
                        <option value="internal" @selected(($filter['kategori'] ?? '') === 'internal')>Internal</option>
                        <option value="eksternal" @selected(($filter['kategori'] ?? '') === 'eksternal')>Eksternal</option>
                    </select>
                </div>
                <div>
                    <label for="jenis_surat_id" class="field-label text-xs">Jenis surat</label>
                    <select id="jenis_surat_id" name="jenis_surat_id" class="field-input py-2">
                        <option value="">Semua jenis</option>
                        @foreach ($jenisSuratList as $jenis)
                            <option value="{{ $jenis->id }}" @selected((string) ($filter['jenis_surat_id'] ?? '') === (string) $jenis->id)>
                                {{ $jenis->nama }} ({{ $jenis->kode }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="status" class="field-label text-xs">Status</label>
                    <select id="status" name="status" class="field-input py-2">
                        <option value="">Semua status</option>
                        @foreach ($statusPilihan as $nilai => $label)
                            <option value="{{ $nilai }}" @selected(($filter['status'] ?? '') === $nilai)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="tanggal_awal" class="field-label text-xs">{{ $keluar ? 'Tanggal surat dari' : 'Diterima dari' }}</label>
                    <input type="date" id="tanggal_awal" name="tanggal_awal" value="{{ $filter['tanggal_awal'] ?? '' }}" class="field-input py-2"
                           @error('tanggal_awal') aria-invalid="true" @enderror>
                </div>
                <div>
                    <label for="tanggal_akhir" class="field-label text-xs">{{ $keluar ? 'Tanggal surat sampai' : 'Diterima sampai' }}</label>
                    <input type="date" id="tanggal_akhir" name="tanggal_akhir" value="{{ $filter['tanggal_akhir'] ?? '' }}" class="field-input py-2"
                           @error('tanggal_akhir') aria-invalid="true" @enderror>
                </div>
            </div>

            <div class="mt-3 flex flex-wrap items-center justify-end gap-2">
                @if ($filterAktif > 0)
                    <a href="{{ route('arsip.index', ['tipe' => $tipe]) }}" class="btn btn-ghost btn-sm">
                        <x-icon name="x" />Hapus filter
                    </a>
                @endif
                <button type="submit" class="btn btn-secondary btn-sm">Terapkan filter</button>
            </div>
        </details>
    </form>

    {{-- Hasil --}}
    @if ($daftarSurat->isEmpty())
        <div class="card">
            @if ($filterAktif > 0)
                <x-empty-state icon="search" title="Tidak ada {{ $labelTipe }} yang cocok"
                               message="Coba kata kunci lain atau longgarkan filter yang sedang aktif.">
                    <a href="{{ route('arsip.index', ['tipe' => $tipe]) }}" class="btn btn-secondary btn-sm">Hapus semua filter</a>
                </x-empty-state>
            @else
                <x-empty-state icon="archive" title="Belum ada {{ $labelTipe }}"
                               message="{{ $keluar ? 'Nomor surat keluar yang diajukan akan tercatat di sini.' : 'Surat masuk yang dicatat akan tersimpan di sini.' }}">
                    @if ($keluar)
                        @can('nomor.ajukan')
                            <a href="{{ route('surat-keluar.create') }}" class="btn btn-primary btn-sm"><x-icon name="file-plus" />Ajukan nomor pertama</a>
                        @endcan
                    @else
                        @can('surat-masuk.catat')
                            <a href="{{ route('surat-masuk.create') }}" class="btn btn-primary btn-sm"><x-icon name="inbox" />Catat surat masuk</a>
                        @endcan
                    @endif
                </x-empty-state>
            @endif
        </div>
    @else
        {{-- Tabel (tablet & desktop) --}}
        <div class="card hidden overflow-hidden md:block">
            <div class="relative overflow-x-auto">
                <table class="table-data">
                    <thead>
                        <tr>
                            <th scope="col">{{ $keluar ? 'Nomor surat' : 'Nomor surat asal' }}</th>
                            <th scope="col">{{ $keluar ? 'Tujuan & perihal' : 'Pengirim & perihal' }}</th>
                            <th scope="col" class="whitespace-nowrap">{{ $keluar ? 'Tanggal surat' : 'Diterima' }}</th>
                            <th scope="col">Status</th>
                            <th scope="col" class="w-px"><span class="sr-only">Aksi</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($daftarSurat as $item)
                            @php
                                $batal = $item->status === 'dibatalkan';
                                $detailUrl = $keluar ? route('surat-keluar.show', $item) : route('surat-masuk.show', $item);
                            @endphp
                            <tr>
                                <td>
                                    <a href="{{ $detailUrl }}" class="nomor-surat text-[13px] font-semibold break-all hover:text-brand-700 {{ $batal ? 'text-slate-400 line-through' : 'text-slate-900' }}">
                                        {{ $keluar ? $item->nomor_surat : $item->nomor_surat_asal }}
                                    </a>
                                    <p class="mt-0.5 text-xs text-slate-500">
                                        {{ ucfirst($item->kategori) }}@if ($item->jenisSurat) · {{ $item->jenisSurat->nama }}@endif
                                    </p>
                                </td>
                                <td class="min-w-64">
                                    <p class="font-medium text-slate-900">{{ $keluar ? $item->tujuan : $item->pengirim }}</p>
                                    <p class="mt-0.5 line-clamp-2 text-xs text-slate-600">{{ $item->perihal }}</p>
                                </td>
                                <td class="whitespace-nowrap text-slate-700">
                                    {{ ($keluar ? $item->tanggal_surat : $item->tanggal_diterima)?->translatedFormat('d M Y') }}
                                    <p class="mt-0.5 text-xs text-slate-500">{{ $keluar ? ($item->pengaju?->nama ?? '-') : ($item->pencatat?->nama ?? '-') }}</p>
                                </td>
                                <td class="whitespace-nowrap">
                                    <x-status-badge :status="$item->status" />
                                    <p class="mt-1.5 flex items-center gap-1 text-xs text-slate-500">
                                        <x-icon name="paperclip" class="size-3.5" />{{ $item->berkas_count }} berkas
                                    </p>
                                </td>
                                <td class="text-right">
                                    <a href="{{ $detailUrl }}" class="btn btn-ghost btn-sm" aria-label="Detail {{ $keluar ? $item->nomor_surat : $item->nomor_surat_asal }}">
                                        Detail<x-icon name="chevron-right" />
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Daftar kartu (ponsel) --}}
        <ul class="space-y-3 md:hidden">
            @foreach ($daftarSurat as $item)
                @php
                    $batal = $item->status === 'dibatalkan';
                    $detailUrl = $keluar ? route('surat-keluar.show', $item) : route('surat-masuk.show', $item);
                @endphp
                <li>
                    <a href="{{ $detailUrl }}" class="card block p-4 active:bg-slate-50">
                        <div class="flex items-start justify-between gap-3">
                            <span class="nomor-surat text-[13px] font-semibold break-all {{ $batal ? 'text-slate-400 line-through' : 'text-slate-900' }}">
                                {{ $keluar ? $item->nomor_surat : $item->nomor_surat_asal }}
                            </span>
                            <x-status-badge :status="$item->status" :label="$item->status === 'menunggu_unggahan' ? 'Menunggu' : null" />
                        </div>
                        <p class="mt-2 text-sm font-medium text-slate-900">{{ $keluar ? $item->tujuan : $item->pengirim }}</p>
                        <p class="mt-0.5 line-clamp-2 text-sm text-slate-600">{{ $item->perihal }}</p>
                        <p class="mt-3 flex flex-wrap items-center gap-x-2 gap-y-1 border-t border-slate-100 pt-2.5 text-xs text-slate-500">
                            <span>{{ ($keluar ? $item->tanggal_surat : $item->tanggal_diterima)?->translatedFormat('d M Y') }}</span>
                            <span aria-hidden="true">·</span>
                            <span>{{ ucfirst($item->kategori) }}</span>
                            <span aria-hidden="true">·</span>
                            <span class="inline-flex items-center gap-1"><x-icon name="paperclip" class="size-3.5" />{{ $item->berkas_count }}</span>
                        </p>
                    </a>
                </li>
            @endforeach
        </ul>

        <div class="mt-5">
            {{ $daftarSurat->links() }}
        </div>
    @endif
@endsection
