<?php
// ============================================================
//  CineXtix — Shared Header (FIXED)
// ============================================================
$pageTitle  = $pageTitle  ?? 'CineXtix — Pesan Tiket Bioskop';
$extraCss   = $extraCss   ?? '';
$rootPath   = $rootPath   ?? '';
$activePage = $activePage ?? '';

if (session_status() === PHP_SESSION_NONE) { session_start(); }
$_loggedIn   = !empty($_SESSION['user_id']);
$_uname      = $_SESSION['username'] ?? 'User'; // login.php simpan key 'username'
$_uinitial   = mb_strtoupper(mb_substr($_uname, 0, 1));
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle) ?></title>
  <link rel="stylesheet" href="<?= $rootPath ?>css/global.css">
  <?php if ($extraCss): ?>
  <link rel="stylesheet" href="<?= $rootPath ?>css/<?= htmlspecialchars($extraCss) ?>.css">
  <?php endif; ?>
</head>
<body>

<nav class="cinav">
  <a class="cinav-logo" href="<?= $rootPath ?>index.php">CINE<span>XTIX</span></a>
  <div class="cinav-links">
    <a class="cinav-link<?= $activePage==='film' ? ' active' : '' ?>" href="<?= $rootPath ?>index.php">Film</a>
    <a class="cinav-link<?= $activePage==='blog' ? ' active' : '' ?>" href="<?= $rootPath ?>pages/blog.php">Blog</a>

    <?php if ($_loggedIn): ?>
    <div class="cinav-user" id="cinav-user-wrap">
      <button class="cinav-avatar-btn" onclick="toggleUserMenu(event)">
        <span class="cinav-avatar"><?= htmlspecialchars($_uinitial) ?></span>
        <span class="cinav-uname"><?= htmlspecialchars(explode(' ', $_uname)[0]) ?></span>
        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
      </button>
      <div class="cinav-dropdown" id="cinav-dd">
        <div class="cinav-dd-info">
          <div class="cinav-dd-name"><?= htmlspecialchars($_uname) ?></div>
          <div class="cinav-dd-email"><?= htmlspecialchars($_SESSION['email'] ?? '') ?></div>
        </div>
        <div class="cinav-dd-sep"></div>
        <a class="cinav-dd-item" href="<?= $rootPath ?>pages/profile.php">&#127915; Tiket Saya</a>
        <a class="cinav-dd-item" href="<?= $rootPath ?>pages/edit_profile.php">&#9998; Edit Profil</a>
        <div class="cinav-dd-sep"></div>
        <a class="cinav-dd-item cinav-dd-logout" href="<?= $rootPath ?>pages/logout.php">&#8592; Keluar</a>
      </div>
    </div>

    <?php else: ?>
    <a class="cinav-btn" href="<?= $rootPath ?>pages/login.php">Masuk</a>
    <?php endif; ?>
  </div>
</nav>

<script>
function toggleUserMenu(e) {
  e.stopPropagation();
  document.getElementById('cinav-dd').classList.toggle('open');
}
document.addEventListener('click', function() {
  var dd = document.getElementById('cinav-dd');
  if (dd) dd.classList.remove('open');
});
</script>
