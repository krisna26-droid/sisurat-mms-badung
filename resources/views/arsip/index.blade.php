@extends('layouts.app')

@section('title', 'Arsip Surat')
@section('kelompok', 'Surat')

@section('content')
    @php
        $keluar = $tipe === 'keluar';
        $labelTipe = $keluar ? 'surat keluar' : 'surat masuk';
        $statusPilihan = $keluar ? \App\Models\SuratKeluar::STATUS_LABEL : \App\Models\SuratMasuk::STATUS_LABEL;
        $filterLanjutan = $filterAktif - (empty($filter['q']) ? 0 : 1);
    @endphp

    <x-page-header title="Arsip Surat" description="Arsip bersama surat keluar dan surat masuk. Data yang sudah tersimpan tidak dapat diubah atau dihapus.">
        <x-slot:actions>
            @if ($keluar)
                @can('nomor.ajukan')
                    <a href="{{ route('surat-keluar.create') }}" class="btn btn-primary"><x-icon name="file-plus" />Ajukan Nomor</a>
                @endcan
            @else
                @can('surat-masuk.catat')
                    <a href="{{ route('surat-masuk.create') }}" class="btn btn-primary"><x-icon name="inbox" />Catat Surat Masuk</a>
                @endcan
            @endif
        </x-slot:actions>
    </x-page-header>

    <nav class="mb-5 flex gap-6 border-b border-line-strong" aria-label="Tipe arsip">
        @foreach (['keluar' => ['Surat Keluar', $totalKeluar], 'masuk' => ['Surat Masuk', $totalMasuk]] as $kunci => [$judul, $jumlah])
            <a href="{{ route('arsip.index', ['tipe' => $kunci]) }}" class="tab" @if ($tipe === $kunci) aria-current="page" @endif>
                {{ $judul }} <span class="font-medium tabular-nums">({{ number_format($jumlah, 0, ',', '.') }})</span>
            </a>
        @endforeach
    </nav>

    <x-daftar-galat :pesan="$errors->all()" class="mb-5" />

    {{-- Pencarian & filter --}}
    <form method="GET" action="{{ route('arsip.index') }}" class="mb-6" role="search">
        <input type="hidden" name="tipe" value="{{ $tipe }}">

        <div class="flex gap-2">
            <label for="q" class="sr-only">Cari {{ $labelTipe }}</label>
            <div class="relative flex-1 lg:max-w-xl">
                <x-icon name="search" class="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-muted" />
                <input type="search" id="q" name="q" value="{{ $filter['q'] ?? '' }}" maxlength="100"
                       placeholder="{{ $keluar ? 'Cari nomor, perihal, tujuan' : 'Cari nomor asal, perihal, pengirim' }}"
                       class="field-input pl-9">
            </div>
            <button type="submit" class="btn btn-primary">Cari</button>
        </div>

        <button type="button" class="btn btn-ghost btn-sm mt-2 -ml-3 md:hidden" data-panel-toggle="panel-filter" aria-controls="panel-filter"
                aria-expanded="{{ $filterLanjutan > 0 ? 'true' : 'false' }}">
            <x-icon name="filter" />Filter{{ $filterLanjutan > 0 ? " ({$filterLanjutan} aktif)" : '' }}
        </button>

        <div id="panel-filter" @if ($filterLanjutan > 0) data-terbuka @endif
             class="mt-2 hidden grid-cols-2 gap-3 data-terbuka:grid md:mt-4 md:grid md:grid-cols-3 xl:grid-cols-[repeat(5,minmax(0,1fr))_auto] xl:items-end">
            <div>
                <label for="kategori" class="field-label">Kategori</label>
                <select id="kategori" name="kategori" class="field-input">
                    <option value="">Semua</option>
                    <option value="internal" @selected(($filter['kategori'] ?? '') === 'internal')>Internal</option>
                    <option value="eksternal" @selected(($filter['kategori'] ?? '') === 'eksternal')>Eksternal</option>
                </select>
            </div>
            <div>
                <label for="jenis_surat_id" class="field-label">Jenis surat</label>
                <select id="jenis_surat_id" name="jenis_surat_id" class="field-input">
                    <option value="">Semua</option>
                    @foreach ($jenisSuratList as $jenis)
                        <option value="{{ $jenis->id }}" @selected((string) ($filter['jenis_surat_id'] ?? '') === (string) $jenis->id)>
                            {{ $jenis->nama }} ({{ $jenis->kode }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="max-md:col-span-2">
                <label for="status" class="field-label">Status</label>
                <select id="status" name="status" class="field-input">
                    <option value="">Semua</option>
                    @foreach ($statusPilihan as $nilai => $label)
                        <option value="{{ $nilai }}" @selected(($filter['status'] ?? '') === $nilai)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="tanggal_awal" class="field-label">{{ $keluar ? 'Tanggal dari' : 'Diterima dari' }}</label>
                <input type="date" id="tanggal_awal" name="tanggal_awal" value="{{ $filter['tanggal_awal'] ?? '' }}" class="field-input"
                       @error('tanggal_awal') aria-invalid="true" @enderror>
            </div>
            <div>
                <label for="tanggal_akhir" class="field-label">{{ $keluar ? 'Tanggal sampai' : 'Diterima sampai' }}</label>
                <input type="date" id="tanggal_akhir" name="tanggal_akhir" value="{{ $filter['tanggal_akhir'] ?? '' }}" class="field-input"
                       @error('tanggal_akhir') aria-invalid="true" @enderror>
            </div>
            <div class="flex items-end max-md:col-span-2">
                <button type="submit" class="btn btn-secondary w-full">Terapkan</button>
            </div>
        </div>

        @if ($filterAktif > 0)
            <p class="mt-4 flex flex-wrap items-center gap-x-4 gap-y-1 text-sm">
                <span><span class="font-semibold text-ink">{{ number_format($daftarSurat->total(), 0, ',', '.') }}</span> {{ $labelTipe }} ditemukan</span>
                <a href="{{ route('arsip.index', ['tipe' => $tipe]) }}" class="link inline-flex min-h-8 items-center gap-1"><x-icon name="x" class="size-4" />Hapus filter</a>
            </p>
        @endif
    </form>

    {{-- Hasil --}}
    @if ($daftarSurat->isEmpty())
        <div class="panel">
            @if ($filterAktif > 0)
                <x-empty-state icon="search" title="Tidak ada {{ $labelTipe }} yang cocok"
                               message="Coba kata kunci lain atau longgarkan filter yang sedang aktif." />
            @else
                <x-empty-state icon="archive" title="Belum ada {{ $labelTipe }}"
                               message="{{ $keluar ? 'Nomor surat keluar yang diajukan akan tercatat di sini.' : 'Surat masuk yang dicatat akan tersimpan di sini.' }}" />
            @endif
        </div>
    @else
        {{-- Tabel agenda (tablet & desktop) --}}
        <div class="panel hidden overflow-x-auto md:block">
            <table class="table-data">
                <thead>
                    <tr>
                        <th scope="col">{{ $keluar ? 'Nomor surat' : 'Nomor surat asal' }}</th>
                        <th scope="col">{{ $keluar ? 'Perihal dan tujuan' : 'Perihal dan pengirim' }}</th>
                        <th scope="col" class="hidden xl:table-cell">Jenis</th>
                        <th scope="col">{{ $keluar ? 'Tanggal surat' : 'Diterima' }}</th>
                        <th scope="col">Status</th>
                        <th scope="col" class="text-right">Berkas</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($daftarSurat as $item)
                        @php $batal = $item->isDibatalkan(); @endphp
                        <tr>
                            <td class="{{ $keluar ? 'whitespace-nowrap' : 'max-w-56' }}">
                                <a href="{{ $keluar ? route('surat-keluar.show', $item) : route('surat-masuk.show', $item) }}"
                                   class="nomor-surat break-words hover:underline {{ $batal ? 'text-muted line-through' : 'text-brand-700' }}">{{ $keluar ? $item->nomor_surat : $item->nomor_surat_asal }}</a>
                                <p class="meta">{{ ucfirst($item->kategori) }}</p>
                            </td>
                            <td class="min-w-48">
                                <p class="font-semibold break-words text-ink">{{ $item->perihal }}</p>
                                <p class="meta break-words">{{ $keluar ? $item->tujuan : $item->pengirim }}</p>
                            </td>
                            <td class="hidden xl:table-cell">{{ $item->jenisSurat?->nama ?? '-' }}</td>
                            <td class="whitespace-nowrap">
                                {{ ($keluar ? $item->tanggal_surat : $item->tanggal_diterima)?->translatedFormat('d M Y') }}
                                <p class="meta hidden max-w-40 truncate xl:block">{{ ($keluar ? $item->pengaju : $item->pencatat)?->nama ?? '-' }}</p>
                            </td>
                            <td><x-status-badge :status="$item->status" :label="$item->status === 'menunggu_unggahan' ? 'Menunggu' : null" title="{{ $item->statusLabel() }}" /></td>
                            <td class="text-right tabular-nums">{{ $item->berkas_count }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Daftar (ponsel) --}}
        <ul class="-mx-4 divide-y divide-line border-y border-line bg-surface sm:mx-0 md:hidden">
            @foreach ($daftarSurat as $item)
                <li>
                    <a href="{{ $keluar ? route('surat-keluar.show', $item) : route('surat-masuk.show', $item) }}" class="block px-4 py-3.5 -outline-offset-2 active:bg-brand-50">
                        <span class="flex items-start justify-between gap-3">
                            <span class="nomor-surat text-[0.9375rem] break-all {{ $item->isDibatalkan() ? 'text-muted line-through' : 'text-brand-700' }}">{{ $keluar ? $item->nomor_surat : $item->nomor_surat_asal }}</span>
                            <x-status-badge :status="$item->status" :label="$item->status === 'menunggu_unggahan' ? 'Menunggu' : null" />
                        </span>
                        <span class="mt-1 block text-sm font-semibold break-words text-ink">{{ $item->perihal }}</span>
                        <span class="meta mt-0.5 block break-words">{{ $keluar ? $item->tujuan : $item->pengirim }}</span>
                        <span class="meta mt-0.5 block">
                            {{ ($keluar ? $item->tanggal_surat : $item->tanggal_diterima)?->translatedFormat('d M Y') }},
                            {{ $item->kategori }}, {{ $item->berkas_count }} berkas
                        </span>
                    </a>
                </li>
            @endforeach
        </ul>

        <div class="mt-5">
            {{ $daftarSurat->links() }}
        </div>
    @endif
@endsection
