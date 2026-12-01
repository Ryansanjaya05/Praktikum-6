<?php

// File ini dipanggil pertama di setiap halaman

// Tampilkan error saat belajar/debug. Hapus 2 baris ini saat dikumpulkan.
ini_set('display_errors', '1');
error_reporting(E_ALL);

date_default_timezone_set('Asia/Makassar');   // WITA (Bali)

session_start();

// Import semua file yang dibutuhkan
require_once __DIR__ . '/data.php';
require_once __DIR__ . '/fungsi.php';

// ============================================
// LOGOUT OTOMATIS: 15 menit tanpa aktivitas
// (untuk mencoba, ubah sementara jadi 10 detik: 10)
// ============================================
const BATAS_TIDAK_AKTIF = 15 * 60;

if (isset($_SESSION["pengguna"])) {
    $selisih = time() - ($_SESSION["aktivitas_terakhir"] ?? time());

    if ($selisih > BATAS_TIDAK_AKTIF) {
        // Terlalu lama diam: hapus semua data session, termasuk keranjang
        $_SESSION = [];
        session_regenerate_id(true);

        simpanTujuan();   // setelah login lagi, kembali ke halaman ini
        aturFlash("Anda logout otomatis karena tidak aktif selama 15 menit. Silakan login kembali.", "gagal");
    } else {
        // Masih aktif: perbarui waktu aktivitas terakhir
        $_SESSION["aktivitas_terakhir"] = time();
    }
}
