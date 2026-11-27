<?php
require_once __DIR__ . '/includes/layout.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        set_flash('error', 'Token keamanan tidak valid.');
        redirect('ppdb.php');
    }
    $action = $_POST['action'] ?? '';
    $id = (int)($_POST['id'] ?? 0);

    if ($action === 'update_status' && $id > 0) {
        $status = $_POST['status'] ?? 'Menunggu Verifikasi';
        $catatan = trim($_POST['catatan_admin'] ?? '');
        $stmt = db()->prepare('UPDATE ppdb_pendaftar SET status = ?, catatan_admin = ? WHERE id = ?');
        $stmt->execute([$status, $catatan ?: null, $id]);
        set_flash('success', 'Status pendaftar PPDB berhasil diperbarui.');
    } elseif ($action === 'delete' && $id > 0) {
        db()->prepare('DELETE FROM ppdb_pendaftar WHERE id = ?')->execute([$id]);
        set_flash('success', 'Data pendaftar berhasil dihapus.');
    }
    redirect('ppdb.php');
}

admin_header('Kelola Data PPDB');

$filterStatus = $_GET['status'] ?? '';
$sql = 'SELECT p.*, j.kode AS kode_jurusan FROM ppdb_pendaftar p JOIN jurusan j ON j.id = p.jurusan_id';
$params = [];
if ($filterStatus !== '') {
    $sql .= ' WHERE p.status = ?';
    $params[] = $filterStatus;
}
$sql .= ' ORDER BY p.created_at DESC';
$stmt = db()->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();
?>

<div class="filter-pills" style="margin-bottom: 20px;">
    <a href="ppdb.php" class="pill-btn <?= $filterStatus === '' ? 'active' : '' ?>">Semua</a>
    <?php foreach (['Menunggu Verifikasi', 'Terverifikasi', 'Diterima', 'Ditolak'] as $st): ?>
    <a href="ppdb.php?status=<?= urlencode($st) ?>" class="pill-btn <?= $filterStatus === $st ? 'active' : '' ?>"><?= e($st) ?></a>
    <?php endforeach; ?>
</div>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Kode &amp; NISN</th>
                <th>Nama &amp; Asal Sekolah</th>
                <th>Jurusan / Jalur</th>
                <th>Kontak</th>
                <th>Status &amp; Catatan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rows as $r): ?>
            <tr>
                <td>
                    <strong><?= e($r['kode_pendaftaran']) ?></strong><br>
                    <small style="color: var(--slate-600);">NISN: <?= e($r['nisn']) ?></small>
                </td>
                <td>
                    <strong><?= e($r['nama_lengkap']) ?></strong> (<?= e($r['jenis_kelamin']) ?>)<br>
                    <small style="color: var(--slate-600);"><?= e($r['asal_sekolah']) ?></small>
                </td>
                <td>
                    <strong><?= e($r['kode_jurusan']) ?></strong><br>
                    <small><?= e($r['jalur_pendaftaran']) ?></small>
                </td>
                <td>
                    <?= e($r['no_hp']) ?><br>
                    <small style="color: var(--slate-600);"><?= e($r['email'] ?: '-') ?></small>
                </td>
                <td>
                    <form method="POST" action="ppdb.php" style="display: flex; flex-direction: column; gap: 6px; min-width: 190px;">
                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                        <input type="hidden" name="action" value="update_status">
                        <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                        <select name="status" class="form-control" style="padding: 6px 8px; font-size: 0.82rem;">
                            <?php foreach (['Menunggu Verifikasi', 'Terverifikasi', 'Diterima', 'Ditolak'] as $opt): ?>
                            <option value="<?= e($opt) ?>" <?= $r['status'] === $opt ? 'selected' : '' ?>><?= e($opt) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <input type="text" name="catatan_admin" class="form-control" style="padding: 6px 8px; font-size: 0.82rem;" value="<?= e($r['catatan_admin']) ?>" placeholder="Catatan panitia...">
                        <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                    </form>
                </td>
                <td>
                    <form method="POST" action="ppdb.php" onsubmit="return confirm('Hapus data pendaftar ini?');">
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
