-- Membuat database jika belum tersedia.
CREATE DATABASE IF NOT EXISTS `pendaftaran_siswa`
    DEFAULT CHARACTER SET utf8mb4
    DEFAULT COLLATE utf8mb4_unicode_ci;

USE `pendaftaran_siswa`;

-- Hapus tabel lama agar struktur yang dipakai benar-benar versi terbaru.
DROP TABLE IF EXISTS `calon_siswa`;

CREATE TABLE `calon_siswa` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `nama` VARCHAR(64) NOT NULL,
    `alamat` VARCHAR(255) NOT NULL,
    `jenis_kelamin` VARCHAR(16) NOT NULL,
    `agama` VARCHAR(16) NOT NULL,
    `sekolah_asal` VARCHAR(64) NOT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci AUTO_INCREMENT=1;
