<?php
$pageTitle = 'Berita & Pengumuman — SD Negeri 02 Bandar Putih';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/header_public.php';

$pdo = get_db();
$hasId = isset($_GET['id']);
$selected = null;
$allNews = [];

try {
    if ($hasId) {
        $stmt = $pdo->prepare('SELECT * FROM informasi WHERE id_informasi = ?');
        $stmt->execute([(int)$_GET['id']]);
        $selected = $stmt->fetch();
    } else {
        $allNews = $pdo->query('SELECT * FROM informasi ORDER BY tanggal DESC, id_informasi DESC')->fetchAll();
    }
} catch (Throwable $e) {
    $selected = null;
    $allNews = [];
}
?>

<?php if (!$hasId): ?>
<section class="page-header-clean">
  <div class="container">
    <span class="section-eyebrow">Kabar Sekolah</span>
    <h1 class="fw-bold mt-1">Berita &amp; Pengumuman</h1>
    <p class="text-secondary mb-0" style="max-width:600px;">Ikuti beragam cerita kegiatan siswa, prestasi membanggakan, dan pengumuman terbaru dari keluarga besar <?= e($cfg['nama_sekolah']) ?>.</p>
  </div>
</section>
<?php endif; ?>

<section class="section-pad">
  <div class="container">
    <?php if ($hasId): ?>
      <div class="mx-auto" style="max-width: 820px;">
        <div class="mb-4">
          <a href="berita.php" class="btn btn-outline-secondary btn-sm rounded-pill px-3">&larr; Kembali ke Semua Berita</a>
        </div>
        <?php if ($selected): ?>
          <article class="card-clean p-4 p-lg-5">
            <div class="mb-3 d-flex flex-wrap align-items-center gap-3">
              <span class="badge bg-primary-subtle text-primary"><?= e($selected['kategori']) ?></span>
              <small class="text-secondary"><?= e(date('d F Y', strtotime($selected['tanggal']))) ?></small>
            </div>
            <h1 class="h2 fw-bold mb-4" style="color:var(--primary);"><?= e($selected['judul']) ?></h1>
            <?php if (!empty($selected['gambar']) && file_exists(__DIR__ . '/assets/img/' . $selected['gambar'])): ?>
              <img src="assets/img/<?= e($selected['gambar']) ?>" alt="<?= e($selected['judul']) ?>" class="rounded-3 mb-4 w-100" style="max-height:480px;object-fit:contain;background:#f8fafc;">
            <?php endif; ?>
            <div class="text-secondary" style="white-space:pre-line; line-height:1.85;"><?= e($selected['isi']) ?></div>
            <?php if (!empty($selected['link_eksternal'])): ?>
              <div class="mt-4 pt-4 border-top d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div class="small text-secondary text-truncate" style="max-width: 480px;">
                  Tautan terkait: <span class="text-dark fw-medium"><?= e($selected['link_eksternal']) ?></span>
                </div>
                <a href="<?= e($selected['link_eksternal']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary btn-sm rounded-pill px-4">
                  Buka Tautan Terkait &nearr;
                </a>
              </div>
            <?php endif; ?>
          </article>
        <?php else: ?>
          <div class="card-clean p-4 p-lg-5 text-center">
            <h2 class="h5 fw-bold mb-2" style="color:var(--primary);">Berita tidak ditemukan</h2>
            <p class="text-secondary small mb-0">Berita yang Anda cari tidak tersedia atau telah dihapus.</p>
          </div>
        <?php endif; ?>
      </div>
    <?php else: ?>
      <div class="row g-4">
        <?php foreach ($allNews as $item): ?>
          <div class="col-md-4">
            <div class="card-clean h-100 d-flex flex-column overflow-hidden">
              <?php if (!empty($item['gambar']) && file_exists(__DIR__ . '/assets/img/' . $item['gambar'])): ?>
                <div class="gallery-photo-wrap">
                  <img src="assets/img/<?= e($item['gambar']) ?>" alt="<?= e($item['judul']) ?>" class="gallery-photo">
                </div>
              <?php endif; ?>
              <div class="p-4 d-flex flex-column flex-grow-1">
                <div class="d-flex justify-content-between align-items-center mb-2">
                  <span class="badge bg-primary-subtle text-primary"><?= e($item['kategori']) ?></span>
                  <small class="text-secondary"><?= e(date('d M Y', strtotime($item['tanggal']))) ?></small>
                </div>
                <h5 class="fw-bold mb-2" style="color:var(--primary);"><?= e($item['judul']) ?></h5>
                <p class="text-secondary small flex-grow-1 mb-3"><?= e(str_limit($item['isi'], 140)) ?></p>
                <a href="berita.php?id=<?= (int)$item['id_informasi'] ?>" class="btn btn-outline-clean btn-sm align-self-start px-3">Baca Selengkapnya &rarr;</a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer_public.php'; ?>
