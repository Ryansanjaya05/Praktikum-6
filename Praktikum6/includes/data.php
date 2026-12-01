<?php

// Nama toko (dipakai di header)
$namaToko = "Toko Penyuka Tomboy";

// Data pengguna: password disimpan dalam bentuk hash, bukan teks asli.
// Akun latihan: admin / rahasia123  dan  ayu / Pembeli123 (P huruf besar)
$pengguna = [
    "admin" => [
        "nama"     => "Admin Toko",
        "password" => '$2y$10$4s5QXej8zwTWONgCLelYAe1bw86non.7at1hxeS78dXku7I/Koxma',
    ],
    "ayu" => [
        "nama"     => "Putu Ayu",
        "password" => '$2y$10$EnfnYackK45khj59.tnlhe0Dow.t7loY2y.2IsRtGXT3T/voh6lRW',
    ],
];

// Data produk: kode => data. "diskon" dalam persen.
$produk = [
    "P01" => ["nama" => "Laptop",  "harga" => 8000000, "diskon" => 10, "stok" => 5,  "ikon" => "💻"],
    "P02" => ["nama" => "Mouse",   "harga" => 150000,  "diskon" => 0,  "stok" => 20, "ikon" => "🖱️"],
    "P03" => ["nama" => "Headset", "harga" => 350000,  "diskon" => 20, "stok" => 0,  "ikon" => "🎧"],
    "P04" => ["nama" => "Keyboard","harga" => 450000,  "diskon" => 5,  "stok" => 10, "ikon" => "⌨️"],
];
