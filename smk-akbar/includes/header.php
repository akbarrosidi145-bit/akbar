<?php
require_once __DIR__ . '/helpers.php';
$site = get_settings();
$pageTitle = isset($pageTitle) ? $pageTitle . ' — ' . $site['nama_sekolah'] : $site['nama_sekolah'] . ' | Portal Resmi Sekolah';
$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($site['tagline']) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Top Info Bar -->
    <div class="topbar">
        <div class="container topbar-inner">
            <div class="topbar-left">
                <span class="badge-akreditasi"><i class="fa-solid fa-award"></i> <?= e($site['akreditasi']) ?></span>
                <span class="topbar-item hide-sm"><i class="fa-solid fa-phone"></i> <?= e($site['telepon']) ?></span>
                <span class="topbar-item hide-md"><i class="fa-solid fa-envelope"></i> <?= e($site['email']) ?></span>
            </div>
            <div class="topbar-right">
                <a href="ppdb.php#cek-status" class="topbar-link"><i class="fa-solid fa-magnifying-glass"></i> Cek Status PPDB</a>
                <a href="admin/login.php" class="topbar-link"><i class="fa-solid fa-user-shield"></i> Portal Admin</a>
            </div>
        </div>
    </div>

    <!-- Main Navbar -->
    <header class="navbar" id="navbar">
        <div class="container navbar-inner">
            <a href="index.php" class="brand">
                <div class="brand-logo" aria-hidden="true">
                    <i class="fa-solid fa-graduation-cap"></i>
                </div>
                <div class="brand-text">
                    <span class="brand-name"><?= e($site['nama_sekolah']) ?></span>
                    <span class="brand-sub">Cibinong — Kab. Bogor</span>
                </div>
            </a>

            <nav class="nav-links" id="navLinks" aria-label="Navigasi Utama">
                <a href="index.php" class="<?= is_active('index.php') ?>">Beranda</a>
                <a href="profil.php" class="<?= is_active('profil.php') ?>">Profil</a>
                <a href="jurusan.php" class="<?= is_active('jurusan.php') ?>">Program Keahlian</a>
                <a href="berita.php" class="<?= is_active('berita.php') || is_active('berita-detail.php') ? 'active' : '' ?>">Berita</a>
                <a href="galeri.php" class="<?= is_active('galeri.php') ?>">Galeri</a>
                <a href="kontak.php" class="<?= is_active('kontak.php') ?>">Kontak</a>
                <a href="ppdb.php" class="btn btn-primary btn-nav <?= is_active('ppdb.php') ?>">
                    <i class="fa-solid fa-user-plus"></i> PPDB Online
                </a>
            </nav>

            <button class="nav-toggle" id="navToggle" aria-label="Buka Menu" aria-expanded="false">
                <i class="fa-solid fa-bars"></i>
            </button>
        </div>
    </header>

    <?php if ($flash): ?>
    <div class="container" style="margin-top: 16px;">
        <div class="alert alert-<?= e($flash['type']) ?>" role="alert">
            <i class="fa-solid <?= $flash['type'] === 'success' ? 'fa-circle-check' : 'fa-circle-exclamation' ?>"></i>
            <span><?= e($flash['message']) ?></span>
        </div>
    </div>
    <?php endif; ?>
