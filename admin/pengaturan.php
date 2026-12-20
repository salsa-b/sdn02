<?php
$pageTitle = 'Pengaturan Sekolah — SDN 02 Bandar Putih';
$pageHeading = 'Pengaturan Identitas & Tampilan Beranda';
$basePath = '../';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/header_admin.php';
require_admin('../login.php');

$pdo = get_db();
$imgDir = __DIR__ . '/../assets/img/';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formType = $_POST['form_type'] ?? 'identitas';

    if ($formType === 'foto_beranda') {
        $slot = (int)($_POST['slot'] ?? 0);
        if (!in_array($slot, [1, 2, 3], true)) {
            set_flash('danger', 'Slot foto beranda tidak valid.');
            header('Location: pengaturan.php');
            exit;
        }
        $col = 'foto_beranda_' . $slot;
        $croppedData = trim($_POST['cropped_image'] ?? '');
        $file = $_FILES['foto'] ?? null;
        $newName = '';

        if (!is_dir($imgDir)) {
            mkdir($imgDir, 0755, true);
        }

        if ($croppedData !== '' && preg_match('#^data:image/(jpeg|jpg|png|webp);base64,(.+)$#i', $croppedData, $m)) {
            $ext = strtolower($m[1]) === 'jpeg' ? 'jpg' : strtolower($m[1]);
            $binary = base64_decode($m[2], true);
            if ($binary === false || strlen($binary) > 3 * 1024 * 1024 || @getimagesizefromstring($binary) === false) {
                set_flash('danger', 'Gambar hasil pangkas tidak valid atau melebihi 3 MB.');
                header('Location: pengaturan.php');
                exit;
            }
            $newName = 'beranda-' . $slot . '-' . time() . '-' . mt_rand(100, 999) . '.' . $ext;
            file_put_contents($imgDir . $newName, $binary);
        } elseif ($file && !empty($file['name'])) {
            if ($file['error'] !== UPLOAD_ERR_OK) {
                set_flash('danger', 'Gagal mengunggah foto.');
                header('Location: pengaturan.php');
                exit;
            }
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true) || $file['size'] > 3 * 1024 * 1024) {
                set_flash('danger', 'Format foto harus JPG/PNG/WEBP dan maksimal 3 MB.');
                header('Location: pengaturan.php');
                exit;
            }
            $newName = 'beranda-' . $slot . '-' . time() . '-' . mt_rand(100, 999) . '.' . $ext;
            move_uploaded_file($file['tmp_name'], $imgDir . $newName);
        }

        if ($newName !== '') {
            $pdo->prepare("UPDATE pengaturan SET `$col` = ? WHERE id_pengaturan = 1")->execute([$newName]);
            set_flash('success', 'Foto Beranda Slot #' . $slot . ' berhasil diperbarui.');
        } else {
            set_flash('danger', 'Pilih gambar atau lakukan penyesuaian terlebih dahulu.');
        }
        header('Location: pengaturan.php');
        exit;
    }

    if ($formType === 'konten_beranda') {
        $stmt = $pdo->prepare('
            UPDATE pengaturan SET
              hero_judul = ?,
              hero_deskripsi = ?,
              sekilas_judul = ?,
              sekilas_deskripsi = ?,
              keunggulan_1_judul = ?,
              keunggulan_1_ket = ?,
              keunggulan_2_judul = ?,
              keunggulan_2_ket = ?,
              keunggulan_3_judul = ?,
              keunggulan_3_ket = ?,
              keunggulan_4_judul = ?,
              keunggulan_4_ket = ?
            WHERE id_pengaturan = 1
        ');
        $stmt->execute([
            trim($_POST['hero_judul'] ?? ''),
            trim($_POST['hero_deskripsi'] ?? ''),
            trim($_POST['sekilas_judul'] ?? ''),
            trim($_POST['sekilas_deskripsi'] ?? ''),
            trim($_POST['keunggulan_1_judul'] ?? ''),
            trim($_POST['keunggulan_1_ket'] ?? ''),
            trim($_POST['keunggulan_2_judul'] ?? ''),
            trim($_POST['keunggulan_2_ket'] ?? ''),
            trim($_POST['keunggulan_3_judul'] ?? ''),
            trim($_POST['keunggulan_3_ket'] ?? ''),
            trim($_POST['keunggulan_4_judul'] ?? ''),
            trim($_POST['keunggulan_4_ket'] ?? ''),
        ]);
        set_flash('success', 'Konten teks dan keunggulan halaman Beranda berhasil diperbarui.');
        header('Location: pengaturan.php');
        exit;
    }

    $data = [
        trim($_POST['nama_sekolah'] ?? ''),
        trim($_POST['npsn'] ?? ''),
        trim($_POST['akreditasi'] ?? ''),
        trim($_POST['tahun_ajaran'] ?? ''),
        trim($_POST['alamat'] ?? ''),
        trim($_POST['telepon'] ?? ''),
        trim($_POST['email'] ?? ''),
        trim($_POST['kepala_sekolah'] ?? ''),
        trim($_POST['sambutan'] ?? ''),
        trim($_POST['visi'] ?? ''),
        trim($_POST['misi'] ?? ''),
    ];

    $stmt = $pdo->prepare('
        INSERT INTO pengaturan (id_pengaturan, nama_sekolah, npsn, akreditasi, tahun_ajaran, alamat, telepon, email, kepala_sekolah, sambutan, visi, misi)
        VALUES (1, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE
          nama_sekolah=VALUES(nama_sekolah),
          npsn=VALUES(npsn),
          akreditasi=VALUES(akreditasi),
          tahun_ajaran=VALUES(tahun_ajaran),
          alamat=VALUES(alamat),
          telepon=VALUES(telepon),
          email=VALUES(email),
          kepala_sekolah=VALUES(kepala_sekolah),
          sambutan=VALUES(sambutan),
          visi=VALUES(visi),
          misi=VALUES(misi)
    ');
    $stmt->execute($data);
    set_flash('success', 'Pengaturan profil sekolah berhasil disimpan dan langsung tampil di halaman publik.');
    header('Location: pengaturan.php');
    exit;
}

$cfg = get_pengaturan($pdo);
$berandaSlots = [
    1 => ['label' => 'Foto Utama Atas (Rasio 16:9)', 'file' => $cfg['foto_beranda_1'], 'ratio' => '16/9', 'ratioVal' => '16/9'],
    2 => ['label' => 'Foto Bawah Kiri (Rasio 4:3)', 'file' => $cfg['foto_beranda_2'], 'ratio' => '4/3', 'ratioVal' => '4/3'],
    3 => ['label' => 'Foto Bawah Kanan (Rasio 4:3)', 'file' => $cfg['foto_beranda_3'], 'ratio' => '4/3', 'ratioVal' => '4/3'],
];
?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/cropperjs@1.6.2/dist/cropper.min.css">

<!-- Foto Halaman Beranda -->
<div class="bg-white border rounded-3 p-4 mb-4">
  <h6 class="fw-bold mb-1" style="color:#0f2942;">Foto Halaman Beranda</h6>
  <p class="text-secondary small mb-3">Unggah, ganti, atau pangkas 3 foto yang tampil di bagian utama halaman Beranda agar posisinya pas.</p>
  <div class="row g-3">
    <?php foreach ($berandaSlots as $slotNum => $info): ?>
      <div class="col-md-4">
        <div class="border rounded-3 overflow-hidden h-100 d-flex flex-column">
          <div class="bg-light" style="aspect-ratio:<?= $info['ratio'] ?>; overflow:hidden;">
            <img src="../assets/img/<?= e($info['file']) ?>" alt="<?= e($info['label']) ?>" class="w-100 h-100" style="object-fit:cover;">
          </div>
          <div class="p-3 d-flex flex-column flex-grow-1 justify-content-between gap-2">
            <div class="fw-semibold small" style="color:#0f2942;"><?= e($info['label']) ?></div>
            <button type="button" class="btn btn-sm btn-outline-primary w-100"
                    onclick="openBerandaCropModal(<?= $slotNum ?>, '<?= e(addslashes($info['label'])) ?>', '../assets/img/<?= e($info['file']) ?>', <?= $slotNum === 1 ? '16/9' : '4/3' ?>)">
              Ganti / Pangkas Foto
            </button>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<!-- Identitas Sekolah -->
<div class="bg-white border rounded-3 p-4">
  <h6 class="fw-bold mb-1" style="color:#0f2942;">Ubah Identitas, Visi, Misi &amp; Sambutan Sekolah</h6>
  <p class="text-secondary small mb-4">Perubahan di halaman ini akan langsung memperbarui tampilan Beranda, Profil, dan Footer website tanpa perlu mengedit kode.</p>

  <form method="POST">
    <input type="hidden" name="form_type" value="identitas">
    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label small fw-semibold">Nama Sekolah</label>
        <input type="text" name="nama_sekolah" class="form-control form-control-sm" value="<?= e($cfg['nama_sekolah']) ?>" required>
      </div>
      <div class="col-md-2">
        <label class="form-label small fw-semibold">NPSN</label>
        <input type="text" name="npsn" class="form-control form-control-sm" value="<?= e($cfg['npsn']) ?>" required>
      </div>
      <div class="col-md-2">
        <label class="form-label small fw-semibold">Akreditasi</label>
        <input type="text" name="akreditasi" class="form-control form-control-sm" value="<?= e($cfg['akreditasi']) ?>" required>
      </div>
      <div class="col-md-2">
        <label class="form-label small fw-semibold">Tahun Pelajaran</label>
        <input type="text" name="tahun_ajaran" class="form-control form-control-sm" value="<?= e($cfg['tahun_ajaran']) ?>" required>
      </div>

      <div class="col-md-4">
        <label class="form-label small fw-semibold">Nama Kepala Sekolah</label>
        <input type="text" name="kepala_sekolah" class="form-control form-control-sm" value="<?= e($cfg['kepala_sekolah']) ?>" required>
      </div>
      <div class="col-md-4">
        <label class="form-label small fw-semibold">Telepon / WhatsApp Resmi</label>
        <input type="text" name="telepon" class="form-control form-control-sm" value="<?= e($cfg['telepon']) ?>" required>
      </div>
      <div class="col-md-4">
        <label class="form-label small fw-semibold">Email Resmi</label>
        <input type="email" name="email" class="form-control form-control-sm" value="<?= e($cfg['email']) ?>" required>
      </div>

      <div class="col-12">
        <label class="form-label small fw-semibold">Alamat Lengkap Sekolah</label>
        <input type="text" name="alamat" class="form-control form-control-sm" value="<?= e($cfg['alamat']) ?>" required>
      </div>

      <div class="col-12">
        <label class="form-label small fw-semibold">Sambutan Singkat Kepala Sekolah</label>
        <textarea name="sambutan" rows="3" class="form-control form-control-sm" required><?= e($cfg['sambutan']) ?></textarea>
      </div>

      <div class="col-md-6">
        <label class="form-label small fw-semibold">Visi Sekolah</label>
        <textarea name="visi" rows="4" class="form-control form-control-sm" required><?= e($cfg['visi']) ?></textarea>
      </div>
      <div class="col-md-6">
        <label class="form-label small fw-semibold">Misi Sekolah (pisahkan tiap poin dengan Enter/baris baru)</label>
        <textarea name="misi" rows="4" class="form-control form-control-sm" required><?= e($cfg['misi']) ?></textarea>
      </div>

      <div class="col-12">
        <button type="submit" class="btn btn-primary btn-sm px-4">Simpan Perubahan</button>
      </div>
    </div>
  </form>
</div>

<!-- Konten Teks & Keunggulan Beranda -->
<div class="bg-white border rounded-3 p-4 mt-4">
  <h6 class="fw-bold mb-1" style="color:#0f2942;">Konten Halaman Beranda (Hero &amp; Sekilas Sekolah)</h6>
  <p class="text-secondary small mb-4">Ubah judul utama, deskripsi singkat, dan 4 poin keunggulan yang tampil di halaman Beranda.</p>
  <form method="POST">
    <input type="hidden" name="form_type" value="konten_beranda">
    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label small fw-semibold">Judul Utama Beranda (Hero)</label>
        <input type="text" name="hero_judul" class="form-control form-control-sm" value="<?= e($cfg['hero_judul']) ?>" required>
      </div>
      <div class="col-md-6">
        <label class="form-label small fw-semibold">Judul Bagian Sekilas Sekolah</label>
        <input type="text" name="sekilas_judul" class="form-control form-control-sm" value="<?= e($cfg['sekilas_judul']) ?>" required>
      </div>
      <div class="col-md-6">
        <label class="form-label small fw-semibold">Deskripsi Utama Beranda</label>
        <textarea name="hero_deskripsi" rows="2" class="form-control form-control-sm" required><?= e($cfg['hero_deskripsi']) ?></textarea>
      </div>
      <div class="col-md-6">
        <label class="form-label small fw-semibold">Deskripsi Sekilas Sekolah</label>
        <textarea name="sekilas_deskripsi" rows="2" class="form-control form-control-sm" required><?= e($cfg['sekilas_deskripsi']) ?></textarea>
      </div>

      <?php for ($i = 1; $i <= 4; $i++): ?>
        <div class="col-md-6">
          <div class="border rounded-3 p-3 bg-light">
            <div class="small fw-bold mb-2" style="color:#0f2942;">Kotak Keunggulan #<?= $i ?></div>
            <div class="mb-2">
              <label class="form-label small fw-semibold mb-1">Judul</label>
              <input type="text" name="keunggulan_<?= $i ?>_judul" class="form-control form-control-sm" value="<?= e($cfg['keunggulan_' . $i . '_judul']) ?>" required>
            </div>
            <div>
              <label class="form-label small fw-semibold mb-1">Keterangan Singkat</label>
              <input type="text" name="keunggulan_<?= $i ?>_ket" class="form-control form-control-sm" value="<?= e($cfg['keunggulan_' . $i . '_ket']) ?>" required>
            </div>
          </div>
        </div>
      <?php endfor; ?>

      <div class="col-12">
        <button type="submit" class="btn btn-primary btn-sm px-4">Simpan Konten Beranda</button>
      </div>
    </div>
  </form>
</div>

<!-- Modal Pangkas & Ganti Foto Beranda -->
<div class="modal fade" id="berandaCropModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content border-0 rounded-4 overflow-hidden">
      <div class="modal-header">
        <h6 class="modal-title fw-bold" id="berandaModalTitle">Sesuaikan Foto Beranda</h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <form method="POST" enctype="multipart/form-data" id="berandaCropForm">
        <input type="hidden" name="form_type" value="foto_beranda">
        <input type="hidden" name="slot" id="berandaSlotInput" value="1">
        <input type="hidden" name="cropped_image" id="berandaCroppedData" value="">
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label small fw-semibold">Unggah Foto Baru (opsional, JPG/PNG/WEBP maks 3MB)</label>
            <input type="file" name="foto" id="berandaFileInput" accept=".jpg,.jpeg,.png,.webp" class="form-control form-control-sm">
          </div>
          <div style="max-height:360px; overflow:hidden; background:#0f172a; border-radius:8px;">
            <img id="berandaCropPreview" src="" alt="Pratinjau" style="display:block; max-width:100%;">
          </div>
          <div class="d-flex flex-wrap gap-1 mt-2">
            <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2" onclick="berandaCropper && berandaCropper.setAspectRatio(16/9)">16:9 (Atas)</button>
            <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2" onclick="berandaCropper && berandaCropper.setAspectRatio(4/3)">4:3 (Bawah)</button>
            <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2" onclick="berandaCropper && berandaCropper.setAspectRatio(NaN)">Bebas</button>
            <button type="button" class="btn btn-outline-dark btn-sm py-0 px-2 ms-auto" onclick="berandaCropper && berandaCropper.zoom(0.1)">+</button>
            <button type="button" class="btn btn-outline-dark btn-sm py-0 px-2" onclick="berandaCropper && berandaCropper.zoom(-0.1)">-</button>
            <button type="button" class="btn btn-outline-dark btn-sm py-0 px-2" onclick="berandaCropper && berandaCropper.rotate(-90)">&#8634;</button>
            <button type="button" class="btn btn-outline-dark btn-sm py-0 px-2" onclick="berandaCropper && berandaCropper.rotate(90)">&#8635;</button>
            <button type="button" class="btn btn-outline-dark btn-sm py-0 px-2" onclick="berandaCropper && berandaCropper.reset()">Reset</button>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary btn-sm px-4">Simpan Foto</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/cropperjs@1.6.2/dist/cropper.min.js"></script>
<script>
let berandaCropper = null;
let berandaDefaultRatio = 16 / 9;

function initBerandaCropper(src, ratio) {
  const img = document.getElementById('berandaCropPreview');
  if (berandaCropper) {
    berandaCropper.destroy();
    berandaCropper = null;
  }
  img.onload = function () {
    if (typeof Cropper === 'undefined') return;
    berandaCropper = new Cropper(img, {
      aspectRatio: ratio,
      viewMode: 1,
      autoCropArea: 0.92,
      responsive: true
    });
  };
  img.src = src;
}

function openBerandaCropModal(slot, title, currentSrc, ratio) {
  document.getElementById('berandaSlotInput').value = slot;
  document.getElementById('berandaModalTitle').textContent = title;
  document.getElementById('berandaFileInput').value = '';
  document.getElementById('berandaCroppedData').value = '';
  berandaDefaultRatio = ratio;
  const modalEl = document.getElementById('berandaCropModal');
  const modal = new bootstrap.Modal(modalEl);
  modal.show();
  modalEl.addEventListener('shown.bs.modal', function onShown() {
    modalEl.removeEventListener('shown.bs.modal', onShown);
    initBerandaCropper(currentSrc, berandaDefaultRatio);
  });
}

document.getElementById('berandaFileInput').addEventListener('change', function (e) {
  const file = e.target.files && e.target.files[0];
  if (!file) return;
  const reader = new FileReader();
  reader.onload = function (ev) {
    initBerandaCropper(ev.target.result, berandaDefaultRatio);
  };
  reader.readAsDataURL(file);
});

document.getElementById('berandaCropForm').addEventListener('submit', function () {
  if (berandaCropper) {
    const canvas = berandaCropper.getCroppedCanvas({
      maxWidth: 1600,
      maxHeight: 1600,
      imageSmoothingQuality: 'high'
    });
    if (canvas) {
      document.getElementById('berandaCroppedData').value = canvas.toDataURL('image/jpeg', 0.88);
    }
  }
});
</script>

<?php require_once __DIR__ . '/../includes/footer_admin.php'; ?>
