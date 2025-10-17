<?php
declare(strict_types=1);

/**
 * koneksidb.php
 * Usage:
 *   require_once 'koneksidb.php';
 *   $pdo = getPDO();
 *
 * This file returns a singleton PDO instance configured with:
 * - exception error mode
 * - utf8mb4 charset
 * - native prepared statements (emulate off)
 */

/** Database credentials */
$DB_HOST = '192.168.1.20';
$DB_NAME = 'tax_pajak';
$DB_USER = 'root';
$DB_PASS = '?SDw3443$$#4.#$';
$DB_PORT = 3306;
$DB_CHARSET = 'utf8mb4';

function getPDO(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    global $DB_HOST, $DB_NAME, $DB_USER, $DB_PASS, $DB_PORT, $DB_CHARSET;

    $dsn = "mysql:host={$DB_HOST};port={$DB_PORT};dbname={$DB_NAME};charset={$DB_CHARSET}";

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // throw exceptions on errors
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // fetch associative arrays by default
        PDO::ATTR_EMULATE_PREPARES   => false,                  // use native prepares when possible
        // PDO::ATTR_PERSISTENT       => true,                  // optionally enable persistent connections
    ];

    try {
        $pdo = new PDO($dsn, $DB_USER, $DB_PASS, $options);
        return $pdo;
    } catch (PDOException $e) {
        // Log the real error on server log, but don't expose details to users
        error_log('Database connection failed: ' . $e->getMessage());
        // Optional: return a user-facing generic message or throw
        http_response_code(500);
        exit('Koneksi database gagal. Silakan cek log server.');
    }
}
