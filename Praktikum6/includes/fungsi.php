<?php
// ============================================
// FUNGSI SESSION
// ============================================

// Pindah ke halaman lain, lalu hentikan skrip
function pindahKe(string $alamat): void
{
    header("Location: $alamat");
    exit;
}

// Menyimpan pesan sekali tampil (flash message)
function aturFlash(string $pesan, string $jenis = "sukses"): void
{
    $_SESSION["flash"] = ["pesan" => $pesan, "jenis" => $jenis];
}

// Mengambil pesan sekali tampil, lalu menghapusnya
function ambilFlash(): ?array
{
    $flash = $_SESSION["flash"] ?? null;
    unset($_SESSION["flash"]);
    return $flash;
}

// Halaman yang memanggil fungsi ini hanya bisa dibuka setelah login.
// Halaman yang tadi ingin dibuka diingat, supaya setelah login pengguna
// dikembalikan ke sana (fitur "kembali ke tujuan").
function wajibLogin(): void
{
    if (!isset($_SESSION["pengguna"])) {
        simpanTujuan();
        // Jangan timpa pesan lain yang sudah ada (misalnya "logout otomatis")
        if (!isset($_SESSION["flash"])) {
            aturFlash("Silakan login terlebih dahulu.", "gagal");
        }
        pindahKe("login.php");
    }
}

// Daftar halaman yang boleh dijadikan tujuan setelah login.
// Daftar putih ini mencegah open redirect (pengalihan ke situs lain).
const HALAMAN_TUJUAN_BOLEH = ["index.php", "keranjang.php", "nota.php"];

// Menyimpan halaman yang sedang dibuka sebagai tujuan setelah login
function simpanTujuan(): void
{
    if ($_SERVER["REQUEST_METHOD"] === "GET") {
        $file   = basename($_SERVER["SCRIPT_NAME"]);
        $query  = $_SERVER["QUERY_STRING"] ?? "";
        $tujuan = $query !== "" ? "$file?$query" : $file;
    } else {
        // Request POST (misalnya tombol "+ Keranjang") tidak bisa diulang lewat
        // redirect, jadi pengguna dikembalikan ke katalog tempat tombol itu berada.
        $tujuan = "index.php";
    }
    $_SESSION["tujuan"] = $tujuan;
}

// Mengambil tujuan yang tersimpan (sekali pakai). Jika tidak ada atau tidak
// aman, kembali ke index.php.
function ambilTujuan(): string
{
    $tujuan = $_SESSION["tujuan"] ?? "";
    unset($_SESSION["tujuan"]);

    $file = explode("?", $tujuan)[0];
    return in_array($file, HALAMAN_TUJUAN_BOLEH, true) ? $tujuan : "index.php";
}

// Menghitung jumlah seluruh barang di keranjang
function jumlahDiKeranjang(): int
{
    return array_sum($_SESSION["keranjang"] ?? []);
}

// Menghitung banyaknya JENIS produk berbeda di keranjang
function jumlahJenis(): int
{
    return count($_SESSION["keranjang"] ?? []);
}

// ============================================
// FUNGSI TAMPILAN & HARGA
// ============================================

// Escape output agar aman dari XSS
function e(mixed $teks): string
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

// Contoh: 8000000 -> "Rp 8.000.000"
function formatRupiah(float|int $angka): string
{
    return "Rp " . number_format($angka, 0, ",", ".");
}

// $diskon dalam persen, misalnya 10 berarti 10%
function hargaSetelahDiskon(float|int $harga, float|int $diskon): float|int
{
    return $harga - ($harga * $diskon / 100);
}

// Diskon tambahan atas total belanja (sesuaikan dengan soal praktikum):
// >= Rp 1.000.000 dapat 5%
function diskonBelanja(float|int $total): float|int
{
    return $total >= 1000000 ? $total * 0.05 : 0;
}
