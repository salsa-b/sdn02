<?php
$pageTitle = 'Kelas & Mata Pelajaran — SDN 02 Bandar Putih';
$pageHeading = 'Kelola Kelas & Mata Pelajaran';
$basePath = '../';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/header_admin.php';
require_admin('../login.php');

$pdo = get_db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type = $_POST['type'] ?? '';
    if ($type === 'add_kelas') {
        $pdo->prepare('INSERT INTO kelas (nama_kelas, tahun_ajaran, id_guru) VALUES (?, ?, ?)')->execute([
            trim($_POST['nama_kelas']),
            trim($_POST['tahun_ajaran']),
            $_POST['id_guru'] ?: null,
        ]);
        set_flash('success', 'Kelas berhasil ditambahkan.');
    } elseif ($type === 'del_kelas') {
        $pdo->prepare('DELETE FROM kelas WHERE id_kelas = ?')->execute([(int)$_POST['id_kelas']]);
        set_flash('success', 'Kelas berhasil dihapus.');
    } elseif ($type === 'add_mapel') {
        $pdo->prepare('INSERT INTO mapel (nama_mapel) VALUES (?)')->execute([trim($_POST['nama_mapel'])]);
        set_flash('success', 'Mata pelajaran berhasil ditambahkan.');
    } elseif ($type === 'del_mapel') {
        $pdo->prepare('DELETE FROM mapel WHERE id_mapel = ?')->execute([(int)$_POST['id_mapel']]);
        set_flash('success', 'Mata pelajaran berhasil dihapus.');
    }
    header('Location: kelas_mapel.php');
    exit;
}

$kelasList = $pdo->query('SELECT k.*, g.nama AS wali_kelas FROM kelas k LEFT JOIN guru g ON k.id_guru = g.id_guru ORDER BY k.nama_kelas ASC')->fetchAll();
$mapelList = $pdo->query('SELECT * FROM mapel ORDER BY id_mapel ASC')->fetchAll();
$guruList = $pdo->query('SELECT id_guru, nama FROM guru ORDER BY nama ASC')->fetchAll();
?>

<div class="row g-4">
  <div class="col-lg-6">
    <div class="bg-white border rounded-3 p-4">
      <h6 class="fw-bold mb-3" style="color:#0f2942;">Data Kelas &amp; Wali Kelas</h6>
      <form method="POST" class="row g-2 mb-3">
        <input type="hidden" name="type" value="add_kelas">
        <div class="col-4">
          <input type="text" name="nama_kelas" class="form-control form-control-sm" placeholder="Nama Kelas" required>
        </div>
        <div class="col-3">
          <input type="text" name="tahun_ajaran" class="form-control form-control-sm" value="2026/2027" required>
        </div>
        <div class="col-5 d-flex gap-1">
          <select name="id_guru" class="form-select form-select-sm">
            <option value="">Wali Kelas</option>
            <?php foreach ($guruList as $g): ?>
              <option value="<?= (int)$g['id_guru'] ?>"><?= e($g['nama']) ?></option>
            <?php endforeach; ?>
          </select>
          <button type="submit" class="btn btn-primary btn-sm">Tambah</button>
        </div>
      </form>
      <table class="table table-sm small align-middle">
        <thead class="table-light"><tr><th>Kelas</th><th>Tahun</th><th>Wali Kelas</th><th>Aksi</th></tr></thead>
        <tbody>
          <?php foreach ($kelasList as $k): ?>
            <tr>
              <td class="fw-semibold"><?= e($k['nama_kelas']) ?></td>
              <td><?= e($k['tahun_ajaran']) ?></td>
              <td><?= e($k['wali_kelas'] ?? '-') ?></td>
              <td>
                <form method="POST" onsubmit="return confirm('Hapus kelas ini?')">
                  <input type="hidden" name="type" value="del_kelas">
                  <input type="hidden" name="id_kelas" value="<?= (int)$k['id_kelas'] ?>">
                  <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2">Hapus</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="col-lg-6">
    <div class="bg-white border rounded-3 p-4">
      <h6 class="fw-bold mb-3" style="color:#0f2942;">Data Mata Pelajaran</h6>
      <form method="POST" class="d-flex gap-2 mb-3">
        <input type="hidden" name="type" value="add_mapel">
        <input type="text" name="nama_mapel" class="form-control form-control-sm" placeholder="Nama Mata Pelajaran" required>
        <button type="submit" class="btn btn-primary btn-sm">Tambah</button>
      </form>
      <table class="table table-sm small align-middle">
        <thead class="table-light"><tr><th>No</th><th>Mata Pelajaran</th><th>Aksi</th></tr></thead>
        <tbody>
          <?php foreach ($mapelList as $i => $m): ?>
            <tr>
              <td><?= $i + 1 ?></td>
              <td class="fw-semibold"><?= e($m['nama_mapel']) ?></td>
              <td>
                <form method="POST" onsubmit="return confirm('Hapus mapel ini?')">
                  <input type="hidden" name="type" value="del_mapel">
                  <input type="hidden" name="id_mapel" value="<?= (int)$m['id_mapel'] ?>">
                  <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2">Hapus</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer_admin.php'; ?>
