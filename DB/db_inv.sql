-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 05, 2024 at 01:51 AM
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
-- Database: `db_inv`
--

-- --------------------------------------------------------

--
-- Table structure for table `detail_pinjam`
--

CREATE TABLE `detail_pinjam` (
  `id_detail_pinjam` int(11) NOT NULL,
  `id_peminjam` int(11) NOT NULL,
  `id_inventaris` varchar(10) DEFAULT NULL,
  `jumlah` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `inventaris`
--

CREATE TABLE `inventaris` (
  `id_inventaris` varchar(10) NOT NULL,
  `nama` varchar(225) NOT NULL,
  `kondisi` varchar(225) NOT NULL,
  `keterangan` varchar(225) NOT NULL,
  `jumlah` varchar(225) NOT NULL,
  `id_jenis` int(11) NOT NULL,
  `tanggal_register` date NOT NULL,
  `id_ruang` int(11) NOT NULL,
  `kode_inventaris` varchar(225) NOT NULL,
  `id_petugas` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `inventaris`
--

INSERT INTO `inventaris` (`id_inventaris`, `nama`, `kondisi`, `keterangan`, `jumlah`, `id_jenis`, `tanggal_register`, `id_ruang`, `kode_inventaris`, `id_petugas`) VALUES
('BRG-01', 'Kabel VGA', 'Sangat Baik', 'Tersedia', '8', 1, '2024-09-01', 1, 'INV-003', 1),
('BRG-02', 'Infocus', 'Sangat Baik', 'Tersedia', '7', 1, '2024-09-01', 1, 'INV-002', 1),
('BRG-03', 'VGA GTX 1660 TI', 'Sangat Baik', 'Tersedia', '5', 1, '2024-09-01', 2, 'INV-001', 1);

--
-- Triggers `inventaris`
--
DELIMITER $$
CREATE TRIGGER `before_insert_inventaris` BEFORE INSERT ON `inventaris` FOR EACH ROW BEGIN
  DECLARE next_id INT;
  DECLARE next_id_str VARCHAR(10);
  
  -- Ambil nilai tertinggi dari ID yang sudah ada
  SELECT IFNULL(MAX(CAST(SUBSTRING(`id_inventaris`, 5) AS UNSIGNED)), 0) + 1 INTO next_id
  FROM `inventaris`;

  -- Formatkan nilai ID berikutnya dengan awalan 'BRG-' dan nomor urut
  SET next_id_str = CONCAT('BRG-', LPAD(next_id, 2, '0'));

  -- Set nilai ID untuk baris yang akan dimasukkan
  SET NEW.`id_inventaris` = next_id_str;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `jenis`
--

CREATE TABLE `jenis` (
  `id_jenis` int(11) NOT NULL,
  `nama_jenis` varchar(225) NOT NULL,
  `kode_jenis` varchar(225) NOT NULL,
  `keterangan` varchar(225) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jenis`
--

INSERT INTO `jenis` (`id_jenis`, `nama_jenis`, `kode_jenis`, `keterangan`) VALUES
(1, 'Perlengkapan LAB Komputer', 'JNS-01', 'baik'),
(3, 'Alat Belajar', 'JNS-002', 'Alat Belajar');

-- --------------------------------------------------------

--
-- Table structure for table `pegawai`
--

CREATE TABLE `pegawai` (
  `id_pegawai` int(11) NOT NULL,
  `nama_pegawai` varchar(225) NOT NULL,
  `nip` varchar(225) NOT NULL,
  `alamat` varchar(225) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pegawai`
--

INSERT INTO `pegawai` (`id_pegawai`, `nama_pegawai`, `nip`, `alamat`) VALUES
(1, 'Ahmad', '1232443', 'bengkong'),
(2, 'Juanda', '573563856', 'Bengkong Polisi');

-- --------------------------------------------------------

--
-- Table structure for table `peminjam`
--

CREATE TABLE `peminjam` (
  `id_peminjam` int(11) NOT NULL,
  `tanggal_peminjam` date NOT NULL,
  `tanggal_kembali` date NOT NULL,
  `status_peminjam` varchar(225) NOT NULL,
  `nama_peminjam` varchar(225) NOT NULL,
  `kelas` varchar(225) NOT NULL,
  `id_petugas` int(11) NOT NULL,
  `status_konfirmasi` enum('Pending','Dikonfirmasi','Ditolak','Dikembalikan') DEFAULT 'Pending',
  `nama_pegawai` varchar(225) DEFAULT NULL,
  `nama_barang` varchar(225) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `peminjam`
--

INSERT INTO `peminjam` (`id_peminjam`, `tanggal_peminjam`, `tanggal_kembali`, `status_peminjam`, `nama_peminjam`, `kelas`, `id_petugas`, `status_konfirmasi`, `nama_pegawai`, `nama_barang`) VALUES
(31, '2024-09-04', '2024-09-04', 'dipinjamkan', 'zetta', 'XI PPLG 2', 1, 'Dikonfirmasi', 'Ahmad', 'Infocus'),
(32, '2024-09-04', '2024-09-04', 'dipinjamkan', 'ceres', 'XI PPLG 1', 6, 'Dikonfirmasi', 'Juanda', 'Kabel VGA'),
(33, '2024-09-04', '2024-09-05', 'belum dipinjam', 'zetta', 'XI PPLG 2', 1, 'Ditolak', 'Ahmad', 'Kabel VGA');

-- --------------------------------------------------------

--
-- Table structure for table `petugas`
--

CREATE TABLE `petugas` (
  `id_petugas` int(11) NOT NULL,
  `username` varchar(225) NOT NULL,
  `password` varchar(225) NOT NULL,
  `nama_petugas` varchar(225) NOT NULL,
  `level` enum('admin','operator','peminjam','') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `petugas`
--

INSERT INTO `petugas` (`id_petugas`, `username`, `password`, `nama_petugas`, `level`) VALUES
(1, 'zetta', 'zetta', 'zetta', 'peminjam'),
(2, 'kaela', 'kaela', 'kaela', 'operator'),
(4, 'kobo', 'kobo', 'kobo', 'admin'),
(6, 'ceres', 'ceres', 'ceres', 'peminjam'),
(7, 'ceres', 'ceres', 'ceres', 'peminjam');

-- --------------------------------------------------------

--
-- Table structure for table `ruang`
--

CREATE TABLE `ruang` (
  `id_ruang` int(11) NOT NULL,
  `nama_ruang` varchar(225) NOT NULL,
  `kode_ruang` varchar(225) NOT NULL,
  `keterangan` varchar(225) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ruang`
--

INSERT INTO `ruang` (`id_ruang`, `nama_ruang`, `kode_ruang`, `keterangan`) VALUES
(1, 'XI PPLG 2', 'PPLG', 'kelas terbaik'),
(2, 'XI PPLG 1', 'PPLG', 'kelas terbaik'),
(3, 'XII PPLG 02', 'PPLG', 'kelas terbaik abad ini');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `detail_pinjam`
--
ALTER TABLE `detail_pinjam`
  ADD PRIMARY KEY (`id_detail_pinjam`);

--
-- Indexes for table `inventaris`
--
ALTER TABLE `inventaris`
  ADD PRIMARY KEY (`id_inventaris`);

--
-- Indexes for table `jenis`
--
ALTER TABLE `jenis`
  ADD PRIMARY KEY (`id_jenis`);

--
-- Indexes for table `pegawai`
--
ALTER TABLE `pegawai`
  ADD PRIMARY KEY (`id_pegawai`);

--
-- Indexes for table `peminjam`
--
ALTER TABLE `peminjam`
  ADD PRIMARY KEY (`id_peminjam`);

--
-- Indexes for table `petugas`
--
ALTER TABLE `petugas`
  ADD PRIMARY KEY (`id_petugas`);

--
-- Indexes for table `ruang`
--
ALTER TABLE `ruang`
  ADD PRIMARY KEY (`id_ruang`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `detail_pinjam`
--
ALTER TABLE `detail_pinjam`
  MODIFY `id_detail_pinjam` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jenis`
--
ALTER TABLE `jenis`
  MODIFY `id_jenis` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `pegawai`
--
ALTER TABLE `pegawai`
  MODIFY `id_pegawai` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `peminjam`
--
ALTER TABLE `peminjam`
  MODIFY `id_peminjam` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `petugas`
--
ALTER TABLE `petugas`
  MODIFY `id_petugas` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `ruang`
--
ALTER TABLE `ruang`
  MODIFY `id_ruang` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
