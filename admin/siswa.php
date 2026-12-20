<?php
$pageTitle = 'Data Siswa — SDN 02 Bandar Putih';
$pageHeading = 'Kelola Data Siswa';
$basePath = '../';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/header_admin.php';
require_admin('../login.php');

$pdo = get_db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'add' || $action === 'edit') {
        $nisn = trim($_POST['nisn'] ?? '');
        $nama = trim($_POST['nama'] ?? '');
        $jk = $_POST['jenis_kelamin'] ?? 'L';
        $tgl = $_POST['tanggal_lahir'] ?: null;
        $idKelas = $_POST['id_kelas'] ?: null;
        $idWali = $_POST['id_wali'] ?: null;

        if ($nisn === '' || $nama === '') {
            set_flash('danger', 'NISN dan Nama siswa wajib diisi.');
        } elseif ($action === 'add') {
            $stmt = $pdo->prepare('INSERT INTO siswa (nisn, nama, jenis_kelamin, tanggal_lahir, id_kelas, id_wali) VALUES (?, ?, ?, ?, ?, ?)');
            $stmt->execute([$nisn, $nama, $jk, $tgl, $idKelas, $idWali]);
            set_flash('success', 'Data siswa berhasil ditambahkan.');
        } else {
            $id = (int)$_POST['id_siswa'];
            $stmt = $pdo->prepare('UPDATE siswa SET nisn=?, nama=?, jenis_kelamin=?, tanggal_lahir=?, id_kelas=?, id_wali=? WHERE id_siswa=?');
            $stmt->execute([$nisn, $nama, $jk, $tgl, $idKelas, $idWali, $id]);
            set_flash('success', 'Data siswa berhasil diperbarui.');
        }
    } elseif ($action === 'delete') {
        $id = (int)$_POST['id_siswa'];
        $pdo->prepare('DELETE FROM siswa WHERE id_siswa = ?')->execute([$id]);
        set_flash('success', 'Data siswa berhasil dihapus.');
    }
    header('Location: siswa.php');
    exit;
}

$search = trim($_GET['q'] ?? '');
$sql = 'SELECT s.*, k.nama_kelas, u.nama AS nama_wali FROM siswa s LEFT JOIN kelas k ON s.id_kelas = k.id_kelas LEFT JOIN users u ON s.id_wali = u.id_user';
$params = [];
if ($search !== '') {
    $sql .= ' WHERE s.nama LIKE ? OR s.nisn LIKE ?';
    $params = ["%$search%", "%$search%"];
}
$sql .= ' ORDER BY k.nama_kelas ASC, s.nama ASC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$siswaList = $stmt->fetchAll();

$kelasList = $pdo->query('SELECT * FROM kelas ORDER BY nama_kelas ASC')->fetchAll();
$waliList = $pdo->query("SELECT id_user, nama FROM users WHERE role = 'ortu' ORDER BY nama ASC")->fetchAll();
?>

<div class="row g-4">
  <div class="col-lg-4">
    <div class="bg-white border rounded-3 p-4">
      <h6 class="fw-bold mb-3" style="color:#0f2942;">Tambah / Edit Siswa</h6>
      <form method="POST" action="siswa.php" id="siswaForm">
        <input type="hidden" name="action" id="siswaAction" value="add">
        <input type="hidden" name="id_siswa" id="siswaId" value="">
        <div class="mb-2">
          <label class="form-label small fw-semibold">NISN</label>
          <input type="text" name="nisn" id="siswaNisn" class="form-control form-control-sm" required>
        </div>
        <div class="mb-2">
          <label class="form-label small fw-semibold">Nama Lengkap</label>
          <input type="text" name="nama" id="siswaNama" class="form-control form-control-sm" required>
        </div>
        <div class="mb-2">
          <label class="form-label small fw-semibold">Jenis Kelamin</label>
          <select name="jenis_kelamin" id="siswaJk" class="form-select form-select-sm">
            <option value="L">Laki-laki</option>
            <option value="P">Perempuan</option>
          </select>
        </div>
        <div class="mb-2">
          <label class="form-label small fw-semibold">Tanggal Lahir</label>
          <input type="date" name="tanggal_lahir" id="siswaTgl" class="form-control form-control-sm">
        </div>
        <div class="mb-2">
          <label class="form-label small fw-semibold">Kelas</label>
          <select name="id_kelas" id="siswaKelas" class="form-select form-select-sm">
            <option value="">-- Pilih Kelas --</option>
            <?php foreach ($kelasList as $k): ?>
              <option value="<?= (int)$k['id_kelas'] ?>"><?= e($k['nama_kelas']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label small fw-semibold">Akun Orang Tua/Wali</label>
          <select name="id_wali" id="siswaWali" class="form-select form-select-sm">
            <option value="">-- Opsional --</option>
            <?php foreach ($waliList as $w): ?>
              <option value="<?= (int)$w['id_user'] ?>"><?= e($w['nama']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="d-flex gap-2">
          <button type="submit" class="btn btn-primary btn-sm flex-grow-1">Simpan</button>
          <button type="button" class="btn btn-outline-secondary btn-sm" onclick="resetSiswaForm()">Reset</button>
        </div>
      </form>
    </div>
  </div>

  <div class="col-lg-8">
    <div class="bg-white border rounded-3 p-4">
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h6 class="fw-bold mb-0" style="color:#0f2942;">Daftar Siswa (<?= count($siswaList) ?>)</h6>
        <form method="GET" class="d-flex gap-2">
          <input type="text" name="q" value="<?= e($search) ?>" class="form-control form-control-sm" placeholder="Cari nama / NISN...">
          <button type="submit" class="btn btn-sm btn-outline-primary">Cari</button>
        </form>
      </div>

      <div class="table-responsive">
        <table class="table table-sm table-hover align-middle small">
          <thead class="table-light">
            <tr>
              <th>NISN</th>
              <th>Nama Siswa</th>
              <th>L/P</th>
              <th>Kelas</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($siswaList as $s): ?>
              <tr>
                <td><?= e($s['nisn']) ?></td>
                <td class="fw-semibold"><?= e($s['nama']) ?></td>
                <td><?= e($s['jenis_kelamin']) ?></td>
                <td><?= e($s['nama_kelas'] ?? '-') ?></td>
                <td>
                  <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2"
                    onclick='editSiswa(<?= json_encode($s) ?>)'>Edit</button>
                  <form method="POST" class="d-inline" onsubmit="return confirm('Hapus data siswa ini?')">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id_siswa" value="<?= (int)$s['id_siswa'] ?>">
                    <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2">Hapus</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
            <?php if (empty($siswaList)): ?>
              <tr><td colspan="5" class="text-center text-secondary py-3">Belum ada data siswa.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<script>
function editSiswa(s) {
  document.getElementById('siswaAction').value = 'edit';
  document.getElementById('siswaId').value = s.id_siswa;
  document.getElementById('siswaNisn').value = s.nisn;
  document.getElementById('siswaNama').value = s.nama;
  document.getElementById('siswaJk').value = s.jenis_kelamin;
  document.getElementById('siswaTgl').value = s.tanggal_lahir || '';
  document.getElementById('siswaKelas').value = s.id_kelas || '';
  document.getElementById('siswaWali').value = s.id_wali || '';
}
function resetSiswaForm() {
  document.getElementById('siswaForm').reset();
  document.getElementById('siswaAction').value = 'add';
  document.getElementById('siswaId').value = '';
}
</script>

<?php require_once __DIR__ . '/../includes/footer_admin.php'; ?>
