-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 12, 2026 at 03:49 AM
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
-- Database: `db_ppdb`
--

-- --------------------------------------------------------

--
-- Table structure for table `pendaftaran`
--

CREATE TABLE `pendaftaran` (
  `id` int(10) UNSIGNED NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `nisn` char(10) NOT NULL,
  `tempat_lahir` varchar(50) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL,
  `alamat` text NOT NULL,
  `asal_sekolah` varchar(100) NOT NULL,
  `no_hp` varchar(15) NOT NULL,
  `jurusan` enum('RPL','TKJ') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pendaftaran`
--

INSERT INTO `pendaftaran` (`id`, `nama_lengkap`, `nisn`, `tempat_lahir`, `tanggal_lahir`, `jenis_kelamin`, `alamat`, `asal_sekolah`, `no_hp`, `jurusan`, `created_at`, `updated_at`) VALUES
(1, 'Budi Santoso', '0012345678', 'Ponorogo', '2006-01-01', 'L', 'Jenangan', 'SMP NEGERI NGAWI EAST', '085784691260', 'RPL', '2026-12-12 02:16:08', '2026-12-12 02:16:08'),
(2, 'Ani Lestari', '1000000001', 'Madiun', '2010-01-10', 'P', 'Jl. Mawar 1', 'SMP Negeri 2 Madiun', '081300000001', 'RPL', '2026-12-12 02:19:47', '2026-12-12 02:19:47'),
(3, 'Bagas Pratama', '1000000002', 'Ponorogo', '2010-02-11', 'L', 'Jl. Melati 2', 'SMP Negeri 1 Ponorogo', '081300000002', 'TKJ', '2026-12-12 02:19:47', '2026-12-12 02:19:47'),
(4, 'Citra Dewi', '1000000003', 'Magetan', '2010-03-12', 'P', 'Jl. Kenanga 3', 'SMP Negeri 3 Magetan', '081300000003', 'RPL', '2026-12-12 02:19:47', '2026-12-12 02:19:47'),
(5, 'Dimas Saputra', '1000000004', 'Ponorogo', '2010-04-13', 'L', 'Jl. Anggrek 4', 'SMP Negeri 2 Ponorogo', '081300000004', 'TKJ', '2026-12-12 02:19:47', '2026-12-12 02:19:47'),
(6, 'Eka Putri', '1000000005', 'Ngawi', '2010-05-14', 'P', 'Jl. Dahlia 5', 'SMP Negeri 1 Ngawi', '081300000005', 'RPL', '2026-12-12 02:19:47', '2026-12-12 02:19:47'),
(7, 'Fajar Nugroho', '1000000006', 'Ponorogo', '2010-06-15', 'L', 'Jl. Flamboyan 6', 'SMP Negeri 3 Ponorogo', '081300000006', 'TKJ', '2026-12-12 02:19:47', '2026-12-12 02:19:47'),
(8, 'Gita Rahma', '1000000007', 'Madiun', '2010-07-16', 'P', 'Jl. Cempaka 7', 'SMP Negeri 1 Madiun', '081300000007', 'RPL', '2026-12-12 02:19:47', '2026-12-12 02:19:47'),
(9, 'Hendra Wijaya', '1000000008', 'Pacitan', '2010-08-17', 'L', 'Jl. Teratai 8', 'SMP Negeri 2 Pacitan', '081300000008', 'TKJ', '2026-12-12 02:19:47', '2026-12-12 02:19:47'),
(10, 'Indah Sari', '1000000009', 'Ponorogo', '2010-09-18', 'P', 'Jl. Sedap Malam 9', 'SMP Negeri 4 Ponorogo', '081300000009', 'RPL', '2026-12-12 02:19:47', '2026-12-12 02:19:47'),
(11, 'Joko Santoso', '1000000010', 'Trenggalek', '2010-10-19', 'L', 'Jl. Bougenville 10', 'SMP Negeri 1 Trenggalek', '081300000010', 'TKJ', '2026-12-12 02:19:47', '2026-12-12 02:19:47'),
(12, 'Kartika Sari', '1000000011', 'Ponorogo', '2010-11-20', 'P', 'Jl. Seruni 11', 'SMP Negeri 5 Ponorogo', '081300000011', 'RPL', '2026-12-12 02:19:47', '2026-12-12 02:19:47'),
(13, 'Lukman Hakim', '1000000012', 'Madiun', '2010-12-21', 'L', 'Jl. Wijaya Kusuma 12', 'SMP Negeri 3 Madiun', '081300000012', 'TKJ', '2026-12-12 02:19:47', '2026-12-12 02:19:47'),
(14, 'neo', '0321434432', 'OMAH', '2007-02-02', 'L', 'dwadaw', 'adsdaw', '0832423232', 'TKJ', '2026-12-12 02:26:08', '2026-12-12 02:26:08');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `role` enum('admin') NOT NULL DEFAULT 'admin',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `nama_lengkap`, `role`, `created_at`) VALUES
(1, 'admin', '$2y$10$tHnh3i.fB62mkltAOR.I8uiNMkL3RUJd9WwCwt0QNSGCsaCtqkZam', 'Administrator PPDB', 'admin', '2026-12-12 01:27:32'),
(2, 'operator', '$2y$10$HHqivoi0Ak54JhH3QwUKzeKvOduP3Xdi3DXvI0ICLnBai.oMbljge', 'Operator Sekolah', 'admin', '2026-12-12 01:27:32');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `pendaftaran`
--
ALTER TABLE `pendaftaran`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_pendaftaran_nisn` (`nisn`),
  ADD KEY `idx_pendaftaran_nama` (`nama_lengkap`),
  ADD KEY `idx_pendaftaran_jurusan` (`jurusan`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_users_username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `pendaftaran`
--
ALTER TABLE `pendaftaran`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
