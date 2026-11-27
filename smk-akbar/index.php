<?php
$pageTitle = 'Beranda';
require_once __DIR__ . '/includes/header.php';

$jurusanList = db()->query('SELECT * FROM jurusan ORDER BY urutan ASC')->fetchAll();
$beritaList = db()->query('SELECT * FROM berita ORDER BY tanggal DESC LIMIT 3')->fetchAll();
$galeriList = db()->query('SELECT * FROM galeri ORDER BY id DESC LIMIT 3')->fetchAll();
?>

<!-- Hero Section -->
<section class="hero">
    <div class="container hero-grid">
        <div>
            <div class="hero-pill">
                <i class="fa-solid fa-star"></i> <?= e($site['akreditasi']) ?> • PPDB 2026/2027 Dibuka
            </div>
            <h1>Wujudkan Masa Depan Cemerlang Bersama <span><?= e($site['singkatan']) ?></span></h1>
            <p><?= e($site['tagline']) ?>. Kurikulum berbasis industri (DUDI), fasilitas praktik modern, dan sertifikasi kompetensi nasional.</p>
            <div class="hero-actions">
                <a href="ppdb.php" class="btn btn-amber">
                    <i class="fa-solid fa-user-plus"></i> Daftar PPDB Online
                </a>
                <a href="jurusan.php" class="btn btn-outline">
                    <i class="fa-solid fa-compass"></i> Jelajahi Jurusan
                </a>
            </div>
            <div class="hero-trust">
                <span><i class="fa-solid fa-circle-check"></i> Lulusan Siap Kerja &amp; Kuliah</span>
                <span><i class="fa-solid fa-circle-check"></i> Mitra Industri Nasional</span>
                <span><i class="fa-solid fa-circle-check"></i> Smart Classroom</span>
            </div>
        </div>

        <div class="hero-card">
            <div class="hero-card-header">
                <h3>Program Keahlian Unggulan</h3>
                <span class="status-dot">Pendaftaran Aktif</span>
            </div>
            <div class="quick-jurusan-list">
                <?php foreach ($jurusanList as $j): ?>
                <a href="jurusan.php#<?= e($j['kode']) ?>" class="quick-jurusan-item">
                    <div class="qj-icon" style="background: <?= e($j['warna']) ?>;">
                        <i class="fa-solid <?= e($j['ikon']) ?>"></i>
                    </div>
                    <div class="qj-info">
                        <strong><?= e($j['nama']) ?> (<?= e($j['kode']) ?>)</strong>
                        <span>Kuota <?= (int)$j['kuota'] ?> Siswa • Klik untuk detail</span>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- Floating Statistics Strip -->
<div class="container stats-wrapper">
    <div class="stats-grid" data-reveal>
        <div class="stat-item">
            <div class="stat-icon"><i class="fa-solid fa-user-graduate"></i></div>
            <div>
                <div class="stat-number" data-count="<?= (int)$site['stat_siswa'] ?>" data-suffix="+">0</div>
                <div class="stat-label">Peserta Didik Aktif</div>
            </div>
        </div>
        <div class="stat-item">
            <div class="stat-icon"><i class="fa-solid fa-chalkboard-user"></i></div>
            <div>
                <div class="stat-number" data-count="<?= (int)$site['stat_guru'] ?>" data-suffix="+">0</div>
                <div class="stat-label">Tenaga Pendidik</div>
            </div>
        </div>
        <div class="stat-item">
            <div class="stat-icon"><i class="fa-solid fa-handshake"></i></div>
            <div>
                <div class="stat-number" data-count="<?= (int)$site['stat_mitra'] ?>" data-suffix="+">0</div>
                <div class="stat-label">Mitra Industri (DUDI)</div>
            </div>
        </div>
        <div class="stat-item">
            <div class="stat-icon"><i class="fa-solid fa-award"></i></div>
            <div>
                <div class="stat-number" data-count="<?= (int)$site['stat_kelulusan'] ?>" data-suffix="%">0</div>
                <div class="stat-label">Serapan Kerja &amp; Kuliah</div>
            </div>
        </div>
    </div>
</div>

<!-- Sambutan Kepala Sekolah -->
<section class="section">
    <div class="container sambutan-grid">
        <div class="kepsek-card" data-reveal>
            <div class="kepsek-avatar">
                <i class="fa-solid fa-user-tie"></i>
            </div>
            <h3><?= e($site['kepala_sekolah']) ?></h3>
            <span>Kepala <?= e($site['nama_sekolah']) ?></span>
        </div>
        <div class="sambutan-content" data-reveal>
            <span class="section-badge">Sambutan Pimpinan</span>
            <h2>Membangun Generasi Vokasi yang Kompeten &amp; Berintegritas</h2>
            <blockquote>"<?= e($site['sambutan_kepsek']) ?>"</blockquote>
            <a href="profil.php" class="btn btn-outline-dark">
                Selengkapnya Tentang Sekolah <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

<!-- Program Keahlian -->
<section class="section section-alt">
    <div class="container">
        <div class="section-header" data-reveal>
            <span class="section-badge">Kompetensi Keahlian</span>
            <h2>Pilih Jurusan Sesuai Minat &amp; Bakatmu</h2>
            <p>Setiap program keahlian dirancang selaras dengan standar Dunia Usaha dan Dunia Industri (DUDI) untuk memastikan lulusan siap bersaing.</p>
        </div>

        <div class="grid-3">
            <?php foreach ($jurusanList as $j): ?>
            <div class="card" data-reveal>
                <div class="jurusan-icon" style="background: <?= e($j['warna']) ?>;">
                    <i class="fa-solid <?= e($j['ikon']) ?>"></i>
                </div>
                <span class="jurusan-code"><?= e($j['kode']) ?></span>
                <h3><?= e($j['nama']) ?></h3>
                <p><?= e($j['deskripsi_singkat']) ?></p>
                <div class="card-meta">
                    <span style="color: var(--slate-600);"><i class="fa-solid fa-users"></i> Kuota <?= (int)$j['kuota'] ?></span>
                    <a href="jurusan.php#<?= e($j['kode']) ?>" class="link-arrow">Detail <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Bento Grid Keunggulan -->
<section class="section">
    <div class="container">
        <div class="section-header" data-reveal>
            <span class="section-badge">Keunggulan Sekolah</span>
            <h2>Mengapa Memilih <?= e($site['nama_sekolah']) ?>?</h2>
            <p>Lingkungan belajar modern yang memadukan penguasaan teknologi, kedisiplinan karakter, dan penyaluran karier.</p>
        </div>

        <div class="bento-grid">
            <div class="bento-card" data-reveal>
                <i class="fa-solid fa-laptop-code"></i>
                <h4>Smart Campus &amp; TIK</h4>
                <p>Ruang kelas dilengkapi Smart TV/Proyektor, laboratorium komputer ber-AC, dan akses internet fiber optik.</p>
            </div>
            <div class="bento-card" data-reveal>
                <i class="fa-solid fa-industry"></i>
                <h4>Link &amp; Match Industri</h4>
                <p>Kerja sama PKL dan rekrutmen dengan perusahaan besar seperti PT Antam Tbk, PT Freeport, dan industri Jabodetabek.</p>
            </div>
            <div class="bento-card" data-reveal>
                <i class="fa-solid fa-certificate"></i>
                <h4>Sertifikasi BNSP</h4>
                <p>Lulusan dibekali sertifikat uji kompetensi keahlian berstandar nasional agar unggul di dunia kerja.</p>
            </div>
            <div class="bento-card" data-reveal>
                <i class="fa-solid fa-people-group"></i>
                <h4>Ekstrakurikuler Aktif</h4>
                <p>Wadah pengembangan soft skills melalui Pramuka, Paskibra, Futsal, Hadroh, English &amp; Japanese Club.</p>
            </div>
        </div>
    </div>
</section>

<!-- Berita & Pengumuman Terbaru -->
<section class="section section-alt">
    <div class="container">
        <div class="section-header" data-reveal>
            <span class="section-badge">Kabar Sekolah</span>
            <h2>Berita &amp; Pengumuman Terbaru</h2>
            <p>Ikuti informasi kegiatan akademik, prestasi siswa, dan agenda penting <?= e($site['nama_sekolah']) ?>.</p>
        </div>

        <div class="grid-3">
            <?php foreach ($beritaList as $b): ?>
            <article class="card news-card" data-reveal>
                <div class="news-cover" style="background: linear-gradient(135deg, <?= e($b['warna_cover']) ?>, #0f172a);">
                    <span class="news-cat"><?= e($b['kategori']) ?></span>
                    <div style="font-size: 0.85rem; opacity: 0.9;">
                        <i class="fa-regular fa-eye"></i> <?= (int)$b['views'] ?> dibaca
                    </div>
                </div>
                <div class="news-body">
                    <div class="news-date"><i class="fa-regular fa-calendar"></i> <?= e(format_tanggal($b['tanggal'])) ?></div>
                    <h3><a href="berita-detail.php?slug=<?= e($b['slug']) ?>"><?= e($b['judul']) ?></a></h3>
                    <p><?= e($b['ringkasan']) ?></p>
                    <a href="berita-detail.php?slug=<?= e($b['slug']) ?>" class="link-arrow">Baca Selengkapnya <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </article>
            <?php endforeach; ?>
        </div>

        <div style="text-align: center; margin-top: 36px;">
            <a href="berita.php" class="btn btn-outline-dark">Lihat Semua Berita</a>
        </div>
    </div>
</section>

<!-- CTA PPDB Banner -->
<section class="section">
    <div class="container">
        <div class="cta-banner" data-reveal>
            <div>
                <h2>Siap Bergabung di <?= e($site['nama_sekolah']) ?>?</h2>
                <p>Pendaftaran Peserta Didik Baru (PPDB) Tahun Ajaran 2026/2027 dibuka secara online. Dapatkan nomor pendaftaran Anda dalam hitungan menit!</p>
            </div>
            <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                <a href="ppdb.php" class="btn btn-amber"><i class="fa-solid fa-pen-to-square"></i> Daftar Sekarang</a>
                <a href="ppdb.php#cek-status" class="btn btn-outline"><i class="fa-solid fa-magnifying-glass"></i> Cek Status</a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
