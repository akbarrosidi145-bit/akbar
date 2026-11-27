<?php
$pageTitle = 'Profil Sekolah';
require_once __DIR__ . '/includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <h1>Profil <?= e($site['nama_sekolah']) ?></h1>
        <p>Mengenal lebih dekat sejarah, visi, misi, fasilitas, dan mitra industri sekolah kejuruan unggulan di Cibinong, Bogor.</p>
    </div>
</section>

<section class="section">
    <div class="container grid-2" style="align-items: start;">
        <div class="card" data-reveal>
            <span class="section-badge">Visi Sekolah</span>
            <h3>Visi <?= e($site['singkatan']) ?></h3>
            <p style="font-size: 1rem; color: var(--slate-700); margin-bottom: 0;"><?= e($site['visi']) ?></p>
        </div>

        <div class="card" data-reveal>
            <span class="section-badge">Misi Sekolah</span>
            <h3>Misi Utama Kami</h3>
            <ul style="display: flex; flex-direction: column; gap: 10px; font-size: 0.94rem;">
                <li><i class="fa-solid fa-circle-check" style="color: var(--blue-600); margin-right: 8px;"></i> Mendidik peserta didik menjadi warga negara yang taat terhadap 4 pilar kebangsaan: Pancasila, UUD 1945, Bhinneka Tunggal Ika, dan NKRI.</li>
                <li><i class="fa-solid fa-circle-check" style="color: var(--blue-600); margin-right: 8px;"></i> Menyelenggarakan pembelajaran efektif dan efisien dengan keseimbangan <em>hard skills</em> dan <em>soft skills</em>.</li>
                <li><i class="fa-solid fa-circle-check" style="color: var(--blue-600); margin-right: 8px;"></i> Membekali peserta didik dengan penguasaan teknologi terkini serta bahasa asing (Inggris, Jepang, Mandarin) untuk daya saing global.</li>
            </ul>
        </div>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <div class="section-header" data-reveal>
            <span class="section-badge">Identitas &amp; Fasilitas</span>
            <h2>Sarana Prasarana Modern</h2>
            <p>Menunjang kegiatan belajar mengajar berbasis praktik nyata sesuai standar industri.</p>
        </div>

        <div class="grid-3">
            <div class="card" data-reveal>
                <div class="jurusan-icon" style="background: var(--blue-700);"><i class="fa-solid fa-computer"></i></div>
                <h3>Lab Komputer &amp; Jaringan</h3>
                <p>Dilengkapi komputer spesifikasi modern, router MikroTik, switch manageable, serta koneksi fiber optik berkecepatan tinggi.</p>
            </div>
            <div class="card" data-reveal>
                <div class="jurusan-icon" style="background: var(--amber-500);"><i class="fa-solid fa-gears"></i></div>
                <h3>Bengkel Praktik Otomotif</h3>
                <p>Workshop otomotif luas dengan unit mesin injeksi EFI, alat diagnosa OBD scanner, dan peralatan bengkel berstandar K3.</p>
            </div>
            <div class="card" data-reveal>
                <div class="jurusan-icon" style="background: var(--emerald-600);"><i class="fa-solid fa-tv"></i></div>
                <h3>Kelas Smart TV &amp; Proyektor</h3>
                <p>Setiap ruang kelas dilengkapi media pembelajaran TIK interaktif untuk mendukung presentasi dan literasi digital siswa.</p>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-header" data-reveal>
            <span class="section-badge">Mitra Industri (DUDI)</span>
            <h2>Sinergi Penempatan Kerja &amp; PKL</h2>
            <p>Kami menjalin kemitraan aktif dengan berbagai perusahaan nasional dan multinasional.</p>
        </div>
        <div class="bento-grid">
            <div class="bento-card" data-reveal>
                <i class="fa-solid fa-building"></i>
                <h4>PT Aneka Tambang (Antam) Tbk</h4>
                <p>Mitra program praktik kerja industri dan pengenalan standar keselamatan kerja korporasi.</p>
            </div>
            <div class="bento-card" data-reveal>
                <i class="fa-solid fa-helmet-safety"></i>
                <h4>PT Freeport Indonesia</h4>
                <p>Dukungan wawasan industri berskala internasional dan standar kompetensi teknik.</p>
            </div>
            <div class="bento-card" data-reveal>
                <i class="fa-solid fa-microchip"></i>
                <h4>Lincoln Jaya Teknologi</h4>
                <p>Kolaborasi bidang teknologi informasi, jaringan komputer, dan pengembangan kompetensi TKJ.</p>
            </div>
            <div class="bento-card" data-reveal>
                <i class="fa-solid fa-car"></i>
                <h4>Kawasan Industri Sentul &amp; Bogor</h4>
                <p>Penyaluran lulusan melalui Bursa Kerja Khusus (BKK) ke puluhan perusahaan manufaktur &amp; otomotif.</p>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
