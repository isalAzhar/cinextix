<?php

// ▶️ START SESSION (WAJIB untuk login)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// ============================================================
//  CineXtix — Konfigurasi Database
//  Edit sesuai environment kamu
// ============================================================

define('DB_HOST', 'localhost');
define('DB_NAME', 'cinextix');
define('DB_USER', 'root');        // ganti dengan user MySQL kamu
define('DB_PASS', '');            // ganti dengan password MySQL kamu
define('DB_CHARSET', 'utf8mb4');

define('SITE_NAME', 'CineXtix');
define('SITE_URL',  'http://localhost/cinextix');

// Harga surcharge per format (IDR)
define('FORMAT_PRICE', [
    '2D'   => 0,
    '3D'   => 15000,
    'IMAX' => 30000,
    '4DX'  => 40000,
]);

// Baris premium dan surcharge-nya
define('PREMIUM_ROWS',      ['G', 'H']);
define('PREMIUM_SURCHARGE', 20000);

// Jadwal per format
define('TIME_SLOTS', [
    '2D'   => ['09:30','12:00','14:30','17:00','19:30','21:45'],
    '3D'   => ['11:00','14:00','17:30','20:30'],
    'IMAX' => ['10:30','13:30','17:00','20:15'],
    '4DX'  => ['12:30','16:00','19:15'],
]);

// Metode pembayaran
define('PAY_METHODS', [
    ['id' => 'gopay',   'name' => 'GoPay',        'emoji' => '💚'],
    ['id' => 'ovo',     'name' => 'OVO',           'emoji' => '💜'],
    ['id' => 'dana',    'name' => 'Dana',          'emoji' => '🔵'],
    ['id' => 'bca',     'name' => 'BCA Transfer',  'emoji' => '🏦'],
    ['id' => 'mandiri', 'name' => 'Mandiri',       'emoji' => '🏛'],
    ['id' => 'cc',      'name' => 'Kartu Kredit',  'emoji' => '💳'],
]);

// ============================================================
//  Koneksi PDO (singleton)
// ============================================================
function getDB(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = sprintf(
            'mysql:host=%s;dbname=%s;charset=%s',
            DB_HOST, DB_NAME, DB_CHARSET
        );
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            http_response_code(500);
            die(json_encode(['error' => 'Database connection failed: ' . $e->getMessage()]));
        }
    }
    return $pdo;
}
