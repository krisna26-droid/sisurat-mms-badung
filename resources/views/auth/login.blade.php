<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#173f33">
    <title>Masuk — {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-800 antialiased">
    <main class="flex min-h-screen items-center justify-center p-4">
        <div class="w-full max-w-sm">
            <div class="mb-6 flex items-center gap-3">
                <span class="flex size-11 shrink-0 items-center justify-center rounded-lg bg-brand-800 text-xs font-bold tracking-wide text-amber-300">MMS</span>
                <div>
                    <p class="text-base font-semibold leading-tight text-slate-900">SiSurat MMS Badung</p>
                    <p class="text-xs text-slate-500">Majelis Madya Subak Kabupaten Badung</p>
                </div>
            </div>

            <div class="card p-6">
                <h1 class="text-lg font-semibold text-slate-900">Masuk</h1>
                <p class="mt-1 text-sm text-slate-500">Sistem penomoran dan pengarsipan surat.</p>

                @if (session('status'))
                    <div role="status" class="alert alert-success mt-4"><x-icon name="check-circle" /><p>{{ session('status') }}</p></div>
                @endif

                @error('username')
                    <div role="alert" class="alert alert-danger mt-4"><x-icon name="alert-circle" /><p>{{ $message }}</p></div>
                @enderror

                <form method="POST" action="{{ route('login.store') }}" class="mt-5 space-y-4" data-submit-once>
                    @csrf

                    <div>
                        <label for="username" class="field-label">Username</label>
                        <input id="username" name="username" type="text" value="{{ old('username') }}" required maxlength="50"
                               autocomplete="username" autocapitalize="none" spellcheck="false" autofocus class="field-input"
                               @error('username') aria-invalid="true" @enderror>
                    </div>

                    <div>
                        <label for="password" class="field-label">Password</label>
                        <div class="relative">
                            <input id="password" name="password" type="password" required autocomplete="current-password" class="field-input pr-24"
                                   @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
                            <button type="button" data-toggle-password="password" aria-pressed="false"
                                    class="absolute inset-y-0 right-0 cursor-pointer px-3 text-xs font-medium text-slate-500 hover:text-slate-900">
                                <span data-toggle-label>Tampilkan</span>
                            </button>
                        </div>
                        <x-field-error name="password" />
                    </div>

                    <label class="flex items-center gap-2 text-sm text-slate-600">
                        <input id="remember" name="remember" type="checkbox" value="1" @checked(old('remember')) class="size-4 rounded border-slate-300 accent-brand-800">
                        Ingat saya di perangkat ini
                    </label>

                    <button type="submit" class="btn btn-primary btn-lg w-full" data-loading-text="Memproses…">Masuk</button>
                </form>
            </div>

            <p class="mt-5 text-center text-xs text-slate-500">Lupa password atau belum punya akun? Hubungi Administrator Majelis.</p>
        </div>
    </main>
</body>
</html>
