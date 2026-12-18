@extends('layouts.app')

@section('title', 'Detail Surat Masuk')
@section('page_title', 'Detail Surat Masuk')

@section('content')
    <div class="max-w-3xl space-y-5">
        <div class="bg-white rounded-xl border border-slate-200 p-5 sm:p-6">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Nomor Surat Asal</span>
                @if ($surat->status === 'terarsip')
                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-800 border border-emerald-200">
                        Terarsip
                    </span>
                @else
                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-600 border border-slate-200">
                        Dibatalkan
                    </span>
                @endif
            </div>

            <p class="font-mono text-xl sm:text-2xl font-bold break-all {{ $surat->status === 'dibatalkan' ? 'line-through text-slate-400' : 'text-[#173F33]' }}">
                {{ $surat->nomor_surat_asal }}
            </p>
            <p class="text-sm text-slate-600 mt-1">Dari: <strong class="text-slate-900">{{ $surat->pengirim }}</strong></p>

            @if ($surat->status === 'dibatalkan')
                <div class="mt-4 rounded-lg border border-red-200 bg-red-50 p-3.5 text-sm text-red-900">
                    <p class="font-semibold">Surat masuk ini telah dibatalkan</p>
                    <p class="text-xs text-red-800 mt-1">
                        Oleh {{ $surat->pembatal?->nama ?? '-' }} pada {{ $surat->dibatalkan_pada?->translatedFormat('d M Y H:i') }} WITA
                    </p>
                    <p class="mt-2 text-sm">Alasan: {{ $surat->alasan_batal }}</p>
                </div>
            @endif
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5 sm:p-6">
            <h2 class="text-sm font-semibold text-slate-900 mb-4">Informasi Surat Masuk</h2>
            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <div class="sm:col-span-2">
                    <dt class="text-xs text-slate-500">Perihal</dt>
                    <dd class="mt-0.5 font-medium text-slate-900">{{ $surat->perihal }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">Tanggal Surat</dt>
                    <dd class="mt-0.5 font-medium text-slate-900">{{ $surat->tanggal_surat->translatedFormat('d F Y') }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">Tanggal Diterima</dt>
                    <dd class="mt-0.5 font-medium text-slate-900">{{ $surat->tanggal_diterima->translatedFormat('d F Y') }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">Kategori</dt>
                    <dd class="mt-0.5 font-medium text-slate-900 capitalize">{{ $surat->kategori }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">Jenis Surat</dt>
                    <dd class="mt-0.5 font-medium text-slate-900">
                        {{ $surat->jenisSurat ? $surat->jenisSurat->nama . ' (' . $surat->jenisSurat->kode . ')' : '-' }}
                    </dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">Dicatat Oleh</dt>
                    <dd class="mt-0.5 font-medium text-slate-900">
                        {{ $surat->pencatat?->nama ?? '-' }}
                        <span class="block text-xs font-normal text-slate-500">
                            {{ $surat->created_at->translatedFormat('d M Y H:i') }} WITA
                        </span>
                    </dd>
                </div>
                @if ($surat->keterangan)
                    <div class="sm:col-span-2">
                        <dt class="text-xs text-slate-500">Keterangan</dt>
                        <dd class="mt-0.5 text-slate-800 whitespace-pre-line">{{ $surat->keterangan }}</dd>
                    </div>
                @endif
            </dl>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5 sm:p-6 space-y-4">
            <h2 class="text-sm font-semibold text-slate-900">Berkas Arsip Surat</h2>
            <ul class="divide-y divide-slate-100 border border-slate-200 rounded-lg overflow-hidden">
                @foreach ($surat->berkas as $berkas)
                    <li class="p-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-white">
                        <div class="min-w-0">
                            <p class="text-sm font-medium text-slate-900 truncate">{{ $berkas->nama_asli }}</p>
                            <p class="text-xs text-slate-500 mt-0.5">
                                {{ strtoupper(str_replace('application/', '', str_replace('image/', '', $berkas->mime_type))) }}
                                · {{ number_format($berkas->ukuran_byte / 1024, 1) }} KB
                                · Diunggah oleh {{ $berkas->pengunggah?->nama ?? '-' }}
                            </p>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <a href="{{ route('berkas.show', $berkas) }}" target="_blank" rel="noopener"
                               class="min-h-[40px] inline-flex items-center px-3.5 py-2 rounded-lg border border-slate-300 text-xs font-medium text-slate-700 hover:bg-slate-50">
                                Pratinjau
                            </a>
                            <a href="{{ route('berkas.unduh', $berkas) }}"
                               class="min-h-[40px] inline-flex items-center px-3.5 py-2 rounded-lg bg-[#173F33] hover:bg-[#123329] text-xs font-medium text-white">
                                Unduh
                            </a>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('surat-masuk.create') }}"
                   class="min-h-[44px] inline-flex items-center px-4 py-2.5 rounded-lg bg-[#173F33] hover:bg-[#123329] text-white text-sm font-medium transition">
                    + Catat Surat Masuk Lagi
                </a>
                <a href="{{ route('dashboard') }}"
                   class="min-h-[44px] inline-flex items-center px-4 py-2.5 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-sm font-medium transition">
                    Kembali ke Dashboard
                </a>
            </div>

            @can('batalkan', $surat)
                <button type="button" onclick="document.getElementById('modal-batalkan-masuk').classList.remove('hidden')"
                        class="min-h-[44px] px-4 py-2.5 rounded-lg border border-red-200 bg-red-50 hover:bg-red-100 text-red-700 text-sm font-medium cursor-pointer">
                    Batalkan Surat
                </button>
            @endcan
        </div>
    </div>

    @can('batalkan', $surat)
        <div id="modal-batalkan-masuk" class="{{ $errors->has('alasan_batal') ? '' : 'hidden' }} fixed inset-0 z-50 bg-slate-900/50 flex items-center justify-center p-4"
             onclick="if(event.target === this) this.classList.add('hidden')">
            <div class="bg-white rounded-xl max-w-md w-full p-6 shadow-lg space-y-4">
                <h2 class="text-lg font-semibold text-slate-900">Batalkan Surat Masuk</h2>
                <p class="text-sm text-slate-600">
                    Pembatalan bersifat final. Data dan berkas surat tetap tersimpan dengan status Dibatalkan.
                </p>

                <form method="POST" action="{{ route('surat-masuk.batal', $surat) }}" class="space-y-4">
                    @csrf
                    <div>
                        <label for="alasan_batal" class="block text-sm font-medium text-slate-700 mb-1">
                            Alasan Pembatalan <span class="text-red-600">*</span>
                        </label>
                        <textarea id="alasan_batal" name="alasan_batal" rows="3" required minlength="10" maxlength="500"
                                  placeholder="Jelaskan alasan pembatalan minimal 10 karakter..."
                                  class="w-full rounded-lg border {{ $errors->has('alasan_batal') ? 'border-red-400' : 'border-slate-300' }} px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-200 focus:border-red-500">{{ old('alasan_batal') }}</textarea>
                        @error('alasan_batal')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-end gap-2">
                        <button type="button" onclick="document.getElementById('modal-batalkan-masuk').classList.add('hidden')"
                                class="min-h-[44px] px-4 py-2 rounded-lg border border-slate-300 text-sm font-medium text-slate-700 cursor-pointer">
                            Batal
                        </button>
                        <button type="submit"
                                class="min-h-[44px] px-4 py-2 rounded-lg bg-red-600 hover:bg-red-700 text-sm font-medium text-white cursor-pointer">
                            Konfirmasi Batalkan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endcan
@endsection