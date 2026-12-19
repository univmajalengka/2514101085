<?php
require __DIR__ . '/fungsi.php';

// Hapus hanya boleh lewat method POST (tombol Hapus di daftar pesanan).
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die('Akses dilarang...');
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$id) {
    redirect('daftar_pesanan.php?status=gagal');
}

try {
    $stmt = mysqli_prepare($db, 'DELETE FROM pemesanan WHERE id = ?');
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $terhapus = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);

    redirect($terhapus > 0
        ? 'daftar_pesanan.php?status=dihapus'
        : 'daftar_pesanan.php?status=tidak_ditemukan');
} catch (mysqli_sql_exception $e) {
    redirect('daftar_pesanan.php?status=gagal');
}
