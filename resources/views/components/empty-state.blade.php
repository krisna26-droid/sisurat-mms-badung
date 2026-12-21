@props(['icon' => 'archive', 'title', 'message' => null])

<div {{ $attributes->merge(['class' => 'flex flex-col items-center px-6 py-12 text-center']) }}>
    <span class="mb-3 flex size-11 items-center justify-center rounded-full bg-slate-100 text-slate-500">
        <x-icon :name="$icon" class="size-5" />
    </span>
    <p class="text-sm font-semibold text-slate-900">{{ $title }}</p>
    @if ($message)
        <p class="mt-1 max-w-sm text-sm text-slate-500">{{ $message }}</p>
    @endif
    @if (trim($slot) !== '')
        <div class="mt-4 flex flex-wrap justify-center gap-2">{{ $slot }}</div>
    @endif
</div>
