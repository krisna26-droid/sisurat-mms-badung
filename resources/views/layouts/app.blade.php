<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#173f33">
    <title>@yield('title', 'Dashboard') — {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 antialiased">
    @php
        $user = auth()->user();
        $aktif = fn (string ...$pola) => request()->routeIs(...$pola) ? 'page' : null;
    @endphp

    <a href="#konten" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:rounded-lg focus:bg-white focus:px-4 focus:py-2 focus:text-sm focus:font-medium focus:shadow">
        Lewati ke konten
    </a>

    {{-- Sidebar desktop (≥ 1024px) --}}
    <aside class="fixed inset-y-0 left-0 z-30 hidden w-64 flex-col bg-brand-800 text-white lg:flex">
        <div class="flex items-center gap-3 px-5 py-5">
            <span class="flex size-10 shrink-0 items-center justify-center rounded-lg border border-amber-400/40 bg-amber-500/15 text-xs font-bold tracking-wide text-amber-300">MMS</span>
            <div class="min-w-0">
                <p class="truncate text-sm font-semibold leading-tight">SiSurat MMS Badung</p>
                <p class="mt-0.5 text-[11px] leading-tight text-brand-200/80">Penomoran &amp; Arsip Surat</p>
            </div>
        </div>

        <nav class="flex-1 space-y-6 overflow-y-auto px-3 py-3" aria-label="Navigasi utama">
            <div class="space-y-0.5">
                <a href="{{ route('dashboard') }}" class="nav-link" aria-current="{{ $aktif('dashboard') }}">
                    <x-icon name="home" />Dashboard
                </a>
            </div>

            <div class="space-y-0.5">
                <p class="nav-section">Surat</p>
                @can('nomor.ajukan')
                    <a href="{{ route('surat-keluar.create') }}" class="nav-link" aria-current="{{ $aktif('surat-keluar.create') }}">
                        <x-icon name="file-plus" />Ajukan Nomor
                    </a>
                @endcan
                @can('surat-masuk.catat')
                    <a href="{{ route('surat-masuk.create') }}" class="nav-link" aria-current="{{ $aktif('surat-masuk.create') }}">
                        <x-icon name="inbox" />Catat Surat Masuk
                    </a>
                @endcan
                @can('arsip.lihat')
                    <a href="{{ route('arsip.index') }}" class="nav-link" aria-current="{{ $aktif('arsip.*', 'surat-keluar.show', 'surat-masuk.show') }}">
                        <x-icon name="archive" />Arsip Surat
                    </a>
                @endcan
            </div>

            @can('pengguna.kelola')
                <div class="space-y-0.5">
                    <p class="nav-section">Administrasi</p>
                    <a href="{{ route('pengguna.index') }}" class="nav-link" aria-current="{{ $aktif('pengguna.*') }}">
                        <x-icon name="users" />Kelola Pengguna
                    </a>
                </div>
            @endcan
        </nav>

        <div class="border-t border-white/10 p-3">
            <div class="flex items-center gap-3 px-2 py-2">
                <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-white/10 text-xs font-semibold text-white">{{ $user->inisial() }}</span>
                <div class="min-w-0">
                    <p class="truncate text-sm font-medium text-white">{{ $user->nama }}</p>
                    <p class="truncate text-xs text-brand-200/80">{{ $user->role?->nama ?? '-' }} · {{ $user->username }}</p>
                </div>
            </div>
            <div class="mt-1 space-y-0.5">
                @can('profil.password')
                    <a href="{{ route('profil.password.edit') }}" class="nav-link" aria-current="{{ $aktif('profil.*') }}">
                        <x-icon name="key" />Ganti Password
                    </a>
                @endcan
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="nav-link w-full cursor-pointer">
                        <x-icon name="log-out" />Keluar
                    </button>
                </form>
            </div>
        </div>
    </aside>

    {{-- Topbar mobile & tablet (< 1024px) --}}
    <header class="sticky top-0 z-20 flex h-14 items-center justify-between gap-3 border-b border-slate-200 bg-white/95 px-4 backdrop-blur lg:hidden">
        <a href="{{ route('dashboard') }}" class="flex min-w-0 items-center gap-2.5">
            <span class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-brand-800 text-[10px] font-bold tracking-wide text-amber-300">MMS</span>
            <span class="truncate text-sm font-semibold text-slate-900">SiSurat MMS Badung</span>
        </a>
        <button type="button" data-modal-open="menu-akun" class="flex size-9 items-center justify-center rounded-full bg-brand-50 text-xs font-semibold text-brand-800 ring-1 ring-brand-100"
                aria-label="Menu akun">
            {{ $user->inisial() }}
        </button>
    </header>

    <div class="lg:pl-64">
        <main id="konten" class="mx-auto w-full max-w-6xl px-4 pt-5 pb-28 sm:px-6 sm:pt-7 lg:px-8 lg:pb-10">
            @if (session('status'))
                <div data-flash="auto" role="status" class="alert alert-success mb-5 items-start">
                    <x-icon name="check-circle" />
                    <p class="flex-1">{{ session('status') }}</p>
                    <button type="button" data-flash-close class="-my-1 -mr-1 rounded p-1 text-emerald-700 hover:bg-emerald-100" aria-label="Tutup pesan">
                        <x-icon name="x" class="size-4" />
                    </button>
                </div>
            @endif

            @if (session('error'))
                <div data-flash role="alert" class="alert alert-danger mb-5 items-start">
                    <x-icon name="alert-circle" />
                    <p class="flex-1">{{ session('error') }}</p>
                    <button type="button" data-flash-close class="-my-1 -mr-1 rounded p-1 text-red-700 hover:bg-red-100" aria-label="Tutup pesan">
                        <x-icon name="x" class="size-4" />
                    </button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    {{-- Tab bar mobile (< 1024px) --}}
    <nav class="fixed inset-x-0 bottom-0 z-30 grid grid-cols-5 gap-1 border-t border-slate-200 bg-white px-1.5 pt-1 pb-[max(0.25rem,env(safe-area-inset-bottom))] lg:hidden" aria-label="Navigasi mobile">
        <a href="{{ route('dashboard') }}" class="tabbar-link" aria-current="{{ $aktif('dashboard') }}">
            <x-icon name="home" />Beranda
        </a>
        @can('nomor.ajukan')
            <a href="{{ route('surat-keluar.create') }}" class="tabbar-link" aria-current="{{ $aktif('surat-keluar.create') }}">
                <x-icon name="file-plus" />Ajukan
            </a>
        @endcan
        @can('surat-masuk.catat')
            <a href="{{ route('surat-masuk.create') }}" class="tabbar-link" aria-current="{{ $aktif('surat-masuk.create') }}">
                <x-icon name="inbox" />Surat Masuk
            </a>
        @endcan
        @can('arsip.lihat')
            <a href="{{ route('arsip.index') }}" class="tabbar-link" aria-current="{{ $aktif('arsip.*', 'surat-keluar.show', 'surat-masuk.show') }}">
                <x-icon name="archive" />Arsip
            </a>
        @endcan
        <button type="button" data-modal-open="menu-akun" class="tabbar-link cursor-pointer" aria-current="{{ $aktif('pengguna.*', 'profil.*') }}">
            <x-icon name="user" />Akun
        </button>
    </nav>

    {{-- Menu akun mobile --}}
    <dialog id="menu-akun" data-modal aria-label="Menu akun"
            class="modal mt-auto mb-[max(0.75rem,env(safe-area-inset-bottom))] lg:hidden">
        <div class="p-4">
            <div class="flex items-center gap-3 border-b border-slate-100 pb-4">
                <span class="flex size-10 shrink-0 items-center justify-center rounded-full bg-brand-800 text-sm font-semibold text-white">{{ $user->inisial() }}</span>
                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-semibold text-slate-900">{{ $user->nama }}</p>
                    <p class="truncate text-xs text-slate-500">{{ $user->role?->nama ?? '-' }} · {{ $user->username }}</p>
                </div>
                <button type="button" data-modal-close class="btn btn-ghost btn-sm px-2" aria-label="Tutup">
                    <x-icon name="x" />
                </button>
            </div>
            <div class="mt-2 space-y-0.5">
                @can('pengguna.kelola')
                    <a href="{{ route('pengguna.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm font-medium text-slate-700 hover:bg-slate-50">
                        <x-icon name="users" class="size-[18px] text-slate-500" />Kelola Pengguna
                    </a>
                @endcan
                @can('profil.password')
                    <a href="{{ route('profil.password.edit') }}" class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm font-medium text-slate-700 hover:bg-slate-50">
                        <x-icon name="key" class="size-[18px] text-slate-500" />Ganti Password
                    </a>
                @endcan
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex w-full cursor-pointer items-center gap-3 rounded-lg px-3 py-3 text-left text-sm font-medium text-red-700 hover:bg-red-50">
                        <x-icon name="log-out" class="size-[18px]" />Keluar
                    </button>
                </form>
            </div>
        </div>
    </dialog>

    @stack('scripts')
</body>
</html>
