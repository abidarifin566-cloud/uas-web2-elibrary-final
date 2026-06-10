-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 28, 2026 at 09:54 AM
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
-- Database: `elibrary`
--

CREATE DATABASE IF NOT EXISTS `elibrary` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `elibrary`;

-- --------------------------------------------------------
-- DROP semua tabel (urutan anak → induk agar tidak error FK)
-- --------------------------------------------------------

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `denda`;
DROP TABLE IF EXISTS `peminjaman`;
DROP TABLE IF EXISTS `anggota`;
DROP TABLE IF EXISTS `buku`;
DROP TABLE IF EXISTS `kategori`;
DROP TABLE IF EXISTS `users`;
SET FOREIGN_KEY_CHECKS = 1;

-- --------------------------------------------------------

--
-- Table structure for table `anggota`
--

CREATE TABLE `anggota` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `no_anggota` varchar(20) NOT NULL,
  `nama` varchar(150) NOT NULL,
  `tgl_daftar` date NOT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `telepon` varchar(20) DEFAULT NULL,
  `status` enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `anggota`
--

INSERT INTO `anggota` (`id`, `user_id`, `no_anggota`, `nama`, `tgl_daftar`, `alamat`, `telepon`, `status`) VALUES
(1, 2, 'AGT-0001', 'siswa', '2024-01-10', 'Jakarta', '081200000001', 'aktif'),
(2, 3, 'AGT-0002', 'Rizky Fadhilah', '2024-02-01', 'Jakarta Selatan', '081200000002', 'aktif'),
(3, 4, 'AGT-0003', 'Kenzie Alvaro', '2024-02-15', 'Bandung', '081200000003', 'aktif'),
(4, 5, 'AGT-0004', 'Alesha Nara', '2024-03-01', 'Surabaya', '081200000004', 'aktif'),
(5, 6, 'AGT-0005', 'Khalisa Yumna', '2024-03-10', 'Yogyakarta', '081200000005', 'aktif'),
(6, 7, 'AGT-0006', 'Farhan Maulana', '2024-04-01', 'Makassar', '081200000006', 'aktif');

-- --------------------------------------------------------

--
-- Table structure for table `buku`
--

CREATE TABLE `buku` (
  `id` int(11) NOT NULL,
  `kategori_id` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `pengarang` varchar(150) NOT NULL,
  `penerbit` varchar(150) NOT NULL,
  `tahun_terbit` year(4) NOT NULL,
  `isbn` varchar(30) NOT NULL,
  `stok` int(11) NOT NULL DEFAULT 0,
  `cover` varchar(500) DEFAULT NULL,
  `sinopsis` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `buku`
--

INSERT INTO `buku` (`id`, `kategori_id`, `judul`, `pengarang`, `penerbit`, `tahun_terbit`, `isbn`, `stok`, `cover`, `sinopsis`) VALUES
(1, 1, 'Merawat Luka Batin', 'dr. Jiemi Ardian', 'Gramedia', '2022', '9786020661520', 7, 'merawatlukabatin.jpeg', 'Panduan kesehatan mental untuk memahami dan menyembuhkan luka batin.'),
(2, 2, 'Atomic Habits', 'James Clear', 'Gramedia', '2021', '9786020633176', 7, 'atomichabits.jpeg', 'Perubahan kecil yang memberikan hasil luar biasa dalam membangun kebiasaan.'),
(3, 3, 'Logika Pemrograman Python', 'Abdul Kadir', 'Andi', '2022', '9786230002274', 5, 'logikapython.jpeg', 'Panduan belajar Python dari dasar hingga mahir.'),
(4, 5, 'Rich Dad Poor Dad', 'Robert T. Kiyosaki', 'Gramedia', '2021', '9786020333175', 10, 'richdapoordad.jpeg', 'Pelajaran finansial dari dua ayah dengan sudut pandang berbeda.'),
(5, 6, 'Laskar Pelangi', 'Andrea Hirata', 'Bentang Pustaka', '2005', '9789793062792', 6, 'laskarpelangi.jpeg', 'Novel tentang semangat dan mimpi anak-anak dari Belitung.'),
(6, 6, 'Bumi Manusia', 'Pramoedya Ananta Toer', 'Lentera Dipantara', '2005', '9799731232', 3, 'bumimanusia.jpeg', 'Novel sejarah era kolonial Belanda, kisah Minke dan Nyai Ontosoroh.'),
(7, 7, 'The Alchemist', 'Paulo Coelho', 'Gramedia', '2006', '9789792253498', 5, 'thealchemist.jpeg', 'Kisah perjalanan Santiago mengejar mimpinya menemukan harta karun.'),
(8, 4, 'Sapiens', 'Yuval Noah Harari', 'KPG', '2017', '9786024244163', 3, 'sapiens.jpeg', 'Riwayat singkat umat manusia dari zaman batu hingga era modern.'),
(9, 3, 'Clean Code', 'Robert C. Martin', 'Prentice Hall', '2008', '9780132350884', 4, 'thecleancoder.jpeg', 'Panduan menulis kode yang bersih, mudah dibaca, dan mudah dipelihara.'),
(10, 4, 'The 7 Habits', 'Stephen R. Covey', 'Binarupa Aksara', '2013', '9789797874121', 3, 'the7habits.jpeg', '7 kebiasaan manusia yang sangat efektif untuk kehidupan pribadi dan profesional.'),
(11, 1, 'Ikigai', 'Hector Garcia', 'Gramedia', '2019', '9786020617640', 5, 'ikigai.jpeg', 'Rahasia orang Jepang untuk hidup bahagia, sehat, dan panjang umur.'),
(12, 2, 'Zero to One', 'Peter Thiel', 'Gramedia', '2015', '9786020319728', 4, 'zerotoone.jpeg', 'Catatan tentang startup dan cara membangun masa depan.');

-- --------------------------------------------------------

--
-- Table structure for table `denda`
--

CREATE TABLE `denda` (
  `id` int(11) NOT NULL,
  `peminjaman_id` int(11) NOT NULL,
  `hari_terlambat` int(11) NOT NULL DEFAULT 0,
  `total_denda` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status_bayar` enum('belum','sudah') NOT NULL DEFAULT 'belum',
  `tgl_bayar` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `denda`
--

INSERT INTO `denda` (`id`, `peminjaman_id`, `hari_terlambat`, `total_denda`, `status_bayar`, `tgl_bayar`, `created_at`) VALUES
(1, 2, 4, 4000.00, 'sudah', NULL, '2026-05-16 04:06:09'),
(2, 5, 2, 2000.00, 'sudah', NULL, '2026-05-16 04:06:09'),
(3, 8, 3, 3000.00, 'belum', NULL, '2026-05-16 04:06:09'),
(4, 12, 2, 2000.00, 'sudah', NULL, '2026-05-16 04:06:09'),
(5, 14, 2, 2000.00, 'sudah', NULL, '2026-05-16 04:06:09'),
(6, 18, 3, 3000.00, 'belum', NULL, '2026-05-16 04:06:09'),
(7, 21, 2, 2000.00, 'belum', NULL, '2026-05-16 04:06:09'),
(8, 24, 5, 5000.00, 'sudah', NULL, '2026-05-16 04:06:09');

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id` int(11) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id`, `nama_kategori`, `deskripsi`) VALUES
(1, 'Kesehatan', 'Buku kesehatan dan medis'),
(2, 'Bisnis & Kewirausahaan', 'Bisnis, startup, dan manajemen'),
(3, 'Teknologi Informasi', 'Programming, AI, dan teknologi'),
(4, 'Pengembangan Diri', 'Motivasi, produktivitas, dan psikologi'),
(5, 'Keuangan & Investasi', 'Finansial, investasi, dan ekonomi'),
(6, 'Sastra Indonesia', 'Novel dan karya sastra penulis Indonesia'),
(7, 'Sastra Dunia', 'Novel dan karya sastra internasional');

-- --------------------------------------------------------

--
-- Table structure for table `peminjaman`
--

CREATE TABLE `peminjaman` (
  `id` int(11) NOT NULL,
  `anggota_id` int(11) NOT NULL,
  `buku_id` int(11) NOT NULL,
  `tgl_pinjam` date NOT NULL,
  `tgl_kembali` date DEFAULT NULL,
  `tgl_due` date NOT NULL,
  `status` enum('dipinjam','dikembalikan','terlambat') NOT NULL DEFAULT 'dipinjam',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `peminjaman`
--

INSERT INTO `peminjaman` (`id`, `anggota_id`, `buku_id`, `tgl_pinjam`, `tgl_kembali`, `tgl_due`, `status`, `created_at`) VALUES
(1, 1, 3, '2026-03-01', '2026-03-13', '2026-03-14', 'dikembalikan', '2026-05-16 04:06:09'),
(2, 2, 5, '2026-03-03', '2026-03-20', '2026-03-16', 'terlambat', '2026-05-16 04:06:09'),
(3, 3, 7, '2026-03-05', '2026-03-17', '2026-03-18', 'dikembalikan', '2026-05-16 04:06:09'),
(4, 4, 1, '2026-03-07', '2026-03-19', '2026-03-20', 'dikembalikan', '2026-05-16 04:06:09'),
(5, 5, 9, '2026-03-10', '2026-03-25', '2026-03-23', 'terlambat', '2026-05-16 04:06:09'),
(6, 6, 2, '2026-03-12', '2026-03-24', '2026-03-25', 'dikembalikan', '2026-05-16 04:06:09'),
(7, 1, 11, '2026-03-15', '2026-03-27', '2026-03-28', 'dikembalikan', '2026-05-16 04:06:09'),
(8, 2, 4, '2026-03-17', '2026-04-02', '2026-03-30', 'terlambat', '2026-05-16 04:06:09'),
(9, 3, 6, '2026-03-20', '2026-04-01', '2026-04-02', 'dikembalikan', '2026-05-16 04:06:09'),
(10, 4, 8, '2026-03-22', '2026-04-03', '2026-04-04', 'dikembalikan', '2026-05-16 04:06:09'),
(11, 5, 10, '2026-03-25', '2026-04-06', '2026-04-07', 'dikembalikan', '2026-05-16 04:06:09'),
(12, 6, 12, '2026-03-28', '2026-04-12', '2026-04-10', 'terlambat', '2026-05-16 04:06:09'),
(13, 1, 1, '2026-04-01', '2026-04-13', '2026-04-14', 'dikembalikan', '2026-05-16 04:06:09'),
(14, 2, 2, '2026-04-05', '2026-04-20', '2026-04-18', 'terlambat', '2026-05-16 04:06:09'),
(15, 3, 3, '2026-04-10', '2026-04-22', '2026-04-23', 'dikembalikan', '2026-05-16 04:06:09'),
(16, 4, 4, '2026-04-15', NULL, '2026-04-28', 'dipinjam', '2026-05-16 04:06:09'),
(17, 5, 5, '2026-04-20', NULL, '2026-05-03', 'dipinjam', '2026-05-16 04:06:09'),
(18, 1, 6, '2026-04-22', '2026-05-08', '2026-05-05', 'terlambat', '2026-05-16 04:06:09'),
(19, 2, 7, '2026-04-25', '2026-05-07', '2026-05-08', 'dikembalikan', '2026-05-16 04:06:09'),
(20, 3, 8, '2026-04-27', '2026-05-09', '2026-05-10', 'dikembalikan', '2026-05-16 04:06:09'),
(21, 4, 9, '2026-04-28', '2026-05-13', '2026-05-11', 'terlambat', '2026-05-16 04:06:09'),
(22, 5, 10, '2026-04-29', '2026-05-11', '2026-05-12', 'dikembalikan', '2026-05-16 04:06:09'),
(23, 6, 11, '2026-04-30', '2026-05-12', '2026-05-13', 'dikembalikan', '2026-05-16 04:06:09'),
(24, 1, 12, '2026-05-01', '2026-05-13', '2026-05-14', 'dikembalikan', '2026-05-16 04:06:09'),
(25, 2, 7, '2026-05-01', NULL, '2026-05-14', 'dipinjam', '2026-05-16 04:06:09'),
(26, 3, 8, '2026-05-05', NULL, '2026-05-18', 'dipinjam', '2026-05-16 04:06:09'),
(27, 6, 9, '2026-05-08', NULL, '2026-05-21', 'dipinjam', '2026-05-16 04:06:09'),
(28, 5, 10, '2026-05-10', NULL, '2026-05-23', 'dipinjam', '2026-05-16 04:06:09'),
(29, 4, 11, '2026-05-11', NULL, '2026-05-24', 'dipinjam', '2026-05-16 04:06:09'),
(30, 1, 2, '2026-05-12', NULL, '2026-05-25', 'dipinjam', '2026-05-16 04:06:09'),
(31, 2, 4, '2026-05-13', NULL, '2026-05-26', 'dipinjam', '2026-05-16 04:06:09'),
(32, 3, 6, '2026-05-14', NULL, '2026-05-27', 'dipinjam', '2026-05-16 04:06:09'),
(33, 6, 1, '2026-05-14', NULL, '2026-05-27', 'dipinjam', '2026-05-16 04:06:09'),
(34, 5, 3, '2026-05-15', NULL, '2026-05-28', 'dipinjam', '2026-05-16 04:06:09'),
(35, 1, 2, '2026-05-28', NULL, '2026-06-27', 'dipinjam', '2026-05-28 06:39:55'),
(36, 1, 6, '2026-05-30', NULL, '2026-06-13', 'dipinjam', '2026-05-28 06:46:42');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `nama_lengkap` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','anggota') NOT NULL DEFAULT 'anggota',
  `status` enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  `foto` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `nama_lengkap`, `password`, `role`, `status`, `foto`, `created_at`) VALUES
(1, 'admin', 'admin@elibrary.com', 'Administrator', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'aktif', '62432e37bf72ba1df5c0af9268da76e7.png', '2026-05-16 04:06:06'),
(2, 'siswa', 'budi@elibrary.com', 'Bunga Aisha', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'anggota', 'aktif', NULL, '2026-05-16 04:06:06'),
(3, 'rizky', 'rizky@elibrary.com', 'Rizky Fadhilah', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'anggota', 'aktif', NULL, '2026-05-16 04:06:06'),
(4, 'kenzie', 'kenzie@elibrary.com', 'Kenzie Alvaro', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'anggota', 'aktif', NULL, '2026-05-16 04:06:06'),
(5, 'alesha', 'alesha@elibrary.com', 'Alesha Nara', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'anggota', 'aktif', NULL, '2026-05-16 04:06:06'),
(6, 'khalisa', 'khalisa@elibrary.com', 'Khalisa Yumna', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'anggota', 'aktif', NULL, '2026-05-16 04:06:06'),
(7, 'farhan', 'farhan@elibrary.com', 'Farhan Maulana', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'anggota', 'aktif', NULL, '2026-05-16 04:06:06');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `anggota`
--
ALTER TABLE `anggota`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `no_anggota` (`no_anggota`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `buku`
--
ALTER TABLE `buku`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kategori_id` (`kategori_id`);

--
-- Indexes for table `denda`
--
ALTER TABLE `denda`
  ADD PRIMARY KEY (`id`),
  ADD KEY `peminjaman_id` (`peminjaman_id`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD PRIMARY KEY (`id`),
  ADD KEY `anggota_id` (`anggota_id`),
  ADD KEY `buku_id` (`buku_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `anggota`
--
ALTER TABLE `anggota`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `buku`
--
ALTER TABLE `buku`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `denda`
--
ALTER TABLE `denda`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `peminjaman`
--
ALTER TABLE `peminjaman`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `anggota`
--
ALTER TABLE `anggota`
  ADD CONSTRAINT `fk_anggota_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `buku`
--
ALTER TABLE `buku`
  ADD CONSTRAINT `fk_buku_kategori` FOREIGN KEY (`kategori_id`) REFERENCES `kategori` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `denda`
--
ALTER TABLE `denda`
  ADD CONSTRAINT `fk_denda_peminjaman` FOREIGN KEY (`peminjaman_id`) REFERENCES `peminjaman` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD CONSTRAINT `fk_peminjaman_anggota` FOREIGN KEY (`anggota_id`) REFERENCES `anggota` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_peminjaman_buku` FOREIGN KEY (`buku_id`) REFERENCES `buku` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
