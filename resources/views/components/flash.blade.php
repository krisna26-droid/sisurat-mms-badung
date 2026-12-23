{{-- Pesan hasil tindakan dari sesi: "status" (berhasil, hilang otomatis) dan "error" (tetap sampai ditutup). --}}
@if (session('status'))
    <div data-flash="auto" role="status" {{ $attributes->merge(['class' => 'alert alert-success']) }}>
        <x-icon name="check-circle" />
        <p class="flex-1">{{ session('status') }}</p>
        <button type="button" data-flash-close class="-my-1 -mr-1.5 self-start rounded-control p-1.5 hover:bg-success-line/50" aria-label="Tutup pesan">
            <x-icon name="x" class="size-4" />
        </button>
    </div>
@endif

@if (session('error'))
    <div data-flash role="alert" {{ $attributes->merge(['class' => 'alert alert-danger']) }}>
        <x-icon name="alert-circle" />
        <p class="flex-1">{{ session('error') }}</p>
        <button type="button" data-flash-close class="-my-1 -mr-1.5 self-start rounded-control p-1.5 hover:bg-danger-line/50" aria-label="Tutup pesan">
            <x-icon name="x" class="size-4" />
        </button>
    </div>
@endif
