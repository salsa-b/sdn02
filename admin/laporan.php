<?php
$pageTitle = 'Laporan Sekolah — SDN 02 Bandar Putih';
$pageHeading = 'Laporan Data Sekolah';
$basePath = '../';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/header_admin.php';
require_admin('../login.php');

$pdo = get_db();
$jenis = $_GET['jenis'] ?? 'siswa';

$siswaList = $pdo->query('SELECT s.*, k.nama_kelas FROM siswa s LEFT JOIN kelas k ON s.id_kelas = k.id_kelas ORDER BY k.nama_kelas ASC, s.nama ASC')->fetchAll();
$guruList = $pdo->query('SELECT * FROM guru ORDER BY id_guru ASC')->fetchAll();
$nilaiList = $pdo->query('SELECT n.*, s.nama AS nama_siswa, k.nama_kelas, m.nama_mapel FROM nilai n JOIN siswa s ON n.id_siswa = s.id_siswa LEFT JOIN kelas k ON s.id_kelas = k.id_kelas JOIN mapel m ON n.id_mapel = m.id_mapel ORDER BY s.nama ASC')->fetchAll();
$ppdbList = $pdo->query('SELECT * FROM pendaftaran ORDER BY id_daftar DESC')->fetchAll();
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 no-print">
  <div class="btn-group btn-group-sm">
    <a href="?jenis=siswa" class="btn <?= $jenis === 'siswa' ? 'btn-primary' : 'btn-outline-primary' ?>">Laporan Siswa</a>
    <a href="?jenis=guru" class="btn <?= $jenis === 'guru' ? 'btn-primary' : 'btn-outline-primary' ?>">Laporan Guru</a>
    <a href="?jenis=nilai" class="btn <?= $jenis === 'nilai' ? 'btn-primary' : 'btn-outline-primary' ?>">Laporan Nilai</a>
    <a href="?jenis=ppdb" class="btn <?= $jenis === 'ppdb' ? 'btn-primary' : 'btn-outline-primary' ?>">Laporan PPDB</a>
  </div>
  <button type="button" onclick="window.print()" class="btn btn-sm btn-dark">Cetak Laporan</button>
</div>

<div class="bg-white border rounded-3 p-4">
  <div class="text-center border-bottom pb-3 mb-3">
    <h5 class="fw-bold mb-0">SD NEGERI 02 BANDAR PUTIH</h5>
    <small class="text-secondary">Talang Surabaya, Desa Bandar Putih, Kec. Kotabumi Selatan, Kab. Lampung Utara</small>
    <div class="fw-semibold mt-2 text-uppercase small">Laporan Data <?= e($jenis) ?> &mdash; Tahun Pelajaran 2026/2027</div>
  </div>

  <?php if ($jenis === 'siswa'): ?>
    <table class="table table-sm table-bordered small">
      <thead class="table-light"><tr><th>No</th><th>NISN</th><th>Nama Siswa</th><th>L/P</th><th>Kelas</th></tr></thead>
      <tbody>
        <?php foreach ($siswaList as $i => $s): ?>
          <tr><td><?= $i+1 ?></td><td><?= e($s['nisn']) ?></td><td><?= e($s['nama']) ?></td><td><?= e($s['jenis_kelamin']) ?></td><td><?= e($s['nama_kelas'] ?? '-') ?></td></tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php elseif ($jenis === 'guru'): ?>
    <table class="table table-sm table-bordered small">
      <thead class="table-light"><tr><th>No</th><th>NIP</th><th>Nama</th><th>Jabatan</th></tr></thead>
      <tbody>
        <?php foreach ($guruList as $i => $g): ?>
          <tr><td><?= $i+1 ?></td><td><?= e($g['nip']) ?></td><td><?= e($g['nama']) ?></td><td><?= e($g['jabatan']) ?></td></tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php elseif ($jenis === 'nilai'): ?>
    <table class="table table-sm table-bordered small">
      <thead class="table-light"><tr><th>No</th><th>Nama Siswa</th><th>Kelas</th><th>Mapel</th><th>Semester</th><th>Nilai</th></tr></thead>
      <tbody>
        <?php foreach ($nilaiList as $i => $n): ?>
          <tr><td><?= $i+1 ?></td><td><?= e($n['nama_siswa']) ?></td><td><?= e($n['nama_kelas'] ?? '-') ?></td><td><?= e($n['nama_mapel']) ?></td><td><?= e($n['semester']) ?></td><td><?= e($n['nilai']) ?></td></tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php elseif ($jenis === 'ppdb'): ?>
    <table class="table table-sm table-bordered small">
      <thead class="table-light"><tr><th>No</th><th>Nama Calon</th><th>L/P</th><th>Wali</th><th>No HP</th><th>Status</th></tr></thead>
      <tbody>
        <?php foreach ($ppdbList as $i => $p): ?>
          <tr><td><?= $i+1 ?></td><td><?= e($p['nama_calon']) ?></td><td><?= e($p['jenis_kelamin']) ?></td><td><?= e($p['nama_wali']) ?></td><td><?= e($p['no_hp']) ?></td><td><?= e($p['status']) ?></td></tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer_admin.php'; ?>
