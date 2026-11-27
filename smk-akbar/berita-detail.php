<?php
require_once __DIR__ . '/includes/helpers.php';

$slug = trim($_GET['slug'] ?? '');
$stmt = db()->prepare('SELECT * FROM berita WHERE slug = ? LIMIT 1');
$stmt->execute([$slug]);
$berita = $stmt->fetch();

if (!$berita) {
    set_flash('error', 'Berita yang Anda cari tidak ditemukan.');
    redirect('berita.php');
}

// Tambah jumlah view
db()->prepare('UPDATE berita SET views = views + 1 WHERE id = ?')->execute([$berita['id']]);
$berita['views']++;

$relatedStmt = db()->prepare('SELECT * FROM berita WHERE id != ? ORDER BY tanggal DESC LIMIT 3');
$relatedStmt->execute([$berita['id']]);
$related = $relatedStmt->fetchAll();

$pageTitle = $berita['judul'];
require_once __DIR__ . '/includes/header.php';
?>

<section class="page-header" style="text-align: left;">
    <div class="container">
        <span class="badge-akreditasi" style="margin-bottom: 12px; display: inline-block;"><?= e($berita['kategori']) ?></span>
        <h1 style="max-width: 820px;"><?= e($berita['judul']) ?></h1>
        <p style="margin: 10px 0 0; color: #cbd5e1;">
            <i class="fa-regular fa-calendar"></i> <?= e(format_tanggal($berita['tanggal'])) ?> &nbsp;•&nbsp;
            <i class="fa-regular fa-user"></i> <?= e($berita['penulis']) ?> &nbsp;•&nbsp;
            <i class="fa-regular fa-eye"></i> <?= (int)$berita['views'] ?> kali dibaca
        </p>
    </div>
</section>

<section class="section">
    <div class="container" style="max-width: 860px;">
        <article class="form-card">
            <div style="font-size: 1.05rem; line-height: 1.85; color: var(--slate-700);">
                <?= nl2br(e($berita['konten'])) ?>
            </div>
            <div style="margin-top: 32px; padding-top: 20px; border-top: 1px solid var(--slate-200); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
                <a href="berita.php" class="btn btn-outline-dark"><i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar Berita</a>
                <a href="ppdb.php" class="btn btn-primary"><i class="fa-solid fa-user-plus"></i> Daftar PPDB Online</a>
            </div>
        </article>

        <?php if ($related): ?>
        <div style="margin-top: 48px;">
            <h3 style="color: var(--navy-900); margin-bottom: 20px;">Berita Terkait Lainnya</h3>
            <div class="grid-3">
                <?php foreach ($related as $r): ?>
                <div class="card">
                    <span class="jurusan-code"><?= e($r['kategori']) ?></span>
                    <h4 style="font-size: 1rem; margin-bottom: 8px; color: var(--navy-900);">
                        <a href="berita-detail.php?slug=<?= e($r['slug']) ?>"><?= e($r['judul']) ?></a>
                    </h4>
                    <div class="news-date"><?= e(format_tanggal($r['tanggal'])) ?></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
