<?php
$pageTitle = 'Galeri Sekolah';
require_once __DIR__ . '/includes/header.php';

$galeriList = db()->query('SELECT * FROM galeri ORDER BY id DESC')->fetchAll();
?>

<section class="page-header">
    <div class="container">
        <h1>Galeri Fasilitas &amp; Kegiatan</h1>
        <p>Dokumentasi lingkungan belajar, fasilitas praktik industri, ekstrakurikuler, dan prestasi siswa SMK BNB.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="filter-bar">
            <div class="filter-pills">
                <button class="pill-btn active" data-filter-btn="all">Semua</button>
                <button class="pill-btn" data-filter-btn="Fasilitas">Fasilitas</button>
                <button class="pill-btn" data-filter-btn="Kegiatan">Kegiatan</button>
                <button class="pill-btn" data-filter-btn="Ekstrakurikuler">Ekstrakurikuler</button>
                <button class="pill-btn" data-filter-btn="Prestasi">Prestasi</button>
            </div>
        </div>

        <div class="grid-3">
            <?php foreach ($galeriList as $g): ?>
            <div class="card gallery-card"
                 data-filter-item
                 data-gallery-item
                 data-category="<?= e($g['kategori']) ?>"
                 data-title="<?= e($g['judul']) ?>"
                 data-desc="<?= e($g['deskripsi']) ?>"
                 data-icon="<?= e($g['ikon']) ?>"
                 data-color="<?= e($g['warna']) ?>">
                <div class="gallery-thumb" style="background: linear-gradient(135deg, <?= e($g['warna']) ?>, #0f172a);">
                    <i class="fa-solid <?= e($g['ikon']) ?>"></i>
                    <div class="gallery-overlay"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
                </div>
                <div style="padding: 20px;">
                    <span class="jurusan-code"><?= e($g['kategori']) ?></span>
                    <h3 style="font-size: 1.05rem; margin-bottom: 6px;"><?= e($g['judul']) ?></h3>
                    <p style="margin-bottom: 0; font-size: 0.88rem;"><?= e($g['deskripsi']) ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Lightbox Modal -->
<div class="modal-backdrop" id="galleryModal" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
    <div class="modal-box">
        <div id="modalBanner" style="height: 220px; display: grid; place-items: center; color: #fff; font-size: 4rem;">
            <i id="modalIcon" class="fa-solid fa-image"></i>
        </div>
        <div style="padding: 24px;">
            <span id="modalCat" class="jurusan-code"></span>
            <h3 id="modalTitle" style="color: var(--navy-900); margin-bottom: 10px;"></h3>
            <p id="modalDesc" style="color: var(--slate-600); margin-bottom: 20px;"></p>
            <button type="button" id="modalClose" class="btn btn-primary" style="width: 100%;">Tutup Pratinjau</button>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
