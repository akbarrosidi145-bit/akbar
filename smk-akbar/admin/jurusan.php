<?php
require_once __DIR__ . '/includes/layout.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        set_flash('error', 'Token keamanan tidak valid.');
        redirect('jurusan.php');
    }
    $id = (int)($_POST['id'] ?? 0);
    $nama = trim($_POST['nama'] ?? '');
    $kuota = (int)($_POST['kuota'] ?? 108);
    $deskripsi = trim($_POST['deskripsi_singkat'] ?? '');

    if ($id > 0 && $nama !== '' && $deskripsi !== '') {
        $stmt = db()->prepare('UPDATE jurusan SET nama = ?, kuota = ?, deskripsi_singkat = ? WHERE id = ?');
        $stmt->execute([$nama, $kuota, $deskripsi, $id]);
        set_flash('success', 'Data program keahlian berhasil diperbarui.');
    }
    redirect('jurusan.php');
}

admin_header('Kelola Program Keahlian');
$rows = db()->query('SELECT * FROM jurusan ORDER BY urutan ASC')->fetchAll();
?>

<div class="grid-3">
    <?php foreach ($rows as $j): ?>
    <div class="form-card">
        <span class="jurusan-code"><?= e($j['kode']) ?></span>
        <form method="POST" action="jurusan.php">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="id" value="<?= (int)$j['id'] ?>">
            <div class="form-group">
                <label>Nama Program Keahlian</label>
                <input type="text" name="nama" class="form-control" value="<?= e($j['nama']) ?>" required>
            </div>
            <div class="form-group">
                <label>Kuota Siswa</label>
                <input type="number" name="kuota" class="form-control" value="<?= (int)$j['kuota'] ?>" min="1" required>
            </div>
            <div class="form-group">
                <label>Deskripsi Singkat</label>
                <textarea name="deskripsi_singkat" rows="3" class="form-control" required><?= e($j['deskripsi_singkat']) ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%;">Simpan Perubahan</button>
        </form>
    </div>
    <?php endforeach; ?>
</div>

<?php admin_footer(); ?>
