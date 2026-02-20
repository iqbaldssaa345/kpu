-- phpMyAdmin SQL Dump
-- version 4.9.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Feb 18, 2026 at 09:08 AM
-- Server version: 8.0.17
-- PHP Version: 7.3.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `quickcount_pilkada`
--

-- --------------------------------------------------------

--
-- Table structure for table `kandidat`
--

CREATE TABLE `kandidat` (
  `id` int(11) NOT NULL,
  `nama_kandidat` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `nomor_urut` int(11) NOT NULL,
  `keterangan` text COLLATE utf8mb4_general_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kandidat`
--

INSERT INTO `kandidat` (`id`, `nama_kandidat`, `nomor_urut`, `keterangan`, `created_at`) VALUES
(1, 'Paslon 1', 1, 'Program pembangunan daerah', '2026-02-18 08:39:30'),
(2, 'Paslon 2', 2, 'Program ekonomi dan kesejahteraan', '2026-02-18 08:39:30'),
(3, 'Paslon 3', 3, 'Program pelayanan publik', '2026-02-18 08:39:30');

-- --------------------------------------------------------

--
-- Table structure for table `slider`
--

CREATE TABLE `slider` (
  `id` int(11) NOT NULL,
  `judul` varchar(150) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `gambar` varchar(200) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `posisi` enum('atas','bawah') COLLATE utf8mb4_general_ci DEFAULT NULL,
  `status` enum('aktif','nonaktif') COLLATE utf8mb4_general_ci DEFAULT 'aktif',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `suara`
--

CREATE TABLE `suara` (
  `id` int(11) NOT NULL,
  `id_kandidat` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL DEFAULT '0',
  `tanggal` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `suara`
--

INSERT INTO `suara` (`id`, `id_kandidat`, `jumlah`, `tanggal`) VALUES
(1, 1, 120, '2026-02-18 08:39:30'),
(2, 2, 95, '2026-02-18 08:39:30'),
(3, 3, 30, '2026-02-18 08:39:30'),
(4, 1, 140, '2026-02-18 08:39:30'),
(5, 2, 110, '2026-02-18 08:39:30'),
(6, 3, 40, '2026-02-18 08:39:30');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `username` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `role` enum('admin','petugas','pengunjung') COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `username`, `password`, `role`, `created_at`) VALUES
(1, 'Administrator Sistem', 'admin', '0192023a7bbd73250516f069df18b500', 'admin', '2026-02-18 08:39:30'),
(2, 'Petugas TPS', 'petugas', '570c396b3fc856eceb8aa7357f32af1a', 'petugas', '2026-02-18 08:39:30'),
(3, 'Pengunjung Website', 'user', '6ad14ba9986e3615423dfca256d04e3f', 'pengunjung', '2026-02-18 08:39:30');

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_total_suara`
-- (See below for the actual view)
--
CREATE TABLE `v_total_suara` (
`id` int(11)
,`nama_kandidat` varchar(100)
,`nomor_urut` int(11)
,`total_suara` decimal(32,0)
);

-- --------------------------------------------------------

--
-- Structure for view `v_total_suara`
--
DROP TABLE IF EXISTS `v_total_suara`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_total_suara`  AS  select `k`.`id` AS `id`,`k`.`nama_kandidat` AS `nama_kandidat`,`k`.`nomor_urut` AS `nomor_urut`,ifnull(sum(`s`.`jumlah`),0) AS `total_suara` from (`kandidat` `k` left join `suara` `s` on((`k`.`id` = `s`.`id_kandidat`))) group by `k`.`id` ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `kandidat`
--
ALTER TABLE `kandidat`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `slider`
--
ALTER TABLE `slider`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `suara`
--
ALTER TABLE `suara`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_suara_kandidat` (`id_kandidat`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `kandidat`
--
ALTER TABLE `kandidat`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `slider`
--
ALTER TABLE `slider`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `suara`
--
ALTER TABLE `suara`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `suara`
--
ALTER TABLE `suara`
  ADD CONSTRAINT `fk_kandidat` FOREIGN KEY (`id_kandidat`) REFERENCES `kandidat` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
