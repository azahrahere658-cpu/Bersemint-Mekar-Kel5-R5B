<?php

return [

    // Info toko yang tampil di footer & halaman Tentang.
    'name'     => env('STORE_NAME', 'Bersemint'),
    'tagline'  => env('STORE_TAGLINE', 'Buket fresh, dirangkai dengan hati.'),
    'address'  => env('STORE_ADDRESS', 'Jl. Widuri II Komplek Atsiri Permai No.6, Ragajaya, Kecamatan Bojonggede, Kabupaten Bogor, Jawa Barat 16920'),
    'maps_url' => env('STORE_MAPS_URL', 'https://maps.app.goo.gl/YVyyb1YZ2E2pnvVQ7?g_st=ac'),

    'hours' => [
        'senin_jumat' => env('STORE_HOURS_WEEKDAY', 'Senin–Jumat, 08.00–20.00'),
        'sabtu'       => env('STORE_HOURS_SATURDAY', 'Sabtu, 09.00–18.00'),
        'minggu'      => env('STORE_HOURS_SUNDAY', 'Minggu, 10.00–16.00'),
    ],

    'instagram' => env('STORE_INSTAGRAM', '@bersemint.id'),
];
