{{--
    Menu utama. Dipakai bersama oleh sidebar desktop dan laci navigasi ponsel/tablet,
    sehingga susunan dan hak akses menu hanya diatur di satu tempat.
--}}
@php
    $aktif = fn (string ...$pola) => request()->routeIs(...$pola) ? 'page' : null;

    $kelompok = [
        '' => [
            ['dashboard.lihat', 'dashboard', 'home', 'Dashboard', ['dashboard']],
        ],
        'Surat' => [
            ['nomor.ajukan', 'surat-keluar.create', 'file-plus', 'Ajukan Nomor', ['surat-keluar.create']],
            ['surat-masuk.catat', 'surat-masuk.create', 'inbox', 'Catat Surat Masuk', ['surat-masuk.create']],
            ['arsip.lihat', 'arsip.index', 'archive', 'Arsip Surat', ['arsip.*', 'surat-keluar.show', 'surat-masuk.show']],
        ],
        'Administrasi' => [
            ['pengguna.kelola', 'pengguna.index', 'users', 'Kelola Pengguna', ['pengguna.*']],
        ],
    ];
@endphp

<nav {{ $attributes->merge(['class' => 'space-y-6']) }}>
    @foreach ($kelompok as $judul => $menu)
        @php $terlihat = array_filter($menu, fn ($m) => auth()->user()->can($m[0])); @endphp
        @continue($terlihat === [])
        <div>
            @if ($judul)
                <p class="nav-section ringkas:lg:sr-only">{{ $judul }}</p>
            @endif
            <ul class="space-y-0.5">
                @foreach ($terlihat as [, $rute, $ikon, $label, $pola])
                    <li>
                        <a href="{{ route($rute) }}" class="nav-link ringkas:lg:justify-center" title="{{ $label }}" aria-current="{{ $aktif(...$pola) }}">
                            <x-icon :name="$ikon" /><span class="ringkas:lg:sr-only">{{ $label }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    @endforeach
</nav>
