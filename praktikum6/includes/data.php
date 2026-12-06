<?php
// ============================================
// DATA PENGGUNA: PASSWORD DISIMPAN DALAM HASH
// ============================================

$pengguna = [
    "admin" => [
        "nama"     => "Admin Toko",
        "password" => '$2y$10$21JQvUbqD8YOqYaSon3FkeJenqhfuExmIGGQs2SePzxFE7oQAJwT.',
    ],
    "sefrin" => [
        "nama"     => "Sefrin Rangu",
        "password" => '$2y$10$RN6HXddahF/.ulPjZb7leeSf933Zhyqjfr09dp/LaQVP3Sxqzrl5m',
    ],
];

// ============================================
// NAMA TOKO
// ============================================

$namaToko = "Store In Village";

// ============================================
// DATA PRODUK
// ============================================

$produk = [
    "P001" => [
        "nama"   => "Mouse",
        "harga"  => 300000,
        "diskon" => 10,
        "ikon"   => "🖱️",
        "stok"   => 50,
    ],

    "P002" => [
        "nama"   => "Keyboard",
        "harga"  => 100000,
        "diskon" => 5,
        "ikon"   => "⌨️",
        "stok"   => 8,
    ],

    "P003" => [
        "nama"   => "Headset",
        "harga"  => 10000,
        "diskon" => 0,
        "ikon"   => "🎧",
        "stok"   => 2,
    ],
];