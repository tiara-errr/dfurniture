-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 04 Jan 2026 pada 08.19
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
  `id_transaksi` int(11) DEFAULT NULL,
  `kode_transaksi` varchar(50) DEFAULT NULL,
  `id_produk` int(11) DEFAULT NULL,
  `nama_produk` varchar(255) DEFAULT NULL,
  `harga` int(11) DEFAULT NULL,
  `jumlah` int(11) DEFAULT NULL,
  `subtotal` int(11) DEFAULT NULL,
  `tanggal` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `detail_transaksi`
--

INSERT INTO `detail_transaksi` (`id_detail`, `id_transaksi`, `kode_transaksi`, `id_produk`, `nama_produk`, `harga`, `jumlah`, `subtotal`, `tanggal`) VALUES
(1, 5, 'TRX-20260103210524285', 0, 'Filing Cabinet 4 Laci', 3150000, 1, 3150000, NULL),
(2, 6, 'TRX-20260103211903400', 0, 'Meja Komputer Minimalis', 1550000, 1, 1550000, '2026-01-03'),
(3, 7, 'TRX-20260103212342658', 0, 'Meja Komputer Minimalis', 1550000, 1, 1550000, NULL),
(4, 8, 'TRX-20260103212719486', 0, 'Filing Cabinet 4 Laci', 3150000, 1, 3150000, NULL),
(5, 9, 'TRX-20260103214954247', 0, 'Lemari Sliding Minimalis', 3800000, 1, 3800000, NULL),
(6, 10, 'TRX-20260104132140532', 0, 'Filing Cabinet 4 Laci', 3150000, 1, 3150000, NULL),
(7, 11, 'TRX-20260104133321426', 0, 'Papan Nama Akrilik', 599999, 1, 599999, NULL),
(8, 12, 'TRX-20260104135113923', 0, 'Rak Buku 5 Susun', 1250000, 1, 1250000, NULL),
(9, 13, 'TRX-20260104135156399', 0, 'Lemari Sliding Minimalis', 3800000, 1, 3800000, NULL),
(10, 14, 'TRX-20260104140521401', 0, 'Rak Buku 5 Susun', 1250000, 2, 2500000, NULL);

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
('1', 'Coffe Table', '2026-01-03 12:38:47'),
('KT01', 'Meja Kayu', '2025-12-31 14:58:35'),
('KT02', 'Sofa', '2025-12-31 14:58:35'),
('KT03', 'Lemari', '2025-12-31 14:58:35'),
('KT04', 'Tempat Tidur', '2025-12-31 14:58:35'),
('KT05', 'Meja / Rak TV', '2025-12-31 14:58:35'),
('KT06', 'Rak Buku', '2025-12-31 14:58:35'),
('KT07', 'Meja Rias', '2025-12-31 14:58:35'),
('KT08', 'Perlengkapan Komputer', '2025-12-31 14:58:35'),
('KT09', 'Furniture Kantor', '2025-12-31 14:58:35'),
('KT10', 'Furniture Pelengkap', '2025-12-31 14:58:35'),
('KT11', 'Hiasan', '2026-01-03 12:47:17');

-- --------------------------------------------------------

--
-- Struktur dari tabel `keranjang`
--

CREATE TABLE `keranjang` (
  `id_keranjang` int(11) NOT NULL,
  `id_produk` int(11) DEFAULT NULL,
  `nama_produk` varchar(255) DEFAULT NULL,
  `harga` int(11) DEFAULT NULL,
  `jumlah` int(11) DEFAULT NULL,
  `total` int(11) DEFAULT NULL,
  `id_member` int(11) DEFAULT NULL,
  `tanggal_input` datetime DEFAULT current_timestamp(),
  `status` enum('pending','paid') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `keranjang_temp`
--

CREATE TABLE `keranjang_temp` (
  `id_temp` int(11) NOT NULL,
  `id_session` varchar(100) DEFAULT NULL,
  `id_produk` int(11) DEFAULT NULL,
  `nama_produk` varchar(255) DEFAULT NULL,
  `harga` int(11) DEFAULT NULL,
  `jumlah` int(11) DEFAULT NULL,
  `subtotal` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `laporan_penjualan`
--

CREATE TABLE `laporan_penjualan` (
  `id_laporan` int(11) NOT NULL,
  `kode_transaksi` varchar(50) DEFAULT NULL,
  `id_produk` int(11) DEFAULT NULL,
  `nama_produk` varchar(255) DEFAULT NULL,
  `harga_jual` int(11) DEFAULT NULL,
  `jumlah` int(11) DEFAULT NULL,
  `total` int(11) DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `bulan` varchar(20) DEFAULT NULL,
  `tahun` int(11) DEFAULT NULL,
  `id_kasir` int(11) DEFAULT NULL,
  `nama_kasir` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
(1, 'Dynamic', 'Swiiss Town', '081234567890', 'dynamic@gmail.com', 'unnamed.jpg', '12314121');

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
(11, 'F011', 'KT06', 3, 'Rak Buku 5 Susun', 'SmartShelf', 900000, 1250000, 18, '2025-12-31 14:59:09', '2026-01-03 12:23:57'),
(16, 'F016', 'KT08', 5, 'Meja Komputer Minimalis', 'TechDesk', 1100000, 1550000, 17, '2025-12-31 14:59:09', '2026-01-03 12:23:47'),
(17, 'F017', 'KT09', 4, 'Filing Cabinet 4 Laci', 'OfficePro', 2500000, 3150000, 14, '2025-12-31 14:59:09', '2026-01-03 12:24:13'),
(22, 'KT022', 'KT01', 3, 'Meja Makan 6 Kursi', 'Elegan Furniture', 3500000, 4200000, 12, '0000-00-00 00:00:00', '2026-01-03 12:28:54'),
(39, 'KT036', 'KT11', 5, 'Papan Nama Akrilik', 'IKEA', 345000, 599999, 4, '2026-01-03 11:55:02', '2026-01-03 12:48:38'),
(40, 'KT037', 'KT02', 2, 'Kursi Sofa 3 Dudukan', 'ComfortSeat', 2500000, 3200000, 14, '2026-01-03 12:01:17', '2026-01-03 12:27:22'),
(41, 'KT038', 'KT09', 3, 'Meja Kerja', 'Indachi', 1450000, 1865000, 7, '2026-01-03 12:04:02', '2026-01-03 12:26:10'),
(42, 'KT039', 'KT03', 6, 'Lemari Sliding Minimalis', 'ModernLiving', 3000000, 3800000, 10, '2026-01-03 12:05:33', '2026-01-04 14:07:21');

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
(5, 'Nest Studio', '081297331210', 'Bandung, Jawa Barat'),
(6, 'Jaya Abadi', '081297881210', 'Cikokol'),
(7, 'PT Bintang Abadi', '08216761888', 'Bali Utara');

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
(1, 'd&#039;furniture', 'Fox Town Factory Store', '081234567890', 'Dynamic');

-- --------------------------------------------------------

--
-- Struktur dari tabel `transaksi`
--

CREATE TABLE `transaksi` (
  `id_transaksi` int(11) NOT NULL,
  `kode_transaksi` varchar(50) DEFAULT NULL,
  `total_bayar` int(11) DEFAULT NULL,
  `uang_dibayar` int(11) DEFAULT NULL,
  `kembalian` int(11) DEFAULT NULL,
  `id_member` int(11) DEFAULT NULL,
  `nama_kasir` varchar(100) DEFAULT NULL,
  `tanggal_transaksi` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `transaksi1`
--

CREATE TABLE `transaksi1` (
  `id_transaksi` int(11) NOT NULL,
  `kode_transaksi` varchar(50) DEFAULT NULL,
  `total_bayar` int(11) DEFAULT NULL,
  `uang_dibayar` int(11) DEFAULT NULL,
  `kembalian` int(11) DEFAULT NULL,
  `tanggal` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `transaksi1`
--

INSERT INTO `transaksi1` (`id_transaksi`, `kode_transaksi`, `total_bayar`, `uang_dibayar`, `kembalian`, `tanggal`) VALUES
(1, 'TRX-20260103195621574', 850000, 1000000, 150000, '2026-01-03 19:56:21'),
(2, 'TRX-20260103203315249', 3150000, 3200000, 50000, '2026-01-03 20:33:15'),
(3, 'TRX-20260103204039441', 4200000, 4200000, 0, '2026-01-03 20:40:39'),
(4, 'TRX-20260103204209528', 9450000, 10000000, 550000, '2026-01-03 20:42:09'),
(5, 'TRX-20260103210524285', 3150000, 3200000, 50000, '2026-01-03 21:05:24'),
(6, 'TRX-20260103211903400', 1550000, 1650000, 100000, '2026-01-03 21:19:03'),
(7, 'TRX-20260103212342658', 1550000, 1555555, 5555, '2026-01-03 21:23:42'),
(8, 'TRX-20260103212719486', 3150000, 3245667, 95667, '2026-01-03 21:27:19'),
(9, 'TRX-20260103214954247', 3800000, 4000000, 200000, '2026-01-03 21:49:54'),
(10, 'TRX-20260104132140532', 3150000, 3200000, 50000, '2026-01-04 13:21:40'),
(11, 'TRX-20260104133321426', 599999, 600000, 1, '2026-01-04 13:33:21'),
(12, 'TRX-20260104135113923', 1250000, 1300000, 50000, '2026-01-04 13:51:13'),
(13, 'TRX-20260104135156399', 3800000, 3800000, 0, '2026-01-04 13:51:56'),
(14, 'TRX-20260104140521401', 2500000, 5000000, 2500000, '2026-01-04 14:05:21');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  ADD PRIMARY KEY (`id_detail`);

--
-- Indeks untuk tabel `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indeks untuk tabel `keranjang`
--
ALTER TABLE `keranjang`
  ADD PRIMARY KEY (`id_keranjang`);

--
-- Indeks untuk tabel `keranjang_temp`
--
ALTER TABLE `keranjang_temp`
  ADD PRIMARY KEY (`id_temp`);

--
-- Indeks untuk tabel `laporan_penjualan`
--
ALTER TABLE `laporan_penjualan`
  ADD PRIMARY KEY (`id_laporan`);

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
  ADD UNIQUE KEY `kode_transaksi` (`kode_transaksi`);

--
-- Indeks untuk tabel `transaksi1`
--
ALTER TABLE `transaksi1`
  ADD PRIMARY KEY (`id_transaksi`),
  ADD UNIQUE KEY `kode_transaksi` (`kode_transaksi`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  MODIFY `id_detail` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `keranjang`
--
ALTER TABLE `keranjang`
  MODIFY `id_keranjang` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `keranjang_temp`
--
ALTER TABLE `keranjang_temp`
  MODIFY `id_temp` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT untuk tabel `laporan_penjualan`
--
ALTER TABLE `laporan_penjualan`
  MODIFY `id_laporan` int(11) NOT NULL AUTO_INCREMENT;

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT untuk tabel `supplier`
--
ALTER TABLE `supplier`
  MODIFY `id_supplier` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `toko`
--
ALTER TABLE `toko`
  MODIFY `id_toko` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id_transaksi` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `transaksi1`
--
ALTER TABLE `transaksi1`
  MODIFY `id_transaksi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `produk`
--
ALTER TABLE `produk`
  ADD CONSTRAINT `fk_produk_kategori` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
