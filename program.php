<?php
$pageTitle = 'Program & Jadwal — ' . 'SD Negeri 02 Bandar Putih';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/header_public.php';

$pdo = get_db();

try {
    $programList = $pdo->query("SELECT * FROM program ORDER BY urutan ASC, id_program ASC")->fetchAll();
} catch (Throwable $e) {
    $programList = [];
}

$kelasList = $pdo->query("
    SELECT k.*, g.nama AS wali_kelas,
           k.jumlah_siswa AS jml_siswa
    FROM kelas k
    LEFT JOIN guru g ON k.id_guru = g.id_guru
    ORDER BY k.nama_kelas ASC
")->fetchAll();

$filterKelas = isset($_GET['kelas']) ? (int)$_GET['kelas'] : 0;
$sqlJadwal = "
    SELECT j.*, k.nama_kelas, m.nama_mapel, g.nama AS nama_guru
    FROM jadwal j
    JOIN kelas k ON j.id_kelas = k.id_kelas
    JOIN mapel m ON j.id_mapel = m.id_mapel
    JOIN guru g ON j.id_guru = g.id_guru
";
$params = [];
if ($filterKelas > 0) {
    $sqlJadwal .= " WHERE j.id_kelas = ?";
    $params[] = $filterKelas;
}
$sqlJadwal .= " ORDER BY k.nama_kelas ASC, FIELD(j.hari,'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'), j.jam ASC";
$stmtJadwal = $pdo->prepare($sqlJadwal);
$stmtJadwal->execute($params);
$jadwalList = $stmtJadwal->fetchAll();
?>

<section class="page-header-clean">
  <div class="container">
    <span class="section-eyebrow">Akademik &amp; Kesiswaan</span>
    <h1 class="fw-bold mt-1">Program, Kelas &amp; Jadwal Pelajaran</h1>
    <p class="text-secondary mb-0" style="max-width:640px;">Informasi Kurikulum Merdeka, pembiasaan karakter, ekstrakurikuler, serta daftar kelas dan jadwal pelajaran <?= e($cfg['nama_sekolah']) ?>.</p>
  </div>
</section>

<!-- Program & Ekskul -->
<section class="section-pad">
  <div class="container">
    <div class="row g-4">
      <?php foreach ($programList as $prog): ?>
        <div class="col-md-4">
          <div class="card-clean p-4 h-100">
            <span class="section-eyebrow"><?= e($prog['kategori']) ?></span>
            <h5 class="fw-bold mb-2"><?= e($prog['judul']) ?></h5>
            <p class="text-secondary small mb-0" style="white-space:pre-line;"><?= e($prog['deskripsi']) ?></p>
          </div>
        </div>
      <?php endforeach; ?>
      <?php if (empty($programList)): ?>
        <div class="col-12 text-center text-secondary py-4">Belum ada data program yang ditambahkan.</div>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- Data Rombongan Belajar dari Database -->
<section class="section-pad section-subtle">
  <div class="container">
    <div class="mb-4">
      <span class="section-eyebrow">Tahun Pelajaran <?= e($cfg['tahun_ajaran']) ?></span>
      <h2 class="fw-bold mb-0">Daftar Kelas dan Wali Kelas</h2>
    </div>
    <div class="card-static overflow-hidden">
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
          <thead class="table-light">
            <tr>
              <th class="ps-4 py-3">Nama Kelas</th>
              <th class="py-3">Tahun Pelajaran</th>
              <th class="py-3">Wali Kelas</th>
              <th class="pe-4 py-3">Jumlah Siswa</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($kelasList as $k): ?>
              <tr>
                <td class="ps-4 fw-bold" style="color:var(--primary);"><?= e($k['nama_kelas']) ?></td>
                <td><?= e($k['tahun_ajaran']) ?></td>
                <td><?= e($k['wali_kelas'] ?? '-') ?></td>
                <td class="pe-4"><?= (int)$k['jml_siswa'] ?> Siswa</td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</section>

<!-- Jadwal Pelajaran Publik dari Database -->
<section class="section-pad">
  <div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
      <div>
        <span class="section-eyebrow">Informasi Akademik</span>
        <h2 class="fw-bold mb-0">Jadwal Pelajaran</h2>
      </div>
      <form method="GET" class="d-flex align-items-center gap-2">
        <select name="kelas" class="form-select form-select-sm rounded-pill ps-3" onchange="this.form.submit()">
          <option value="0">Semua Kelas</option>
          <?php foreach ($kelasList as $k): ?>
            <option value="<?= (int)$k['id_kelas'] ?>" <?= $filterKelas === (int)$k['id_kelas'] ? 'selected' : '' ?>>
              <?= e($k['nama_kelas']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </form>
    </div>

    <div class="card-static overflow-hidden">
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
          <thead class="table-light">
            <tr>
              <th class="ps-4 py-3">Hari</th>
              <th class="py-3">Jam</th>
              <th class="py-3">Kelas</th>
              <th class="py-3">Mata Pelajaran</th>
              <th class="pe-4 py-3">Guru Pengampu</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($jadwalList as $j): ?>
              <tr>
                <td class="ps-4 fw-semibold"><?= e($j['hari']) ?></td>
                <td><?= e($j['jam']) ?></td>
                <td><span class="badge bg-primary-subtle text-primary"><?= e($j['nama_kelas']) ?></span></td>
                <td class="fw-semibold" style="color:var(--primary);"><?= e($j['nama_mapel']) ?></td>
                <td class="pe-4"><?= e($j['nama_guru']) ?></td>
              </tr>
            <?php endforeach; ?>
            <?php if (empty($jadwalList)): ?>
              <tr><td colspan="5" class="text-center text-secondary py-4">Belum ada jadwal pelajaran untuk kelas ini.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer_public.php'; ?>
