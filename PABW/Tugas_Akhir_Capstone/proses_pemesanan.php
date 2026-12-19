<?php
require __DIR__ . '/fungsi.php';

// Proses hanya boleh diakses lewat method POST dari form pemesanan.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die('Akses dilarang...');
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 0;

// Ambil dan rapikan input dari form.
$nama_pemesan   = trim((string) ($_POST['nama_pemesan'] ?? ''));
$no_hp          = trim((string) ($_POST['no_hp'] ?? ''));
$tanggal_pesan  = trim((string) ($_POST['tanggal_pesan'] ?? ''));

$jumlah_hari    = filter_var($_POST['jumlah_hari'] ?? null, FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1, 'max_range' => 365],
]);
$jumlah_peserta = filter_var($_POST['jumlah_peserta'] ?? null, FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1, 'max_range' => 1000],
]);

// Checkbox hanya terkirim jika dicentang.
$penginapan      = (isset($_POST['penginapan']) && $_POST['penginapan'] === '1') ? 1 : 0;
$transportasi    = (isset($_POST['transportasi']) && $_POST['transportasi'] === '1') ? 1 : 0;
$service_makanan = (isset($_POST['service_makanan']) && $_POST['service_makanan'] === '1') ? 1 : 0;

// Validasi format tanggal (Y-m-d).
$tanggal_valid = false;
if ($tanggal_pesan !== '') {
    $tanggal_obj   = DateTime::createFromFormat('!Y-m-d', $tanggal_pesan);
    $tanggal_valid = $tanggal_obj && $tanggal_obj->format('Y-m-d') === $tanggal_pesan;
}

$validasi_gagal = (
    $nama_pemesan === '' ||
    mb_strlen($nama_pemesan, 'UTF-8') > 100 ||
    $no_hp === '' ||
    !preg_match('/^[0-9+\-\s]{8,20}$/', $no_hp) ||
    !$tanggal_valid ||
    $jumlah_hari === false ||
    $jumlah_peserta === false ||
    ($penginapan + $transportasi + $service_makanan) === 0
);

if ($validasi_gagal) {
    redirect('pemesanan.php?status=gagal' . ($id > 0 ? '&id=' . $id : ''));
}

// Hitung ulang di server (jangan hanya percaya hasil hitung JavaScript).
$harga_paket   = hitung_harga_paket((bool) $penginapan, (bool) $transportasi, (bool) $service_makanan);
$total_tagihan = hitung_total_tagihan($harga_paket, $jumlah_hari, $jumlah_peserta);

try {
    if ($id > 0) {
        // Pastikan data yang akan diedit memang ada.
        $cek = mysqli_prepare($db, 'SELECT id FROM pemesanan WHERE id = ?');
        mysqli_stmt_bind_param($cek, 'i', $id);
        mysqli_stmt_execute($cek);
        mysqli_stmt_store_result($cek);
        $data_ada = mysqli_stmt_num_rows($cek) > 0;
        mysqli_stmt_close($cek);

        if (!$data_ada) {
            redirect('daftar_pesanan.php?status=tidak_ditemukan');
        }

        $sql = 'UPDATE pemesanan
                SET nama_pemesan = ?, no_hp = ?, tanggal_pesan = ?, jumlah_hari = ?,
                    penginapan = ?, transportasi = ?, service_makanan = ?,
                    jumlah_peserta = ?, harga_paket = ?, total_tagihan = ?
                WHERE id = ?';
        $stmt = mysqli_prepare($db, $sql);
        // 3 string + 8 integer (termasuk id di akhir)
        mysqli_stmt_bind_param(
            $stmt,
            'sss' . str_repeat('i', 8),
            $nama_pemesan,
            $no_hp,
            $tanggal_pesan,
            $jumlah_hari,
            $penginapan,
            $transportasi,
            $service_makanan,
            $jumlah_peserta,
            $harga_paket,
            $total_tagihan,
            $id
        );
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        redirect('daftar_pesanan.php?status=diperbarui');
    } else {
        $sql = 'INSERT INTO pemesanan
                    (nama_pemesan, no_hp, tanggal_pesan, jumlah_hari,
                     penginapan, transportasi, service_makanan,
                     jumlah_peserta, harga_paket, total_tagihan)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)';
        $stmt = mysqli_prepare($db, $sql);
        // 3 string + 7 integer
        mysqli_stmt_bind_param(
            $stmt,
            'sss' . str_repeat('i', 7),
            $nama_pemesan,
            $no_hp,
            $tanggal_pesan,
            $jumlah_hari,
            $penginapan,
            $transportasi,
            $service_makanan,
            $jumlah_peserta,
            $harga_paket,
            $total_tagihan
        );
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        redirect('daftar_pesanan.php?status=sukses');
    }
} catch (mysqli_sql_exception $e) {
    redirect('pemesanan.php?status=gagal' . ($id > 0 ? '&id=' . $id : ''));
}
