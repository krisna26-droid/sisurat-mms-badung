@props(['name'])

@error($name)
    <p {{ $attributes->merge(['class' => 'field-error']) }} id="{{ str_replace(['.', '[', ']'], '-', $name) }}-error">{{ $message }}</p>
@enderror
