<?php
// ===== KONFIGURASI SIMASERVIS =====
// XAMPP/Laragon : host localhost, user root, pass kosong
// InfinityFree  : isi dari panel > MySQL Databases (host mis. sql123.infinityfree.com,
//                 nama db mis. if0_12345678_simaservis, user mis. if0_12345678)
return [
    'db' => [
        'host' => 'localhost',
        'name' => 'simaservis',
        'user' => 'root',
        'pass' => '',
    ],
    'usaha' => [
        'nama'   => 'TeknoFix Medan',
        'alamat' => 'Jl. Contoh No. 12, Medan, Sumatera Utara',
        'telp'   => '0812-3456-7890',
    ],
    'debug'      => false,      // true hanya saat pengembangan (menampilkan pesan error)
    'upload_max' => 2097152,    // batas foto unit: 2 MB
    'token_ttl'  => 86400,      // masa berlaku token API: 24 jam
];
