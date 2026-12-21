@extends('layouts.app')

@section('title', 'Ajukan Nomor Surat')

@section('content')
    <x-page-header title="Ajukan Nomor Surat Keluar"
                   description="Nomor terbit langsung setelah pengajuan dikonfirmasi, tanpa alur persetujuan." />

    <div class="grid gap-6 lg:grid-cols-3 [&>*]:min-w-0">
        <form id="form-ajukan-nomor" method="POST" action="{{ route('surat-keluar.store') }}" class="card card-body space-y-5 lg:col-span-2">
            @csrf
            <input type="hidden" name="token_pengajuan" value="{{ old('token_pengajuan', $tokenPengajuan) }}">

            @error('token_pengajuan')
                <div class="alert alert-danger" role="alert"><x-icon name="alert-circle" /><p>{{ $message }}</p></div>
            @enderror

            <fieldset>
                <legend class="field-label">Kategori surat <span class="required-mark">*</span></legend>
                <div class="segmented max-w-sm">
                    @foreach (['internal' => 'Internal', 'eksternal' => 'Eksternal'] as $nilai => $label)
                        <label>
                            <input type="radio" name="kategori" value="{{ $nilai }}" data-label="{{ $label }}" class="peer sr-only" required
                                   @checked(old('kategori', 'internal') === $nilai)>
                            <span class="segmented-option">{{ $label }}</span>
                        </label>
                    @endforeach
                </div>
                <x-field-error name="kategori" />
            </fieldset>

            <div>
                <label for="jenis_surat_id" class="field-label">Jenis surat <span class="required-mark">*</span></label>
                <select id="jenis_surat_id" name="jenis_surat_id" required class="field-input" data-format-preview="pratinjau-nomor"
                        @error('jenis_surat_id') aria-invalid="true" aria-describedby="jenis_surat_id-error" @enderror>
                    <option value="">Pilih jenis surat</option>
                    @foreach ($jenisSuratList as $jenis)
                        <option value="{{ $jenis->id }}" data-kode="{{ $jenis->kode }}" data-segmen="{{ $jenis->segmen_nomor }}" @selected((int) old('jenis_surat_id') === $jenis->id)>
                            {{ $jenis->nama }} ({{ $jenis->kode }})
                        </option>
                    @endforeach
                </select>
                <x-field-error name="jenis_surat_id" />
            </div>

            <div>
                <label for="perihal" class="field-label">Perihal <span class="required-mark">*</span></label>
                <input id="perihal" name="perihal" type="text" value="{{ old('perihal') }}" required minlength="5" maxlength="255"
                       placeholder="Contoh: Undangan Rapat Koordinasi Subak" class="field-input"
                       @error('perihal') aria-invalid="true" aria-describedby="perihal-error" @enderror>
                <x-field-error name="perihal" />
            </div>

            <div>
                <label for="tujuan" class="field-label">Tujuan surat <span class="required-mark">*</span></label>
                <input id="tujuan" name="tujuan" type="text" value="{{ old('tujuan') }}" required minlength="3" maxlength="255"
                       placeholder="Contoh: Pekaseh Subak se-Kabupaten Badung" class="field-input"
                       @error('tujuan') aria-invalid="true" aria-describedby="tujuan-error" @enderror>
                <x-field-error name="tujuan" />
            </div>

            <div class="max-w-xs">
                <label for="tanggal_surat" class="field-label">Tanggal surat <span class="required-mark">*</span></label>
                <input id="tanggal_surat" name="tanggal_surat" type="date" value="{{ old('tanggal_surat', $hariIni) }}" required
                       min="{{ $tanggalMin }}" max="{{ $tanggalMaks }}" class="field-input"
                       aria-describedby="tanggal_surat-hint" @error('tanggal_surat') aria-invalid="true" @enderror>
                <p id="tanggal_surat-hint" class="field-hint">Tanggal yang tertulis di surat. Boleh berbeda dari hari ini, asal masih di bulan {{ $bulanIni }}.</p>
                <x-field-error name="tanggal_surat" />
            </div>

            <div>
                <label for="keterangan" class="field-label">Keterangan <span class="optional-mark">(opsional)</span></label>
                <textarea id="keterangan" name="keterangan" rows="3" maxlength="1000" class="field-input"
                          placeholder="Catatan tambahan bila diperlukan"
                          @error('keterangan') aria-invalid="true" aria-describedby="keterangan-error" @enderror>{{ old('keterangan') }}</textarea>
                <x-field-error name="keterangan" />
            </div>

            <div class="flex flex-col-reverse gap-2 border-t border-slate-100 pt-5 sm:flex-row sm:justify-end">
                <a href="{{ route('dashboard') }}" class="btn btn-secondary">Batal</a>
                <button type="button" class="btn btn-primary" data-confirm-form="form-ajukan-nomor" data-confirm-modal="modal-konfirmasi-nomor">
                    Lanjutkan
                </button>
            </div>
        </form>

        <aside class="space-y-4">
            <div class="card p-5">
                <p class="text-xs font-medium text-slate-500">Format nomor</p>
                <p id="pratinjau-nomor" data-pola="{{ $contohFormat }}" class="nomor-surat mt-1.5 text-base font-semibold break-all text-brand-800">{{ str_replace(['{SEGMEN}', '{KODE}'], '', $contohFormat) }}</p>
                <p class="mt-2 text-xs text-slate-500"><span class="nomor-surat">##</span> diisi otomatis dengan nomor urut berikutnya saat pengajuan disimpan. Kode jenis hanya tertulis untuk Surat Keputusan, sama seperti di buku agenda.</p>
            </div>
            <div class="card space-y-3 p-5 text-sm text-slate-600">
                <p class="flex gap-2.5"><x-icon name="clock" class="mt-0.5 size-4 text-slate-400" /><span>Nomor diambil <strong class="font-medium text-slate-900">{{ $tanggalHariIni }}</strong> (WITA) dan tercatat otomatis. Bulan romawi pada nomor mengikuti tanggal ini.</span></p>
                <p class="flex gap-2.5"><x-icon name="alert-triangle" class="mt-0.5 size-4 text-amber-600" /><span>Nomor dan data surat yang sudah terbit <strong class="font-medium text-slate-900">tidak dapat diubah atau dihapus</strong>. Pembatalan hanya oleh Administrator.</span></p>
            </div>
        </aside>
    </div>

    <x-modal id="modal-konfirmasi-nomor" title="Terbitkan nomor surat?">
        <p class="text-sm text-slate-600">Periksa kembali data berikut. Setelah terbit, nomor dan data surat bersifat permanen.</p>
        <dl class="summary-list">
            <div class="summary-row"><dt>Kategori</dt><dd data-summary-for="kategori"></dd></div>
            <div class="summary-row"><dt>Jenis surat</dt><dd data-summary-for="jenis_surat_id"></dd></div>
            <div class="summary-row"><dt>Perihal</dt><dd data-summary-for="perihal"></dd></div>
            <div class="summary-row"><dt>Tujuan</dt><dd data-summary-for="tujuan"></dd></div>
            <div class="summary-row"><dt>Tanggal surat</dt><dd data-summary-for="tanggal_surat"></dd></div>
        </dl>
        <x-slot:actions>
            <button type="button" class="btn btn-secondary" data-modal-close>Periksa lagi</button>
            <button type="button" class="btn btn-primary" data-submit-form="form-ajukan-nomor" data-loading-text="Menerbitkan…">
                Ya, terbitkan nomor
            </button>
        </x-slot:actions>
    </x-modal>
@endsection
