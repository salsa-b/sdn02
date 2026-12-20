<?php
$pageTitle = 'Galeri Sekolah — SD Negeri 02 Bandar Putih';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/header_public.php';

$pdo = get_db();
try {
    $galeriList = $pdo->query('SELECT * FROM galeri ORDER BY id_galeri DESC')->fetchAll();
} catch (Throwable $e) {
    $galeriList = [];
}
?>

<section class="page-header-clean">
  <div class="container">
    <span class="section-eyebrow">Dokumentasi</span>
    <h1 class="fw-bold mt-1">Galeri Lingkungan &amp; Kegiatan</h1>
    <p class="text-secondary mb-0" style="max-width:600px;">Potret gedung, kebersamaan dewan guru, prestasi, serta dokumentasi kegiatan <?= e($cfg['nama_sekolah']) ?>.</p>
  </div>
</section>

<section class="section-pad">
  <div class="container">
    <div class="row g-4">
      <?php foreach ($galeriList as $g): ?>
        <div class="col-md-4 col-sm-6">
          <div class="card-clean overflow-hidden h-100" role="button"
               onclick="openGalleryModal('assets/img/<?= e($g['file_gambar']) ?>', '<?= e(addslashes($g['judul'])) ?>', '<?= e(addslashes($g['keterangan'])) ?>')">
            <div class="gallery-photo-wrap">
              <img src="assets/img/<?= e($g['file_gambar']) ?>" alt="<?= e($g['judul']) ?>" class="gallery-photo">
            </div>
            <div class="p-4">
              <h6 class="fw-bold mb-1"><?= e($g['judul']) ?></h6>
              <p class="text-secondary small mb-0"><?= e($g['keterangan']) ?></p>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
      <?php if (empty($galeriList)): ?>
        <div class="col-12 text-center text-secondary py-4">Belum ada foto galeri yang diunggah.</div>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- Modal Lightbox Galeri -->
<div class="modal fade" id="galleryLightbox" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content border-0 rounded-4 overflow-hidden">
      <div class="modal-header border-0 pb-0">
        <h5 class="modal-title fw-bold" id="lightboxTitle" style="color:var(--primary);"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">
        <img id="lightboxImg" src="" alt="" class="w-100 rounded-3 mb-3" style="max-height:70vh;object-fit:contain;background:#f8fafc;">
        <p id="lightboxDesc" class="text-secondary small mb-0"></p>
      </div>
    </div>
  </div>
</div>

<script>
function openGalleryModal(src, title, desc) {
  document.getElementById('lightboxImg').src = src;
  document.getElementById('lightboxTitle').textContent = title;
  document.getElementById('lightboxDesc').textContent = desc;
  const modal = new bootstrap.Modal(document.getElementById('galleryLightbox'));
  modal.show();
}
</script>

<?php require_once __DIR__ . '/includes/footer_public.php'; ?>
