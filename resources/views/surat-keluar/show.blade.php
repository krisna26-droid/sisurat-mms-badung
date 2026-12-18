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
                   class="font-mono text-xl sm:text-2xl font-bold break-all {{ $surat->status === 'dibatalkan' ? 'line-through text-slate-400' : 'text-[#173F33]' }}">
                    {{ $surat->nomor_surat }}
                </p>

                <button type="button" onclick="salinNomorSurat(this)"
                        class="min-h-[44px] px-4 py-2 rounded-lg bg-[#173F33] hover:bg-[#123329] text-white text-sm font-medium shrink-0 transition cursor-pointer">
                    Salin Nomor
                </button>
            </div>

            @if ($surat->status === 'menunggu_unggahan')
                <p class="mt-3 text-xs text-amber-800">
                    Setelah surat selesai dicetak dan ditandatangani, unggah foto atau PDF dokumennya di bawah ini agar status berubah menjadi <strong>Terarsip</strong>.
                </p>
            @endif

            @if ($surat->status === 'dibatalkan')
                <div class="mt-4 rounded-lg border border-red-200 bg-red-50 p-3.5 text-sm text-red-900">
                    <p class="font-semibold">Surat ini telah dibatalkan</p>
                    <p class="text-xs text-red-800 mt-1">
                        Oleh {{ $surat->pembatal?->nama ?? '-' }} pada {{ $surat->dibatalkan_pada?->translatedFormat('d M Y H:i') }} WITA
                    </p>
                    <p class="mt-2 text-sm">Alasan: {{ $surat->alasan_batal }}</p>
                </div>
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
                @if ($surat->diarsipkan_pada)
                    <div>
                        <dt class="text-xs text-slate-500">Diarsipkan Pada</dt>
                        <dd class="mt-0.5 font-medium text-slate-900">
                            {{ $surat->diarsipkan_pada->translatedFormat('d M Y H:i') }} WITA
                        </dd>
                    </div>
                @endif
                @if ($surat->keterangan)
                    <div class="sm:col-span-2">
                        <dt class="text-xs text-slate-500">Keterangan</dt>
                        <dd class="mt-0.5 text-slate-800 whitespace-pre-line">{{ $surat->keterangan }}</dd>
                    </div>
                @endif
            </dl>
        </div>

        {{-- Area Unggah / Daftar Berkas --}}
        <div class="bg-white rounded-xl border border-slate-200 p-5 sm:p-6 space-y-4">
            <h2 class="text-sm font-semibold text-slate-900">Berkas Arsip Surat</h2>

            @if ($errors->has('berkas') || $errors->has('berkas.*'))
                <div role="alert" class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->get('berkas') as $msg)
                            <li>{{ $msg }}</li>
                        @endforeach
                        @foreach ($errors->get('berkas.*') as $msgs)
                            @foreach ($msgs as $msg)
                                <li>{{ $msg }}</li>
                            @endforeach
                        @endforeach
                    </ul>
                </div>
            @endif

            @if ($surat->berkas->isNotEmpty())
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
            @elseif ($surat->status === 'menunggu_unggahan')
                @can('unggah', $surat)
                    <form id="form-unggah-berkas" method="POST"
                          action="{{ route('berkas.surat-keluar.store', $surat) }}"
                          enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <input id="input-berkas" type="file" name="berkas[]" multiple
                               accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png" class="hidden">
                        <input id="input-kamera" type="file" accept="image/*" capture="environment" class="hidden">

                        <p class="text-xs text-slate-600">
                            Format yang diterima: <strong>PDF, JPG/JPEG, atau PNG</strong>. Maksimal <strong>5 berkas</strong>, masing-masing maksimal <strong>5 MB</strong>.
                        </p>

                        <div class="flex flex-wrap gap-2.5">
                            <button type="button" onclick="document.getElementById('input-berkas').click()"
                                    class="min-h-[44px] px-4 py-2 rounded-lg border border-[#173F33] text-[#173F33] hover:bg-emerald-50 text-sm font-medium cursor-pointer">
                                Pilih Berkas
                            </button>
                            <button type="button" onclick="document.getElementById('input-kamera').click()"
                                    class="min-h-[44px] px-4 py-2 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-50 text-sm font-medium cursor-pointer">
                                Ambil Foto (Kamera HP)
                            </button>
                        </div>

                        <ul id="daftar-berkas-terpilih" class="hidden divide-y divide-slate-100 border border-slate-200 rounded-lg text-sm"></ul>

                        <div id="aksi-simpan-berkas" class="hidden pt-1">
                            <button type="button" onclick="bukaKonfirmasiUnggah()"
                                    class="min-h-[44px] px-5 py-2.5 rounded-lg bg-[#173F33] hover:bg-[#123329] text-white text-sm font-medium cursor-pointer">
                                Simpan &amp; Arsipkan Berkas
                            </button>
                        </div>
                    </form>
                @else
                    <p class="text-sm text-slate-500">
                        Menunggu unggahan dokumen dari pengaju nomor ({{ $surat->pengaju?->nama ?? '-' }}) atau Administrator.
                    </p>
                @endcan
            @else
                <p class="text-sm text-slate-500">Tidak ada berkas yang diunggah pada surat ini.</p>
            @endif
        </div>

        {{-- Aksi Bawah & Pembatalan (Khusus Administrator) --}}
        <div class="flex flex-wrap items-center justify-between gap-3">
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

            @can('batalkan', $surat)
                <button type="button" onclick="document.getElementById('modal-batalkan-surat').classList.remove('hidden')"
                        class="min-h-[44px] px-4 py-2.5 rounded-lg border border-red-200 bg-red-50 hover:bg-red-100 text-red-700 text-sm font-medium cursor-pointer">
                    Batalkan Surat
                </button>
            @endcan
        </div>
    </div>

    {{-- Modal Konfirmasi Unggah Berkas --}}
    <div id="modal-konfirmasi-unggah" class="hidden fixed inset-0 z-50 bg-slate-900/50 flex items-center justify-center p-4"
         onclick="if(event.target === this) this.classList.add('hidden')">
        <div class="bg-white rounded-xl max-w-md w-full p-6 shadow-lg space-y-4">
            <h2 class="text-lg font-semibold text-slate-900">Konfirmasi Pengarsipan</h2>
            <p class="text-sm text-slate-600">
                Anda akan mengunggah <strong id="jumlah-berkas-konfirmasi">0</strong> berkas untuk nomor surat <strong>{{ $surat->nomor_surat }}</strong>.
            </p>
            <div class="rounded-lg border border-amber-200 bg-amber-50 px-3.5 py-2.5 text-xs text-amber-900">
                <strong>Perhatian:</strong> Setelah disimpan, berkas <strong>tidak dapat ditambah, diganti, atau dihapus</strong> oleh siapa pun.
            </div>
            <div class="flex items-center justify-end gap-2 pt-1">
                <button type="button" onclick="document.getElementById('modal-konfirmasi-unggah').classList.add('hidden')"
                        class="min-h-[44px] px-4 py-2 rounded-lg border border-slate-300 text-sm font-medium text-slate-700 cursor-pointer">
                    Batal
                </button>
                <button id="btn-kirim-unggah" type="button" onclick="kirimUnggahBerkas()"
                        class="min-h-[44px] px-4 py-2 rounded-lg bg-[#173F33] hover:bg-[#123329] text-sm font-medium text-white cursor-pointer disabled:opacity-60">
                    Ya, Simpan Arsip
                </button>
            </div>
        </div>
    </div>

    {{-- Modal Pembatalan Surat (Khusus Admin) --}}
    @can('batalkan', $surat)
        <div id="modal-batalkan-surat" class="{{ $errors->has('alasan_batal') ? '' : 'hidden' }} fixed inset-0 z-50 bg-slate-900/50 flex items-center justify-center p-4"
             onclick="if(event.target === this) this.classList.add('hidden')">
            <div class="bg-white rounded-xl max-w-md w-full p-6 shadow-lg space-y-4">
                <h2 class="text-lg font-semibold text-slate-900">Batalkan Surat Keluar</h2>
                <p class="text-sm text-slate-600">
                    Pembatalan bersifat final. Data surat dan nomor <strong>{{ $surat->nomor_surat }}</strong> tetap tercatat di arsip dan tidak akan dipakai ulang.
                </p>

                <form method="POST" action="{{ route('surat-keluar.batal', $surat) }}" class="space-y-4">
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
                        <button type="button" onclick="document.getElementById('modal-batalkan-surat').classList.add('hidden')"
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

    const inputBerkas = document.getElementById('input-berkas');
    const inputKamera = document.getElementById('input-kamera');
    const daftarEl = document.getElementById('daftar-berkas-terpilih');
    const aksiSimpanEl = document.getElementById('aksi-simpan-berkas');
    let kumpulanBerkas = new DataTransfer();

    function tambahBerkas(fileList) {
        for (const file of fileList) {
            if (kumpulanBerkas.files.length >= 5) {
                alert('Maksimal 5 berkas per surat.');
                break;
            }
            kumpulanBerkas.items.add(file);
        }
        sinkronkanBerkas();
    }

    function hapusBerkas(index) {
        const baru = new DataTransfer();
        Array.from(kumpulanBerkas.files).forEach((file, i) => {
            if (i !== index) baru.items.add(file);
        });
        kumpulanBerkas = baru;
        sinkronkanBerkas();
    }

    function sinkronkanBerkas() {
        if (!inputBerkas) return;
        inputBerkas.files = kumpulanBerkas.files;
        daftarEl.innerHTML = '';

        if (kumpulanBerkas.files.length === 0) {
            daftarEl.classList.add('hidden');
            aksiSimpanEl.classList.add('hidden');
            return;
        }

        Array.from(kumpulanBerkas.files).forEach((file, idx) => {
            const li = document.createElement('li');
            li.className = 'px-3.5 py-2.5 flex items-center justify-between gap-3';
            const ukuranMB = (file.size / (1024 * 1024)).toFixed(2);
            li.innerHTML = `<span class="truncate text-slate-800">${file.name} <span class="text-xs text-slate-500">(${ukuranMB} MB)</span></span>
                <button type="button" class="text-xs text-red-600 hover:underline shrink-0 cursor-pointer" onclick="hapusBerkas(${idx})">Hapus</button>`;
            daftarEl.appendChild(li);
        });

        daftarEl.classList.remove('hidden');
        aksiSimpanEl.classList.remove('hidden');
    }

    inputBerkas?.addEventListener('change', (e) => tambahBerkas(e.target.files));
    inputKamera?.addEventListener('change', (e) => {
        tambahBerkas(e.target.files);
        e.target.value = '';
    });

    function bukaKonfirmasiUnggah() {
        document.getElementById('jumlah-berkas-konfirmasi').textContent = kumpulanBerkas.files.length;
        document.getElementById('modal-konfirmasi-unggah').classList.remove('hidden');
    }

    function kirimUnggahBerkas() {
        const btn = document.getElementById('btn-kirim-unggah');
        btn.disabled = true;
        btn.textContent = 'Mengunggah...';
        document.getElementById('form-unggah-berkas').submit();
    }
</script>
@endpush