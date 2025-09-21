-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 21, 2025 at 07:06 PM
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
-- Database: `toko_ella`
--

-- --------------------------------------------------------

--
-- Table structure for table `produk`
--

CREATE TABLE `produk` (
  `id_produk` int(11) UNSIGNED NOT NULL,
  `nama_produk` varchar(100) NOT NULL,
  `deskripsi` text NOT NULL,
  `kategori` varchar(50) NOT NULL,
  `harga` decimal(12,2) NOT NULL,
  `stok` int(11) NOT NULL,
  `status` enum('aktif','nonaktif') NOT NULL,
  `fitur` varchar(50) NOT NULL,
  `password_input` varchar(25) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `produk`
--

INSERT INTO `produk` (`id_produk`, `nama_produk`, `deskripsi`, `kategori`, `harga`, `stok`, `status`, `fitur`, `password_input`) VALUES
(1, 'Kipas Angin', 'Membantu menyegarkan ruangan anda', 'alatpendingin', 500.00, 200, 'aktif', '', ''),
(3, 'Mixer', 'Membuat adonan lebih mudah menggunakan mixer', 'elektronikdapur', 1.00, 121, 'aktif', '', ''),
(4, 'Blender', 'Mau bikin jus? beli blender ini', 'elektronikdapur', 1.00, 5, 'aktif', '', ''),
(5, 'Lampu', 'Rumah gelap tanpa pencahayaan? ini solusinya', 'elektronikdapur', 50000.00, 509, 'aktif', '', ''),
(6, 'Magic com', '-', 'elektronikdapur', 489000.00, 432, 'aktif', '', ''),
(7, 'kompor', '-', 'elektronikdapur', 123000.00, 0, 'nonaktif', '', ''),
(8, 'AC', 'ingin dingin saat musim panas?', 'alatpendingin', 5000000.00, 2, 'aktif', 'promo', ''),
(9, 'AC', 'ingin dingin saat musim panas?', 'alatpendingin', 5000000.00, 2, 'aktif', 'promo', '12345'),
(10, 'Testpan', 'Mau ngecek listrik biar ga kesetrum, barang ini cocok untukmu', 'peralatan', 20000.00, 12, 'aktif', 'emoney, cod, ewallet', '$2y$10$JXWgLeNHCBnruRM9GZ'),
(11, 'Testpan', 'Mau ngecek listrik biar ga kesetrum, barang ini cocok untukmu', 'peralatan', 20000.00, 12, 'aktif', 'emoney, cod, ewallet', '$2y$10$QdhY55lig4MlGOmVyp'),
(12, 'Stop Kontak', '--', 'kelistrikan', 13000.00, 0, 'nonaktif', '', '$2y$10$DKxOxdUf9RIxfodSwp');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id_produk`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `produk`
--
ALTER TABLE `produk`
  MODIFY `id_produk` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
