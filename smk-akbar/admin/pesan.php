<?php
require_once __DIR__ . '/includes/layout.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        set_flash('error', 'Token keamanan tidak valid.');
        redirect('pesan.php');
    }
    $action = $_POST['action'] ?? '';
    $id = (int)($_POST['id'] ?? 0);
    if ($action === 'mark_read' && $id > 0) {
        db()->prepare("UPDATE pesan_kontak SET status = 'Sudah Dibaca' WHERE id = ?")->execute([$id]);
        set_flash('success', 'Pesan ditandai sudah dibaca.');
    } elseif ($action === 'delete' && $id > 0) {
        db()->prepare('DELETE FROM pesan_kontak WHERE id = ?')->execute([$id]);
        set_flash('success', 'Pesan berhasil dihapus.');
    }
    redirect('pesan.php');
}

admin_header('Pesan Kontak Masuk');
$rows = db()->query('SELECT * FROM pesan_kontak ORDER BY created_at DESC')->fetchAll();
?>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Pengirim</th>
                <th>Subjek &amp; Pesan</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!$rows): ?>
            <tr><td colspan="4" style="text-align: center; color: var(--slate-400);">Belum ada pesan kontak masuk.</td></tr>
            <?php endif; ?>
            <?php foreach ($rows as $m): ?>
            <tr>
                <td>
                    <strong><?= e($m['nama']) ?></strong><br>
                    <small style="color: var(--slate-600);"><?= e($m['email']) ?></small>
                </td>
                <td>
                    <strong><?= e($m['subjek']) ?></strong><br>
                    <span style="font-size: 0.86rem; color: var(--slate-600);"><?= e($m['pesan']) ?></span>
                </td>
                <td><?= e($m['status']) ?></td>
                <td style="display: flex; gap: 6px;">
                    <?php if ($m['status'] === 'Belum Dibaca'): ?>
                    <form method="POST" action="pesan.php">
                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                        <input type="hidden" name="action" value="mark_read">
                        <input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
                        <button type="submit" class="btn btn-primary btn-sm" title="Tandai Dibaca"><i class="fa-solid fa-check"></i></button>
                    </form>
                    <?php endif; ?>
                    <form method="POST" action="pesan.php" onsubmit="return confirm('Hapus pesan ini?');">
                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
                        <button type="submit" class="btn btn-danger btn-sm"><i class="fa-solid fa-trash"></i></button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php admin_footer(); ?>
