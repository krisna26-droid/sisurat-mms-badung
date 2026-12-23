@props(['surat', 'title'])

{{-- Keterangan pembatalan pada halaman detail surat. --}}
<div {{ $attributes->merge(['class' => 'alert alert-danger']) }}>
    <x-icon name="ban" />
    <div>
        <p class="font-bold">{{ $title }}</p>
        <p class="mt-1">{{ $surat->alasan_batal }}</p>
        <p class="mt-1 text-[0.8125rem]">{{ $surat->pembatal?->nama ?? '-' }}, {{ $surat->dibatalkan_pada?->translatedFormat('d F Y, H:i') }} WITA</p>
    </div>
</div>
