@extends('layouts.app')

@section('title', 'Ganti Password')

@section('content')
    <x-page-header title="Ganti Password" description="Setelah diganti, sesi akun Anda di perangkat lain otomatis dikeluarkan." />

    <form method="POST" action="{{ route('profil.password.update') }}" class="card card-body max-w-lg space-y-5" data-submit-once>
        @csrf
        @method('PUT')

        @foreach ([
            ['password_saat_ini', 'Password saat ini', 'current-password', null],
            ['password_baru', 'Password baru', 'new-password', 'Minimal 8 karakter, mengandung huruf dan angka, dan berbeda dari password saat ini.'],
            ['password_baru_confirmation', 'Konfirmasi password baru', 'new-password', null],
        ] as [$nama, $label, $autocomplete, $petunjuk])
            <div>
                <label for="{{ $nama }}" class="field-label">{{ $label }} <span class="required-mark">*</span></label>
                <div class="relative">
                    <input id="{{ $nama }}" name="{{ $nama }}" type="password" required @if ($nama !== 'password_saat_ini') minlength="8" @endif
                           autocomplete="{{ $autocomplete }}" class="field-input pr-24"
                           @error($nama) aria-invalid="true" aria-describedby="{{ $nama }}-error" @enderror>
                    <button type="button" data-toggle-password="{{ $nama }}" aria-pressed="false"
                            class="absolute inset-y-0 right-0 cursor-pointer px-3 text-xs font-medium text-slate-500 hover:text-slate-900">
                        <span data-toggle-label>Tampilkan</span>
                    </button>
                </div>
                @if ($petunjuk)
                    <p class="field-hint">{{ $petunjuk }}</p>
                @endif
                <x-field-error :name="$nama" />
            </div>
        @endforeach

        <div class="flex flex-col-reverse gap-2 border-t border-slate-100 pt-5 sm:flex-row sm:justify-end">
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary" data-loading-text="Menyimpan…">Simpan password</button>
        </div>
    </form>
@endsection
