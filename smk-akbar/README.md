# Website Resmi SMK Bangun Nusa Bangsa (SMK BNB)

Website portal sekolah dan PPDB Online berbasis **PHP Native** dan **MySQL**, dengan desain responsif, interaktif, dan modern.

## Fitur Utama
- **Beranda Interaktif**: Hero section, statistik animasi, sambutan kepala sekolah, ringkasan program keahlian, keunggulan (bento grid), berita terbaru, galeri, dan CTA PPDB.
- **Profil Sekolah**: Visi, misi, identitas lembaga, ekstrakurikuler, dan mitra industri (DUDI).
- **Program Keahlian**: Tab interaktif untuk jurusan **AKL**, **TKJ**, dan **TKRO** beserta kompetensi utama dan prospek karier.
- **Berita & Pengumuman**: Pencarian kata kunci, filter kategori, dan halaman detail dengan penghitung pembaca.
- **Galeri**: Filter kategori dan modal Lightbox interaktif.
- **PPDB Online & Cek Status**: Formulir pendaftaran dengan kode pendaftaran otomatis (`PPDB-YYYY-XXXX`) dan fitur pelacakan status pendaftaran secara real-time.
- **Kontak**: Informasi lengkap, peta lokasi, dan formulir pesan masuk ke database.
- **Panel Admin (`/admin`)**: Dashboard ringkasan, kelola status pendaftar PPDB, CRUD Berita, edit Jurusan, kelola Galeri, dan kelola Pesan Masuk.

## Cara Menjalankan
1. Pastikan **Apache / PHP** dan **MySQL** (misalnya melalui XAMPP) sudah berjalan.
2. Impor file `database/smkbnb.sql` ke MySQL (via phpMyAdmin atau CLI `mysql -u root < database/smkbnb.sql`).
3. Sesuaikan konfigurasi database di `config/database.php` jika diperlukan (default: host `127.0.0.1`, database `smkbnb_db`, user `root`, password kosong).
4. Jalankan melalui XAMPP (`htdocs`) atau built-in server PHP:
   ```powershell
   C:\xampp\php\php.exe -S 127.0.0.1:8000
   ```
5. Buka `http://127.0.0.1:8000` di browser.

## Akun Default Panel Admin
- URL: `/admin/login.php`
- Username: `admin`
- Password: `admin123` (segera ubah setelah login di produksi)
