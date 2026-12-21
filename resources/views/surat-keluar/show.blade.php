@extends('layouts.app')

@section('title', 'Surat Keluar ' . $surat->nomor_surat)

@section('content')
    <x-page-header title="Detail Surat Keluar" :back="route('arsip.index', ['tipe' => 'keluar'])" back-label="Arsip surat keluar">
        <x-slot:actions>
            @can('batalkan', $surat)
                <button type="button" class="btn btn-danger-soft" data-modal-open="modal-batalkan-surat">
                    <x-icon name="ban" />Batalkan Surat
                </button>
            @endcan
            @can('nomor.ajukan')
                <a href="{{ route('surat-keluar.create') }}" class="btn btn-secondary"><x-icon name="plus" />Ajukan Nomor Lagi</a>
            @endcan
        </x-slot:actions>
    </x-page-header>

    <div class="grid gap-6 lg:grid-cols-3 [&>*]:min-w-0">
        <div class="space-y-6 lg:col-span-2">
            {{-- Nomor surat --}}
            <section class="card card-body" aria-labelledby="label-nomor">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h2 id="label-nomor" class="text-xs font-medium text-slate-500">Nomor surat keluar</h2>
                    <x-status-badge :status="$surat->status" />
                </div>

                <div class="mt-3 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <p class="nomor-surat text-2xl font-semibold break-all sm:text-[28px] {{ $surat->isDibatalkan() ? 'text-slate-400 line-through' : 'text-brand-800' }}">
                        {{ $surat->nomor_surat }}
                    </p>
                    <button type="button" class="btn btn-secondary shrink-0" data-copy="{{ $surat->nomor_surat }}">
                        <x-icon name="copy" /><span data-copy-label>Salin nomor</span>
                    </button>
                </div>

                <p class="mt-3 text-sm text-slate-700">{{ $surat->perihal }}</p>

                @if ($surat->isDibatalkan())
                    <div class="alert alert-danger mt-4">
                        <x-icon name="ban" />
                        <div>
                            <p class="font-semibold">Surat ini telah dibatalkan</p>
                            <p class="mt-1">{{ $surat->alasan_batal }}</p>
                            <p class="mt-1 text-xs text-red-800/80">
                                {{ $surat->pembatal?->nama ?? '-' }} · {{ $surat->dibatalkan_pada?->translatedFormat('d F Y, H:i') }} WITA
                            </p>
                        </div>
                    </div>
                @elseif ($surat->isMenungguUnggahan())
                    <div class="alert {{ $surat->lewatTenggatUnggah() ? 'alert-warning' : 'alert-info' }} mt-4">
                        <x-icon name="{{ $surat->lewatTenggatUnggah() ? 'alert-triangle' : 'info' }}" />
                        <p>
                            @if ($surat->lewatTenggatUnggah())
                                Nomor ini sudah terbit lebih dari {{ \App\Models\SuratKeluar::TENGGAT_UNGGAH_HARI }} hari namun berkasnya belum diunggah.
                            @else
                                Setelah surat dicetak dan ditandatangani, unggah pindaian atau fotonya di bawah agar status berubah menjadi Terarsip.
                            @endif
                        </p>
                    </div>
                @endif
            </section>

            {{-- Berkas arsip --}}
            <section id="berkas" class="card scroll-mt-20" aria-labelledby="judul-berkas">
                <div class="card-header">
                    <h2 id="judul-berkas" class="card-title">Berkas Arsip</h2>
                    @if ($surat->berkas->isNotEmpty())
                        <span class="text-xs text-slate-500">{{ $surat->berkas->count() }} berkas</span>
                    @endif
                </div>
                <div class="p-5">
                    @if ($surat->berkas->isNotEmpty())
                        <x-berkas-list :berkas="$surat->berkas" />
                    @elseif ($surat->isMenungguUnggahan())
                        @can('unggah', $surat)
                            @if ($errors->has('berkas') || $errors->has('berkas.*'))
                                <div class="alert alert-danger mb-4" role="alert">
                                    <x-icon name="alert-circle" />
                                    <ul class="space-y-0.5">
                                        @foreach ($errors->get('berkas') as $pesan)
                                            <li>{{ $pesan }}</li>
                                        @endforeach
                                        @foreach (collect($errors->get('berkas.*'))->flatten()->unique() as $pesan)
                                            <li>{{ $pesan }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form id="form-unggah-berkas" method="POST" action="{{ route('berkas.surat-keluar.store', $surat) }}"
                                  enctype="multipart/form-data" data-require-files>
                                @csrf
                                <x-file-picker id="pemilih-berkas-keluar" :max="$maksBerkas" :max-kb="$maksUkuranKb" />
                                <div class="mt-4 flex justify-end">
                                    <button type="button" class="btn btn-primary" data-confirm-form="form-unggah-berkas" data-confirm-modal="modal-konfirmasi-unggah">
                                        <x-icon name="upload" />Simpan &amp; Arsipkan
                                    </button>
                                </div>
                            </form>
                        @else
                            <x-empty-state icon="clock" title="Menunggu unggahan berkas"
                                           message="Berkas diunggah oleh pengaju nomor ({{ $surat->pengaju?->nama ?? '-' }}) atau Administrator." />
                        @endcan
                    @else
                        <x-empty-state icon="file-text" title="Tidak ada berkas" message="Surat ini dibatalkan sebelum berkasnya diunggah." />
                    @endif
                </div>
            </section>
        </div>

        {{-- Informasi & riwayat --}}
        <aside class="space-y-6">
            <section class="card" aria-labelledby="judul-info">
                <div class="card-header"><h2 id="judul-info" class="card-title">Informasi Surat</h2></div>
                <dl class="divide-y divide-slate-100 text-sm">
                    <div class="px-5 py-3">
                        <dt class="text-xs text-slate-500">Tujuan</dt>
                        <dd class="mt-0.5 font-medium text-slate-900">{{ $surat->tujuan }}</dd>
                    </div>
                    <div class="grid grid-cols-2 gap-4 px-5 py-3">
                        <div>
                            <dt class="text-xs text-slate-500">Kategori</dt>
                            <dd class="mt-0.5 font-medium text-slate-900">{{ ucfirst($surat->kategori) }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-slate-500">Tanggal surat</dt>
                            <dd class="mt-0.5 font-medium text-slate-900">{{ $surat->tanggal_surat->translatedFormat('d M Y') }}</dd>
                        </div>
                    </div>
                    <div class="px-5 py-3">
                        <dt class="text-xs text-slate-500">Jenis surat</dt>
                        <dd class="mt-0.5 font-medium text-slate-900">{{ $surat->jenisSurat?->nama ?? '-' }} <span class="font-normal text-slate-500">({{ $surat->jenisSurat?->kode }})</span></dd>
                    </div>
                    @if ($surat->keterangan)
                        <div class="px-5 py-3">
                            <dt class="text-xs text-slate-500">Keterangan</dt>
                            <dd class="mt-0.5 whitespace-pre-line text-slate-700">{{ $surat->keterangan }}</dd>
                        </div>
                    @endif
                </dl>
            </section>

            <section class="card p-5" aria-labelledby="judul-riwayat">
                <h2 id="judul-riwayat" class="card-title">Riwayat</h2>
                <ol class="mt-4 space-y-4 border-l border-slate-200 pl-4 text-sm">
                    <li class="relative">
                        <span class="absolute top-1.5 -left-[21px] size-2.5 rounded-full bg-brand-600 ring-4 ring-white"></span>
                        <p class="font-medium text-slate-900">Nomor diterbitkan</p>
                        <p class="text-xs text-slate-500">{{ $surat->pengaju?->nama ?? '-' }} · {{ $surat->created_at->translatedFormat('d M Y, H:i') }} WITA</p>
                    </li>
                    @if ($surat->diarsipkan_pada)
                        <li class="relative">
                            <span class="absolute top-1.5 -left-[21px] size-2.5 rounded-full bg-emerald-500 ring-4 ring-white"></span>
                            <p class="font-medium text-slate-900">Berkas diunggah, surat terarsip</p>
                            <p class="text-xs text-slate-500">{{ $surat->berkas->first()?->pengunggah?->nama ?? '-' }} · {{ $surat->diarsipkan_pada->translatedFormat('d M Y, H:i') }} WITA</p>
                        </li>
                    @endif
                    @if ($surat->isDibatalkan())
                        <li class="relative">
                            <span class="absolute top-1.5 -left-[21px] size-2.5 rounded-full bg-red-500 ring-4 ring-white"></span>
                            <p class="font-medium text-slate-900">Dibatalkan</p>
                            <p class="text-xs text-slate-500">{{ $surat->pembatal?->nama ?? '-' }} · {{ $surat->dibatalkan_pada?->translatedFormat('d M Y, H:i') }} WITA</p>
                        </li>
                    @elseif ($surat->isMenungguUnggahan())
                        <li class="relative">
                            <span class="absolute top-1.5 -left-[21px] size-2.5 rounded-full border-2 border-slate-300 bg-white ring-4 ring-white"></span>
                            <p class="text-slate-500">Menunggu unggahan berkas</p>
                        </li>
                    @endif
                </ol>
            </section>
        </aside>
    </div>

    @if ($surat->isMenungguUnggahan())
        <x-modal id="modal-konfirmasi-unggah" title="Arsipkan berkas surat?">
            <p class="text-sm text-slate-600">
                <span data-summary-files>0 berkas</span> akan disimpan untuk nomor
                <span class="nomor-surat font-semibold text-slate-900">{{ $surat->nomor_surat }}</span>.
            </p>
            <div class="alert alert-warning">
                <x-icon name="alert-triangle" />
                <p>Setelah disimpan, berkas tidak dapat ditambah, diganti, atau dihapus oleh siapa pun.</p>
            </div>
            <x-slot:actions>
                <button type="button" class="btn btn-secondary" data-modal-close>Batal</button>
                <button type="button" class="btn btn-primary" data-submit-form="form-unggah-berkas" data-loading-text="Mengunggah…">Ya, simpan arsip</button>
            </x-slot:actions>
        </x-modal>
    @endif

    @can('batalkan', $surat)
        <x-modal id="modal-batalkan-surat" title="Batalkan surat keluar" :open="$errors->has('alasan_batal')">
            <p class="text-sm text-slate-600">
                Nomor <span class="nomor-surat font-semibold text-slate-900">{{ $surat->nomor_surat }}</span> tetap tercatat di arsip dengan status Dibatalkan dan tidak akan dipakai ulang. Tindakan ini final.
            </p>
            <form id="form-batalkan-surat" method="POST" action="{{ route('surat-keluar.batal', $surat) }}" data-submit-once>
                @csrf
                <label for="alasan_batal" class="field-label">Alasan pembatalan <span class="required-mark">*</span></label>
                <textarea id="alasan_batal" name="alasan_batal" rows="3" required minlength="10" maxlength="500" class="field-input"
                          placeholder="Minimal 10 karakter, mis. salah memilih jenis surat"
                          @error('alasan_batal') aria-invalid="true" @enderror>{{ old('alasan_batal') }}</textarea>
                <x-field-error name="alasan_batal" />
            </form>
            <x-slot:actions>
                <button type="button" class="btn btn-secondary" data-modal-close>Kembali</button>
                <button type="submit" form="form-batalkan-surat" class="btn btn-danger" data-loading-text="Memproses…">Batalkan surat</button>
            </x-slot:actions>
        </x-modal>
    @endcan
@endsection
