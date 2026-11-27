-- phpMyAdmin SQL Dump
-- version 4.5.1
-- http://www.phpmyadmin.net
--
-- Host: 127.0.0.1
-- Generation Time: Jun 10, 2020 at 10:42 AM
-- Server version: 10.1.13-MariaDB
-- PHP Version: 5.6.20

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_ta`
--

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `id` int(11) NOT NULL,
  `alamat` text NOT NULL,
  `kota` varchar(20) NOT NULL,
  `no_hp` varchar(12) NOT NULL,
  `no_tlp` varchar(12) NOT NULL,
  `email` varchar(30) NOT NULL,
  `content` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `contact`
--

INSERT INTO `contact` (`id`, `alamat`, `kota`, `no_hp`, `no_tlp`, `email`, `content`) VALUES
(2, '<p>Jl. Batutapak Pedurenan 3 Gunung Sindur Bogor Jawabarat 17132</p>', 'Bogor', '081213631204', '081213631204', 'cvyangshuiabadi@gmail.com', '<p>Perusahaan ini bergerak dibidang air minum dalam kemasan(AMDK) dengan merk Alaina.</p>');

-- --------------------------------------------------------

--
-- Table structure for table `setup_barang`
--

CREATE TABLE `setup_barang` (
  `id_barang` int(11) NOT NULL,
  `namabarang` varchar(100) NOT NULL,
  `satuan` varchar(50) NOT NULL,
  `hargabarang` int(11) NOT NULL,
  `stok` int(11) NOT NULL,
  `sisa` int(11) NOT NULL,
  `diskon` int(11) NOT NULL,
  `keterangan` text NOT NULL,
  `gambar` text NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `setup_barang`
--

INSERT INTO `setup_barang` (`id_barang`, `namabarang`, `satuan`, `hargabarang`, `stok`, `sisa`, `diskon`, `keterangan`, `gambar`) VALUES
(8, 'AMDK Alaina Cup 220 ML', 'Dus', 13000, 3200, 2700, 0, '<ul style="list-style-type: circle;">\r\n<li>1 Dusnya Berisi 48 Cup</li>\r\n<li>Minimal Pemesanan/pembelian 100 Dus</li>\r\n<li>Untuk Wilayah Jabodetabek</li>\r\n</ul>', 'Alaina Cup.png'),
(9, 'AMDK Alaina Botol 600 ML', 'Dus', 25000, 2000, 1498, 0, '<ul style="list-style-type: circle;">\r\n<li>1 Dusnya Berisi 24 Botol</li>\r\n<li>Minimal Pemesanan/pembelian 100 Dus</li>\r\n<li>Untuk Wilayah Jabodetabek</li>\r\n</ul>', 'Alaina Botol.png'),
(10, 'AMDK Alkali Botol', 'Dus', 125000, 4000, 3800, 0, '<ul style="list-style-type: circle;">\r\n<li>1 Dusnya Berisi 24 Botol</li>\r\n<li>Minimal Pemesanan/pembelian 100 Dus</li>\r\n<li>Untuk Wilayah Jabodetabek</li>\r\n</ul>', 'canva-photo-editor1.png');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_admin`
--

CREATE TABLE `tbl_admin` (
  `user_admin` varchar(20) NOT NULL,
  `pass_admin` varchar(20) NOT NULL,
  `level` varchar(20) NOT NULL,
  `aktif` varchar(20) NOT NULL DEFAULT 'Y',
  `nama` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `tbl_admin`
--

INSERT INTO `tbl_admin` (`user_admin`, `pass_admin`, `level`, `aktif`, `nama`) VALUES
('admin', 'admin', 'admin', 'Y', 'Administrator'),
('gudang', 'gudang', 'gudang', 'Y', 'Gudang'),
('manager', 'manager', 'manager', 'Y', 'Manager');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_bukti`
--

CREATE TABLE `tbl_bukti` (
  `id_bukti` int(11) NOT NULL,
  `id_pesan` int(11) NOT NULL,
  `file` text NOT NULL,
  `tgl_upload` date NOT NULL,
  `waktu2` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `tbl_bukti`
--

INSERT INTO `tbl_bukti` (`id_bukti`, `id_pesan`, `file`, `tgl_upload`, `waktu2`) VALUES
(1, 1, 'Contoh Bukti Pembayaran BCA.jpg', '2020-05-27', '02:32:50'),
(2, 2, 'Contoh Bukti Pembayaran Mandiri.jpg', '2020-05-27', '03:01:34'),
(3, 3, 'Contoh Bukti Pembayaran Mandiri.jpg', '2020-05-27', '03:33:10'),
(4, 6, 'Contoh Bukti Pembayaran BCA.jpg', '2020-05-27', '18:17:56');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_pesan`
--

CREATE TABLE `tbl_pesan` (
  `id_pesan` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `nohp` varchar(12) NOT NULL,
  `alamatkirim` varchar(255) NOT NULL,
  `tgl_pesan` date NOT NULL,
  `status` char(2) NOT NULL DEFAULT 'S1',
  `waktu1` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `tbl_pesan`
--

INSERT INTO `tbl_pesan` (`id_pesan`, `id_user`, `nohp`, `alamatkirim`, `tgl_pesan`, `status`, `waktu1`) VALUES
(1, 1, '081213631204', 'Perumahan Telaga Bestari Blok F2 No 48 Kabupaten Tangerang, Sindang Jaya', '2020-05-26', 'S2', '23:36:25'),
(2, 1, '081213631204', 'Perumahan Telaga Bestari Blok F2 No 48 Kabupaten Tangerang, Sindang Jaya', '2020-05-27', 'S2', '01:24:44'),
(3, 1, '081213631298', 'Perumahan Telaga Bestari Blok F2 No 48 Kabupaten Tangerang, Sindang Jaya', '2020-05-27', 'S1', '03:32:35'),
(4, 1, '081213631298', 'Perumahan Telaga Bestari Blok F2 No 48 Kabupaten Tangerang, Sindang Jaya', '2020-05-27', 'S2', '03:51:33'),
(5, 1, '081213631298', 'Perumahan Telaga Bestari Blok F2 No 48 Kabupaten Tangerang, Sindang Jaya', '2020-05-27', 'S2', '17:36:57'),
(6, 3, '081213631204', 'Perumahan Sata Yaru', '2020-05-27', 'S2', '18:17:25'),
(7, 3, '081213631204', 'Perumahan Sata Yaru', '2020-05-27', 'S1', '18:33:12'),
(8, 3, '081213631204', 'Perumahan Sata Yaru', '2020-05-27', 'S1', '18:34:31'),
(9, 3, '081213631298', 'Perumahan Sata Yaru', '2020-05-27', 'S1', '18:37:15'),
(10, 3, '081213631204', 'Perumahan Sata Yaru', '2020-05-27', 'S2', '18:37:37');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_user`
--

CREATE TABLE `tbl_user` (
  `id_user` int(11) NOT NULL,
  `nama_user` varchar(30) NOT NULL,
  `email_user` varchar(50) NOT NULL,
  `username` varchar(30) NOT NULL,
  `password` varchar(12) NOT NULL,
  `tgl_lahir` varchar(30) NOT NULL,
  `jekel` varchar(1) NOT NULL,
  `alamat` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `tbl_user`
--

INSERT INTO `tbl_user` (`id_user`, `nama_user`, `email_user`, `username`, `password`, `tgl_lahir`, `jekel`, `alamat`) VALUES
(1, 'Yoga Krisna Pradana', 'yogakrisnapradana29@gmail.com', 'yogaime', 'luak2016', '29 May 1999', 'L', 'Perumahan Telaga Bestari Blok F2 No 48, Kecamatan Sindang Jaya Tangerang'),
(2, 'Ryan Pujoko', 'ryanpujoko@gmail.com', 'ryanpujoko', 'ryanpujoko', '08 Mar 1996', 'L', 'Perumahan Telaga Bestari Blok G2 No 56'),
(3, 'Budi Sudirman', 'budisudirman@gmail.com', 'budi123', 'budi123', '09 Jul 1992', 'L', 'Perumahan Sata Yaru'),
(4, 'Nunu Kholiyana', 'nunukholiyana@gmail.com', 'nunukholiyana', 'nunu123', '07 Jul 1999', 'P', 'Perumahan Telaga Bestari Blok F2 No 35'),
(5, 'mouse tri', 'mouse@gmail.com', 'mouse 123', 'mouse123', '15 May 2020', 'L', 'Perumahan Forest Park');

-- --------------------------------------------------------

--
-- Table structure for table `tmp_keranjang`
--

CREATE TABLE `tmp_keranjang` (
  `id` int(11) NOT NULL,
  `id_barang` int(11) NOT NULL,
  `harga` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `username` varchar(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tmp_keranjang`
--

INSERT INTO `tmp_keranjang` (`id`, `id_barang`, `harga`, `jumlah`, `tanggal`, `username`) VALUES
(23, 8, 13000, 101, '2020-05-27', 'yogaime');

-- --------------------------------------------------------

--
-- Table structure for table `transaksi_detail`
--

CREATE TABLE `transaksi_detail` (
  `id_tdetail` int(11) NOT NULL,
  `id_pesan` int(11) NOT NULL,
  `id_barang` int(11) NOT NULL,
  `harga` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `transaksi_detail`
--

INSERT INTO `transaksi_detail` (`id_tdetail`, `id_pesan`, `id_barang`, `harga`, `jumlah`) VALUES
(1, 1, 8, 13000, 100),
(2, 1, 9, 25000, 121),
(3, 2, 8, 13000, 100),
(4, 2, 9, 25000, 100),
(5, 3, 8, 13000, 100),
(6, 3, 9, 25000, 100),
(7, 4, 9, 25000, 102),
(8, 4, 8, 13000, 100),
(9, 4, 10, 125000, 100),
(10, 5, 9, 25000, 200),
(11, 5, 8, 13000, 100),
(12, 6, 8, 13000, 100),
(13, 7, 8, 13000, 100),
(14, 7, 9, 25000, 100),
(15, 8, 8, 13000, 100),
(16, 8, 9, 25000, 100),
(17, 8, 10, 125000, 100),
(18, 9, 8, 13000, 100),
(19, 10, 8, 13000, 100),
(20, 10, 9, 25000, 100),
(21, 10, 10, 125000, 100);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `setup_barang`
--
ALTER TABLE `setup_barang`
  ADD PRIMARY KEY (`id_barang`),
  ADD UNIQUE KEY `id_barang_3` (`id_barang`),
  ADD KEY `id_barang` (`id_barang`),
  ADD KEY `id_barang_2` (`id_barang`),
  ADD KEY `id_barang_4` (`id_barang`);

--
-- Indexes for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  ADD PRIMARY KEY (`user_admin`);

--
-- Indexes for table `tbl_bukti`
--
ALTER TABLE `tbl_bukti`
  ADD PRIMARY KEY (`id_bukti`);

--
-- Indexes for table `tbl_pesan`
--
ALTER TABLE `tbl_pesan`
  ADD PRIMARY KEY (`id_pesan`),
  ADD KEY `id_pesan` (`id_pesan`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `id_pesan_2` (`id_pesan`);

--
-- Indexes for table `tbl_user`
--
ALTER TABLE `tbl_user`
  ADD PRIMARY KEY (`id_user`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `id_user_2` (`id_user`);

--
-- Indexes for table `tmp_keranjang`
--
ALTER TABLE `tmp_keranjang`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transaksi_detail`
--
ALTER TABLE `transaksi_detail`
  ADD PRIMARY KEY (`id_tdetail`),
  ADD KEY `id_tdetail` (`id_tdetail`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `contact`
--
ALTER TABLE `contact`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
--
-- AUTO_INCREMENT for table `setup_barang`
--
ALTER TABLE `setup_barang`
  MODIFY `id_barang` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;
--
-- AUTO_INCREMENT for table `tbl_bukti`
--
ALTER TABLE `tbl_bukti`
  MODIFY `id_bukti` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
--
-- AUTO_INCREMENT for table `tbl_user`
--
ALTER TABLE `tbl_user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
--
-- AUTO_INCREMENT for table `tmp_keranjang`
--
ALTER TABLE `tmp_keranjang`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;
--
-- AUTO_INCREMENT for table `transaksi_detail`
--
ALTER TABLE `transaksi_detail`
  MODIFY `id_tdetail` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;
--
-- Constraints for dumped tables
--

--
-- Constraints for table `tbl_bukti`
--
ALTER TABLE `tbl_bukti`
  ADD CONSTRAINT `tbl_bukti_ibfk_1` FOREIGN KEY (`id_bukti`) REFERENCES `tbl_pesan` (`id_pesan`);

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
