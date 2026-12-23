@props(['id', 'max' => 5, 'maxKb' => 5120, 'name' => 'berkas[]'])

{{--
    Pemilih berkas bersama (surat keluar & surat masuk): pilih dari perangkat atau kamera HP,
    validasi tipe/ukuran/jumlah di sisi klien, dan foto kamera > batas ukuran diperkecil otomatis.
    Validasi akhir tetap dilakukan server (UnggahBerkasRequest / StoreSuratMasukRequest).
--}}
<div data-file-picker data-max="{{ $max }}" data-max-kb="{{ $maxKb }}" id="{{ $id }}" {{ $attributes->merge(['class' => 'space-y-3']) }}>
    <input type="file" name="{{ $name }}" multiple data-file-input class="sr-only" tabindex="-1"
           accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png">
    <input type="file" accept="image/*" capture="environment" data-camera-input class="sr-only" tabindex="-1">

    <div class="flex flex-col gap-3 rounded-control border border-dashed border-line-strong bg-canvas p-4 data-aktif:border-brand-600 data-aktif:bg-brand-50 sm:flex-row sm:items-center sm:justify-between" data-drop-zone>
        <div class="text-sm">
            <p class="font-semibold text-ink">Pilih berkas atau ambil foto surat</p>
            <p class="meta">PDF, JPG, atau PNG. Maksimal {{ $max }} berkas, {{ intdiv($maxKb, 1024) }} MB per berkas.</p>
        </div>
        <div class="flex shrink-0 flex-wrap gap-2">
            <button type="button" class="btn btn-secondary btn-sm" data-pick-file>
                <x-icon name="paperclip" />Pilih Berkas
            </button>
            <button type="button" class="btn btn-secondary btn-sm" data-pick-camera>
                <x-icon name="camera" />Ambil Foto
            </button>
        </div>
    </div>

    <p class="field-error" data-file-error hidden role="alert"></p>

    <ul class="divide-y divide-line border-y border-line text-sm" data-file-list hidden></ul>

    <template data-file-item>
        <li class="flex items-center justify-between gap-3 py-2.5">
            <span class="flex min-w-0 items-center gap-3">
                <x-icon name="file-text" class="size-5 text-brand-600" data-ikon-pdf hidden />
                <x-icon name="image" class="size-5 text-brand-600" data-ikon-gambar hidden />
                <span class="min-w-0">
                    <span class="block truncate font-semibold text-ink" data-file-name></span>
                    <span class="meta block" data-file-meta></span>
                </span>
            </span>
            <button type="button" class="btn btn-ghost btn-sm shrink-0 text-danger hover:bg-danger-soft hover:text-danger" data-file-remove>
                Hapus
            </button>
        </li>
    </template>
</div>
