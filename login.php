<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';

if (is_logged_in()) {
    header('Location: dashboard.php');
    exit;
}

$cfg = get_pengaturan(get_db());
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Username dan password wajib diisi.';
    } else {
        $pdo = get_db();
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? AND role = 'admin' LIMIT 1");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user'] = [
                'id_user' => (int)$user['id_user'],
                'username' => $user['username'],
                'nama' => $user['nama'],
                'role' => 'admin',
            ];
            header('Location: dashboard.php');
            exit;
        } else {
            $error = 'Username atau password Admin salah.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login Admin — <?= e($cfg['nama_sekolah']) ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="icon" type="image/jpeg" href="assets/img/logo-tut-wuri.jpg" />
  <style>
    body {
      font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
      background: radial-gradient(circle at 80% 15%, rgba(37, 99, 235, 0.08), transparent 45%), #f8fafc;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }
    .login-card {
      max-width: 420px;
      width: 100%;
      background: #fff;
      border: 1px solid #e2e8f0;
      border-radius: 18px;
      padding: 36px;
      box-shadow: 0 14px 36px rgba(15, 41, 66, 0.07);
    }
  </style>
</head>
<body>

<div class="login-card">
  <div class="text-center mb-4">
    <img src="assets/img/logo-tut-wuri.jpg" alt="Logo Tut Wuri Handayani" width="54" height="54" class="mb-3 mx-auto" style="object-fit:contain;">
    <h4 class="fw-bold mb-1" style="color:#0f2942;">Login Admin Sekolah</h4>
    <p class="text-secondary small mb-0"><?= e($cfg['nama_sekolah']) ?></p>
  </div>

  <?php if ($error): ?>
    <div class="alert alert-danger py-2 small rounded-3"><?= e($error) ?></div>
  <?php endif; ?>

  <form method="POST" action="login.php">
    <div class="mb-3">
      <label class="form-label small fw-semibold">Username Admin</label>
      <input type="text" name="username" class="form-control rounded-3" required autofocus placeholder="Masukkan username">
    </div>
    <div class="mb-4">
      <label class="form-label small fw-semibold">Password</label>
      <input type="password" name="password" class="form-control rounded-3" required placeholder="Masukkan password">
    </div>
    <button type="submit" class="btn w-100 rounded-pill py-2 fw-semibold text-white" style="background:#0f2942;">
      Masuk ke Dashboard Admin
    </button>
  </form>

  <div class="text-center mt-4">
    <a href="index.php" class="small text-decoration-none text-secondary">&larr; Kembali ke Halaman Publik</a>
  </div>
</div>

</body>
</html>
