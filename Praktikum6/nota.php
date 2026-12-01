<?php
// ============================================
// HALAMAN NOTA (wajib login)
// Dibuka lewat redirect (GET) setelah checkout, sehingga me-refresh halaman
// ini tidak mengulang transaksi.
// ============================================
require_once __DIR__ . '/includes/awal.php';

wajibLogin();

$judulHalaman = "Nota";
$halamanAktif = "";

$nota = $_SESSION["nota"] ?? null;

require __DIR__ . '/includes/header.php';
?>

<h1 class="text-3xl font-bold mb-6">Nota Pembelian</h1>

<?php if ($nota === null): ?>

    <div class="bg-white rounded-xl shadow p-6 max-w-2xl">
        <p class="mb-3">Belum ada transaksi.</p>
        <a href="index.php" class="text-blue-600 underline">Lihat katalog</a>
    </div>

<?php else: ?>

    <div class="bg-white rounded-xl shadow p-6 max-w-2xl">
        <div class="mb-4 text-sm text-slate-600">
            <p>No. nota : <span class="font-semibold"><?= e($nota["nomor"]) ?></span></p>
            <p>Tanggal  : <?= e($nota["waktu"]) ?></p>
            <p>Pembeli  : <?= e($nota["pembeli"]) ?></p>
        </div>

        <table class="w-full text-left">
            <tr class="border-b text-sm text-slate-500">
                <th class="py-2">Produk</th>
                <th class="text-right">Harga</th>
                <th class="text-center">Jumlah</th>
                <th class="text-right">Subtotal</th>
            </tr>
            <?php foreach ($nota["baris"] as $b): ?>
                <tr class="border-b">
                    <td class="py-2"><?= e($b["ikon"]) ?> <?= e($b["nama"]) ?></td>
                    <td class="text-right"><?= formatRupiah($b["harga"]) ?></td>
                    <td class="text-center"><?= e($b["jumlah"]) ?></td>
                    <td class="text-right"><?= formatRupiah($b["subtotal"]) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>

        <div class="mt-4 space-y-1">
            <p class="flex justify-between"><span>Total belanja</span><span><?= formatRupiah($nota["belanja"]) ?></span></p>
            <p class="flex justify-between text-red-600"><span>Diskon belanja</span><span>- <?= formatRupiah($nota["potongan"]) ?></span></p>
            <p class="flex justify-between text-xl font-bold border-t pt-2"><span>Total bayar</span><span><?= formatRupiah($nota["bayar"]) ?></span></p>
        </div>

        <p class="mt-6 text-green-700 bg-green-50 rounded-lg p-3">Terima kasih sudah berbelanja!</p>
        <a href="index.php" class="inline-block mt-4 text-blue-600 underline">Kembali ke katalog</a>
    </div>

<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
