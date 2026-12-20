<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../config/database.php';
$currentPage = basename($_SERVER['PHP_SELF']);
$user = current_user();
$cfg = get_pengaturan(get_db());
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= e($pageTitle ?? $cfg['nama_sekolah']) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="assets/css/custom.css" />
  <link rel="icon" type="image/jpeg" href="assets/img/logo-tut-wuri.jpg" />
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top py-2" id="mainNavbar">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
      <img src="assets/img/logo-tut-wuri.jpg" alt="Logo Tut Wuri Handayani" width="40" height="40" style="object-fit:contain;">
      <div class="lh-sm">
        <strong class="d-block" style="font-size:0.96rem;color:var(--primary);"><?= e($cfg['nama_sekolah']) ?></strong>
        <small class="text-secondary" style="font-size:0.74rem;">Kotabumi Selatan, Lampung Utara</small>
      </div>
    </a>

    <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
        <li class="nav-item"><a class="nav-link <?= $currentPage === 'index.php' ? 'active' : '' ?>" href="index.php">Beranda</a></li>
        <li class="nav-item"><a class="nav-link <?= $currentPage === 'profil.php' ? 'active' : '' ?>" href="profil.php">Profil</a></li>
        <li class="nav-item"><a class="nav-link <?= $currentPage === 'program.php' ? 'active' : '' ?>" href="program.php">Program</a></li>
        <li class="nav-item"><a class="nav-link <?= $currentPage === 'berita.php' ? 'active' : '' ?>" href="berita.php">Berita</a></li>
        <li class="nav-item"><a class="nav-link <?= $currentPage === 'galeri.php' ? 'active' : '' ?>" href="galeri.php">Galeri</a></li>
        <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
          <?php if ($user): ?>
            <a class="btn btn-primary-navy btn-sm rounded-pill px-4 py-2 fw-semibold" href="dashboard.php">Dashboard Admin</a>
          <?php else: ?>
            <a class="btn btn-primary-navy btn-sm rounded-pill px-4 py-2 fw-semibold" href="login.php">Login Admin</a>
          <?php endif; ?>
        </li>
      </ul>
    </div>
  </div>
</nav>
<main>
