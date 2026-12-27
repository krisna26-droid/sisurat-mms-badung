@extends('layouts.app')

@section('title', 'Surat Keluar ' . $surat->nomor_surat)
@section('kelompok', 'Arsip Surat')

@section('content')
    <x-page-header title="Detail Surat Keluar" :back="route('arsip.index', ['tipe' => 'keluar'])" back-label="Arsip surat keluar">
        <x-slot:actions>
            @can('batalkan', $surat)
                <button type="button" class="btn btn-danger-soft" data-modal-open="modal-batalkan-surat"><x-icon name="ban" />Batalkan Surat</button>
            @endcan
            @can('nomor.ajukan')
                <a href="{{ route('surat-keluar.create') }}" class="btn btn-secondary"><x-icon name="plus" />Ajukan Nomor Lagi</a>
            @endcan
        </x-slot:actions>
    </x-page-header>

    <div class="grid items-start gap-8 lg:grid-cols-[minmax(0,1fr)_18rem]">
        <div class="min-w-0 space-y-6">
            <section class="panel" aria-labelledby="label-nomor">
                <div class="panel-body">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h2 id="label-nomor" class="text-sm font-medium text-muted">Nomor surat keluar</h2>
                        <x-status-badge :status="$surat->status" />
                    </div>
                    <div class="mt-1 flex flex-col items-start gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <p class="nomor-surat text-[1.625rem] leading-tight font-bold break-all sm:text-3xl {{ $surat->isDibatalkan() ? 'text-muted line-through' : 'text-ink' }}">{{ $surat->nomor_surat }}</p>
                        <button type="button" class="btn btn-secondary shrink-0" data-copy="{{ $surat->nomor_surat }}">
                            <x-icon name="copy" /><span data-copy-label>Salin nomor</span>
                        </button>
                    </div>

                    @if ($surat->isDibatalkan())
                        <x-info-batal :surat="$surat" title="Surat ini telah dibatalkan" class="mt-5" />
                    @elseif ($surat->lewatTenggatUnggah())
                        <div class="alert alert-warning mt-5">
                            <x-icon name="alert-triangle" />
                            <p>Nomor ini sudah terbit lebih dari {{ \App\Models\SuratKeluar::TENGGAT_UNGGAH_HARI }} hari namun berkasnya belum diunggah.</p>
                        </div>
                    @endif
                </div>

                <dl class="grid gap-x-8 gap-y-4 border-t border-line p-4 sm:grid-cols-2 sm:p-5">
                    <x-data-item label="Perihal" class="sm:col-span-2">{{ $surat->perihal }}</x-data-item>
                    <x-data-item label="Tujuan" class="sm:col-span-2">{{ $surat->tujuan }}</x-data-item>
                    <x-data-item label="Jenis surat">{{ $surat->jenisSurat ? "{$surat->jenisSurat->nama} ({$surat->jenisSurat->kode})" : '-' }}</x-data-item>
                    <x-data-item label="Kategori">{{ ucfirst($surat->kategori) }}</x-data-item>
                    <x-data-item label="Tanggal surat">{{ $surat->tanggal_surat->translatedFormat('d F Y') }}</x-data-item>
                    @if ($surat->keterangan)
                        <x-data-item label="Keterangan" class="sm:col-span-2">{{ $surat->keterangan }}</x-data-item>
                    @endif
                </dl>
            </section>

            <section id="berkas" class="panel scroll-mt-20" aria-labelledby="judul-berkas">
                <div class="panel-header">
                    <h2 id="judul-berkas" class="section-title">Berkas arsip</h2>
                    @if ($surat->berkas->isNotEmpty())
                        <span class="meta">{{ $surat->berkas->count() }} berkas</span>
                    @endif
                </div>
                <div class="panel-body">
                    @if ($surat->berkas->isNotEmpty())
                        <x-berkas-list :berkas="$surat->berkas" />
                    @elseif ($surat->isMenungguUnggahan())
                        @can('unggah', $surat)
                            <p class="mb-4 text-sm">Setelah surat dicetak dan ditandatangani, unggah pindaian atau fotonya agar status berubah menjadi Terarsip.</p>

                            <x-daftar-galat :pesan="collect($errors->get('berkas'))->merge(collect($errors->get('berkas.*'))->flatten())->unique()->all()" class="mb-4" />

                            <form id="form-unggah-berkas" method="POST" action="{{ route('berkas.surat-keluar.store', $surat) }}"
                                  enctype="multipart/form-data" data-require-files>
                                @csrf
                                <x-file-picker id="pemilih-berkas-keluar" :max="$maksBerkas" :max-kb="$maksUkuranKb" />
                                <div class="mt-4 flex justify-end">
                                    <button type="button" class="btn btn-primary max-sm:w-full" data-confirm-form="form-unggah-berkas" data-confirm-modal="modal-konfirmasi-unggah">
                                        <x-icon name="upload" />Simpan dan Arsipkan
                                    </button>
                                </div>
                            </form>
                        @else
                            <x-empty-state icon="clock" title="Menunggu unggahan berkas"
                                           message="Akun Anda tidak memiliki hak untuk mengunggah berkas surat keluar." />
                        @endcan
                    @elseif ($surat->isDariBukuAgenda())
                        <x-empty-state icon="file-text" title="Tidak ada berkas" message="Data surat ini dipindahkan dari buku agenda manual, tanpa berkas digital." />
                    @else
                        <x-empty-state icon="file-text" title="Tidak ada berkas" message="Surat ini dibatalkan sebelum berkasnya diunggah." />
                    @endif
                </div>
            </section>
        </div>

        <aside aria-labelledby="judul-riwayat">
            <h2 id="judul-riwayat" class="section-title mb-4 border-b border-line-strong pb-2.5">Riwayat</h2>
            <ol>
                @if ($surat->isDariBukuAgenda())
                    <x-riwayat-item title="Dicatat di buku agenda" :keterangan="$surat->created_at->translatedFormat('d M Y')" />
                    <x-riwayat-item title="Dipindahkan ke arsip digital" tone="success" :oleh="$surat->pengaju?->nama" :waktu="$surat->diarsipkan_pada" />
                @else
                    <x-riwayat-item title="Nomor diterbitkan" :oleh="$surat->pengaju?->nama" :waktu="$surat->created_at" />
                    @if ($surat->diarsipkan_pada)
                        <x-riwayat-item title="Berkas diunggah, surat terarsip" tone="success"
                                        :oleh="$surat->berkas->first()?->pengunggah?->nama" :waktu="$surat->diarsipkan_pada" />
                    @endif
                @endif
                @if ($surat->isDibatalkan())
                    <x-riwayat-item title="Dibatalkan" tone="danger" :oleh="$surat->pembatal?->nama" :waktu="$surat->dibatalkan_pada" />
                @elseif ($surat->isMenungguUnggahan())
                    <x-riwayat-item title="Menunggu unggahan berkas" tone="tunggu" />
                @endif
            </ol>
        </aside>
    </div>

    @if ($surat->isMenungguUnggahan())
        <x-modal id="modal-konfirmasi-unggah" title="Arsipkan berkas surat?">
            <p class="text-sm">
                <span data-summary-files>0 berkas</span> akan disimpan untuk nomor
                <span class="nomor-surat text-ink">{{ $surat->nomor_surat }}</span>.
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
        <x-modal-batal id="modal-batalkan-surat" title="Batalkan surat keluar" :action="route('surat-keluar.batal', $surat)">
            Nomor <span class="nomor-surat text-ink">{{ $surat->nomor_surat }}</span> tetap tercatat di arsip dengan status Dibatalkan dan tidak akan dipakai ulang. Tindakan ini final.
        </x-modal-batal>
    @endcan
@endsection
