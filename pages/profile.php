<?php
// ============================================================
//  CineXtix — Halaman Profil User
// ============================================================
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';
startSession();

// 🔐 Wajib login
if (empty($_SESSION['user_id'])) {
    header('Location: login.php?redirect=profile');
    exit;
}

$userId = (int)$_SESSION['user_id'];
$pdo = getDB();

// ---- Ambil data user ----
$stmt = $pdo->prepare("SELECT id, username, email, phone, created_at FROM users WHERE id = ?");
$stmt->execute([$userId]);
$user = $stmt->fetch();

if (!$user) {
    session_unset();
    session_destroy();
    header('Location: ../index.php');
    exit;
}

// ---- Ambil riwayat transaksi ----
$stmt = $pdo->prepare("
    SELECT 
        b.id, b.ticket_code, b.movie_id, b.cinema_id, c.name as cinema_name,
        b.show_date, b.show_time, b.show_format, b.seats, b.total_price,
        b.payment_method, b.status, b.created_at,
        m.title as movie_title, m.poster
    FROM bookings b
    LEFT JOIN movies m ON b.movie_id = m.id
    LEFT JOIN cinemas c ON b.cinema_id = c.id
    WHERE b.user_id = ?
    ORDER BY b.created_at DESC
    LIMIT 20
");
$stmt->execute([$userId]);
$bookings = $stmt->fetchAll();

$pageTitle = 'Profil Saya — CineXtix';
$extraCss  = 'profile';
$rootPath  = '../';
$activePage = 'profile';
include __DIR__ . '/../includes/header.php';
?>

<div class="page-hdr">
  <a class="back-btn" href="<?= $rootPath ?>index.php">&#8592;</a>
  <span class="page-hdr-title">Profil Saya</span>
</div>

<div class="profile-container">

  <!-- Profile Card -->
  <div class="profile-card">
    <div class="profile-avatar">
      <span class="avatar-initial"><?= strtoupper(substr($user['username'], 0, 1)) ?></span>
    </div>
    <div class="profile-info">
      <h2 class="profile-name"><?= htmlspecialchars($user['username']) ?></h2>
      <p class="profile-email"><?= htmlspecialchars($user['email']) ?></p>
      <p class="profile-joined">
        <small>📅 Bergabung sejak <?= date('d M Y', strtotime($user['created_at'])) ?></small>
      </p>
    </div>
    <a href="edit_profile.php" class="btn-edit-profile">✏️ Edit Profil</a>
  </div>

  <!-- Contact Info -->
  <div class="profile-section">
    <h3>📋 Informasi Kontak</h3>
    <div class="info-grid">
      <div class="info-item">
        <span class="info-label">Email</span>
        <span class="info-value"><?= htmlspecialchars($user['email']) ?></span>
      </div>
      <div class="info-item">
        <span class="info-label">Nomor Telepon</span>
        <span class="info-value">
          <?= $user['phone'] ? htmlspecialchars($user['phone']) : '<em class="text-muted">Belum diisi</em>' ?>
        </span>
      </div>
    </div>
  </div>

  <!-- Transaction History -->
  <div class="profile-section">
    <div class="section-header">
      <h3>🎬 Riwayat Transaksi</h3>
      <span class="badge-count"><?= count($bookings) ?> transaksi</span>
    </div>
    
    <?php if (empty($bookings)): ?>
      <div class="empty-state">
        <p>🎟️ Belum ada riwayat transaksi</p>
        <a href="<?= $rootPath ?>index.php" class="btn-browse">Jelajahi Film</a>
      </div>
    <?php else: ?>
      <div class="booking-list">
        <?php foreach ($bookings as $b): 
          $seats = json_decode($b['seats'], true);
        ?>
        <div class="booking-card">
          <div class="booking-poster">
            <img src="<?= htmlspecialchars($b['poster'] ?? 'https://via.placeholder.com/80x120') ?>" 
                 alt="<?= htmlspecialchars($b['movie_title']) ?>">
          </div>
          <div class="booking-details">
            <div class="booking-header">
              <h4><?= htmlspecialchars($b['movie_title']) ?></h4>
              <span class="status-badge status-<?= $b['status'] ?>"><?= ucfirst($b['status']) ?></span>
            </div>
            <div class="booking-info">
              <span>🎬 <?= htmlspecialchars($b['cinema_name']) ?></span>
              <span>📅 <?= date('d M Y', strtotime($b['show_date'])) ?> · <?= htmlspecialchars($b['show_time']) ?></span>
              <span>🎟️ Kursi: <?= implode(', ', $seats) ?> (<?= htmlspecialchars($b['show_format']) ?>)</span>
              <span>💳 <?= htmlspecialchars($b['payment_method']) ?></span>
            </div>
            <div class="booking-footer">
              <span class="booking-total"><?= formatRupiah($b['total_price']) ?></span>
              <span class="booking-code">Kode: <?= htmlspecialchars($b['ticket_code']) ?></span>
            </div>
          </div>
          <a href="success.php?code=<?= urlencode($b['ticket_code']) ?>" class="btn-view-ticket">Lihat Tiket</a>
        </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>

</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>