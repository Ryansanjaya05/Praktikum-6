<?php
// ============================================
// PROSES KERANJANG: file ini tidak menampilkan apa pun.
// Setelah memproses data, pengguna dialihkan (Post/Redirect/Get).
// ============================================
require_once __DIR__ . '/includes/awal.php';

wajibLogin();

// Menerapkan jumlah yang diketik pengguna: $input berbentuk kode => jumlah.
// Jumlah BOLEH melebihi stok (stok baru dicek saat checkout). Yang ditolak
// hanya yang bukan bilangan bulat atau negatif. Mengembalikan daftar pesan galat.
function terapkanJumlah(array &$keranjang, array $input, array $produk): array
{
    $galat = [];
    foreach ($input as $k => $nilai) {
        if (!isset($keranjang[$k]) || !isset($produk[$k])) {
            continue;   // abaikan kode yang tidak ada di keranjang
        }
        $jumlah = filter_var($nilai, FILTER_VALIDATE_INT);

        if ($jumlah === false || $jumlah < 0) {
            $galat[] = "Jumlah " . $produk[$k]["nama"] . " harus berupa bilangan bulat 0 atau lebih.";
        } elseif ($jumlah === 0) {
            unset($keranjang[$k]);
        } else {
            $keranjang[$k] = $jumlah;
        }
    }
    return $galat;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    pindahKe("keranjang.php");
}

$aksi = $_POST["aksi"] ?? "";
$kode = $_POST["kode"] ?? "";

// Kode produk harus benar-benar ada (kecuali aksi yang tidak memakai kode)
if (!in_array($aksi, ["kosongkan", "checkout", "perbarui"], true) && !isset($produk[$kode])) {
    aturFlash("Produk tidak ditemukan.", "gagal");
    pindahKe("keranjang.php");
}

// Keranjang berbentuk: kode produk => jumlah
$keranjang   = $_SESSION["keranjang"] ?? [];
$halamanTuju = "keranjang.php";   // halaman tujuan setelah proses selesai

switch ($aksi) {
    case "tambah":
        $jumlahBaru = ($keranjang[$kode] ?? 0) + 1;

        if ($jumlahBaru > $produk[$kode]["stok"]) {
            aturFlash("Stok " . $produk[$kode]["nama"] . " tidak mencukupi.", "gagal");
        } else {
            $keranjang[$kode] = $jumlahBaru;
            aturFlash($produk[$kode]["nama"] . " ditambahkan ke keranjang.");
        }
        break;

    case "perbarui":
        // Semua kolom jumlah di keranjang dikirim sekaligus: jumlah[kode]
        $galat = terapkanJumlah($keranjang, (array) ($_POST["jumlah"] ?? []), $produk);

        if (count($galat) > 0) {
            aturFlash(implode(" ", $galat), "gagal");
        } else {
            aturFlash("Keranjang diperbarui.");
        }
        break;

    case "hapus":
        if (isset($keranjang[$kode])) {
            unset($keranjang[$kode]);
            aturFlash($produk[$kode]["nama"] . " dihapus dari keranjang.");
        }
        break;

    case "kosongkan":
        $keranjang = [];
        aturFlash("Keranjang dikosongkan.");
        break;

    case "checkout":
        // Terapkan dulu angka yang sedang tertulis di kolom jumlah, supaya
        // checkout memakai angka terbaru walaupun tombol Perbarui belum diklik.
        $galat = terapkanJumlah($keranjang, (array) ($_POST["jumlah"] ?? []), $produk);
        if (count($galat) > 0) {
            aturFlash(implode(" ", $galat), "gagal");
            break;
        }

        if (count($keranjang) === 0) {
            aturFlash("Keranjang masih kosong.", "gagal");
            break;
        }

        // Cek stok semua item. Jika ada yang kurang, checkout dibatalkan dan
        // daftar produk bermasalah disimpan untuk ditampilkan sebagai pop-up.
        $kurang = [];
        foreach ($keranjang as $k => $jml) {
            if ($jml > $produk[$k]["stok"]) {
                $kurang[] = [
                    "nama"    => $produk[$k]["nama"],
                    "diminta" => $jml,
                    "stok"    => $produk[$k]["stok"],
                ];
            }
        }
        if (count($kurang) > 0) {
            $_SESSION["popup_stok"] = $kurang;
            break;   // keranjang tidak berubah, kembali ke keranjang.php
        }

        // Susun nota (harga dicatat saat ini agar nota tidak berubah di kemudian hari)
        $baris        = [];
        $totalBelanja = 0;
        foreach ($keranjang as $k => $jml) {
            $hargaSatuan   = hargaSetelahDiskon($produk[$k]["harga"], $produk[$k]["diskon"]);
            $subtotal      = $hargaSatuan * $jml;
            $totalBelanja += $subtotal;
            $baris[] = [
                "ikon"     => $produk[$k]["ikon"],
                "nama"     => $produk[$k]["nama"],
                "harga"    => $hargaSatuan,
                "jumlah"   => $jml,
                "subtotal" => $subtotal,
            ];
        }
        $potongan = diskonBelanja($totalBelanja);

        $_SESSION["nota"] = [
            "nomor"    => "INV-" . date("Ymd-His"),
            "waktu"    => date("d-m-Y H:i:s"),
            "pembeli"  => $_SESSION["pengguna"]["nama"],
            "baris"    => $baris,
            "belanja"  => $totalBelanja,
            "potongan" => $potongan,
            "bayar"    => $totalBelanja - $potongan,
        ];

        $keranjang = [];                 // kosongkan keranjang
        $halamanTuju = "nota.php";       // PRG: tampilkan nota lewat redirect (GET)
        break;
}

$_SESSION["keranjang"] = $keranjang;

pindahKe($halamanTuju);
