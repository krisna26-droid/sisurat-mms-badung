@props(['terpilih', 'label' => 'Kategori surat'])

<fieldset>
    <legend class="field-label">{{ $label }} <span class="required-mark">*</span></legend>
    <div class="grid grid-cols-2 gap-2">
        @foreach (['internal' => 'Internal', 'eksternal' => 'Eksternal'] as $nilai => $teks)
            <label class="choice">
                <input type="radio" name="kategori" value="{{ $nilai }}" data-label="{{ $teks }}" required @checked($terpilih === $nilai)>
                {{ $teks }}
            </label>
        @endforeach
    </div>
    <x-field-error name="kategori" />
</fieldset>
