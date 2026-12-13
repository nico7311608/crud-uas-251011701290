-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.0.30 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.1.0.6537
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

-- Dumping data for table db_uas_251011701290.parkir: ~7 rows (approximately)
INSERT INTO `parkir` (`id_parkir`, `gambar`, `nomor_plat`, `jenis_kendaraan`, `nama_pemilik`, `jam_masuk`, `jam_keluar`, `created_at`, `updated_at`) VALUES
	(1, 'parkir/NFsiC089UHuC2wM26LASjo1Ua3hVPvTHROe5hzqR.jpg', 'B 1234 ABC', 'Motor', 'Nico', '2026-12-12 08:30:00', '2026-12-12 10:30:00', '2026-12-12 09:30:06', '2026-12-12 10:50:03'),
	(8, 'parkir/NekGJiQoDChr0mnwwFab1gngEc6rmQOxgI6AO4Hm.jpg', 'B 2345 GG', 'Motor', 'JOJO', '2026-12-11 09:30:00', '2026-12-11 10:30:00', '2026-12-12 10:51:25', '2026-12-12 10:51:25'),
	(9, 'parkir/6Vzwn43N2iY9W8iGuSr0FlgYElxhGwAWAxTn1lFR.jpg', 'B 1234 ABC', 'Mobil', 'KOKO', '2026-12-10 12:30:00', '2026-12-10 14:30:00', '2026-12-12 10:52:37', '2026-12-12 10:52:37'),
	(10, 'parkir/m3iaAgWAGIFR1ApRrZANhJxbANQJwIKKDMzkjS7Z.webp', 'B 2345 GG', 'Mobil', 'Nico', '2026-12-11 01:30:00', NULL, '2026-12-12 10:54:02', '2026-12-12 12:08:03'),
	(11, 'parkir/UIDY6gGbIFYOqE6BEMsdDTKB7Bkgvggjf6FC13X5.jpg', 'B 1234 ABC', 'Truk', 'JOJO', '2026-12-12 10:30:00', '2026-12-12 11:30:00', '2026-12-12 10:55:14', '2026-12-12 10:55:14'),
	(12, 'parkir/9rfm0Iw23thmHEiL1nqMgSQ9VlcDIiyw34NteW0h.jpg', 'B 2345 GG', 'Truk', 'KIJO', '2026-11-10 11:30:00', '2026-11-10 13:30:00', '2026-12-12 10:56:18', '2026-12-12 10:56:18'),
	(13, 'parkir/z2vnaHay3iSgneWSDOSPcLb5Y5enzJSn8nuo6Urk.jpg', 'B 1234 ABC', 'Bus', 'KIKO', '2026-10-09 07:30:00', '2026-10-09 09:30:00', '2026-12-12 10:57:28', '2026-12-12 10:57:28');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
