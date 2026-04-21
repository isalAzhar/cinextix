<?php
// ============================================================
//  CineXtix — Halaman Login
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
$redirect = $_GET['redirect'] ?? 'index';

// Proses form login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'] ?? '';

    if ($email && $password) {
        $pdo = getDB();
        $stmt = $pdo->prepare("SELECT id, username, password FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // Login sukses: simpan session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $email;

            // Restore pending booking jika ada
            if (!empty($_SESSION['pending_booking'])) {
                $_SESSION['booking'] = $_SESSION['pending_booking'];
                unset($_SESSION['pending_booking']);
                header('Location: seat.php');
                exit;
            }
            
            // Redirect ke halaman tujuan atau index
            header('Location: ../index.php');
            exit;
        } else {
            $error = 'Email atau password salah!';
        }
    } else {
        $error = 'Email dan password wajib diisi!';
    }
}

$pageTitle = 'Masuk — CineXtix';
$rootPath = '../';
include __DIR__ . '/../includes/header.php';
?>

<div class="auth-container">
  <div class="auth-card">
    <h2>🎬 Masuk ke CineXtix</h2>
    
    <?php if ($error): ?>
      <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" class="auth-form">
      <input type="hidden" name="redirect" value="<?= htmlspecialchars($redirect) ?>">
      
      <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" required 
               placeholder="contoh@email.com"
               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required 
               placeholder="••••••••">
      </div>

      <button type="submit" class="btn-full">Masuk</button>
    </form>

    <p class="auth-switch">
      Belum punya akun? <a href="register.php">Daftar sekarang</a>
    </p>
  </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>