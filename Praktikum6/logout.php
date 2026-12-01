<?php
// ============================================
// LOGOUT: menghapus seluruh data session
// ============================================
require_once __DIR__ . '/includes/awal.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $_SESSION = [];
    session_destroy();
}

pindahKe("login.php");