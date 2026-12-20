<?php
$pageTitle = 'Data Guru — SDN 02 Bandar Putih';
$pageHeading = 'Kelola Data Guru & Tendik';
$basePath = '../';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/header_admin.php';
require_admin('../login.php');

$pdo = get_db();
$imgDir = __DIR__ . '/../assets/img/';

/**
 * Simpan foto profil guru dari hasil pangkas (base64) atau unggahan file biasa.
 */
function save_guru_photo(string $imgDir, string $croppedData, ?array $file): array
{
    if (!is_dir($imgDir)) {
        mkdir($imgDir, 0755, true);
    }

    if ($croppedData !== '' && preg_match('#^data:image/(jpeg|jpg|png|webp);base64,(.+)$#i', $croppedData, $m)) {
        $ext = strtolower($m[1]) === 'jpeg' ? 'jpg' : strtolower($m[1]);
        $binary = base64_decode($m[2], true);
        if ($binary === false || strlen($binary) > 3 * 1024 * 1024 || @getimagesizefromstring($binary) === false) {
            return ['ok' => false, 'error' => 'Gambar hasil pangkas tidak valid atau melebihi batas 3 MB.'];
        }
        $newName = 'guru-' . time() . '-' . mt_rand(100, 999) . '.' . $ext;
        if (file_put_contents($imgDir . $newName, $binary) !== false) {
            return ['ok' => true, 'filename' => $newName];
        }
        return ['ok' => false, 'error' => 'Gagal menyimpan foto profil guru.'];
    }

    if ($file && !empty($file['name'])) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return ['ok' => false, 'error' => 'Gagal mengunggah foto. Pastikan ukuran file tidak melebihi batas server.'];
        }
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            return ['ok' => false, 'error' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.'];
        }
        if ($file['size'] > 3 * 1024 * 1024) {
            return ['ok' => false, 'error' => 'Ukuran foto maksimal 3 MB.'];
        }
        $newName = 'guru-' . time() . '-' . mt_rand(100, 999) . '.' . $ext;
        if (move_uploaded_file($file['tmp_name'], $imgDir . $newName)) {
            return ['ok' => true, 'filename' => $newName];
        }
        return ['ok' => false, 'error' => 'Gagal menyimpan foto profil guru.'];
    }

    return ['ok' => true, 'filename' => ''];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'add' || $action === 'edit') {
        $nip = trim($_POST['nip'] ?? '-');
        $nama = trim($_POST['nama'] ?? '');
        $jabatan = trim($_POST['jabatan'] ?? '');
        $noHp = trim($_POST['no_hp'] ?? '-');
        $croppedData = trim($_POST['cropped_image'] ?? '');
        $file = $_FILES['foto'] ?? null;
        $fotoName = trim($_POST['foto_lama'] ?? '');

        if ($croppedData !== '' || ($file && !empty($file['name']))) {
            $saved = save_guru_photo($imgDir, $croppedData, $file);
            if (!$saved['ok']) {
                set_flash('danger', $saved['error']);
                header('Location: guru.php');
                exit;
            }
            if ($saved['filename'] !== '') {
                $fotoName = $saved['filename'];
            }
        }

        if ($nama === '' || $jabatan === '') {
            set_flash('danger', 'Nama dan Jabatan wajib diisi.');
        } elseif ($action === 'add') {
            $pdo->prepare('INSERT INTO guru (nip, nama, jabatan, no_hp, foto) VALUES (?, ?, ?, ?, ?)')->execute([$nip, $nama, $jabatan, $noHp, $fotoName]);
            set_flash('success', 'Data guru berhasil ditambahkan.');
        } else {
            $id = (int)$_POST['id_guru'];
            $pdo->prepare('UPDATE guru SET nip=?, nama=?, jabatan=?, no_hp=?, foto=? WHERE id_guru=?')->execute([$nip, $nama, $jabatan, $noHp, $fotoName, $id]);
            set_flash('success', 'Data guru berhasil diperbarui.');
        }
    } elseif ($action === 'delete') {
        $id = (int)$_POST['id_guru'];
        $stmt = $pdo->prepare('SELECT foto FROM guru WHERE id_guru = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        $pdo->prepare('DELETE FROM guru WHERE id_guru = ?')->execute([$id]);
        if ($row && !empty($row['foto']) && str_starts_with($row['foto'], 'guru-') && file_exists($imgDir . $row['foto'])) {
            @unlink($imgDir . $row['foto']);
        }
        set_flash('success', 'Data guru berhasil dihapus.');
    }
    header('Location: guru.php');
    exit;
}

$guruList = $pdo->query('SELECT * FROM guru ORDER BY id_guru ASC')->fetchAll();
?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/cropperjs@1.6.2/dist/cropper.min.css">

<div class="bg-white border rounded-4 shadow-sm p-4">
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div>
      <h6 class="fw-bold mb-0" style="color:#0f2942;">Daftar Guru &amp; Tenaga Kependidikan (<?= count($guruList) ?>)</h6>
      <small class="text-secondary">Klik tombol Tambah Guru atau Edit untuk memperbarui data dan foto profil.</small>
    </div>
    <button type="button" class="btn btn-primary btn-sm px-3 fw-semibold" onclick="openAddGuruModal()">
      + Tambah Guru
    </button>
  </div>

  <div class="table-responsive">
    <table class="table table-hover align-middle small mb-0">
      <thead class="table-light">
        <tr>
          <th class="ps-3 py-2">Foto</th>
          <th class="py-2">Nama Lengkap &amp; Gelar</th>
          <th class="py-2">NIP</th>
          <th class="py-2">Jabatan / Tugas</th>
          <th class="py-2">No. HP</th>
          <th class="pe-3 py-2 text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($guruList as $g): ?>
          <tr>
            <td class="ps-3 py-2">
              <?php if (!empty($g['foto']) && file_exists($imgDir . $g['foto'])): ?>
                <img src="../assets/img/<?= e($g['foto']) ?>" alt="<?= e($g['nama']) ?>" class="rounded-circle border" style="width:40px;height:40px;object-fit:cover;">
              <?php else: ?>
                <div class="rounded-circle bg-primary-subtle text-primary fw-bold d-flex align-items-center justify-content-center" style="width:40px;height:40px;font-size:0.78rem;">
                  <?= e(mb_substr($g['nama'], 0, 2)) ?>
                </div>
              <?php endif; ?>
            </td>
            <td class="fw-semibold"><?= e($g['nama']) ?></td>
            <td class="text-secondary"><?= e($g['nip']) ?></td>
            <td><?= e($g['jabatan']) ?></td>
            <td class="text-secondary"><?= e($g['no_hp'] ?? '-') ?></td>
            <td class="pe-3 text-end text-nowrap">
              <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2" onclick='openEditGuruModal(<?= json_encode($g) ?>)'>Edit</button>
              <form method="POST" class="d-inline" onsubmit="return confirm('Hapus data guru ini?')">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id_guru" value="<?= (int)$g['id_guru'] ?>">
                <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2">Hapus</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Pop-up Modal Tambah / Edit Guru -->
<div class="modal fade" id="guruModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content border-0 rounded-4 overflow-hidden">
      <div class="modal-header">
        <h6 class="modal-title fw-bold" id="guruModalTitle" style="color:#0f2942;">Tambah Guru &amp; Staf</h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <form method="POST" enctype="multipart/form-data" id="guruForm">
        <input type="hidden" name="action" id="guruAction" value="add">
        <input type="hidden" name="id_guru" id="guruId" value="">
        <input type="hidden" name="foto_lama" id="guruFotoLama" value="">
        <input type="hidden" name="cropped_image" id="guruCroppedData" value="">

        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Nama Lengkap &amp; Gelar</label>
              <input type="text" name="nama" id="guruNama" class="form-control form-control-sm" required>
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Jabatan / Tugas</label>
              <input type="text" name="jabatan" id="guruJabatan" class="form-control form-control-sm" required>
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">NIP</label>
              <input type="text" name="nip" id="guruNip" class="form-control form-control-sm" placeholder="- jika honorer">
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">No. HP</label>
              <input type="text" name="no_hp" id="guruHp" class="form-control form-control-sm" placeholder="-">
            </div>
            <div class="col-12">
              <label class="form-label small fw-semibold">Foto Profil Guru (opsional, JPG/PNG/WEBP maks 3MB)</label>
              <input type="file" name="foto" id="guruFileInput" accept=".jpg,.jpeg,.png,.webp" class="form-control form-control-sm">
              <div class="form-text" style="font-size:0.74rem;">Pilih foto untuk menyesuaikan dan memangkas area wajah agar pas di lingkaran profil (rasio 1:1 disarankan).</div>
            </div>

            <!-- Area Pangkas & Sesuaikan Foto Profil -->
            <div class="col-12">
              <div id="guruCropBox" class="border rounded-3 p-2 bg-light d-none">
                <div class="d-flex justify-content-between align-items-center mb-2">
                  <span class="small fw-semibold text-dark">Sesuaikan &amp; Pangkas Foto Profil</span>
                  <span class="badge bg-primary-subtle text-primary" id="guruRatioBadge">Rasio 1:1</span>
                </div>
                <div style="max-height:280px; overflow:hidden; background:#0f172a; border-radius:6px;">
                  <img id="guruCropPreview" src="" alt="Pratinjau Pangkas" style="display:block; max-width:100%;">
                </div>
                <div class="d-flex flex-wrap gap-1 mt-2">
                  <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2" onclick="setGuruRatio(1, '1:1')">1:1 (Avatar)</button>
                  <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2" onclick="setGuruRatio(3/4, '3:4')">3:4</button>
                  <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2" onclick="setGuruRatio(NaN, 'Bebas')">Bebas</button>
                  <button type="button" class="btn btn-outline-dark btn-sm py-0 px-2 ms-auto" onclick="guruCropper && guruCropper.zoom(0.1)" title="Perbesar">+</button>
                  <button type="button" class="btn btn-outline-dark btn-sm py-0 px-2" onclick="guruCropper && guruCropper.zoom(-0.1)" title="Perkecil">-</button>
                  <button type="button" class="btn btn-outline-dark btn-sm py-0 px-2" onclick="if(guruCropper){guruCropper.rotate(-90);guruCropChanged=true;}" title="Putar Kiri">&#8634;</button>
                  <button type="button" class="btn btn-outline-dark btn-sm py-0 px-2" onclick="if(guruCropper){guruCropper.rotate(90);guruCropChanged=true;}" title="Putar Kanan">&#8635;</button>
                  <button type="button" class="btn btn-outline-dark btn-sm py-0 px-2" onclick="if(guruCropper){guruCropper.reset();guruCropChanged=true;}">Reset</button>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary btn-sm px-4" id="guruSubmitBtn">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/cropperjs@1.6.2/dist/cropper.min.js"></script>
<script>
let guruCropper = null;
let guruCropChanged = false;

function destroyGuruCropper() {
  if (guruCropper) {
    guruCropper.destroy();
    guruCropper = null;
  }
  document.getElementById('guruCropBox').classList.add('d-none');
  guruCropChanged = false;
}

function initGuruCropper(src, markChanged) {
  const box = document.getElementById('guruCropBox');
  const img = document.getElementById('guruCropPreview');
  box.classList.remove('d-none');
  if (guruCropper) {
    guruCropper.destroy();
    guruCropper = null;
  }
  guruCropChanged = markChanged;
  img.onload = function () {
    if (typeof Cropper === 'undefined') return;
    guruCropper = new Cropper(img, {
      aspectRatio: 1,
      viewMode: 1,
      autoCropArea: 0.9,
      responsive: true,
      ready() {
        guruCropChanged = markChanged;
      },
      cropstart() {
        guruCropChanged = true;
      },
      zoom() {
        guruCropChanged = true;
      }
    });
    document.getElementById('guruRatioBadge').textContent = 'Rasio 1:1';
  };
  img.src = src;
}

function setGuruRatio(ratio, label) {
  if (guruCropper) {
    guruCropper.setAspectRatio(ratio);
    guruCropChanged = true;
  }
  document.getElementById('guruRatioBadge').textContent = 'Rasio ' + label;
}

document.getElementById('guruFileInput').addEventListener('change', function (e) {
  const file = e.target.files && e.target.files[0];
  if (!file) return;
  const reader = new FileReader();
  reader.onload = function (ev) {
    initGuruCropper(ev.target.result, true);
  };
  reader.readAsDataURL(file);
});

document.getElementById('guruForm').addEventListener('submit', function () {
  if (guruCropper && guruCropChanged) {
    const canvas = guruCropper.getCroppedCanvas({
      maxWidth: 800,
      maxHeight: 800,
      imageSmoothingQuality: 'high'
    });
    if (canvas) {
      document.getElementById('guruCroppedData').value = canvas.toDataURL('image/jpeg', 0.88);
    }
  }
});

function openAddGuruModal() {
  document.getElementById('guruForm').reset();
  document.getElementById('guruModalTitle').textContent = 'Tambah Guru & Staf Baru';
  document.getElementById('guruSubmitBtn').textContent = 'Simpan Data';
  document.getElementById('guruAction').value = 'add';
  document.getElementById('guruId').value = '';
  document.getElementById('guruFotoLama').value = '';
  document.getElementById('guruCroppedData').value = '';
  destroyGuruCropper();
  new bootstrap.Modal(document.getElementById('guruModal')).show();
}

function openEditGuruModal(g) {
  document.getElementById('guruModalTitle').textContent = 'Edit Data & Foto Guru';
  document.getElementById('guruSubmitBtn').textContent = 'Simpan Perubahan';
  document.getElementById('guruAction').value = 'edit';
  document.getElementById('guruId').value = g.id_guru;
  document.getElementById('guruFotoLama').value = g.foto || '';
  document.getElementById('guruCroppedData').value = '';
  document.getElementById('guruNip').value = g.nip || '-';
  document.getElementById('guruNama').value = g.nama;
  document.getElementById('guruJabatan').value = g.jabatan;
  document.getElementById('guruHp').value = g.no_hp || '-';
  document.getElementById('guruFileInput').value = '';
  destroyGuruCropper();

  const modalEl = document.getElementById('guruModal');
  const modal = new bootstrap.Modal(modalEl);
  modal.show();
  if (g.foto) {
    modalEl.addEventListener('shown.bs.modal', function onShown() {
      modalEl.removeEventListener('shown.bs.modal', onShown);
      initGuruCropper('../assets/img/' + g.foto, false);
    });
  }
}
</script>

<?php require_once __DIR__ . '/../includes/footer_admin.php'; ?>
