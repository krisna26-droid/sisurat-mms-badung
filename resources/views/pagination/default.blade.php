@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi halaman" class="flex flex-col items-center justify-between gap-3 sm:flex-row">
        <p class="text-sm text-slate-600">
            Menampilkan <span class="font-medium text-slate-900">{{ $paginator->firstItem() }}–{{ $paginator->lastItem() }}</span>
            dari <span class="font-medium text-slate-900">{{ number_format($paginator->total(), 0, ',', '.') }}</span> data
        </p>

        <div class="flex items-center gap-1">
            @if ($paginator->onFirstPage())
                <span class="btn btn-secondary btn-sm pointer-events-none opacity-50" aria-disabled="true">
                    <x-icon name="chevron-left" /><span class="sr-only sm:not-sr-only">Sebelumnya</span>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="btn btn-secondary btn-sm">
                    <x-icon name="chevron-left" /><span class="sr-only sm:not-sr-only">Sebelumnya</span>
                </a>
            @endif

            <div class="hidden items-center gap-1 md:flex">
                @foreach ($elements as $element)
                    @if (is_string($element))
                        <span class="px-2 text-sm text-slate-400">{{ $element }}</span>
                    @endif

                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page" class="btn btn-sm min-w-8 bg-brand-800 px-2 text-white">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="btn btn-ghost btn-sm min-w-8 px-2" aria-label="Ke halaman {{ $page }}">{{ $page }}</a>
                            @endif
                        @endforeach
                    @endif
                @endforeach
            </div>

            <span class="px-2 text-sm text-slate-600 md:hidden">{{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}</span>

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="btn btn-secondary btn-sm">
                    <span class="sr-only sm:not-sr-only">Berikutnya</span><x-icon name="chevron-right" />
                </a>
            @else
                <span class="btn btn-secondary btn-sm pointer-events-none opacity-50" aria-disabled="true">
                    <span class="sr-only sm:not-sr-only">Berikutnya</span><x-icon name="chevron-right" />
                </span>
            @endif
        </div>
    </nav>
@endif
