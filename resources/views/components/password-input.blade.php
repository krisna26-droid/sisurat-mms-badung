@props(['name', 'id' => null, 'label', 'hint' => null, 'autocomplete' => 'new-password', 'minlength' => null, 'wajib' => true])

@php $id ??= $name; @endphp

<div>
    <label for="{{ $id }}" class="field-label">{{ $label }} @if ($wajib)<span class="required-mark">*</span>@endif</label>
    <div class="relative">
        <input id="{{ $id }}" name="{{ $name }}" type="password" required autocomplete="{{ $autocomplete }}"
               @if ($minlength) minlength="{{ $minlength }}" @endif
               {{ $attributes->merge(['class' => 'field-input pr-12']) }}
               @error($name) aria-invalid="true" aria-describedby="{{ $name }}-error" @enderror>
        <button type="button" data-toggle-password="{{ $id }}" aria-pressed="false" aria-label="Tampilkan password"
                class="absolute inset-y-0 right-0 flex w-11 items-center justify-center rounded-control text-muted hover:text-ink">
            <x-icon name="eye" class="size-[1.125rem]" data-ikon-tampil />
            <x-icon name="eye-off" class="size-[1.125rem]" data-ikon-sembunyi hidden />
        </button>
    </div>
    @if ($hint)
        <p class="field-hint">{{ $hint }}</p>
    @endif
    <x-field-error :name="$name" />
</div>
