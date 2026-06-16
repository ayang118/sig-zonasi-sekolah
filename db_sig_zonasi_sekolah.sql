-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Versi server:                 8.4.3 - MySQL Community Server - GPL
-- OS Server:                    Win64
-- HeidiSQL Versi:               12.8.0.6908
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Membuang struktur basisdata untuk db_sig_zonasi_sekolah
CREATE DATABASE IF NOT EXISTS `db_sig_zonasi_sekolah` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `db_sig_zonasi_sekolah`;

-- membuang struktur untuk table db_sig_zonasi_sekolah.admin
CREATE TABLE IF NOT EXISTS `admin` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama_admin` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Membuang data untuk tabel db_sig_zonasi_sekolah.admin: ~0 rows (lebih kurang)
INSERT INTO `admin` (`id`, `nama_admin`, `username`, `password`, `created_at`) VALUES
	(1, 'Administrator', 'admin', '0192023a7bbd73250516f069df18b500', '2026-06-08 15:39:11');

-- membuang struktur untuk table db_sig_zonasi_sekolah.pengaturan
CREATE TABLE IF NOT EXISTS `pengaturan` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama_pengaturan` varchar(100) DEFAULT NULL,
  `nilai_pengaturan` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Membuang data untuk tabel db_sig_zonasi_sekolah.pengaturan: ~0 rows (lebih kurang)
INSERT INTO `pengaturan` (`id`, `nama_pengaturan`, `nilai_pengaturan`) VALUES
	(1, 'radius_default', '3');

-- membuang struktur untuk table db_sig_zonasi_sekolah.pengecekan
CREATE TABLE IF NOT EXISTS `pengecekan` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama_siswa` varchar(100) NOT NULL,
  `alamat` text NOT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `sekolah_terdekat` varchar(150) DEFAULT NULL,
  `jarak` double DEFAULT NULL,
  `radius_zonasi` double DEFAULT NULL,
  `status_zonasi` enum('MASUK ZONASI','DI LUAR ZONASI') DEFAULT NULL,
  `tanggal` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Membuang data untuk tabel db_sig_zonasi_sekolah.pengecekan: ~4 rows (lebih kurang)
INSERT INTO `pengecekan` (`id`, `nama_siswa`, `alamat`, `latitude`, `longitude`, `sekolah_terdekat`, `jarak`, `radius_zonasi`, `status_zonasi`, `tanggal`) VALUES
	(1, 'Riska Halijah', 'Jl Mawar', -6.58783914, 106.78770488, 'SMK Muhammadiyah Bogor', 0.031365198041802, 3, 'MASUK ZONASI', '2026-06-08 16:11:01'),
	(2, 'Diva Amelia', 'Jl Semeru', -6.58845149, 106.78370476, 'SMKS YZA 3 Bogor', 0.11128861732713, 3, 'MASUK ZONASI', '2026-06-08 16:27:39'),
	(3, 'Oktavia Rahma Tiara', 'SMKS Yktb 2 Bogor, Jalan DR. Sumeru, Menteng, Bogor Barat, Bogor, Jawa Barat, 16111, Indonesia', -6.58979400, 106.78581900, 'SMKS Al Ghazaly', 0.14014923435373, 3, 'MASUK ZONASI', '2026-06-13 12:30:15'),
	(4, 'Syahrin Henidar', 'Kedung Badak, Tanah Sareal, Bogor, Jawa Barat, 16164, Indonesia', -6.56526395, 106.79236140, 'SMK Muhammadiyah Bogor', 2.551389051825, 3, 'MASUK ZONASI', '2026-06-13 14:57:04'),
	(5, 'Layla Muthi Fariha', 'Anyar, Leuwinutug, Citeureup, Bogor, Jawa Barat, 16810, Indonesia', -6.51413558, 106.86476420, 'SMKS PGRI 2 Bogor', 10.014598272346, 3, 'DI LUAR ZONASI', '2026-06-13 14:57:52');

-- membuang struktur untuk table db_sig_zonasi_sekolah.sekolah
CREATE TABLE IF NOT EXISTS `sekolah` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama_sekolah` varchar(150) NOT NULL,
  `npsn` varchar(20) DEFAULT NULL,
  `jenjang` varchar(20) DEFAULT 'SMK',
  `alamat` text,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `radius_zonasi` double DEFAULT '3',
  `foto` varchar(255) DEFAULT 'default.jpg',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Membuang data untuk tabel db_sig_zonasi_sekolah.sekolah: ~12 rows (lebih kurang)
INSERT INTO `sekolah` (`id`, `nama_sekolah`, `npsn`, `jenjang`, `alamat`, `latitude`, `longitude`, `radius_zonasi`, `foto`, `created_at`) VALUES
	(1, 'SMKN 3 Bogor', NULL, 'SMK', 'Jl. Raya Pajajaran No. 84, Bogor Tengah', -6.58342555, 106.80648662, 3, 'default.jpg', '2026-06-08 15:40:57'),
	(2, 'SMK Global Indonesia', NULL, 'SMK', 'Jl. Kantor Batu No. 31, Bogor Tengah', -6.59846302, 106.79279597, 3, 'default.jpg', '2026-06-08 15:40:57'),
	(3, 'SMKS Al Ghazaly', NULL, 'SMK', 'Jl. Cempaka No. 06, Bogor Tengah', -6.58980460, 106.78455027, 3, 'default.jpg', '2026-06-08 15:40:57'),
	(4, 'SMKS Bina Insan Cita', NULL, 'SMK', 'Jl. Lodaya I No. 57, Bogor Tengah', -6.59267901, 106.80623244, 3, 'default.jpg', '2026-06-08 15:40:57'),
	(5, 'SMKS Bina Sejahtera 1 Bogor', NULL, 'SMK', 'Jl. Sindangsari No. 5, Bogor Tengah', -6.59151069, 106.78072837, 3, 'default.jpg', '2026-06-08 15:40:57'),
	(6, 'SMKS Bina Sejahtera 2 Bogor', NULL, 'SMK', 'Jl. Ledeng Sindangsari No. 5, Bogor Tengah', -6.58922768, 106.78275747, 3, 'default.jpg', '2026-06-08 15:40:57'),
	(7, 'SMKS PGRI 2 Bogor', NULL, 'SMK', 'Jl. Raya Pajajaran, Bogor Tengah', -6.58460131, 106.80830649, 3, 'default.jpg', '2026-06-08 15:40:57'),
	(8, 'SMKS Taruna Andigha', NULL, 'SMK', 'Jl. Veteran No. 46, Bogor Tengah', -6.59512121, 106.78565101, 3, 'default.jpg', '2026-06-08 15:40:57'),
	(9, 'SMKS Widaya Ananda', NULL, 'SMK', 'Jl. Suryakencana No. 121, Bogor Tengah', -6.60641232, 106.80122297, 3, 'default.jpg', '2026-06-08 15:40:57'),
	(10, 'SMKS Ranti Mula Bogor', NULL, 'SMK', 'Jl. Suryakencana, Bogor Tengah', -6.61040634, 106.80407472, 3, 'default.jpg', '2026-06-08 15:40:57'),
	(11, 'SMKS YZA 3 Bogor', NULL, 'SMK', 'Jl. Dr. Semeru, Bogor Tengah', -6.58745204, 106.78375784, 3, 'default.jpg', '2026-06-08 15:40:57'),
	(12, 'SMK Muhammadiyah Bogor', NULL, 'SMK', 'Jl. Merdeka, Bogor Tengah', -6.58779351, 106.78798509, 3, 'default.jpg', '2026-06-08 15:40:57');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
