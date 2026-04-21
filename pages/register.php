<?php
// ============================================================
//  CineXtix — Halaman Register
// ============================================================
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';
startSession();

// Jika sudah login, redirect ke index
if (!empty($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit;
}

$error = '';
$success = '';

// Proses form register
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    // Validasi
    if (!$username || !$email || !$password) {
        $error = 'Username, email, dan password wajib diisi!';
    } elseif (strlen($username) < 3) {
        $error = 'Username minimal 3 karakter!';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter!';
    } elseif ($password !== $confirm) {
        $error = 'Konfirmasi password tidak cocok!';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid!';
    } elseif ($phone !== '' && !preg_match('/^[\d\+\-\s\(\)]{8,20}$/', $phone)) {
        $error = 'Format nomor telepon tidak valid!';
    } else {
        $pdo = getDB();
        
        // Cek email/username sudah ada?
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? OR username = ?");
        $stmt->execute([$email, $username]);
        
        if ($stmt->fetch()) {
            $error = 'Email atau username sudah terdaftar!';
        } else {
            // Insert user baru dengan password terenkripsi + phone
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password, phone) VALUES (?, ?, ?, ?)");
            
            if ($stmt->execute([$username, $email, $hashed, $phone !== '' ? $phone : null])) {
                $success = 'Registrasi berhasil! Silakan login.';
            } else {
                $error = 'Gagal mendaftar, coba lagi.';
            }
        }
    }
}

$pageTitle = 'Daftar — CineXtix';
$rootPath = '../';
include __DIR__ . '/../includes/header.php';
?>

<div class="auth-container">
  <div class="auth-card">
    <h2>✨ Daftar Akun Baru</h2>
    
    <?php if ($error): ?>
      <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
      <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
      <p><a href="login.php" class="btn-full">Ke Halaman Login</a></p>
    <?php else: ?>
      <form method="POST" class="auth-form">
        
        <!-- Username -->
        <div class="form-group">
          <label for="username">Username *</label>
          <input type="text" id="username" name="username" required 
                 placeholder="Nama pengguna" minlength="3"
                 value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
        </div>

        <!-- Email -->
        <div class="form-group">
          <label for="email">Email *</label>
          <input type="email" id="email" name="email" required 
                 placeholder="contoh@email.com"
                 value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
        </div>

        <!-- Phone (Opsional) -->
        <div class="form-group">
          <label for="phone">Nomor Telepon <small>(Opsional)</small></label>
          <input type="tel" id="phone" name="phone" 
                 placeholder="08xx-xxxx-xxxx"
                 pattern="^[\d\+\-\s\(\)]{8,20}$"
                 title="Masukkan nomor telepon yang valid (min. 8 angka)"
                 value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
          <small class="form-hint">Contoh: 081234567890 atau +62 812-3456-7890</small>
        </div>

        <!-- Password -->
        <div class="form-group">
          <label for="password">Password *</label>
          <input type="password" id="password" name="password" required 
                 placeholder="Minimal 6 karakter" minlength="6">
        </div>

        <!-- Confirm Password -->
        <div class="form-group">
          <label for="confirm_password">Konfirmasi Password *</label>
          <input type="password" id="confirm_password" name="confirm_password" required 
                 placeholder="Ulangi password">
        </div>

        <button type="submit" class="btn-full">Daftar Sekarang</button>
      </form>

      <p class="auth-switch">
        Sudah punya akun? <a href="login.php">Masuk di sini</a>
      </p>
    <?php endif; ?>
  </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>