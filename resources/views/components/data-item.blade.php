@props(['label'])

{{-- Satu pasang keterangan–nilai pada halaman detail surat. --}}
<div {{ $attributes->merge(['class' => 'min-w-0']) }}>
    <dt class="text-[0.8125rem] text-muted">{{ $label }}</dt>
    <dd class="mt-0.5 text-sm font-semibold break-words whitespace-pre-line text-ink">{{ $slot }}</dd>
</div>
