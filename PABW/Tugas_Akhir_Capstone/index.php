<?php
require __DIR__ . '/fungsi.php';

try {
    $query_paket = mysqli_query($db, 'SELECT id, nama_paket, deskripsi, gambar FROM paket_wisata ORDER BY id ASC');
    $paket_list  = mysqli_fetch_all($query_paket, MYSQLI_ASSOC);

    $query_video = mysqli_query($db, 'SELECT id, judul, youtube_id FROM video_promosi ORDER BY id ASC');
    $video_list  = mysqli_fetch_all($query_video, MYSQLI_ASSOC);
} catch (mysqli_sql_exception $e) {
    die('Gagal mengambil data: ' . e($e->getMessage()) . '. Pastikan database sudah diimport dari <code>database.sql</code>.');
}

$judul_halaman = 'Beranda';
$halaman_aktif = 'beranda';
require __DIR__ . '/partials/header.php';
?>
<div class="home-layout">
    <!-- Daftar Paket Wisata -->
    <section id="paket-wisata" aria-labelledby="judul-paket">
        <div class="section-heading">
            <h2 id="judul-paket"><i class="bi bi-map-fill"></i> Daftar Paket Wisata</h2>
            <p>Pilih paket wisata yang sesuai, lalu klik <strong>Daftar Paket</strong> untuk mengisi form pemesanan.</p>
        </div>

        <?php if (count($paket_list) === 0): ?>
            <div class="alert alert-info">
                <i class="bi bi-info-circle-fill"></i>
                <span>Belum ada paket wisata yang tersedia.</span>
            </div>
        <?php else: ?>
            <div class="packages-grid">
                <?php foreach ($paket_list as $paket): ?>
                    <article class="package-card">
                        <div class="package-img">
                            <img src="<?= e($paket['gambar']) ?>" alt="<?= e($paket['nama_paket']) ?>" loading="lazy">
                        </div>
                        <div class="package-body">
                            <h3><?= e($paket['nama_paket']) ?></h3>
                            <p><?= e($paket['deskripsi']) ?></p>
                            <a href="pemesanan.php?paket=<?= (int) $paket['id'] ?>" class="btn btn-primary btn-block">
                                <i class="bi bi-cart-plus-fill"></i> Daftar Paket
                            </a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <!-- Sidebar Video Promosi YouTube -->
    <aside class="sidebar" aria-label="Video promosi wisata">
        <h2 class="sidebar-title"><i class="bi bi-youtube"></i> Video Promosi</h2>
        <div class="sidebar-videos">
            <?php if (count($video_list) === 0): ?>
                <div class="alert alert-info">
                    <i class="bi bi-info-circle-fill"></i>
                    <span>Belum ada video promosi.</span>
                </div>
            <?php else: ?>
                <?php foreach ($video_list as $video): ?>
                    <div class="video-card">
                        <h3><i class="bi bi-play-btn-fill"></i> <?= e($video['judul']) ?></h3>
                        <div class="video-frame">
                            <iframe
                                src="https://www.youtube.com/embed/<?= e(rawurlencode($video['youtube_id'])) ?>"
                                title="<?= e($video['judul']) ?>"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                referrerpolicy="strict-origin-when-cross-origin"
                                allowfullscreen
                                loading="lazy"></iframe>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </aside>
</div>
<?php require __DIR__ . '/partials/footer.php'; ?>
