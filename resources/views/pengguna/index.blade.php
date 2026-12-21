@extends('layouts.app')

@section('title', 'Kelola Pengguna')

@section('content')
    <x-page-header title="Kelola Pengguna" description="Akun tidak dihapus. Nonaktifkan akun yang tidak lagi dipakai; seluruh sesinya langsung diakhiri.">
        <x-slot:actions>
            <a href="{{ route('pengguna.create') }}" class="btn btn-primary"><x-icon name="plus" />Tambah Pengguna</a>
        </x-slot:actions>
    </x-page-header>

    @if ($errors->any())
        <div class="alert alert-danger mb-5" role="alert">
            <x-icon name="alert-circle" />
            <ul class="space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <nav class="flex gap-1 rounded-lg border border-slate-200 bg-white p-1 text-sm" aria-label="Saring status akun">
            @foreach (['' => ['Semua', $totalAktif + $totalNonaktif], 'aktif' => ['Aktif', $totalAktif], 'nonaktif' => ['Nonaktif', $totalNonaktif]] as $nilai => [$label, $jumlah])
                <a href="{{ route('pengguna.index', array_filter(['status' => $nilai, 'q' => $q])) }}" @if ($status === $nilai) aria-current="page" @endif
                   class="rounded-md px-3 py-1.5 font-medium {{ $status === $nilai ? 'bg-brand-800 text-white' : 'text-slate-600 hover:bg-slate-100' }}">
                    {{ $label }} <span class="tabular-nums {{ $status === $nilai ? 'text-brand-100' : 'text-slate-400' }}">{{ $jumlah }}</span>
                </a>
            @endforeach
        </nav>

        <form method="GET" action="{{ route('pengguna.index') }}" class="flex w-full gap-2 sm:max-w-xs" role="search">
            @if ($status !== '')
                <input type="hidden" name="status" value="{{ $status }}">
            @endif
            <label for="cari-pengguna" class="sr-only">Cari pengguna</label>
            <div class="relative flex-1">
                <x-icon name="search" class="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-slate-400" />
                <input id="cari-pengguna" type="search" name="q" value="{{ $q }}" placeholder="Cari nama atau username" class="field-input py-2 pl-9">
            </div>
        </form>
    </div>

    <div class="card overflow-hidden">
        @if ($users->isEmpty())
            <x-empty-state icon="users" title="Tidak ada pengguna yang cocok" message="Ubah kata kunci atau saringan status." />
        @else
            <div class="relative overflow-x-auto">
                <table class="table-data">
                    <thead>
                        <tr>
                            <th scope="col">Pengguna</th>
                            <th scope="col" class="hidden sm:table-cell">Peran</th>
                            <th scope="col" class="hidden sm:table-cell">Status</th>
                            <th scope="col" class="hidden lg:table-cell">Login terakhir</th>
                            <th scope="col" class="text-right"><span class="sr-only">Aksi</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $item)
                            @php $diriSendiri = $item->id === auth()->id(); @endphp
                            <tr>
                                <td class="align-middle">
                                    <div class="flex items-center gap-3">
                                        <span class="flex size-9 shrink-0 items-center justify-center rounded-full text-xs font-semibold {{ $item->is_active ? 'bg-brand-50 text-brand-800' : 'bg-slate-100 text-slate-400' }}">{{ $item->inisial() }}</span>
                                        <div class="min-w-0">
                                            <p class="flex flex-wrap items-center gap-x-2 font-medium {{ $item->is_active ? 'text-slate-900' : 'text-slate-500' }}">
                                                {{ $item->nama }}
                                                @if ($diriSendiri)
                                                    <span class="text-xs font-normal text-slate-400">(Anda)</span>
                                                @endif
                                            </p>
                                            <p class="nomor-surat text-xs text-slate-500">{{ $item->username }}</p>
                                            <p class="mt-1 flex flex-wrap items-center gap-2 text-xs text-slate-500 sm:hidden">
                                                {{ $item->role?->nama ?? '-' }}
                                                <x-status-badge :status="$item->is_active ? 'aktif' : 'nonaktif'" />
                                            </p>
                                        </div>
                                    </div>
                                </td>
                                <td class="hidden align-middle text-slate-700 sm:table-cell">{{ $item->role?->nama ?? '-' }}</td>
                                <td class="hidden align-middle sm:table-cell"><x-status-badge :status="$item->is_active ? 'aktif' : 'nonaktif'" /></td>
                                <td class="hidden align-middle text-xs text-slate-500 lg:table-cell">
                                    {{ $item->last_login_at ? $item->last_login_at->translatedFormat('d M Y, H:i') . ' WITA' : 'Belum pernah' }}
                                </td>
                                <td class="w-px align-middle">
                                    <div class="flex flex-wrap items-center justify-end gap-1.5 md:flex-nowrap">
                                        <a href="{{ route('pengguna.edit', $item) }}" class="btn btn-secondary btn-sm"><x-icon name="pencil" />Ubah</a>
                                        @unless ($diriSendiri)
                                            <button type="button" class="btn btn-secondary btn-sm"
                                                    data-action-modal="modal-reset-password"
                                                    data-action="{{ route('pengguna.password', $item) }}"
                                                    data-fill-username="{{ $item->username }}">
                                                <x-icon name="key" /><span class="hidden md:inline">Reset password</span><span class="md:hidden">Reset</span>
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
            </div>
        @endif
    </div>

    <div class="mt-5">
        {{ $users->links() }}
    </div>

    <x-modal id="modal-reset-password" title="Reset password">
        <p class="text-sm text-slate-600">Atur password baru untuk <span class="nomor-surat font-semibold text-slate-900" data-fill="username"></span>. Seluruh sesi aktif akun ini akan diakhiri.</p>
        <form id="form-reset-password" method="POST" action="" class="space-y-4" data-submit-once>
            @csrf
            @method('PATCH')
            <div>
                <label for="reset_password" class="field-label">Password baru <span class="required-mark">*</span></label>
                <input id="reset_password" name="password" type="password" required minlength="8" autocomplete="new-password" class="field-input">
                <p class="field-hint">Minimal 8 karakter, mengandung huruf dan angka.</p>
            </div>
            <div>
                <label for="reset_password_confirmation" class="field-label">Konfirmasi password <span class="required-mark">*</span></label>
                <input id="reset_password_confirmation" name="password_confirmation" type="password" required minlength="8" autocomplete="new-password" class="field-input">
            </div>
        </form>
        <x-slot:actions>
            <button type="button" class="btn btn-secondary" data-modal-close>Batal</button>
            <button type="submit" form="form-reset-password" class="btn btn-primary" data-loading-text="Menyimpan…">Simpan password</button>
        </x-slot:actions>
    </x-modal>

    <x-modal id="modal-nonaktifkan" title="Nonaktifkan akun?">
        <p class="text-sm text-slate-600">Akun <span class="nomor-surat font-semibold text-slate-900" data-fill="username"></span> tidak akan bisa masuk dan seluruh sesinya langsung diakhiri. Riwayat surat yang dibuatnya tetap tersimpan.</p>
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
        <p class="text-sm text-slate-600">Akun <span class="nomor-surat font-semibold text-slate-900" data-fill="username"></span> akan dapat masuk kembali dengan password terakhirnya.</p>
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
