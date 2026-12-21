<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('code') @yield('title') — {{ config('app.name', 'SiSurat MMS Badung') }}</title>
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-800 antialiased">
    <main class="flex min-h-screen items-center justify-center p-4">
        <div class="card w-full max-w-md p-6 sm:p-8">
            <div class="flex items-center gap-3">
                <span class="flex size-10 shrink-0 items-center justify-center rounded-lg bg-brand-800 text-[11px] font-bold tracking-wide text-amber-300">MMS</span>
                <p class="nomor-surat text-sm font-semibold text-slate-400">Kode @yield('code')</p>
            </div>
            <h1 class="mt-5 text-lg font-semibold text-slate-900">@yield('title')</h1>
            <p class="mt-2 text-sm text-slate-600">@yield('message')</p>
            <div class="mt-6 flex flex-wrap gap-2">
                <a href="javascript:history.back()" class="btn btn-secondary">Kembali</a>
                @php
                    try { $masuk = auth()->check(); } catch (\Throwable) { $masuk = false; }
                @endphp
                <a href="{{ $masuk ? route('dashboard') : route('login') }}" class="btn btn-primary">
                    {{ $masuk ? 'Ke Dashboard' : 'Ke Halaman Login' }}
                </a>
            </div>
        </div>
    </main>
</body>
</html>
