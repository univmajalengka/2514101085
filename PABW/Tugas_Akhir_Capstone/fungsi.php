<?php
/**
 * Kumpulan fungsi bantuan untuk aplikasi Wisata Pangalengan.
 */

require_once __DIR__ . '/koneksi.php';

/**
 * Format angka menjadi Rupiah. Contoh: 2200000 -> "Rp 2.200.000"
 */
function rupiah($angka): string
{
    return 'Rp ' . number_format((float) $angka, 0, ',', '.');
}

/**
 * Harga Paket Perjalanan = total layanan yang dipilih.
 */
function hitung_harga_paket(bool $penginapan, bool $transportasi, bool $serviceMakanan): int
{
    $harga = 0;

    if ($penginapan) {
        $harga += TARIF_PENGINAPAN;
    }
    if ($transportasi) {
        $harga += TARIF_TRANSPORTASI;
    }
    if ($serviceMakanan) {
        $harga += TARIF_SERVICE_MAKANAN;
    }

    return $harga;
}

/**
 * Jumlah Tagihan = jumlah hari x jumlah peserta x harga paket perjalanan.
 */
function hitung_total_tagihan(int $hargaPaket, int $jumlahHari, int $jumlahPeserta): int
{
    return $hargaPaket * $jumlahHari * $jumlahPeserta;
}

/**
 * Escape output HTML agar aman dari XSS.
 */
function e($nilai): string
{
    return htmlspecialchars((string) $nilai, ENT_QUOTES, 'UTF-8');
}

/**
 * Redirect lalu hentikan eksekusi.
 */
function redirect(string $tujuan): void
{
    header('Location: ' . $tujuan);
    exit;
}

/**
 * Badge Y/N untuk kolom layanan pada tabel pesanan.
 */
function badge_yn($nilai): string
{
    return ((int) $nilai === 1)
        ? '<span class="badge-yn badge-y" title="Ya">Y</span>'
        : '<span class="badge-yn badge-n" title="Tidak">N</span>';
}
