<?php
$pageTitle = 'Berita & Pengumuman';
require_once __DIR__ . '/includes/header.php';

$beritaList = db()->query('SELECT * FROM berita ORDER BY tanggal DESC')->fetchAll();
?>

<section class="page-header">
    <div class="container">
        <h1>Berita &amp; Pengumuman</h1>
        <p>Informasi resmi seputar kegiatan akademik, prestasi siswa, dan agenda SMK Bangun Nusa Bangsa.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="filter-bar">
            <div class="filter-pills">
                <button class="pill-btn active" data-filter-btn="all">Semua</button>
                <button class="pill-btn" data-filter-btn="Pengumuman">Pengumuman</button>
                <button class="pill-btn" data-filter-btn="Berita">Berita</button>
                <button class="pill-btn" data-filter-btn="Prestasi">Prestasi</button>
                <button class="pill-btn" data-filter-btn="Kegiatan">Kegiatan</button>
            </div>
            <div style="min-width: 260px;">
                <input type="search" id="liveSearch" class="form-control" placeholder="Cari berita atau pengumuman...">
            </div>
        </div>

        <div class="grid-3">
            <?php foreach ($beritaList as $b): ?>
            <article class="card news-card" data-filter-item data-category="<?= e($b['kategori']) ?>" data-search="<?= e($b['judul'] . ' ' . $b['ringkasan']) ?>">
                <div class="news-cover" style="background: linear-gradient(135deg, <?= e($b['warna_cover']) ?>, #0f172a);">
                    <span class="news-cat"><?= e($b['kategori']) ?></span>
                    <div style="font-size: 0.85rem; opacity: 0.9;">
                        <i class="fa-regular fa-eye"></i> <?= (int)$b['views'] ?> dibaca
                    </div>
                </div>
                <div class="news-body">
                    <div class="news-date"><i class="fa-regular fa-calendar"></i> <?= e(format_tanggal($b['tanggal'])) ?> • <?= e($b['penulis']) ?></div>
                    <h3><a href="berita-detail.php?slug=<?= e($b['slug']) ?>"><?= e($b['judul']) ?></a></h3>
                    <p><?= e($b['ringkasan']) ?></p>
                    <a href="berita-detail.php?slug=<?= e($b['slug']) ?>" class="link-arrow">Baca Selengkapnya <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
