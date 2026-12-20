<?php
if (isset($_GET['debug'])) {
    ini_set('display_errors', '1');
    ini_set('display_startup_errors', '1');
    error_reporting(E_ALL);
    set_exception_handler(function (Throwable $e) {
        echo '<pre style="background:#fff;color:#b91c1c;padding:20px;font-family:monospace;">UNCAUGHT ERROR: '
            . htmlspecialchars($e->getMessage() . "\nIn " . $e->getFile() . ':' . $e->getLine())
            . '</pre>';
    });
}
// Konfigurasi Koneksi Database MySQL (PDO) — Otomatis mendeteksi Laragon lokal vs Hosting InfinityFree
$httpHost = $_SERVER['HTTP_HOST'] ?? '';
$isLocal = PHP_SAPI === 'cli'
    || str_contains($httpHost, 'localhost')
    || str_starts_with($httpHost, '127.0.0.1');

$mysqlUrl = getenv('MYSQL_URL') ?: getenv('DATABASE_URL') ?: '';
if ($mysqlUrl !== '' && str_starts_with($mysqlUrl, 'mysql://')) {
    $parts = parse_url($mysqlUrl);
    define('DB_HOST', $parts['host'] ?? 'localhost');
    define('DB_PORT', (string)($parts['port'] ?? '3306'));
    define('DB_NAME', ltrim($parts['path'] ?? 'railway', '/'));
    define('DB_USER', urldecode($parts['user'] ?? 'root'));
    define('DB_PASS', urldecode($parts['pass'] ?? ''));
} elseif (getenv('MYSQLHOST')) {
    define('DB_HOST', getenv('MYSQLHOST'));
    define('DB_PORT', getenv('MYSQLPORT') ?: '3306');
    define('DB_NAME', getenv('MYSQLDATABASE') ?: 'railway');
    define('DB_USER', getenv('MYSQLUSER') ?: 'root');
    define('DB_PASS', getenv('MYSQLPASSWORD') !== false ? getenv('MYSQLPASSWORD') : '');
} elseif ($isLocal) {
    // Lokal Laragon
    define('DB_HOST', 'localhost');
    define('DB_PORT', '3306');
    define('DB_NAME', 'db_sdn02_bandarputih');
    define('DB_USER', 'root');
    define('DB_PASS', '');
} else {
    // Hosting InfinityFree (sdn02bandarputih.rf.gd)
    define('DB_HOST', 'sql110.infinityfree.com');
    define('DB_PORT', '3306');
    define('DB_NAME', 'if0_43741922_sdn02bandarputih');
    define('DB_USER', 'if0_43741922');
    define('DB_PASS', 'e7uqDBp09F5');
}

function get_db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        } catch (PDOException $e) {
            die(
                '<div style="font-family:sans-serif;max-width:600px;margin:48px auto;padding:24px;border:1px solid #e2e8f0;border-radius:12px;">'
                . '<h3 style="color:#0f2942;margin-bottom:8px;">Koneksi Database Belum Siap</h3>'
                . '<p style="color:#475569;font-size:14px;line-height:1.6;">Pastikan layanan <strong>MySQL</strong> sudah berjalan dan database sudah di-import.</p>'
                . '<p style="color:#64748b;font-size:12px;margin-top:10px;">Detail: ' . htmlspecialchars($e->getMessage()) . '</p>'
                . '</div>'
            );
        }
    }
    return $pdo;
}
