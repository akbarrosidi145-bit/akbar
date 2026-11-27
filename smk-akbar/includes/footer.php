    <!-- Footer -->
    <footer class="footer">
        <div class="container footer-grid">
            <div class="footer-col">
                <div class="brand footer-brand">
                    <div class="brand-logo"><i class="fa-solid fa-graduation-cap"></i></div>
                    <div class="brand-text">
                        <span class="brand-name"><?= e($site['nama_sekolah']) ?></span>
                        <span class="brand-sub"><?= e($site['akreditasi']) ?> • Yayasan Bangun Nusa Bangsa</span>
                    </div>
                </div>
                <p class="footer-desc"><?= e($site['tagline']) ?></p>
                <div class="social-links">
                    <a href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a>
                    <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#" aria-label="TikTok"><i class="fa-brands fa-tiktok"></i></a>
                </div>
            </div>

            <div class="footer-col">
                <h4>Navigasi Cepat</h4>
                <ul class="footer-links">
                    <li><a href="index.php">Beranda</a></li>
                    <li><a href="profil.php">Profil &amp; Visi Misi</a></li>
                    <li><a href="berita.php">Berita &amp; Pengumuman</a></li>
                    <li><a href="galeri.php">Galeri Sekolah</a></li>
                    <li><a href="ppdb.php">Pendaftaran PPDB Online</a></li>
                    <li><a href="kontak.php">Hubungi Kami</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>Program Keahlian</h4>
                <ul class="footer-links">
                    <li><a href="jurusan.php#AKL">Akuntansi &amp; Keuangan Lembaga (AKL)</a></li>
                    <li><a href="jurusan.php#TKJ">Teknik Komputer &amp; Jaringan (TKJ)</a></li>
                    <li><a href="jurusan.php#TKRO">Teknik Kendaraan Ringan Otomotif (TKRO)</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>Kontak Sekolah</h4>
                <ul class="footer-contact">
                    <li><i class="fa-solid fa-location-dot"></i> <span><?= e($site['alamat']) ?></span></li>
                    <li><i class="fa-solid fa-phone"></i> <span><?= e($site['telepon']) ?></span></li>
                    <li><i class="fa-solid fa-envelope"></i> <span><?= e($site['email']) ?></span></li>
                    <li><i class="fa-solid fa-clock"></i> <span><?= e($site['jam_operasional']) ?></span></li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="container footer-bottom-inner">
                <p>&copy; <?= date('Y') ?> <?= e($site['nama_sekolah']) ?>. Hak Cipta Dilindungi.</p>
                <p>Portal Sekolah Digital — Native PHP &amp; MySQL</p>
            </div>
        </div>
    </footer>

    <!-- Back to top button -->
    <button id="backToTop" class="back-to-top" aria-label="Kembali ke atas">
        <i class="fa-solid fa-arrow-up"></i>
    </button>

    <script src="assets/js/main.js"></script>
</body>
</html>
