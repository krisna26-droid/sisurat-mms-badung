@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')

@section('content')
    <div class="space-y-6">
        <div class="bg-white rounded-xl border border-slate-200 p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="text-xs font-medium uppercase tracking-wider text-amber-700">{{ $user->role?->nama }}</p>
                <h2 class="text-xl font-semibold text-slate-900 mt-0.5">Halo, {{ $user->nama }}</h2>
                <p class="text-sm text-slate-500 mt-1">Selamat datang di Sistem Digital Penomoran dan Pengarsipan Surat Majelis Madya Subak Kabupaten Badung.</p>
            </div>

            <div class="flex flex-wrap gap-2.5">
                @if (Route::has('surat-keluar.create'))
                    <a href="{{ route('surat-keluar.create') }}"
                       class="inline-flex items-center justify-center min-h-[44px] px-4 py-2.5 rounded-lg bg-[#173F33] hover:bg-[#123329] text-white text-sm font-medium transition">
                        + Ajukan Nomor Surat
                    </a>
                @endif

                @if (Route::has('surat-masuk.create'))
                    <a href="{{ route('surat-masuk.create') }}"
                       class="inline-flex items-center justify-center min-h-[44px] px-4 py-2.5 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-sm font-medium transition">
                        Catat Surat Masuk
                    </a>
                @endif
            </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <h3 class="text-sm font-semibold text-slate-900">Status Akses RBAC Anda</h3>
            <p class="text-xs text-slate-500 mt-1">Ringkasan statistik dan daftar surat tertunda akan aktif setelah Modul Penomoran &amp; Arsip selesai dibangun.</p>
            <div class="mt-3 flex flex-wrap gap-2">
                @foreach ($user->role->permissions as $perm)
                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium bg-emerald-50 text-emerald-800 border border-emerald-200">
                        {{ $perm->slug }}
                    </span>
                @endforeach
            </div>
        </div>
    </div>
@endsection