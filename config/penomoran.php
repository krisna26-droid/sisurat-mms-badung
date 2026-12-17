<?php

return [
    // Pola format nomor surat keluar (mudah diubah begitu contoh asli dari Wulan masuk)
    'pola_format' => env('PENOMORAN_POLA_FORMAT', '{NO}/{KODE_JENIS}/MMS-BDG/{BULAN_ROMAWI}/{TAHUN}'),

    // Satu urutan untuk seluruh surat keluar (sesuai konfirmasi Wulan: MMS saja)
    'lingkup_default' => env('PENOMORAN_LINGKUP', 'KELUAR'),

    // Jumlah digit nomor urut (3 => 001, 002, dst.)
    'padding_digit' => (int) env('PENOMORAN_PADDING', 3),

    // Nilai awal counter saat go-live untuk melanjutkan buku agenda (K-03)
    'nilai_awal_counter' => (int) env('PENOMORAN_COUNTER_AWAL', 0),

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
