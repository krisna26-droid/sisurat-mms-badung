@extends('layouts.publik')

@section('title', 'Sistem Digital Penomoran dan Pengarsipan Surat | Majelis Madya Subak Kabupaten Badung')

@section('content')
    <main class="mx-auto w-full max-w-5xl flex-1 px-5 pt-8 pb-14 sm:px-8 sm:pt-12">
        <x-kop />

        <x-flash class="mt-6" />

        <div class="mt-10 grid gap-x-16 gap-y-12 sm:mt-14 lg:grid-cols-[1.15fr_1fr]">
            <div>
                <h1 class="text-[1.75rem] leading-[1.2] font-bold tracking-[-0.015em] sm:text-[2.5rem]">
                    Sistem Digital Penomoran dan Pengarsipan Surat
                </h1>
                <p class="mt-5 max-w-[34rem] text-base leading-relaxed">
                    Platform administrasi digital untuk membantu proses penomoran surat secara otomatis serta pengelolaan
                    arsip surat masuk dan surat keluar secara lebih terstruktur, tertib, dan mudah diakses sesuai hak pengguna.
                </p>
                <a href="{{ route('login') }}" class="btn btn-primary btn-lg mt-8 w-full sm:w-auto">
                    MASUK KE SISTEM<x-icon name="arrow-right" />
                </a>
                <p class="meta mt-3">Khusus pengguna yang memiliki akun dari Administrator Majelis.</p>
            </div>

            <div class="space-y-10 lg:pt-2">
                {{-- Susunan nomor diambil dari konfigurasi penomoran yang benar-benar dipakai sistem --}}
                <section aria-labelledby="judul-format">
                    <h2 id="judul-format" class="section-title">Susunan nomor surat keluar</h2>
                    <dl class="mt-3 flex border-t-[3px] border-brand-500 bg-canvas">
                        @foreach ($bagianNomor as $bagian)
                            <div class="flex-1 border-l border-line px-3 py-4 first:border-l-0 sm:px-4">
                                <dd class="text-xl font-bold tabular-nums text-ink sm:text-2xl">{{ $bagian['nilai'] }}</dd>
                                <dt class="mt-1 text-xs text-muted sm:text-[0.8125rem]">{{ $bagian['label'] }}</dt>
                            </div>
                        @endforeach
                    </dl>
                    <p class="meta mt-2.5">Contoh: <span class="nomor-surat text-ink">{{ $contohNomor }}</span>. Nomor urut dimulai kembali setiap awal tahun.</p>
                </section>

                <section aria-labelledby="judul-layanan">
                    <h2 id="judul-layanan" class="section-title">Yang dikelola dalam sistem</h2>
                    <ul class="mt-3 divide-y divide-line border-y border-line text-sm">
                        @foreach ([
                            'file-plus' => 'Penomoran surat otomatis',
                            'inbox' => 'Pengelolaan surat masuk dan surat keluar',
                            'archive' => 'Penyimpanan dokumen secara digital',
                            'search' => 'Pencarian arsip surat',
                        ] as $ikon => $teks)
                            <li class="flex items-center gap-3 py-3 font-medium text-ink"><x-icon :name="$ikon" class="size-[1.125rem] text-brand-600" />{{ $teks }}</li>
                        @endforeach
                    </ul>
                </section>
            </div>
        </div>
    </main>
@endsection
