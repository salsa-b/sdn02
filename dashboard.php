<?php
$pageTitle = 'Dashboard Admin — SDN 02 Bandar Putih';
$pageHeading = 'Dashboard Admin Website';
$basePath = '';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/header_admin.php';

$pdo = get_db();
$totalBerita = (int)$pdo->query('SELECT COUNT(*) FROM informasi')->fetchColumn();
$totalGaleri = (int)$pdo->query('SELECT COUNT(*) FROM galeri')->fetchColumn();
$totalGuru = (int)$pdo->query('SELECT COUNT(*) FROM guru')->fetchColumn();
$totalKelas = (int)$pdo->query('SELECT COUNT(*) FROM kelas')->fetchColumn();
$totalSiswa = (int)$pdo->query('SELECT COALESCE(SUM(jumlah_siswa), 0) FROM kelas')->fetchColumn();
$cfg = get_pengaturan($pdo);
$beritaTerbaru = $pdo->query('SELECT id_informasi, judul, kategori, tanggal FROM informasi ORDER BY tanggal DESC, id_informasi DESC LIMIT 5')->fetchAll();
$galeriTerbaru = $pdo->query('SELECT id_galeri, judul, file_gambar FROM galeri ORDER BY id_galeri DESC LIMIT 4')->fetchAll();
?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<style>
  .dash-hero {
    background: radial-gradient(circle at 92% 18%, rgba(56, 189, 248, 0.22), transparent 42%),
                linear-gradient(135deg, #0b1f33 0%, #153b61 100%);
    border-radius: 16px;
    color: #fff;
    padding: 26px 28px;
  }
  .dash-stat-card {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 18px 20px;
    text-decoration: none;
    color: inherit;
    display: flex;
    align-items: center;
    justify-content: space-between;
    transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
  }
  .dash-stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 22px rgba(15, 23, 42, 0.06);
    border-color: #cbd5e1;
  }
  .dash-muted-icon {
    font-size: 1.35rem;
    color: #94a3b8;
    flex-shrink: 0;
  }
  .dash-action-tile {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 13px 15px;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    background: #fff;
    text-decoration: none;
    color: inherit;
    height: 100%;
    transition: border-color 0.18s ease, background 0.18s ease, box-shadow 0.18s ease;
  }
  .dash-action-tile:hover {
    border-color: #0b1f33;
    background: #f8fafc;
    box-shadow: 0 4px 14px rgba(15, 23, 42, 0.05);
  }
  .dash-thumb {
    width: 100%;
    aspect-ratio: 4 / 3;
    object-fit: cover;
    object-position: center 65%;
    border-radius: 10px;
    border: 1px solid #e2e8f0;
  }
</style>

<!-- Banner Sambutan Admin -->
<div class="dash-hero mb-4">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
      <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
        <span class="px-3 py-1 rounded-pill small fw-medium" style="background:rgba(255,255,255,0.1);border:1px solid rgba(255,255,255,0.22);font-size:0.74rem;">
          Tahun Pelajaran <?= e($cfg['tahun_ajaran']) ?>
        </span>
        <span class="px-3 py-1 rounded-pill small fw-semibold" style="background:rgba(255,255,255,0.12);border:1px solid rgba(255,255,255,0.28);font-size:0.74rem;">
          NPSN <?= e($cfg['npsn']) ?>
        </span>
        <span class="px-3 py-1 rounded-pill small fw-semibold" style="background:rgba(56,189,248,0.18);border:1px solid rgba(125,211,252,0.45);color:#e0f2fe;font-size:0.74rem;">
          Akreditasi <?= e($cfg['akreditasi']) ?>
        </span>
      </div>
      <h4 class="fw-bold mb-1">Selamat Datang, <?= e($user['nama']) ?></h4>
      <p class="text-white-50 small mb-0">Kelola berita, program sekolah, galeri kegiatan, data guru, dan tampilan beranda <?= e($cfg['nama_sekolah']) ?>.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
      <a href="admin/informasi.php" class="btn btn-light btn-sm rounded-pill px-3 fw-semibold text-primary">
        <i class="bi bi-plus-lg me-1"></i> Unggah Berita
      </a>
      <a href="index.php" target="_blank" class="btn btn-outline-light btn-sm rounded-pill px-3 fw-semibold">
        Lihat Web Publik <i class="bi bi-box-arrow-up-right ms-1"></i>
      </a>
    </div>
  </div>
</div>

<!-- 4 Kartu Statistik Utama -->
<div class="row g-3 mb-4">
  <div class="col-xl-3 col-sm-6">
    <a href="admin/informasi.php" class="dash-stat-card">
      <div>
        <small class="text-secondary d-block mb-1">Berita &amp; Pengumuman</small>
        <div class="fs-2 fw-bold" style="color:#0b1f33;line-height:1.1;"><?= $totalBerita ?></div>
        <small class="text-secondary" style="font-size:0.74rem;">Kelola konten &rarr;</small>
      </div>
      <i class="bi bi-newspaper dash-muted-icon"></i>
    </a>
  </div>
  <div class="col-xl-3 col-sm-6">
    <a href="admin/galeri.php" class="dash-stat-card">
      <div>
        <small class="text-secondary d-block mb-1">Foto Galeri</small>
        <div class="fs-2 fw-bold" style="color:#0b1f33;line-height:1.1;"><?= $totalGaleri ?></div>
        <small class="text-secondary" style="font-size:0.74rem;">Unggah foto &rarr;</small>
      </div>
      <i class="bi bi-images dash-muted-icon"></i>
    </a>
  </div>
  <div class="col-xl-3 col-sm-6">
    <a href="admin/guru.php" class="dash-stat-card">
      <div>
        <small class="text-secondary d-block mb-1">Guru &amp; Staf</small>
        <div class="fs-2 fw-bold" style="color:#0b1f33;line-height:1.1;"><?= $totalGuru ?></div>
        <small class="text-secondary" style="font-size:0.74rem;">Data pendidik &rarr;</small>
      </div>
      <i class="bi bi-people dash-muted-icon"></i>
    </a>
  </div>
  <div class="col-xl-3 col-sm-6">
    <a href="admin/program.php" class="dash-stat-card">
      <div>
        <small class="text-secondary d-block mb-1">Peserta Didik (<?= $totalKelas ?> Kelas)</small>
        <div class="fs-2 fw-bold" style="color:#0b1f33;line-height:1.1;"><?= $totalSiswa ?></div>
        <small class="text-secondary" style="font-size:0.74rem;">Program &amp; jadwal &rarr;</small>
      </div>
      <i class="bi bi-mortarboard dash-muted-icon"></i>
    </a>
  </div>
</div>

<!-- Konten Utama Dashboard -->
<div class="row g-4">
  <div class="col-lg-5">
    <div class="bg-white border rounded-4 shadow-sm p-4 h-100">
      <div class="mb-3">
        <h6 class="fw-bold mb-1" style="color:#0b1f33;">Menu Pengelolaan Website</h6>
        <small class="text-secondary">Pilih bagian website yang ingin diperbarui.</small>
      </div>
      <div class="row g-2">
        <div class="col-sm-6">
          <a href="admin/informasi.php" class="dash-action-tile">
            <div class="d-flex align-items-center gap-2">
              <i class="bi bi-megaphone text-secondary"></i>
              <div>
                <div class="fw-semibold small" style="color:#0b1f33;">Berita &amp; Info</div>
                <div class="text-secondary" style="font-size:0.73rem;">Artikel, foto &amp; tautan</div>
              </div>
            </div>
          </a>
        </div>
        <div class="col-sm-6">
          <a href="admin/program.php" class="dash-action-tile">
            <div class="d-flex align-items-center gap-2">
              <i class="bi bi-calendar2-week text-secondary"></i>
              <div>
                <div class="fw-semibold small" style="color:#0b1f33;">Program &amp; Jadwal</div>
                <div class="text-secondary" style="font-size:0.73rem;">Ekskul, kelas &amp; mapel</div>
              </div>
            </div>
          </a>
        </div>
        <div class="col-sm-6">
          <a href="admin/galeri.php" class="dash-action-tile">
            <div class="d-flex align-items-center gap-2">
              <i class="bi bi-camera text-secondary"></i>
              <div>
                <div class="fw-semibold small" style="color:#0b1f33;">Galeri Kegiatan</div>
                <div class="text-secondary" style="font-size:0.73rem;">Unggah &amp; pangkas foto</div>
              </div>
            </div>
          </a>
        </div>
        <div class="col-sm-6">
          <a href="admin/guru.php" class="dash-action-tile">
            <div class="d-flex align-items-center gap-2">
              <i class="bi bi-person-badge text-secondary"></i>
              <div>
                <div class="fw-semibold small" style="color:#0b1f33;">Guru &amp; Staf</div>
                <div class="text-secondary" style="font-size:0.73rem;">Profil &amp; foto pendidik</div>
              </div>
            </div>
          </a>
        </div>
        <div class="col-sm-6">
          <a href="admin/pengaturan.php" class="dash-action-tile">
            <div class="d-flex align-items-center gap-2">
              <i class="bi bi-sliders text-secondary"></i>
              <div>
                <div class="fw-semibold small" style="color:#0b1f33;">Pengaturan</div>
                <div class="text-secondary" style="font-size:0.73rem;">Beranda, foto &amp; profil</div>
              </div>
            </div>
          </a>
        </div>
        <div class="col-sm-6">
          <a href="admin/users.php" class="dash-action-tile">
            <div class="d-flex align-items-center gap-2">
              <i class="bi bi-shield-lock text-secondary"></i>
              <div>
                <div class="fw-semibold small" style="color:#0b1f33;">Akun Admin</div>
                <div class="text-secondary" style="font-size:0.73rem;">Tambah &amp; sandi akun</div>
              </div>
            </div>
          </a>
        </div>
      </div>
    </div>
  </div>

  <div class="col-lg-7">
    <div class="bg-white border rounded-4 shadow-sm p-4 mb-4">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0" style="color:#0b1f33;">Berita &amp; Pengumuman Terbaru</h6>
        <a href="admin/informasi.php" class="small text-decoration-none fw-semibold">Kelola Semua &rarr;</a>
      </div>
      <div class="table-responsive">
        <table class="table table-hover align-middle small mb-0">
          <thead class="table-light">
            <tr>
              <th class="ps-3 py-2">Tanggal</th>
              <th class="py-2">Kategori</th>
              <th class="pe-3 py-2">Judul</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($beritaTerbaru as $b): ?>
              <tr>
                <td class="ps-3 text-nowrap text-secondary"><?= e(date('d M Y', strtotime($b['tanggal']))) ?></td>
                <td class="text-nowrap"><span class="badge bg-primary-subtle text-primary"><?= e($b['kategori']) ?></span></td>
                <td class="pe-3 fw-semibold"><?= e($b['judul']) ?></td>
              </tr>
            <?php endforeach; ?>
            <?php if (empty($beritaTerbaru)): ?>
              <tr><td colspan="3" class="text-center text-secondary py-3">Belum ada berita atau pengumuman.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    <div class="bg-white border rounded-4 shadow-sm p-4">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0" style="color:#0b1f33;">Dokumentasi Galeri Terbaru</h6>
        <a href="admin/galeri.php" class="small text-decoration-none fw-semibold">Kelola Galeri &rarr;</a>
      </div>
      <div class="row g-2">
        <?php foreach ($galeriTerbaru as $g): ?>
          <div class="col-3">
            <img src="assets/img/<?= e($g['file_gambar']) ?>" alt="<?= e($g['judul']) ?>" class="dash-thumb" title="<?= e($g['judul']) ?>">
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer_admin.php'; ?>
