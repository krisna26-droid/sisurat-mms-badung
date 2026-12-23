@props(['title', 'description' => null, 'back' => null, 'backLabel' => 'Kembali'])

<div {{ $attributes->merge(['class' => 'mb-6 flex flex-col gap-4 md:flex-row md:items-end md:justify-between']) }}>
    <div class="min-w-0">
        @if ($back)
            <a href="{{ $back }}" class="mb-2 inline-flex min-h-8 items-center gap-1.5 text-sm font-semibold text-brand-700 hover:underline">
                <x-icon name="arrow-left" class="size-4" />{{ $backLabel }}
            </a>
        @endif
        <h1 class="page-title">{{ $title }}</h1>
        @if ($description)
            <p class="mt-1.5 max-w-3xl text-sm">{{ $description }}</p>
        @endif
    </div>
    @isset($actions)
        <div {{ $actions->attributes->merge(['class' => 'flex shrink-0 flex-wrap items-center gap-2 max-sm:*:flex-1']) }}>
            {{ $actions }}
        </div>
    @endisset
</div>
