<?php
$pageTitle = 'Beranda — Sistem Informasi SD Negeri 02 Bandar Putih';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/header_public.php';

$pdo = get_db();
$totalSiswa = (int)$pdo->query('SELECT COALESCE(SUM(jumlah_siswa), 0) FROM kelas')->fetchColumn();
$totalGuru = (int)$pdo->query('SELECT COUNT(*) FROM guru')->fetchColumn();
$totalKelas = (int)$pdo->query('SELECT COUNT(*) FROM kelas')->fetchColumn();
$beritaTerbaru = $pdo->query('SELECT * FROM informasi ORDER BY tanggal DESC, id_informasi DESC LIMIT 3')->fetchAll();
$kepsekFoto = '';
try {
    $stmtKepsek = $pdo->prepare("SELECT foto FROM guru WHERE jabatan LIKE '%Kepala Sekolah%' OR nama = ? LIMIT 1");
    $stmtKepsek->execute([$cfg['kepala_sekolah']]);
    $kepsekRow = $stmtKepsek->fetch();
    if ($kepsekRow && !empty($kepsekRow['foto']) && file_exists(__DIR__ . '/assets/img/' . $kepsekRow['foto'])) {
        $kepsekFoto = $kepsekRow['foto'];
    }
} catch (Throwable $e) {
    $kepsekFoto = '';
}
?>

<!-- Hero Minimalis dengan Kolase Foto Sekolah -->
<section class="hero-section">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6">
        <div class="hero-badge">
          <span class="hero-badge-dot"></span>
          Tahun Pelajaran <?= e($cfg['tahun_ajaran']) ?> | Kurikulum Merdeka
        </div>
        <h1 class="hero-title">
          <?= e($cfg['hero_judul']) ?>
        </h1>
        <p class="text-secondary fs-6 mb-4" style="max-width:540px;">
          Portal resmi <strong><?= e($cfg['nama_sekolah']) ?></strong>. <?= e($cfg['hero_deskripsi']) ?>
        </p>
        <div class="d-flex flex-wrap gap-2">
          <a href="profil.php" class="btn btn-primary-navy rounded-pill px-4 py-2 fw-semibold">Profil Sekolah &rarr;</a>
          <a href="galeri.php" class="btn btn-outline-clean rounded-pill px-4 py-2 fw-semibold">Galeri Kegiatan</a>
        </div>
        <div class="d-flex flex-wrap gap-3 mt-4">
          <div class="px-3 py-2 rounded-3 bg-white border border-2 border-primary-subtle shadow-sm">
            <div class="text-uppercase fw-bold text-secondary" style="font-size:0.68rem;letter-spacing:0.06em;">NPSN Sekolah</div>
            <div class="fw-bold fs-5" style="color:var(--primary);"><?= e($cfg['npsn']) ?></div>
          </div>
          <div class="px-3 py-2 rounded-3 bg-primary-subtle border border-2 border-primary shadow-sm">
            <div class="text-uppercase fw-bold text-primary" style="font-size:0.68rem;letter-spacing:0.06em;">Status Akreditasi</div>
            <div class="fw-bold fs-5 text-primary">Terakreditasi <?= e($cfg['akreditasi']) ?></div>
          </div>
        </div>
      </div>

      <div class="col-lg-6">
        <?php
          $hero1 = !empty($cfg['foto_beranda_1']) ? $cfg['foto_beranda_1'] : 'gedung-papan-nama.jpg';
          $hero2 = !empty($cfg['foto_beranda_2']) ? $cfg['foto_beranda_2'] : 'guru-pgri-1.jpg';
          $hero3 = !empty($cfg['foto_beranda_3']) ? $cfg['foto_beranda_3'] : 'lomba-tingkat-piala.jpg';
        ?>
        <div class="hero-bento">
          <div class="hero-bento-main">
            <img src="assets/img/<?= e($hero1) ?>" alt="Foto Utama <?= e($cfg['nama_sekolah']) ?>">
          </div>
          <div class="hero-bento-sub">
            <img src="assets/img/<?= e($hero2) ?>" alt="Dokumentasi <?= e($cfg['nama_sekolah']) ?>">
          </div>
          <div class="hero-bento-sub">
            <img src="assets/img/<?= e($hero3) ?>" alt="Kegiatan <?= e($cfg['nama_sekolah']) ?>">
          </div>
        </div>
      </div>
    </div>

    <!-- Stats Bar Minimalis -->
    <div class="stats-bar mt-5">
      <div class="row g-0">
        <div class="col-md-3 col-6 stat-item">
          <div class="fs-2 fw-bold" style="color:var(--primary);"><?= $totalSiswa ?></div>
          <div class="fw-semibold small">Peserta Didik</div>
          <div class="text-secondary" style="font-size:0.78rem;">Basis Data Terpusat</div>
        </div>
        <div class="col-md-3 col-6 stat-item">
          <div class="fs-2 fw-bold" style="color:var(--primary);"><?= $totalKelas ?></div>
          <div class="fw-semibold small">Kelas Aktif</div>
          <div class="text-secondary" style="font-size:0.78rem;">Kelas 1 s.d. Kelas 6</div>
        </div>
        <div class="col-md-3 col-6 stat-item">
          <div class="fs-2 fw-bold" style="color:var(--primary);"><?= $totalGuru ?></div>
          <div class="fw-semibold small">Pendidik &amp; Tendik</div>
          <div class="text-secondary" style="font-size:0.78rem;">Profesional &amp; Berdedikasi</div>
        </div>
        <div class="col-md-3 col-6 stat-item">
          <div class="fs-2 fw-bold" style="color:var(--primary);"><?= e($cfg['akreditasi']) ?></div>
          <div class="fw-semibold small">Akreditasi Sekolah</div>
          <div class="text-secondary" style="font-size:0.78rem;">Kurikulum Merdeka</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Sambutan Kepala Sekolah & Keunggulan -->
<section class="section-pad section-subtle">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-5">
        <div class="card-static p-4 p-lg-5">
          <div class="d-flex align-items-center gap-3 mb-3">
            <?php if ($kepsekFoto !== ''): ?>
              <img src="assets/img/<?= e($kepsekFoto) ?>" alt="<?= e($cfg['kepala_sekolah']) ?>" class="rounded-circle border flex-shrink-0" style="width:56px;height:56px;object-fit:cover;">
            <?php else: ?>
              <div class="rounded-circle bg-primary-subtle text-primary fw-bold d-flex align-items-center justify-content-center flex-shrink-0" style="width:56px;height:56px;font-size:1.05rem;">
                <?= e(mb_strtoupper(mb_substr($cfg['kepala_sekolah'], 0, 2))) ?>
              </div>
            <?php endif; ?>
            <div>
              <h6 class="mb-0 fw-bold"><?= e($cfg['kepala_sekolah']) ?></h6>
              <small class="text-secondary">Kepala <?= e($cfg['nama_sekolah']) ?></small>
            </div>
          </div>
          <p class="text-secondary small mb-0 border-start border-2 border-primary ps-3" style="line-height:1.75;">
            “<?= e($cfg['sambutan']) ?>”
          </p>
        </div>
      </div>
      <div class="col-lg-7">
        <span class="section-eyebrow">Sekilas Sekolah</span>
        <h2 class="fw-bold mb-3"><?= e($cfg['sekilas_judul']) ?></h2>
        <p class="text-secondary mb-4">
          <?= e($cfg['nama_sekolah']) ?> berlokasi di <?= e($cfg['alamat']) ?>. <?= e($cfg['sekilas_deskripsi']) ?>
        </p>
        <div class="row g-3 mb-4">
          <?php for ($i = 1; $i <= 4; $i++): ?>
            <div class="col-sm-6">
              <div class="mini-feature">
                <strong class="d-block small" style="color:var(--primary);"><?= e($cfg['keunggulan_' . $i . '_judul']) ?></strong>
                <small class="text-secondary"><?= e($cfg['keunggulan_' . $i . '_ket']) ?></small>
              </div>
            </div>
          <?php endfor; ?>
        </div>
        <div class="d-flex flex-wrap gap-2">
          <a href="profil.php" class="btn btn-primary-navy btn-sm rounded-pill px-4 py-2 fw-semibold">Baca Profil Lengkap</a>
          <a href="program.php" class="btn btn-outline-clean btn-sm rounded-pill px-4 py-2 fw-semibold">Program &amp; Jadwal</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Berita Terbaru dengan Thumbnail -->
<section class="section-pad">
  <div class="container">
    <div class="d-flex justify-content-between align-items-end flex-wrap gap-2 mb-4">
      <div>
        <span class="section-eyebrow">Kabar Sekolah</span>
        <h2 class="fw-bold mb-0">Berita &amp; Pengumuman</h2>
      </div>
      <a href="berita.php" class="btn btn-outline-clean btn-sm rounded-pill px-3 fw-semibold">Lihat Semua &rarr;</a>
    </div>

    <div class="row g-4">
      <?php foreach ($beritaTerbaru as $b): ?>
        <div class="col-md-4">
          <div class="card-clean overflow-hidden h-100 d-flex flex-column">
            <?php if (!empty($b['gambar']) && file_exists(__DIR__ . '/assets/img/' . $b['gambar'])): ?>
              <div class="overflow-hidden">
                <img src="assets/img/<?= e($b['gambar']) ?>" alt="<?= e($b['judul']) ?>" class="news-card-img">
              </div>
            <?php endif; ?>
            <div class="p-4 d-flex flex-column flex-grow-1">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="section-eyebrow mb-0"><?= e($b['kategori']) ?></span>
                <small class="text-secondary"><?= e(date('d M Y', strtotime($b['tanggal']))) ?></small>
              </div>
              <h5 class="fw-bold mb-2" style="font-size:1.05rem;line-height:1.38;"><?= e($b['judul']) ?></h5>
              <p class="text-secondary small flex-grow-1 mb-3"><?= e(mb_strimwidth($b['isi'], 0, 120, '...')) ?></p>
              <a href="berita.php?id=<?= (int)$b['id_informasi'] ?>" class="fw-semibold small text-decoration-none" style="color:var(--primary);">Baca Selengkapnya &rarr;</a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Kontak Sekolah Banner -->
<section class="pb-5">
  <div class="container">
    <div class="cta-box">
      <div class="row align-items-center g-4">
        <div class="col-lg-8">
          <h3 class="fw-bold text-white mb-2">Informasi &amp; Kunjungan Sekolah</h3>
          <p class="text-white-50 mb-0">Ingin mengetahui informasi lebih lanjut mengenai <?= e($cfg['nama_sekolah']) ?>? Silakan hubungi kontak resmi sekolah atau kunjungi alamat kami di Talang Surabaya, Kotabumi Selatan.</p>
        </div>
        <div class="col-lg-4 text-lg-end">
          <a href="https://wa.me/62<?= e(ltrim(preg_replace('/\D+/', '', $cfg['telepon']), '0')) ?>" target="_blank" rel="noopener" class="btn btn-light rounded-pill px-4 py-2 fw-semibold">Hubungi via WhatsApp &rarr;</a>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer_public.php'; ?>
