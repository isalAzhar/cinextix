<?php
// ============================================================
//  CineXtix — Halaman Sukses & E-Tiket
// ============================================================
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';
startSession();

// Ambil kode tiket dari URL
$code = filter_input(INPUT_GET, 'code', FILTER_SANITIZE_SPECIAL_CHARS);

// Fallback: cek session
if (!$code && !empty($_SESSION['last_ticket'])) {
    $code = $_SESSION['last_ticket'];
}

if (!$code) {
    header('Location: ../index.php');
    exit;
}

// Ambil data tiket
$ticket = getBookingByCode($code);

// Debug logging
if (!$ticket) {
    error_log('[CineXtix] Ticket not found: ' . $code);
}

if (!$ticket) {
    http_response_code(404);
    $pageTitle  = 'Tiket Tidak Ditemukan — CineXtix';
    $rootPath   = '../';
    include __DIR__ . '/../includes/header.php';
    echo '<div style="padding:4rem;text-align:center;color:var(--text3)">
            <div style="font-size:3rem;margin-bottom:1rem">&#128531;</div>
            <p>Tiket dengan kode <strong>' . htmlspecialchars($code) . '</strong> tidak ditemukan.</p>
            <br>
            <a href="../index.php" style="color:var(--red);font-weight:700">&#8592; Kembali ke Beranda</a>
          </div>';
    include __DIR__ . '/../includes/footer.php';
    exit;
}

// Bersihkan session tiket
unset($_SESSION['last_ticket']);

$pageTitle = 'Pemesanan Berhasil — CineXtix';
$extraCss  = 'payment';
$rootPath  = '../';
include __DIR__ . '/../includes/header.php';
?>

<style>
@media print {
  .cinav, .page-hdr, .success-actions, .cinefooter { display: none !important; }
  body { background: #fff !important; color: #000 !important; }
  .ticket-top { print-color-adjust: exact; -webkit-print-color-adjust: exact; }
  .e-ticket { box-shadow: none; border: 1px solid #ccc; }
}
</style>

<div class="success-wrap">

  <div class="success-icon-ring">&#127881;</div>
  <h1 class="success-title">PEMESANAN BERHASIL!</h1>
  <p class="success-sub">
    Tiket kamu sudah dikonfirmasi.<br>
    Tunjukkan <strong>kode tiket</strong> di bawah kepada petugas bioskop.
  </p>

  <!-- NOMOR TIKET -->
  <div class="ticket-code-highlight">
    <div class="ticket-code-label">NOMOR TIKET KAMU</div>
    <div class="ticket-code-big"><?= htmlspecialchars($ticket['ticket_code']) ?></div>
    <div class="ticket-code-note">Screenshot atau cetak halaman ini sebagai bukti pembelian</div>
  </div>

  <!-- E-TICKET -->
  <div class="e-ticket" id="e-ticket">
    <div class="ticket-top">
      <div class="ticket-logo">CINE<span style="color:var(--text2)">XTIX</span></div>
      <div class="ticket-movie-title"><?= htmlspecialchars($ticket['movie_title']) ?></div>
      <div class="ticket-genres">
        <?php 
        $genres = is_array($ticket['genres']) ? $ticket['genres'] : [];
        echo htmlspecialchars(implode(' &middot; ', $genres)); 
        ?>
      </div>
    </div>

    <div class="ticket-body">
      <div class="ticket-qr">
        <div style="font-size:2.5rem">&#127915;</div>
        <div style="font-size:9px;margin-top:4px;opacity:.5;letter-spacing:1px">SCAN AT ENTRANCE</div>
      </div>
      <div class="ticket-code"><?= htmlspecialchars($ticket['ticket_code']) ?></div>

      <div class="ticket-divider">
        <div class="ticket-notch left"></div>
        <div class="ticket-divider-line"></div>
        <div class="ticket-notch right"></div>
      </div>

      <div class="ticket-grid">
        <div>
          <div class="tkt-cell-lbl">Nama</div>
          <div class="tkt-cell-val"><?= htmlspecialchars($ticket['customer_name']) ?></div>
        </div>
        <div>
          <div class="tkt-cell-lbl">Email</div>
          <div class="tkt-cell-val" style="font-size:11px"><?= htmlspecialchars($ticket['customer_email']) ?></div>
        </div>
        <div>
          <div class="tkt-cell-lbl">Bioskop</div>
          <div class="tkt-cell-val"><?= htmlspecialchars($ticket['cinema_name']) ?></div>
        </div>
        <div>
          <div class="tkt-cell-lbl">Kota</div>
          <div class="tkt-cell-val"><?= htmlspecialchars($ticket['cinema_city'] ?? '-') ?></div>
        </div>
        <div>
          <div class="tkt-cell-lbl">Tanggal</div>
          <div class="tkt-cell-val"><?= htmlspecialchars($ticket['show_date'] ?? '-') ?></div>
        </div>
        <div>
          <div class="tkt-cell-lbl">Jadwal</div>
          <div class="tkt-cell-val"><?= htmlspecialchars($ticket['show_time']) ?></div>
        </div>
        <div>
          <div class="tkt-cell-lbl">Format</div>
          <div class="tkt-cell-val"><?= htmlspecialchars($ticket['show_format']) ?></div>
        </div>
        <div>
          <div class="tkt-cell-lbl">Kursi</div>
          <div class="tkt-cell-val">
            <?php 
            $seats = is_array($ticket['seats']) ? $ticket['seats'] : [];
            echo htmlspecialchars(implode(', ', $seats)); 
            ?>
          </div>
        </div>
        <div>
          <div class="tkt-cell-lbl">Metode Bayar</div>
          <div class="tkt-cell-val"><?= htmlspecialchars(strtoupper($ticket['payment_method'])) ?></div>
        </div>
        <div>
          <div class="tkt-cell-lbl">Total Dibayar</div>
          <div class="tkt-cell-val gold"><?= formatRupiah((int)$ticket['total_price']) ?></div>
        </div>
      </div>
    </div>
  </div>

  <div class="success-actions">
    <button class="action-btn primary" onclick="window.print()">&#128438; Cetak / Simpan PDF</button>
    <a class="action-btn" href="../index.php">&#8592; Kembali ke Beranda</a>
    <a class="action-btn" href="profile.php">&#128274; Lihat Riwayat Transaksi</a>
  </div>

</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>