<?php
// ============================================
// HALAMAN KATALOG + TOMBOL TAMBAH KE KERANJANG
// ============================================
require_once __DIR__ . '/includes/awal.php';

$judulHalaman = "Katalog";
$halamanAktif = "index.php";

require __DIR__ . '/includes/header.php';
?>

<h1 class="text-3xl font-bold mb-6">Katalog Produk</h1>

<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
    <?php foreach ($produk as $kode => $item): ?>
        <?php $hargaAkhir = hargaSetelahDiskon($item["harga"], $item["diskon"]); ?>
        <article class="bg-white rounded-xl shadow overflow-hidden flex flex-col">
            <div class="bg-slate-50 text-6xl text-center py-8"><?= e($item["ikon"]) ?></div>
            <div class="p-4 flex flex-col flex-1">
                <h2 class="font-semibold text-lg mb-2"><?= e($item["nama"]) ?></h2>
                <p class="text-xl font-bold text-blue-700 mb-3"><?= formatRupiah($hargaAkhir) ?></p>

                <?php if ($item["stok"] > 0): ?>
                    <form action="keranjang-aksi.php" method="post" class="mt-auto">
                        <input type="hidden" name="kode" value="<?= e($kode) ?>">
                        <button name="aksi" value="tambah" class="w-full bg-blue-600 text-white font-semibold px-4 py-2 rounded-lg">
                            + Keranjang
                        </button>
                    </form>
                <?php else: ?>
                    <p class="mt-auto text-center text-red-600 font-semibold py-2">Stok Habis</p>
                <?php endif; ?>
            </div>
        </article>
    <?php endforeach; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>