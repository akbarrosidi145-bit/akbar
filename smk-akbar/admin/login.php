<?php
require_once __DIR__ . '/../includes/helpers.php';

if (is_admin_logged_in()) {
    redirect('index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        set_flash('error', 'Token keamanan tidak valid.');
        redirect('login.php');
    }

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = db()->prepare('SELECT * FROM users WHERE username = ? LIMIT 1');
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = $user['id'];
        $_SESSION['admin_username'] = $user['username'];
        $_SESSION['admin_nama'] = $user['nama_lengkap'];
        redirect('index.php');
    } else {
        set_flash('error', 'Username atau password salah.');
        redirect('login.php');
    }
}

$site = get_settings();
$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — <?= e($site['nama_sekolah']) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body style="min-height: 100vh; display: grid; place-items: center; background: linear-gradient(135deg, var(--navy-950), var(--blue-700)); padding: 20px;">
    <div class="form-card" style="max-width: 420px; width: 100%;">
        <div style="text-align: center; margin-bottom: 24px;">
            <div class="brand-logo" style="margin: 0 auto 12px;"><i class="fa-solid fa-user-shield"></i></div>
            <h1 style="font-size: 1.4rem; color: var(--navy-900);">Portal Admin <?= e($site['singkatan']) ?></h1>
            <p style="font-size: 0.88rem; color: var(--slate-600);">Masuk untuk mengelola PPDB, Berita, Jurusan, &amp; Galeri</p>
        </div>

        <?php if ($flash): ?>
        <div class="alert alert-<?= e($flash['type']) ?>">
            <i class="fa-solid fa-circle-exclamation"></i>
            <span><?= e($flash['message']) ?></span>
        </div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" class="form-control" required autofocus placeholder="admin">
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control" required placeholder="••••••••">
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 6px;">
                <i class="fa-solid fa-right-to-bracket"></i> Masuk ke Dashboard
            </button>
        </form>

        <div style="text-align: center; margin-top: 18px; font-size: 0.85rem;">
            <a href="../index.php" style="color: var(--blue-700); font-weight: 600;"><i class="fa-solid fa-arrow-left"></i> Kembali ke Beranda Sekolah</a>
        </div>
    </div>
</body>
</html>
