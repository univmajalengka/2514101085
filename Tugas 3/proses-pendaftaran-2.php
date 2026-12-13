<?php

require __DIR__ . '/koneksi.php';

// Cek apakah tombol daftar sudah diklik atau belum.
if (isset($_POST['daftar'])) {
    // Ambil data dari formulir.
    $nama    = trim($_POST['nama'] ?? '');
    $alamat  = trim($_POST['alamat'] ?? '');
    $jk      = $_POST['jenis_kelamin'] ?? '';
    $agama   = $_POST['agama'] ?? '';
    $sekolah = trim($_POST['sekolah_asal'] ?? '');

    $daftar_jenis_kelamin = ['laki-laki', 'perempuan'];
    $daftar_agama         = ['Islam', 'Kristen', 'Hindu', 'Budha', 'Atheis'];

    // Validasi input agar data yang disimpan sesuai aturan tabel.
    if (
        $nama === '' ||
        $alamat === '' ||
        $sekolah === '' ||
        !in_array($jk, $daftar_jenis_kelamin, true) ||
        !in_array($agama, $daftar_agama, true)
    ) {
        header('Location: index.php?status=gagal');
        exit;
    }

    // Prepared statement mencegah SQL Injection.
    $sql = "INSERT INTO calon_siswa (nama, alamat, jenis_kelamin, agama, sekolah_asal) VALUES (?, ?, ?, ?, ?)";

    try {
        $stmt = mysqli_prepare($db, $sql);
        mysqli_stmt_bind_param($stmt, 'sssss', $nama, $alamat, $jk, $agama, $sekolah);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        // Berhasil: alihkan ke halaman index dengan status=sukses.
        header('Location: index.php?status=sukses');
    } catch (mysqli_sql_exception $e) {
        // Gagal: alihkan ke halaman index dengan status=gagal.
        header('Location: index.php?status=gagal');
    }

    exit;
} else {
    die('Akses dilarang...');
}
