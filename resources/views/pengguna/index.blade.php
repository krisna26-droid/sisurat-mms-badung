@extends('layouts.app')

@section('title', 'Kelola Pengguna')

@section('kelompok', 'Administrasi')

@section('content')
    <x-page-header title="Kelola Pengguna" description="Akun tidak dihapus. Nonaktifkan akun yang tidak lagi dipakai; seluruh sesinya langsung diakhiri.">
        <x-slot:actions>
            <a href="{{ route('pengguna.create') }}" class="btn btn-primary"><x-icon name="plus" />Tambah Pengguna</a>
        </x-slot:actions>
    </x-page-header>

    <x-daftar-galat :pesan="$errors->all()" class="mb-5" />

    <div class="mb-5 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <nav class="flex gap-6 border-b border-line-strong" aria-label="Saring status akun">
            @foreach (['' => ['Semua', $totalAktif + $totalNonaktif], 'aktif' => ['Aktif', $totalAktif], 'nonaktif' => ['Nonaktif', $totalNonaktif]] as $nilai => [$label, $jumlah])
                <a href="{{ route('pengguna.index', array_filter(['status' => $nilai, 'q' => $q])) }}" class="tab" @if ($status === $nilai) aria-current="page" @endif>
                    {{ $label }} <span class="font-medium tabular-nums">({{ $jumlah }})</span>
                </a>
            @endforeach
        </nav>

        <form method="GET" action="{{ route('pengguna.index') }}" class="flex w-full gap-2 sm:max-w-sm" role="search">
            @if ($status !== '')
                <input type="hidden" name="status" value="{{ $status }}">
            @endif
            <label for="cari-pengguna" class="sr-only">Cari pengguna</label>
            <div class="relative flex-1">
                <x-icon name="search" class="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-muted" />
                <input id="cari-pengguna" type="search" name="q" value="{{ $q }}" maxlength="100" placeholder="Cari nama atau username" class="field-input pl-9">
            </div>
            <button type="submit" class="btn btn-secondary">Cari</button>
        </form>
    </div>

    <div class="panel overflow-hidden">
        @if ($users->isEmpty())
            <x-empty-state icon="users" title="Tidak ada pengguna yang cocok" message="Ubah kata kunci atau saringan status." />
        @else
            <table class="table-data max-md:block">
                <thead class="max-md:hidden">
                    <tr>
                        <th scope="col">Pengguna</th>
                        <th scope="col">Peran</th>
                        <th scope="col">Status</th>
                        <th scope="col" class="hidden xl:table-cell">Login terakhir</th>
                        <th scope="col"><span class="sr-only">Aksi</span></th>
                    </tr>
                </thead>
                {{-- Di ponsel setiap baris menjadi blok bertumpuk sehingga tombol aksi tidak terpotong --}}
                <tbody class="max-md:block max-md:divide-y max-md:divide-line">
                    @foreach ($users as $item)
                        @php $diriSendiri = $item->id === auth()->id(); @endphp
                        <tr class="max-md:flex max-md:flex-wrap max-md:items-center max-md:gap-x-4 max-md:gap-y-1 max-md:p-4 max-md:[&>td]:border-0 max-md:[&>td]:p-0">
                            <td class="max-md:w-full md:align-middle">
                                <p class="font-semibold break-words {{ $item->is_active ? 'text-ink' : 'text-muted' }}">
                                    {{ $item->nama }}@if ($diriSendiri) <span class="font-normal text-muted">(Anda)</span>@endif
                                </p>
                                <p class="meta">{{ $item->username }}</p>
                            </td>
                            <td class="md:align-middle">{{ $item->role?->nama ?? '-' }}</td>
                            <td class="md:align-middle"><x-status-badge :status="$item->is_active ? 'aktif' : 'nonaktif'" /></td>
                            <td class="meta hidden align-middle xl:table-cell">
                                {{ $item->last_login_at ? $item->last_login_at->translatedFormat('d M Y, H:i') . ' WITA' : 'Belum pernah' }}
                            </td>
                            <td class="max-md:mt-2 max-md:w-full md:w-px md:align-middle">
                                <div class="flex flex-wrap items-center gap-2 md:flex-nowrap md:justify-end">
                                    <a href="{{ route('pengguna.edit', $item) }}" class="btn btn-secondary btn-sm"><x-icon name="pencil" />Ubah</a>
                                    @unless ($diriSendiri)
                                        <button type="button" class="btn btn-secondary btn-sm" aria-label="Reset password {{ $item->username }}"
                                                data-action-modal="modal-reset-password"
                                                data-action="{{ route('pengguna.password', $item) }}"
                                                data-fill-username="{{ $item->username }}">
                                            <x-icon name="key" /><span>Reset<span class="hidden xl:inline"> password</span></span>
                                        </button>
                                        @if ($item->is_active)
                                            <button type="button" class="btn btn-danger-soft btn-sm"
                                                    data-action-modal="modal-nonaktifkan"
                                                    data-action="{{ route('pengguna.status', $item) }}"
                                                    data-fill-username="{{ $item->username }}">
                                                <x-icon name="user-x" />Nonaktifkan
                                            </button>
                                        @else
                                            <button type="button" class="btn btn-secondary btn-sm"
                                                    data-action-modal="modal-aktifkan"
                                                    data-action="{{ route('pengguna.status', $item) }}"
                                                    data-fill-username="{{ $item->username }}">
                                                <x-icon name="user-check" />Aktifkan
                                            </button>
                                        @endif
                                    @endunless
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    <div class="mt-5">
        {{ $users->links() }}
    </div>

    <x-modal id="modal-reset-password" title="Reset password">
        <p class="text-sm">Atur password baru untuk <span class="font-bold text-ink" data-fill="username"></span>. Seluruh sesi aktif akun ini akan diakhiri.</p>
        <form id="form-reset-password" method="POST" action="" class="space-y-4" data-submit-once>
            @csrf
            @method('PATCH')
            <x-password-input id="reset_password" name="password" label="Password baru" minlength="8" hint="Minimal 8 karakter, mengandung huruf dan angka." />
            <x-password-input id="reset_password_confirmation" name="password_confirmation" label="Konfirmasi password" minlength="8" />
        </form>
        <x-slot:actions>
            <button type="button" class="btn btn-secondary" data-modal-close>Batal</button>
            <button type="submit" form="form-reset-password" class="btn btn-primary" data-loading-text="Menyimpan…">Simpan password</button>
        </x-slot:actions>
    </x-modal>

    <x-modal id="modal-nonaktifkan" title="Nonaktifkan akun?">
        <p class="text-sm">Akun <span class="font-bold text-ink" data-fill="username"></span> tidak akan bisa masuk dan seluruh sesinya langsung diakhiri. Riwayat surat yang dibuatnya tetap tersimpan.</p>
        <form id="form-nonaktifkan" method="POST" action="" data-submit-once>
            @csrf
            @method('PATCH')
        </form>
        <x-slot:actions>
            <button type="button" class="btn btn-secondary" data-modal-close>Batal</button>
            <button type="submit" form="form-nonaktifkan" class="btn btn-danger" data-loading-text="Memproses…">Nonaktifkan</button>
        </x-slot:actions>
    </x-modal>

    <x-modal id="modal-aktifkan" title="Aktifkan kembali akun?">
        <p class="text-sm">Akun <span class="font-bold text-ink" data-fill="username"></span> akan dapat masuk kembali dengan password terakhirnya.</p>
        <form id="form-aktifkan" method="POST" action="" data-submit-once>
            @csrf
            @method('PATCH')
        </form>
        <x-slot:actions>
            <button type="button" class="btn btn-secondary" data-modal-close>Batal</button>
            <button type="submit" form="form-aktifkan" class="btn btn-primary" data-loading-text="Memproses…">Aktifkan</button>
        </x-slot:actions>
    </x-modal>
@endsection
