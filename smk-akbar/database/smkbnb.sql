-- Database: smkbnb_db
CREATE DATABASE IF NOT EXISTS `smkbnb_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `smkbnb_db`;

-- Tabel Admin / Users
CREATE TABLE IF NOT EXISTS `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(50) NOT NULL UNIQUE,
    `nama_lengkap` VARCHAR(100) NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    `role` ENUM('admin', 'operator') DEFAULT 'admin',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Default admin: username = admin, password = admin123
INSERT INTO `users` (`username`, `nama_lengkap`, `password`, `role`) VALUES
('admin', 'Administrator SMK BNB', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin')
ON DUPLICATE KEY UPDATE `username` = `username`;

-- Tabel Pengaturan Sekolah
CREATE TABLE IF NOT EXISTS `pengaturan` (
    `kunci` VARCHAR(60) PRIMARY KEY,
    `nilai` TEXT NOT NULL
) ENGINE=InnoDB;

INSERT INTO `pengaturan` (`kunci`, `nilai`) VALUES
('nama_sekolah', 'SMK Bangun Nusa Bangsa'),
('singkatan', 'SMK BNB'),
('akreditasi', 'Terakreditasi A'),
('alamat', 'Jl. Raya SKB No. 8, RT.06/RW.07, Kel. Karadenan, Kec. Cibinong, Kab. Bogor, Jawa Barat'),
('telepon', '(0251) 7555982'),
('email', 'info@smk-bnb.sch.id'),
('jam_operasional', 'Senin - Jumat: 07.00 - 15.30 WIB | Sabtu: 08.00 - 12.00 WIB'),
('tagline', 'Unggul dalam Vokasi, Berkarakter Integritas, Siap Kerja & Berdaya Saing Global'),
('kepala_sekolah', 'H. Ahmad Fauzi, S.Pd., M.M.'),
('sambutan_kepsek', 'Assalamu\'alaikum Warahmatullahi Wabarakatuh. Selamat datang di portal resmi SMK Bangun Nusa Bangsa Cibinong. Sebagai sekolah kejuruan terakreditasi A di bawah naungan Yayasan Bangun Nusa Bangsa, kami berkomitmen mencetak lulusan yang kompeten di bidang teknologi, bisnis manajemen, dan otomotif dengan keseimbangan hard skills, soft skills, serta karakter mulia untuk menghadapi tantangan Dunia Usaha dan Dunia Industri (DUDI) maupun tingkat global.'),
('visi', 'Membentuk SMK Bangun Nusa Bangsa yang lulusannya memiliki keahlian di bidang otomotif, bisnis manajemen, serta teknik komputer dan informatika yang mampu bersaing secara nasional maupun internasional demi kejayaan Negara Kesatuan Republik Indonesia.'),
('stat_siswa', '1250'),
('stat_guru', '68'),
('stat_mitra', '45'),
('stat_kelulusan', '98')
ON DUPLICATE KEY UPDATE `kunci` = `kunci`;

-- Tabel Program Keahlian / Jurusan
CREATE TABLE IF NOT EXISTS `jurusan` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `kode` VARCHAR(15) NOT NULL UNIQUE,
    `nama` VARCHAR(120) NOT NULL,
    `ikon` VARCHAR(50) NOT NULL DEFAULT 'fa-graduation-cap',
    `warna` VARCHAR(20) NOT NULL DEFAULT '#1d4ed8',
    `deskripsi_singkat` TEXT NOT NULL,
    `deskripsi_lengkap` TEXT NOT NULL,
    `kompetensi` TEXT NOT NULL,
    `prospek_karir` TEXT NOT NULL,
    `kuota` INT NOT NULL DEFAULT 108,
    `urutan` INT NOT NULL DEFAULT 1
) ENGINE=InnoDB;

INSERT INTO `jurusan` (`kode`, `nama`, `ikon`, `warna`, `deskripsi_singkat`, `deskripsi_lengkap`, `kompetensi`, `prospek_karir`, `kuota`, `urutan`) VALUES
('AKL', 'Akuntansi dan Keuangan Lembaga', 'fa-calculator', '#0ea5e9',
 'Mencetak tenaga profesional di bidang pengelolaan keuangan, pembukuan digital, perpajakan, dan administrasi bisnis modern.',
 'Program Keahlian Akuntansi dan Keuangan Lembaga (AKL) membekali peserta didik dengan kemampuan pencatatan transaksi keuangan, penyusunan laporan keuangan berbasis standar akuntansi, perpajakan, serta pengoperasian software akuntansi modern (MYOB/Accurate & Spreadsheet).',
 'Akuntansi Dasar & Lanjutan|Komputer Akuntansi (MYOB / Accurate)|Administrasi Pajak|Praktikum Akuntansi Lembaga & Instansi Pemerintah|Etika Profesi Keuangan',
 'Staf Akuntansi & Keuangan|Kasir & Teller Perbankan|Staf Perpajakan|Admin Keuangan Perusahaan|Wirausaha Jasa Pembukuan',
 108, 1),
('TKJ', 'Teknik Komputer dan Jaringan', 'fa-network-wired', '#2563eb',
 'Menguasai perakitan komputer, administrasi server, keamanan jaringan, fiber optik, dan infrastruktur cloud modern.',
 'Program Keahlian Teknik Komputer dan Jaringan (TKJ) mempersiapkan siswa menjadi teknisi jaringan dan IT Support handal yang menguasai instalasi perangkat keras, sistem operasi jaringan (Linux/Windows Server), routing & switching (MikroTik/Cisco), hingga layanan cloud.',
 'Perakitan & Reparasi Komputer|Administrasi Infrastruktur Jaringan (MikroTik & Cisco)|Teknologi Jaringan Berbasis Luas (WAN & Fiber Optik)|Administrasi Sistem Jaringan Linux|Keamanan Jaringan & Cloud Computing',
 'Network Administrator|IT Support & Helpdesk|Teknisi Jaringan & Fiber Optik|System Administrator|Web & Server Technician',
 144, 2),
('TKRO', 'Teknik Kendaraan Ringan Otomotif', 'fa-car-side', '#f59e0b',
 'Menghasilkan mekanik otomotif handal di bidang perawatan mesin, sistem injeksi elektronik (EFI), sasis, dan kelistrikan mobil.',
 'Program Keahlian Teknik Kendaraan Ringan Otomotif (TKRO) melatih siswa dengan standar bengkel industri resmi untuk menguasai diagnosa kerusakan mesin, pemeliharaan sistem EFI, sistem pemindah tenaga, sasis, serta kelistrikan kendaraan ringan modern.',
 'Pemeliharaan Mesin Kendaraan Ringan & EFI|Pemeliharaan Sasis & Pemindah Tenaga|Pemeliharaan Kelistrikan Kendaraan Ringan|Diagnosa Scanner OBD & Teknologi Kendaraan Modern|Keselamatan Kerja Bengkel (K3)',
 'Mekanik Bengkel Resmi (ATPM)|Service Advisor Otomotif|Teknisi Quality Control Pabrik Otomotif|Wirausaha Bengkel Mandiri|Instruktur & Teknisi Fleet',
 144, 3)
ON DUPLICATE KEY UPDATE `kode` = `kode`;

-- Tabel Berita & Pengumuman
CREATE TABLE IF NOT EXISTS `berita` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `judul` VARCHAR(200) NOT NULL,
    `slug` VARCHAR(220) NOT NULL UNIQUE,
    `kategori` ENUM('Berita', 'Pengumuman', 'Prestasi', 'Kegiatan') DEFAULT 'Berita',
    `ringkasan` TEXT NOT NULL,
    `konten` TEXT NOT NULL,
    `penulis` VARCHAR(80) DEFAULT 'Tim Humas SMK BNB',
    `warna_cover` VARCHAR(30) DEFAULT '#1e3a8a',
    `views` INT DEFAULT 0,
    `tanggal` DATE NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO `berita` (`judul`, `slug`, `kategori`, `ringkasan`, `konten`, `penulis`, `warna_cover`, `views`, `tanggal`) VALUES
('Penerimaan Peserta Didik Baru (PPDB) Tahun Ajaran 2026/2027 Resmi Dibuka',
 'ppdb-tahun-ajaran-2026-2027-resmi-dibuka',
 'Pengumuman',
 'SMK Bangun Nusa Bangsa membuka pendaftaran siswa baru untuk jurusan AKL, TKJ, dan TKRO secara online melalui portal resmi.',
 'SMK Bangun Nusa Bangsa (SMK BNB) Cibinong resmi membuka Penerimaan Peserta Didik Baru (PPDB) Tahun Ajaran 2026/2027. Calon peserta didik dapat memilih tiga program keahlian terakreditasi A, yaitu Akuntansi dan Keuangan Lembaga (AKL), Teknik Komputer dan Jaringan (TKJ), serta Teknik Kendaraan Ringan Otomotif (TKRO).\n\nPendaftaran dapat dilakukan secara langsung melalui menu PPDB Online di website ini. Tersedia Jalur Prestasi (akademik & non-akademik), Jalur Reguler, dan Jalur Beasiswa Yayasan. Segera daftarkan diri Anda sebelum kuota terpenuhi!',
 'Panitia PPDB SMK BNB', '#1d4ed8', 245, '2026-11-20'),
('Siswa TKJ SMK BNB Raih Juara 1 Lomba Kompetensi Siswa (LKS) Tingkat Kabupaten',
 'siswa-tkj-raih-juara-1-lks-kabupaten',
 'Prestasi',
 'Tim Teknik Komputer dan Jaringan SMK Bangun Nusa Bangsa berhasil meraih juara pertama dalam ajang LKS IT Network System Administration.',
 'Prestasi membanggakan kembali diraih oleh siswa SMK Bangun Nusa Bangsa dalam ajang Lomba Kompetensi Siswa (LKS) SMK tingkat Kabupaten Bogor. Delegasi dari jurusan Teknik Komputer dan Jaringan (TKJ) berhasil menyisihkan puluhan peserta dari berbagai sekolah dengan menguasai konfigurasi routing, server Linux, dan keamanan jaringan.\n\nKepala Sekolah menyampaikan apresiasi tinggi kepada siswa dan guru pembimbing atas dedikasi latihan intensif di Laboratorium TKJ SMK BNB.',
 'Tim Humas SMK BNB', '#0284c7', 189, '2026-11-12'),
('Kunjungan Industri & Penandatanganan MoU Penyaluran Kerja Bersama Mitra DUDI',
 'kunjungan-industri-dan-mou-mitra-dudi',
 'Kegiatan',
 'Memperkuat link and match kurikulum industri, SMK BNB memperluas kerja sama magang (PKL) dan rekrutmen lulusan dengan perusahaan nasional.',
 'Dalam upaya memastikan lulusan siap kerja dan terserap di dunia industri, SMK Bangun Nusa Bangsa melaksanakan kunjungan industri sekaligus penandatanganan nota kesepahaman (MoU) dengan beberapa mitra Dunia Usaha dan Dunia Industri (DUDI) di kawasan industri Bogor dan Jabodetabek.\n\nMelalui kerja sama ini, siswa kelas XI dan XII mendapatkan akses Praktik Kerja Lapangan (PKL) terstruktur, uji kompetensi sertifikasi industri, serta prioritas rekrutmen tenaga kerja setelah lulus.',
 'BKK SMK BNB', '#0f766e', 132, '2026-11-03'),
('Workshop Persiapan Uji Sertifikasi Kompetensi (BNSP) Kelas XII Semua Jurusan',
 'workshop-persiapan-uji-sertifikasi-bnsp',
 'Berita',
 'Seluruh siswa tingkat akhir mengikuti pembekalan intensif guna menghadapi Uji Kompetensi Keahlian (UKK) berbasis standar BNSP.',
 'Menjelang pelaksanaan Uji Kompetensi Keahlian (UKK), SMK Bangun Nusa Bangsa menggelar workshop intensif bagi siswa kelas XII jurusan AKL, TKJ, dan TKRO. Pembekalan ini menghadirkan asesor profesional dari Lembaga Sertifikasi Profesi (LSP) dan praktisi industri.\n\nDengan sertifikat kompetensi yang diakui secara nasional, lulusan SMK BNB diharapkan memiliki daya saing tinggi saat melamar pekerjaan.',
 'Kurikulum SMK BNB', '#b45309', 98, '2026-10-25')
ON DUPLICATE KEY UPDATE `slug` = `slug`;

-- Tabel Galeri
CREATE TABLE IF NOT EXISTS `galeri` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `judul` VARCHAR(150) NOT NULL,
    `kategori` ENUM('Fasilitas', 'Kegiatan', 'Ekstrakurikuler', 'Prestasi') DEFAULT 'Kegiatan',
    `deskripsi` TEXT NOT NULL,
    `ikon` VARCHAR(50) DEFAULT 'fa-image',
    `warna` VARCHAR(30) DEFAULT '#1e40af',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO `galeri` (`judul`, `kategori`, `deskripsi`, `ikon`, `warna`) VALUES
('Laboratorium Komputer & Jaringan TKJ', 'Fasilitas', 'Lab komputer ber-AC dilengkapi perangkat router MikroTik, switch manageable, dan koneksi fiber optik.', 'fa-desktop', '#1d4ed8'),
('Bengkel Praktik Otomotif TKRO', 'Fasilitas', 'Workshop otomotif standar industri dengan unit mesin EFI, car lift, dan scanner diagnosa modern.', 'fa-wrench', '#d97706'),
('Ruang Kelas Smart TV & Proyektor', 'Fasilitas', 'Setiap ruang kelas dilengkapi media pembelajaran TIK interaktif untuk kenyamanan belajar.', 'fa-chalkboard-teacher', '#0284c7'),
('Lab Praktik Akuntansi & Perbankan Mini', 'Fasilitas', 'Sarana simulasi pembukuan digital, software akuntansi, dan layanan transaksi keuangan.', 'fa-file-invoice-dollar', '#059669'),
('Kegiatan Pramuka & Pembinaan Karakter', 'Ekstrakurikuler', 'Pelatihan kepemimpinan, kedisiplinan, dan kemandirian siswa melalui gerakan pramuka.', 'fa-campground', '#7c3aed'),
('Juara LKS & Paskibra Sekolah', 'Prestasi', 'Penghargaan siswa berprestasi di tingkat kabupaten dalam bidang vokasi dan baris-berbaris.', 'fa-trophy', '#dc2626');

-- Tabel Pendaftar PPDB Online
CREATE TABLE IF NOT EXISTS `ppdb_pendaftar` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `kode_pendaftaran` VARCHAR(30) NOT NULL UNIQUE,
    `nama_lengkap` VARCHAR(120) NOT NULL,
    `nisn` VARCHAR(20) NOT NULL,
    `jenis_kelamin` ENUM('Laki-laki', 'Perempuan') NOT NULL,
    `asal_sekolah` VARCHAR(120) NOT NULL,
    `jurusan_id` INT NOT NULL,
    `jalur_pendaftaran` ENUM('Reguler', 'Prestasi', 'Beasiswa Yayasan') DEFAULT 'Reguler',
    `no_hp` VARCHAR(25) NOT NULL,
    `email` VARCHAR(100) DEFAULT NULL,
    `alamat` TEXT NOT NULL,
    `status` ENUM('Menunggu Verifikasi', 'Terverifikasi', 'Diterima', 'Ditolak') DEFAULT 'Menunggu Verifikasi',
    `catatan_admin` VARCHAR(255) DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`jurusan_id`) REFERENCES `jurusan`(`id`) ON DELETE RESTRICT
) ENGINE=InnoDB;

INSERT INTO `ppdb_pendaftar` (`kode_pendaftaran`, `nama_lengkap`, `nisn`, `jenis_kelamin`, `asal_sekolah`, `jurusan_id`, `jalur_pendaftaran`, `no_hp`, `email`, `alamat`, `status`) VALUES
('PPDB-2026-0001', 'Rizky Pratama Putra', '0098123456', 'Laki-laki', 'SMPN 1 Cibinong', 2, 'Prestasi', '081234567890', 'rizky.pratama@example.com', 'Perum Karadenan Permai Blok B2, Cibinong', 'Diterima'),
('PPDB-2026-0002', 'Siti Nurhaliza', '0098654321', 'Perempuan', 'SMPN 2 Cibinong', 1, 'Reguler', '085678901234', 'siti.nur@example.com', 'Jl. Pemda Raya No. 14, Bogor', 'Terverifikasi'),
('PPDB-2026-0003', 'Bagas Adi Nugroho', '0098778899', 'Laki-laki', 'MTs Negeri 1 Bogor', 3, 'Reguler', '087811223344', 'bagas.adi@example.com', 'Cikaret, Kec. Cibinong, Kab. Bogor', 'Menunggu Verifikasi')
ON DUPLICATE KEY UPDATE `kode_pendaftaran` = `kode_pendaftaran`;

-- Tabel Pesan Kontak
CREATE TABLE IF NOT EXISTS `pesan_kontak` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `nama` VARCHAR(100) NOT NULL,
    `email` VARCHAR(100) NOT NULL,
    `subjek` VARCHAR(150) NOT NULL,
    `pesan` TEXT NOT NULL,
    `status` ENUM('Belum Dibaca', 'Sudah Dibaca') DEFAULT 'Belum Dibaca',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
