<?php
require_once __DIR__ . '/auth.php';
$basePath = $basePath ?? '';
require_admin($basePath . 'login.php');
$user = current_user();
$currentFile = basename($_SERVER['PHP_SELF']);
$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= e($pageTitle ?? 'Panel Admin — SDN 02 Bandar Putih') ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" />
  <link rel="icon" type="image/jpeg" href="<?= e($basePath) ?>assets/img/logo-tut-wuri.jpg" />
  <style>
    body {
      font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
      background-color: #f3f6fb;
      color: #0f172a;
      -webkit-font-smoothing: antialiased;
    }
    .sidebar {
      width: 264px;
      min-height: 100vh;
      background:
        radial-gradient(circle at 20% 0%, rgba(37, 99, 235, 0.16), transparent 45%),
        linear-gradient(180deg, #081525 0%, #0e243d 100%);
      color: #cbd5e1;
      flex-shrink: 0;
      border-right: 1px solid rgba(255, 255, 255, 0.06);
    }
    .sidebar-label {
      font-size: 0.66rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.1em;
      color: #64748b;
      padding: 16px 14px 6px;
    }
    .sidebar .nav-link {
      color: #cbd5e1;
      font-size: 0.86rem;
      font-weight: 500;
      padding: 10px 14px;
      border-radius: 12px;
      margin-bottom: 4px;
      display: flex;
      align-items: center;
      gap: 10px;
      transition: background 0.2s ease, color 0.2s ease, transform 0.2s ease;
    }
    .sidebar .nav-link i {
      font-size: 0.95rem;
      opacity: 0.78;
    }
    .sidebar .nav-link:hover {
      background: rgba(255, 255, 255, 0.08);
      color: #ffffff;
      transform: translateX(3px);
    }
    .sidebar .nav-link.active {
      background: linear-gradient(90deg, rgba(59, 130, 246, 0.22) 0%, rgba(59, 130, 246, 0.06) 100%);
      color: #ffffff;
      font-weight: 600;
      box-shadow: inset 3px 0 0 #60a5fa;
    }
    .sidebar .nav-link.active i {
      opacity: 1;
      color: #93c5fd;
    }
    .content-wrap {
      flex: 1;
      min-width: 0;
    }
    @keyframes adminFadeIn {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
    }
    .content-wrap > .p-4 > * {
      animation: adminFadeIn 0.35s cubic-bezier(0.22, 1, 0.36, 1) both;
    }
    .admin-topbar {
      background: rgba(255, 255, 255, 0.86) !important;
      backdrop-filter: blur(14px);
      -webkit-backdrop-filter: blur(14px);
      border-bottom: 1px solid rgba(15, 23, 42, 0.06) !important;
      position: sticky;
      top: 0;
      z-index: 1020;
    }
    .bg-white.border {
      border-radius: 18px !important;
      border-color: rgba(15, 23, 42, 0.06) !important;
      box-shadow: 0 6px 24px rgba(15, 23, 42, 0.035);
    }
    .btn {
      border-radius: 999px;
      font-weight: 600;
      letter-spacing: -0.01em;
      transition: transform 0.2s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.2s ease, background 0.2s ease, border-color 0.2s ease;
    }
    .btn:active {
      transform: scale(0.97);
    }
    .btn-primary {
      background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 100%);
      border-color: #1d4ed8;
      box-shadow: 0 6px 16px rgba(37, 99, 235, 0.24);
    }
    .btn-primary:hover {
      background: linear-gradient(135deg, #1e40af 0%, #1d4ed8 100%);
      border-color: #1e40af;
      transform: translateY(-1px);
      box-shadow: 0 10px 22px rgba(37, 99, 235, 0.3);
    }
    .btn-outline-primary {
      color: #1d4ed8;
      border-color: rgba(37, 99, 235, 0.28);
      background: rgba(37, 99, 235, 0.04);
    }
    .btn-outline-primary:hover {
      background: #2563eb;
      border-color: #2563eb;
      color: #fff;
      transform: translateY(-1px);
      box-shadow: 0 6px 16px rgba(37, 99, 235, 0.2);
    }
    .btn-outline-danger {
      border-color: rgba(220, 38, 38, 0.28);
      background: rgba(220, 38, 38, 0.04);
    }
    .btn-outline-danger:hover {
      transform: translateY(-1px);
      box-shadow: 0 6px 16px rgba(220, 38, 38, 0.18);
    }
    .btn-outline-secondary {
      border-color: rgba(15, 23, 42, 0.14);
      background: #fff;
    }
    .btn-outline-secondary:hover {
      background: #f1f5f9;
      color: #0f172a;
      border-color: rgba(15, 23, 42, 0.22);
      transform: translateY(-1px);
    }
    .nav-pills .nav-link {
      border-radius: 999px;
      font-weight: 600;
      font-size: 0.85rem;
      padding: 8px 18px;
      transition: all 0.2s ease;
    }
    .nav-pills .nav-link.active {
      background: linear-gradient(135deg, #0b1f33 0%, #163a5f 100%);
      box-shadow: 0 6px 16px rgba(11, 31, 51, 0.2);
    }
    .form-control, .form-select {
      border-radius: 12px;
      border-color: #dbe3ee;
      padding-top: 0.45rem;
      padding-bottom: 0.45rem;
      transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }
    .form-control:focus, .form-select:focus {
      border-color: #3b82f6;
      box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12);
    }
    .input-group .form-control {
      border-top-right-radius: 0;
      border-bottom-right-radius: 0;
    }
    .input-group .btn {
      border-top-left-radius: 0;
      border-bottom-left-radius: 0;
    }
    .modal-content {
      border-radius: 20px !important;
      box-shadow: 0 28px 64px rgba(15, 23, 42, 0.2);
    }
    .table thead th {
      font-size: 0.74rem;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      color: #64748b;
      font-weight: 700;
      border-bottom-color: rgba(15, 23, 42, 0.07);
    }
    .table tbody td {
      border-bottom-color: rgba(15, 23, 42, 0.05);
    }
    @media print {
      .sidebar, .no-print { display: none !important; }
      body { background: #fff !important; }
    }
    @media (max-width: 991px) {
      .sidebar { width: 100%; min-height: auto; }
    }
  </style>
</head>
<body>

<div class="d-lg-flex">
  <aside class="sidebar p-3 d-flex flex-column">
    <a href="<?= e($basePath) ?>index.php" class="d-flex align-items-center gap-2 text-decoration-none text-white pb-3 mb-2 border-bottom border-secondary border-opacity-25">
      <img src="<?= e($basePath) ?>assets/img/logo-tut-wuri.jpg" alt="Logo" width="38" height="38" class="bg-white rounded-3 p-1" style="object-fit:contain;">
      <div class="lh-sm">
        <strong class="d-block" style="font-size:0.9rem;">SDN 02 Bandar Putih</strong>
        <small class="text-white-50" style="font-size:0.72rem;">Panel Admin Website</small>
      </div>
    </a>

    <nav class="nav flex-column flex-grow-1">
      <a class="nav-link <?= $currentFile === 'dashboard.php' ? 'active' : '' ?>" href="<?= e($basePath) ?>dashboard.php"><i class="bi bi-grid"></i> Dashboard</a>

      <div class="sidebar-label">Konten Website</div>
      <a class="nav-link <?= $currentFile === 'informasi.php' ? 'active' : '' ?>" href="<?= e($basePath) ?>admin/informasi.php"><i class="bi bi-newspaper"></i> Berita &amp; Pengumuman</a>
      <a class="nav-link <?= $currentFile === 'program.php' ? 'active' : '' ?>" href="<?= e($basePath) ?>admin/program.php"><i class="bi bi-calendar2-week"></i> Program &amp; Jadwal</a>
      <a class="nav-link <?= $currentFile === 'galeri.php' ? 'active' : '' ?>" href="<?= e($basePath) ?>admin/galeri.php"><i class="bi bi-images"></i> Galeri Kegiatan</a>
      <a class="nav-link <?= $currentFile === 'guru.php' ? 'active' : '' ?>" href="<?= e($basePath) ?>admin/guru.php"><i class="bi bi-people"></i> Data Guru &amp; Staf</a>

      <div class="sidebar-label">Pengaturan</div>
      <a class="nav-link <?= $currentFile === 'pengaturan.php' ? 'active' : '' ?>" href="<?= e($basePath) ?>admin/pengaturan.php"><i class="bi bi-sliders"></i> Pengaturan Sekolah</a>
      <a class="nav-link <?= $currentFile === 'users.php' ? 'active' : '' ?>" href="<?= e($basePath) ?>admin/users.php"><i class="bi bi-shield-lock"></i> Akun Admin</a>
    </nav>

    <div class="pt-3 mt-3 border-top border-secondary border-opacity-25">
      <a href="<?= e($basePath) ?>index.php" class="nav-link"><i class="bi bi-globe"></i> Lihat Web Publik</a>
      <a href="<?= e($basePath) ?>logout.php" class="nav-link text-danger"><i class="bi bi-box-arrow-right"></i> Keluar (Logout)</a>
    </div>
  </aside>

  <div class="content-wrap">
    <header class="admin-topbar px-4 py-3 d-flex justify-content-between align-items-center no-print">
      <h6 class="mb-0 fw-bold" style="color:#0b1f33;"><?= e($pageHeading ?? 'Dashboard Admin') ?></h6>
      <a href="<?= e($basePath) ?>index.php" class="btn btn-sm btn-outline-secondary px-3"><i class="bi bi-box-arrow-up-right me-1"></i> Buka Website</a>
    </header>

    <div class="p-4">
      <?php if ($flash): ?>
        <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show rounded-4 border-0 shadow-sm no-print" role="alert">
          <?= e($flash['message']) ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      <?php endif; ?>
