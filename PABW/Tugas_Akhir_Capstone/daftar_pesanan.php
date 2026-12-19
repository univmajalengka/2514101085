<?php
require __DIR__ . '/fungsi.php';

$status = is_string($_GET['status'] ?? null) ? $_GET['status'] : '';

try {
    $query = mysqli_query(
        $db,
        'SELECT id, nama_pemesan, no_hp, tanggal_pesan, jumlah_hari,
                penginapan, transportasi, service_makanan, jumlah_peserta,
                harga_paket, total_tagihan
         FROM pemesanan
         ORDER BY id DESC'
    );
    $pesanan_list = mysqli_fetch_all($query, MYSQLI_ASSOC);
} catch (mysqli_sql_exception $e) {
    die('Gagal mengambil data pemesanan: ' . e($e->getMessage()) . '. Pastikan database sudah diimport dari <code>database.sql</code>.');
}

$daftar_pesan = [
    'sukses'          => ['tipe' => 'success', 'ikon' => 'bi-check-circle-fill',       'teks' => 'Pemesanan paket wisata berhasil disimpan.'],
    'diperbarui'      => ['tipe' => 'success', 'ikon' => 'bi-check-circle-fill',       'teks' => 'Data pemesanan berhasil diperbarui.'],
    'dihapus'         => ['tipe' => 'success', 'ikon' => 'bi-trash-fill',              'teks' => 'Data pemesanan berhasil dihapus.'],
    'gagal'           => ['tipe' => 'danger',  'ikon' => 'bi-exclamation-triangle-fill', 'teks' => 'Terjadi kesalahan saat memproses data pemesanan. Silakan coba lagi.'],
    'tidak_ditemukan' => ['tipe' => 'danger',  'ikon' => 'bi-exclamation-triangle-fill', 'teks' => 'Data pemesanan tidak ditemukan.'],
];
$notif = $daftar_pesan[$status] ?? null;

$judul_halaman  = 'Daftar Pesanan';
$halaman_aktif  = 'pesanan';
$banner_ringkas = true;
require __DIR__ . '/partials/header.php';
?>
<div class="card table-card">
    <div class="table-header">
        <div>
            <h2 class="page-title">Daftar Pesanan</h2>
            <p class="page-subtitle">Kelola pesanan paket wisata: klik <strong>Edit</strong> untuk mengubah atau <strong>Hapus</strong> untuk menghapus pesanan.</p>
        </div>
        <a href="pemesanan.php" class="btn btn-primary">
            <i class="bi bi-plus-circle-fill"></i> Tambah Pesanan
        </a>
    </div>

    <?php if ($notif): ?>
        <div class="alert alert-<?= e($notif['tipe']) ?>" role="alert">
            <i class="bi <?= e($notif['ikon']) ?>"></i>
            <span><?= e($notif['teks']) ?></span>
        </div>
    <?php endif; ?>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Phone</th>
                    <th>Jumlah Peserta</th>
                    <th>Jumlah Hari</th>
                    <th>Akomodasi</th>
                    <th>Transportasi</th>
                    <th>Service/Makanan</th>
                    <th>Harga Paket</th>
                    <th>Total Tagihan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($pesanan_list) === 0): ?>
                    <tr>
                        <td colspan="10" class="empty-row">
                            Belum ada data pesanan. Klik <strong>Tambah Pesanan</strong> untuk membuat pesanan baru.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($pesanan_list as $row): ?>
                        <tr>
                            <td><span class="nama-cell"><?= e($row['nama_pemesan']) ?></span></td>
                            <td><?= e($row['no_hp']) ?></td>
                            <td><?= (int) $row['jumlah_peserta'] ?></td>
                            <td><?= (int) $row['jumlah_hari'] ?></td>
                            <td><?= badge_yn($row['penginapan']) ?></td>
                            <td><?= badge_yn($row['transportasi']) ?></td>
                            <td><?= badge_yn($row['service_makanan']) ?></td>
                            <td><?= e(rupiah($row['harga_paket'])) ?></td>
                            <td><span class="tagihan-cell"><?= e(rupiah($row['total_tagihan'])) ?></span></td>
                            <td>
                                <div class="actions">
                                    <a href="pemesanan.php?id=<?= (int) $row['id'] ?>" class="btn btn-primary btn-sm" title="Edit pesanan">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                    <form action="hapus_pesanan.php" method="POST"
                                          onsubmit="return confirm('Anda yakin akan hapus?');">
                                        <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                                        <button type="submit" class="btn btn-danger btn-sm" title="Hapus pesanan">
                                            <i class="bi bi-trash-fill"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <p class="table-note">
        Keterangan: <strong>Y</strong> = layanan dipilih, <strong>N</strong> = layanan tidak dipilih.
        Harga Paket = total layanan; Total Tagihan = Jumlah Hari &times; Jumlah Peserta &times; Harga Paket.
    </p>
</div>
<?php require __DIR__ . '/partials/footer.php'; ?>
