@extends('layouts.app')

@section('title', 'Surat Masuk ' . $surat->nomor_surat_asal)

@section('content')
    <x-page-header title="Detail Surat Masuk" :back="route('arsip.index', ['tipe' => 'masuk'])" back-label="Arsip surat masuk">
        <x-slot:actions>
            @can('batalkan', $surat)
                <button type="button" class="btn btn-danger-soft" data-modal-open="modal-batalkan-masuk">
                    <x-icon name="ban" />Batalkan Surat
                </button>
            @endcan
            @can('surat-masuk.catat')
                <a href="{{ route('surat-masuk.create') }}" class="btn btn-secondary"><x-icon name="plus" />Catat Surat Masuk Lagi</a>
            @endcan
        </x-slot:actions>
    </x-page-header>

    <div class="grid gap-6 lg:grid-cols-3 [&>*]:min-w-0">
        <div class="space-y-6 lg:col-span-2">
            <section class="card card-body" aria-labelledby="label-nomor-asal">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h2 id="label-nomor-asal" class="text-xs font-medium text-slate-500">Nomor surat asal</h2>
                    <x-status-badge :status="$surat->status" />
                </div>
                <p class="nomor-surat mt-3 text-2xl font-semibold break-all {{ $surat->isDibatalkan() ? 'text-slate-400 line-through' : 'text-brand-800' }}">
                    {{ $surat->nomor_surat_asal }}
                </p>
                <p class="mt-1 text-sm text-slate-600">Dari <span class="font-medium text-slate-900">{{ $surat->pengirim }}</span></p>
                <p class="mt-3 text-sm text-slate-700">{{ $surat->perihal }}</p>

                @if ($surat->isDibatalkan())
                    <div class="alert alert-danger mt-4">
                        <x-icon name="ban" />
                        <div>
                            <p class="font-semibold">Surat masuk ini telah dibatalkan</p>
                            <p class="mt-1">{{ $surat->alasan_batal }}</p>
                            <p class="mt-1 text-xs text-red-800/80">
                                {{ $surat->pembatal?->nama ?? '-' }} · {{ $surat->dibatalkan_pada?->translatedFormat('d F Y, H:i') }} WITA
                            </p>
                        </div>
                    </div>
                @endif
            </section>

            <section class="card" aria-labelledby="judul-berkas-masuk">
                <div class="card-header">
                    <h2 id="judul-berkas-masuk" class="card-title">Berkas Arsip</h2>
                    <span class="text-xs text-slate-500">{{ $surat->berkas->count() }} berkas</span>
                </div>
                <div class="p-5">
                    @if ($surat->berkas->isNotEmpty())
                        <x-berkas-list :berkas="$surat->berkas" />
                    @else
                        <x-empty-state icon="file-text" title="Tidak ada berkas" />
                    @endif
                </div>
            </section>
        </div>

        <aside class="space-y-6">
            <section class="card" aria-labelledby="judul-info-masuk">
                <div class="card-header"><h2 id="judul-info-masuk" class="card-title">Informasi Surat</h2></div>
                <dl class="divide-y divide-slate-100 text-sm">
                    <div class="grid grid-cols-2 gap-4 px-5 py-3">
                        <div>
                            <dt class="text-xs text-slate-500">Tanggal surat</dt>
                            <dd class="mt-0.5 font-medium text-slate-900">{{ $surat->tanggal_surat->translatedFormat('d M Y') }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-slate-500">Diterima</dt>
                            <dd class="mt-0.5 font-medium text-slate-900">{{ $surat->tanggal_diterima->translatedFormat('d M Y') }}</dd>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4 px-5 py-3">
                        <div>
                            <dt class="text-xs text-slate-500">Kategori</dt>
                            <dd class="mt-0.5 font-medium text-slate-900">{{ ucfirst($surat->kategori) }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-slate-500">Jenis surat</dt>
                            <dd class="mt-0.5 font-medium text-slate-900">{{ $surat->jenisSurat?->nama ?? '-' }}</dd>
                        </div>
                    </div>
                    @if ($surat->keterangan)
                        <div class="px-5 py-3">
                            <dt class="text-xs text-slate-500">Keterangan</dt>
                            <dd class="mt-0.5 whitespace-pre-line text-slate-700">{{ $surat->keterangan }}</dd>
                        </div>
                    @endif
                </dl>
            </section>

            <section class="card p-5" aria-labelledby="judul-riwayat-masuk">
                <h2 id="judul-riwayat-masuk" class="card-title">Riwayat</h2>
                <ol class="mt-4 space-y-4 border-l border-slate-200 pl-4 text-sm">
                    <li class="relative">
                        <span class="absolute top-1.5 -left-[21px] size-2.5 rounded-full bg-emerald-500 ring-4 ring-white"></span>
                        <p class="font-medium text-slate-900">Dicatat dan diarsipkan</p>
                        <p class="text-xs text-slate-500">{{ $surat->pencatat?->nama ?? '-' }} · {{ $surat->created_at->translatedFormat('d M Y, H:i') }} WITA</p>
                    </li>
                    @if ($surat->isDibatalkan())
                        <li class="relative">
                            <span class="absolute top-1.5 -left-[21px] size-2.5 rounded-full bg-red-500 ring-4 ring-white"></span>
                            <p class="font-medium text-slate-900">Dibatalkan</p>
                            <p class="text-xs text-slate-500">{{ $surat->pembatal?->nama ?? '-' }} · {{ $surat->dibatalkan_pada?->translatedFormat('d M Y, H:i') }} WITA</p>
                        </li>
                    @endif
                </ol>
            </section>
        </aside>
    </div>

    @can('batalkan', $surat)
        <x-modal id="modal-batalkan-masuk" title="Batalkan surat masuk" :open="$errors->has('alasan_batal')">
            <p class="text-sm text-slate-600">Data dan berkas surat tetap tersimpan dengan status Dibatalkan. Tindakan ini final.</p>
            <form id="form-batalkan-masuk" method="POST" action="{{ route('surat-masuk.batal', $surat) }}" data-submit-once>
                @csrf
                <label for="alasan_batal" class="field-label">Alasan pembatalan <span class="required-mark">*</span></label>
                <textarea id="alasan_batal" name="alasan_batal" rows="3" required minlength="10" maxlength="500" class="field-input"
                          placeholder="Minimal 10 karakter, mis. surat tercatat dua kali"
                          @error('alasan_batal') aria-invalid="true" @enderror>{{ old('alasan_batal') }}</textarea>
                <x-field-error name="alasan_batal" />
            </form>
            <x-slot:actions>
                <button type="button" class="btn btn-secondary" data-modal-close>Kembali</button>
                <button type="submit" form="form-batalkan-masuk" class="btn btn-danger" data-loading-text="Memproses…">Batalkan surat</button>
            </x-slot:actions>
        </x-modal>
    @endcan
@endsection
