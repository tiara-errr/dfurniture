-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 02 Jan 2026 pada 17.50
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_furniture`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_transaksi`
--

CREATE TABLE `detail_transaksi` (
  `id_detail` int(11) NOT NULL,
  `id_transaksi` int(11) NOT NULL,
  `id_produk` varchar(10) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `total` int(11) NOT NULL,
  `tanggal_input` datetime NOT NULL,
  `periode` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `detail_transaksi`
--

INSERT INTO `detail_transaksi` (`id_detail`, `id_transaksi`, `id_produk`, `jumlah`, `total`, `tanggal_input`, `periode`) VALUES
(40, 43, 'F011', 1, 1250000, '2026-01-02 13:34:43', '01-2026');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` varchar(10) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL,
  `tgl_input` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `nama_kategori`, `tgl_input`) VALUES
('', 'Hiasan', '2026-01-02 23:47:14'),
('KT01', 'Meja Kayu', '2025-12-31 14:58:35'),
('KT02', 'Sofa', '2025-12-31 14:58:35'),
('KT03', 'Lemari', '2025-12-31 14:58:35'),
('KT04', 'Tempat Tidur', '2025-12-31 14:58:35'),
('KT05', 'Meja / Rak TV', '2025-12-31 14:58:35'),
('KT06', 'Rak Buku', '2025-12-31 14:58:35'),
('KT07', 'Meja Rias', '2025-12-31 14:58:35'),
('KT08', 'Perlengkapan Komputer', '2025-12-31 14:58:35'),
('KT09', 'Furniture Kantor', '2025-12-31 14:58:35'),
('KT10', 'Furniture Pelengkap', '2025-12-31 14:58:35');

-- --------------------------------------------------------

--
-- Struktur dari tabel `login`
--

CREATE TABLE `login` (
  `id_login` int(11) NOT NULL,
  `user` varchar(255) NOT NULL,
  `pass` char(32) NOT NULL,
  `id_member` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `login`
--

INSERT INTO `login` (`id_login`, `user`, `pass`, `id_member`) VALUES
(1, 'admin', '202cb962ac59075b964b07152d234b70', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `member`
--

CREATE TABLE `member` (
  `id_member` int(11) NOT NULL,
  `nm_member` varchar(255) NOT NULL,
  `alamat_member` text NOT NULL,
  `telepon` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `gambar` text NOT NULL,
  `NIK` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `member`
--

INSERT INTO `member` (`id_member`, `nm_member`, `alamat_member`, `telepon`, `email`, `gambar`, `NIK`) VALUES
(1, 'Fauzan Falah', 'uj harapan', '081234567890', 'example@gmail.com', 'unnamed.jpg', '12314121');

-- --------------------------------------------------------

--
-- Struktur dari tabel `produk`
--

CREATE TABLE `produk` (
  `id` int(11) NOT NULL,
  `id_produk` varchar(10) NOT NULL,
  `id_kategori` varchar(10) NOT NULL,
  `id_supplier` int(11) DEFAULT NULL,
  `nama_produk` varchar(150) NOT NULL,
  `merk` varchar(100) NOT NULL,
  `harga_beli` int(11) NOT NULL,
  `harga_jual` int(11) NOT NULL,
  `stok` int(11) NOT NULL,
  `tgl_input` datetime NOT NULL,
  `tgl_update` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `produk`
--

INSERT INTO `produk` (`id`, `id_produk`, `id_kategori`, `id_supplier`, `nama_produk`, `merk`, `harga_beli`, `harga_jual`, `stok`, `tgl_input`, `tgl_update`) VALUES
(1, 'F001', 'KT01', NULL, 'Meja Belajar Kayu Jati', 'JatiMebel', 750000, 950000, 15, '2025-12-31 14:59:09', '2025-12-31 14:59:09'),
(2, 'F002', 'KT01', NULL, 'Meja Makan 6 Kursi', 'Elegan Furniture', 3500000, 4200000, 12, '2025-12-31 14:59:09', '2025-12-31 14:59:09'),
(3, 'F003', 'KT02', NULL, 'Kursi Sofa 3 Dudukan', 'ComfortSeat', 2500000, 3200000, 14, '2025-12-31 14:59:09', '2025-12-31 14:59:09'),
(4, 'F004', 'KT02', NULL, 'Sofa L Minimalis', 'LuxuryHome', 4800000, 5600000, 11, '2025-12-31 14:59:09', '2025-12-31 14:59:09'),
(5, 'F005', 'KT03', NULL, 'Lemari Pakaian 3 Pintu', 'RoyalFurniture', 2800000, 3500000, 13, '2025-12-31 14:59:09', '2025-12-31 14:59:09'),
(6, 'F006', 'KT03', NULL, 'Lemari Sliding Minimalis', 'ModernLiving', 3000000, 3800000, 16, '2025-12-31 14:59:09', '2025-12-31 14:59:09'),
(7, 'F007', 'KT04', NULL, 'Tempat Tidur Queen Size', 'DreamBed', 3300000, 4100000, 18, '2025-12-31 14:59:09', '2025-12-31 14:59:09'),
(8, 'F008', 'KT04', NULL, 'Tempat Tidur King Size', 'DreamBed', 3900000, 4800000, 17, '2025-12-31 14:59:09', '2025-12-31 14:59:09'),
(9, 'F009', 'KT05', NULL, 'Meja TV Minimalis', 'UrbanStyle', 1200000, 1650000, 20, '2025-12-31 14:59:09', '2025-12-31 14:59:09'),
(10, 'F010', 'KT05', NULL, 'Rak TV Kayu Jati', 'JatiMebel', 2100000, 2700000, 14, '2025-12-31 14:59:09', '2025-12-31 14:59:09'),
(11, 'F011', 'KT06', NULL, 'Rak Buku 5 Susun', 'SmartShelf', 900000, 1250000, 19, '2025-12-31 14:59:09', '2025-12-31 14:59:09'),
(12, 'F012', 'KT06', NULL, 'Rak Buku Sudut Minimalis', 'SmartShelf', 850000, 1150000, 13, '2025-12-31 14:59:09', '2025-12-31 14:59:09'),
(13, 'F013', 'KT07', NULL, 'Meja Rias Minimalis', 'BeautyRoom', 1400000, 1850000, 15, '2025-12-31 14:59:09', '2025-12-31 14:59:09'),
(15, 'F015', 'KT08', NULL, 'Kursi Gaming Ergonomis', 'ProGamer', 1600000, 2150000, 22, '2025-12-31 14:59:09', '2025-12-31 14:59:09'),
(16, 'F016', 'KT08', NULL, 'Meja Komputer Minimalis', 'TechDesk', 1100000, 1550000, 18, '2025-12-31 14:59:09', '2025-12-31 14:59:09'),
(17, 'F017', 'KT09', NULL, 'Filing Cabinet 4 Laci', 'OfficePro', 2500000, 3150000, 14, '2025-12-31 14:59:09', '2025-12-31 14:59:09'),
(20, 'F020', 'KT10', 3, 'Buffet Minimalis Ruang Tamu', 'UrbanStyle', 2100000, 2750000, 13, '2025-12-31 14:59:09', '0000-00-00 00:00:00'),
(21, 'KT021', 'KT02', 2, 'Sofa Black Swan ', 'SmartShelf', 2000000, 2700000, 7, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(22, 'KT022', 'KT01', 3, 'a', 'b', 20, 50, 8, '0000-00-00 00:00:00', NULL),
(31, 'KT030', 'KT04', 2, 'Kasur', 'Zinus', 890000, 1099999, 15, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(32, 'KT031', 'KT09', 2, 'Meja Kantor Direktur', 'OfficePro', 3400000, 4250000, 10, '0000-00-00 00:00:00', NULL),
(33, 'KT032', 'KT07', 4, 'Meja Rias Minimalis', 'BeautyRoom', 1400000, 1850000, 8, '0000-00-00 00:00:00', '0000-00-00 00:00:00');

-- --------------------------------------------------------

--
-- Struktur dari tabel `supplier`
--

CREATE TABLE `supplier` (
  `id_supplier` int(11) NOT NULL,
  `nama_supplier` varchar(50) NOT NULL,
  `telepon` varchar(12) NOT NULL,
  `alamat` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `supplier`
--

INSERT INTO `supplier` (`id_supplier`, `nama_supplier`, `telepon`, `alamat`) VALUES
(2, 'Loka Modern Living', '081297331910', 'Tangerang'),
(3, 'Aruna Rattan Design', '081187431201', 'Cirebon'),
(4, 'Sentosa Office', '081087131220', 'Jakarta Barat'),
(5, 'Nest Studio', '081297331210', 'Bandung, Jawa Barat');

-- --------------------------------------------------------

--
-- Struktur dari tabel `toko`
--

CREATE TABLE `toko` (
  `id_toko` int(11) NOT NULL,
  `nama_toko` varchar(255) NOT NULL,
  `alamat_toko` text NOT NULL,
  `tlp` varchar(255) NOT NULL,
  `nama_pemilik` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `toko`
--

INSERT INTO `toko` (`id_toko`, `nama_toko`, `alamat_toko`, `tlp`, `nama_pemilik`) VALUES
(1, 'CV Daruttaqwa', 'Ujung Harapan', '081234567890', 'Fauzan Falah');

-- --------------------------------------------------------

--
-- Struktur dari tabel `transaksi`
--

CREATE TABLE `transaksi` (
  `id_transaksi` int(11) NOT NULL,
  `id_produk` varchar(10) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `total` int(11) NOT NULL,
  `tanggal_input` datetime NOT NULL,
  `status` enum('cart','paid') DEFAULT 'cart'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `transaksi`
--

INSERT INTO `transaksi` (`id_transaksi`, `id_produk`, `jumlah`, `total`, `tanggal_input`, `status`) VALUES
(43, 'F011', 2, 2500000, '2026-01-02 13:34:43', 'cart'),
(44, 'KT022', 1, 50, '2026-01-02 19:44:15', 'cart');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  ADD PRIMARY KEY (`id_detail`),
  ADD KEY `fk_detail_transaksi` (`id_transaksi`),
  ADD KEY `fk_detail_produk` (`id_produk`);

--
-- Indeks untuk tabel `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indeks untuk tabel `login`
--
ALTER TABLE `login`
  ADD PRIMARY KEY (`id_login`);

--
-- Indeks untuk tabel `member`
--
ALTER TABLE `member`
  ADD PRIMARY KEY (`id_member`);

--
-- Indeks untuk tabel `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id_produk` (`id_produk`),
  ADD KEY `fk_produk_kategori` (`id_kategori`);

--
-- Indeks untuk tabel `supplier`
--
ALTER TABLE `supplier`
  ADD PRIMARY KEY (`id_supplier`);

--
-- Indeks untuk tabel `toko`
--
ALTER TABLE `toko`
  ADD PRIMARY KEY (`id_toko`);

--
-- Indeks untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id_transaksi`),
  ADD KEY `fk_transaksi_produk` (`id_produk`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  MODIFY `id_detail` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT untuk tabel `login`
--
ALTER TABLE `login`
  MODIFY `id_login` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `member`
--
ALTER TABLE `member`
  MODIFY `id_member` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `produk`
--
ALTER TABLE `produk`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT untuk tabel `supplier`
--
ALTER TABLE `supplier`
  MODIFY `id_supplier` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `toko`
--
ALTER TABLE `toko`
  MODIFY `id_toko` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id_transaksi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  ADD CONSTRAINT `fk_detail_produk` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_detail_transaksi` FOREIGN KEY (`id_transaksi`) REFERENCES `transaksi` (`id_transaksi`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `produk`
--
ALTER TABLE `produk`
  ADD CONSTRAINT `fk_produk_kategori` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`) ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  ADD CONSTRAINT `fk_transaksi_produk` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
