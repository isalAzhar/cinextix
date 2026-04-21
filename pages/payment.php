<?php
// ============================================================
//  CineXtix — Halaman Pembayaran (FIXED)
//  Fix: readonly field + hidden input agar data terkirim
// ============================================================
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';
startSession();

// ---- Wajib login untuk membayar ----
if (empty($_SESSION['user_id'])) {
    header('Location: login.php?redirect=payment');
    exit;
}

$isLoggedIn = true;
$userData   = null;
$stmt = getDB()->prepare("SELECT username, email, phone FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$userData = $stmt->fetch();
if (!$userData) {
    session_unset(); session_destroy();
    header('Location: login.php');
    exit;
}

// ---- Terima seats dari POST (dari seat.php) ----
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['seats'])) {
    if (empty($_SESSION['booking'])) {
        header('Location: ../index.php'); exit;
    }
    $incomingSeats = json_decode($_POST['seats'] ?? '[]', true);
    if (!is_array($incomingSeats) || count($incomingSeats) === 0) {
        header('Location: seat.php'); exit;
    }
    $_SESSION['booking']['seats']       = $incomingSeats;
    $_SESSION['booking']['total_price'] = (int)filter_input(INPUT_POST, 'total_price', FILTER_VALIDATE_INT);
}

// ---- Validasi session ----
if (empty($_SESSION['booking']) || empty($_SESSION['booking']['seats'])) {
    header('Location: ../index.php'); exit;
}

$booking   = $_SESSION['booking'];
$movie     = getMovie((int)$booking['movie_id']);
$cinema    = getCinema($booking['cinema_id']);
if (!$movie || !$cinema) { header('Location: ../index.php'); exit; }

$seats     = $booking['seats'];
$priceData = calcTotal($movie['price'], $booking['show_format'], $seats);

$csrfToken = bin2hex(random_bytes(32));
$_SESSION['csrf_token'] = $csrfToken;

$payErrors = $_SESSION['payment_errors'] ?? [];
unset($_SESSION['payment_errors']);

// Pre-fill dari user session
$fillName  = $isLoggedIn ? htmlspecialchars($userData['username'] ?? '') : '';
$fillEmail = $isLoggedIn ? htmlspecialchars($userData['email']    ?? '') : '';
$fillPhone = $isLoggedIn ? htmlspecialchars($userData['phone']    ?? '') : '';

$pageTitle = 'Pembayaran — CineXtix';
$extraCss  = 'payment';
$rootPath  = '../';
include __DIR__ . '/../includes/header.php';
?>

<div class="page-hdr">
  <a class="back-btn" href="seat.php">&#8592;</a>
  <span class="page-hdr-title">Pembayaran</span>
</div>

<div class="steps">
  <div class="step done"><div class="step-num">&#10003;</div><span>Film</span></div>
  <div class="step-line done"></div>
  <div class="step done"><div class="step-num">&#10003;</div><span>Kursi</span></div>
  <div class="step-line done"></div>
  <div class="step active"><div class="step-num">3</div><span>Bayar</span></div>
</div>

<div class="payment-layout">

  <?php if ($payErrors): ?>
  <div class="pay-error-box">
    <?php foreach ($payErrors as $err): ?>
    <div>&#9888; <?= htmlspecialchars($err) ?></div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>

  <p class="pay-section-title" style="margin-top:1.5rem">RINGKASAN PESANAN</p>
  <div class="card">
    <?php
    $rows = [
        ['Film',        htmlspecialchars($movie['title'])],
        ['Bioskop',     htmlspecialchars($booking['cinema_name'])],
        ['Tanggal',     htmlspecialchars($booking['show_date'])],
        ['Jadwal',      htmlspecialchars($booking['show_time']).' &bull; '.htmlspecialchars($booking['show_format'])],
        ['Kursi',       implode(', ', $seats)],
        ['Harga Tiket', formatRupiah($movie['price']).' &times; '.count($seats)],
    ];
    $fmtPrices = FORMAT_PRICE;
    if (($fmtPrices[$booking['show_format']] ?? 0) > 0) {
        $rows[] = ['Surcharge '.$booking['show_format'],
                   formatRupiah($fmtPrices[$booking['show_format']]).' &times; '.count($seats)];
    }
    if ($priceData['premSurcharge'] > 0) {
        $rows[] = ['Kursi Premium', formatRupiah($priceData['premSurcharge'])];
    }
    foreach ($rows as [$k,$v]): ?>
    <div class="pay-summary-row"><span class="k"><?= $k ?></span><span class="v"><?= $v ?></span></div>
    <?php endforeach; ?>
    <div class="pay-summary-row total">
      <span class="k">Total Pembayaran</span>
      <span class="v"><?= formatRupiah($priceData['total']) ?></span>
    </div>
  </div>

  <form method="POST" action="process_payment.php" id="payment-form">
    <input type="hidden" name="csrf_token"     value="<?= htmlspecialchars($csrfToken) ?>">
    <input type="hidden" name="verified_total" value="<?= (int)$priceData['total'] ?>">

    <p class="pay-section-title">DATA PEMESAN</p>
    <div class="card">
      <?php if ($isLoggedIn): ?>
      <!-- FIX: Untuk user login, pakai hidden inputs agar data PASTI terkirim,
           tampilkan sebagai display saja. Readonly inputs kadang tidak terkirim. -->
      <input type="hidden" name="customer_name"  value="<?= $fillName ?>">
      <input type="hidden" name="customer_email" value="<?= $fillEmail ?>">
      <input type="hidden" name="customer_phone" value="<?= $fillPhone ?>">

      <div class="pay-user-info">
        <div class="pay-user-avatar"><?= mb_strtoupper(mb_substr($userData['username'] ?? 'U', 0, 1)) ?></div>
        <div class="pay-user-detail">
          <div class="pay-user-name"><?= htmlspecialchars($userData['username'] ?? '') ?></div>
          <div class="pay-user-email"><?= htmlspecialchars($userData['email'] ?? '') ?></div>
          <?php if ($userData['phone']): ?>
          <div class="pay-user-phone">&#128222; <?= htmlspecialchars($userData['phone']) ?></div>
          <?php endif; ?>
        </div>
        <a href="edit_profile.php" class="pay-user-edit" title="Edit profil">&#9998;</a>
      </div>

      <?php else: ?>
      <div class="form-group">
        <label class="form-label" for="inp-name">Nama Lengkap</label>
        <input class="form-input" type="text" id="inp-name" name="customer_name"
               placeholder="Masukkan nama lengkap" autocomplete="name" required>
      </div>
      <div class="form-group">
        <label class="form-label" for="inp-email">Alamat Email</label>
        <input class="form-input" type="email" id="inp-email" name="customer_email"
               placeholder="nama@email.com" autocomplete="email" required>
      </div>
      <div class="form-group" style="margin-bottom:0">
        <label class="form-label" for="inp-phone">Nomor Telepon</label>
        <input class="form-input" type="tel" id="inp-phone" name="customer_phone"
               placeholder="08xx-xxxx-xxxx" autocomplete="tel">
      </div>
      <?php endif; ?>
    </div>

    <p class="pay-section-title">METODE PEMBAYARAN</p>
    <div class="card">
      <div class="pay-methods-grid">

        <label class="pay-method-btn">
          <input type="radio" name="payment_method" value="gopay" style="display:none" onchange="selectPay(this)">
          <div class="pay-logo-wrap gopay">
            <svg viewBox="0 0 60 24" xmlns="http://www.w3.org/2000/svg">
              <circle cx="12" cy="12" r="11" fill="white" opacity=".25"/>
              <text x="12" y="17" text-anchor="middle" fill="white" font-size="13" font-weight="bold" font-family="Arial,sans-serif">G</text>
              <text x="30" y="17" fill="white" font-size="13" font-weight="bold" font-family="Arial,sans-serif">Pay</text>
            </svg>
          </div>
          <span class="pay-name">GoPay</span>
        </label>

        <label class="pay-method-btn">
          <input type="radio" name="payment_method" value="ovo" style="display:none" onchange="selectPay(this)">
          <div class="pay-logo-wrap ovo">
            <svg viewBox="0 0 60 24" xmlns="http://www.w3.org/2000/svg">
              <text x="30" y="18" text-anchor="middle" fill="white" font-size="16" font-weight="900" font-family="Arial,sans-serif" letter-spacing="2">OVO</text>
            </svg>
          </div>
          <span class="pay-name">OVO</span>
        </label>

        <label class="pay-method-btn">
          <input type="radio" name="payment_method" value="dana" style="display:none" onchange="selectPay(this)">
          <div class="pay-logo-wrap dana">
            <svg viewBox="0 0 70 24" xmlns="http://www.w3.org/2000/svg">
              <text x="35" y="18" text-anchor="middle" fill="white" font-size="16" font-weight="bold" font-family="Arial,sans-serif" letter-spacing="1">DANA</text>
            </svg>
          </div>
          <span class="pay-name">Dana</span>
        </label>

        <label class="pay-method-btn">
          <input type="radio" name="payment_method" value="bca" style="display:none" onchange="selectPay(this)">
          <div class="pay-logo-wrap bca">
            <svg viewBox="0 0 80 24" xmlns="http://www.w3.org/2000/svg">
              <text x="40" y="17" text-anchor="middle" fill="white" font-size="13" font-weight="bold" font-family="Arial,sans-serif">Bank BCA</text>
            </svg>
          </div>
          <span class="pay-name">BCA Transfer</span>
        </label>

        <label class="pay-method-btn">
          <input type="radio" name="payment_method" value="mandiri" style="display:none" onchange="selectPay(this)">
          <div class="pay-logo-wrap mandiri">
            <svg viewBox="0 0 80 24" xmlns="http://www.w3.org/2000/svg">
              <text x="40" y="17" text-anchor="middle" fill="#F5A623" font-size="13" font-weight="bold" font-family="Arial,sans-serif">MANDIRI</text>
            </svg>
          </div>
          <span class="pay-name">Mandiri</span>
        </label>

        <label class="pay-method-btn">
          <input type="radio" name="payment_method" value="cc" style="display:none" onchange="selectPay(this)">
          <div class="pay-logo-wrap cc">
            <svg viewBox="0 0 50 32" xmlns="http://www.w3.org/2000/svg">
              <rect width="50" height="32" rx="4" fill="#1A1F36"/>
              <rect x="4" y="9" width="42" height="7" fill="#F0C040" opacity=".9"/>
              <circle cx="35" cy="23" r="6" fill="#EB001B" opacity=".9"/>
              <circle cx="43" cy="23" r="6" fill="#F79E1B" opacity=".8"/>
            </svg>
          </div>
          <span class="pay-name">Kartu Kredit</span>
        </label>

      </div>
    </div>

    <div class="pay-action">
      <button type="submit" class="btn-full" id="btn-bayar">
        &#128274; Bayar Sekarang &mdash; <?= formatRupiah($priceData['total']) ?>
      </button>
      <p class="pay-secure-note">&#128274; Transaksi dilindungi enkripsi SSL 256-bit</p>
    </div>
  </form>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

<script>
function selectPay(radio) {
  document.querySelectorAll('.pay-method-btn').forEach(function(b) { b.classList.remove('active'); });
  radio.closest('label').classList.add('active');
}

document.getElementById('payment-form').addEventListener('submit', function(e) {
  var method = document.querySelector('input[name="payment_method"]:checked');

  <?php if (!$isLoggedIn): ?>
  var name  = document.getElementById('inp-name').value.trim();
  var email = document.getElementById('inp-email').value.trim();
  if (!name)  { e.preventDefault(); alert('Mohon isi nama lengkap Anda.'); return; }
  if (!email) { e.preventDefault(); alert('Mohon isi alamat email yang valid.'); return; }
  <?php endif; ?>

  if (!method) { e.preventDefault(); alert('Mohon pilih metode pembayaran terlebih dahulu.'); return; }

  var btn = document.getElementById('btn-bayar');
  btn.style.opacity = '0.7';
  btn.style.pointerEvents = 'none';
  btn.innerHTML = '&#9203; Memproses Pembayaran...';
});
</script>
