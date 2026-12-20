<?php
$pageTitle = 'Jadwal Pelajaran — SDN 02 Bandar Putih';
$pageHeading = 'Kelola Jadwal Pelajaran';
$basePath = '../';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/header_admin.php';
require_admin('../login.php');

$pdo = get_db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'add') {
        $pdo->prepare('INSERT INTO jadwal (id_kelas, id_mapel, id_guru, hari, jam) VALUES (?, ?, ?, ?, ?)')->execute([
            (int)$_POST['id_kelas'],
            (int)$_POST['id_mapel'],
            (int)$_POST['id_guru'],
            $_POST['hari'],
            trim($_POST['jam']),
        ]);
        set_flash('success', 'Jadwal pelajaran berhasil ditambahkan.');
    } elseif ($action === 'delete') {
        $pdo->prepare('DELETE FROM jadwal WHERE id_jadwal = ?')->execute([(int)$_POST['id_jadwal']]);
        set_flash('success', 'Jadwal berhasil dihapus.');
    }
    header('Location: jadwal.php');
    exit;
}

$sql = "SELECT j.*, k.nama_kelas, m.nama_mapel, g.nama AS nama_guru FROM jadwal j JOIN kelas k ON j.id_kelas = k.id_kelas JOIN mapel m ON j.id_mapel = m.id_mapel JOIN guru g ON j.id_guru = g.id_guru ORDER BY k.nama_kelas ASC, FIELD(j.hari,'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'), j.jam ASC";
$jadwalList = $pdo->query($sql)->fetchAll();

$kelasList = $pdo->query('SELECT * FROM kelas ORDER BY nama_kelas ASC')->fetchAll();
$mapelList = $pdo->query('SELECT * FROM mapel ORDER BY nama_mapel ASC')->fetchAll();
$guruList = $pdo->query('SELECT * FROM guru ORDER BY nama ASC')->fetchAll();
?>

<div class="bg-white border rounded-3 p-4 mb-4">
  <h6 class="fw-bold mb-3" style="color:#0b1f33;">Tambah Jadwal Pelajaran</h6>
  <form method="POST" class="row g-2">
    <input type="hidden" name="action" value="add">
    <div class="col-md-2">
      <select name="id_kelas" class="form-select form-select-sm" required>
        <option value="">Kelas</option>
        <?php foreach ($kelasList as $k): ?><option value="<?= (int)$k['id_kelas'] ?>"><?= e($k['nama_kelas']) ?></option><?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-3">
      <select name="id_mapel" class="form-select form-select-sm" required>
        <option value="">Mata Pelajaran</option>
        <?php foreach ($mapelList as $m): ?><option value="<?= (int)$m['id_mapel'] ?>"><?= e($m['nama_mapel']) ?></option><?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-3">
      <select name="id_guru" class="form-select form-select-sm" required>
        <option value="">Guru Pengampu</option>
        <?php foreach ($guruList as $g): ?><option value="<?= (int)$g['id_guru'] ?>"><?= e($g['nama']) ?></option><?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-2">
      <select name="hari" class="form-select form-select-sm" required>
        <option>Senin</option><option>Selasa</option><option>Rabu</option><option>Kamis</option><option>Jumat</option><option>Sabtu</option>
      </select>
    </div>
    <div class="col-md-2 d-flex gap-1">
      <input type="text" name="jam" class="form-control form-control-sm" placeholder="07.30 - 08.40" required>
      <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
    </div>
  </form>
</div>

<div class="bg-white border rounded-3 p-4">
  <h6 class="fw-bold mb-3" style="color:#0b1f33;">Daftar Jadwal Pelajaran (otomatis tampil di halaman publik)</h6>
  <div class="table-responsive">
    <table class="table table-sm table-hover align-middle small">
      <thead class="table-light">
        <tr>
          <th>Hari</th>
          <th>Jam</th>
          <th>Kelas</th>
          <th>Mata Pelajaran</th>
          <th>Guru</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($jadwalList as $j): ?>
          <tr>
            <td class="fw-semibold"><?= e($j['hari']) ?></td>
            <td><?= e($j['jam']) ?></td>
            <td><?= e($j['nama_kelas']) ?></td>
            <td><?= e($j['nama_mapel']) ?></td>
            <td><?= e($j['nama_guru']) ?></td>
            <td>
              <form method="POST" onsubmit="return confirm('Hapus jadwal ini?')">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id_jadwal" value="<?= (int)$j['id_jadwal'] ?>">
                <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2">Hapus</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($jadwalList)): ?>
          <tr><td colspan="6" class="text-center text-secondary py-3">Belum ada jadwal pelajaran.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer_admin.php'; ?>
