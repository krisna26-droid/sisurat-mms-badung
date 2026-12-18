@extends('layouts.app')

@section('title', 'Ajukan Nomor Surat')
@section('page_title', 'Ajukan Nomor Surat Keluar')

@section('content')
    <div class="max-w-2xl bg-white rounded-xl border border-slate-200 p-5 sm:p-6">
        <div class="mb-5 rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-900 flex items-center justify-between gap-2">
            <span>Tanggal surat diisi otomatis sesuai hari ini:</span>
            <strong class="shrink-0">{{ $tanggalHariIni }} (WITA)</strong>
        </div>

        <form id="form-ajukan-nomor" method="POST" action="{{ route('surat-keluar.store') }}" class="space-y-5">
            @csrf
            <input type="hidden" name="token_pengajuan" value="{{ old('token_pengajuan', $tokenPengajuan) }}">

            {{-- Kategori: Internal / Eksternal --}}
            <div>
                <span class="block text-sm font-medium text-slate-700 mb-2">
                    Kategori Surat <span class="text-red-600">*</span>
                </span>
                <div class="grid grid-cols-2 gap-3">
                    <label class="cursor-pointer">
                        <input type="radio" name="kategori" value="internal" class="peer sr-only" required
                               @checked(old('kategori', 'internal') === 'internal')>
                        <div class="min-h-[44px] flex items-center justify-center rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-medium text-slate-700 peer-checked:border-[#173F33] peer-checked:bg-[#173F33] peer-checked:text-white transition">
                            Internal
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="kategori" value="eksternal" class="peer sr-only" required
                               @checked(old('kategori') === 'eksternal')>
                        <div class="min-h-[44px] flex items-center justify-center rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-medium text-slate-700 peer-checked:border-[#173F33] peer-checked:bg-[#173F33] peer-checked:text-white transition">
                            Eksternal
                        </div>
                    </label>
                </div>
                @error('kategori')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Jenis Surat --}}
            <div>
                <label for="jenis_surat_id" class="block text-sm font-medium text-slate-700 mb-1">
                    Jenis Surat <span class="text-red-600">*</span>
                </label>
                <select id="jenis_surat_id" name="jenis_surat_id" required
                        class="w-full rounded-lg border {{ $errors->has('jenis_surat_id') ? 'border-red-400' : 'border-slate-300' }} bg-white px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#173F33]/30 focus:border-[#173F33]">
                    <option value="">-- Pilih Jenis Surat --</option>
                    @foreach ($jenisSuratList as $jenis)
                        <option value="{{ $jenis->id }}" data-label="{{ $jenis->nama }} ({{ $jenis->kode }})"
                                @selected((int) old('jenis_surat_id') === $jenis->id)>
                            {{ $jenis->nama }} ({{ $jenis->kode }})
                        </option>
                    @endforeach
                </select>
                @error('jenis_surat_id')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Perihal --}}
            <div>
                <label for="perihal" class="block text-sm font-medium text-slate-700 mb-1">
                    Perihal <span class="text-red-600">*</span>
                </label>
                <input id="perihal" name="perihal" type="text" value="{{ old('perihal') }}"
                       required minlength="5" maxlength="255" placeholder="Contoh: Undangan Rapat Koordinasi Subak"
                       class="w-full rounded-lg border {{ $errors->has('perihal') ? 'border-red-400' : 'border-slate-300' }} px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#173F33]/30 focus:border-[#173F33]">
                @error('perihal')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tujuan Surat --}}
            <div>
                <label for="tujuan" class="block text-sm font-medium text-slate-700 mb-1">
                    Tujuan Surat <span class="text-red-600">*</span>
                </label>
                <input id="tujuan" name="tujuan" type="text" value="{{ old('tujuan') }}"
                       required minlength="3" maxlength="255" placeholder="Contoh: Pekaseh Subak se-Kabupaten Badung"
                       class="w-full rounded-lg border {{ $errors->has('tujuan') ? 'border-red-400' : 'border-slate-300' }} px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#173F33]/30 focus:border-[#173F33]">
                @error('tujuan')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Keterangan Opsional --}}
            <div>
                <label for="keterangan" class="block text-sm font-medium text-slate-700 mb-1">
                    Keterangan <span class="text-slate-400 font-normal">(opsional)</span>
                </label>
                <textarea id="keterangan" name="keterangan" rows="3" maxlength="1000"
                          placeholder="Catatan tambahan bila diperlukan..."
                          class="w-full rounded-lg border {{ $errors->has('keterangan') ? 'border-red-400' : 'border-slate-300' }} px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#173F33]/30 focus:border-[#173F33]">{{ old('keterangan') }}</textarea>
                @error('keterangan')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-2 flex flex-wrap items-center gap-3">
                <button type="button" onclick="bukaKonfirmasiAjukan()"
                        class="min-h-[44px] px-5 py-2.5 rounded-lg bg-[#173F33] hover:bg-[#123329] text-white text-sm font-medium transition cursor-pointer">
                    Ajukan Nomor
                </button>
                <a href="{{ route('dashboard') }}"
                   class="min-h-[44px] inline-flex items-center px-4 py-2.5 rounded-lg border border-slate-300 text-slate-700 text-sm font-medium hover:bg-slate-50 transition">
                    Batal
                </a>
            </div>
        </form>
    </div>

    {{-- Modal Konfirmasi Pengajuan --}}
    <div id="modal-konfirmasi-nomor" class="hidden fixed inset-0 z-50 bg-slate-900/50 flex items-center justify-center p-4"
         onclick="if(event.target === this) tutupKonfirmasiAjukan()">
        <div class="bg-white rounded-xl max-w-md w-full p-6 shadow-lg space-y-4">
            <h2 class="text-lg font-semibold text-slate-900">Konfirmasi Pengajuan Nomor</h2>

            <div class="rounded-lg bg-slate-50 border border-slate-200 p-4 text-sm space-y-2">
                <div class="flex justify-between gap-3">
                    <span class="text-slate-500">Kategori</span>
                    <span id="ringkas-kategori" class="font-medium text-slate-900 capitalize"></span>
                </div>
                <div class="flex justify-between gap-3">
                    <span class="text-slate-500">Jenis Surat</span>
                    <span id="ringkas-jenis" class="font-medium text-slate-900 text-right"></span>
                </div>
                <div class="flex justify-between gap-3">
                    <span class="text-slate-500">Perihal</span>
                    <span id="ringkas-perihal" class="font-medium text-slate-900 text-right"></span>
                </div>
                <div class="flex justify-between gap-3">
                    <span class="text-slate-500">Tujuan</span>
                    <span id="ringkas-tujuan" class="font-medium text-slate-900 text-right"></span>
                </div>
                <div class="flex justify-between gap-3">
                    <span class="text-slate-500">Tanggal Surat</span>
                    <span class="font-medium text-slate-900">{{ $tanggalHariIni }}</span>
                </div>
            </div>

            <div class="rounded-lg border border-amber-200 bg-amber-50 px-3.5 py-2.5 text-xs text-amber-900">
                <strong>Perhatian:</strong> Nomor dan data surat yang sudah diterbitkan <strong>tidak dapat diubah atau dihapus</strong>. Pastikan isian sudah benar sebelum melanjutkan.
            </div>

            <div class="flex items-center justify-end gap-2 pt-1">
                <button type="button" onclick="tutupKonfirmasiAjukan()"
                        class="min-h-[44px] px-4 py-2 rounded-lg border border-slate-300 text-sm font-medium text-slate-700 hover:bg-slate-50 cursor-pointer">
                    Periksa Lagi
                </button>
                <button id="btn-submit-nomor" type="button" onclick="kirimPengajuanNomor()"
                        class="min-h-[44px] px-4 py-2 rounded-lg bg-[#173F33] hover:bg-[#123329] text-sm font-medium text-white cursor-pointer disabled:opacity-60">
                    Ya, Terbitkan Nomor
                </button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function bukaKonfirmasiAjukan() {
        const form = document.getElementById('form-ajukan-nomor');
        if (!form.reportValidity()) {
            return;
        }

        const kategori = form.querySelector('input[name="kategori"]:checked')?.value || '-';
        const jenisSelect = document.getElementById('jenis_surat_id');
        const jenisText = jenisSelect.options[jenisSelect.selectedIndex]?.text || '-';

        document.getElementById('ringkas-kategori').textContent = kategori;
        document.getElementById('ringkas-jenis').textContent = jenisText;
        document.getElementById('ringkas-perihal').textContent = document.getElementById('perihal').value.trim();
        document.getElementById('ringkas-tujuan').textContent = document.getElementById('tujuan').value.trim();

        document.getElementById('modal-konfirmasi-nomor').classList.remove('hidden');
    }

    function tutupKonfirmasiAjukan() {
        document.getElementById('modal-konfirmasi-nomor').classList.add('hidden');
    }

    function kirimPengajuanNomor() {
        const btn = document.getElementById('btn-submit-nomor');
        btn.disabled = true;
        btn.textContent = 'Menerbitkan...';
        document.getElementById('form-ajukan-nomor').submit();
    }
</script>
@endpush