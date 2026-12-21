@props(['berkas'])

<ul {{ $attributes->merge(['class' => 'divide-y divide-slate-100 overflow-hidden rounded-lg border border-slate-200']) }}>
    @foreach ($berkas as $item)
        <li class="flex flex-col gap-3 bg-white p-3.5 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex min-w-0 items-start gap-3">
                <span class="flex size-9 shrink-0 items-center justify-center rounded-lg {{ $item->isPdf() ? 'bg-red-50 text-red-600' : 'bg-sky-50 text-sky-600' }}">
                    <x-icon :name="$item->isPdf() ? 'file-text' : 'image'" class="size-[18px]" />
                </span>
                <div class="min-w-0">
                    <p class="truncate text-sm font-medium text-slate-900" title="{{ $item->nama_asli }}">{{ $item->nama_asli }}</p>
                    <p class="mt-0.5 text-xs text-slate-500">
                        {{ $item->labelTipe() }} · {{ $item->ukuranTerbaca() }} · {{ $item->pengunggah?->nama ?? '-' }},
                        {{ $item->created_at?->translatedFormat('d M Y H:i') }}
                    </p>
                </div>
            </div>
            <div class="flex shrink-0 items-center gap-2 sm:pl-3">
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
