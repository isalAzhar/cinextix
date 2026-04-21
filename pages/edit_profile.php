<?php
// ============================================================
//  CineXtix — Edit Profil
// ============================================================
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';
startSession();

// 🔐 Wajib login
if (empty($_SESSION['user_id'])) {
    header('Location: login.php?redirect=edit_profile');
    exit;
}

$userId = (int)$_SESSION['user_id'];
$pdo = getDB();

// Ambil data user
$stmt = $pdo->prepare("SELECT username, email, phone FROM users WHERE id = ?");
$stmt->execute([$userId]);
$user = $stmt->fetch();

if (!$user) {
    session_unset();
    session_destroy();
    header('Location: ../index.php');
    exit;
}

// Proses form update
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newUsername = trim($_POST['username'] ?? '');
    $newPhone = trim($_POST['phone'] ?? '');
    $currentPassword = $_POST['current_password'] ?? '';
    $newPassword = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    
    $errors = [];
    
    // Validasi username
    if ($newUsername === '') {
        $errors[] = 'Username tidak boleh kosong.';
    } elseif (strlen($newUsername) < 3) {
        $errors[] = 'Username minimal 3 karakter.';
    } else {
        // Cek username sudah dipakai user lain?
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? AND id != ?");
        $stmt->execute([$newUsername, $userId]);
        if ($stmt->fetch()) {
            $errors[] = 'Username sudah digunakan orang lain.';
        }
    }
    
    // Validasi phone (opsional)
    if ($newPhone !== '' && !preg_match('/^[\d\+\-\s\(\)]{8,20}$/', $newPhone)) {
        $errors[] = 'Format nomor telepon tidak valid.';
    }
    
    // Validasi ganti password (jika diisi)
    if ($newPassword !== '') {
        if (strlen($newPassword) < 6) {
            $errors[] = 'Password baru minimal 6 karakter.';
        }
        if ($newPassword !== $confirmPassword) {
            $errors[] = 'Konfirmasi password tidak cocok.';
        }
        if ($currentPassword === '') {
            $errors[] = 'Masukkan password lama untuk mengganti password.';
        } elseif (!password_verify($currentPassword, $user['password'])) {
            // Perlu ambil password hash dari DB
            $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
            $stmt->execute([$userId]);
            $pwdRow = $stmt->fetch();
            if (!password_verify($currentPassword, $pwdRow['password'])) {
                $errors[] = 'Password lama tidak sesuai.';
            }
        }
    }
    
    // Jika tidak ada error, update database
    if (empty($errors)) {
        $updateFields = [];
        $params = [];
        
        if ($newUsername !== $user['username']) {
            $updateFields[] = "username = ?";
            $params[] = $newUsername;
        }
        if ($newPhone !== $user['phone']) {
            $updateFields[] = "phone = ?";
            $params[] = $newPhone !== '' ? $newPhone : null;
        }
        if ($newPassword !== '') {
            $updateFields[] = "password = ?";
            $params[] = password_hash($newPassword, PASSWORD_DEFAULT);
        }
        
        if (!empty($updateFields)) {
            $params[] = $userId;
            $sql = "UPDATE users SET " . implode(', ', $updateFields) . " WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            
            // Update session username jika berubah
            if ($newUsername !== $user['username']) {
                $_SESSION['username'] = $newUsername;
            }
            
            $message = '✅ Profil berhasil diperbarui!';
            $messageType = 'success';
            // Refresh data user
            $user['username'] = $newUsername;
            $user['phone'] = $newPhone;
        }
    } else {
        $message = '❌ ' . implode('<br>', $errors);
        $messageType = 'error';
    }
}

$pageTitle = 'Edit Profil — CineXtix';
$extraCss  = 'profile';
$rootPath  = '../';
include __DIR__ . '/../includes/header.php';
?>

<div class="page-hdr">
  <a class="back-btn" href="profile.php">&#8592;</a>
  <span class="page-hdr-title">Edit Profil</span>
</div>

<div class="profile-container">
  
  <div class="edit-card">
    <h2>✏️ Edit Informasi Akun</h2>
    
    <?php if ($message): ?>
      <div class="alert alert-<?= $messageType ?>"><?= $message ?></div>
    <?php endif; ?>
    
    <form method="POST" class="edit-form">
      
      <!-- Username -->
      <div class="form-group">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" 
               value="<?= htmlspecialchars($user['username']) ?>" required
               placeholder="Nama pengguna">
        <small class="form-hint">Minimal 3 karakter, unik</small>
      </div>
      
      <!-- Email (readonly) -->
      <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" value="<?= htmlspecialchars($user['email']) ?>" readonly
               class="form-input-readonly">
        <small class="form-hint">Email tidak dapat diubah. Hubungi admin jika perlu perubahan.</small>
      </div>
      
      <!-- Phone -->
      <div class="form-group">
        <label for="phone">Nomor Telepon (Opsional)</label>
        <input type="tel" id="phone" name="phone" 
               value="<?= htmlspecialchars($user['phone'] ?? '') ?>"
               placeholder="08xx-xxxx-xxxx">
      </div>
      
      <!-- Change Password Section -->
      <div class="form-divider">
        <span>🔐 Ganti Password</span>
      </div>
      
      <div class="form-group">
        <label for="current_password">Password Lama</label>
        <input type="password" id="current_password" name="current_password" 
               placeholder="••••••••" autocomplete="current-password">
        <small class="form-hint">Kosongkan jika tidak ingin mengganti password</small>
      </div>
      
      <div class="form-row">
        <div class="form-group">
          <label for="new_password">Password Baru</label>
          <input type="password" id="new_password" name="new_password" 
                 placeholder="••••••••" autocomplete="new-password">
        </div>
        <div class="form-group">
          <label for="confirm_password">Konfirmasi Password Baru</label>
          <input type="password" id="confirm_password" name="confirm_password" 
                 placeholder="••••••••" autocomplete="new-password">
        </div>
      </div>
      
      <!-- Actions -->
      <div class="form-actions">
        <a href="profile.php" class="btn-secondary">Batal</a>
        <button type="submit" class="btn-primary">💾 Simpan Perubahan</button>
      </div>
      
    </form>
  </div>
  
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>