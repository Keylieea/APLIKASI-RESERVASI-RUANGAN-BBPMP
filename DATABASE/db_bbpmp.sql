-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 14, 2025 at 08:20 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_bbpmp`
--

-- --------------------------------------------------------

--
-- Table structure for table `akun`
--

CREATE TABLE `akun` (
  `id` int(11) NOT NULL,
  `username` varchar(100) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL,
  `role` enum('admin','pengguna') NOT NULL DEFAULT 'pengguna'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `akun`
--

INSERT INTO `akun` (`id`, `username`, `password`, `role`) VALUES
(9, 'user', '$2y$10$vxvNTW915O5mZ2bzNdcaXeGwAiTnnqjjNCjJVu/8sWJEnodLIgpra', 'pengguna'),
(10, '1', '$2y$10$sKbA5/Kh2FD/35DENj1A1u/DgERT8WEz7utYiMI9Tx7sXh/XQwlAy', 'pengguna'),
(11, 'adit', '$2y$10$QGqR3mnWnoLluFA4hfLazOtzHmKcaKZa7ey5SQi5rPeqrsm3QzTze', 'pengguna'),
(12, 'yuxi', '$2y$10$W05LrszhPSSqwiD2Xt53g.vnhQdtGIu1dxHy/PUewRNHT6YZmb6uS', 'pengguna'),
(13, 'riski', '$2y$10$Otj2cpzNWAxzIDol0dusde6a8vG65aKGYdhTSeKCLcIOFlqxO7.Dy', 'admin'),
(14, 'admin', '$2y$10$DqFJUWwzcyAcC/j3fi/89.K0./YDCBp2l7QxeR0wlxbYQjnrCgy9a', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `reservasi`
--

CREATE TABLE `reservasi` (
  `id` int(11) NOT NULL,
  `Nama` varchar(225) NOT NULL,
  `NoHP` varchar(225) NOT NULL,
  `Email` varchar(225) NOT NULL,
  `NamaKegiatan` varchar(225) NOT NULL,
  `Pengusul` varchar(225) NOT NULL,
  `Namainstansi` varchar(225) NOT NULL,
  `Alamat` varchar(225) NOT NULL,
  `TanggalAwal` varchar(255) NOT NULL,
  `TanggalAkhir` varchar(255) NOT NULL,
  `WaktuAwal` varchar(255) NOT NULL,
  `WaktuAkhir` varchar(255) NOT NULL,
  `JenisUsulan` varchar(225) NOT NULL,
  `Ruangan` varchar(255) DEFAULT NULL,
  `status` enum('pending','proses','disetujui','ditolak') DEFAULT 'pending',
  `lampiran` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reservasi`
--

INSERT INTO `reservasi` (`id`, `Nama`, `NoHP`, `Email`, `NamaKegiatan`, `Pengusul`, `Namainstansi`, `Alamat`, `TanggalAwal`, `TanggalAkhir`, `WaktuAwal`, `WaktuAkhir`, `JenisUsulan`, `Ruangan`, `status`, `lampiran`) VALUES
(62, 'AMBAKI', '0887388738', 'ambakihama@gmail.com', 'Ambivasi', 'Pribadi', 'BUMN', 'weside', '2025-08-13', '2025-08-14', '10:15', '23:15', 'internal', 'KELAS D', 'pending', '1755054956_data_reservasi.pdf'),
(63, 'SAMBADIT', '12176127671', 'testing@gmail.com', 'mabar', 'Organisasi', 'rumadi and the gang', 'SPRADHAHD', '2025-08-13', '2025-08-14', '10:19', '22:19', 'eksternal/umum', 'AULA TANGKUBAN PARAHU', 'disetujui', ''),
(64, 'Yupi', '08814432131', 'domba@gmail.com', 'domba2 kuring', 'Pribadi', 'BUMN', 'Kampung Naga', '2025-07-30', '2025-07-31', '14:39', '15:41', 'internal', 'MESS 1', 'disetujui', '');

-- --------------------------------------------------------

--
-- Table structure for table `ruangan`
--

CREATE TABLE `ruangan` (
  `id_ruangan` int(11) NOT NULL,
  `nama_ruangan` varchar(100) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `photo` longblob DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ruangan`
--

INSERT INTO `ruangan` (`id_ruangan`, `nama_ruangan`, `deskripsi`, `photo`) VALUES
(30, 'AULA TANGKUBAN PARAHU', '🪑 Tanpa meja: 250 kursi\r\n🪑 Dengan meja: 120 kursi', 0x363839343066333161306434325f41756c612e6a7067),
(31, 'KELAS A', '👥 Maksimal 40 orang dengan meja & kursi', 0x363839326265313636653662665f6b656c61732e6a706567),
(32, 'KELAS B', '👥 Maksimal 40 orang dengan meja & kursi', 0x363839326265336334316639665f6b656c61732e6a706567),
(33, 'MESS 1', '🛏️ 2 orang per kamar\r\n📞 Info lebih lanjut: hubungi Bagian Informasi', 0x363839326265373530613362625f6d6573732064616e20617372616d612e6a7067),
(41, 'KELAS C', '👥 Maksimal 40 orang dengan meja & kursi', 0x363839353564653839313063375f363839326265336334316639665f6b656c61732e6a706567),
(42, 'KELAS D', '👥 Maksimal 40 orang dengan meja & kursi', 0x363839353565316139643736635f363839326265336334316639665f6b656c61732e6a706567);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `akun`
--
ALTER TABLE `akun`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reservasi`
--
ALTER TABLE `reservasi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ruangan`
--
ALTER TABLE `ruangan`
  ADD PRIMARY KEY (`id_ruangan`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `akun`
--
ALTER TABLE `akun`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `reservasi`
--
ALTER TABLE `reservasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=65;

--
-- AUTO_INCREMENT for table `ruangan`
--
ALTER TABLE `ruangan`
  MODIFY `id_ruangan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
