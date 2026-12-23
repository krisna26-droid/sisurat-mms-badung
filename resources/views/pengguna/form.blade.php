@extends('layouts.app')

@section('title', $isEdit ? 'Ubah Pengguna' : 'Tambah Pengguna')

@section('kelompok', 'Administrasi')

@section('content')
    <x-page-header :title="$isEdit ? 'Ubah Pengguna' : 'Tambah Pengguna'"
                   :description="$isEdit ? 'Username bersifat permanen. Password diatur lewat tombol Reset password di daftar pengguna.' : 'Akun baru langsung aktif dan dapat dipakai masuk.'"
                   :back="route('pengguna.index')" back-label="Daftar pengguna" />

    <form method="POST" action="{{ $isEdit ? route('pengguna.update', $pengguna) : route('pengguna.store') }}"
          class="panel panel-body max-w-2xl space-y-5" data-submit-once>
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div>
            <label for="nama" class="field-label">Nama lengkap <span class="required-mark">*</span></label>
            <input id="nama" name="nama" type="text" value="{{ old('nama', $pengguna->nama) }}" required minlength="3" maxlength="100"
                   autocomplete="off" class="field-input" @error('nama') aria-invalid="true" aria-describedby="nama-error" @enderror>
            <x-field-error name="nama" />
        </div>

        <div>
            <label for="username" class="field-label">Username @unless ($isEdit)<span class="required-mark">*</span>@endunless</label>
            @if ($isEdit)
                <input id="username" type="text" value="{{ $pengguna->username }}" disabled class="field-input">
                <p class="field-hint">Username tidak dapat diubah setelah dibuat.</p>
            @else
                <input id="username" name="username" type="text" value="{{ old('username') }}" required minlength="4" maxlength="50"
                       pattern="[a-z0-9._]+" autocomplete="off" autocapitalize="none" spellcheck="false" class="field-input"
                       @error('username') aria-invalid="true" aria-describedby="username-error" @enderror>
                <p class="field-hint">Huruf kecil, angka, titik (.) dan garis bawah (_). Contoh: kadek.sri</p>
                <x-field-error name="username" />
            @endif
        </div>

        <fieldset>
            <legend class="field-label">Peran <span class="required-mark">*</span></legend>
            <div class="grid gap-2 sm:grid-cols-2">
                @foreach ($roles as $role)
                    <label class="choice">
                        <input type="radio" name="role_id" value="{{ $role->id }}" required
                               @checked((int) old('role_id', $pengguna->role_id) === $role->id)>
                        <span>
                            <span class="block font-semibold">{{ $role->nama }}</span>
                            <span class="meta block font-normal">
                                {{ $role->slug === 'admin' ? 'Semua fitur, termasuk kelola pengguna dan pembatalan surat.' : 'Ajukan nomor, unggah berkas, catat surat masuk, lihat arsip.' }}
                            </span>
                        </span>
                    </label>
                @endforeach
            </div>
            <x-field-error name="role_id" />
        </fieldset>

        @unless ($isEdit)
            <div class="grid gap-5 sm:grid-cols-2">
                <x-password-input name="password" label="Password awal" minlength="8" />
                <x-password-input name="password_confirmation" label="Konfirmasi password" minlength="8" />
                <p class="field-hint -mt-3 sm:col-span-2">Minimal 8 karakter, mengandung huruf dan angka. Sampaikan kepada pengguna dan minta diganti setelah login pertama.</p>
            </div>
        @endunless

        <div class="form-actions">
            <a href="{{ route('pengguna.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary" data-loading-text="Menyimpan…">{{ $isEdit ? 'Simpan perubahan' : 'Tambah pengguna' }}</button>
        </div>
    </form>
@endsection
