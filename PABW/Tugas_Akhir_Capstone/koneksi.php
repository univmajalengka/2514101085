<?php
/**
 * Konfigurasi koneksi database (Laragon / MySQL / MariaDB).
 * Default Laragon: host localhost, user root, password kosong, port 3306.
 */

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$server        = 'localhost';
$user          = 'root';
$password      = '';
$nama_database = 'wisata_pangalengan';

try {
    $db = mysqli_connect($server, $user, $password, $nama_database);
    mysqli_set_charset($db, 'utf8mb4');
} catch (mysqli_sql_exception $e) {
    die('Gagal terhubung dengan database: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8')
        . '. Pastikan MySQL Laragon sudah berjalan dan database <strong>wisata_pangalengan</strong> sudah diimport dari <code>database.sql</code>.');
}

// Tarif layanan paket perjalanan (aturan perhitungan capstone)
define('TARIF_PENGINAPAN', 1000000);
define('TARIF_TRANSPORTASI', 1200000);
define('TARIF_SERVICE_MAKANAN', 500000);
