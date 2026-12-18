@extends('layouts.app')

@section('title', 'Catat Surat Masuk')
@section('page_title', 'Catat Surat Masuk')

@section('content')
    <div class="max-w-3xl bg-white rounded-xl border border-slate-200 p-5 sm:p-6">
        <form id="form-surat-masuk" method="POST" action="{{ route('surat-masuk.store') }}"
              enctype="multipart/form-data" class="space-y-5">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="nomor_surat_asal" class="block text-sm font-medium text-slate-700 mb-1">
                        Nomor Surat Asal <span class="text-red-600">*</span>
                    </label>
                    <input id="nomor_surat_asal" name="nomor_surat_asal" type="text" value="{{ old('nomor_surat_asal') }}"
                           required maxlength="100" placeholder="Contoh: 005/123/Disbud/2026"
                           class="w-full rounded-lg border {{ $errors->has('nomor_surat_asal') ? 'border-red-400' : 'border-slate-300' }} px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#173F33]/30 focus:border-[#173F33]">
                    @error('nomor_surat_asal')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="pengirim" class="block text-sm font-medium text-slate-700 mb-1">
                        Pengirim (Surat Dari) <span class="text-red-600">*</span>
                    </label>
                    <input id="pengirim" name="pengirim" type="text" value="{{ old('pengirim') }}"
                           required minlength="3" maxlength="255" placeholder="Contoh: Dinas Kebudayaan Kabupaten Badung"
                           class="w-full rounded-lg border {{ $errors->has('pengirim') ? 'border-red-400' : 'border-slate-300' }} px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#173F33]/30 focus:border-[#173F33]">
                    @error('pengirim')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="tanggal_surat" class="block text-sm font-medium text-slate-700 mb-1">
                        Tanggal Surat <span class="text-red-600">*</span>
                    </label>
                    <input id="tanggal_surat" name="tanggal_surat" type="date"
                           value="{{ old('tanggal_surat', $hariIni) }}" max="{{ $hariIni }}" required
                           class="w-full rounded-lg border {{ $errors->has('tanggal_surat') ? 'border-red-400' : 'border-slate-300' }} px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#173F33]/30 focus:border-[#173F33]">
                    @error('tanggal_surat')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="tanggal_diterima" class="block text-sm font-medium text-slate-700 mb-1">
                        Tanggal Diterima <span class="text-red-600">*</span>
                    </label>
                    <input id="tanggal_diterima" name="tanggal_diterima" type="date"
                           value="{{ old('tanggal_diterima', $hariIni) }}" max="{{ $hariIni }}" required
                           class="w-full rounded-lg border {{ $errors->has('tanggal_diterima') ? 'border-red-400' : 'border-slate-300' }} px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#173F33]/30 focus:border-[#173F33]">
                    @error('tanggal_diterima')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <span class="block text-sm font-medium text-slate-700 mb-1.5">
                        Kategori <span class="text-red-600">*</span>
                    </span>
                    <div class="grid grid-cols-2 gap-2.5">
                        <label class="cursor-pointer">
                            <input type="radio" name="kategori" value="internal" class="peer sr-only" required
                                   @checked(old('kategori', 'eksternal') === 'internal')>
                            <div class="min-h-[42px] flex items-center justify-center rounded-lg border border-slate-300 px-3 py-2 text-sm font-medium text-slate-700 peer-checked:border-[#173F33] peer-checked:bg-[#173F33] peer-checked:text-white transition">
                                Internal
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="kategori" value="eksternal" class="peer sr-only" required
                                   @checked(old('kategori', 'eksternal') === 'eksternal')>
                            <div class="min-h-[42px] flex items-center justify-center rounded-lg border border-slate-300 px-3 py-2 text-sm font-medium text-slate-700 peer-checked:border-[#173F33] peer-checked:bg-[#173F33] peer-checked:text-white transition">
                                Eksternal
                            </div>
                        </label>
                    </div>
                    @error('kategori')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="jenis_surat_id" class="block text-sm font-medium text-slate-700 mb-1">
                        Jenis Surat <span class="text-slate-400 font-normal">(opsional)</span>
                    </label>
                    <select id="jenis_surat_id" name="jenis_surat_id"
                            class="w-full rounded-lg border {{ $errors->has('jenis_surat_id') ? 'border-red-400' : 'border-slate-300' }} bg-white px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#173F33]/30 focus:border-[#173F33]">
                        <option value="">-- Tanpa Jenis Khusus --</option>
                        @foreach ($jenisSuratList as $jenis)
                            <option value="{{ $jenis->id }}" @selected((int) old('jenis_surat_id') === $jenis->id)>
                                {{ $jenis->nama }} ({{ $jenis->kode }})
                            </option>
                        @endforeach
                    </select>
                    @error('jenis_surat_id')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="perihal" class="block text-sm font-medium text-slate-700 mb-1">
                    Perihal <span class="text-red-600">*</span>
                </label>
                <input id="perihal" name="perihal" type="text" value="{{ old('perihal') }}"
                       required minlength="5" maxlength="255" placeholder="Contoh: Pemberitahuan Jadwal Rapat Koordinasi"
                       class="w-full rounded-lg border {{ $errors->has('perihal') ? 'border-red-400' : 'border-slate-300' }} px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#173F33]/30 focus:border-[#173F33]">
                @error('perihal')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="keterangan" class="block text-sm font-medium text-slate-700 mb-1">
                    Keterangan <span class="text-slate-400 font-normal">(opsional)</span>
                </label>
                <textarea id="keterangan" name="keterangan" rows="2" maxlength="1000"
                          placeholder="Catatan tambahan bila diperlukan..."
                          class="w-full rounded-lg border {{ $errors->has('keterangan') ? 'border-red-400' : 'border-slate-300' }} px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#173F33]/30 focus:border-[#173F33]">{{ old('keterangan') }}</textarea>
                @error('keterangan')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Area Unggah Berkas Wajib --}}
            <div class="pt-2 border-t border-slate-100 space-y-3">
                <div>
                    <span class="block text-sm font-medium text-slate-700">
                        Unggah Dokumen / Foto Surat <span class="text-red-600">*</span>
                    </span>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Wajib 1–5 berkas (PDF, JPG/JPEG, atau PNG), maksimal 5 MB per berkas.
                    </p>
                </div>

                @if ($errors->has('berkas') || $errors->has('berkas.*'))
                    <div role="alert" class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-800">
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

                <input id="input-berkas-masuk" type="file" name="berkas[]" multiple
                       accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png" class="hidden">
                <input id="input-kamera-masuk" type="file" accept="image/*" capture="environment" class="hidden">

                <div class="flex flex-wrap gap-2.5">
                    <button type="button" onclick="document.getElementById('input-berkas-masuk').click()"
                            class="min-h-[44px] px-4 py-2 rounded-lg border border-[#173F33] text-[#173F33] hover:bg-emerald-50 text-sm font-medium cursor-pointer">
                        Pilih Berkas
                    </button>
                    <button type="button" onclick="document.getElementById('input-kamera-masuk').click()"
                            class="min-h-[44px] px-4 py-2 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-50 text-sm font-medium cursor-pointer">
                        Ambil Foto (Kamera HP)
                    </button>
                </div>

                <ul id="daftar-berkas-masuk" class="hidden divide-y divide-slate-100 border border-slate-200 rounded-lg text-sm"></ul>
                <p id="galat-berkas-kosong" class="hidden text-xs text-red-600">Pilih minimal 1 berkas surat masuk sebelum menyimpan.</p>
            </div>

            <div class="pt-2 flex flex-wrap items-center gap-3">
                <button type="button" onclick="bukaKonfirmasiMasuk()"
                        class="min-h-[44px] px-5 py-2.5 rounded-lg bg-[#173F33] hover:bg-[#123329] text-white text-sm font-medium transition cursor-pointer">
                    Simpan &amp; Arsipkan
                </button>
                <a href="{{ route('dashboard') }}"
                   class="min-h-[44px] inline-flex items-center px-4 py-2.5 rounded-lg border border-slate-300 text-slate-700 text-sm font-medium hover:bg-slate-50 transition">
                    Batal
                </a>
            </div>
        </form>
    </div>

    {{-- Modal Konfirmasi Simpan Surat Masuk --}}
    <div id="modal-konfirmasi-masuk" class="hidden fixed inset-0 z-50 bg-slate-900/50 flex items-center justify-center p-4"
         onclick="if(event.target === this) this.classList.add('hidden')">
        <div class="bg-white rounded-xl max-w-md w-full p-6 shadow-lg space-y-4">
            <h2 class="text-lg font-semibold text-slate-900">Konfirmasi Pencatatan Surat Masuk</h2>

            <div id="peringatan-duplikat-box" class="hidden rounded-lg border border-red-200 bg-red-50 px-3.5 py-2.5 text-xs text-red-800">
                <strong>Peringatan Kemungkinan Duplikat:</strong> Surat masuk dengan nomor surat asal dan pengirim yang sama sudah pernah dicatat sebelumnya. Pastikan surat ini bukan duplikat sebelum melanjutkan.
            </div>

            <div class="rounded-lg bg-slate-50 border border-slate-200 p-4 text-sm space-y-2">
                <div class="flex justify-between gap-3">
                    <span class="text-slate-500">Nomor Asal</span>
                    <span id="ringkas-m-nomor" class="font-medium text-slate-900 text-right"></span>
                </div>
                <div class="flex justify-between gap-3">
                    <span class="text-slate-500">Pengirim</span>
                    <span id="ringkas-m-pengirim" class="font-medium text-slate-900 text-right"></span>
                </div>
                <div class="flex justify-between gap-3">
                    <span class="text-slate-500">Perihal</span>
                    <span id="ringkas-m-perihal" class="font-medium text-slate-900 text-right"></span>
                </div>
                <div class="flex justify-between gap-3">
                    <span class="text-slate-500">Jumlah Berkas</span>
                    <span id="ringkas-m-berkas" class="font-medium text-slate-900"></span>
                </div>
            </div>

            <div class="rounded-lg border border-amber-200 bg-amber-50 px-3.5 py-2.5 text-xs text-amber-900">
                <strong>Perhatian:</strong> Data dan berkas surat masuk yang sudah disimpan <strong>tidak dapat diubah atau dihapus</strong>.
            </div>

            <div class="flex items-center justify-end gap-2 pt-1">
                <button type="button" onclick="document.getElementById('modal-konfirmasi-masuk').classList.add('hidden')"
                        class="min-h-[44px] px-4 py-2 rounded-lg border border-slate-300 text-sm font-medium text-slate-700 cursor-pointer">
                    Periksa Lagi
                </button>
                <button id="btn-submit-masuk" type="button" onclick="kirimSuratMasuk()"
                        class="min-h-[44px] px-4 py-2 rounded-lg bg-[#173F33] hover:bg-[#123329] text-sm font-medium text-white cursor-pointer disabled:opacity-60">
                    Ya, Simpan Arsip
                </button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const inputBerkas = document.getElementById('input-berkas-masuk');
    const inputKamera = document.getElementById('input-kamera-masuk');
    const daftarEl = document.getElementById('daftar-berkas-masuk');
    const galatBerkas = document.getElementById('galat-berkas-kosong');
    let kumpulanBerkas = new DataTransfer();

    function tambahBerkasMasuk(fileList) {
        for (const file of fileList) {
            if (kumpulanBerkas.files.length >= 5) {
                alert('Maksimal 5 berkas per surat.');
                break;
            }
            kumpulanBerkas.items.add(file);
        }
        sinkronkanBerkasMasuk();
    }

    function hapusBerkasMasuk(index) {
        const baru = new DataTransfer();
        Array.from(kumpulanBerkas.files).forEach((file, i) => {
            if (i !== index) baru.items.add(file);
        });
        kumpulanBerkas = baru;
        sinkronkanBerkasMasuk();
    }

    function sinkronkanBerkasMasuk() {
        inputBerkas.files = kumpulanBerkas.files;
        daftarEl.innerHTML = '';

        if (kumpulanBerkas.files.length === 0) {
            daftarEl.classList.add('hidden');
            return;
        }

        galatBerkas.classList.add('hidden');
        Array.from(kumpulanBerkas.files).forEach((file, idx) => {
            const li = document.createElement('li');
            li.className = 'px-3.5 py-2.5 flex items-center justify-between gap-3';
            const ukuranMB = (file.size / (1024 * 1024)).toFixed(2);
            li.innerHTML = `<span class="truncate text-slate-800">${file.name} <span class="text-xs text-slate-500">(${ukuranMB} MB)</span></span>
                <button type="button" class="text-xs text-red-600 hover:underline shrink-0 cursor-pointer" onclick="hapusBerkasMasuk(${idx})">Hapus</button>`;
            daftarEl.appendChild(li);
        });
        daftarEl.classList.remove('hidden');
    }

    inputBerkas.addEventListener('change', (e) => tambahBerkasMasuk(e.target.files));
    inputKamera.addEventListener('change', (e) => {
        tambahBerkasMasuk(e.target.files);
        e.target.value = '';
    });

    async function bukaKonfirmasiMasuk() {
        const form = document.getElementById('form-surat-masuk');
        if (!form.reportValidity()) {
            return;
        }

        if (kumpulanBerkas.files.length === 0) {
            galatBerkas.classList.remove('hidden');
            return;
        }

        const nomor = document.getElementById('nomor_surat_asal').value.trim();
        const pengirim = document.getElementById('pengirim').value.trim();
        const perihal = document.getElementById('perihal').value.trim();

        document.getElementById('ringkas-m-nomor').textContent = nomor;
        document.getElementById('ringkas-m-pengirim').textContent = pengirim;
        document.getElementById('ringkas-m-perihal').textContent = perihal;
        document.getElementById('ringkas-m-berkas').textContent = kumpulanBerkas.files.length + ' berkas';

        const boxDuplikat = document.getElementById('peringatan-duplikat-box');
        boxDuplikat.classList.add('hidden');

        try {
            const url = new URL("{{ route('surat-masuk.cek-duplikat') }}");
            url.searchParams.set('nomor_surat_asal', nomor);
            url.searchParams.set('pengirim', pengirim);
            const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
            if (res.ok) {
                const data = await res.json();
                if (data.duplikat) {
                    boxDuplikat.classList.remove('hidden');
                }
            }
        } catch (_) {}

        document.getElementById('modal-konfirmasi-masuk').classList.remove('hidden');
    }

    function kirimSuratMasuk() {
        const btn = document.getElementById('btn-submit-masuk');
        btn.disabled = true;
        btn.textContent = 'Menyimpan...';
        document.getElementById('form-surat-masuk').submit();
    }
</script>
@endpush