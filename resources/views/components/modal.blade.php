@props(['id', 'title', 'open' => false])

{{-- Dialog bawaan browser: fokus terkunci di dalam modal, tombol Esc menutup, klik latar menutup. --}}
<dialog id="{{ $id }}" data-modal @if ($open) data-open-on-load @endif aria-labelledby="{{ $id }}-title"
        {{ $attributes->merge(['class' => 'modal']) }}>
    <div class="modal-body">
        <div class="flex items-start justify-between gap-4">
            <h2 id="{{ $id }}-title" class="modal-title">{{ $title }}</h2>
            <button type="button" class="btn btn-ghost btn-sm -mt-1 -mr-2 px-2" data-modal-close aria-label="Tutup">
                <x-icon name="x" />
            </button>
        </div>
        {{ $slot }}
    </div>
    @isset($actions)
        <div class="modal-actions">
            {{ $actions }}
        </div>
    @endisset
</dialog>
