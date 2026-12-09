<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Identitas Bengkel
    |--------------------------------------------------------------------------
    | Digunakan pada header aplikasi, nota servis, dan struk thermal 80mm.
    */
    'nama' => env('BENGKEL_NAMA', 'Bengkel Maju Jaya Motor'),
    'alamat' => env('BENGKEL_ALAMAT', 'Jl. Merdeka Raya No. 45, Kota Bandung'),
    'telepon' => env('BENGKEL_TELEPON', '(022) 7654-3210'),
    'pesan_penutup' => env(
        'BENGKEL_PESAN_PENUTUP',
        'Terima kasih atas kepercayaan Anda. Garansi servis berlaku 7 hari.'
    ),

    /*
    |--------------------------------------------------------------------------
    | Pengaturan Kertas Struk Thermal (DomPDF)
    |--------------------------------------------------------------------------
    | 1 mm = 2.83465 pt. Lebar 80mm = 226.77 pt.
    */
    'struk' => [
        'paper_width_pt' => (float) env('STRUK_WIDTH_PT', 226.77),
        'paper_height_pt' => (float) env('STRUK_HEIGHT_PT', 850.00),
    ],
];
