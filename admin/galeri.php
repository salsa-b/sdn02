<?php
$pageTitle = 'Kelola Galeri — SDN 02 Bandar Putih';
$pageHeading = 'Kelola Galeri Foto Sekolah';
$basePath = '../';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/header_admin.php';
require_admin('../login.php');

$pdo = get_db();
$imgDir = __DIR__ . '/../assets/img/';

/**
 * Simpan gambar dari hasil crop (base64) atau unggahan file biasa.
 */
function save_gallery_image(string $imgDir, string $croppedData, ?array $file, string $prefix = 'galeri'): array
{
    if (!is_dir($imgDir)) {
        mkdir($imgDir, 0755, true);
    }

    if ($croppedData !== '' && preg_match('#^data:image/(jpeg|jpg|png|webp);base64,(.+)$#i', $croppedData, $m)) {
        $ext = strtolower($m[1]) === 'jpeg' ? 'jpg' : strtolower($m[1]);
        $binary = base64_decode($m[2], true);
        if ($binary === false || strlen($binary) > 3 * 1024 * 1024) {
            return ['ok' => false, 'error' => 'Ukuran hasil pangkas gambar melebihi batas 3 MB.'];
        }
        if (@getimagesizefromstring($binary) === false) {
            return ['ok' => false, 'error' => 'Data gambar hasil pangkas tidak valid.'];
        }
        $newName = $prefix . '-' . time() . '-' . mt_rand(100, 999) . '.' . $ext;
        if (file_put_contents($imgDir . $newName, $binary) !== false) {
            return ['ok' => true, 'filename' => $newName];
        }
        return ['ok' => false, 'error' => 'Gagal menyimpan file gambar hasil pangkas.'];
    }

    if ($file && !empty($file['name'])) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return ['ok' => false, 'error' => 'Gagal mengunggah gambar. Pastikan ukuran file tidak melebihi batas server.'];
        }
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            return ['ok' => false, 'error' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.'];
        }
        if ($file['size'] > 3 * 1024 * 1024) {
            return ['ok' => false, 'error' => 'Ukuran gambar maksimal 3 MB.'];
        }
        $newName = $prefix . '-' . time() . '-' . mt_rand(100, 999) . '.' . $ext;
        if (move_uploaded_file($file['tmp_name'], $imgDir . $newName)) {
            return ['ok' => true, 'filename' => $newName];
        }
        return ['ok' => false, 'error' => 'Gagal menyimpan file gambar.'];
    }

    return ['ok' => false, 'error' => 'File gambar belum dipilih.'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'add' || $action === 'edit') {
        $judul = trim($_POST['judul'] ?? '');
        $ket = trim($_POST['keterangan'] ?? '');
        $croppedData = trim($_POST['cropped_image'] ?? '');
        $file = $_FILES['gambar'] ?? null;
        $hasNewImage = ($croppedData !== '') || ($file && !empty($file['name']));

        if ($judul === '' || $ket === '') {
            set_flash('danger', 'Judul dan keterangan foto wajib diisi.');
        } elseif ($action === 'add') {
            $saved = save_gallery_image($imgDir, $croppedData, $file, 'galeri');
            if (!$saved['ok']) {
                set_flash('danger', $saved['error']);
            } else {
                $pdo->prepare('INSERT INTO galeri (judul, keterangan, file_gambar) VALUES (?, ?, ?)')->execute([$judul, $ket, $saved['filename']]);
                set_flash('success', 'Foto galeri berhasil diunggah.');
            }
        } else {
            $id = (int)($_POST['id_galeri'] ?? 0);
            $fileName = trim($_POST['gambar_lama'] ?? '');
            if ($hasNewImage) {
                $saved = save_gallery_image($imgDir, $croppedData, $file, 'galeri');
                if (!$saved['ok']) {
                    set_flash('danger', $saved['error']);
                    header('Location: galeri.php');
                    exit;
                }
                $fileName = $saved['filename'];
            }
            $pdo->prepare('UPDATE galeri SET judul=?, keterangan=?, file_gambar=? WHERE id_galeri=?')->execute([$judul, $ket, $fileName, $id]);
            set_flash('success', 'Foto galeri berhasil diperbarui.');
        }
    } elseif ($action === 'delete') {
        $id = (int)$_POST['id_galeri'];
        $stmt = $pdo->prepare('SELECT file_gambar FROM galeri WHERE id_galeri = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        if ($row) {
            $pdo->prepare('DELETE FROM galeri WHERE id_galeri = ?')->execute([$id]);
            $protected = ['logo-tut-wuri.jpg', 'gedung-papan-nama.jpg', 'gedung-kelas-merah.jpg', 'halaman-bendera.jpg'];
            if (!in_array($row['file_gambar'], $protected, true) && file_exists($imgDir . $row['file_gambar'])) {
                @unlink($imgDir . $row['file_gambar']);
            }
            set_flash('success', 'Foto galeri berhasil dihapus.');
        }
    }
    header('Location: galeri.php');
    exit;
}

$galeriList = $pdo->query('SELECT * FROM galeri ORDER BY id_galeri DESC')->fetchAll();
?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/cropperjs@1.6.2/dist/cropper.min.css">

<div class="row g-4">
  <div class="col-lg-5">
    <div class="bg-white border rounded-3 p-4">
      <h6 class="fw-bold mb-3" style="color:#0f2942;" id="galeriFormTitle">Unggah Foto Baru</h6>
      <form method="POST" enctype="multipart/form-data" id="galeriForm">
        <input type="hidden" name="action" id="galeriAction" value="add">
        <input type="hidden" name="id_galeri" id="galeriId" value="">
        <input type="hidden" name="gambar_lama" id="galeriGambarLama" value="">
        <input type="hidden" name="cropped_image" id="galeriCroppedData" value="">

        <div class="mb-2">
          <label class="form-label small fw-semibold">Judul Foto / Kegiatan</label>
          <input type="text" name="judul" id="galeriJudul" class="form-control form-control-sm" required>
        </div>
        <div class="mb-2">
          <label class="form-label small fw-semibold">Keterangan Singkat</label>
          <textarea name="keterangan" id="galeriKet" rows="2" class="form-control form-control-sm" required></textarea>
        </div>
        <div class="mb-3">
          <label class="form-label small fw-semibold">Pilih File Gambar (JPG/PNG/WEBP, maks 3MB)</label>
          <input type="file" name="gambar" id="galeriFileInput" accept=".jpg,.jpeg,.png,.webp" class="form-control form-control-sm">
          <div class="form-text" style="font-size:0.74rem;">Setelah memilih gambar atau klik Edit, Anda dapat menggeser, memperbesar, dan memangkas area gambar agar pas di web.</div>
        </div>

        <!-- Area Pangkas & Sesuaikan Gambar -->
        <div id="galeriCropBox" class="border rounded-3 p-2 mb-3 bg-light d-none">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="small fw-semibold text-dark">Sesuaikan &amp; Pangkas Gambar</span>
            <span class="badge bg-primary-subtle text-primary" id="galeriRatioBadge">Rasio 4:3</span>
          </div>
          <div style="max-height:290px; overflow:hidden; background:#0f172a; border-radius:6px;">
            <img id="galeriCropPreview" src="" alt="Pratinjau Pangkas" style="display:block; max-width:100%;">
          </div>
          <div class="d-flex flex-wrap gap-1 mt-2">
            <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2" onclick="setGaleriRatio(4/3, '4:3')">4:3 (Pas Galeri)</button>
            <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2" onclick="setGaleriRatio(16/9, '16:9')">16:9</button>
            <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2" onclick="setGaleriRatio(1, '1:1')">1:1</button>
            <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2" onclick="setGaleriRatio(NaN, 'Bebas')">Bebas</button>
            <button type="button" class="btn btn-outline-dark btn-sm py-0 px-2 ms-auto" onclick="galeriCropper && galeriCropper.zoom(0.1)" title="Perbesar">+</button>
            <button type="button" class="btn btn-outline-dark btn-sm py-0 px-2" onclick="galeriCropper && galeriCropper.zoom(-0.1)" title="Perkecil">-</button>
            <button type="button" class="btn btn-outline-dark btn-sm py-0 px-2" onclick="if(galeriCropper){galeriCropper.rotate(-90);galeriCropChanged=true;}" title="Putar Kiri">&#8634;</button>
            <button type="button" class="btn btn-outline-dark btn-sm py-0 px-2" onclick="if(galeriCropper){galeriCropper.rotate(90);galeriCropChanged=true;}" title="Putar Kanan">&#8635;</button>
            <button type="button" class="btn btn-outline-dark btn-sm py-0 px-2" onclick="if(galeriCropper){galeriCropper.reset();galeriCropChanged=true;}">Reset</button>
          </div>
        </div>

        <div class="d-flex gap-2">
          <button type="submit" class="btn btn-primary btn-sm flex-grow-1" id="galeriSubmitBtn">Unggah Foto</button>
          <button type="button" class="btn btn-outline-secondary btn-sm" onclick="resetGaleriForm()">Reset</button>
        </div>
      </form>
    </div>
  </div>

  <div class="col-lg-7">
    <div class="bg-white border rounded-3 p-4">
      <h6 class="fw-bold mb-3" style="color:#0f2942;">Daftar Foto Galeri (<?= count($galeriList) ?>)</h6>
      <div class="row g-3">
        <?php foreach ($galeriList as $g): ?>
          <div class="col-md-4 col-sm-6">
            <div class="border rounded-3 overflow-hidden h-100 d-flex flex-column">
              <img src="../assets/img/<?= e($g['file_gambar']) ?>" alt="<?= e($g['judul']) ?>" class="w-100" style="aspect-ratio:4/3;object-fit:cover;object-position:center 65%;">
              <div class="p-2 flex-grow-1">
                <div class="fw-semibold small"><?= e($g['judul']) ?></div>
                <div class="text-secondary" style="font-size:0.75rem;"><?= e(mb_strimwidth($g['keterangan'], 0, 65, '...')) ?></div>
              </div>
              <div class="p-2 border-top bg-light d-flex gap-1">
                <button type="button" class="btn btn-sm btn-outline-primary flex-grow-1 py-0" onclick='editGaleri(<?= json_encode($g) ?>)'>Edit / Pangkas</button>
                <form method="POST" class="d-inline" onsubmit="return confirm('Hapus foto ini dari galeri?')">
                  <input type="hidden" name="action" value="delete">
                  <input type="hidden" name="id_galeri" value="<?= (int)$g['id_galeri'] ?>">
                  <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2">Hapus</button>
                </form>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/cropperjs@1.6.2/dist/cropper.min.js"></script>
<script>
let galeriCropper = null;
let galeriCropChanged = false;

function initGaleriCropper(src, markChanged) {
  const box = document.getElementById('galeriCropBox');
  const img = document.getElementById('galeriCropPreview');
  box.classList.remove('d-none');
  if (galeriCropper) {
    galeriCropper.destroy();
    galeriCropper = null;
  }
  galeriCropChanged = markChanged;
  img.onload = function () {
    if (typeof Cropper === 'undefined') return;
    galeriCropper = new Cropper(img, {
      aspectRatio: 4 / 3,
      viewMode: 1,
      autoCropArea: 0.92,
      responsive: true,
      ready() {
        galeriCropChanged = markChanged;
      },
      cropstart() {
        galeriCropChanged = true;
      },
      zoom() {
        galeriCropChanged = true;
      }
    });
    document.getElementById('galeriRatioBadge').textContent = 'Rasio 4:3';
  };
  img.src = src;
}

function setGaleriRatio(ratio, label) {
  if (galeriCropper) {
    galeriCropper.setAspectRatio(ratio);
    galeriCropChanged = true;
  }
  document.getElementById('galeriRatioBadge').textContent = 'Rasio ' + label;
}

document.getElementById('galeriFileInput').addEventListener('change', function (e) {
  const file = e.target.files && e.target.files[0];
  if (!file) return;
  const reader = new FileReader();
  reader.onload = function (ev) {
    initGaleriCropper(ev.target.result, true);
  };
  reader.readAsDataURL(file);
});

document.getElementById('galeriForm').addEventListener('submit', function (e) {
  const action = document.getElementById('galeriAction').value;
  const fileInput = document.getElementById('galeriFileInput');
  if (action === 'add' && (!fileInput.files || fileInput.files.length === 0) && !galeriCropper) {
    e.preventDefault();
    alert('Pilih file gambar terlebih dahulu.');
    return;
  }
  if (galeriCropper && galeriCropChanged) {
    const canvas = galeriCropper.getCroppedCanvas({
      maxWidth: 1400,
      maxHeight: 1400,
      imageSmoothingQuality: 'high'
    });
    if (canvas) {
      document.getElementById('galeriCroppedData').value = canvas.toDataURL('image/jpeg', 0.88);
    }
  }
});

function editGaleri(g) {
  document.getElementById('galeriFormTitle').textContent = 'Edit / Pangkas Foto Galeri';
  document.getElementById('galeriSubmitBtn').textContent = 'Simpan Perubahan';
  document.getElementById('galeriAction').value = 'edit';
  document.getElementById('galeriId').value = g.id_galeri;
  document.getElementById('galeriGambarLama').value = g.file_gambar || '';
  document.getElementById('galeriCroppedData').value = '';
  document.getElementById('galeriJudul').value = g.judul;
  document.getElementById('galeriKet').value = g.keterangan;
  document.getElementById('galeriFileInput').value = '';
  if (g.file_gambar) {
    initGaleriCropper('../assets/img/' + g.file_gambar, false);
  }
  window.scrollTo({ top: 0, behavior: 'smooth' });
}

function resetGaleriForm() {
  document.getElementById('galeriForm').reset();
  document.getElementById('galeriFormTitle').textContent = 'Unggah Foto Baru';
  document.getElementById('galeriSubmitBtn').textContent = 'Unggah Foto';
  document.getElementById('galeriAction').value = 'add';
  document.getElementById('galeriId').value = '';
  document.getElementById('galeriGambarLama').value = '';
  document.getElementById('galeriCroppedData').value = '';
  if (galeriCropper) {
    galeriCropper.destroy();
    galeriCropper = null;
  }
  document.getElementById('galeriCropBox').classList.add('d-none');
  galeriCropChanged = false;
}
</script>

<?php require_once __DIR__ . '/../includes/footer_admin.php'; ?>
