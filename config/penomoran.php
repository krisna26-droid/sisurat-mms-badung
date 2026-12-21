<?php

$kodeDalamNomor = array_values(array_filter(array_map(
    fn ($kode) => strtoupper(trim($kode)),
    explode(',', (string) env('PENOMORAN_KODE_DALAM_NOMOR', 'SK'))
)));

return [
    /*
    | Format nomor surat keluar mengikuti buku agenda manual Majelis Madya Subak 2026:
    |   surat umum        14/MMS/II/2026
    |   Surat Keputusan   15/SK/MMS/II/2026
    | Satu urutan nomor untuk semua jenis dan kategori (internal maupun eksternal).
    |
    | Placeholder: {NO} {SEGMEN_JENIS} {KODE_JENIS} {KATEGORI} {BULAN_ROMAWI} {BULAN} {TAHUN}
    | {SEGMEN_JENIS} berisi "KODE/" hanya untuk jenis surat yang terdaftar di kode_dalam_nomor,
    | selain itu kosong, sehingga surat umum tidak memuat kode jenis.
    */
    'pola_format' => env('PENOMORAN_POLA_FORMAT', '{NO}/{SEGMEN_JENIS}MMS/{BULAN_ROMAWI}/{TAHUN}'),

    // Kode jenis surat yang ikut tertulis di nomor (buku agenda: hanya SK).
    'kode_dalam_nomor' => $kodeDalamNomor,

    // Satu urutan untuk seluruh surat keluar MMS (K-04, terkonfirmasi dari buku agenda).
    'lingkup_default' => env('PENOMORAN_LINGKUP', 'KELUAR'),

    // Jumlah digit minimum nomor urut. Buku agenda memakai 2 digit: 01, 02, ... 99, lalu 100 dst.
    'padding_digit' => (int) env('PENOMORAN_PADDING', 2),

    /*
    | K-03: melanjutkan nomor terakhir buku agenda saat go-live.
    | Hanya berlaku untuk tahun yang ditulis di PENOMORAN_TAHUN_COUNTER_AWAL dan bila counter
    | tahun itu belum pernah dibuat. Bila go-live jatuh di tahun berikutnya, nomor tetap mulai dari 01.
    */
    'nilai_awal_counter' => (int) env('PENOMORAN_COUNTER_AWAL', 0),
    'tahun_counter_awal' => env('PENOMORAN_TAHUN_COUNTER_AWAL') !== null && env('PENOMORAN_TAHUN_COUNTER_AWAL') !== ''
        ? (int) env('PENOMORAN_TAHUN_COUNTER_AWAL')
        : null,

    // Zona waktu acuan tanggal & reset tahunan
    'zona_waktu' => env('APP_TIMEZONE', 'Asia/Makassar'),

    'bulan_romawi' => [
        1 => 'I',
        2 => 'II',
        3 => 'III',
        4 => 'IV',
        5 => 'V',
        6 => 'VI',
        7 => 'VII',
        8 => 'VIII',
        9 => 'IX',
        10 => 'X',
        11 => 'XI',
        12 => 'XII',
    ],
];
