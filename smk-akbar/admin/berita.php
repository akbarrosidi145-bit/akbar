<?php
require_once __DIR__ . '/includes/layout.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        set_flash('error', 'Token keamanan tidak valid.');
        redirect('berita.php');
    }
    $action = $_POST['action'] ?? '';
    if ($action === 'create') {
        $judul = trim($_POST['judul'] ?? '');
        $kategori = $_POST['kategori'] ?? 'Berita';
        $ringkasan = trim($_POST['ringkasan'] ?? '');
        $konten = trim($_POST['konten'] ?? '');
        $penulis = trim($_POST['penulis'] ?? 'Tim Humas SMK BNB');
        $tanggal = $_POST['tanggal'] ?: date('Y-m-d');
        $warna = $_POST['warna_cover'] ?: '#1d4ed8';

        if ($judul !== '' && $ringkasan !== '' && $konten !== '') {
            $slug = slugify($judul) . '-' . substr((string)time(), -4);
            $stmt = db()->prepare('INSERT INTO berita (judul, slug, kategori, ringkasan, konten, penulis, warna_cover, tanggal) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
            $stmt->execute([$judul, $slug, $kategori, $ringkasan, $konten, $penulis, $warna, $tanggal]);
            set_flash('success', 'Berita baru berhasil diterbitkan.');
        } else {
            set_flash('error', 'Judul, ringkasan, dan konten wajib diisi.');
        }
    } elseif ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            db()->prepare('DELETE FROM berita WHERE id = ?')->execute([$id]);
            set_flash('success', 'Berita berhasil dihapus.');
        }
    }
    redirect('berita.php');
}

admin_header('Kelola Berita & Pengumuman');
$rows = db()->query('SELECT * FROM berita ORDER BY tanggal DESC')->fetchAll();
?>

<div class="form-card" style="margin-bottom: 28px;">
    <h3 style="color: var(--navy-900); margin-bottom: 16px;">Tambah Berita / Pengumuman Baru</h3>
    <form method="POST" action="berita.php">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="action" value="create">
        <div class="form-grid">
            <div class="form-group full">
                <label for="judul">Judul Berita *</label>
                <input type="text" id="judul" name="judul" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="kategori">Kategori</label>
                <select id="kategori" name="kategori" class="form-control">
                    <option value="Berita">Berita</option>
                    <option value="Pengumuman">Pengumuman</option>
                    <option value="Prestasi">Prestasi</option>
                    <option value="Kegiatan">Kegiatan</option>
                </select>
            </div>
            <div class="form-group">
                <label for="tanggal">Tanggal</label>
                <input type="date" id="tanggal" name="tanggal" class="form-control" value="<?= date('Y-m-d') ?>">
            </div>
            <div class="form-group">
                <label for="penulis">Penulis</label>
                <input type="text" id="penulis" name="penulis" class="form-control" value="Tim Humas SMK BNB">
            </div>
            <div class="form-group">
                <label for="warna_cover">Warna Cover</label>
                <input type="color" id="warna_cover" name="warna_cover" class="form-control" value="#1d4ed8" style="height: 44px; padding: 4px;">
            </div>
            <div class="form-group full">
                <label for="ringkasan">Ringkasan Singkat *</label>
                <textarea id="ringkasan" name="ringkasan" rows="2" class="form-control" required></textarea>
            </div>
            <div class="form-group full">
                <label for="konten">Konten Lengkap *</label>
                <textarea id="konten" name="konten" rows="4" class="form-control" required></textarea>
            </div>
        </div>
        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Terbitkan Berita</button>
    </form>
</div>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Judul</th>
                <th>Kategori</th>
                <th>Views</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rows as $r): ?>
            <tr>
                <td><?= e(format_tanggal($r['tanggal'])) ?></td>
                <td><strong><?= e($r['judul']) ?></strong></td>
                <td><?= e($r['kategori']) ?></td>
                <td><?= (int)$r['views'] ?></td>
                <td>
                    <form method="POST" action="berita.php" onsubmit="return confirm('Hapus berita ini?');">
                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                        <button type="submit" class="btn btn-danger btn-sm"><i class="fa-solid fa-trash"></i></button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php admin_footer(); ?>
