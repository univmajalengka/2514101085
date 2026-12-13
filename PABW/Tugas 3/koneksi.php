<?php

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$server        = 'localhost';
$user          = 'root';
$password      = '';
$nama_database = 'pendaftaran_siswa';

try {
    $db = mysqli_connect($server, $user, $password, $nama_database);
    mysqli_set_charset($db, 'utf8mb4');
} catch (mysqli_sql_exception $e) {
    die('Gagal terhubung dengan database: ' . $e->getMessage());
}
