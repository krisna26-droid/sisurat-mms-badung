{{-- Kerangka halaman publik (sebelum masuk): halaman pembuka dan login. --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <x-dokumen-head :title="trim($__env->yieldContent('title'))" />
</head>
<body class="flex min-h-dvh flex-col bg-surface">
    @yield('content')

    <footer class="border-t border-line">
        <div class="mx-auto w-full max-w-5xl px-5 py-5 text-[0.8125rem] text-muted sm:px-8">
            &copy; {{ now()->year }} Majelis Madya Subak Kabupaten Badung
        </div>
    </footer>
</body>
</html>
