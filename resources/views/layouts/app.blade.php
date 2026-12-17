<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Dashboard') — {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen">
    @php
        $user = auth()->user();
        $is = fn (string $pattern) => request()->routeIs($pattern);
        $urlAtauKosong = fn (string $name) => Route::has($name) ? route($name) : '#';
    @endphp

    <div class="min-h-screen flex flex-col lg:flex-row">
        {{-- Sidebar Desktop (>= 1024px) --}}
        <aside class="hidden lg:flex lg:flex-col lg:w-64 lg:fixed lg:inset-y-0 bg-[#173F33] text-white">
            <div class="px-6 py-5 border-b border-white/10">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-amber-500/20 border border-amber-400/40 flex items-center justify-center font-bold text-amber-300 text-sm shrink-0">
                        MMS
                    </div>
                    <div class="min-w-0">
                        <p class="font-semibold text-sm leading-tight truncate">SiSurat MMS</p>
                        <p class="text-[11px] text-emerald-200/80 leading-tight mt-0.5">Majelis Madya Subak Badung</p>
                    </div>
                </div>
            </div>

            <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto" aria-label="Navigasi Utama">
                <a href="{{ route('dashboard') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ $is('dashboard') ? 'bg-white/15 text-white' : 'text-emerald-100 hover:bg-white/10' }}">
                    <span>Dashboard</span>
                </a>

                <a href="{{ $urlAtauKosong('surat-keluar.create') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ $is('surat-keluar.*') ? 'bg-white/15 text-white' : 'text-emerald-100 hover:bg-white/10' }} {{ !Route::has('surat-keluar.create') ? 'opacity-50 pointer-events-none' : '' }}">
                    <span>Ajukan Nomor</span>
                </a>

                <a href="{{ $urlAtauKosong('surat-masuk.create') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ $is('surat-masuk.*') ? 'bg-white/15 text-white' : 'text-emerald-100 hover:bg-white/10' }} {{ !Route::has('surat-masuk.create') ? 'opacity-50 pointer-events-none' : '' }}">
                    <span>Catat Surat Masuk</span>
                </a>

                <a href="{{ $urlAtauKosong('arsip.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ $is('arsip.*') ? 'bg-white/15 text-white' : 'text-emerald-100 hover:bg-white/10' }} {{ !Route::has('arsip.index') ? 'opacity-50 pointer-events-none' : '' }}">
                    <span>Arsip Surat</span>
                </a>

                @can('pengguna.kelola')
                    <div class="pt-4 mt-4 border-t border-white/10">
                        <p class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-emerald-300/70">
                            Administrasi
                        </p>
                        <a href="{{ $urlAtauKosong('pengguna.index') }}"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ $is('pengguna.*') ? 'bg-white/15 text-white' : 'text-emerald-100 hover:bg-white/10' }} {{ !Route::has('pengguna.index') ? 'opacity-50 pointer-events-none' : '' }}">
                            <span>Kelola Pengguna</span>
                        </a>
                    </div>
                @endcan
            </nav>

            <div class="p-4 border-t border-white/10 text-xs text-emerald-200/80">
                <p class="font-medium text-white truncate">{{ $user->nama }}</p>
                <p class="mt-0.5">{{ $user->role?->nama ?? '-' }}</p>
            </div>
        </aside>

        {{-- Area Konten Utama --}}
        <div class="flex-1 flex flex-col lg:pl-64 pb-20 lg:pb-0">
            {{-- Topbar --}}
            <header class="sticky top-0 z-20 bg-white border-b border-slate-200 px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="lg:hidden w-8 h-8 rounded-lg bg-[#173F33] text-amber-300 flex items-center justify-center font-bold text-xs shrink-0">
                        MMS
                    </div>
                    <h1 class="text-lg sm:text-xl font-semibold text-slate-900 truncate">
                        @yield('page_title', 'Dashboard')
                    </h1>
                </div>

                <div class="flex items-center gap-3">
                    <div class="hidden sm:block text-right">
                        <p class="text-sm font-medium text-slate-900 leading-tight">{{ $user->nama }}</p>
                        <p class="text-xs text-slate-500">{{ $user->role?->nama ?? '-' }}</p>
                    </div>

                    <a href="{{ route('profil.password.edit') }}"
                       class="hidden sm:inline-flex items-center px-3 py-2 text-xs font-medium rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-100 transition">
                        Ganti Password
                    </a>

                    <form method="POST" action="{{ route('logout') }}" class="hidden sm:inline">
                        @csrf
                        <button type="submit"
                                class="inline-flex items-center px-3 py-2 text-xs font-medium rounded-lg bg-slate-100 text-slate-700 hover:bg-red-50 hover:text-red-700 transition cursor-pointer">
                            Keluar
                        </button>
                    </form>
                </div>
            </header>

            {{-- Flash Message --}}
            <main class="flex-1 px-4 sm:px-6 py-6 max-w-6xl w-full mx-auto">
                @if (session('status'))
                    <div id="flash-status" role="status"
                         class="mb-5 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 flex items-center justify-between gap-3">
                        <span>{{ session('status') }}</span>
                        <button type="button" onclick="this.parentElement.remove()" class="text-emerald-700 hover:text-emerald-900 font-semibold px-1 cursor-pointer">&times;</button>
                    </div>
                @endif

                @if (session('error'))
                    <div role="alert"
                         class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    {{-- Navigasi Bawah Mobile (< 1024px) --}}
    <nav class="lg:hidden fixed bottom-0 inset-x-0 z-30 bg-white border-t border-slate-200 px-2 py-1.5 grid grid-cols-4 gap-1" aria-label="Navigasi Mobile">
        <a href="{{ route('dashboard') }}"
           class="flex flex-col items-center justify-center min-h-[44px] rounded-lg text-[11px] font-medium {{ $is('dashboard') ? 'text-[#173F33] bg-emerald-50' : 'text-slate-600' }}">
            <span>Dashboard</span>
        </a>

        <a href="{{ $urlAtauKosong('surat-keluar.create') }}"
           class="flex flex-col items-center justify-center min-h-[44px] rounded-lg text-[11px] font-semibold bg-[#173F33] text-white {{ !Route::has('surat-keluar.create') ? 'opacity-50 pointer-events-none' : '' }}">
            <span>+ Nomor</span>
        </a>

        <a href="{{ $urlAtauKosong('arsip.index') }}"
           class="flex flex-col items-center justify-center min-h-[44px] rounded-lg text-[11px] font-medium {{ $is('arsip.*') ? 'text-[#173F33] bg-emerald-50' : 'text-slate-600' }} {{ !Route::has('arsip.index') ? 'opacity-50 pointer-events-none' : '' }}">
            <span>Arsip</span>
        </a>

        <button type="button" onclick="document.getElementById('mobile-account-sheet').classList.toggle('hidden')"
                class="flex flex-col items-center justify-center min-h-[44px] rounded-lg text-[11px] font-medium text-slate-600 cursor-pointer">
            <span>Akun</span>
        </button>
    </nav>

    {{-- Menu Akun Mobile --}}
    <div id="mobile-account-sheet" class="hidden lg:hidden fixed inset-0 z-40 bg-slate-900/40" onclick="if(event.target === this) this.classList.add('hidden')">
        <div class="absolute bottom-16 inset-x-3 bg-white rounded-xl shadow-lg border border-slate-200 p-4 space-y-2">
            <div class="pb-3 border-b border-slate-100">
                <p class="text-sm font-semibold text-slate-900">{{ $user->nama }}</p>
                <p class="text-xs text-slate-500">{{ $user->role?->nama ?? '-' }} ({{ $user->username }})</p>
            </div>

            @can('pengguna.kelola')
                <a href="{{ $urlAtauKosong('pengguna.index') }}"
                   class="block w-full text-left px-3 py-2.5 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-100 {{ !Route::has('pengguna.index') ? 'opacity-50 pointer-events-none' : '' }}">
                    Kelola Pengguna
                </a>
            @endcan

            <a href="{{ route('profil.password.edit') }}"
               class="block w-full text-left px-3 py-2.5 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-100">
                Ganti Password
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="w-full text-left px-3 py-2.5 rounded-lg text-sm font-medium text-red-700 hover:bg-red-50 cursor-pointer">
                    Keluar
                </button>
            </form>
        </div>
    </div>

    <script>
        const flash = document.getElementById('flash-status');
        if (flash) {
            setTimeout(() => flash.remove(), 5000);
        }
    </script>
    @stack('scripts')
</body>
</html>