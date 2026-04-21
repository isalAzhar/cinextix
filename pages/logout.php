<?php
// ============================================================
//  CineXtix — Logout Handler
// ============================================================

// 1. Panggil Config (untuk koneksi DB & constants)
require_once __DIR__ . '/../includes/config.php';

// 2. ✅ PANGGIL Functions (agar startSession() terbaca!)
require_once __DIR__ . '/../includes/functions.php';

// 3. Jalankan Session
startSession();

// Hapus semua session
session_unset();
session_destroy();

// Hapus cookie session jika ada
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time() - 3600, '/');
}

// Redirect ke halaman utama
header('Location: ../index.php');
exit;