<?php
// ============================================================
//  CineXtix — Proses Pembayaran (FIXED)
//  Bug fixes:
//  1. ticket_code diperpendek agar muat di VARCHAR(20)
//  2. customer data diambil dari POST (bukan DB) agar tidak
//     bergantung pada nama kolom yang berubah-ubah
//  3. Readonly field tetap dikirim via hidden input di payment.php
// ============================================================
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';
startSession();

// ---- Hanya terima POST ----
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit;
}

// ---- Validasi CSRF ----
$postedCsrf  = $_POST['csrf_token']    ?? '';
$sessionCsrf = $_SESSION['csrf_token'] ?? '';

if (empty($postedCsrf) || empty($sessionCsrf) || !hash_equals($sessionCsrf, $postedCsrf)) {
    $_SESSION['payment_errors'] = ['Sesi tidak valid, silakan ulangi pemesanan.'];
    header('Location: payment.php');
    exit;
}
unset($_SESSION['csrf_token']);

// ---- Validasi session booking ----
if (empty($_SESSION['booking']) || empty($_SESSION['booking']['seats'])) {
    header('Location: ../index.php');
    exit;
}

$booking = $_SESSION['booking'];

// ---- Ambil data customer dari POST ----
// Untuk user login, payment.php sudah mengirim via hidden input
// sehingga data selalu ada di $_POST
$customerName  = trim($_POST['customer_name']  ?? '');
$customerEmail = trim($_POST['customer_email'] ?? '');
$customerPhone = trim($_POST['customer_phone'] ?? '');

// Sanitasi
$customerName  = htmlspecialchars($customerName,  ENT_QUOTES, 'UTF-8');
$customerPhone = htmlspecialchars($customerPhone, ENT_QUOTES, 'UTF-8');

// Validasi email
$validEmail = filter_var($customerEmail, FILTER_VALIDATE_EMAIL);

// ---- Validasi metode pembayaran ----
$paymentMethod = trim($_POST['payment_method'] ?? '');

$errors = [];
if ($customerName === '')  $errors[] = 'Nama lengkap wajib diisi.';
if (!$validEmail)          $errors[] = 'Format email tidak valid.';
if ($paymentMethod === '') $errors[] = 'Metode pembayaran wajib dipilih.';

$validMethods = array_column(PAY_METHODS, 'id');
if ($paymentMethod !== '' && !in_array($paymentMethod, $validMethods)) {
    $errors[] = 'Metode pembayaran tidak dikenali.';
}

if (!empty($errors)) {
    $_SESSION['payment_errors'] = $errors;
    header('Location: payment.php');
    exit;
}

$customerEmail = $validEmail; // gunakan hasil validasi

// ---- Ambil data film ----
$movie = getMovie((int)$booking['movie_id']);
if (!$movie) {
    $_SESSION['payment_errors'] = ['Data film tidak ditemukan. Silakan ulangi pemesanan.'];
    header('Location: ../index.php');
    exit;
}

$seats     = $booking['seats'];
$priceData = calcTotal($movie['price'], $booking['show_format'], $seats);
$showDate  = $booking['show_date'] ?? date('Y-m-d');
$userId    = !empty($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;

// ---- Generate ticket code — maks 20 karakter ----
// Format: CX + 8 hex = 10 karakter, aman masuk VARCHAR(20)
$ticketCode = 'CX' . strtoupper(bin2hex(random_bytes(4)));
// Pastikan unik
$pdo = getDB();
while (true) {
    $chk = $pdo->prepare('SELECT id FROM bookings WHERE ticket_code = ?');
    $chk->execute([$ticketCode]);
    if (!$chk->fetch()) break;
    $ticketCode = 'CX' . strtoupper(bin2hex(random_bytes(4)));
}

// ---- Simpan ke database ----
try {
    $pdo->beginTransaction();

    // Insert bookings
    $stmt = $pdo->prepare("
        INSERT INTO bookings (
            ticket_code, movie_id, cinema_id, show_date, show_time, show_format,
            seats, customer_name, customer_email, customer_phone,
            payment_method, base_price, format_surcharge, premium_surcharge,
            total_price, status, user_id
        ) VALUES (
            ?, ?, ?, ?, ?, ?,
            ?, ?, ?, ?,
            ?, ?, ?, ?,
            ?, 'paid', ?
        )
    ");

    $stmt->execute([
        $ticketCode,
        (int)$booking['movie_id'],
        $booking['cinema_id'],
        $showDate,
        $booking['show_time'],
        $booking['show_format'],
        json_encode($seats),
        $customerName,
        $customerEmail,
        $customerPhone !== '' ? $customerPhone : null,
        $paymentMethod,
        $priceData['base'],
        $priceData['fmtSurcharge'],
        $priceData['premSurcharge'],
        $priceData['total'],
        $userId,
    ]);

    $bookingId = (int)$pdo->lastInsertId();

    // Insert taken_seats
    $stmtSeat = $pdo->prepare("
        INSERT IGNORE INTO taken_seats
            (cinema_id, movie_id, show_date, show_time, show_format, seat_code, booking_id)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
    foreach ($seats as $seatCode) {
        $stmtSeat->execute([
            $booking['cinema_id'],
            (int)$booking['movie_id'],
            $showDate,
            $booking['show_time'],
            $booking['show_format'],
            $seatCode,
            $bookingId,
        ]);
    }

    $pdo->commit();

    // Bersihkan session booking
    unset($_SESSION['booking'], $_SESSION['pending_booking']);
    $_SESSION['last_ticket'] = $ticketCode;

    header('Location: success.php?code=' . urlencode($ticketCode));
    exit;

} catch (PDOException $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    error_log('[CineXtix] PDO Error: ' . $e->getMessage());
    $_SESSION['payment_errors'] = [
        'Gagal memproses pembayaran: ' . $e->getMessage()
    ];
    header('Location: payment.php');
    exit;
} catch (Exception $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    error_log('[CineXtix] Error: ' . $e->getMessage());
    $_SESSION['payment_errors'] = ['Terjadi kesalahan tidak terduga.'];
    header('Location: payment.php');
    exit;
}
