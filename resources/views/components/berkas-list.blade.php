@props(['berkas'])

<ul {{ $attributes->merge(['class' => 'divide-y divide-line']) }}>
    @foreach ($berkas as $item)
        <li class="flex flex-col gap-3 py-3.5 first:pt-0 last:pb-0 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex min-w-0 items-start gap-3">
                <x-icon :name="$item->isPdf() ? 'file-text' : 'image'" class="mt-0.5 size-5 text-brand-600" />
                <div class="min-w-0">
                    <p class="text-sm font-semibold break-all text-ink">{{ $item->nama_asli }}</p>
                    <p class="meta">
                        {{ $item->labelTipe() }}, {{ $item->ukuranTerbaca() }}. Diunggah {{ $item->pengunggah?->nama ?? '-' }},
                        {{ $item->created_at?->translatedFormat('d M Y H:i') }}
                    </p>
                </div>
            </div>
            <div class="flex shrink-0 items-center gap-2 pl-8 sm:pl-0">
                <a href="{{ route('berkas.show', $item) }}" target="_blank" rel="noopener" class="btn btn-secondary btn-sm">
                    <x-icon name="eye" />Pratinjau
                </a>
                <a href="{{ route('berkas.unduh', $item) }}" class="btn btn-secondary btn-sm">
                    <x-icon name="download" />Unduh
                </a>
            </div>
        </li>
    @endforeach
</ul>
