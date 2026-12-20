<?php
$pageTitle = 'Akun Admin — SDN 02 Bandar Putih';
$pageHeading = 'Pengaturan Akun Admin Sekolah';
$basePath = '../';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/header_admin.php';
require_admin('../login.php');

$pdo = get_db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'add') {
        $username = trim($_POST['username'] ?? '');
        $nama = trim($_POST['nama'] ?? '');
        $password = $_POST['password'] ?? '';
        if ($username === '' || $nama === '' || $password === '') {
            set_flash('danger', 'Semua kolom akun wajib diisi.');
        } else {
            $cek = $pdo->prepare('SELECT COUNT(*) FROM users WHERE username = ?');
            $cek->execute([$username]);
            if ((int)$cek->fetchColumn() > 0) {
                set_flash('danger', 'Username "' . $username . '" sudah digunakan. Silakan pilih username lain.');
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $pdo->prepare("INSERT INTO users (username, password, nama, role) VALUES (?, ?, ?, 'admin')")->execute([$username, $hash, $nama]);
                set_flash('success', 'Akun Admin Sekolah baru berhasil dibuat.');
            }
        }
    } elseif ($action === 'reset_pass') {
        $id = (int)$_POST['id_user'];
        $newPass = $_POST['new_password'] ?? '';
        if ($id !== (int)$user['id_user']) {
            set_flash('danger', 'Anda hanya dapat mengubah password akun Anda sendiri.');
        } elseif ($newPass === '') {
            set_flash('danger', 'Password baru tidak boleh kosong.');
        } else {
            $hash = password_hash($newPass, PASSWORD_DEFAULT);
            $pdo->prepare('UPDATE users SET password = ? WHERE id_user = ?')->execute([$hash, $id]);
            set_flash('success', 'Password akun Anda berhasil diperbarui.');
        }
    } elseif ($action === 'delete') {
        $id = (int)$_POST['id_user'];
        if ($id === (int)$user['id_user']) {
            set_flash('danger', 'Tidak dapat menghapus akun yang sedang login.');
        } else {
            $pdo->prepare('DELETE FROM users WHERE id_user = ?')->execute([$id]);
            set_flash('success', 'Akun admin berhasil dihapus.');
        }
    }
    header('Location: users.php');
    exit;
}

$usersList = $pdo->query("SELECT id_user, username, nama, role, created_at FROM users WHERE role = 'admin' ORDER BY id_user ASC")->fetchAll();
?>

<div class="row g-4 align-items-stretch">
  <div class="col-lg-4">
    <div class="bg-white border rounded-4 shadow-sm p-4 h-100">
      <h6 class="fw-bold mb-1" style="color:#0b1f33;">Tambah Akun Admin</h6>
      <p class="text-secondary small mb-3">Setiap akun yang dibuat memiliki hak akses yang sama sebagai <strong>Admin Sekolah</strong>.</p>
      <form method="POST">
        <input type="hidden" name="action" value="add">
        <div class="mb-3">
          <label class="form-label small fw-semibold mb-1">Username</label>
          <input type="text" name="username" class="form-control form-control-sm" placeholder="Contoh: operator2" required>
        </div>
        <div class="mb-3">
          <label class="form-label small fw-semibold mb-1">Nama Operator / Guru</label>
          <input type="text" name="nama" class="form-control form-control-sm" placeholder="Nama lengkap & gelar" required>
        </div>
        <div class="mb-4">
          <label class="form-label small fw-semibold mb-1">Password</label>
          <input type="password" name="password" class="form-control form-control-sm" placeholder="Minimal 6 karakter" required>
        </div>
        <button type="submit" class="btn btn-primary btn-sm w-100 py-2 fw-semibold">Buat Akun Admin</button>
      </form>
    </div>
  </div>

  <div class="col-lg-8">
    <div class="bg-white border rounded-4 shadow-sm p-4 h-100">
      <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <div>
          <h6 class="fw-bold mb-0" style="color:#0b1f33;">Daftar Akun Admin Sekolah (<?= count($usersList) ?>)</h6>
          <small class="text-secondary">Kelola password atau hapus akun admin tambahan.</small>
        </div>
      </div>
      <div class="table-responsive">
        <table class="table table-hover align-middle small mb-0">
          <thead class="table-light">
            <tr>
              <th class="ps-3 py-2">Username</th>
              <th class="py-2">Nama</th>
              <th class="py-2">Role</th>
              <th class="pe-3 py-2">Ubah Password &amp; Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($usersList as $u): ?>
              <tr>
                <td class="ps-3 py-3 fw-semibold text-nowrap">
                  <?= e($u['username']) ?>
                  <?php if ((int)$u['id_user'] === (int)$user['id_user']): ?>
                    <span class="badge bg-success-subtle text-success ms-1" style="font-size:0.68rem;">Aktif</span>
                  <?php endif; ?>
                </td>
                <td class="py-3"><?= e($u['nama']) ?></td>
                <td class="py-3"><span class="badge bg-primary-subtle text-primary">Admin Sekolah</span></td>
                <td class="pe-3 py-3">
                  <?php if ((int)$u['id_user'] === (int)$user['id_user']): ?>
                    <form method="POST" class="input-group input-group-sm" style="max-width:215px;">
                      <input type="hidden" name="action" value="reset_pass">
                      <input type="hidden" name="id_user" value="<?= (int)$u['id_user'] ?>">
                      <input type="password" name="new_password" class="form-control" placeholder="Password baru Anda" required>
                      <button type="submit" class="btn btn-outline-primary fw-semibold">Ubah</button>
                    </form>
                  <?php else: ?>
                    <form method="POST" onsubmit="return confirm('Hapus akun admin ini?')">
                      <input type="hidden" name="action" value="delete">
                      <input type="hidden" name="id_user" value="<?= (int)$u['id_user'] ?>">
                      <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                    </form>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer_admin.php'; ?>
