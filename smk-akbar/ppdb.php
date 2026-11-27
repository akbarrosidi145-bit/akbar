<?php
$pageTitle = 'PPDB Online';
require_once __DIR__ . '/includes/helpers.php';

$jurusanList = db()->query('SELECT * FROM jurusan ORDER BY urutan ASC')->fetchAll();
$selectedJurusan = (int)($_GET['jurusan'] ?? 0);
$registeredCode = null;
$statusResult = null;
$statusSearched = false;

// Proses Pendaftaran PPDB Online
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'daftar_ppdb') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        set_flash('error', 'Token keamanan tidak valid. Silakan muat ulang halaman.');
        redirect('ppdb.php');
    }

    $nama = trim($_POST['nama_lengkap'] ?? '');
    $nisn = trim($_POST['nisn'] ?? '');
    $jk = $_POST['jenis_kelamin'] ?? '';
    $asal = trim($_POST['asal_sekolah'] ?? '');
    $jurusanId = (int)($_POST['jurusan_id'] ?? 0);
    $jalur = $_POST['jalur_pendaftaran'] ?? 'Reguler';
    $noHp = trim($_POST['no_hp'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');

    if ($nama === '' || $nisn === '' || !in_array($jk, ['Laki-laki', 'Perempuan'], true) || $asal === '' || $jurusanId <= 0 || $noHp === '' || $alamat === '') {
        set_flash('error', 'Mohon lengkapi semua kolom wajib pada formulir pendaftaran.');
    } else {
        // Generate kode pendaftaran unik: PPDB-2026-XXXX
        $lastId = (int)db()->query('SELECT COALESCE(MAX(id), 0) + 1 FROM ppdb_pendaftar')->fetchColumn();
        $kode = sprintf('PPDB-%s-%04d', date('Y'), $lastId);

        $stmt = db()->prepare('INSERT INTO ppdb_pendaftar (kode_pendaftaran, nama_lengkap, nisn, jenis_kelamin, asal_sekolah, jurusan_id, jalur_pendaftaran, no_hp, email, alamat) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([$kode, $nama, $nisn, $jk, $asal, $jurusanId, $jalur, $noHp, $email ?: null, $alamat]);
        $registeredCode = $kode;
    }
}

// Proses Cek Status Pendaftaran
if (isset($_GET['cek_kode']) && trim($_GET['cek_kode']) !== '') {
    $statusSearched = true;
    $q = trim($_GET['cek_kode']);
    $stmt = db()->prepare('SELECT p.*, j.nama AS nama_jurusan, j.kode AS kode_jurusan FROM ppdb_pendaftar p JOIN jurusan j ON j.id = p.jurusan_id WHERE p.kode_pendaftaran = ? OR p.nisn = ? LIMIT 1');
    $stmt->execute([$q, $q]);
    $statusResult = $stmt->fetch();
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <h1>PPDB Online Tahun Ajaran 2026/2027</h1>
        <p>Penerimaan Peserta Didik Baru <?= e($site['nama_sekolah']) ?>. Daftar mudah dari rumah dan pantau status seleksi secara real-time.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php if ($registeredCode): ?>
        <div class="alert alert-success" style="flex-direction: column; align-items: flex-start; gap: 8px;">
            <div style="font-size: 1.08rem;"><i class="fa-solid fa-circle-check"></i> <strong>Pendaftaran Berhasil Disimpan!</strong></div>
            <p style="margin: 0; font-weight: 500;">Simpan Kode Pendaftaran Anda untuk mengecek status verifikasi: <strong style="font-size: 1.15rem; background: #fff; padding: 3px 10px; border-radius: 6px; border: 1px solid #10b981;"><?= e($registeredCode) ?></strong></p>
        </div>
        <?php endif; ?>

        <div class="grid-2" style="align-items: start; gap: 32px;">
            <!-- Formulir Pendaftaran -->
            <div class="form-card">
                <span class="section-badge">Langkah 1</span>
                <h2 style="color: var(--navy-900); margin-bottom: 6px;">Formulir Pendaftaran Siswa Baru</h2>
                <p style="color: var(--slate-600); font-size: 0.92rem; margin-bottom: 24px;">Isi data calon peserta didik dengan benar sesuai ijazah/kartu keluarga.</p>

                <form method="POST" action="ppdb.php">
                    <input type="hidden" name="action" value="daftar_ppdb">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

                    <div class="form-grid">
                        <div class="form-group full">
                            <label for="nama_lengkap">Nama Lengkap *</label>
                            <input type="text" id="nama_lengkap" name="nama_lengkap" class="form-control" required placeholder="Sesuai akta kelahiran / ijazah">
                        </div>

                        <div class="form-group">
                            <label for="nisn">NISN *</label>
                            <input type="text" id="nisn" name="nisn" class="form-control" required maxlength="20" placeholder="Contoh: 0098123456">
                        </div>

                        <div class="form-group">
                            <label for="jenis_kelamin">Jenis Kelamin *</label>
                            <select id="jenis_kelamin" name="jenis_kelamin" class="form-control" required>
                                <option value="">-- Pilih --</option>
                                <option value="Laki-laki">Laki-laki</option>
                                <option value="Perempuan">Perempuan</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="asal_sekolah">Asal Sekolah (SMP/MTs) *</label>
                            <input type="text" id="asal_sekolah" name="asal_sekolah" class="form-control" required placeholder="Contoh: SMPN 1 Cibinong">
                        </div>

                        <div class="form-group">
                            <label for="jurusan_id">Pilihan Program Keahlian *</label>
                            <select id="jurusan_id" name="jurusan_id" class="form-control" required>
                                <option value="">-- Pilih Jurusan --</option>
                                <?php foreach ($jurusanList as $j): ?>
                                <option value="<?= (int)$j['id'] ?>" <?= $selectedJurusan === (int)$j['id'] ? 'selected' : '' ?>>
                                    <?= e($j['kode']) ?> — <?= e($j['nama']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="jalur_pendaftaran">Jalur Pendaftaran *</label>
                            <select id="jalur_pendaftaran" name="jalur_pendaftaran" class="form-control" required>
                                <option value="Reguler">Reguler</option>
                                <option value="Prestasi">Prestasi (Akademik / Non-Akademik)</option>
                                <option value="Beasiswa Yayasan">Beasiswa Yayasan</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="no_hp">No. WhatsApp / HP Aktif *</label>
                            <input type="tel" id="no_hp" name="no_hp" class="form-control" required placeholder="08xxxxxxxxxx">
                        </div>

                        <div class="form-group full">
                            <label for="email">Email (Opsional)</label>
                            <input type="email" id="email" name="email" class="form-control" placeholder="email@contoh.com">
                        </div>

                        <div class="form-group full">
                            <label for="alamat">Alamat Lengkap *</label>
                            <textarea id="alamat" name="alamat" rows="3" class="form-control" required placeholder="Nama jalan, RT/RW, Kelurahan, Kecamatan, Kabupaten/Kota"></textarea>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width: 100%; padding: 14px;">
                        <i class="fa-solid fa-paper-plane"></i> Kirim Pendaftaran PPDB
                    </button>
                </form>
            </div>

            <!-- Cek Status Pendaftaran & Alur -->
            <div style="display: flex; flex-direction: column; gap: 24px;">
                <div class="form-card" id="cek-status">
                    <span class="section-badge">Tracking Real-Time</span>
                    <h2 style="color: var(--navy-900); margin-bottom: 6px;">Cek Status Pendaftaran</h2>
                    <p style="color: var(--slate-600); font-size: 0.92rem; margin-bottom: 18px;">Masukkan <strong>Kode Pendaftaran</strong> (misal: <code>PPDB-2026-0001</code>) atau <strong>NISN</strong> Anda.</p>

                    <form method="GET" action="ppdb.php#cek-status" style="display: flex; gap: 10px; margin-bottom: 18px;">
                        <input type="text" name="cek_kode" class="form-control" value="<?= e($_GET['cek_kode'] ?? '') ?>" placeholder="Kode Pendaftaran atau NISN..." required>
                        <button type="submit" class="btn btn-amber"><i class="fa-solid fa-magnifying-glass"></i> Cek</button>
                    </form>

                    <?php if ($statusSearched): ?>
                        <?php if ($statusResult):
                            $statusClass = match($statusResult['status']) {
                                'Diterima' => 'status-diterima',
                                'Terverifikasi' => 'status-terverifikasi',
                                'Ditolak' => 'status-ditolak',
                                default => 'status-menunggu',
                            };
                        ?>
                        <div style="background: var(--slate-50); border: 1px solid var(--slate-200); border-radius: var(--radius-md); padding: 18px;">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                                <strong style="color: var(--navy-900);"><?= e($statusResult['kode_pendaftaran']) ?></strong>
                                <span class="status-badge <?= $statusClass ?>"><?= e($statusResult['status']) ?></span>
                            </div>
                            <p style="margin: 4px 0; font-size: 0.92rem;"><strong>Nama:</strong> <?= e($statusResult['nama_lengkap']) ?></p>
                            <p style="margin: 4px 0; font-size: 0.92rem;"><strong>Asal Sekolah:</strong> <?= e($statusResult['asal_sekolah']) ?></p>
                            <p style="margin: 4px 0; font-size: 0.92rem;"><strong>Jurusan Pilihan:</strong> <?= e($statusResult['kode_jurusan']) ?> — <?= e($statusResult['nama_jurusan']) ?></p>
                            <p style="margin: 4px 0; font-size: 0.92rem;"><strong>Jalur:</strong> <?= e($statusResult['jalur_pendaftaran']) ?></p>
                            <?php if (!empty($statusResult['catatan_admin'])): ?>
                            <p style="margin: 8px 0 0; font-size: 0.88rem; color: var(--blue-700);"><strong>Catatan Panitia:</strong> <?= e($statusResult['catatan_admin']) ?></p>
                            <?php endif; ?>
                        </div>
                        <?php else: ?>
                        <div class="alert alert-error" style="margin-bottom: 0;">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <span>Data pendaftar dengan kode/NISN tersebut tidak ditemukan.</span>
                        </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>

                <div class="card">
                    <h3 style="margin-bottom: 14px;"><i class="fa-solid fa-list-check" style="color: var(--blue-700); margin-right: 8px;"></i> Alur Pendaftaran PPDB</h3>
                    <ol style="padding-left: 20px; display: flex; flex-direction: column; gap: 10px; font-size: 0.92rem; color: var(--slate-600);">
                        <li>Isi formulir pendaftaran online di samping dan simpan <strong>Kode Pendaftaran</strong>.</li>
                        <li>Panitia PPDB akan memverifikasi data dan menghubungi via WhatsApp.</li>
                        <li>Lakukan verifikasi berkas fisik (Fotokopi KK, Akta, Rapor/SKL) di sekretariat sekolah.</li>
                        <li>Pantau hasil kelulusan secara berkala melalui fitur <strong>Cek Status Pendaftaran</strong>.</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
