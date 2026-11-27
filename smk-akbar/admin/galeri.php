<?php
require_once __DIR__ . '/includes/layout.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        set_flash('error', 'Token keamanan tidak valid.');
        redirect('galeri.php');
    }
    $action = $_POST['action'] ?? '';
    if ($action === 'create') {
        $judul = trim($_POST['judul'] ?? '');
        $kategori = $_POST['kategori'] ?? 'Kegiatan';
        $deskripsi = trim($_POST['deskripsi'] ?? '');
        $ikon = trim($_POST['ikon'] ?? 'fa-image');
        $warna = $_POST['warna'] ?: '#1d4ed8';

        if ($judul !== '' && $deskripsi !== '') {
            $stmt = db()->prepare('INSERT INTO galeri (judul, kategori, deskripsi, ikon, warna) VALUES (?, ?, ?, ?, ?)');
            $stmt->execute([$judul, $kategori, $deskripsi, $ikon, $warna]);
            set_flash('success', 'Item galeri berhasil ditambahkan.');
        }
    } elseif ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            db()->prepare('DELETE FROM galeri WHERE id = ?')->execute([$id]);
            set_flash('success', 'Item galeri berhasil dihapus.');
        }
    }
    redirect('galeri.php');
}

admin_header('Kelola Galeri Sekolah');
$rows = db()->query('SELECT * FROM galeri ORDER BY id DESC')->fetchAll();
?>

<div class="form-card" style="margin-bottom: 28px;">
    <h3 style="color: var(--navy-900); margin-bottom: 16px;">Tambah Item Galeri</h3>
    <form method="POST" action="galeri.php">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="action" value="create">
        <div class="form-grid">
            <div class="form-group">
                <label>Judul Dokumentasi *</label>
                <input type="text" name="judul" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Kategori</label>
                <select name="kategori" class="form-control">
                    <option value="Fasilitas">Fasilitas</option>
                    <option value="Kegiatan">Kegiatan</option>
                    <option value="Ekstrakurikuler">Ekstrakurikuler</option>
                    <option value="Prestasi">Prestasi</option>
                </select>
            </div>
            <div class="form-group">
                <label>Ikon FontAwesome</label>
                <input type="text" name="ikon" class="form-control" value="fa-camera" placeholder="Contoh: fa-desktop, fa-trophy">
            </div>
            <div class="form-group">
                <label>Warna Latar</label>
                <input type="color" name="warna" class="form-control" value="#1d4ed8" style="height: 44px; padding: 4px;">
            </div>
            <div class="form-group full">
                <label>Deskripsi *</label>
                <textarea name="deskripsi" rows="2" class="form-control" required></textarea>
            </div>
        </div>
        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Tambah ke Galeri</button>
    </form>
</div>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Judul</th>
                <th>Kategori</th>
                <th>Deskripsi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rows as $g): ?>
            <tr>
                <td><strong><?= e($g['judul']) ?></strong></td>
                <td><?= e($g['kategori']) ?></td>
                <td><?= e($g['deskripsi']) ?></td>
                <td>
                    <form method="POST" action="galeri.php" onsubmit="return confirm('Hapus item galeri ini?');">
                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?= (int)$g['id'] ?>">
                        <button type="submit" class="btn btn-danger btn-sm"><i class="fa-solid fa-trash"></i></button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php admin_footer(); ?>
