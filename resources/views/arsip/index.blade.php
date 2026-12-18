@extends('layouts.app')

@section('title', 'Arsip Surat')

@section('content')
<div class="space-y-6">
    {{-- Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Arsip Surat</h1>
            <p class="mt-1 text-sm text-slate-600">Telusuri seluruh arsip surat keluar dan surat masuk Majelis Madya Subak Kabupaten Badung.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            @can('nomor.ajukan')
                <a href="{{ route('surat-keluar.create') }}"
                   class="inline-flex items-center justify-center rounded-lg bg-[#173F33] px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-[#113127]">
                    + Ajukan Nomor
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

    {{-- Tab Switcher --}}
    <div class="border-b border-slate-200">
        <nav class="-mb-px flex gap-6" aria-label="Tipe Arsip">
            <a href="{{ route('arsip.index', ['tipe' => 'keluar']) }}"
               class="inline-flex items-center gap-2 border-b-2 px-1 pb-3 text-sm font-semibold transition {{ $tipe === 'keluar' ? 'border-[#173F33] text-[#173F33]' : 'border-transparent text-slate-500 hover:border-slate-300 hover:text-slate-700' }}">
                <span>Surat Keluar</span>
                <span class="rounded-full px-2 py-0.5 text-xs {{ $tipe === 'keluar' ? 'bg-[#173F33]/10 text-[#173F33]' : 'bg-slate-100 text-slate-600' }}">
                    {{ number_format($totalKeluar, 0, ',', '.') }}
                </span>
            </a>
            <a href="{{ route('arsip.index', ['tipe' => 'masuk']) }}"
               class="inline-flex items-center gap-2 border-b-2 px-1 pb-3 text-sm font-semibold transition {{ $tipe === 'masuk' ? 'border-[#173F33] text-[#173F33]' : 'border-transparent text-slate-500 hover:border-slate-300 hover:text-slate-700' }}">
                <span>Surat Masuk</span>
                <span class="rounded-full px-2 py-0.5 text-xs {{ $tipe === 'masuk' ? 'bg-[#173F33]/10 text-[#173F33]' : 'bg-slate-100 text-slate-600' }}">
                    {{ number_format($totalMasuk, 0, ',', '.') }}
                </span>
            </a>
        </nav>
    </div>

    {{-- Error Validasi Filter --}}
    @if ($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <ul class="list-disc space-y-1 pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Panel Pencarian & Filter --}}
    <form method="GET" action="{{ route('arsip.index') }}" class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
        <input type="hidden" name="tipe" value="{{ $tipe }}">

        <div class="grid grid-cols-1 gap-3 md:grid-cols-12">
            {{-- Pencarian --}}
            <div class="md:col-span-4">
                <label for="q" class="block text-xs font-medium text-slate-600">Cari</label>
                <input type="text" id="q" name="q" value="{{ request('q') }}" maxlength="100"
                       placeholder="{{ $tipe === 'keluar' ? 'Nomor surat, perihal, atau tujuan...' : 'Nomor asal, perihal, atau pengirim...' }}"
                       class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[#173F33] focus:outline-none focus:ring-1 focus:ring-[#173F33]">
            </div>

            {{-- Kategori --}}
            <div class="md:col-span-2">
                <label for="kategori" class="block text-xs font-medium text-slate-600">Kategori</label>
                <select id="kategori" name="kategori"
                        class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-[#173F33] focus:outline-none focus:ring-1 focus:ring-[#173F33]">
                    <option value="">Semua</option>
                    <option value="internal" @selected(request('kategori') === 'internal')>Internal</option>
                    <option value="eksternal" @selected(request('kategori') === 'eksternal')>Eksternal</option>
                </select>
            </div>

            {{-- Jenis Surat --}}
            <div class="md:col-span-3">
                <label for="jenis_surat_id" class="block text-xs font-medium text-slate-600">Jenis Surat</label>
                <select id="jenis_surat_id" name="jenis_surat_id"
                        class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-[#173F33] focus:outline-none focus:ring-1 focus:ring-[#173F33]">
                    <option value="">Semua Jenis</option>
                    @foreach ($jenisSuratList as $jenis)
                        <option value="{{ $jenis->id }}" @selected((string) request('jenis_surat_id') === (string) $jenis->id)>
                            {{ $jenis->kode }} — {{ $jenis->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Status --}}
            <div class="md:col-span-3">
                <label for="status" class="block text-xs font-medium text-slate-600">Status</label>
                <select id="status" name="status"
                        class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-[#173F33] focus:outline-none focus:ring-1 focus:ring-[#173F33]">
                    <option value="">Semua Status</option>
                    @if ($tipe === 'keluar')
                        <option value="menunggu_unggahan" @selected(request('status') === 'menunggu_unggahan')>Menunggu Unggahan</option>
                    @endif
                    <option value="terarsip" @selected(request('status') === 'terarsip')>Terarsip</option>
                    <option value="dibatalkan" @selected(request('status') === 'dibatalkan')>Dibatalkan</option>
                </select>
            </div>

            {{-- Rentang Tanggal --}}
            <div class="md:col-span-3">
                <label for="tanggal_awal" class="block text-xs font-medium text-slate-600">
                    {{ $tipe === 'keluar' ? 'Tanggal Surat (Dari)' : 'Tanggal Diterima (Dari)' }}
                </label>
                <input type="date" id="tanggal_awal" name="tanggal_awal" value="{{ request('tanggal_awal') }}"
                       class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[#173F33] focus:outline-none focus:ring-1 focus:ring-[#173F33]">
            </div>

            <div class="md:col-span-3">
                <label for="tanggal_akhir" class="block text-xs font-medium text-slate-600">
                    {{ $tipe === 'keluar' ? 'Tanggal Surat (Sampai)' : 'Tanggal Diterima (Sampai)' }}
                </label>
                <input type="date" id="tanggal_akhir" name="tanggal_akhir" value="{{ request('tanggal_akhir') }}"
                       class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[#173F33] focus:outline-none focus:ring-1 focus:ring-[#173F33]">
            </div>

            <div class="flex items-end gap-2 md:col-span-6 md:justify-end">
                <a href="{{ route('arsip.index', ['tipe' => $tipe]) }}"
                   class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                    Reset
                </a>
                <button type="submit"
                        class="inline-flex items-center justify-center rounded-lg bg-[#173F33] px-5 py-2 text-sm font-semibold text-white hover:bg-[#113127]">
                    Terapkan Filter
                </button>
            </div>
        </div>
    </form>

    {{-- Hasil Arsip --}}
    @if ($daftarSurat->isEmpty())
        <div class="rounded-xl border border-dashed border-slate-300 bg-white p-10 text-center">
            <p class="text-base font-semibold text-slate-800">Belum ada surat yang sesuai</p>
            <p class="mt-1 text-sm text-slate-500">Coba ubah kata kunci pencarian atau reset filter yang sedang aktif.</p>
        </div>
    @else
        {{-- Tabel Desktop --}}
        <div class="hidden overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm md:block">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-600">
                        <tr>
                            <th class="px-4 py-3">{{ $tipe === 'keluar' ? 'Nomor Surat' : 'Nomor Surat Asal' }}</th>
                            <th class="px-4 py-3">{{ $tipe === 'keluar' ? 'Tanggal Surat' : 'Tanggal Diterima' }}</th>
                            <th class="px-4 py-3">{{ $tipe === 'keluar' ? 'Tujuan & Perihal' : 'Pengirim & Perihal' }}</th>
                            <th class="px-4 py-3">Kategori</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-center">Berkas</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 bg-white">
                        @foreach ($daftarSurat as $item)
                            @php
                                $batal = $item->status === 'dibatalkan';
                                $detailUrl = $tipe === 'keluar'
                                    ? route('surat-keluar.show', $item)
                                    : route('surat-masuk.show', $item);
                            @endphp
                            <tr class="hover:bg-slate-50/70">
                                <td class="whitespace-nowrap px-4 py-3 font-mono text-xs font-semibold {{ $batal ? 'text-slate-400 line-through' : 'text-slate-900' }}">
                                    {{ $tipe === 'keluar' ? $item->nomor_surat : $item->nomor_surat_asal }}
                                    @if ($item->jenisSurat)
                                        <div class="mt-0.5 font-sans text-[11px] font-normal text-slate-500 no-underline">
                                            {{ $item->jenisSurat->nama }}
                                        </div>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 text-slate-700">
                                    {{ ($tipe === 'keluar' ? $item->tanggal_surat : $item->tanggal_diterima)?->translatedFormat('d M Y') }}
                                </td>
                                <td class="max-w-xs px-4 py-3">
                                    <div class="font-medium text-slate-900">
                                        {{ $tipe === 'keluar' ? $item->tujuan : $item->pengirim }}
                                    </div>
                                    <div class="truncate text-xs text-slate-600" title="{{ $item->perihal }}">
                                        {{ $item->perihal }}
                                    </div>
                                </td>
                                <td class="whitespace-nowrap px-4 py-3">
                                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium {{ $item->kategori === 'internal' ? 'bg-slate-100 text-slate-700' : 'bg-blue-50 text-blue-700' }}">
                                        {{ ucfirst($item->kategori) }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-4 py-3">
                                    @if ($item->status === 'terarsip')
                                        <span class="inline-flex rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700">Terarsip</span>
                                    @elseif ($item->status === 'menunggu_unggahan')
                                        <span class="inline-flex rounded-full bg-amber-50 px-2.5 py-0.5 text-xs font-semibold text-amber-700">Menunggu Unggahan</span>
                                    @else
                                        <span class="inline-flex rounded-full bg-red-50 px-2.5 py-0.5 text-xs font-semibold text-red-700">Dibatalkan</span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 text-center text-xs text-slate-600">
                                    {{ $item->berkas_count }} file
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 text-right">
                                    <a href="{{ $detailUrl }}"
                                       class="inline-flex items-center rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-100">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Kartu Mobile --}}
        <div class="space-y-3 md:hidden">
            @foreach ($daftarSurat as $item)
                @php
                    $batal = $item->status === 'dibatalkan';
                    $detailUrl = $tipe === 'keluar'
                        ? route('surat-keluar.show', $item)
                        : route('surat-masuk.show', $item);
                @endphp
                <a href="{{ $detailUrl }}" class="block rounded-xl border border-slate-200 bg-white p-4 shadow-sm hover:border-[#173F33]/40">
                    <div class="flex items-start justify-between gap-2">
                        <span class="font-mono text-xs font-semibold {{ $batal ? 'text-slate-400 line-through' : 'text-slate-900' }}">
                            {{ $tipe === 'keluar' ? $item->nomor_surat : $item->nomor_surat_asal }}
                        </span>
                        @if ($item->status === 'terarsip')
                            <span class="shrink-0 rounded-full bg-emerald-50 px-2 py-0.5 text-[11px] font-semibold text-emerald-700">Terarsip</span>
                        @elseif ($item->status === 'menunggu_unggahan')
                            <span class="shrink-0 rounded-full bg-amber-50 px-2 py-0.5 text-[11px] font-semibold text-amber-700">Menunggu</span>
                        @else
                            <span class="shrink-0 rounded-full bg-red-50 px-2 py-0.5 text-[11px] font-semibold text-red-700">Dibatalkan</span>
                        @endif
                    </div>

                    <p class="mt-2 text-sm font-semibold text-slate-900">
                        {{ $tipe === 'keluar' ? $item->tujuan : $item->pengirim }}
                    </p>
                    <p class="mt-0.5 line-clamp-2 text-xs text-slate-600">{{ $item->perihal }}</p>

                    <div class="mt-3 flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 pt-2 text-[11px] text-slate-500">
                        <span>{{ ($tipe === 'keluar' ? $item->tanggal_surat : $item->tanggal_diterima)?->translatedFormat('d M Y') }}</span>
                        <span>{{ ucfirst($item->kategori) }} &middot; {{ $item->berkas_count }} berkas</span>
                    </div>
                </a>
            @endforeach
        </div>

        {{-- Paginasi --}}
        <div class="pt-2">
            {{ $daftarSurat->links() }}
        </div>
    @endif
</div>
@endsection