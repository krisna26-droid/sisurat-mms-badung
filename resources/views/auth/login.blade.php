<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Masuk — {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-800 antialiased min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            {{-- Header Lembaga --}}
            <div class="bg-[#173F33] px-6 py-6 text-center text-white">
                <div class="w-12 h-12 rounded-xl bg-amber-500/20 border border-amber-400/40 text-amber-300 font-bold text-base flex items-center justify-center mx-auto mb-3">
                    MMS
                </div>
                <h1 class="text-lg font-semibold leading-snug">Sistem Penomoran &amp; Pengarsipan Surat</h1>
                <p class="text-xs text-emerald-200 mt-1">Majelis Madya Subak Kabupaten Badung</p>
            </div>

            <div class="p-6">
                @if (session('status'))
                    <div role="status" class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-3.5 py-2.5 text-sm text-emerald-800">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.store') }}" class="space-y-4" onsubmit="const b=this.querySelector('button[type=submit]');b.disabled=true;b.textContent='Memproses...';">
                    @csrf

                    <div>
                        <label for="username" class="block text-sm font-medium text-slate-700 mb-1">
                            Username <span class="text-red-600">*</span>
                        </label>
                        <input id="username" name="username" type="text" value="{{ old('username') }}"
                               required maxlength="50" autocomplete="username" autofocus
                               class="w-full rounded-lg border {{ $errors->has('username') ? 'border-red-400' : 'border-slate-300' }} px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#173F33]/30 focus:border-[#173F33]">
                        @error('username')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-slate-700 mb-1">
                            Password <span class="text-red-600">*</span>
                        </label>
                        <div class="relative">
                            <input id="password" name="password" type="password"
                                   required autocomplete="current-password"
                                   class="w-full rounded-lg border {{ $errors->has('password') ? 'border-red-400' : 'border-slate-300' }} px-3.5 py-2.5 pr-20 text-sm focus:outline-none focus:ring-2 focus:ring-[#173F33]/30 focus:border-[#173F33]">
                            <button type="button" onclick="togglePassword('password', this)"
                                    class="absolute inset-y-0 right-0 px-3 text-xs font-medium text-slate-500 hover:text-slate-800 cursor-pointer">
                                Tampilkan
                            </button>
                        </div>
                        @error('password')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center">
                        <input id="remember" name="remember" type="checkbox" value="1" @checked(old('remember'))
                               class="h-4 w-4 rounded border-slate-300 text-[#173F33] focus:ring-[#173F33]">
                        <label for="remember" class="ml-2 text-sm text-slate-600">Ingat saya</label>
                    </div>

                    <button type="submit"
                            class="w-full min-h-[44px] rounded-lg bg-[#173F33] hover:bg-[#123329] text-white font-medium text-sm px-4 py-2.5 transition cursor-pointer disabled:opacity-60">
                        Masuk
                    </button>
                </form>

                <p class="mt-5 text-center text-xs text-slate-500">
                    Lupa password atau belum punya akun? Hubungi Administrator Majelis.
                </p>
            </div>
        </div>
    </div>

    <script>
        function togglePassword(id, btn) {
            const input = document.getElementById(id);
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            btn.textContent = isHidden ? 'Sembunyikan' : 'Tampilkan';
        }
    </script>
</body>
</html>