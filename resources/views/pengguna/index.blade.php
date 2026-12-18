@extends('layouts.app')

@section('title', 'Kelola Pengguna')
@section('page_title', 'Kelola Pengguna')

@section('content')
    <div class="space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <form method="GET" action="{{ route('pengguna.index') }}" class="flex gap-2 w-full sm:max-w-sm">
                <input type="search" name="q" value="{{ $q }}" placeholder="Cari nama atau username..."
                       class="flex-1 rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#173F33]/30 focus:border-[#173F33]">
                <button type="submit"
                        class="min-h-[40px] px-4 rounded-lg border border-slate-300 bg-white text-sm font-medium text-slate-700 hover:bg-slate-50 cursor-pointer">
                    Cari
                </button>
            </form>

            <a href="{{ route('pengguna.create') }}"
               class="inline-flex items-center justify-center min-h-[44px] px-4 py-2.5 rounded-lg bg-[#173F33] hover:bg-[#123329] text-white text-sm font-medium transition shrink-0">
                + Tambah Pengguna
            </a>
        </div>

        @if ($errors->any())
            <div role="alert" class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Tabel Desktop --}}
        <div class="hidden md:block bg-white rounded-xl border border-slate-200 overflow-hidden">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Nama</th>
                        <th class="px-4 py-3 font-semibold">Username</th>
                        <th class="px-4 py-3 font-semibold">Peran</th>
                        <th class="px-4 py-3 font-semibold">Status</th>
                        <th class="px-4 py-3 font-semibold">Login Terakhir</th>
                        <th class="px-4 py-3 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($users as $item)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 py-3 font-medium text-slate-900">{{ $item->nama }}</td>
                            <td class="px-4 py-3 text-slate-600 font-mono text-xs">{{ $item->username }}</td>
                            <td class="px-4 py-3">{{ $item->role?->nama ?? '-' }}</td>
                            <td class="px-4 py-3">
                                @if ($item->is_active)
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">Aktif</span>
                                @else
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-600 border border-slate-200">Nonaktif</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-slate-500 text-xs">
                                {{ $item->last_login_at ? $item->last_login_at->translatedFormat('d M Y H:i') . ' WITA' : 'Belum pernah' }}
                            </td>
                            <td class="px-4 py-3 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('pengguna.edit', $item) }}"
                                       class="px-2.5 py-1.5 rounded-md border border-slate-300 text-xs font-medium text-slate-700 hover:bg-slate-100">
                                        Ubah
                                    </a>

                                    <button type="button"
                                            onclick="bukaModalReset({{ $item->id }}, @js($item->username))"
                                            class="px-2.5 py-1.5 rounded-md border border-amber-300 bg-amber-50 text-xs font-medium text-amber-800 hover:bg-amber-100 cursor-pointer">
                                        Reset Password
                                    </button>

                                    <form method="POST" action="{{ route('pengguna.status', $item) }}"
                                          onsubmit="return confirm('{{ $item->is_active ? 'Nonaktifkan akun ' . $item->username . '?' : 'Aktifkan kembali akun ' . $item->username . '?' }}');">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="px-2.5 py-1.5 rounded-md text-xs font-medium cursor-pointer {{ $item->is_active ? 'border border-red-200 bg-red-50 text-red-700 hover:bg-red-100' : 'border border-emerald-200 bg-emerald-50 text-emerald-700 hover:bg-emerald-100' }}">
                                            {{ $item->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-slate-500">
                                Tidak ada pengguna yang cocok dengan pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Kartu Mobile --}}
        <div class="md:hidden space-y-3">
            @forelse ($users as $item)
                <div class="bg-white rounded-xl border border-slate-200 p-4 space-y-3">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <p class="font-semibold text-slate-900">{{ $item->nama }}</p>
                            <p class="text-xs text-slate-500 font-mono">{{ $item->username }} · {{ $item->role?->nama ?? '-' }}</p>
                        </div>
                        @if ($item->is_active)
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">Aktif</span>
                        @else
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-600 border border-slate-200">Nonaktif</span>
                        @endif
                    </div>

                    <p class="text-xs text-slate-500">
                        Login terakhir: {{ $item->last_login_at ? $item->last_login_at->translatedFormat('d M Y H:i') . ' WITA' : 'Belum pernah' }}
                    </p>

                    <div class="flex flex-wrap gap-2 pt-2 border-t border-slate-100">
                        <a href="{{ route('pengguna.edit', $item) }}"
                           class="px-3 py-2 rounded-lg border border-slate-300 text-xs font-medium text-slate-700">
                            Ubah
                        </a>
                        <button type="button"
                                onclick="bukaModalReset({{ $item->id }}, @js($item->username))"
                                class="px-3 py-2 rounded-lg border border-amber-300 bg-amber-50 text-xs font-medium text-amber-800 cursor-pointer">
                            Reset Password
                        </button>
                        <form method="POST" action="{{ route('pengguna.status', $item) }}"
                              onsubmit="return confirm('{{ $item->is_active ? 'Nonaktifkan akun ' . $item->username . '?' : 'Aktifkan kembali akun ' . $item->username . '?' }}');">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                    class="px-3 py-2 rounded-lg text-xs font-medium cursor-pointer {{ $item->is_active ? 'border border-red-200 bg-red-50 text-red-700' : 'border border-emerald-200 bg-emerald-50 text-emerald-700' }}">
                                {{ $item->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-xl border border-slate-200 p-6 text-center text-sm text-slate-500">
                    Tidak ada pengguna yang cocok dengan pencarian.
                </div>
            @endforelse
        </div>

        <div>
            {{ $users->links() }}
        </div>
    </div>

    {{-- Modal Reset Password --}}
    <div id="modal-reset-password" class="hidden fixed inset-0 z-50 bg-slate-900/50 flex items-center justify-center p-4"
         onclick="if(event.target === this) tutupModalReset()">
        <div class="bg-white rounded-xl max-w-md w-full p-6 shadow-lg">
            <h2 class="text-lg font-semibold text-slate-900">Reset Password</h2>
            <p class="text-sm text-slate-600 mt-1">
                Isi password baru untuk akun <strong id="reset-username"></strong>. Semua sesi aktif milik akun ini akan diakhiri.
            </p>

            <form id="form-reset-password" method="POST" action="" class="mt-4 space-y-4">
                @csrf
                @method('PATCH')

                <div>
                    <label for="reset_password" class="block text-sm font-medium text-slate-700 mb-1">Password Baru <span class="text-red-600">*</span></label>
                    <input id="reset_password" name="password" type="password" required minlength="8"
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#173F33]/30 focus:border-[#173F33]">
                </div>

                <div>
                    <label for="reset_password_confirmation" class="block text-sm font-medium text-slate-700 mb-1">Konfirmasi Password <span class="text-red-600">*</span></label>
                    <input id="reset_password_confirmation" name="password_confirmation" type="password" required minlength="8"
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#173F33]/30 focus:border-[#173F33]">
                </div>

                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" onclick="tutupModalReset()"
                            class="min-h-[44px] px-4 py-2 rounded-lg border border-slate-300 text-sm font-medium text-slate-700 hover:bg-slate-50 cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                            class="min-h-[44px] px-4 py-2 rounded-lg bg-[#173F33] hover:bg-[#123329] text-sm font-medium text-white cursor-pointer">
                        Simpan Password
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function bukaModalReset(id, username) {
        const modal = document.getElementById('modal-reset-password');
        const form = document.getElementById('form-reset-password');
        document.getElementById('reset-username').textContent = username;
        form.action = "{{ url('/pengguna') }}/" + id + "/password";
        form.reset();
        modal.classList.remove('hidden');
    }

    function tutupModalReset() {
        document.getElementById('modal-reset-password').classList.add('hidden');
    }
</script>
@endpush