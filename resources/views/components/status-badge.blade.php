@props(['status', 'label' => null])

@php
    $varian = match ($status) {
        'terarsip', 'aktif' => 'badge-success',
        'menunggu_unggahan' => 'badge-warning',
        'dibatalkan' => 'badge-danger',
        default => 'badge-neutral',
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

<span {{ $attributes->merge(['class' => "badge {$varian}"]) }}>
    <span class="badge-dot" aria-hidden="true"></span>{{ $teks }}
</span>
