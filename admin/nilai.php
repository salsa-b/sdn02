<?php
$pageTitle = 'Nilai Siswa — SDN 02 Bandar Putih';
$pageHeading = 'Kelola Nilai Siswa';
$basePath = '../';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/header_admin.php';
require_admin('../login.php');

$pdo = get_db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'add') {
        $nilaiAngka = (float)$_POST['nilai'];
        if ($nilaiAngka < 0 || $nilaiAngka > 100) {
            set_flash('danger', 'Nilai harus berada pada rentang 0 - 100.');
        } else {
            $pdo->prepare('INSERT INTO nilai (id_siswa, id_mapel, semester, nilai) VALUES (?, ?, ?, ?)')->execute([
                (int)$_POST['id_siswa'],
                (int)$_POST['id_mapel'],
                $_POST['semester'],
                $nilaiAngka,
            ]);
            set_flash('success', 'Nilai siswa berhasil disimpan.');
        }
    } elseif ($action === 'delete') {
        $pdo->prepare('DELETE FROM nilai WHERE id_nilai = ?')->execute([(int)$_POST['id_nilai']]);
        set_flash('success', 'Data nilai berhasil dihapus.');
    }
    header('Location: nilai.php');
    exit;
}

$sql = 'SELECT n.*, s.nama AS nama_siswa, s.nisn, k.nama_kelas, m.nama_mapel FROM nilai n JOIN siswa s ON n.id_siswa = s.id_siswa LEFT JOIN kelas k ON s.id_kelas = k.id_kelas JOIN mapel m ON n.id_mapel = m.id_mapel ORDER BY s.nama ASC, n.semester ASC, m.nama_mapel ASC';
$nilaiList = $pdo->query($sql)->fetchAll();

$siswaList = $pdo->query('SELECT s.id_siswa, s.nama, k.nama_kelas FROM siswa s LEFT JOIN kelas k ON s.id_kelas = k.id_kelas ORDER BY s.nama ASC')->fetchAll();
$mapelList = $pdo->query('SELECT * FROM mapel ORDER BY nama_mapel ASC')->fetchAll();
?>

<div class="bg-white border rounded-3 p-4 mb-4">
  <h6 class="fw-bold mb-3" style="color:#0b1f33;">Input Nilai Siswa</h6>
  <form method="POST" class="row g-2">
    <input type="hidden" name="action" value="add">
    <div class="col-md-4">
      <select name="id_siswa" class="form-select form-select-sm" required>
        <option value="">-- Pilih Siswa --</option>
        <?php foreach ($siswaList as $s): ?>
          <option value="<?= (int)$s['id_siswa'] ?>"><?= e($s['nama']) ?> (<?= e($s['nama_kelas'] ?? '-') ?>)</option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-3">
      <select name="id_mapel" class="form-select form-select-sm" required>
        <option value="">-- Pilih Mapel --</option>
        <?php foreach ($mapelList as $m): ?>
          <option value="<?= (int)$m['id_mapel'] ?>"><?= e($m['nama_mapel']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-2">
      <select name="semester" class="form-select form-select-sm" required>
        <option value="Ganjil">Ganjil</option>
        <option value="Genap">Genap</option>
      </select>
    </div>
    <div class="col-md-3 d-flex gap-2">
      <input type="number" step="0.01" min="0" max="100" name="nilai" class="form-control form-control-sm" placeholder="Nilai (0-100)" required>
      <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
    </div>
  </form>
</div>

<div class="bg-white border rounded-3 p-4">
  <h6 class="fw-bold mb-3" style="color:#0b1f33;">Daftar Nilai Siswa</h6>
  <div class="table-responsive">
    <table class="table table-sm table-hover align-middle small">
      <thead class="table-light">
        <tr>
          <th>NISN</th>
          <th>Nama Siswa</th>
          <th>Kelas</th>
          <th>Mata Pelajaran</th>
          <th>Semester</th>
          <th>Nilai</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($nilaiList as $n): ?>
          <tr>
            <td><?= e($n['nisn']) ?></td>
            <td class="fw-semibold"><?= e($n['nama_siswa']) ?></td>
            <td><?= e($n['nama_kelas'] ?? '-') ?></td>
            <td><?= e($n['nama_mapel']) ?></td>
            <td><?= e($n['semester']) ?></td>
            <td class="fw-bold text-primary"><?= e($n['nilai']) ?></td>
            <td>
              <form method="POST" onsubmit="return confirm('Hapus nilai ini?')">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id_nilai" value="<?= (int)$n['id_nilai'] ?>">
                <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2">Hapus</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($nilaiList)): ?>
          <tr><td colspan="7" class="text-center text-secondary py-3">Belum ada data nilai.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer_admin.php'; ?>
