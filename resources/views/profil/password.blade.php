@extends('layouts.app')

@section('title', 'Ganti Password')
@section('kelompok', 'Akun')

@section('content')
    <x-page-header title="Ganti Password" description="Setelah diganti, sesi akun Anda di perangkat lain otomatis dikeluarkan." />

    <form method="POST" action="{{ route('profil.password.update') }}" class="panel panel-body max-w-xl space-y-5" data-submit-once>
        @csrf
        @method('PUT')
        <input type="text" name="username" value="{{ auth()->user()->username }}" autocomplete="username" hidden>

        <x-password-input name="password_saat_ini" label="Password saat ini" autocomplete="current-password" />
        <x-password-input name="password_baru" label="Password baru" minlength="8"
                          hint="Minimal 8 karakter, mengandung huruf dan angka, dan berbeda dari password saat ini." />
        <x-password-input name="password_baru_confirmation" label="Konfirmasi password baru" minlength="8" />

        <div class="form-actions">
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary" data-loading-text="Menyimpan…">Simpan password</button>
        </div>
    </form>
@endsection
