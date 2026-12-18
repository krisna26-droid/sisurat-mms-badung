@extends('layouts.app')

@section('title', $isEdit ? 'Ubah Pengguna' : 'Tambah Pengguna')
@section('page_title', $isEdit ? 'Ubah Pengguna' : 'Tambah Pengguna')

@section('content')
    <div class="max-w-lg bg-white rounded-xl border border-slate-200 p-6">
        <form method="POST"
              action="{{ $isEdit ? route('pengguna.update', $pengguna) : route('pengguna.store') }}"
              class="space-y-4">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <div>
                <label for="nama" class="block text-sm font-medium text-slate-700 mb-1">
                    Nama Lengkap <span class="text-red-600">*</span>
                </label>
                <input id="nama" name="nama" type="text" value="{{ old('nama', $pengguna->nama) }}"
                       required minlength="3" maxlength="100"
                       class="w-full rounded-lg border {{ $errors->has('nama') ? 'border-red-400' : 'border-slate-300' }} px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#173F33]/30 focus:border-[#173F33]">
                @error('nama')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="username" class="block text-sm font-medium text-slate-700 mb-1">
                    Username <span class="text-red-600">*</span>
                </label>
                @if ($isEdit)
                    <input id="username" type="text" value="{{ $pengguna->username }}" disabled
                           class="w-full rounded-lg border border-slate-200 bg-slate-100 px-3.5 py-2.5 text-sm text-slate-500 font-mono">
                    <p class="mt-1 text-xs text-slate-500">Username tidak dapat diubah setelah dibuat.</p>
                @else
                    <input id="username" name="username" type="text" value="{{ old('username') }}"
                           required minlength="4" maxlength="50"
                           class="w-full rounded-lg border {{ $errors->has('username') ? 'border-red-400' : 'border-slate-300' }} px-3.5 py-2.5 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-[#173F33]/30 focus:border-[#173F33]">
                    <p class="mt-1 text-xs text-slate-500">Hanya huruf kecil, angka, titik (.), dan garis bawah (_).</p>
                    @error('username')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                @endif
            </div>

            <div>
                <label for="role_id" class="block text-sm font-medium text-slate-700 mb-1">
                    Peran <span class="text-red-600">*</span>
                </label>
                <select id="role_id" name="role_id" required
                        class="w-full rounded-lg border {{ $errors->has('role_id') ? 'border-red-400' : 'border-slate-300' }} bg-white px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#173F33]/30 focus:border-[#173F33]">
                    <option value="">-- Pilih Peran --</option>
                    @foreach ($roles as $role)
                        <option value="{{ $role->id }}" @selected((int) old('role_id', $pengguna->role_id) === $role->id)>
                            {{ $role->nama }}
                        </option>
                    @endforeach
                </select>
                @error('role_id')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            @unless ($isEdit)
                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700 mb-1">
                        Password Awal <span class="text-red-600">*</span>
                    </label>
                    <input id="password" name="password" type="password" required minlength="8"
                           class="w-full rounded-lg border {{ $errors->has('password') ? 'border-red-400' : 'border-slate-300' }} px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#173F33]/30 focus:border-[#173F33]">
                    <p class="mt-1 text-xs text-slate-500">Minimal 8 karakter, mengandung huruf dan angka.</p>
                    @error('password')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-1">
                        Konfirmasi Password <span class="text-red-600">*</span>
                    </label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required minlength="8"
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#173F33]/30 focus:border-[#173F33]">
                </div>
            @endunless

            <div class="pt-2 flex items-center gap-3">
                <button type="submit"
                        class="min-h-[44px] px-5 py-2.5 rounded-lg bg-[#173F33] hover:bg-[#123329] text-white text-sm font-medium transition cursor-pointer">
                    {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Pengguna' }}
                </button>
                <a href="{{ route('pengguna.index') }}"
                   class="min-h-[44px] inline-flex items-center px-4 py-2.5 rounded-lg border border-slate-300 text-slate-700 text-sm font-medium hover:bg-slate-50 transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection