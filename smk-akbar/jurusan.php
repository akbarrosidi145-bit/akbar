<?php
$pageTitle = 'Program Keahlian';
require_once __DIR__ . '/includes/header.php';

$jurusanList = db()->query('SELECT * FROM jurusan ORDER BY urutan ASC')->fetchAll();
?>

<section class="page-header">
    <div class="container">
        <h1>Program Keahlian</h1>
        <p>Tiga jurusan unggulan terakreditasi A yang dirancang untuk mencetak lulusan profesional dan siap kerja.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <!-- Interactive Jurusan Tabs -->
        <div class="filter-pills" style="justify-content: center; margin-bottom: 36px;">
            <?php foreach ($jurusanList as $idx => $j): ?>
            <button class="pill-btn <?= $idx === 0 ? 'active' : '' ?>" data-tab-target="<?= e($j['kode']) ?>">
                <i class="fa-solid <?= e($j['ikon']) ?>"></i> <?= e($j['kode']) ?> — <?= e($j['nama']) ?>
            </button>
            <?php endforeach; ?>
        </div>

        <?php foreach ($jurusanList as $idx => $j):
            $kompetensi = array_filter(explode('|', $j['kompetensi']));
            $prospek = array_filter(explode('|', $j['prospek_karir']));
        ?>
        <div id="<?= e($j['kode']) ?>" class="form-card" data-tab-panel="<?= e($j['kode']) ?>" style="<?= $idx === 0 ? '' : 'display:none;' ?>">
            <div style="display: flex; flex-wrap: wrap; gap: 20px; align-items: center; justify-content: space-between; padding-bottom: 24px; border-bottom: 1px solid var(--slate-200); margin-bottom: 28px;">
                <div style="display: flex; align-items: center; gap: 18px;">
                    <div class="jurusan-icon" style="background: <?= e($j['warna']) ?>; margin-bottom: 0;">
                        <i class="fa-solid <?= e($j['ikon']) ?>"></i>
                    </div>
                    <div>
                        <span class="jurusan-code"><?= e($j['kode']) ?> • Terakreditasi A</span>
                        <h2 style="color: var(--navy-900); font-size: 1.6rem;"><?= e($j['nama']) ?></h2>
                    </div>
                </div>
                <a href="ppdb.php?jurusan=<?= (int)$j['id'] ?>" class="btn btn-primary">
                    <i class="fa-solid fa-user-plus"></i> Daftar Jurusan Ini
                </a>
            </div>

            <p style="font-size: 1.02rem; margin-bottom: 28px; color: var(--slate-700);"><?= e($j['deskripsi_lengkap']) ?></p>

            <div class="grid-2">
                <div style="background: var(--slate-50); padding: 24px; border-radius: var(--radius-md); border: 1px solid var(--slate-200);">
                    <h3 style="color: var(--navy-900); margin-bottom: 14px; font-size: 1.08rem;">
                        <i class="fa-solid fa-book-open" style="color: var(--blue-700); margin-right: 8px;"></i> Materi &amp; Kompetensi Keahlian
                    </h3>
                    <ul style="display: flex; flex-direction: column; gap: 10px;">
                        <?php foreach ($kompetensi as $item): ?>
                        <li><i class="fa-solid fa-check" style="color: var(--emerald-600); margin-right: 8px;"></i> <?= e(trim($item)) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <div style="background: var(--slate-50); padding: 24px; border-radius: var(--radius-md); border: 1px solid var(--slate-200);">
                    <h3 style="color: var(--navy-900); margin-bottom: 14px; font-size: 1.08rem;">
                        <i class="fa-solid fa-briefcase" style="color: var(--amber-500); margin-right: 8px;"></i> Prospek Karier Lulusan
                    </h3>
                    <ul style="display: flex; flex-direction: column; gap: 10px;">
                        <?php foreach ($prospek as $item): ?>
                        <li><i class="fa-solid fa-arrow-trend-up" style="color: var(--blue-700); margin-right: 8px;"></i> <?= e(trim($item)) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <div style="margin-top: 18px; padding-top: 14px; border-top: 1px solid var(--slate-200); font-weight: 700; color: var(--navy-900);">
                        Kuota Penerimaan TA 2026/2027: <?= (int)$j['kuota'] ?> Siswa
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<script>
// Aktifkan tab otomatis jika URL memiliki hash (#AKL, #TKJ, #TKRO)
document.addEventListener('DOMContentLoaded', () => {
    const hash = window.location.hash.replace('#', '');
    if (hash) {
        const targetBtn = document.querySelector(`[data-tab-target="${hash}"]`);
        if (targetBtn) targetBtn.click();
    }
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
