<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('code') — {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex items-center justify-center p-4">
    <div class="max-w-md w-full bg-white rounded-xl border border-slate-200 p-6 text-center">
        <p class="text-4xl font-bold text-[#173F33]">@yield('code')</p>
        <h1 class="mt-2 text-lg font-semibold text-slate-900">@yield('title')</h1>
        <p class="mt-2 text-sm text-slate-600">@yield('message')</p>
        <div class="mt-6">
            <a href="{{ auth()->check() ? route('dashboard') : route('login') }}"
               class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-lg bg-[#173F33] hover:bg-[#123329] text-white text-sm font-medium transition">
                Kembali ke {{ auth()->check() ? 'Dashboard' : 'Halaman Login' }}
            </a>
        </div>
    </div>
</body>
</html>