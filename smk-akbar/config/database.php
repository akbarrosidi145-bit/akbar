<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('DB_HOST', getenv('SMKBNB_DB_HOST') ?: '127.0.0.1');
define('DB_NAME', getenv('SMKBNB_DB_NAME') ?: 'smkbnb_db');
define('DB_USER', getenv('SMKBNB_DB_USER') ?: 'root');
define('DB_PASS', getenv('SMKBNB_DB_PASS') ?: '');
define('DB_CHARSET', 'utf8mb4');

/**
 * Mengembalikan instance PDO tunggal untuk koneksi MySQL.
 */
function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = sprintf('mysql:host=%s;dbname=%s;charset=%s', DB_HOST, DB_NAME, DB_CHARSET);
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    } catch (PDOException $e) {
        http_response_code(500);
        die('
        <div style="font-family:system-ui,sans-serif;max-width:640px;margin:40px auto;padding:24px;border:1px solid #fecaca;background:#fef2f2;border-radius:12px;color:#991b1b;">
            <h2 style="margin-top:0;">Koneksi Database MySQL Gagal</h2>
            <p>Pastikan layanan MySQL aktif dan database <strong>' . htmlspecialchars(DB_NAME) . '</strong> sudah diimpor dari file <code>database/smkbnb.sql</code>.</p>
            <p style="font-size:13px;color:#7f1d1d;">Detail: ' . htmlspecialchars($e->getMessage()) . '</p>
        </div>');
    }

    return $pdo;
}
