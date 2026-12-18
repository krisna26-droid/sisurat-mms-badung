@extends('layouts.app')

@section('title', 'Detail Surat Keluar')
@section('page_title', 'Detail Surat Keluar')

@section('content')
    <div class="max-w-3xl space-y-5">
        {{-- Blok Nomor Surat Besar + Tombol Salin --}}
        <div class="bg-white rounded-xl border border-slate-200 p-5 sm:p-6">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Nomor Surat Keluar</span>
                @if ($surat->status === 'menunggu_unggahan')
                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium bg-amber-50 text-amber-800 border border-amber-200">
                        Menunggu Unggahan
                    </span>
                @elseif ($surat->status === 'terarsip')
                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-800 border border-emerald-200">
                        Terarsip
                    </span>
                @else
                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-600 border border-slate-200">
                        Dibatalkan
                    </span>
                @endif
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-slate-50 border border-slate-200 rounded-lg p-4">
                <p id="teks-nomor-surat"
                   class="font-mono text-xl sm:text-2xl font-bold text-[#173F33] break-all {{ $surat->status === 'dibatalkan' ? 'line-through text-slate-400' : '' }}">
                    {{ $surat->nomor_surat }}
                </p>

                <button type="button" onclick="salinNomorSurat(this)"
                        class="min-h-[44px] px-4 py-2 rounded-lg bg-[#173F33] hover:bg-[#123329] text-white text-sm font-medium shrink-0 transition cursor-pointer">
                    Salin Nomor
                </button>
            </div>

            @if ($surat->status === 'menunggu_unggahan')
                <p class="mt-3 text-xs text-amber-800">
                    Setelah surat selesai dicetak dan ditandatangani, unggah foto atau PDF dokumennya di bagian bawah halaman ini agar status berubah menjadi <strong>Terarsip</strong>.
                </p>
            @endif
        </div>

        {{-- Metadata Surat --}}
        <div class="bg-white rounded-xl border border-slate-200 p-5 sm:p-6">
            <h2 class="text-sm font-semibold text-slate-900 mb-4">Informasi Surat</h2>
            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <div>
                    <dt class="text-xs text-slate-500">Kategori</dt>
                    <dd class="mt-0.5 font-medium text-slate-900 capitalize">{{ $surat->kategori }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">Jenis Surat</dt>
                    <dd class="mt-0.5 font-medium text-slate-900">{{ $surat->jenisSurat?->nama }} ({{ $surat->jenisSurat?->kode }})</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-xs text-slate-500">Perihal</dt>
                    <dd class="mt-0.5 font-medium text-slate-900">{{ $surat->perihal }}</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-xs text-slate-500">Tujuan Surat</dt>
                    <dd class="mt-0.5 font-medium text-slate-900">{{ $surat->tujuan }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">Tanggal Surat</dt>
                    <dd class="mt-0.5 font-medium text-slate-900">{{ $surat->tanggal_surat->translatedFormat('d F Y') }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">Diajukan Oleh</dt>
                    <dd class="mt-0.5 font-medium text-slate-900">
                        {{ $surat->pengaju?->nama ?? '-' }}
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

        {{-- Slot Berkas (akan dilengkapi di Modul 5) --}}
        <div class="bg-white rounded-xl border border-slate-200 p-5 sm:p-6">
            <h2 class="text-sm font-semibold text-slate-900">Berkas Arsip Surat</h2>
            @if ($surat->berkas->isEmpty())
                <p class="mt-2 text-sm text-slate-500">
                    Belum ada berkas yang diunggah. Fitur unggah dokumen surat keluar akan aktif pada Modul 5.
                </p>
            @endif
        </div>

        <div class="flex flex-wrap gap-3">
            <a href="{{ route('surat-keluar.create') }}"
               class="min-h-[44px] inline-flex items-center px-4 py-2.5 rounded-lg bg-[#173F33] hover:bg-[#123329] text-white text-sm font-medium transition">
                + Ajukan Nomor Lagi
            </a>
            <a href="{{ route('dashboard') }}"
               class="min-h-[44px] inline-flex items-center px-4 py-2.5 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-sm font-medium transition">
                Kembali ke Dashboard
            </a>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function salinNomorSurat(btn) {
        const teks = document.getElementById('teks-nomor-surat').textContent.trim();
        navigator.clipboard.writeText(teks).then(() => {
            const asli = btn.textContent;
            btn.textContent = 'Nomor disalin!';
            setTimeout(() => { btn.textContent = asli; }, 2000);
        });
    }
</script>
@endpush