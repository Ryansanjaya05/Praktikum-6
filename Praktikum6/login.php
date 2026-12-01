<?php
// ============================================
// HALAMAN LOGIN
// ============================================
require_once __DIR__ . '/includes/awal.php';

// Sudah login? Tidak perlu membuka halaman ini lagi.
if (isset($_SESSION["pengguna"])) {
    pindahKe("index.php");
}

$judulHalaman = "Login";
$error        = "";

// Isi otomatis dari cookie "ingat username" (jika pernah dicentang)
$username = $_COOKIE["ingat_username"] ?? "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";
    $akun     = $pengguna[$username] ?? null;

    if ($akun !== null && password_verify($password, $akun["password"])) {
        // Ganti ID session setelah login untuk mencegah session fixation
        session_regenerate_id(true);

        $_SESSION["pengguna"] = [
            "username" => $username,
            "nama"     => $akun["nama"],
        ];
        $_SESSION["aktivitas_terakhir"] = time();

        // Simpan cookie 30 hari, atau hapus jika tidak dicentang
        if (isset($_POST["ingat"])) {
            setcookie("ingat_username", $username, time() + 60 * 60 * 24 * 30, "/");
        } else {
            setcookie("ingat_username", "", time() - 3600, "/");
        }

        aturFlash("Selamat datang, " . $akun["nama"] . "!");

        // Kembali ke halaman yang tadi ingin dibuka (atau katalog jika tidak ada)
        pindahKe(ambilTujuan());
    }

    // Pesan sengaja dibuat umum: jangan beri tahu bagian mana yang salah
    $error = "Username atau password salah.";
}

require __DIR__ . '/includes/header.php';
?>

<div class="bg-white rounded-xl shadow p-6 max-w-sm mx-auto">
    <h1 class="text-2xl font-bold mb-4">Login</h1>

    <?php if ($error !== ""): ?>
        <p class="bg-red-50 text-red-700 rounded-lg p-3 mb-4"><?= e($error) ?></p>
    <?php endif; ?>

    <form action="login.php" method="post" class="space-y-4">
        <div>
            <label for="username" class="block font-semibold mb-1">Username</label>
            <input type="text" id="username" name="username" value="<?= e($username) ?>"
                   class="w-full border border-slate-300 rounded-lg px-3 py-2">
        </div>
        <div>
            <label for="password" class="block font-semibold mb-1">Password</label>
            <input type="password" id="password" name="password"
                   class="w-full border border-slate-300 rounded-lg px-3 py-2">
        </div>
        <label class="block"><input type="checkbox" name="ingat"> Ingat username saya</label>
        <button type="submit" class="w-full bg-blue-600 text-white font-semibold px-4 py-2 rounded-lg">Masuk</button>
    </form>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>