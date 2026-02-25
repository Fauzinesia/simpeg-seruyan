-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Oct 24, 2025 at 08:12 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_simpeg`
--

-- --------------------------------------------------------

--
-- Table structure for table `tb_bidang`
--

CREATE TABLE `tb_bidang` (
  `id_bidang` int NOT NULL,
  `nama_bidang` varchar(100) NOT NULL,
  `keterangan` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tb_bidang`
--

INSERT INTO `tb_bidang` (`id_bidang`, `nama_bidang`, `keterangan`) VALUES
(1, 'Umum dan Kepegawaian', 'Bidang Umum dan Kepegawaian'),
(2, 'Tata Pemerintahan', 'Bidang Tata Pemerintahan'),
(3, 'Hukum Humas Organisasi', 'Bidang Humas');

-- --------------------------------------------------------

--
-- Table structure for table `tb_gaji`
--

CREATE TABLE `tb_gaji` (
  `id_gaji` int NOT NULL,
  `id_pegawai` int NOT NULL,
  `bulan` varchar(20) DEFAULT NULL,
  `tahun` year DEFAULT NULL,
  `gaji_pokok` decimal(15,2) DEFAULT '0.00',
  `tunjangan` decimal(15,2) DEFAULT '0.00',
  `potongan` decimal(15,2) DEFAULT '0.00',
  `total_gaji` decimal(15,2) GENERATED ALWAYS AS (((`gaji_pokok` + `tunjangan`) - `potongan`)) STORED,
  `status_pembayaran` enum('Dibayar','Belum Dibayar') DEFAULT 'Belum Dibayar',
  `tanggal_pembayaran` date DEFAULT NULL,
  `metode_pembayaran` varchar(50) DEFAULT NULL,
  `keterangan` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tb_gaji`
--

INSERT INTO `tb_gaji` (`id_gaji`, `id_pegawai`, `bulan`, `tahun`, `gaji_pokok`, `tunjangan`, `potongan`, `status_pembayaran`, `tanggal_pembayaran`, `metode_pembayaran`, `keterangan`) VALUES
(2, 12, 'October', 2025, '1200000.00', '0.00', '0.00', 'Dibayar', '2025-10-23', 'Tunai', 'TUNAI oleh bendahara');

-- --------------------------------------------------------

--
-- Table structure for table `tb_pangkat`
--

CREATE TABLE `tb_pangkat` (
  `id_pangkat` int NOT NULL,
  `nama_pangkat` varchar(100) NOT NULL,
  `golongan` varchar(10) DEFAULT NULL,
  `status_berlaku` enum('PNS','PPPK') DEFAULT 'PNS',
  `keterangan` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tb_pangkat`
--

INSERT INTO `tb_pangkat` (`id_pangkat`, `nama_pangkat`, `golongan`, `status_berlaku`, `keterangan`) VALUES
(1, 'Penata Muda', 'III/a', 'PNS', NULL),
(2, 'Penata Muda Tingkat I', 'III/b', 'PNS', NULL),
(3, 'Penata Muda Tingkat ', 'III/c', 'PNS', '');

-- --------------------------------------------------------

--
-- Table structure for table `tb_pegawai`
--

CREATE TABLE `tb_pegawai` (
  `id_pegawai` int NOT NULL,
  `nip` varchar(30) DEFAULT NULL,
  `nama` varchar(100) NOT NULL,
  `tempat_lahir` varchar(100) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `jenis_kelamin` enum('L','P') DEFAULT NULL,
  `status_kepegawaian` enum('PNS','PPPK','Honorer') NOT NULL,
  `jabatan` varchar(100) DEFAULT NULL,
  `id_bidang` int DEFAULT NULL,
  `id_pangkat` int DEFAULT NULL,
  `tmt` date DEFAULT NULL,
  `masa_kerja` varchar(50) DEFAULT NULL,
  `pendidikan_terakhir` varchar(100) DEFAULT NULL,
  `alamat` text,
  `no_hp` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `status_aktif` enum('Aktif','Nonaktif') DEFAULT 'Aktif',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tb_pegawai`
--

INSERT INTO `tb_pegawai` (`id_pegawai`, `nip`, `nama`, `tempat_lahir`, `tanggal_lahir`, `jenis_kelamin`, `status_kepegawaian`, `jabatan`, `id_bidang`, `id_pangkat`, `tmt`, `masa_kerja`, `pendidikan_terakhir`, `alamat`, `no_hp`, `email`, `foto`, `status_aktif`, `created_at`, `updated_at`) VALUES
(12, '0', 'Audelia Dwi Idfryani', 'Muara Teweh', '2003-12-12', 'P', 'Honorer', 'Staff', 2, NULL, '2020-12-12', '', 'S1', 'Jalan Trans Kalimantan', '08222728281883', 'cobacoba@gmail.com', '1760924450_ChatGPT Image Oct 19, 2025, 09_43_56 PM.png', 'Aktif', '2025-10-20 01:40:50', '2025-10-20 01:40:50');

-- --------------------------------------------------------

--
-- Table structure for table `tb_pengguna`
--

CREATE TABLE `tb_pengguna` (
  `id_pengguna` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) DEFAULT NULL,
  `role` enum('Admin','Pegawai') DEFAULT 'Pegawai',
  `id_pegawai` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tb_pengguna`
--

INSERT INTO `tb_pengguna` (`id_pengguna`, `username`, `password`, `nama_lengkap`, `role`, `id_pegawai`, `created_at`) VALUES
(1, 'admin', '$2y$10$VPAIjOZmvxYkd3prka988Ozn/MO6tb7KvnLIecPNT8xRsLf6SB7rW', 'Administrator', 'Admin', NULL, '2025-10-19 12:48:57'),
(9, 'audelia', '$2y$10$KIG9kNdyqgCETOVmGyu.5.HU48ynkya6IQfhTKypvTYIFTRaUCRTy', 'Audelia Dwi Idfryani', 'Pegawai', 12, '2025-10-20 01:41:13');

-- --------------------------------------------------------

--
-- Table structure for table `tb_penilaian_pegawai`
--

CREATE TABLE `tb_penilaian_pegawai` (
  `id_penilaian` int NOT NULL,
  `id_pegawai` int NOT NULL,
  `periode` varchar(20) DEFAULT NULL,
  `kedisiplinan` int DEFAULT NULL,
  `kinerja` int DEFAULT NULL,
  `perilaku` int DEFAULT NULL,
  `total_nilai` int GENERATED ALWAYS AS (((`kedisiplinan` + `kinerja`) + `perilaku`)) STORED,
  `kategori` enum('Sangat Baik','Baik','Cukup','Kurang') DEFAULT NULL,
  `evaluator` varchar(100) DEFAULT NULL,
  `catatan` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tb_penilaian_pegawai`
--

INSERT INTO `tb_penilaian_pegawai` (`id_penilaian`, `id_pegawai`, `periode`, `kedisiplinan`, `kinerja`, `perilaku`, `kategori`, `evaluator`, `catatan`) VALUES
(2, 12, '2025-10', 100, 100, 100, 'Sangat Baik', 'KABID KEPEGAWAIAN', 'BAGUS');

-- --------------------------------------------------------

--
-- Table structure for table `tb_surat`
--

CREATE TABLE `tb_surat` (
  `id_surat` int NOT NULL,
  `jenis_surat` enum('Masuk','Keluar') NOT NULL,
  `nomor_surat` varchar(100) DEFAULT NULL,
  `tanggal_surat` date DEFAULT NULL,
  `tanggal_terima` date DEFAULT NULL,
  `asal_surat` varchar(150) DEFAULT NULL,
  `tujuan_surat` varchar(150) DEFAULT NULL,
  `perihal` varchar(255) DEFAULT NULL,
  `isi_surat` text,
  `file_surat` varchar(255) DEFAULT NULL,
  `penandatangan` varchar(100) DEFAULT NULL,
  `status_disposisi` enum('Belum','Sudah') DEFAULT 'Belum',
  `keterangan` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tb_surat`
--

INSERT INTO `tb_surat` (`id_surat`, `jenis_surat`, `nomor_surat`, `tanggal_surat`, `tanggal_terima`, `asal_surat`, `tujuan_surat`, `perihal`, `isi_surat`, `file_surat`, `penandatangan`, `status_disposisi`, `keterangan`, `created_at`, `updated_at`) VALUES
(4, 'Masuk', '002/ST/ASET/06/2025', '2025-10-15', '2025-10-20', 'PC PMII', '', 'STUDI BANDING', '', '1760922612_hasil-plagiarisme-Budaya dan Identitas Bangsa (PMII Batola).pdf', '', 'Sudah', 'ffsfgsg', '2025-10-20 01:10:12', '2025-10-20 01:10:12'),
(5, 'Keluar', '002.BPKPSDM/2025', '2025-10-20', '2025-10-20', '', 'Kades', 'adkjsad', ' djwdjowjk', '1760922670_Pergerakan masa Depan Untuk Batola.pdf', 'udin', 'Belum', 'dwd', '2025-10-20 01:11:10', '2025-10-20 01:11:10');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tb_bidang`
--
ALTER TABLE `tb_bidang`
  ADD PRIMARY KEY (`id_bidang`);

--
-- Indexes for table `tb_gaji`
--
ALTER TABLE `tb_gaji`
  ADD PRIMARY KEY (`id_gaji`),
  ADD KEY `id_pegawai` (`id_pegawai`);

--
-- Indexes for table `tb_pangkat`
--
ALTER TABLE `tb_pangkat`
  ADD PRIMARY KEY (`id_pangkat`);

--
-- Indexes for table `tb_pegawai`
--
ALTER TABLE `tb_pegawai`
  ADD PRIMARY KEY (`id_pegawai`),
  ADD KEY `id_bidang` (`id_bidang`),
  ADD KEY `id_pangkat` (`id_pangkat`);

--
-- Indexes for table `tb_pengguna`
--
ALTER TABLE `tb_pengguna`
  ADD PRIMARY KEY (`id_pengguna`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `id_pegawai` (`id_pegawai`);

--
-- Indexes for table `tb_penilaian_pegawai`
--
ALTER TABLE `tb_penilaian_pegawai`
  ADD PRIMARY KEY (`id_penilaian`),
  ADD KEY `id_pegawai` (`id_pegawai`);

--
-- Indexes for table `tb_surat`
--
ALTER TABLE `tb_surat`
  ADD PRIMARY KEY (`id_surat`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tb_bidang`
--
ALTER TABLE `tb_bidang`
  MODIFY `id_bidang` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tb_gaji`
--
ALTER TABLE `tb_gaji`
  MODIFY `id_gaji` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tb_pangkat`
--
ALTER TABLE `tb_pangkat`
  MODIFY `id_pangkat` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tb_pegawai`
--
ALTER TABLE `tb_pegawai`
  MODIFY `id_pegawai` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `tb_pengguna`
--
ALTER TABLE `tb_pengguna`
  MODIFY `id_pengguna` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `tb_penilaian_pegawai`
--
ALTER TABLE `tb_penilaian_pegawai`
  MODIFY `id_penilaian` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tb_surat`
--
ALTER TABLE `tb_surat`
  MODIFY `id_surat` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tb_gaji`
--
ALTER TABLE `tb_gaji`
  ADD CONSTRAINT `tb_gaji_ibfk_1` FOREIGN KEY (`id_pegawai`) REFERENCES `tb_pegawai` (`id_pegawai`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tb_pegawai`
--
ALTER TABLE `tb_pegawai`
  ADD CONSTRAINT `tb_pegawai_ibfk_1` FOREIGN KEY (`id_bidang`) REFERENCES `tb_bidang` (`id_bidang`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `tb_pegawai_ibfk_2` FOREIGN KEY (`id_pangkat`) REFERENCES `tb_pangkat` (`id_pangkat`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `tb_pengguna`
--
ALTER TABLE `tb_pengguna`
  ADD CONSTRAINT `tb_pengguna_ibfk_1` FOREIGN KEY (`id_pegawai`) REFERENCES `tb_pegawai` (`id_pegawai`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tb_penilaian_pegawai`
--
ALTER TABLE `tb_penilaian_pegawai`
  ADD CONSTRAINT `tb_penilaian_pegawai_ibfk_1` FOREIGN KEY (`id_pegawai`) REFERENCES `tb_pegawai` (`id_pegawai`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
