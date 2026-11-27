<?php
require_once __DIR__ . '/includes/layout.php';
admin_header('Dashboard');

$totalPpdb = (int)db()->query('SELECT COUNT(*) FROM ppdb_pendaftar')->fetchColumn();
$menungguPpdb = (int)db()->query("SELECT COUNT(*) FROM ppdb_pendaftar WHERE status = 'Menunggu Verifikasi'")->fetchColumn();
$totalBerita = (int)db()->query('SELECT COUNT(*) FROM berita')->fetchColumn();
$pesanBaru = (int)db()->query("SELECT COUNT(*) FROM pesan_kontak WHERE status = 'Belum Dibaca'")->fetchColumn();

$recentPpdb = db()->query('SELECT p.*, j.kode AS kode_jurusan FROM ppdb_pendaftar p JOIN jurusan j ON j.id = p.jurusan_id ORDER BY p.created_at DESC LIMIT 5')->fetchAll();
?>

<div class="bento-grid" style="margin-bottom: 28px;">
    <div class="card">
        <div style="color: var(--slate-600); font-size: 0.85rem; font-weight: 600;">Total Pendaftar PPDB</div>
        <div style="font-size: 2rem; font-weight: 800; color: var(--navy-900);"><?= $totalPpdb ?></div>
    </div>
    <div class="card">
        <div style="color: var(--slate-600); font-size: 0.85rem; font-weight: 600;">Menunggu Verifikasi</div>
        <div style="font-size: 2rem; font-weight: 800; color: var(--amber-500);"><?= $menungguPpdb ?></div>
    </div>
    <div class="card">
        <div style="color: var(--slate-600); font-size: 0.85rem; font-weight: 600;">Artikel &amp; Berita</div>
        <div style="font-size: 2rem; font-weight: 800; color: var(--blue-700);"><?= $totalBerita ?></div>
    </div>
    <div class="card">
        <div style="color: var(--slate-600); font-size: 0.85rem; font-weight: 600;">Pesan Belum Dibaca</div>
        <div style="font-size: 2rem; font-weight: 800; color: var(--rose-600);"><?= $pesanBaru ?></div>
    </div>
</div>

<div class="table-wrap">
    <div style="padding: 18px 20px; border-bottom: 1px solid var(--slate-200); display: flex; justify-content: space-between; align-items: center;">
        <h3 style="color: var(--navy-900); font-size: 1.05rem;">Pendaftar PPDB Terbaru</h3>
        <a href="ppdb.php" class="btn btn-primary btn-sm">Kelola Semua PPDB</a>
    </div>
    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama Lengkap</th>
                <th>Asal Sekolah</th>
                <th>Jurusan</th>
                <th>Jalur</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($recentPpdb as $row): ?>
            <tr>
                <td><strong><?= e($row['kode_pendaftaran']) ?></strong></td>
                <td><?= e($row['nama_lengkap']) ?></td>
                <td><?= e($row['asal_sekolah']) ?></td>
                <td><?= e($row['kode_jurusan']) ?></td>
                <td><?= e($row['jalur_pendaftaran']) ?></td>
                <td><?= e($row['status']) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php admin_footer(); ?>
