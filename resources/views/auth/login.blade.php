@extends('layouts.publik')

@section('title', 'Masuk | ' . config('app.name'))

@section('content')
    <main class="mx-auto flex w-full max-w-[26rem] flex-1 flex-col justify-center px-5 py-10">
        <a href="{{ route('beranda') }}" class="mb-8 inline-flex min-h-8 items-center gap-1.5 self-start text-sm font-semibold text-brand-700 hover:underline">
            <x-icon name="arrow-left" class="size-4" />Halaman awal
        </a>

        <x-kop ringkas />

        <h1 class="page-title mt-7">Masuk ke sistem</h1>
        <p class="mt-1.5 text-sm">Sistem Digital Penomoran dan Pengarsipan Surat</p>

        <x-flash class="mt-5" />
        <x-daftar-galat :pesan="$errors->get('username')" class="mt-5" />

        <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-5" data-submit-once>
            @csrf

            <div>
                <label for="username" class="field-label">Username</label>
                <input id="username" name="username" type="text" value="{{ old('username') }}" required maxlength="50"
                       autocomplete="username" autocapitalize="none" spellcheck="false" autofocus class="field-input"
                       @error('username') aria-invalid="true" @enderror>
            </div>

            <x-password-input name="password" label="Password" autocomplete="current-password" :wajib="false" />

            <label class="flex min-h-8 cursor-pointer items-center gap-2.5 text-sm">
                <input id="remember" name="remember" type="checkbox" value="1" @checked(old('remember')) class="size-4 accent-brand-700">
                Ingat saya di perangkat ini
            </label>

            <button type="submit" class="btn btn-primary btn-lg w-full" data-loading-text="Memproses…">Masuk</button>
        </form>

        <p class="meta mt-6 border-t border-line pt-4">Lupa password atau belum punya akun? Hubungi Administrator Majelis.</p>
    </main>
@endsection
