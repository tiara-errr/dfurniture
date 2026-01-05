-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 01, 2026 at 04:29 AM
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
-- Database: `dfurniture`
--

-- --------------------------------------------------------

--
-- Table structure for table `detail_transaksi`
--
-- Error reading structure for table dfurniture.detail_transaksi: #1932 - Table &#039;dfurniture.detail_transaksi&#039; doesn&#039;t exist in engine
-- Error reading data for table dfurniture.detail_transaksi: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near &#039;FROM `dfurniture`.`detail_transaksi`&#039; at line 1

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--
-- Error reading structure for table dfurniture.kategori: #1932 - Table &#039;dfurniture.kategori&#039; doesn&#039;t exist in engine
-- Error reading data for table dfurniture.kategori: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near &#039;FROM `dfurniture`.`kategori`&#039; at line 1

-- --------------------------------------------------------

--
-- Table structure for table `login`
--

CREATE TABLE `login` (
  `id_user` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `login`
--

INSERT INTO `login` (`id_user`, `username`, `password`, `nama`) VALUES
(1, 'bila', 'bila10', 'Siti Nabila'),
(2, 'user1', 'kasir2', 'User Satu');

-- --------------------------------------------------------

--
-- Table structure for table `metode_pembayaran`
--
-- Error reading structure for table dfurniture.metode_pembayaran: #1932 - Table &#039;dfurniture.metode_pembayaran&#039; doesn&#039;t exist in engine
-- Error reading data for table dfurniture.metode_pembayaran: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near &#039;FROM `dfurniture`.`metode_pembayaran`&#039; at line 1

-- --------------------------------------------------------

--
-- Table structure for table `produk`
--
-- Error reading structure for table dfurniture.produk: #1932 - Table &#039;dfurniture.produk&#039; doesn&#039;t exist in engine
-- Error reading data for table dfurniture.produk: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near &#039;FROM `dfurniture`.`produk`&#039; at line 1

-- --------------------------------------------------------

--
-- Table structure for table `supplier`
--
-- Error reading structure for table dfurniture.supplier: #1932 - Table &#039;dfurniture.supplier&#039; doesn&#039;t exist in engine
-- Error reading data for table dfurniture.supplier: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near &#039;FROM `dfurniture`.`supplier`&#039; at line 1

-- --------------------------------------------------------

--
-- Table structure for table `transaksi`
--
-- Error reading structure for table dfurniture.transaksi: #1932 - Table &#039;dfurniture.transaksi&#039; doesn&#039;t exist in engine
-- Error reading data for table dfurniture.transaksi: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near &#039;FROM `dfurniture`.`transaksi`&#039; at line 1

--
-- Indexes for dumped tables
--

--
-- Indexes for table `login`
--
ALTER TABLE `login`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `login`
--
ALTER TABLE `login`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
