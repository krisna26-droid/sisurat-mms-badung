<!DOCTYPE html>
<html lang="id">
<head>
    <x-dokumen-head :title="trim($__env->yieldContent('code') . ' ' . $__env->yieldContent('title')) . ' | ' . config('app.name', 'SiSurat MMS Badung')" :js="false" />
</head>
<body class="flex min-h-dvh flex-col justify-center bg-surface px-5 py-10">
    @php
        try { $masuk = auth()->check(); } catch (\Throwable) { $masuk = false; }
    @endphp
    <main class="mx-auto w-full max-w-md">
        <x-kop ringkas />
        <p class="meta mt-7 font-semibold">Kode @yield('code')</p>
        <h1 class="page-title mt-1">@yield('title')</h1>
        <p class="mt-3 text-sm">@yield('message')</p>
        <div class="mt-7 flex flex-wrap gap-2">
            <a href="{{ $masuk ? route('dashboard') : route('beranda') }}" class="btn btn-primary">{{ $masuk ? 'Ke Dashboard' : 'Ke Halaman Awal' }}</a>
            <a href="javascript:history.back()" class="btn btn-secondary">Kembali</a>
        </div>
    </main>
</body>
</html>
