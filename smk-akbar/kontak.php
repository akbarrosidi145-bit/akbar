<?php
$pageTitle = 'Kontak & Lokasi';
require_once __DIR__ . '/includes/helpers.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        set_flash('error', 'Token keamanan tidak valid.');
        redirect('kontak.php');
    }

    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subjek = trim($_POST['subjek'] ?? '');
    $pesan = trim($_POST['pesan'] ?? '');

    if ($nama === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $subjek === '' || $pesan === '') {
        set_flash('error', 'Mohon isi semua kolom dengan format email yang valid.');
    } else {
        $stmt = db()->prepare('INSERT INTO pesan_kontak (nama, email, subjek, pesan) VALUES (?, ?, ?, ?)');
        $stmt->execute([$nama, $email, $subjek, $pesan]);
        set_flash('success', 'Terima kasih! Pesan Anda telah kami terima dan akan segera ditindaklanjuti.');
        redirect('kontak.php');
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <h1>Hubungi <?= e($site['nama_sekolah']) ?></h1>
        <p>Punya pertanyaan seputar PPDB, jurusan, atau kerja sama industri? Kirimkan pesan Anda kepada kami.</p>
    </div>
</section>

<section class="section">
    <div class="container grid-2" style="align-items: start; gap: 32px;">
        <div class="form-card">
            <h2 style="color: var(--navy-900); margin-bottom: 18px;">Kirim Pesan</h2>
            <form method="POST" action="kontak.php">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <div class="form-group">
                    <label for="nama">Nama Lengkap *</label>
                    <input type="text" id="nama" name="nama" class="form-control" required placeholder="Nama Anda">
                </div>
                <div class="form-group">
                    <label for="email">Alamat Email *</label>
                    <input type="email" id="email" name="email" class="form-control" required placeholder="nama@email.com">
                </div>
                <div class="form-group">
                    <label for="subjek">Subjek Pesan *</label>
                    <input type="text" id="subjek" name="subjek" class="form-control" required placeholder="Contoh: Informasi Biaya PPDB">
                </div>
                <div class="form-group">
                    <label for="pesan">Isi Pesan *</label>
                    <textarea id="pesan" name="pesan" rows="4" class="form-control" required placeholder="Tulis pertanyaan atau pesan Anda..."></textarea>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">
                    <i class="fa-solid fa-paper-plane"></i> Kirim Pesan
                </button>
            </form>
        </div>

        <div style="display: flex; flex-direction: column; gap: 20px;">
            <div class="card">
                <h3 style="margin-bottom: 16px;">Informasi Kontak Resmi</h3>
                <ul class="footer-contact" style="color: var(--slate-700);">
                    <li><i class="fa-solid fa-location-dot" style="color: var(--blue-700);"></i> <span><strong>Alamat:</strong><br><?= e($site['alamat']) ?></span></li>
                    <li><i class="fa-solid fa-phone" style="color: var(--blue-700);"></i> <span><strong>Telepon:</strong><br><?= e($site['telepon']) ?></span></li>
                    <li><i class="fa-solid fa-envelope" style="color: var(--blue-700);"></i> <span><strong>Email:</strong><br><?= e($site['email']) ?></span></li>
                    <li><i class="fa-solid fa-clock" style="color: var(--blue-700);"></i> <span><strong>Jam Layanan:</strong><br><?= e($site['jam_operasional']) ?></span></li>
                </ul>
            </div>

            <div class="card" style="padding: 0; overflow: hidden;">
                <iframe
                    title="Peta Lokasi SMK Bangun Nusa Bangsa"
                    src="https://maps.google.com/maps?q=SMK%20Bangun%20Nusa%20Bangsa%20Cibinong%20Bogor&t=&z=15&ie=UTF8&iwloc=&output=embed"
                    width="100%" height="260" style="border:0; display:block;" loading="lazy"></iframe>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
