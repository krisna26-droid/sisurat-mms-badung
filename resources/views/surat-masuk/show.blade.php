@extends('layouts.app')

@section('title', 'Surat Masuk ' . $surat->nomor_surat_asal)
@section('kelompok', 'Arsip Surat')

@section('content')
    <x-page-header title="Detail Surat Masuk" :back="route('arsip.index', ['tipe' => 'masuk'])" back-label="Arsip surat masuk">
        <x-slot:actions>
            @can('batalkan', $surat)
                <button type="button" class="btn btn-danger-soft" data-modal-open="modal-batalkan-masuk"><x-icon name="ban" />Batalkan Surat</button>
            @endcan
            @can('surat-masuk.catat')
                <a href="{{ route('surat-masuk.create') }}" class="btn btn-secondary"><x-icon name="plus" />Catat Surat Masuk Lagi</a>
            @endcan
        </x-slot:actions>
    </x-page-header>

    <div class="grid items-start gap-8 lg:grid-cols-[minmax(0,1fr)_18rem]">
        <div class="min-w-0 space-y-6">
            <section class="panel" aria-labelledby="label-nomor-asal">
                <div class="panel-body">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h2 id="label-nomor-asal" class="text-sm font-medium text-muted">Nomor surat asal</h2>
                        <x-status-badge :status="$surat->status" />
                    </div>
                    <p class="nomor-surat mt-1 text-[1.625rem] leading-tight font-bold break-all sm:text-3xl {{ $surat->isDibatalkan() ? 'text-muted line-through' : 'text-ink' }}">{{ $surat->nomor_surat_asal }}</p>

                    @if ($surat->isDibatalkan())
                        <x-info-batal :surat="$surat" title="Surat masuk ini telah dibatalkan" class="mt-5" />
                    @endif
                </div>

                <dl class="grid gap-x-8 gap-y-4 border-t border-line p-4 sm:grid-cols-2 sm:p-5">
                    <x-data-item label="Perihal" class="sm:col-span-2">{{ $surat->perihal }}</x-data-item>
                    <x-data-item label="Pengirim" class="sm:col-span-2">{{ $surat->pengirim }}</x-data-item>
                    <x-data-item label="Tanggal surat">{{ $surat->tanggal_surat->translatedFormat('d F Y') }}</x-data-item>
                    <x-data-item label="Tanggal diterima">{{ $surat->tanggal_diterima->translatedFormat('d F Y') }}</x-data-item>
                    <x-data-item label="Jenis surat">{{ $surat->jenisSurat?->nama ?? '-' }}</x-data-item>
                    <x-data-item label="Kategori">{{ ucfirst($surat->kategori) }}</x-data-item>
                    @if ($surat->keterangan)
                        <x-data-item label="Keterangan" class="sm:col-span-2">{{ $surat->keterangan }}</x-data-item>
                    @endif
                </dl>
            </section>

            <section class="panel" aria-labelledby="judul-berkas-masuk">
                <div class="panel-header">
                    <h2 id="judul-berkas-masuk" class="section-title">Berkas arsip</h2>
                    <span class="meta">{{ $surat->berkas->count() }} berkas</span>
                </div>
                <div class="panel-body">
                    @if ($surat->berkas->isNotEmpty())
                        <x-berkas-list :berkas="$surat->berkas" />
                    @else
                        <x-empty-state icon="file-text" title="Tidak ada berkas" />
                    @endif
                </div>
            </section>
        </div>

        <aside aria-labelledby="judul-riwayat-masuk">
            <h2 id="judul-riwayat-masuk" class="section-title mb-4 border-b border-line-strong pb-2.5">Riwayat</h2>
            <ol>
                <x-riwayat-item title="Dicatat dan diarsipkan" tone="success" :oleh="$surat->pencatat?->nama" :waktu="$surat->created_at" />
                @if ($surat->isDibatalkan())
                    <x-riwayat-item title="Dibatalkan" tone="danger" :oleh="$surat->pembatal?->nama" :waktu="$surat->dibatalkan_pada" />
                @endif
            </ol>
        </aside>
    </div>

    @can('batalkan', $surat)
        <x-modal-batal id="modal-batalkan-masuk" title="Batalkan surat masuk" :action="route('surat-masuk.batal', $surat)">
            Data dan berkas surat tetap tersimpan dengan status Dibatalkan. Tindakan ini final.
        </x-modal-batal>
    @endcan
@endsection
