@props(['pesan'])

{{-- Kotak daftar pesan galat validasi. --}}
@if (count($pesan) > 0)
    <div {{ $attributes->merge(['class' => 'alert alert-danger']) }} role="alert">
        <x-icon name="alert-circle" />
        <ul class="space-y-0.5">
            @foreach ($pesan as $teks)
                <li>{{ $teks }}</li>
            @endforeach
        </ul>
    </div>
@endif
