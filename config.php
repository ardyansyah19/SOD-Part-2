<?php
/**
 * config.php
 * Konfigurasi koneksi database & aplikasi untuk SOD (Sounds of Downtown) Festival
 */

session_start();

// ==== KONFIGURASI DATABASE ====
// Sesuaikan dengan environment server Anda (XAMPP/Laragon/hosting, dll)
define('DB_HOST', 'localhost');
define('DB_NAME', 'sod_festival');
define('DB_USER', 'root');
define('DB_PASS', '');

// ==== KONFIGURASI APLIKASI ====
define('APP_NAME', 'Sounds of Downtown 2026');
define('APP_LOCATION', 'Surabaya');

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    die("Koneksi database gagal. Pastikan database 'sod_festival' sudah dibuat (import database/schema.sql). Detail: " . $e->getMessage());
}
