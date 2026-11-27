<?php
require_once __DIR__ . '/../../includes/helpers.php';

function admin_header(string $title): void
{
    require_admin();
    $site = get_settings();
    $flash = get_flash();
    $current = basename($_SERVER['PHP_SELF'] ?? '');
    ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title) ?> — Admin <?= e($site['singkatan']) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .admin-wrap { display: grid; grid-template-columns: 250px 1fr; min-height: 100vh; }
        .admin-sidebar { background: var(--navy-950); color: #cbd5e1; padding: 24px 16px; display: flex; flex-direction: column; }
        .admin-brand { color: #fff; font-weight: 800; font-size: 1.05rem; padding: 0 10px 20px; border-bottom: 1px solid rgba(255,255,255,0.1); margin-bottom: 18px; display: flex; align-items: center; gap: 10px; }
        .admin-nav { display: flex; flex-direction: column; gap: 6px; flex: 1; }
        .admin-nav a { padding: 10px 14px; border-radius: 8px; font-size: 0.92rem; font-weight: 600; display: flex; align-items: center; gap: 10px; transition: var(--transition); }
        .admin-nav a:hover, .admin-nav a.active { background: var(--blue-700); color: #fff; }
        .admin-main { padding: 28px 32px; background: var(--slate-50); overflow-x: auto; }
        .admin-topbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 12px; }
        .table-wrap { background: #fff; border: 1px solid var(--slate-200); border-radius: var(--radius-md); overflow-x: auto; box-shadow: var(--shadow-sm); }
        table { width: 100%; border-collapse: collapse; font-size: 0.9rem; }
        th, td { padding: 12px 16px; text-align: left; border-bottom: 1px solid var(--slate-100); }
        th { background: var(--slate-50); color: var(--navy-900); font-weight: 700; }
        .btn-sm { padding: 6px 12px; font-size: 0.8rem; }
        .btn-danger { background: var(--rose-600); color: #fff; }
        @media (max-width: 860px) { .admin-wrap { grid-template-columns: 1fr; } .admin-sidebar { padding: 16px; } }
    </style>
</head>
<body>
<div class="admin-wrap">
    <aside class="admin-sidebar">
        <div class="admin-brand">
            <i class="fa-solid fa-graduation-cap" style="color: var(--amber-400);"></i>
            <span>Admin <?= e($site['singkatan']) ?></span>
        </div>
        <nav class="admin-nav">
            <a href="index.php" class="<?= $current === 'index.php' ? 'active' : '' ?>"><i class="fa-solid fa-gauge"></i> Dashboard</a>
            <a href="ppdb.php" class="<?= $current === 'ppdb.php' ? 'active' : '' ?>"><i class="fa-solid fa-user-plus"></i> Data PPDB</a>
            <a href="berita.php" class="<?= $current === 'berita.php' ? 'active' : '' ?>"><i class="fa-solid fa-newspaper"></i> Kelola Berita</a>
            <a href="jurusan.php" class="<?= $current === 'jurusan.php' ? 'active' : '' ?>"><i class="fa-solid fa-layer-group"></i> Program Keahlian</a>
            <a href="galeri.php" class="<?= $current === 'galeri.php' ? 'active' : '' ?>"><i class="fa-solid fa-images"></i> Galeri Sekolah</a>
            <a href="pesan.php" class="<?= $current === 'pesan.php' ? 'active' : '' ?>"><i class="fa-solid fa-envelope"></i> Pesan Masuk</a>
            <a href="../index.php" target="_blank"><i class="fa-solid fa-globe"></i> Lihat Website</a>
            <a href="logout.php" style="margin-top: auto; color: #fca5a5;"><i class="fa-solid fa-right-from-bracket"></i> Keluar</a>
        </nav>
    </aside>
    <main class="admin-main">
        <div class="admin-topbar">
            <h1 style="font-size: 1.5rem; color: var(--navy-900);"><?= e($title) ?></h1>
            <span style="font-size: 0.9rem; color: var(--slate-600);"><i class="fa-solid fa-user-circle"></i> <?= e($_SESSION['admin_nama'] ?? 'Admin') ?></span>
        </div>
        <?php if ($flash): ?>
        <div class="alert alert-<?= e($flash['type']) ?>">
            <i class="fa-solid <?= $flash['type'] === 'success' ? 'fa-circle-check' : 'fa-circle-exclamation' ?>"></i>
            <span><?= e($flash['message']) ?></span>
        </div>
        <?php endif; ?>
    <?php
}

function admin_footer(): void
{
    ?>
    </main>
</div>
</body>
</html>
    <?php
}
