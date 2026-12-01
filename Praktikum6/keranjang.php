<?php
// ============================================
// HALAMAN KERANJANG (wajib login)
// ============================================
require_once __DIR__ . '/includes/awal.php';

wajibLogin();

$judulHalaman = "Keranjang";
$halamanAktif = "keranjang.php";

$keranjang    = $_SESSION["keranjang"] ?? [];
$totalBelanja = 0;

// Buang item keranjang yang kodenya sudah tidak ada di data produk
foreach ($keranjang as $kode => $jumlah) {
    if (!isset($produk[$kode])) {
        unset($keranjang[$kode]);
    }
}
$_SESSION["keranjang"] = $keranjang;

foreach ($keranjang as $kode => $jumlah) {
    $totalBelanja += hargaSetelahDiskon($produk[$kode]["harga"], $produk[$kode]["diskon"]) * $jumlah;
}

// Pop-up "stok tidak cukup" dari checkout yang gagal (sekali tampil)
$popupStok = $_SESSION["popup_stok"] ?? null;
unset($_SESSION["popup_stok"]);

$potongan   = diskonBelanja($totalBelanja);
$totalBayar = $totalBelanja - $potongan;

require __DIR__ . '/includes/header.php';
?>

<?php if ($popupStok !== null): ?>
    <div id="popup-stok" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 px-4">
        <div class="bg-white rounded-xl shadow-xl p-6 max-w-md w-full" role="alertdialog" aria-labelledby="judul-popup">
            <h2 id="judul-popup" class="text-xl font-bold text-red-600 mb-2">⚠️ Stok tidak cukup</h2>
            <p class="mb-3 text-sm text-slate-600">Checkout dibatalkan. Kurangi jumlah produk berikut:</p>
            <ul class="mb-4 space-y-1">
                <?php foreach ($popupStok as $p): ?>
                    <li class="bg-red-50 text-red-700 rounded-lg px-3 py-2 text-sm">
                        <span class="font-semibold"><?= e($p["nama"]) ?></span>:
                        diminta <?= e($p["diminta"]) ?>, stok tersedia <?= e($p["stok"]) ?>
                    </li>
                <?php endforeach; ?>
            </ul>
            <button type="button" onclick="document.getElementById('popup-stok').remove()"
                    class="w-full bg-blue-600 text-white font-semibold px-4 py-2 rounded-lg">Mengerti</button>
        </div>
    </div>
<?php endif; ?>

<h1 class="text-3xl font-bold mb-6">Keranjang Belanja</h1>

<?php if (count($keranjang) === 0): ?>

    <div class="bg-white rounded-xl shadow p-6 max-w-2xl">
        <p class="mb-3">Keranjang masih kosong.</p>
        <a href="index.php" class="text-blue-600 underline">Lihat katalog</a>
    </div>

<?php else: ?>

    <div class="bg-white rounded-xl shadow p-6 max-w-2xl">
        <p class="text-sm text-slate-600 mb-4">
            Jenis produk: <span class="font-semibold"><?= jumlahJenis() ?></span>
            &middot; Total barang: <span class="font-semibold"><?= jumlahDiKeranjang() ?></span>
        </p>

        <form id="form-keranjang" action="keranjang-aksi.php" method="post" novalidate>
            <table class="w-full text-left">
                <tr class="border-b text-sm text-slate-500">
                    <th class="py-2">Produk</th>
                    <th class="text-center">Jumlah</th>
                    <th class="text-right">Subtotal</th>
                    <th></th>
                </tr>
                <?php foreach ($keranjang as $kode => $jumlah): ?>
                    <?php
                        $hargaAkhir = hargaSetelahDiskon($produk[$kode]["harga"], $produk[$kode]["diskon"]);
                        $melebihi   = $jumlah > $produk[$kode]["stok"];
                    ?>
                    <tr class="border-b">
                        <td class="py-2">
                            <?= e($produk[$kode]["ikon"]) ?> <?= e($produk[$kode]["nama"]) ?>
                            <span class="block text-xs <?= $melebihi ? "text-red-600 font-semibold" : "text-slate-500" ?>">
                                Stok: <?= e($produk[$kode]["stok"]) ?><?= $melebihi ? " (jumlah melebihi stok)" : "" ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <input type="number" name="jumlah[<?= e($kode) ?>]" value="<?= e($jumlah) ?>"
                                   min="0" step="1"
                                   class="w-20 border border-slate-300 rounded-lg px-2 py-1 text-center">
                        </td>
                        <td class="text-right"><?= formatRupiah($hargaAkhir * $jumlah) ?></td>
                        <td class="text-right">
                            <!-- Tombol ini milik formulir kecil "hapus-<kode>" di bawah -->
                            <button type="submit" form="hapus-<?= e($kode) ?>" class="text-red-600 text-sm pl-3">Hapus</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>

            <div class="mt-4 space-y-1">
                <p class="flex justify-between"><span>Total belanja</span><span><?= formatRupiah($totalBelanja) ?></span></p>
                <p class="flex justify-between text-red-600"><span>Diskon belanja</span><span>- <?= formatRupiah($potongan) ?></span></p>
                <p class="flex justify-between text-xl font-bold border-t pt-2"><span>Total bayar</span><span><?= formatRupiah($totalBayar) ?></span></p>
            </div>

            <div class="mt-6 flex items-center justify-between">
                <button type="submit" form="form-kosongkan" class="text-sm text-slate-500 underline">Kosongkan keranjang</button>
                <div class="flex items-center gap-2">
                    <button type="submit" name="aksi" value="perbarui" class="px-4 py-2 bg-slate-200 rounded-lg font-semibold">Perbarui</button>
                    <button type="submit" name="aksi" value="checkout" class="bg-green-600 text-white font-semibold px-5 py-2 rounded-lg">Checkout</button>
                </div>
            </div>
        </form>

        <!-- Formulir kecil untuk Hapus dan Kosongkan (tidak boleh bersarang di dalam form utama) -->
        <?php foreach ($keranjang as $kode => $jumlah): ?>
            <form id="hapus-<?= e($kode) ?>" action="keranjang-aksi.php" method="post">
                <input type="hidden" name="aksi" value="hapus">
                <input type="hidden" name="kode" value="<?= e($kode) ?>">
            </form>
        <?php endforeach; ?>
        <form id="form-kosongkan" action="keranjang-aksi.php" method="post">
            <input type="hidden" name="aksi" value="kosongkan">
        </form>
    </div>

<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
