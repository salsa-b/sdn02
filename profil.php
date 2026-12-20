<?php
$pageTitle = 'Profil Sekolah — SD Negeri 02 Bandar Putih';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/header_public.php';

$pdo = get_db();
$guruList = $pdo->query('SELECT nama, jabatan, foto FROM guru ORDER BY id_guru ASC')->fetchAll();
?>

<section class="page-header-clean">
  <div class="container">
    <span class="section-eyebrow">Profil Sekolah</span>
    <h1 class="fw-bold mt-1"><?= e($cfg['nama_sekolah']) ?></h1>
    <p class="text-secondary mb-0" style="max-width:600px;">Identitas resmi, Visi, Misi, serta daftar Pendidik dan Tenaga Kependidikan.</p>
  </div>
</section>

<section class="section-pad">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-6">
        <div class="card-clean overflow-hidden h-100">
          <div class="p-3 bg-light border-bottom fw-bold" style="color:var(--primary);">Identitas Satuan Pendidikan</div>
          <table class="table table-sm mb-0">
            <tbody>
              <tr><th class="ps-3 py-2 w-40">Nama Sekolah</th><td class="pe-3 py-2"><?= e($cfg['nama_sekolah']) ?></td></tr>
              <tr><th class="ps-3 py-2">NPSN</th><td class="pe-3 py-2"><?= e($cfg['npsn']) ?></td></tr>
              <tr><th class="ps-3 py-2">Akreditasi</th><td class="pe-3 py-2"><?= e($cfg['akreditasi']) ?></td></tr>
              <tr><th class="ps-3 py-2">Status</th><td class="pe-3 py-2">Negeri (Penerima BOS)</td></tr>
              <tr><th class="ps-3 py-2">Tahun Berdiri</th><td class="pe-3 py-2">1982 (SK: 1 Januari 1982)</td></tr>
              <tr><th class="ps-3 py-2">Alamat</th><td class="pe-3 py-2"><?= e($cfg['alamat']) ?></td></tr>
              <tr><th class="ps-3 py-2">Telepon</th><td class="pe-3 py-2"><?= e($cfg['telepon']) ?></td></tr>
              <tr><th class="ps-3 py-2">Email</th><td class="pe-3 py-2"><?= e($cfg['email']) ?></td></tr>
            </tbody>
          </table>
        </div>
      </div>

      <div class="col-lg-6">
        <div class="card-clean p-4 h-100">
          <span class="text-primary fw-bold text-uppercase small">Visi &amp; Misi (KSP <?= e($cfg['tahun_ajaran']) ?>)</span>
          <h4 class="fw-bold mt-1 mb-3" style="color:var(--primary);">Visi Sekolah</h4>
          <div class="p-3 bg-light border-start border-3 border-primary rounded mb-3 fw-semibold small">
            “<?= e($cfg['visi']) ?>”
          </div>
          <h5 class="fw-bold mb-2" style="color:var(--primary);">Misi Sekolah</h5>
          <ul class="text-secondary small ps-3 mb-0" style="list-style:disc;">
            <?php foreach (array_filter(array_map('trim', explode("\n", $cfg['misi']))) as $poinMisi): ?>
              <li class="mb-1"><?= e($poinMisi) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section-pad bg-light border-top">
  <div class="container">
    <div class="mb-4">
      <span class="text-primary fw-bold text-uppercase small">Sumber Daya Manusia</span>
      <h2 class="fw-bold" style="color:var(--primary);">Pendidik &amp; Tenaga Kependidikan</h2>
    </div>
    <div class="row g-3">
      <?php foreach ($guruList as $g): ?>
        <div class="col-md-4 col-sm-6">
          <div class="card-clean p-3 d-flex align-items-center gap-3">
            <?php if (!empty($g['foto']) && file_exists(__DIR__ . '/assets/img/' . $g['foto'])): ?>
              <img src="assets/img/<?= e($g['foto']) ?>" alt="<?= e($g['nama']) ?>" class="rounded-circle border flex-shrink-0" style="width:48px;height:48px;object-fit:cover;">
            <?php else: ?>
              <div class="rounded-circle bg-primary-subtle text-primary fw-bold d-flex align-items-center justify-content-center flex-shrink-0" style="width:48px;height:48px;font-size:0.85rem;">
                <?= e(mb_substr($g['nama'], 0, 2)) ?>
              </div>
            <?php endif; ?>
            <div>
              <div class="fw-bold small" style="color:var(--primary);"><?= e($g['nama']) ?></div>
              <div class="text-secondary" style="font-size:0.78rem;"><?= e($g['jabatan']) ?></div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer_public.php'; ?>
