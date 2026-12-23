@extends('layouts.app')

@section('title', 'Ajukan Nomor Surat')

@section('kelompok', 'Surat')

@section('content')
    <x-page-header title="Ajukan Nomor Surat Keluar"
                   description="Nomor terbit langsung setelah pengajuan dikonfirmasi, tanpa alur persetujuan." />

    <div class="grid items-start gap-8 lg:grid-cols-[minmax(0,1fr)_20rem]">
        <form id="form-ajukan-nomor" method="POST" action="{{ route('surat-keluar.store') }}" class="panel panel-body space-y-5">
            @csrf
            <input type="hidden" name="token_pengajuan" value="{{ old('token_pengajuan', $tokenPengajuan) }}">

            @error('token_pengajuan')
                <div class="alert alert-danger" role="alert"><x-icon name="alert-circle" /><p>{{ $message }}</p></div>
            @enderror

            <x-pilihan-kategori :terpilih="old('kategori', 'internal')" />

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

            <div class="form-actions">
                <a href="{{ route('dashboard') }}" class="btn btn-secondary">Batal</a>
                <button type="button" class="btn btn-primary" data-confirm-form="form-ajukan-nomor" data-confirm-modal="modal-konfirmasi-nomor">
                    Lanjutkan
                </button>
            </div>
        </form>

        <aside class="space-y-8">
            <section class="border-t-[3px] border-brand-500 pt-3" aria-labelledby="judul-format">
                <h2 id="judul-format" class="section-title">Nomor yang akan terbit</h2>
                <p id="pratinjau-nomor" data-pola="{{ $contohFormat }}" class="nomor-surat mt-2 text-2xl font-bold break-all text-ink">{{ str_replace(['{SEGMEN}', '{KODE}'], '', $contohFormat) }}</p>
                <p class="meta mt-2">Tanda ## diisi nomor urut berikutnya saat pengajuan disimpan. Kode jenis hanya tertulis untuk Surat Keputusan, sama seperti di buku agenda.</p>
                <p class="meta mt-2">Nomor diambil {{ $tanggalHariIni }} (WITA). Bulan romawi mengikuti tanggal ini.</p>
            </section>

            <section aria-labelledby="judul-alur">
                <h2 id="judul-alur" class="section-title">Setelah nomor terbit</h2>
                <ol class="mt-2 list-decimal space-y-1.5 pl-5 text-sm marker:font-semibold marker:text-ink">
                    <li>Cetak dan tandatangani surat dengan nomor tersebut.</li>
                    <li>Unggah pindaian atau foto surat agar statusnya menjadi Terarsip.</li>
                </ol>
            </section>

            <div class="alert alert-warning">
                <x-icon name="alert-triangle" />
                <p>Nomor dan data surat yang sudah terbit tidak dapat diubah atau dihapus. Pembatalan hanya oleh Administrator.</p>
            </div>
        </aside>
    </div>

    <x-modal id="modal-konfirmasi-nomor" title="Terbitkan nomor surat?">
        <p class="text-sm">Periksa kembali data berikut. Setelah terbit, nomor dan data surat bersifat permanen.</p>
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
