{{-- Lambang resmi Majelis Madya Subak Kabupaten Badung. Rasio 1:1 dipertahankan; ukuran diatur lewat class. --}}
@props(['alt' => ''])

<img src="{{ asset('images/logo-256.webp') }}" width="256" height="256" alt="{{ $alt }}" decoding="async"
     {{ $attributes->merge(['class' => 'shrink-0 object-contain']) }}>
