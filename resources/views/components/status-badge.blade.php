@props(['status', 'label' => null])

@php
    $varian = match ($status) {
        'terarsip', 'aktif' => 'status-success',
        'menunggu_unggahan' => 'status-warning',
        'dibatalkan' => 'status-danger',
        default => 'status-neutral',
    };
    $teks = $label ?? match ($status) {
        'terarsip' => 'Terarsip',
        'menunggu_unggahan' => 'Menunggu Unggahan',
        'dibatalkan' => 'Dibatalkan',
        'aktif' => 'Aktif',
        'nonaktif' => 'Nonaktif',
        default => ucfirst(str_replace('_', ' ', (string) $status)),
    };
@endphp

<span {{ $attributes->merge(['class' => "status {$varian}"]) }}>{{ $teks }}</span>
