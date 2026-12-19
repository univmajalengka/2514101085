-- ============================================================
-- Database : wisata_pangalengan
-- Proyek   : Tugas Akhir Capstone PABW - Wisata Pangalengan
-- Catatan  : Import melalui HeidiSQL / phpMyAdmin / terminal:
--            mysql -u root < database.sql
-- ============================================================

CREATE DATABASE IF NOT EXISTS `wisata_pangalengan`
    DEFAULT CHARACTER SET utf8mb4
    DEFAULT COLLATE utf8mb4_unicode_ci;

USE `wisata_pangalengan`;

-- Hapus tabel lama agar struktur yang dipakai benar-benar versi terbaru.
DROP TABLE IF EXISTS `pemesanan`;
DROP TABLE IF EXISTS `video_promosi`;
DROP TABLE IF EXISTS `paket_wisata`;

-- ------------------------------------------------------------
-- Tabel paket_wisata : daftar paket wisata di halaman beranda
-- ------------------------------------------------------------
CREATE TABLE `paket_wisata` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `nama_paket` VARCHAR(100) NOT NULL,
    `deskripsi` TEXT NOT NULL,
    `gambar` VARCHAR(255) NOT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `paket_wisata` (`nama_paket`, `deskripsi`, `gambar`) VALUES
('Paket Wisata Alam', 'Menjelajahi keindahan alam Pangalengan: hamparan kebun teh, udara sejuk pegunungan, dan panorama alam yang memanjakan mata.', 'assets/img/package-1.jpg'),
('Paket Keluarga', 'Liburan seru bersama keluarga dengan transportasi wisata, pemandu yang ramah, dan kunjungan ke destinasi favorit di Pangalengan.', 'assets/img/package-2.jpg'),
('Paket Rombongan', 'Paket khusus untuk rombongan komunitas, sekolah, atau kantor dengan jadwal fleksibel dan pelayanan yang menyenangkan.', 'assets/img/package-3.jpg'),
('Paket Petualangan', 'Eksplorasi alam Pangalengan yang menantang: menyusuri perbukitan hijau dan menikmati keindahan pegunungan bersama teman-teman.', 'assets/img/gallery-3.jpg');

-- ------------------------------------------------------------
-- Tabel video_promosi : video YouTube di sidebar beranda
-- ------------------------------------------------------------
CREATE TABLE `video_promosi` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `judul` VARCHAR(100) NOT NULL,
    `youtube_id` VARCHAR(20) NOT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `video_promosi` (`judul`, `youtube_id`) VALUES
('Wisata Situ Cileunca Pangalengan', 'jIFmkHSdPtI'),
('Wayang Windu Panenjoan Pangalengan', 'R4tWOH0tGBA');

-- ------------------------------------------------------------
-- Tabel pemesanan : data pemesanan paket wisata
--   harga_paket   = total layanan yang dipilih
--   total_tagihan = jumlah_hari x jumlah_peserta x harga_paket
-- ------------------------------------------------------------
CREATE TABLE `pemesanan` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `nama_pemesan` VARCHAR(100) NOT NULL,
    `no_hp` VARCHAR(20) NOT NULL,
    `tanggal_pesan` DATE NOT NULL,
    `jumlah_hari` INT(11) NOT NULL,
    `penginapan` TINYINT(1) NOT NULL DEFAULT 0,
    `transportasi` TINYINT(1) NOT NULL DEFAULT 0,
    `service_makanan` TINYINT(1) NOT NULL DEFAULT 0,
    `jumlah_peserta` INT(11) NOT NULL,
    `harga_paket` DECIMAL(15,2) NOT NULL,
    `total_tagihan` DECIMAL(15,2) NOT NULL,
    `dibuat_pada` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Contoh data awal (boleh dihapus kapan saja dari halaman daftar pesanan)
INSERT INTO `pemesanan`
    (`nama_pemesan`, `no_hp`, `tanggal_pesan`, `jumlah_hari`, `penginapan`, `transportasi`, `service_makanan`, `jumlah_peserta`, `harga_paket`, `total_tagihan`) VALUES
('LSP Informatika', '085719195627', '2026-12-19', 2, 0, 1, 1, 1, 1700000, 3400000),
('Muhaemin', '08125678', '2026-12-19', 1, 1, 0, 1, 5, 1500000, 7500000);
