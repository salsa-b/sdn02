<?php
$pageTitle = 'Kelola Program & Jadwal — SDN 02 Bandar Putih';
$pageHeading = 'Kelola Program, Kelas & Jadwal Pelajaran';
$basePath = '../';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/header_admin.php';
require_admin('../login.php');

$pdo = get_db();
$activeTab = $_GET['tab'] ?? 'program';
if (!in_array($activeTab, ['program', 'kelas', 'jadwal'], true)) {
    $activeTab = 'program';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $redirectTab = $_POST['tab'] ?? 'program';

    if ($action === 'save_program') {
        $id = (int)($_POST['id_program'] ?? 0);
        $kategori = trim($_POST['kategori'] ?? '');
        $judul = trim($_POST['judul'] ?? '');
        $deskripsi = trim($_POST['deskripsi'] ?? '');
        $urutan = max(1, (int)($_POST['urutan'] ?? 1));
        if ($kategori === '' || $judul === '' || $deskripsi === '') {
            set_flash('danger', 'Label kategori, judul, dan deskripsi program wajib diisi.');
        } elseif ($id > 0) {
            $pdo->prepare('UPDATE program SET kategori=?, judul=?, deskripsi=?, urutan=? WHERE id_program=?')
                ->execute([$kategori, $judul, $deskripsi, $urutan, $id]);
            set_flash('success', 'Program sekolah berhasil diperbarui.');
        } else {
            $pdo->prepare('INSERT INTO program (kategori, judul, deskripsi, urutan) VALUES (?, ?, ?, ?)')
                ->execute([$kategori, $judul, $deskripsi, $urutan]);
            set_flash('success', 'Program sekolah berhasil ditambahkan.');
        }
    } elseif ($action === 'delete_program') {
        $pdo->prepare('DELETE FROM program WHERE id_program = ?')->execute([(int)$_POST['id_item']]);
        set_flash('success', 'Program sekolah berhasil dihapus.');
    } elseif ($action === 'save_kelas') {
        $id = (int)($_POST['id_kelas'] ?? 0);
        $namaKelas = trim($_POST['nama_kelas'] ?? '');
        $tahunAjaran = trim($_POST['tahun_ajaran'] ?? '2026/2027');
        $idGuru = !empty($_POST['id_guru']) ? (int)$_POST['id_guru'] : null;
        $jumlahSiswa = max(0, (int)($_POST['jumlah_siswa'] ?? 0));
        if ($namaKelas === '') {
            set_flash('danger', 'Nama kelas wajib diisi.');
        } elseif ($id > 0) {
            $pdo->prepare('UPDATE kelas SET nama_kelas=?, tahun_ajaran=?, id_guru=?, jumlah_siswa=? WHERE id_kelas=?')
                ->execute([$namaKelas, $tahunAjaran, $idGuru, $jumlahSiswa, $id]);
            set_flash('success', 'Data kelas & wali kelas berhasil diperbarui.');
        } else {
            $pdo->prepare('INSERT INTO kelas (nama_kelas, tahun_ajaran, id_guru, jumlah_siswa) VALUES (?, ?, ?, ?)')
                ->execute([$namaKelas, $tahunAjaran, $idGuru, $jumlahSiswa]);
            set_flash('success', 'Kelas baru berhasil ditambahkan.');
        }
    } elseif ($action === 'delete_kelas') {
        $pdo->prepare('DELETE FROM kelas WHERE id_kelas = ?')->execute([(int)$_POST['id_item']]);
        set_flash('success', 'Kelas berhasil dihapus.');
    } elseif ($action === 'add_mapel') {
        $namaMapel = trim($_POST['nama_mapel'] ?? '');
        if ($namaMapel === '') {
            set_flash('danger', 'Nama mata pelajaran wajib diisi.');
        } else {
            $pdo->prepare('INSERT INTO mapel (nama_mapel) VALUES (?)')->execute([$namaMapel]);
            set_flash('success', 'Mata pelajaran berhasil ditambahkan.');
        }
    } elseif ($action === 'delete_mapel') {
        $pdo->prepare('DELETE FROM mapel WHERE id_mapel = ?')->execute([(int)$_POST['id_item']]);
        set_flash('success', 'Mata pelajaran berhasil dihapus.');
    } elseif ($action === 'save_jadwal') {
        $id = (int)($_POST['id_jadwal'] ?? 0);
        $idKelas = (int)($_POST['id_kelas'] ?? 0);
        $idMapel = (int)($_POST['id_mapel'] ?? 0);
        $idGuru = (int)($_POST['id_guru'] ?? 0);
        $hari = trim($_POST['hari'] ?? 'Senin');
        $jam = trim($_POST['jam'] ?? '');
        if ($idKelas === 0 || $idMapel === 0 || $idGuru === 0 || $jam === '') {
            set_flash('danger', 'Semua kolom jadwal wajib diisi.');
        } elseif ($id > 0) {
            $pdo->prepare('UPDATE jadwal SET id_kelas=?, id_mapel=?, id_guru=?, hari=?, jam=? WHERE id_jadwal=?')
                ->execute([$idKelas, $idMapel, $idGuru, $hari, $jam, $id]);
            set_flash('success', 'Jadwal pelajaran berhasil diperbarui.');
        } else {
            $pdo->prepare('INSERT INTO jadwal (id_kelas, id_mapel, id_guru, hari, jam) VALUES (?, ?, ?, ?, ?)')
                ->execute([$idKelas, $idMapel, $idGuru, $hari, $jam]);
            set_flash('success', 'Jadwal pelajaran berhasil ditambahkan.');
        }
    } elseif ($action === 'delete_jadwal') {
        $pdo->prepare('DELETE FROM jadwal WHERE id_jadwal = ?')->execute([(int)$_POST['id_item']]);
        set_flash('success', 'Jadwal pelajaran berhasil dihapus.');
    }

    header('Location: program.php?tab=' . urlencode($redirectTab));
    exit;
}

$programList = $pdo->query('SELECT * FROM program ORDER BY urutan ASC, id_program ASC')->fetchAll();
$guruList = $pdo->query('SELECT * FROM guru ORDER BY nama ASC')->fetchAll();
$kelasList = $pdo->query('SELECT k.*, g.nama AS wali_kelas FROM kelas k LEFT JOIN guru g ON k.id_guru = g.id_guru ORDER BY k.nama_kelas ASC')->fetchAll();
$mapelList = $pdo->query('SELECT * FROM mapel ORDER BY nama_mapel ASC')->fetchAll();
$jadwalList = $pdo->query("
    SELECT j.*, k.nama_kelas, m.nama_mapel, g.nama AS nama_guru
    FROM jadwal j
    JOIN kelas k ON j.id_kelas = k.id_kelas
    JOIN mapel m ON j.id_mapel = m.id_mapel
    JOIN guru g ON j.id_guru = g.id_guru
    ORDER BY k.nama_kelas ASC, FIELD(j.hari,'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'), j.jam ASC
")->fetchAll();
?>

<ul class="nav nav-pills gap-2 mb-4">
  <li class="nav-item">
    <a class="nav-link <?= $activeTab === 'program' ? 'active' : 'bg-white border text-dark' ?>" href="program.php?tab=program">Program &amp; Ekstrakurikuler</a>
  </li>
  <li class="nav-item">
    <a class="nav-link <?= $activeTab === 'kelas' ? 'active' : 'bg-white border text-dark' ?>" href="program.php?tab=kelas">Daftar Kelas &amp; Mapel</a>
  </li>
  <li class="nav-item">
    <a class="nav-link <?= $activeTab === 'jadwal' ? 'active' : 'bg-white border text-dark' ?>" href="program.php?tab=jadwal">Jadwal Pelajaran</a>
  </li>
</ul>

<?php if ($activeTab === 'program'): ?>
  <div class="bg-white border rounded-4 shadow-sm p-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
      <div>
        <h6 class="fw-bold mb-0" style="color:#0b1f33;">Daftar Kartu Program di Halaman Publik (<?= count($programList) ?>)</h6>
        <small class="text-secondary">Kelola kartu program pembelajaran, budaya sekolah, dan ekstrakurikuler.</small>
      </div>
      <button type="button" class="btn btn-primary btn-sm px-3 fw-semibold" onclick="openAddProgModal()">+ Tambah Program</button>
    </div>

    <div class="row g-3">
      <?php foreach ($programList as $p): ?>
        <div class="col-md-4">
          <div class="border rounded-3 p-3 h-100 d-flex flex-column">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <span class="badge bg-primary-subtle text-primary"><?= e($p['kategori']) ?></span>
              <small class="text-secondary">Urutan #<?= (int)$p['urutan'] ?></small>
            </div>
            <div class="fw-bold mb-1" style="color:#0b1f33;"><?= e($p['judul']) ?></div>
            <p class="text-secondary small flex-grow-1 mb-3"><?= e($p['deskripsi']) ?></p>
            <div class="d-flex gap-2 pt-2 border-top">
              <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2" onclick='openEditProgModal(<?= json_encode($p) ?>)'>Edit</button>
              <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2" onclick='openDeleteModal("delete_program", "program", <?= (int)$p["id_program"] ?>, <?= json_encode($p["judul"]) ?>)'>Hapus</button>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- Modal Program -->
  <div class="modal fade" id="progModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content border-0 rounded-4 overflow-hidden">
        <div class="modal-header">
          <h6 class="modal-title fw-bold" id="progModalTitle" style="color:#0b1f33;">Tambah Program</h6>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <form method="POST" id="progForm">
          <input type="hidden" name="action" value="save_program">
          <input type="hidden" name="tab" value="program">
          <input type="hidden" name="id_program" id="progId" value="0">
          <div class="modal-body">
            <div class="mb-2">
              <label class="form-label small fw-semibold">Label Kategori</label>
              <input type="text" name="kategori" id="progKategori" class="form-control form-control-sm" placeholder="Contoh: Kurikulum Merdeka" required>
            </div>
            <div class="mb-2">
              <label class="form-label small fw-semibold">Judul Program</label>
              <input type="text" name="judul" id="progJudul" class="form-control form-control-sm" placeholder="Contoh: Intrakurikuler & P5" required>
            </div>
            <div class="mb-2">
              <label class="form-label small fw-semibold">Urutan Tampil</label>
              <input type="number" name="urutan" id="progUrutan" class="form-control form-control-sm" min="1" value="<?= count($programList) + 1 ?>" required>
            </div>
            <div>
              <label class="form-label small fw-semibold">Deskripsi Program</label>
              <textarea name="deskripsi" id="progDeskripsi" rows="4" class="form-control form-control-sm" required></textarea>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-primary btn-sm px-4" id="progSubmitBtn">Simpan</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script>
  function openAddProgModal() {
    document.getElementById('progForm').reset();
    document.getElementById('progModalTitle').textContent = 'Tambah Program Baru';
    document.getElementById('progSubmitBtn').textContent = 'Simpan Program';
    document.getElementById('progId').value = '0';
    document.getElementById('progUrutan').value = <?= count($programList) + 1 ?>;
    new bootstrap.Modal(document.getElementById('progModal')).show();
  }
  function openEditProgModal(p) {
    document.getElementById('progModalTitle').textContent = 'Edit Program';
    document.getElementById('progSubmitBtn').textContent = 'Simpan Perubahan';
    document.getElementById('progId').value = p.id_program;
    document.getElementById('progKategori').value = p.kategori;
    document.getElementById('progJudul').value = p.judul;
    document.getElementById('progUrutan').value = p.urutan;
    document.getElementById('progDeskripsi').value = p.deskripsi;
    new bootstrap.Modal(document.getElementById('progModal')).show();
  }
  </script>

<?php elseif ($activeTab === 'kelas'): ?>
  <div class="row g-4">
    <div class="col-lg-7">
      <div class="bg-white border rounded-4 shadow-sm p-4 h-100">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
          <div>
            <h6 class="fw-bold mb-0" style="color:#0b1f33;">Daftar Kelas &amp; Wali Kelas (<?= count($kelasList) ?>)</h6>
            <small class="text-secondary">Jumlah siswa di sini otomatis tersinkron ke Beranda.</small>
          </div>
          <button type="button" class="btn btn-primary btn-sm px-3 fw-semibold" onclick="openAddKelasModal()">+ Tambah Kelas</button>
        </div>
        <div class="table-responsive">
          <table class="table table-hover align-middle small mb-0">
            <thead class="table-light">
              <tr><th class="ps-3 py-2">Kelas</th><th>Tahun</th><th>Wali Kelas</th><th>Siswa</th><th class="pe-3 text-end">Aksi</th></tr>
            </thead>
            <tbody>
              <?php foreach ($kelasList as $k): ?>
                <tr>
                  <td class="ps-3 fw-semibold"><?= e($k['nama_kelas']) ?></td>
                  <td><?= e($k['tahun_ajaran']) ?></td>
                  <td><?= e($k['wali_kelas'] ?? '-') ?></td>
                  <td><?= (int)($k['jumlah_siswa'] ?? 0) ?></td>
                  <td class="pe-3 text-end text-nowrap">
                    <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2" onclick='openEditKelasModal(<?= json_encode($k) ?>)'>Edit</button>
                    <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2" onclick='openDeleteModal("delete_kelas", "kelas", <?= (int)$k["id_kelas"] ?>, <?= json_encode($k["nama_kelas"]) ?>)'>Hapus</button>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <div class="col-lg-5">
      <div class="bg-white border rounded-4 shadow-sm p-4 h-100">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
          <div>
            <h6 class="fw-bold mb-0" style="color:#0b1f33;">Daftar Mata Pelajaran (<?= count($mapelList) ?>)</h6>
            <small class="text-secondary">Digunakan pada jadwal pelajaran.</small>
          </div>
          <button type="button" class="btn btn-primary btn-sm px-3 fw-semibold" onclick="openAddMapelModal()">+ Tambah Mapel</button>
        </div>
        <div class="table-responsive">
          <table class="table table-hover align-middle small mb-0">
            <thead class="table-light">
              <tr><th class="ps-3 py-2">Mata Pelajaran</th><th class="pe-3 text-end">Aksi</th></tr>
            </thead>
            <tbody>
              <?php foreach ($mapelList as $m): ?>
                <tr>
                  <td class="ps-3 fw-semibold"><?= e($m['nama_mapel']) ?></td>
                  <td class="pe-3 text-end">
                    <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2" onclick='openDeleteModal("delete_mapel", "kelas", <?= (int)$m["id_mapel"] ?>, <?= json_encode($m["nama_mapel"]) ?>)'>Hapus</button>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal Kelas -->
  <div class="modal fade" id="kelasModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content border-0 rounded-4 overflow-hidden">
        <div class="modal-header">
          <h6 class="modal-title fw-bold" id="kelasModalTitle" style="color:#0b1f33;">Tambah Kelas</h6>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <form method="POST" id="kelasForm">
          <input type="hidden" name="action" value="save_kelas">
          <input type="hidden" name="tab" value="kelas">
          <input type="hidden" name="id_kelas" id="kelasId" value="0">
          <div class="modal-body">
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label small fw-semibold">Nama Kelas</label>
                <input type="text" name="nama_kelas" id="kelasNama" class="form-control form-control-sm" placeholder="Kelas 1" required>
              </div>
              <div class="col-md-6">
                <label class="form-label small fw-semibold">Tahun Pelajaran</label>
                <input type="text" name="tahun_ajaran" id="kelasTahun" class="form-control form-control-sm" value="2026/2027" required>
              </div>
              <div class="col-md-4">
                <label class="form-label small fw-semibold">Jumlah Siswa</label>
                <input type="number" name="jumlah_siswa" id="kelasJmlSiswa" class="form-control form-control-sm" min="0" value="0" required>
              </div>
              <div class="col-md-8">
                <label class="form-label small fw-semibold">Wali Kelas</label>
                <select name="id_guru" id="kelasGuru" class="form-select form-select-sm">
                  <option value="">-- Pilih Guru --</option>
                  <?php foreach ($guruList as $g): ?>
                    <option value="<?= (int)$g['id_guru'] ?>"><?= e($g['nama']) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-primary btn-sm px-4" id="kelasSubmitBtn">Simpan Kelas</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Modal Mapel -->
  <div class="modal fade" id="mapelModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
      <div class="modal-content border-0 rounded-4 overflow-hidden">
        <div class="modal-header">
          <h6 class="modal-title fw-bold" style="color:#0b1f33;">Tambah Mata Pelajaran</h6>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <form method="POST" id="mapelForm">
          <input type="hidden" name="action" value="add_mapel">
          <input type="hidden" name="tab" value="kelas">
          <div class="modal-body">
            <label class="form-label small fw-semibold">Nama Mata Pelajaran</label>
            <input type="text" name="nama_mapel" class="form-control form-control-sm" placeholder="Contoh: Matematika" required>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-primary btn-sm px-3">Tambah</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script>
  function openAddKelasModal() {
    document.getElementById('kelasForm').reset();
    document.getElementById('kelasModalTitle').textContent = 'Tambah Kelas Baru';
    document.getElementById('kelasSubmitBtn').textContent = 'Simpan Kelas';
    document.getElementById('kelasId').value = '0';
    new bootstrap.Modal(document.getElementById('kelasModal')).show();
  }
  function openEditKelasModal(k) {
    document.getElementById('kelasModalTitle').textContent = 'Edit Kelas & Wali Kelas';
    document.getElementById('kelasSubmitBtn').textContent = 'Simpan Perubahan';
    document.getElementById('kelasId').value = k.id_kelas;
    document.getElementById('kelasNama').value = k.nama_kelas;
    document.getElementById('kelasTahun').value = k.tahun_ajaran;
    document.getElementById('kelasJmlSiswa').value = k.jumlah_siswa || 0;
    document.getElementById('kelasGuru').value = k.id_guru || '';
    new bootstrap.Modal(document.getElementById('kelasModal')).show();
  }
  function openAddMapelModal() {
    document.getElementById('mapelForm').reset();
    new bootstrap.Modal(document.getElementById('mapelModal')).show();
  }
  </script>

<?php else: ?>
  <div class="bg-white border rounded-4 shadow-sm p-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
      <div>
        <h6 class="fw-bold mb-0" style="color:#0b1f33;">Daftar Jadwal Pelajaran (<?= count($jadwalList) ?>)</h6>
        <small class="text-secondary">Jadwal tampil otomatis di halaman Program &amp; Jadwal publik.</small>
      </div>
      <button type="button" class="btn btn-primary btn-sm px-3 fw-semibold" onclick="openAddJadwalModal()">+ Tambah Jadwal</button>
    </div>

    <div class="table-responsive">
      <table class="table table-hover align-middle small mb-0">
        <thead class="table-light">
          <tr><th class="ps-3 py-2">Hari</th><th>Jam</th><th>Kelas</th><th>Mata Pelajaran</th><th>Guru Pengampu</th><th class="pe-3 text-end">Aksi</th></tr>
        </thead>
        <tbody>
          <?php foreach ($jadwalList as $j): ?>
            <tr>
              <td class="ps-3 fw-semibold"><?= e($j['hari']) ?></td>
              <td class="text-nowrap"><?= e($j['jam']) ?></td>
              <td><span class="badge bg-primary-subtle text-primary"><?= e($j['nama_kelas']) ?></span></td>
              <td class="fw-semibold"><?= e($j['nama_mapel']) ?></td>
              <td><?= e($j['nama_guru']) ?></td>
              <td class="pe-3 text-end text-nowrap">
                <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2" onclick='openEditJadwalModal(<?= json_encode($j) ?>)'>Edit</button>
                <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2" onclick='openDeleteModal("delete_jadwal", "jadwal", <?= (int)$j["id_jadwal"] ?>, <?= json_encode($j["nama_kelas"] . " - " . $j["nama_mapel"]) ?>)'>Hapus</button>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Modal Jadwal -->
  <div class="modal fade" id="jadwalModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content border-0 rounded-4 overflow-hidden">
        <div class="modal-header">
          <h6 class="modal-title fw-bold" id="jadwalModalTitle" style="color:#0b1f33;">Tambah Jadwal Pelajaran</h6>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <form method="POST" id="jadwalForm">
          <input type="hidden" name="action" value="save_jadwal">
          <input type="hidden" name="tab" value="jadwal">
          <input type="hidden" name="id_jadwal" id="jadwalId" value="0">
          <div class="modal-body">
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label small fw-semibold">Kelas</label>
                <select name="id_kelas" id="jadwalKelas" class="form-select form-select-sm" required>
                  <?php foreach ($kelasList as $k): ?>
                    <option value="<?= (int)$k['id_kelas'] ?>"><?= e($k['nama_kelas']) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label small fw-semibold">Mata Pelajaran</label>
                <select name="id_mapel" id="jadwalMapel" class="form-select form-select-sm" required>
                  <?php foreach ($mapelList as $m): ?>
                    <option value="<?= (int)$m['id_mapel'] ?>"><?= e($m['nama_mapel']) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-12">
                <label class="form-label small fw-semibold">Guru Pengampu</label>
                <select name="id_guru" id="jadwalGuru" class="form-select form-select-sm" required>
                  <?php foreach ($guruList as $g): ?>
                    <option value="<?= (int)$g['id_guru'] ?>"><?= e($g['nama']) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label small fw-semibold">Hari</label>
                <select name="hari" id="jadwalHari" class="form-select form-select-sm" required>
                  <?php foreach (['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'] as $h): ?>
                    <option value="<?= $h ?>"><?= $h ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label small fw-semibold">Jam</label>
                <input type="text" name="jam" id="jadwalJam" class="form-control form-control-sm" placeholder="07.30 - 09.10" required>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-primary btn-sm px-4" id="jadwalSubmitBtn">Simpan Jadwal</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script>
  function openAddJadwalModal() {
    document.getElementById('jadwalForm').reset();
    document.getElementById('jadwalModalTitle').textContent = 'Tambah Jadwal Pelajaran';
    document.getElementById('jadwalSubmitBtn').textContent = 'Simpan Jadwal';
    document.getElementById('jadwalId').value = '0';
    new bootstrap.Modal(document.getElementById('jadwalModal')).show();
  }
  function openEditJadwalModal(j) {
    document.getElementById('jadwalModalTitle').textContent = 'Edit Jadwal Pelajaran';
    document.getElementById('jadwalSubmitBtn').textContent = 'Simpan Perubahan';
    document.getElementById('jadwalId').value = j.id_jadwal;
    document.getElementById('jadwalKelas').value = j.id_kelas;
    document.getElementById('jadwalMapel').value = j.id_mapel;
    document.getElementById('jadwalGuru').value = j.id_guru;
    document.getElementById('jadwalHari').value = j.hari;
    document.getElementById('jadwalJam').value = j.jam;
    new bootstrap.Modal(document.getElementById('jadwalModal')).show();
  }
  </script>
<?php endif; ?>

<!-- Pop-up Modal Konfirmasi Hapus (Semua Tab) -->
<div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-sm">
    <div class="modal-content border-0 rounded-4 overflow-hidden">
      <div class="modal-header border-0 pb-0">
        <h6 class="modal-title fw-bold text-danger">Konfirmasi Hapus</h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <form method="POST">
        <input type="hidden" name="action" id="deleteAction" value="">
        <input type="hidden" name="tab" id="deleteTab" value="">
        <input type="hidden" name="id_item" id="deleteItemId" value="">
        <div class="modal-body small text-secondary">
          Yakin ingin menghapus <strong class="text-dark" id="deleteItemLabel"></strong>?
        </div>
        <div class="modal-footer border-0 pt-0">
          <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-danger btn-sm px-3">Ya, Hapus</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
function openDeleteModal(action, tab, id, label) {
  document.getElementById('deleteAction').value = action;
  document.getElementById('deleteTab').value = tab;
  document.getElementById('deleteItemId').value = id;
  document.getElementById('deleteItemLabel').textContent = label;
  new bootstrap.Modal(document.getElementById('deleteConfirmModal')).show();
}
</script>

<?php require_once __DIR__ . '/../includes/footer_admin.php'; ?>
