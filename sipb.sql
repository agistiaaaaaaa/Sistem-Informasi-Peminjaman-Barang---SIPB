-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               12.1.2-MariaDB - MariaDB Server
-- Server OS:                    Win64
-- HeidiSQL Version:             12.11.0.7065
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for sipb
CREATE DATABASE IF NOT EXISTS `sipb` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */;
USE `sipb`;

-- Dumping structure for table sipb.barang
CREATE TABLE IF NOT EXISTS `barang` (
  `kode_barang` varchar(20) NOT NULL,
  `nama_barang` varchar(120) NOT NULL,
  `kategori` int(11) DEFAULT NULL,
  `stok` int(11) NOT NULL DEFAULT 0,
  `kondisi` varchar(50) NOT NULL DEFAULT 'baik',
  `gambar` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`kode_barang`),
  KEY `fk_barang_kategori` (`kategori`),
  CONSTRAINT `fk_barang_kategori` FOREIGN KEY (`kategori`) REFERENCES `kategori` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table sipb.barang: ~6 rows (approximately)
INSERT INTO `barang` (`kode_barang`, `nama_barang`, `kategori`, `stok`, `kondisi`, `gambar`) VALUES
	('BRG-20251225-0001', 'LCD Proyektor Hitam', 3, 3, 'baik', 'BRG_20251225100725_6a46a862.jpg'),
	('BRG-20251225-0002', 'LCD Proyektor Putih', 3, 2, 'baik', 'BRG_20251225100947_337edec4.jpg'),
	('BRG-20251225-0003', 'Laptop Lenovo Thinkpad', 1, 2, 'baik', 'BRG_20251225101221_2ab28b80.jpg'),
	('BRG-20251225-0004', 'TV Kampus', 4, 4, 'baik', 'BRG_20251225170132_5ee735eb.png'),
	('BRG-20251225-0005', 'Spidol', 4, 9, 'baik', 'BRG_20251225170159_e17f8605.jpg'),
	('BRG-20251225-0006', 'Meja Kampus', 4, 5, 'baik', 'BRG_20251225170233_bce5d3c8.jpg'),
	('BRG-20251225-0007', 'Kursi Kampus', 4, 50, 'baik', 'BRG_20251225170317_ba6bfd46.jpeg');

-- Dumping structure for table sipb.kategori
CREATE TABLE IF NOT EXISTS `kategori` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table sipb.kategori: ~5 rows (approximately)
INSERT INTO `kategori` (`id`, `nama`) VALUES
	(1, 'Peralatan IT'),
	(2, 'Multimedia'),
	(3, 'Peralatan Laboratorium'),
	(4, 'Sarana dan Prasarana'),
	(5, 'Peralatan UKM');

-- Dumping structure for table sipb.peminjaman
CREATE TABLE IF NOT EXISTS `peminjaman` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tanggal_pinjam` datetime NOT NULL,
  `tanggal_kembali` datetime DEFAULT NULL,
  `peminjam_id` int(11) NOT NULL,
  `barang_kode` varchar(20) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `keperluan` varchar(150) DEFAULT NULL,
  `status` enum('menunggu_verifikasi','dipinjam','dikembalikan') NOT NULL DEFAULT 'menunggu_verifikasi',
  `kondisi_kembali` varchar(100) DEFAULT NULL,
  `denda` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_peminjam_user` (`peminjam_id`),
  KEY `fk_peminjam_barang` (`barang_kode`),
  CONSTRAINT `fk_peminjam_barang` FOREIGN KEY (`barang_kode`) REFERENCES `barang` (`kode_barang`),
  CONSTRAINT `fk_peminjam_user` FOREIGN KEY (`peminjam_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table sipb.peminjaman: ~8 rows (approximately)
INSERT INTO `peminjaman` (`id`, `tanggal_pinjam`, `tanggal_kembali`, `peminjam_id`, `barang_kode`, `jumlah`, `keperluan`, `status`, `kondisi_kembali`, `denda`) VALUES
	(1, '2025-12-25 16:16:44', '2025-12-25 17:47:12', 5, 'BRG-20251225-0003', 1, NULL, 'dikembalikan', 'baik', NULL),
	(2, '2025-12-25 17:44:57', '2025-12-26 00:51:48', 5, 'BRG-20251225-0001', 2, NULL, 'dikembalikan', 'baik', NULL),
	(3, '2025-12-25 17:57:33', '2025-12-26 00:52:04', 5, 'BRG-20251225-0001', 1, NULL, 'dikembalikan', 'baik', NULL),
	(5, '2025-12-25 23:14:49', '2025-12-26 00:57:39', 7, 'BRG-20251225-0006', 1, NULL, 'dikembalikan', 'baik', NULL),
	(7, '2025-12-25 23:56:10', '2025-12-26 00:52:15', 7, 'BRG-20251225-0005', 1, 'Seminar KKN dan Hasil', 'dikembalikan', 'rusak ringan', NULL),
	(8, '2025-12-26 01:38:10', '2026-01-08 12:26:54', 5, 'BRG-20251225-0002', 1, 'Praktikum', 'dikembalikan', 'rusak ringan', 80000.00),
	(9, '2025-12-26 01:56:00', NULL, 5, 'BRG-20251225-0004', 1, 'Seminar KKN dan Hasil', 'menunggu_verifikasi', NULL, NULL),
	(10, '2026-01-05 10:49:00', NULL, 5, 'BRG-20251225-0004', 1, 'Seminar KKN dan Hasil', 'menunggu_verifikasi', NULL, NULL),
	(11, '2026-01-08 12:08:40', NULL, 5, 'BRG-20251225-0001', 1, 'Acara Seminar PKL', 'dipinjam', NULL, NULL);

-- Dumping structure for table sipb.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','petugas','peminjam') NOT NULL,
  `foto_profil` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table sipb.users: ~3 rows (approximately)
INSERT INTO `users` (`id`, `nama`, `username`, `password`, `role`, `foto_profil`) VALUES
	(4, 'Admin', 'admin', '$2y$10$I4aSncpBYMBn1Mul.5Zze.8eHDo5hCQQcwV6RgJJxIj.H1X9bUAzS', 'admin', NULL),
	(5, 'Baiq Agestia Cahya Ilami', 'baiqagestia', '$2y$10$U5uG0qzzoa6BWRepI9WeuumRiPUcXRderIjKfWxS7uOmG5wu0ys4q', 'peminjam', 'PROFIL_5_20251225155219_e2649846.jpg'),
	(6, 'Mahidin', 'mahidin', '$2y$10$JI70XK0PRoVddZln69mZzeMlGHmZxPbDa5oX25y75TiDT539E6aRe', 'petugas', NULL),
	(7, 'Winda sukro', 'windasukro', '$2y$10$Lc4H/gu4yJ06K8ff7uDs1eiVsNORcPru8tYwiACRM/gLT66Se0lwS', 'peminjam', 'PROFIL_7_20251225170751_4aaa70b8.png');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
