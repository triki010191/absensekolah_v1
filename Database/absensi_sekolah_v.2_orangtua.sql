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


-- Dumping structure for table absensi_sekolah_v.2_orangtua.absen
CREATE TABLE IF NOT EXISTS `absen` (
  `absen_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `kelas_id` int NOT NULL,
  `tanggal` date NOT NULL,
  `jam_masuk` time NOT NULL,
  `jam_toleransi` time NOT NULL,
  `jam_pulang` time NOT NULL,
  `absen_in` varchar(20) NOT NULL,
  `absen_out` varchar(20) NOT NULL,
  `status_masuk` varchar(15) NOT NULL,
  `status_pulang` varchar(15) NOT NULL,
  `map_in` varchar(150) NOT NULL,
  `map_out` varchar(150) NOT NULL,
  `kehadiran` varchar(5) NOT NULL,
  `keterangan` text NOT NULL,
  PRIMARY KEY (`absen_id`)
) ENGINE=InnoDB AUTO_INCREMENT=105 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table absensi_sekolah_v.2_orangtua.absen: ~0 rows (approximately)
INSERT INTO `absen` (`absen_id`, `user_id`, `kelas_id`, `tanggal`, `jam_masuk`, `jam_toleransi`, `jam_pulang`, `absen_in`, `absen_out`, `status_masuk`, `status_pulang`, `map_in`, `map_out`, `kehadiran`, `keterangan`) VALUES
	(104, 1, 1, '2025-07-08', '07:30:00', '09:30:00', '09:30:00', '13:48:40', '00:00:00', 'Telat', '', '-6.3430126,108.350464', '-', 'Hadir', '-');

-- Dumping structure for table absensi_sekolah_v.2_orangtua.admin
CREATE TABLE IF NOT EXISTS `admin` (
  `admin_id` int NOT NULL AUTO_INCREMENT,
  `fullname` varchar(40) NOT NULL,
  `username` varchar(30) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(60) NOT NULL,
  `avatar` varchar(150) NOT NULL,
  `registrasi_date` date NOT NULL,
  `tanggal_login` datetime NOT NULL,
  `time` varchar(30) NOT NULL,
  `status` varchar(10) NOT NULL,
  `level` int NOT NULL,
  `ip` varchar(40) NOT NULL,
  `browser` varchar(40) NOT NULL,
  `active` varchar(2) NOT NULL,
  PRIMARY KEY (`admin_id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table absensi_sekolah_v.2_orangtua.admin: ~3 rows (approximately)
INSERT INTO `admin` (`admin_id`, `fullname`, `username`, `phone`, `email`, `password`, `avatar`, `registrasi_date`, `tanggal_login`, `time`, `status`, `level`, `ip`, `browser`, `active`) VALUES
	(1, 'Coki Widodo', 'Widodo', '089666665781', 'swidodo.com@gmail.com', '$2y$10$iUZpF3UFbPjH4U/zErn5I.mixtbptmapoRYp6tIi69MqTVqaNirRy', 'avatar-Widodo-1670038763.jpg', '2022-03-22', '2025-07-13 14:07:33', '1752390453', 'Online', 1, '1', 'Google Crome', 'Y'),
	(6, 'Intan Permata sari', 'Intan', '089666665781', 'intanpermatasari@gmail.com', '$2y$10$lIKR1cqN8kNusBU45zqvAuINgD.g9X3/2rDBC6qvjT4oejy1jP53S', 'avatar.jpg', '2022-12-01', '2022-12-03 10:22:26', '1670047459', 'Offline', 1, '::1', 'Google Chrome 107.0.0.0', 'Y'),
	(7, 'Intan', 'Intan', '083160901108', 'intanwidodo@gmail.com', '$2y$10$qcLhXtELoswkSi.j4xEwFuK76EgZdLLR7aDlOikwJyp16B1y.dKXS', 'avatar.jpg', '2023-07-07', '2023-07-07 05:08:01', '1688699281', 'Offline', 3, '::1', 'Google Chrome 114.0.0.0', 'Y');

-- Dumping structure for table absensi_sekolah_v.2_orangtua.chat
CREATE TABLE IF NOT EXISTS `chat` (
  `chat_id` int NOT NULL AUTO_INCREMENT,
  `orangtua_id` int NOT NULL,
  `admin_id` int NOT NULL,
  `pesan` text NOT NULL,
  `datetime` datetime NOT NULL,
  `status` varchar(10) NOT NULL,
  `status_user` varchar(5) NOT NULL,
  `status_parent` varchar(5) NOT NULL,
  `status_admin` varchar(5) NOT NULL,
  PRIMARY KEY (`chat_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table absensi_sekolah_v.2_orangtua.chat: ~4 rows (approximately)
INSERT INTO `chat` (`chat_id`, `orangtua_id`, `admin_id`, `pesan`, `datetime`, `status`, `status_user`, `status_parent`, `status_admin`) VALUES
	(1, 4, 1, 'malam', '2024-11-24 00:29:17', 'user', 'Y', '-', '-'),
	(2, 4, 1, 'hallo😁', '2024-12-01 23:05:43', 'user', 'Y', '-', '-'),
	(3, 4, 1, 'iya', '2024-12-01 23:06:00', 'admin', '-', '-', 'Y'),
	(4, 3, 1, 'Hallo', '2025-02-17 23:20:23', 'admin', '-', '-', 'Y');

-- Dumping structure for table absensi_sekolah_v.2_orangtua.chat_list
CREATE TABLE IF NOT EXISTS `chat_list` (
  `chat_list_id` int NOT NULL AUTO_INCREMENT,
  `orangtua_id` int NOT NULL,
  `admin_id` int NOT NULL,
  `datetime` datetime NOT NULL,
  PRIMARY KEY (`chat_list_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table absensi_sekolah_v.2_orangtua.chat_list: ~0 rows (approximately)
INSERT INTO `chat_list` (`chat_list_id`, `orangtua_id`, `admin_id`, `datetime`) VALUES
	(2, 3, 1, '2025-02-17 23:20:19');

-- Dumping structure for table absensi_sekolah_v.2_orangtua.izin
CREATE TABLE IF NOT EXISTS `izin` (
  `izin_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `tanggal` date NOT NULL,
  `tanggal_selesai` date NOT NULL,
  `files` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alasan` varchar(100) DEFAULT NULL,
  `keterangan` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `time` time NOT NULL,
  `date` date NOT NULL,
  `status` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`izin_id`)
) ENGINE=InnoDB AUTO_INCREMENT=45 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table absensi_sekolah_v.2_orangtua.izin: ~1 rows (approximately)
INSERT INTO `izin` (`izin_id`, `user_id`, `tanggal`, `tanggal_selesai`, `files`, `alasan`, `keterangan`, `time`, `date`, `status`) VALUES
	(43, 1, '2025-06-04', '2025-06-04', '', 'Izin', 'Alasan izin', '00:08:02', '2025-06-04', 'Y'),
	(44, 1, '2025-06-09', '2025-06-09', '', 'Sakit', 'Sakit ajah', '01:49:19', '2025-06-04', '-');

-- Dumping structure for table absensi_sekolah_v.2_orangtua.jadwal
CREATE TABLE IF NOT EXISTS `jadwal` (
  `jadwal_id` int NOT NULL AUTO_INCREMENT,
  `admin_id` int NOT NULL,
  `hari` varchar(20) NOT NULL,
  `status` varchar(10) NOT NULL,
  PRIMARY KEY (`jadwal_id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table absensi_sekolah_v.2_orangtua.jadwal: ~0 rows (approximately)

-- Dumping structure for table absensi_sekolah_v.2_orangtua.kartu_nama
CREATE TABLE IF NOT EXISTS `kartu_nama` (
  `kartu_id` int NOT NULL AUTO_INCREMENT,
  `nama` varchar(40) NOT NULL,
  `foto` varchar(100) NOT NULL,
  `active` varchar(5) NOT NULL,
  PRIMARY KEY (`kartu_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table absensi_sekolah_v.2_orangtua.kartu_nama: ~0 rows (approximately)
INSERT INTO `kartu_nama` (`kartu_id`, `nama`, `foto`, `active`) VALUES
	(2, 'Template 1', 'slider-2024-10-21-1729454466.jpg', 'Y');

-- Dumping structure for table absensi_sekolah_v.2_orangtua.kelas
CREATE TABLE IF NOT EXISTS `kelas` (
  `kelas_id` int NOT NULL AUTO_INCREMENT,
  `nama_kelas` varchar(40) NOT NULL,
  PRIMARY KEY (`kelas_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table absensi_sekolah_v.2_orangtua.kelas: ~3 rows (approximately)
INSERT INTO `kelas` (`kelas_id`, `nama_kelas`) VALUES
	(1, 'Kelas 1A'),
	(2, 'Kelas 1B'),
	(3, 'Kelas 2');

-- Dumping structure for table absensi_sekolah_v.2_orangtua.lain_lain
CREATE TABLE IF NOT EXISTS `lain_lain` (
  `lain_lain_id` int NOT NULL AUTO_INCREMENT,
  `nama` varchar(40) NOT NULL,
  `tipe` varchar(20) NOT NULL,
  PRIMARY KEY (`lain_lain_id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table absensi_sekolah_v.2_orangtua.lain_lain: ~5 rows (approximately)
INSERT INTO `lain_lain` (`lain_lain_id`, `nama`, `tipe`) VALUES
	(1, 'Asia/Jakarta', 'timezone'),
	(2, 'Asia/Makassar', 'timezone'),
	(3, 'Asia/Jayapura', 'timezone'),
	(4, 'Izin', 'izin'),
	(5, 'Sakit', 'izin');

-- Dumping structure for table absensi_sekolah_v.2_orangtua.level
CREATE TABLE IF NOT EXISTS `level` (
  `level_id` int NOT NULL AUTO_INCREMENT,
  `level_nama` varchar(20) NOT NULL,
  PRIMARY KEY (`level_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table absensi_sekolah_v.2_orangtua.level: ~3 rows (approximately)
INSERT INTO `level` (`level_id`, `level_nama`) VALUES
	(1, 'Superadmin'),
	(2, 'User'),
	(3, 'Guru');

-- Dumping structure for table absensi_sekolah_v.2_orangtua.libur
CREATE TABLE IF NOT EXISTS `libur` (
  `libur_id` int NOT NULL AUTO_INCREMENT,
  `libur_hari` varchar(20) NOT NULL,
  `active` varchar(5) NOT NULL,
  PRIMARY KEY (`libur_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table absensi_sekolah_v.2_orangtua.libur: ~3 rows (approximately)
INSERT INTO `libur` (`libur_id`, `libur_hari`, `active`) VALUES
	(1, 'Sabtu', 'N'),
	(2, 'Minggu', 'N'),
	(3, 'Jumat', 'Y');

-- Dumping structure for table absensi_sekolah_v.2_orangtua.libur_nasional
CREATE TABLE IF NOT EXISTS `libur_nasional` (
  `libur_nasional_id` int NOT NULL AUTO_INCREMENT,
  `libur_tanggal` date NOT NULL,
  `keterangan` varchar(60) NOT NULL,
  PRIMARY KEY (`libur_nasional_id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table absensi_sekolah_v.2_orangtua.libur_nasional: ~2 rows (approximately)
INSERT INTO `libur_nasional` (`libur_nasional_id`, `libur_tanggal`, `keterangan`) VALUES
	(1, '2023-08-17', 'Hari Kemerdakaan Indonesia'),
	(7, '2023-11-30', 'Hari Guru');

-- Dumping structure for table absensi_sekolah_v.2_orangtua.lokasi
CREATE TABLE IF NOT EXISTS `lokasi` (
  `lokasi_id` int NOT NULL AUTO_INCREMENT,
  `lokasi_nama` varchar(30) NOT NULL,
  `lokasi_alamat` text NOT NULL,
  `lokasi_latitude` varchar(100) NOT NULL,
  `lokasi_longitude` varchar(100) NOT NULL,
  `lokasi_radius` varchar(20) NOT NULL,
  `lokasi_qrcode` varchar(100) NOT NULL,
  `lokasi_tanggal` date NOT NULL,
  `lokasi_jam_mulai` time NOT NULL,
  `lokasi_jam_selesai` time NOT NULL,
  `lokasi_status` varchar(2) NOT NULL,
  PRIMARY KEY (`lokasi_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table absensi_sekolah_v.2_orangtua.lokasi: ~0 rows (approximately)
INSERT INTO `lokasi` (`lokasi_id`, `lokasi_nama`, `lokasi_alamat`, `lokasi_latitude`, `lokasi_longitude`, `lokasi_radius`, `lokasi_qrcode`, `lokasi_tanggal`, `lokasi_jam_mulai`, `lokasi_jam_selesai`, `lokasi_status`) VALUES
	(2, 'S-widodo.com', 'Jl. Rizai kedaton bandar lampung', '-6.343002164981415', '108.35042942175369', '4000', '7FFB1668764933', '2022-11-18', '16:48:53', '16:48:53', 'Y');

-- Dumping structure for table absensi_sekolah_v.2_orangtua.modul
CREATE TABLE IF NOT EXISTS `modul` (
  `modul_id` int NOT NULL AUTO_INCREMENT,
  `modul_nama` varchar(45) NOT NULL,
  PRIMARY KEY (`modul_id`)
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table absensi_sekolah_v.2_orangtua.modul: ~15 rows (approximately)
INSERT INTO `modul` (`modul_id`, `modul_nama`) VALUES
	(1, 'Siswa'),
	(2, 'Siswa Tidak Aktif'),
	(3, 'Lokasi'),
	(5, 'Kelas'),
	(6, 'Waktu'),
	(7, 'Jadwal Piket'),
	(8, 'Libur'),
	(9, 'Izin'),
	(10, 'Laporan'),
	(11, 'Pengarutan Web'),
	(13, 'Admin'),
	(14, 'Hak Akses'),
	(15, 'Wali Murid/Orang Tua'),
	(16, 'ID CARD'),
	(17, 'Template WhatsApp');

-- Dumping structure for table absensi_sekolah_v.2_orangtua.orangtua
CREATE TABLE IF NOT EXISTS `orangtua` (
  `orangtua_id` int NOT NULL AUTO_INCREMENT,
  `nama_lengkap` varchar(70) NOT NULL,
  `email` varchar(70) NOT NULL,
  `username` varchar(40) NOT NULL,
  `password` varchar(150) NOT NULL,
  `tempat_lahir` varchar(50) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `jenis_kelamin` varchar(20) NOT NULL,
  `telp` varchar(20) NOT NULL,
  `kelas` int NOT NULL,
  `user_id` int NOT NULL,
  `alamat` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `avatar` varchar(100) NOT NULL,
  `tanggal_registrasi` date NOT NULL,
  `tanggal_login` date NOT NULL,
  `time` varchar(50) NOT NULL DEFAULT '',
  `ip` varchar(20) NOT NULL,
  `browser` varchar(30) NOT NULL,
  `status` varchar(10) NOT NULL,
  PRIMARY KEY (`orangtua_id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table absensi_sekolah_v.2_orangtua.orangtua: ~2 rows (approximately)
INSERT INTO `orangtua` (`orangtua_id`, `nama_lengkap`, `email`, `username`, `password`, `tempat_lahir`, `tanggal_lahir`, `jenis_kelamin`, `telp`, `kelas`, `user_id`, `alamat`, `avatar`, `tanggal_registrasi`, `tanggal_login`, `time`, `ip`, `browser`, `status`) VALUES
	(3, 'Wali Murid', 'swidodo.com@gmail.com', 'Widodo', '$2y$10$O7jyoOnvxUaTIicGTWqGeu9ud/iMbo9SfCOtnB9a2EsWzub4PFyGS', 'Kudus', '2024-10-10', 'Perempuan', '6289666665781', 1, 1, 'Bandar Lampung', 'aboutsjpg.jpg', '2024-10-10', '2024-10-10', '00:00:00', '::1', 'Google Chrome 129.0.0.0', 'Offline'),
	(5, 'werwerwe', 'rewrwe@gmail.com', '123456', '$2y$10$NyPjRFeMpSZzU/474cagyO06hxaGjnsA/zz8KixUtqTN9N/63YnXu', 'Kudus', '2025-07-13', '', '', 1, 1, '', '', '2025-07-13', '2025-07-13', '1752390832', '::1', 'Google Chrome 138.0.0.0', 'Offline');

-- Dumping structure for table absensi_sekolah_v.2_orangtua.role
CREATE TABLE IF NOT EXISTS `role` (
  `role_id` int NOT NULL AUTO_INCREMENT,
  `level_id` int NOT NULL,
  `modul_id` int NOT NULL,
  `lihat` varchar(5) NOT NULL,
  `modifikasi` varchar(5) NOT NULL,
  `hapus` varchar(5) NOT NULL,
  PRIMARY KEY (`role_id`)
) ENGINE=InnoDB AUTO_INCREMENT=43 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table absensi_sekolah_v.2_orangtua.role: ~24 rows (approximately)
INSERT INTO `role` (`role_id`, `level_id`, `modul_id`, `lihat`, `modifikasi`, `hapus`) VALUES
	(2, 1, 2, 'Y', 'Y', 'Y'),
	(5, 1, 5, 'Y', 'Y', 'Y'),
	(11, 1, 11, 'Y', 'Y', 'Y'),
	(13, 1, 13, 'Y', 'Y', 'Y'),
	(14, 1, 14, 'Y', 'Y', 'Y'),
	(16, 2, 2, 'Y', 'Y', 'Y'),
	(19, 2, 5, 'Y', 'Y', 'Y'),
	(25, 2, 11, 'Y', 'Y', 'Y'),
	(27, 2, 13, 'Y', 'N', 'N'),
	(28, 2, 14, 'Y', 'N', 'N'),
	(29, 1, 3, 'Y', 'Y', 'Y'),
	(30, 3, 9, 'Y', 'Y', 'Y'),
	(31, 1, 6, 'Y', 'Y', 'Y'),
	(32, 1, 7, 'Y', 'Y', 'Y'),
	(33, 1, 8, 'Y', 'Y', 'Y'),
	(34, 1, 9, 'Y', 'Y', 'Y'),
	(35, 1, 10, 'Y', 'Y', 'Y'),
	(36, 3, 10, 'Y', 'Y', 'Y'),
	(37, 2, 7, 'Y', 'Y', 'Y'),
	(38, 1, 1, 'Y', 'Y', 'Y'),
	(39, 1, 15, 'Y', 'Y', 'Y'),
	(40, 1, 16, 'Y', 'Y', 'Y'),
	(41, 1, 17, 'Y', 'Y', 'Y'),
	(42, 1, 18, 'Y', 'Y', 'Y');

-- Dumping structure for table absensi_sekolah_v.2_orangtua.setting
CREATE TABLE IF NOT EXISTS `setting` (
  `site_id` int NOT NULL AUTO_INCREMENT,
  `site_name` varchar(50) NOT NULL,
  `site_phone` char(12) NOT NULL,
  `site_address` text NOT NULL,
  `site_owner` varchar(50) NOT NULL,
  `site_logo` varchar(100) NOT NULL,
  `site_favicon` varchar(60) NOT NULL,
  `site_kop` varchar(150) NOT NULL,
  `site_url` varchar(100) NOT NULL,
  `site_email` varchar(30) NOT NULL,
  `gmail_host` varchar(50) NOT NULL,
  `gmail_username` varchar(30) NOT NULL,
  `gmail_password` varchar(50) NOT NULL,
  `gmail_port` varchar(10) NOT NULL,
  `gmail_active` varchar(5) NOT NULL,
  `google_client_id` varchar(150) NOT NULL,
  `google_client_secret` varchar(150) NOT NULL,
  `google_client_active` varchar(5) NOT NULL,
  `timezone` varchar(40) NOT NULL,
  `tipe_absen` varchar(10) NOT NULL,
  `mulai_absen_masuk` time NOT NULL,
  `mulai_absen_pulang` time NOT NULL,
  PRIMARY KEY (`site_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table absensi_sekolah_v.2_orangtua.setting: ~0 rows (approximately)
INSERT INTO `setting` (`site_id`, `site_name`, `site_phone`, `site_address`, `site_owner`, `site_logo`, `site_favicon`, `site_kop`, `site_url`, `site_email`, `gmail_host`, `gmail_username`, `gmail_password`, `gmail_port`, `gmail_active`, `google_client_id`, `google_client_secret`, `google_client_active`, `timezone`, `tipe_absen`, `mulai_absen_masuk`, `mulai_absen_pulang`) VALUES
	(1, 'App. Absensi Siswa', '083160901108', 'Jl. Zainal Bidin Labuhan Ratu gg. Harapan 1 No 18', 'Widodo', 'sw-logoweb.png', 'sw-favicon.png', 'kop.jpg', 'http://localhost/aplikasi/Absensi-sekolah', 'swidodo.com@gmail.com', 'smtp.gmail.com', 'swidodo.com@gmail.com', 'uppaqftddopetqbw', '465', 'N', '---', '----', 'Y', 'Asia/Jakarta', 'qrcode', '20:00:00', '21:00:00');

-- Dumping structure for table absensi_sekolah_v.2_orangtua.slider
CREATE TABLE IF NOT EXISTS `slider` (
  `slider_id` int NOT NULL AUTO_INCREMENT,
  `slider_nama` varchar(50) NOT NULL,
  `slider_url` varchar(50) NOT NULL,
  `foto` varchar(150) NOT NULL,
  `active` varchar(5) NOT NULL,
  PRIMARY KEY (`slider_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table absensi_sekolah_v.2_orangtua.slider: ~2 rows (approximately)
INSERT INTO `slider` (`slider_id`, `slider_nama`, `slider_url`, `foto`, `active`) VALUES
	(1, 'Slider 1', '#', '2022-11-29-1669693034.jpg', 'Y'),
	(3, 'SLIDER 2', '#', 'slider-2024-11-22-1732260994.jpg', 'Y');

-- Dumping structure for table absensi_sekolah_v.2_orangtua.statistik
CREATE TABLE IF NOT EXISTS `statistik` (
  `statistik_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `jumlah` varchar(20) NOT NULL,
  `date` date NOT NULL,
  PRIMARY KEY (`statistik_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table absensi_sekolah_v.2_orangtua.statistik: ~2 rows (approximately)
INSERT INTO `statistik` (`statistik_id`, `user_id`, `jumlah`, `date`) VALUES
	(1, 12, '2', '2023-06-28'),
	(2, 2, '1', '2023-06-28');

-- Dumping structure for table absensi_sekolah_v.2_orangtua.tahun_pelajaran
CREATE TABLE IF NOT EXISTS `tahun_pelajaran` (
  `tahun_pelajaran_id` int NOT NULL AUTO_INCREMENT,
  `tahun_mulai` year NOT NULL,
  `tahun_selesai` year NOT NULL,
  `status` varchar(5) NOT NULL,
  PRIMARY KEY (`tahun_pelajaran_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table absensi_sekolah_v.2_orangtua.tahun_pelajaran: ~0 rows (approximately)
INSERT INTO `tahun_pelajaran` (`tahun_pelajaran_id`, `tahun_mulai`, `tahun_selesai`, `status`) VALUES
	(1, '2023', '2024', 'Y');

-- Dumping structure for table absensi_sekolah_v.2_orangtua.user
CREATE TABLE IF NOT EXISTS `user` (
  `user_id` int NOT NULL AUTO_INCREMENT,
  `nisn` varchar(25) NOT NULL,
  `rfid` varchar(30) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(120) NOT NULL,
  `nama_lengkap` varchar(70) NOT NULL,
  `tempat_lahir` varchar(30) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `jenis_kelamin` varchar(10) NOT NULL,
  `kelas` varchar(20) NOT NULL,
  `lokasi` int NOT NULL,
  `alamat` text NOT NULL,
  `telp` varchar(15) NOT NULL,
  `avatar` varchar(160) NOT NULL,
  `tanggal_registrasi` datetime NOT NULL,
  `tanggal_login` datetime NOT NULL,
  `time` varchar(30) NOT NULL,
  `ip` varchar(30) NOT NULL,
  `browser` varchar(40) NOT NULL,
  `status` varchar(15) NOT NULL,
  `active` varchar(2) NOT NULL,
  PRIMARY KEY (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table absensi_sekolah_v.2_orangtua.user: ~2 rows (approximately)
INSERT INTO `user` (`user_id`, `nisn`, `rfid`, `email`, `password`, `nama_lengkap`, `tempat_lahir`, `tanggal_lahir`, `jenis_kelamin`, `kelas`, `lokasi`, `alamat`, `telp`, `avatar`, `tanggal_registrasi`, `tanggal_login`, `time`, `ip`, `browser`, `status`, `active`) VALUES
	(1, '1234567812345678', '6745674', 'swidodo.com@gmail.com', '$2y$10$JwCSHbbuiqvOjChlRK.SQ.nFv3owIMGAt62Gbc1mikbt0eSGIMG5C', 'Widodo', 'Kudus', '1991-08-07', 'Laki-laki', '1', 2, 'Jl, Zainal abidin labuhan ratu Bandar Lampung', '6283160901108', 'avatar67b4bc1f148ca1.06590286.jpg', '2023-06-23 00:00:00', '2025-07-08 13:22:58', '1751955778', '', '', 'Online', 'Y'),
	(20, '1234567', '', 'sample@gmail.com', '$2y$10$mp1.AJSNjtQLiFlzXfg0q.wOQLDOVevffUL3cCIIePnw26gtPk13e', 'Sample', 'Kudus', '1970-01-01', 'Laki-laki', '1', 2, 'Lampung', '83160901108', 'avatar.jpg', '2025-02-19 20:57:34', '2025-02-19 20:57:34', '1739973454', '::1', 'Google Chrome 133.0.0.0', 'Offline', 'Y');

-- Dumping structure for table absensi_sekolah_v.2_orangtua.waktu
CREATE TABLE IF NOT EXISTS `waktu` (
  `waktu_id` int NOT NULL AUTO_INCREMENT,
  `hari` varchar(15) NOT NULL,
  `jam_masuk` time NOT NULL,
  `jam_telat` time NOT NULL,
  `jam_pulang` time NOT NULL,
  `active` varchar(5) NOT NULL,
  PRIMARY KEY (`waktu_id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table absensi_sekolah_v.2_orangtua.waktu: ~7 rows (approximately)
INSERT INTO `waktu` (`waktu_id`, `hari`, `jam_masuk`, `jam_telat`, `jam_pulang`, `active`) VALUES
	(1, 'Senin', '07:30:00', '07:40:00', '13:00:00', 'Y'),
	(2, 'Selasa', '07:30:00', '09:30:00', '09:30:00', 'Y'),
	(3, 'Rabu', '07:30:00', '09:30:00', '12:30:00', 'Y'),
	(4, 'Kamis', '07:30:00', '09:30:00', '15:30:00', 'Y'),
	(5, 'Jumat', '07:30:00', '09:30:00', '09:30:00', 'N'),
	(6, 'Sabtu', '07:30:00', '09:30:00', '09:30:00', 'Y'),
	(7, 'Minggu', '08:58:00', '08:58:00', '14:58:00', 'Y');

-- Dumping structure for table absensi_sekolah_v.2_orangtua.whatsapp_api
CREATE TABLE IF NOT EXISTS `whatsapp_api` (
  `whatsapp_api_id` int NOT NULL AUTO_INCREMENT,
  `phone` varchar(15) NOT NULL,
  `token` varchar(200) NOT NULL,
  `domain_server` varchar(150) NOT NULL,
  `whatsapp_tipe` varchar(20) NOT NULL,
  `active` varchar(5) NOT NULL,
  PRIMARY KEY (`whatsapp_api_id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table absensi_sekolah_v.2_orangtua.whatsapp_api: ~2 rows (approximately)
INSERT INTO `whatsapp_api` (`whatsapp_api_id`, `phone`, `token`, `domain_server`, `whatsapp_tipe`, `active`) VALUES
	(1, '6285725709919', 'vEH7Dm665WpMBmifCVoCT2Xvn6Bty8bbe5dK37oKWnwXIeEqF70OD76', 'https://bdg.wablas.com/api/v2/send-message', 'wablas', 'Y'),
	(2, '628813993416', 'a81suncJufTbPrYm8RBqXf75QdE1Qq', 'https://sart.54r.my.id/send-message', 'universal', 'N');

-- Dumping structure for table absensi_sekolah_v.2_orangtua.whatsapp_pesan
CREATE TABLE IF NOT EXISTS `whatsapp_pesan` (
  `whatsapp_pesan_id` int NOT NULL AUTO_INCREMENT,
  `pembukaan` varchar(70) NOT NULL,
  `pesan_masuk` text NOT NULL,
  `penutupan` varchar(70) NOT NULL,
  `pesan_pulang` text NOT NULL,
  PRIMARY KEY (`whatsapp_pesan_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table absensi_sekolah_v.2_orangtua.whatsapp_pesan: ~0 rows (approximately)
INSERT INTO `whatsapp_pesan` (`whatsapp_pesan_id`, `pembukaan`, `pesan_masuk`, `penutupan`, `pesan_pulang`) VALUES
	(1, 'Assalamualaikum warahmatullahi wabarakatuh', 'Terimakasih sudah absen masuk, selamat belajar', 'Waalaikumsalam warahmatullahi wabarakatuh', 'Terimakasih sudah absen pulang, sampai ketemu besok kembali.');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
