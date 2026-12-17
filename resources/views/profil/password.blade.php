@extends('layouts.app')

@section('title', 'Ganti Password')
@section('page_title', 'Ganti Password')

@section('content')
    <div class="max-w-lg bg-white rounded-xl border border-slate-200 p-6">
        <p class="text-sm text-slate-600 mb-5">
            Password minimal <strong>8 karakter</strong> serta mengandung <strong>huruf dan angka</strong>. Setelah diperbarui, sesi di perangkat lain akan otomatis dikeluarkan.
        </p>

        <form method="POST" action="{{ route('profil.password.update') }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="password_saat_ini" class="block text-sm font-medium text-slate-700 mb-1">
                    Password Saat Ini <span class="text-red-600">*</span>
                </label>
                <input id="password_saat_ini" name="password_saat_ini" type="password" required
                       class="w-full rounded-lg border {{ $errors->has('password_saat_ini') ? 'border-red-400' : 'border-slate-300' }} px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#173F33]/30 focus:border-[#173F33]">
                @error('password_saat_ini')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_baru" class="block text-sm font-medium text-slate-700 mb-1">
                    Password Baru <span class="text-red-600">*</span>
                </label>
                <input id="password_baru" name="password_baru" type="password" required minlength="8"
                       class="w-full rounded-lg border {{ $errors->has('password_baru') ? 'border-red-400' : 'border-slate-300' }} px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#173F33]/30 focus:border-[#173F33]">
                @error('password_baru')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_baru_confirmation" class="block text-sm font-medium text-slate-700 mb-1">
                    Konfirmasi Password Baru <span class="text-red-600">*</span>
                </label>
                <input id="password_baru_confirmation" name="password_baru_confirmation" type="password" required minlength="8"
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#173F33]/30 focus:border-[#173F33]">
            </div>

            <div class="pt-2 flex items-center gap-3">
                <button type="submit"
                        class="min-h-[44px] px-5 py-2.5 rounded-lg bg-[#173F33] hover:bg-[#123329] text-white text-sm font-medium transition cursor-pointer">
                    Simpan Password
                </button>
                <a href="{{ route('dashboard') }}"
                   class="min-h-[44px] inline-flex items-center px-4 py-2.5 rounded-lg border border-slate-300 text-slate-700 text-sm font-medium hover:bg-slate-50 transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection