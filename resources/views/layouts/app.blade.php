<!DOCTYPE html>
<html lang="id">
<head>
    <x-dokumen-head :title="trim($__env->yieldContent('title', 'Dashboard')) . ' | ' . config('app.name')" />
    {{-- Dijalankan sebelum halaman digambar agar lebar sidebar tidak berkedip. --}}
    <script>
        try { if (localStorage.getItem('sidebar') === 'ringkas') document.documentElement.dataset.sidebar = 'ringkas'; } catch (e) {}
    </script>
</head>
<body class="min-h-dvh">
    @php
        $user = auth()->user();
        $aktif = fn (string ...$pola) => request()->routeIs(...$pola) ? 'page' : null;
        $tab = array_filter([
            ['dashboard.lihat', 'dashboard', 'home', 'Dashboard', ['dashboard']],
            ['nomor.ajukan', 'surat-keluar.create', 'file-plus', 'Ajukan', ['surat-keluar.create']],
            ['surat-masuk.catat', 'surat-masuk.create', 'inbox', 'Surat Masuk', ['surat-masuk.create']],
            ['arsip.lihat', 'arsip.index', 'archive', 'Arsip', ['arsip.*', 'surat-keluar.show', 'surat-masuk.show']],
        ], fn ($t) => $user->can($t[0]));
    @endphp

    <a href="#konten" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:rounded-control focus:bg-surface focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:shadow-overlay">
        Lewati ke konten
    </a>

    {{-- Sidebar (≥ 1024px) --}}
    <aside class="fixed inset-y-0 left-0 z-30 hidden w-64 flex-col border-r border-line bg-surface lg:flex ringkas:lg:w-[4.5rem]">
        <a href="{{ route('dashboard') }}" class="flex h-16 shrink-0 items-center gap-3 border-b border-line px-4 ringkas:justify-center ringkas:px-0">
            <x-logo class="size-10" />
            <span class="text-[0.8125rem] leading-tight font-bold text-ink ringkas:sr-only">Majelis Madya Subak<br>Kabupaten Badung</span>
        </a>
        <x-nav-menu class="flex-1 overflow-y-auto px-3 py-5" aria-label="Navigasi utama" />
        <div class="border-t border-line p-3">
            <button type="button" class="nav-link ringkas:justify-center" data-sidebar-toggle aria-pressed="false" title="Ringkas menu">
                <x-icon name="panel-left" /><span class="ringkas:sr-only">Ringkas menu</span>
            </button>
        </div>
    </aside>

    <div class="lg:pl-64 ringkas:lg:pl-[4.5rem]">
        <header class="sticky top-0 z-20 border-b border-line bg-surface">
            <div class="flex h-14 items-center gap-2 px-2 sm:px-4 lg:h-[calc(4rem-1px)] lg:px-8">
                <button type="button" class="btn btn-icon lg:hidden" data-modal-open="menu-navigasi" aria-label="Buka menu">
                    <x-icon name="menu" />
                </button>
                <a href="{{ route('dashboard') }}" class="flex min-w-0 items-center gap-2.5 lg:hidden">
                    <x-logo class="size-8" />
                    <span class="truncate text-sm font-bold text-ink">Majelis Madya Subak</span>
                </a>

                <nav class="hidden min-w-0 items-center gap-2 text-sm lg:flex" aria-label="Posisi halaman">
                    @hasSection('kelompok')
                        <span class="shrink-0 text-muted">@yield('kelompok')</span>
                        <x-icon name="chevron-right" class="size-3.5 text-line-strong" />
                    @endif
                    <span class="truncate font-semibold text-ink" aria-current="page">@yield('title', 'Dashboard')</span>
                </nav>

                <details class="relative ml-auto" data-menu>
                    <summary class="flex min-h-10 list-none items-center gap-2.5 rounded-control px-2 hover:bg-canvas" aria-label="Menu akun {{ $user->nama }}">
                        <span class="flex size-8 shrink-0 items-center justify-center rounded-full bg-brand-100 text-xs font-bold text-brand-800" aria-hidden="true">{{ $user->inisial() }}</span>
                        <span class="hidden max-w-52 text-left leading-tight md:block">
                            <span class="block truncate text-[0.8125rem] font-semibold text-ink">{{ $user->nama }}</span>
                            <span class="block text-xs text-muted">{{ $user->role?->nama ?? '-' }}</span>
                        </span>
                        <x-icon name="chevron-down" class="size-4 text-muted" />
                    </summary>
                    <div class="menu-panel">
                        <div class="mb-1.5 border-b border-line px-3 pt-1.5 pb-3">
                            <p class="text-sm font-semibold break-words text-ink">{{ $user->nama }}</p>
                            <p class="meta">{{ $user->role?->nama ?? '-' }}, {{ $user->username }}</p>
                        </div>
                        @can('profil.password')
                            <a href="{{ route('profil.password.edit') }}" class="nav-link" aria-current="{{ $aktif('profil.*') }}">
                                <x-icon name="key" />Ganti Password
                            </a>
                        @endcan
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="nav-link"><x-icon name="log-out" />Keluar</button>
                        </form>
                    </div>
                </details>
            </div>
        </header>

        <main id="konten" tabindex="-1" class="mx-auto w-full max-w-7xl px-4 pt-6 pb-28 outline-none sm:px-6 md:pb-12 lg:px-8 lg:pt-8">
            <x-flash class="mb-5" />
            @yield('content')
        </main>
    </div>

    {{-- Bilah bawah ponsel (< 768px): tindakan harian dalam jangkauan ibu jari --}}
    <nav class="fixed inset-x-0 bottom-0 z-30 grid auto-cols-fr grid-flow-col border-t border-line bg-surface pb-[env(safe-area-inset-bottom)] md:hidden" aria-label="Pintasan">
        @foreach ($tab as [, $rute, $ikon, $label, $pola])
            <a href="{{ route($rute) }}" class="tabbar-link" aria-current="{{ $aktif(...$pola) }}">
                <x-icon :name="$ikon" />{{ $label }}
            </a>
        @endforeach
    </nav>

    {{-- Laci navigasi (< 1024px) --}}
    <dialog id="menu-navigasi" data-modal aria-label="Menu navigasi" class="drawer">
        <div class="flex items-center gap-3 border-b border-line p-4">
            <x-logo class="size-10" />
            <p class="flex-1 text-[0.8125rem] leading-tight font-bold text-ink">Majelis Madya Subak<br>Kabupaten Badung</p>
            <button type="button" data-modal-close class="btn btn-icon" aria-label="Tutup menu"><x-icon name="x" /></button>
        </div>
        <x-nav-menu class="px-3 py-5" aria-label="Menu utama" />
    </dialog>
</body>
</html>
