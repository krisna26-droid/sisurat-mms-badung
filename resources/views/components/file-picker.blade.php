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

    <div class="rounded-lg border border-dashed border-slate-300 bg-slate-50/60 p-4 sm:p-5" data-drop-zone>
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-start gap-3">
                <span class="hidden size-9 shrink-0 items-center justify-center rounded-lg bg-white text-slate-500 ring-1 ring-slate-200 sm:flex">
                    <x-icon name="upload" class="size-[18px]" />
                </span>
                <div class="text-sm">
                    <p class="font-medium text-slate-800">Pilih berkas atau ambil foto surat</p>
                    <p class="mt-0.5 text-xs text-slate-500">PDF, JPG, atau PNG · maksimal {{ $max }} berkas · {{ intdiv($maxKb, 1024) }} MB per berkas</p>
                </div>
            </div>
            <div class="flex shrink-0 flex-wrap gap-2">
                <button type="button" class="btn btn-outline-brand btn-sm" data-pick-file>
                    <x-icon name="paperclip" />Pilih Berkas
                </button>
                <button type="button" class="btn btn-secondary btn-sm" data-pick-camera>
                    <x-icon name="camera" />Ambil Foto
                </button>
            </div>
        </div>
    </div>

    <p class="field-error" data-file-error hidden role="alert"></p>

    <ul class="divide-y divide-slate-100 rounded-lg border border-slate-200 bg-white text-sm" data-file-list hidden></ul>

    <template data-file-item>
        <li class="flex items-center justify-between gap-3 px-3.5 py-2.5">
            <span class="flex min-w-0 items-center gap-2.5">
                <span class="flex size-7 shrink-0 items-center justify-center rounded-md bg-slate-100 text-slate-500" data-file-icon></span>
                <span class="min-w-0">
                    <span class="block truncate font-medium text-slate-800" data-file-name></span>
                    <span class="block text-xs text-slate-500" data-file-meta></span>
                </span>
            </span>
            <button type="button" class="btn btn-ghost btn-sm shrink-0 text-red-600 hover:bg-red-50 hover:text-red-700" data-file-remove>
                Hapus
            </button>
        </li>
    </template>
</div>
