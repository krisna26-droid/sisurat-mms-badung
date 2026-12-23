@extends('layouts.app')

@section('title', 'Catat Surat Masuk')

@section('kelompok', 'Surat')

@section('content')
    <x-page-header title="Catat Surat Masuk"
                   description="Data dan berkas disimpan bersamaan dan langsung berstatus Terarsip." />

    <form id="form-surat-masuk" method="POST" action="{{ route('surat-masuk.store') }}" enctype="multipart/form-data"
          class="panel max-w-4xl divide-y divide-line" data-require-files data-duplicate-url="{{ route('surat-masuk.cek-duplikat', [], false) }}">
        @csrf

        <fieldset class="panel-body grid gap-5 sm:grid-cols-2">
            <legend class="sr-only">Identitas surat</legend>

            <div>
                <label for="nomor_surat_asal" class="field-label">Nomor surat asal <span class="required-mark">*</span></label>
                <input id="nomor_surat_asal" name="nomor_surat_asal" type="text" value="{{ old('nomor_surat_asal') }}" required maxlength="100"
                       placeholder="Contoh: 005/123/Disbud/2026" class="field-input"
                       @error('nomor_surat_asal') aria-invalid="true" aria-describedby="nomor_surat_asal-error" @enderror>
                <x-field-error name="nomor_surat_asal" />
            </div>

            <div>
                <label for="pengirim" class="field-label">Pengirim <span class="required-mark">*</span></label>
                <input id="pengirim" name="pengirim" type="text" value="{{ old('pengirim') }}" required minlength="3" maxlength="255"
                       placeholder="Contoh: Dinas Kebudayaan Kabupaten Badung" class="field-input"
                       @error('pengirim') aria-invalid="true" aria-describedby="pengirim-error" @enderror>
                <x-field-error name="pengirim" />
            </div>

            <div>
                <label for="tanggal_surat" class="field-label">Tanggal surat <span class="required-mark">*</span></label>
                <input id="tanggal_surat" name="tanggal_surat" type="date" value="{{ old('tanggal_surat', $hariIni) }}" max="{{ $hariIni }}" required
                       class="field-input" @error('tanggal_surat') aria-invalid="true" aria-describedby="tanggal_surat-error" @enderror>
                <x-field-error name="tanggal_surat" />
            </div>

            <div>
                <label for="tanggal_diterima" class="field-label">Tanggal diterima <span class="required-mark">*</span></label>
                <input id="tanggal_diterima" name="tanggal_diterima" type="date" value="{{ old('tanggal_diterima', $hariIni) }}" max="{{ $hariIni }}" required
                       class="field-input" @error('tanggal_diterima') aria-invalid="true" aria-describedby="tanggal_diterima-error" @enderror>
                <x-field-error name="tanggal_diterima" />
            </div>

            <x-pilihan-kategori :terpilih="old('kategori', 'eksternal')" label="Kategori" />

            <div>
                <label for="jenis_surat_id" class="field-label">Jenis surat <span class="optional-mark">(opsional)</span></label>
                <select id="jenis_surat_id" name="jenis_surat_id" class="field-input"
                        @error('jenis_surat_id') aria-invalid="true" aria-describedby="jenis_surat_id-error" @enderror>
                    <option value="">Tanpa jenis khusus</option>
                    @foreach ($jenisSuratList as $jenis)
                        <option value="{{ $jenis->id }}" @selected((int) old('jenis_surat_id') === $jenis->id)>{{ $jenis->nama }} ({{ $jenis->kode }})</option>
                    @endforeach
                </select>
                <x-field-error name="jenis_surat_id" />
            </div>

            <div class="sm:col-span-2">
                <label for="perihal" class="field-label">Perihal <span class="required-mark">*</span></label>
                <input id="perihal" name="perihal" type="text" value="{{ old('perihal') }}" required minlength="5" maxlength="255"
                       placeholder="Contoh: Pemberitahuan Jadwal Rapat Koordinasi" class="field-input"
                       @error('perihal') aria-invalid="true" aria-describedby="perihal-error" @enderror>
                <x-field-error name="perihal" />
            </div>

            <div class="sm:col-span-2">
                <label for="keterangan" class="field-label">Keterangan <span class="optional-mark">(opsional)</span></label>
                <textarea id="keterangan" name="keterangan" rows="2" maxlength="1000" class="field-input"
                          placeholder="Catatan tambahan, mis. disposisi atau tindak lanjut"
                          @error('keterangan') aria-invalid="true" aria-describedby="keterangan-error" @enderror>{{ old('keterangan') }}</textarea>
                <x-field-error name="keterangan" />
            </div>
        </fieldset>

        <div class="panel-body space-y-3">
            <div>
                <p class="field-label mb-0">Dokumen surat <span class="required-mark">*</span></p>
                <p class="meta">Wajib minimal 1 berkas hasil pindai atau foto surat.</p>
            </div>

            <x-daftar-galat :pesan="collect($errors->get('berkas'))->merge(collect($errors->get('berkas.*'))->flatten())->unique()->all()" />

            @if ($errors->any() && ! $errors->has('berkas') && ! $errors->has('berkas.*'))
                <p class="alert alert-info"><x-icon name="info" /><span>Perbaiki isian yang ditandai, lalu pilih ulang berkasnya. Browser tidak menyimpan berkas setelah formulir dikirim.</span></p>
            @endif

            <x-file-picker id="pemilih-berkas-masuk" :max="$maksBerkas" :max-kb="$maksUkuranKb" />
        </div>

        <div class="flex flex-col-reverse gap-2 px-4 py-4 sm:flex-row sm:justify-end sm:px-5">
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">Batal</a>
            <button type="button" class="btn btn-primary" data-confirm-form="form-surat-masuk" data-confirm-modal="modal-konfirmasi-masuk">
                Lanjutkan
            </button>
        </div>
    </form>

    <x-modal id="modal-konfirmasi-masuk" title="Simpan surat masuk?">
        <div class="alert alert-warning" data-duplicate-warning hidden>
            <x-icon name="alert-triangle" />
            <div>
                <p class="font-semibold">Kemungkinan duplikat</p>
                <p class="mt-0.5">Surat dengan nomor asal dan pengirim yang sama sudah pernah dicatat. <span data-duplicate-info></span></p>
                <a href="#" target="_blank" rel="noopener" data-duplicate-link hidden class="mt-1 inline-block font-semibold underline underline-offset-2">Lihat surat yang sudah ada</a>
            </div>
        </div>
        <dl class="summary-list">
            <div class="summary-row"><dt>Nomor asal</dt><dd data-summary-for="nomor_surat_asal"></dd></div>
            <div class="summary-row"><dt>Pengirim</dt><dd data-summary-for="pengirim"></dd></div>
            <div class="summary-row"><dt>Diterima</dt><dd data-summary-for="tanggal_diterima"></dd></div>
            <div class="summary-row"><dt>Perihal</dt><dd data-summary-for="perihal"></dd></div>
            <div class="summary-row"><dt>Berkas</dt><dd data-summary-files></dd></div>
        </dl>
        <p class="meta">Data dan berkas surat masuk yang sudah disimpan tidak dapat diubah atau dihapus.</p>
        <x-slot:actions>
            <button type="button" class="btn btn-secondary" data-modal-close>Periksa lagi</button>
            <button type="button" class="btn btn-primary" data-submit-form="form-surat-masuk" data-loading-text="Menyimpan…">Ya, simpan arsip</button>
        </x-slot:actions>
    </x-modal>
@endsection
