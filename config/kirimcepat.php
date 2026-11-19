<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Daftar Kota Jangkauan Layanan Logistik KirimCepat (Jawa Timur)
    |--------------------------------------------------------------------------
    */
    'cities' => [
        'Surabaya',
        'Malang',
        'Sidoarjo',
        'Gresik',
        'Mojokerto',
        'Pasuruan',
        'Probolinggo',
        'Kediri',
        'Blitar',
        'Madiun',
        'Jember',
        'Banyuwangi',
        'Batu',
        'Tuban',
        'Lamongan',
        'Bojonegoro',
        'Jombang',
        'Tulungagung',
        'Lumajang',
    ],

    /*
    |--------------------------------------------------------------------------
    | Layanan Pengiriman Resmi (Sesuai Halaman 4 & 6 PDF)
    |--------------------------------------------------------------------------
    */
    'services' => [
        'same_day' => [
            'name' => 'Same Day',
            'code' => 'SAME_DAY',
            'estimate' => '6–8 jam',
            'estimated_days' => '6–8 Jam',
            'badge' => 'PALING POPULER',
            'description' => 'Paket tiba di hari yang sama untuk pengiriman dalam kota.',
            'base_rate_per_kg' => 12000,
        ],
        'next_day' => [
            'name' => 'Next Day',
            'code' => 'NEXT_DAY',
            'estimate' => '1–2 hari',
            'estimated_days' => '1–2 Hari',
            'badge' => null,
            'description' => 'Solusi ekonomis dengan estimasi tiba keesokan harinya.',
            'base_rate_per_kg' => 8000,
        ],
        'kargo' => [
            'name' => 'Kargo',
            'code' => 'KARGO',
            'estimate' => '2–4 hari',
            'estimated_days' => '2–4 Hari',
            'badge' => null,
            'description' => 'Pengiriman hemat untuk paket berukuran besar di atas 10 kg.',
            'base_rate_per_kg' => 4500,
        ],
        'reguler' => [
            'name' => 'Reguler',
            'code' => 'REGULER',
            'estimate' => '2–3 hari',
            'estimated_days' => '2–3 Hari',
            'badge' => null,
            'description' => 'Layanan standar ke seluruh pelosok Jawa Timur.',
            'base_rate_per_kg' => 8000,
        ],
        'ekspres' => [
            'name' => 'Ekspres',
            'code' => 'EKSPRES',
            'estimate' => '1 hari',
            'estimated_days' => '1 Hari',
            'badge' => null,
            'description' => 'Pengiriman kilat prioritas.',
            'base_rate_per_kg' => 14000,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Tarif Zona (Per Kg)
    |--------------------------------------------------------------------------
    */
    'zone_rates' => [
        'default' => [
            'same_day' => 12000,
            'next_day' => 8000,
            'kargo' => 4500,
            'reguler' => 8000,
            'ekspres' => 14000,
            'cargo' => 4500,
        ],
        'Surabaya-Malang' => [
            'same_day' => 14000,
            'next_day' => 9000,
            'kargo' => 4500,
            'reguler' => 9000,
            'ekspres' => 16000,
            'cargo' => 5000,
        ],
        'Surabaya-Sidoarjo' => [
            'same_day' => 10000,
            'next_day' => 6000,
            'kargo' => 3500,
            'reguler' => 6000,
            'ekspres' => 11000,
            'cargo' => 3500,
        ],
        'Surabaya-Gresik' => [
            'same_day' => 10000,
            'next_day' => 6000,
            'kargo' => 3500,
            'reguler' => 6000,
            'ekspres' => 11000,
            'cargo' => 3500,
        ],
    ],
];
