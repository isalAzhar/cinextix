<?php
// ============================================================
//  CineXtix — Pilih Kursi
// ============================================================
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';
startSession();
// 🔐 CEK LOGIN: User wajib login untuk memesan
if (empty($_SESSION['user_id'])) {
    // Simpan data POST ke pending_booking agar tidak hilang setelah redirect
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['movie_id'])) {
        $_SESSION['pending_booking'] = [
            'movie_id'    => filter_input(INPUT_POST, 'movie_id',    FILTER_VALIDATE_INT),
            'cinema_id'   => filter_input(INPUT_POST, 'cinema_id',   FILTER_SANITIZE_SPECIAL_CHARS),
            'cinema_name' => filter_input(INPUT_POST, 'cinema_name', FILTER_SANITIZE_SPECIAL_CHARS),
            'show_time'   => filter_input(INPUT_POST, 'show_time',   FILTER_SANITIZE_SPECIAL_CHARS),
            'show_format' => filter_input(INPUT_POST, 'show_format', FILTER_SANITIZE_SPECIAL_CHARS),
            'show_date'   => date('Y-m-d'),
        ];
    }
    header('Location: login.php?redirect=seat');
    exit;
}
// Terima data dari POST (dari detail.php) atau dari session (jika back-navigate)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $booking = [
        'movie_id'    => filter_input(INPUT_POST, 'movie_id',    FILTER_VALIDATE_INT),
        'cinema_id'   => filter_input(INPUT_POST, 'cinema_id',   FILTER_SANITIZE_SPECIAL_CHARS),
        'cinema_name' => filter_input(INPUT_POST, 'cinema_name', FILTER_SANITIZE_SPECIAL_CHARS),
        'show_time'   => filter_input(INPUT_POST, 'show_time',   FILTER_SANITIZE_SPECIAL_CHARS),
        'show_format' => filter_input(INPUT_POST, 'show_format', FILTER_SANITIZE_SPECIAL_CHARS),
        'show_date'   => date('Y-m-d'),
    ];
    $_SESSION['booking'] = $booking;
} elseif (!empty($_SESSION['booking'])) {
    $booking = $_SESSION['booking'];
} else {
    // Tidak ada data → redirect ke beranda
    header('Location: ../index.php');
    exit;
}

$movie  = getMovie((int) $booking['movie_id']);
$cinema = getCinema($booking['cinema_id']);

if (!$movie || !$cinema) {
    header('Location: ../index.php');
    exit;
}

// Ambil kursi yang sudah terisi dari database
$takenSeats = getTakenSeats(
    $movie['id'],
    $cinema['id'],
    $booking['show_date'],
    $booking['show_time'],
    $booking['show_format']
);

// Konfigurasi peta kursi
$rows = ['A','B','C','D','E','F','G','H'];
$cols = 10;
$premiumRows = PREMIUM_ROWS;

$pageTitle = 'Pilih Kursi — CineXtix';
$extraCss  = 'seat';
$rootPath  = '../';
include __DIR__ . '/../includes/header.php';
?>

<!-- PAGE HEADER -->
<div class="page-hdr">
  <a class="back-btn" href="detail.php?id=<?= $movie['id'] ?>">&#8592;</a>
  <span class="page-hdr-title">Pilih Kursi</span>
</div>

<!-- STEP INDICATOR -->
<div class="steps">
  <div class="step done"><div class="step-num">&#10003;</div><span>Film</span></div>
  <div class="step-line done"></div>
  <div class="step active"><div class="step-num">2</div><span>Kursi</span></div>
  <div class="step-line"></div>
  <div class="step"><div class="step-num">3</div><span>Bayar</span></div>
</div>

<!-- SEAT LAYOUT -->
<div class="seat-layout">

  <!-- Movie strip -->
  <div class="seat-movie-strip">
    <div class="seat-strip-poster">
      <img id="strip-poster" src="<?= htmlspecialchars($movie['poster']) ?>" alt="<?= htmlspecialchars($movie['title']) ?>">
    </div>
    <div class="seat-strip-info">
      <div class="seat-strip-title"><?= htmlspecialchars($movie['title']) ?></div>
      <div class="seat-strip-cinema"><?= htmlspecialchars($booking['cinema_name']) ?></div>
    </div>
    <div class="seat-strip-time">
      <div class="seat-time-big"><?= htmlspecialchars($booking['show_time']) ?></div>
      <div class="seat-date-sm"><?= htmlspecialchars($booking['show_format']) ?></div>
    </div>
  </div>

  <!-- Screen -->
  <div class="screen-wrap">
    <div class="screen-arc"></div>
    <div class="screen-label">L a y a r</div>
  </div>

  <!-- Legend -->
  <div class="seat-legend">
    <div class="leg-item">
      <div class="leg-swatch" style="background:rgba(255,255,255,0.06);border:1px solid rgba(255,255,255,0.12)"></div>
      Tersedia
    </div>
    <div class="leg-item">
      <div class="leg-swatch" style="background:var(--red)"></div>
      Dipilih
    </div>
    <div class="leg-item">
      <div class="leg-swatch" style="background:rgba(255,255,255,0.025);border:1px solid rgba(255,255,255,0.06)"></div>
      Terisi
    </div>
    <div class="leg-item">
      <div class="leg-swatch" style="background:rgba(240,192,64,0.08);border:1px solid rgba(240,192,64,0.3)"></div>
      Premium (+Rp 20rb)
    </div>
  </div>

  <!-- Seat map -->
  <div class="seats-scroll">
    <div class="seat-map" id="seat-map">
      <?php
      $takenSet = array_flip($takenSeats); // untuk O(1) lookup
      foreach ($rows as $row):
        $isPrem = in_array($row, $premiumRows);
      ?>
      <div class="seat-row">
        <div class="row-lbl"><?= $row ?></div>
        <?php for ($col = 1; $col <= $cols; $col++):
          if ($col === 6) echo '<div class="seat-gap"></div>';
          $seatCode = $row . $col;
          $taken    = isset($takenSet[$seatCode]);
          $cls      = $taken ? 'taken' : 'avail';
          $premCls  = $isPrem ? ' prem' : '';
          $onclick  = $taken ? '' : "onclick=\"toggleSeat(this,'{$seatCode}',".($isPrem?'true':'false').")\"";
        ?>
        <button class="seat <?= $cls ?><?= $premCls ?>" <?= $onclick ?>><?= $col ?></button>
        <?php endfor; ?>
      </div>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- Order summary -->
  <div class="order-panel">
    <div class="order-panel-title">RINGKASAN</div>
    <div class="order-row"><span class="lbl">Film</span><span class="val"><?= htmlspecialchars($movie['title']) ?></span></div>
    <div class="order-row"><span class="lbl">Bioskop</span><span class="val"><?= htmlspecialchars($booking['cinema_name']) ?></span></div>
    <div class="order-row"><span class="lbl">Jadwal</span><span class="val"><?= htmlspecialchars($booking['show_time']) ?> · <?= htmlspecialchars($booking['show_format']) ?></span></div>
    <div class="order-row"><span class="lbl">Kursi</span><span class="val" id="ord-seats">Belum dipilih</span></div>
    <div class="order-row"><span class="lbl">Total</span><span class="val price" id="ord-total">Rp 0</span></div>
  </div>

  <!-- Proceed form — submit ke payment.php via POST -->
  <form method="POST" action="payment.php" id="seat-form" style="margin-top:1rem">
    <input type="hidden" name="seats"       id="inp-seats">
    <input type="hidden" name="total_price" id="inp-total">
    <button type="submit" class="btn-full" id="btn-to-pay" disabled>
      Lanjut Pembayaran &rarr;
    </button>
  </form>

</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

<script>
const MOVIE_PRICE     = <?= $movie['price'] ?>;
const FORMAT_SURCHARGE = <?= json_encode(FORMAT_PRICE) ?>;
const PREMIUM_ROWS    = <?= json_encode($premiumRows) ?>;
const PREMIUM_SURCHARGE = <?= PREMIUM_SURCHARGE ?>;
const SHOW_FORMAT     = <?= json_encode($booking['show_format']) ?>;

let selectedSeats = [];

function formatRupiah(n) {
  return 'Rp ' + n.toLocaleString('id-ID');
}

function toggleSeat(el, id, isPrem) {
  const i = selectedSeats.indexOf(id);
  if (i > -1) {
    selectedSeats.splice(i, 1);
    el.classList.remove('selected');
    el.classList.add('avail');
  } else {
    if (selectedSeats.length >= 6) {
      alert('Maksimal 6 kursi per transaksi.');
      return;
    }
    selectedSeats.push(id);
    el.classList.remove('avail');
    el.classList.add('selected');
  }
  updateSummary();
}

function updateSummary() {
  const n = selectedSeats.length;
  const fmtEx = (FORMAT_SURCHARGE[SHOW_FORMAT] || 0) * n;
  let premEx  = 0;
  selectedSeats.forEach(s => {
    if (PREMIUM_ROWS.includes(s[0])) premEx += PREMIUM_SURCHARGE;
  });
  const total = (MOVIE_PRICE * n) + fmtEx + premEx;

  document.getElementById('ord-seats').textContent = n ? selectedSeats.join(', ') : 'Belum dipilih';
  document.getElementById('ord-total').textContent  = formatRupiah(total);
  document.getElementById('btn-to-pay').disabled    = n === 0;

  // Isi hidden inputs untuk form submit
  document.getElementById('inp-seats').value = JSON.stringify(selectedSeats);
  document.getElementById('inp-total').value = total;
}
</script>
