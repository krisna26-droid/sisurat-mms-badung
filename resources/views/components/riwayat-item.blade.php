@props(['title', 'oleh' => null, 'waktu' => null, 'keterangan' => null, 'tone' => 'brand'])

{{-- Satu langkah pada riwayat surat. --}}
<li class="relative pb-5 pl-6 last:pb-0 not-last:before:absolute not-last:before:top-4 not-last:before:bottom-[-0.25rem] not-last:before:left-[4.5px] not-last:before:w-px not-last:before:bg-line-strong">
    <span @class([
        'absolute top-[5px] left-0 size-2.5 rounded-full',
        'bg-brand-500' => $tone === 'brand',
        'bg-success' => $tone === 'success',
        'bg-danger' => $tone === 'danger',
        'border-2 border-line-strong bg-surface' => $tone === 'tunggu',
    ]) aria-hidden="true"></span>
    <p class="text-sm {{ $tone === 'tunggu' ? 'text-muted' : 'font-semibold text-ink' }}">{{ $title }}</p>
    @if ($keterangan)
        <p class="meta">{{ $keterangan }}</p>
    @endif
    @if ($waktu)
        <p class="meta">{{ $oleh ?? '-' }}<br>{{ $waktu->translatedFormat('d M Y, H:i') }} WITA</p>
    @endif
</li>
