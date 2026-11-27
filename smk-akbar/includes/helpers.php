<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

/**
 * Escape HTML output to prevent XSS.
 */
function e(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Menghasilkan atau mengambil token CSRF sesi aktif.
 */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Memvalidasi token CSRF dari form POST.
 */
function verify_csrf(?string $token): bool
{
    return isset($_SESSION['csrf_token']) && is_string($token) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Menyimpan pesan flash untuk ditampilkan di halaman berikutnya.
 */
function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

/**
 * Mengambil dan menghapus pesan flash.
 */
function get_flash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

/**
 * Mengambil seluruh pengaturan sekolah sebagai array asosiatif.
 */
function get_settings(): array
{
    static $settings = null;
    if ($settings !== null) {
        return $settings;
    }
    $rows = db()->query('SELECT kunci, nilai FROM pengaturan')->fetchAll();
    $settings = [];
    foreach ($rows as $row) {
        $settings[$row['kunci']] = $row['nilai'];
    }
    return $settings;
}

/**
 * Format tanggal Indonesia (misal: 20 November 2026).
 */
function format_tanggal(string $dateStr): string
{
    $bulan = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
    ];
    $ts = strtotime($dateStr);
    if ($ts === false) {
        return $dateStr;
    }
    return date('d', $ts) . ' ' . $bulan[(int)date('n', $ts)] . ' ' . date('Y', $ts);
}

/**
 * Cek apakah halaman aktif cocok dengan nama file.
 */
function is_active(string $page): string
{
    $current = basename($_SERVER['PHP_SELF'] ?? '');
    return $current === $page ? 'active' : '';
}

/**
 * Redirect ke URL tertentu dan hentikan eksekusi.
 */
function redirect(string $url): never
{
    header('Location: ' . $url);
    exit;
}

/**
 * Cek apakah admin sudah login.
 */
function is_admin_logged_in(): bool
{
    return !empty($_SESSION['admin_id']);
}

/**
 * Mewajibkan login admin untuk mengakses halaman panel admin.
 */
function require_admin(): void
{
    if (!is_admin_logged_in()) {
        set_flash('error', 'Silakan login terlebih dahulu untuk mengakses panel admin.');
        redirect('login.php');
    }
}

/**
 * Membuat slug URL ramah SEO dari judul.
 */
function slugify(string $text): string
{
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9\s-]/', '', $text) ?? '';
    $text = preg_replace('/[\s-]+/', '-', $text) ?? '';
    return trim($text, '-') ?: 'item-' . time();
}
