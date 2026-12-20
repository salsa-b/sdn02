<?php
$pageTitle = 'Kelola Informasi — SDN 02 Bandar Putih';
$pageHeading = 'Kelola Berita & Pengumuman';
$basePath = '../';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/header_admin.php';
require_admin('../login.php');

$pdo = get_db();
$imgDir = __DIR__ . '/../assets/img/';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'add' || $action === 'edit') {
        $judul = trim($_POST['judul'] ?? '');
        $kategori = trim($_POST['kategori'] ?? 'Pengumuman');
        $tanggal = $_POST['tanggal'] ?: date('Y-m-d');
        $isi = trim($_POST['isi'] ?? '');
        $linkEksternal = trim($_POST['link_eksternal'] ?? '');
        $croppedData = trim($_POST['cropped_image'] ?? '');
        $gambarName = trim($_POST['gambar_lama'] ?? '');

        if ($linkEksternal !== '') {
            if (!preg_match('#^https?://#i', $linkEksternal)) {
                $linkEksternal = 'https://' . $linkEksternal;
            }
            $scheme = strtolower((string)parse_url($linkEksternal, PHP_URL_SCHEME));
            if (!filter_var($linkEksternal, FILTER_VALIDATE_URL) || !in_array($scheme, ['http', 'https'], true)) {
                set_flash('danger', 'Format tautan eksternal tidak valid. Gunakan URL yang benar, misalnya https://youtube.com/...');
                header('Location: informasi.php');
                exit;
            }
        }

        if ($croppedData !== '' && preg_match('#^data:image/(jpeg|jpg|png|webp);base64,(.+)$#i', $croppedData, $m)) {
            $ext = strtolower($m[1]) === 'jpeg' ? 'jpg' : strtolower($m[1]);
            $binary = base64_decode($m[2], true);
            if ($binary === false || strlen($binary) > 3 * 1024 * 1024 || @getimagesizefromstring($binary) === false) {
                set_flash('danger', 'Gambar hasil pangkas tidak valid atau melebihi batas 3 MB.');
                header('Location: informasi.php');
                exit;
            }
            if (!is_dir($imgDir)) {
                mkdir($imgDir, 0755, true);
            }
            $newName = 'berita-' . time() . '-' . mt_rand(100, 999) . '.' . $ext;
            if (file_put_contents($imgDir . $newName, $binary) !== false) {
                $gambarName = $newName;
            }
        } elseif (!empty($_FILES['gambar']['name'])) {
            if ($_FILES['gambar']['error'] !== UPLOAD_ERR_OK) {
                set_flash('danger', 'Gagal mengunggah gambar. Pastikan ukuran file tidak melebihi batas server.');
                header('Location: informasi.php');
                exit;
            }
            $ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
                set_flash('danger', 'Format gambar harus JPG, JPEG, PNG, atau WEBP.');
                header('Location: informasi.php');
                exit;
            }
            if ($_FILES['gambar']['size'] > 3 * 1024 * 1024) {
                set_flash('danger', 'Ukuran gambar maksimal 3 MB.');
                header('Location: informasi.php');
                exit;
            }
            if (!is_dir($imgDir)) {
                mkdir($imgDir, 0755, true);
            }
            $newName = 'berita-' . time() . '-' . mt_rand(100, 999) . '.' . $ext;
            if (move_uploaded_file($_FILES['gambar']['tmp_name'], $imgDir . $newName)) {
                $gambarName = $newName;
            }
        }

        if ($judul === '' || $isi === '') {
            set_flash('danger', 'Judul dan Isi berita wajib diisi.');
        } elseif ($action === 'add') {
            $pdo->prepare('INSERT INTO informasi (judul, kategori, isi, tanggal, gambar, link_eksternal) VALUES (?, ?, ?, ?, ?, ?)')->execute([$judul, $kategori, $isi, $tanggal, $gambarName, $linkEksternal]);
            set_flash('success', 'Berita/pengumuman berhasil diterbitkan.');
        } else {
            $id = (int)$_POST['id_informasi'];
            $pdo->prepare('UPDATE informasi SET judul=?, kategori=?, isi=?, tanggal=?, gambar=?, link_eksternal=? WHERE id_informasi=?')->execute([$judul, $kategori, $isi, $tanggal, $gambarName, $linkEksternal, $id]);
            set_flash('success', 'Berita/pengumuman berhasil diperbarui.');
        }
    } elseif ($action === 'delete') {
        $pdo->prepare('DELETE FROM informasi WHERE id_informasi = ?')->execute([(int)$_POST['id_informasi']]);
        set_flash('success', 'Berita berhasil dihapus.');
    }
    header('Location: informasi.php');
    exit;
}

$newsList = $pdo->query('SELECT * FROM informasi ORDER BY tanggal DESC, id_informasi DESC')->fetchAll();
?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/cropperjs@1.6.2/dist/cropper.min.css">

<div class="bg-white border rounded-4 shadow-sm p-4">
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div>
      <h6 class="fw-bold mb-0" style="color:#0b1f33;">Daftar Berita &amp; Pengumuman (<?= count($newsList) ?>)</h6>
      <small class="text-secondary">Klik Tambah Berita atau Edit untuk mengelola artikel, gambar, dan tautan eksternal.</small>
    </div>
    <button type="button" class="btn btn-primary btn-sm px-3 fw-semibold" onclick="openAddInfoModal()">
      + Tambah Berita
    </button>
  </div>

  <div class="table-responsive">
    <table class="table table-hover align-middle small mb-0">
      <thead class="table-light">
        <tr>
          <th class="ps-3 py-2">Tanggal</th>
          <th class="py-2">Kategori</th>
          <th class="py-2">Judul &amp; Lampiran</th>
          <th class="pe-3 py-2 text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($newsList as $n): ?>
          <tr>
            <td class="ps-3 text-nowrap text-secondary"><?= e(date('d M Y', strtotime($n['tanggal']))) ?></td>
            <td class="text-nowrap"><span class="badge bg-primary-subtle text-primary"><?= e($n['kategori']) ?></span></td>
            <td>
              <div class="fw-semibold"><?= e($n['judul']) ?></div>
              <div class="d-flex gap-2 mt-1">
                <?php if (!empty($n['gambar'])): ?>
                  <span class="badge bg-light text-secondary border" style="font-size:0.7rem;">Ada Gambar</span>
                <?php endif; ?>
                <?php if (!empty($n['link_eksternal'])): ?>
                  <span class="badge bg-light text-primary border" style="font-size:0.7rem;">Ada Tautan</span>
                <?php endif; ?>
              </div>
            </td>
            <td class="pe-3 text-end text-nowrap">
              <a href="../berita.php?id=<?= (int)$n['id_informasi'] ?>" target="_blank" class="btn btn-sm btn-outline-secondary py-0 px-2">Lihat</a>
              <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2" onclick='openEditInfoModal(<?= json_encode($n) ?>)'>Edit</button>
              <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2" onclick='openDeleteInfoModal(<?= (int)$n["id_informasi"] ?>, <?= json_encode($n["judul"]) ?>)'>Hapus</button>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($newsList)): ?>
          <tr><td colspan="4" class="text-center text-secondary py-4">Belum ada berita atau pengumuman yang diterbitkan.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Pop-up Modal Tambah / Edit Berita -->
<div class="modal fade" id="infoModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content border-0 rounded-4 overflow-hidden">
      <div class="modal-header">
        <h6 class="modal-title fw-bold" id="infoModalTitle" style="color:#0b1f33;">Tambah Berita / Pengumuman</h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <form method="POST" enctype="multipart/form-data" id="infoForm">
        <input type="hidden" name="action" id="infoAction" value="add">
        <input type="hidden" name="id_informasi" id="infoId" value="">
        <input type="hidden" name="gambar_lama" id="infoGambarLama" value="">
        <input type="hidden" name="cropped_image" id="infoCroppedData" value="">

        <div class="modal-body">
          <div class="row g-3">
            <div class="col-12">
              <label class="form-label small fw-semibold">Judul Berita / Pengumuman</label>
              <input type="text" name="judul" id="infoJudul" class="form-control form-control-sm" required>
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Kategori</label>
              <select name="kategori" id="infoKategori" class="form-select form-select-sm">
                <option>Pengumuman</option>
                <option>Kurikulum</option>
                <option>Kegiatan Siswa</option>
                <option>Prestasi</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Tanggal</label>
              <input type="date" name="tanggal" id="infoTanggal" class="form-control form-control-sm" value="<?= date('Y-m-d') ?>" required>
            </div>
            <div class="col-12">
              <label class="form-label small fw-semibold">Gambar Berita (opsional, JPG/PNG/WEBP maks 3MB)</label>
              <input type="file" name="gambar" id="infoFileInput" accept=".jpg,.jpeg,.png,.webp" class="form-control form-control-sm">
              <div class="form-text" style="font-size:0.74rem;">Anda dapat menggeser, memperbesar, dan memangkas area gambar agar pas di halaman berita.</div>
            </div>
            <div class="col-12">
              <div id="infoCropBox" class="border rounded-3 p-2 bg-light d-none">
                <div class="d-flex justify-content-between align-items-center mb-2">
                  <span class="small fw-semibold text-dark">Sesuaikan &amp; Pangkas Gambar</span>
                  <span class="badge bg-primary-subtle text-primary" id="infoRatioBadge">Rasio 4:3</span>
                </div>
                <div style="max-height:260px; overflow:hidden; background:#0f172a; border-radius:6px;">
                  <img id="infoCropPreview" src="" alt="Pratinjau Pangkas" style="display:block; max-width:100%;">
                </div>
                <div class="d-flex flex-wrap gap-1 mt-2">
                  <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2" onclick="setInfoRatio(4/3, '4:3')">4:3 (Pas Berita)</button>
                  <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2" onclick="setInfoRatio(16/9, '16:9')">16:9</button>
                  <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2" onclick="setInfoRatio(1, '1:1')">1:1</button>
                  <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2" onclick="setInfoRatio(NaN, 'Bebas')">Bebas</button>
                  <button type="button" class="btn btn-outline-dark btn-sm py-0 px-2 ms-auto" onclick="infoCropper && infoCropper.zoom(0.1)">+</button>
                  <button type="button" class="btn btn-outline-dark btn-sm py-0 px-2" onclick="infoCropper && infoCropper.zoom(-0.1)">-</button>
                  <button type="button" class="btn btn-outline-dark btn-sm py-0 px-2" onclick="if(infoCropper){infoCropper.rotate(-90);infoCropChanged=true;}">&#8634;</button>
                  <button type="button" class="btn btn-outline-dark btn-sm py-0 px-2" onclick="if(infoCropper){infoCropper.rotate(90);infoCropChanged=true;}">&#8635;</button>
                  <button type="button" class="btn btn-outline-dark btn-sm py-0 px-2" onclick="if(infoCropper){infoCropper.reset();infoCropChanged=true;}">Reset</button>
                </div>
              </div>
            </div>
            <div class="col-12">
              <label class="form-label small fw-semibold">Tautan Eksternal (opsional, mis. YouTube / Berita Lain)</label>
              <input type="url" name="link_eksternal" id="infoLink" class="form-control form-control-sm" placeholder="https://youtube.com/...">
            </div>
            <div class="col-12">
              <label class="form-label small fw-semibold">Deskripsi / Isi Berita</label>
              <textarea name="isi" id="infoIsi" rows="5" class="form-control form-control-sm" required></textarea>
            </div>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary btn-sm px-4" id="infoSubmitBtn">Publikasikan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Pop-up Modal Konfirmasi Hapus -->
<div class="modal fade" id="deleteInfoModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-sm">
    <div class="modal-content border-0 rounded-4 overflow-hidden">
      <div class="modal-header border-0 pb-0">
        <h6 class="modal-title fw-bold text-danger">Hapus Berita</h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <form method="POST">
        <input type="hidden" name="action" value="delete">
        <input type="hidden" name="id_informasi" id="deleteInfoId" value="">
        <div class="modal-body small text-secondary">
          Yakin ingin menghapus berita <strong class="text-dark" id="deleteInfoTitle"></strong>?
        </div>
        <div class="modal-footer border-0 pt-0">
          <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-danger btn-sm px-3">Ya, Hapus</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/cropperjs@1.6.2/dist/cropper.min.js"></script>
<script>
let infoCropper = null;
let infoCropChanged = false;

function destroyInfoCropper() {
  if (infoCropper) {
    infoCropper.destroy();
    infoCropper = null;
  }
  document.getElementById('infoCropBox').classList.add('d-none');
  infoCropChanged = false;
}

function initInfoCropper(src, markChanged) {
  const box = document.getElementById('infoCropBox');
  const img = document.getElementById('infoCropPreview');
  box.classList.remove('d-none');
  if (infoCropper) {
    infoCropper.destroy();
    infoCropper = null;
  }
  infoCropChanged = markChanged;
  img.onload = function () {
    if (typeof Cropper === 'undefined') return;
    infoCropper = new Cropper(img, {
      aspectRatio: 4 / 3,
      viewMode: 1,
      autoCropArea: 0.92,
      responsive: true,
      ready() { infoCropChanged = markChanged; },
      cropstart() { infoCropChanged = true; },
      zoom() { infoCropChanged = true; }
    });
    document.getElementById('infoRatioBadge').textContent = 'Rasio 4:3';
  };
  img.src = src;
}

function setInfoRatio(ratio, label) {
  if (infoCropper) {
    infoCropper.setAspectRatio(ratio);
    infoCropChanged = true;
  }
  document.getElementById('infoRatioBadge').textContent = 'Rasio ' + label;
}

document.getElementById('infoFileInput').addEventListener('change', function (e) {
  const file = e.target.files && e.target.files[0];
  if (!file) return;
  const reader = new FileReader();
  reader.onload = function (ev) {
    initInfoCropper(ev.target.result, true);
  };
  reader.readAsDataURL(file);
});

document.getElementById('infoForm').addEventListener('submit', function () {
  if (infoCropper && infoCropChanged) {
    const canvas = infoCropper.getCroppedCanvas({
      maxWidth: 1400,
      maxHeight: 1400,
      imageSmoothingQuality: 'high'
    });
    if (canvas) {
      document.getElementById('infoCroppedData').value = canvas.toDataURL('image/jpeg', 0.88);
    }
  }
});

function openAddInfoModal() {
  document.getElementById('infoForm').reset();
  document.getElementById('infoModalTitle').textContent = 'Tambah Berita / Pengumuman';
  document.getElementById('infoSubmitBtn').textContent = 'Publikasikan';
  document.getElementById('infoAction').value = 'add';
  document.getElementById('infoId').value = '';
  document.getElementById('infoGambarLama').value = '';
  document.getElementById('infoCroppedData').value = '';
  document.getElementById('infoTanggal').value = '<?= date('Y-m-d') ?>';
  destroyInfoCropper();
  new bootstrap.Modal(document.getElementById('infoModal')).show();
}

function openEditInfoModal(n) {
  document.getElementById('infoModalTitle').textContent = 'Edit Berita / Pengumuman';
  document.getElementById('infoSubmitBtn').textContent = 'Simpan Perubahan';
  document.getElementById('infoAction').value = 'edit';
  document.getElementById('infoId').value = n.id_informasi;
  document.getElementById('infoGambarLama').value = n.gambar || '';
  document.getElementById('infoCroppedData').value = '';
  document.getElementById('infoJudul').value = n.judul;
  document.getElementById('infoKategori').value = n.kategori;
  document.getElementById('infoTanggal').value = n.tanggal;
  document.getElementById('infoLink').value = n.link_eksternal || '';
  document.getElementById('infoIsi').value = n.isi;
  document.getElementById('infoFileInput').value = '';
  destroyInfoCropper();

  const modalEl = document.getElementById('infoModal');
  new bootstrap.Modal(modalEl).show();
  if (n.gambar) {
    modalEl.addEventListener('shown.bs.modal', function onShown() {
      modalEl.removeEventListener('shown.bs.modal', onShown);
      initInfoCropper('../assets/img/' + n.gambar, false);
    });
  }
}

function openDeleteInfoModal(id, title) {
  document.getElementById('deleteInfoId').value = id;
  document.getElementById('deleteInfoTitle').textContent = title;
  new bootstrap.Modal(document.getElementById('deleteInfoModal')).show();
}
</script>

<?php require_once __DIR__ . '/../includes/footer_admin.php'; ?>
