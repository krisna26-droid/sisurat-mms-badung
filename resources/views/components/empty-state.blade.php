@props(['icon' => 'archive', 'title', 'message' => null])

<div {{ $attributes->merge(['class' => 'px-5 py-10 text-center']) }}>
    <x-icon :name="$icon" class="mx-auto mb-3 size-6 text-muted" />
    <p class="text-sm font-bold text-ink">{{ $title }}</p>
    @if ($message)
        <p class="mx-auto mt-1 max-w-sm text-sm text-muted">{{ $message }}</p>
    @endif
    @if (trim($slot) !== '')
        <div class="mt-4 flex flex-wrap justify-center gap-2">{{ $slot }}</div>
    @endif
</div>
