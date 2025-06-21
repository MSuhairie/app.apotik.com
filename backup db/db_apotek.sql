-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 21 Jun 2025 pada 16.47
-- Versi server: 10.4.19-MariaDB
-- Versi PHP: 7.4.20

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_apotek`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_batch_obat`
--

CREATE TABLE `tb_batch_obat` (
  `id` int(11) NOT NULL,
  `id_obat` int(11) NOT NULL,
  `id_supplier` int(11) NOT NULL,
  `harga_beli` decimal(10,2) NOT NULL,
  `jumlah_masuk` int(11) NOT NULL,
  `jumlah_terjual` int(11) NOT NULL,
  `tanggal_masuk` datetime NOT NULL,
  `kadaluarsa` date NOT NULL,
  `statusenabled` enum('t','f') NOT NULL DEFAULT 't'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `tb_batch_obat`
--

INSERT INTO `tb_batch_obat` (`id`, `id_obat`, `id_supplier`, `harga_beli`, `jumlah_masuk`, `jumlah_terjual`, `tanggal_masuk`, `kadaluarsa`, `statusenabled`) VALUES
(7, 2, 2, '15666.00', 22, 7, '2025-06-07 20:05:00', '2025-06-14', 't');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_detail_pembelian`
--

CREATE TABLE `tb_detail_pembelian` (
  `id` int(11) NOT NULL,
  `id_transaksi_pembelian` int(11) NOT NULL,
  `id_batch_obat` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `harga_beli` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `statusenabled` enum('t','f') NOT NULL DEFAULT 't'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `tb_detail_pembelian`
--

INSERT INTO `tb_detail_pembelian` (`id`, `id_transaksi_pembelian`, `id_batch_obat`, `jumlah`, `harga_beli`, `subtotal`, `statusenabled`) VALUES
(1, 1, 1, 13, '1000.00', '13000.00', 't'),
(2, 1, 2, 12, '2344.00', '28128.00', 't'),
(3, 1, 3, 33, '2500.00', '82500.00', 't'),
(4, 2, 7, 22, '15666.00', '344652.00', 't');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_detail_penjualan`
--

CREATE TABLE `tb_detail_penjualan` (
  `id` int(11) NOT NULL,
  `id_transaksi_penjualan` int(11) NOT NULL,
  `id_batch_obat` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `harga_satuan` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `statusenabled` enum('t','f') NOT NULL DEFAULT 't'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `tb_detail_penjualan`
--

INSERT INTO `tb_detail_penjualan` (`id`, `id_transaksi_penjualan`, `id_batch_obat`, `jumlah`, `harga_satuan`, `subtotal`, `statusenabled`) VALUES
(9, 6, 7, 2, '18799.00', '37598.00', 't');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_obat`
--

CREATE TABLE `tb_obat` (
  `id` int(11) NOT NULL,
  `kode_obat` varchar(255) NOT NULL,
  `nama_obat` varchar(255) NOT NULL,
  `id_satuan` int(11) NOT NULL,
  `harga_jual` decimal(10,2) NOT NULL,
  `persen_keuntungan` decimal(5,2) NOT NULL,
  `statusenabled` enum('t','f') NOT NULL DEFAULT 't'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `tb_obat`
--

INSERT INTO `tb_obat` (`id`, `kode_obat`, `nama_obat`, `id_satuan`, `harga_jual`, `persen_keuntungan`, `statusenabled`) VALUES
(1, '250531001', 'Paracetamol 500 mg', 7, '0.00', '20.00', 't'),
(2, '250531002', 'Amoxilin', 7, '10000.00', '20.00', 't'),
(3, '250601003', 'Codeine', 1, '11000.00', '10.00', 't'),
(4, '250601004', 'Ibuprofen 400 mg', 1, '5000.00', '10.00', 't'),
(5, '250601005', 'Acetin', 7, '2000.00', '10.00', 't'),
(6, '250605006', 'Bestalin 25 mg', 7, '10000.00', '0.00', 't'),
(7, '250605007', 'Metronidazole 500 mg', 7, '0.00', '20.00', 't'),
(8, '250605008', 'f', 1, '0.00', '0.00', 'f'),
(9, '250605009', 'sas', 1, '0.00', '0.00', 'f'),
(10, '250605010', 'Eltazon', 7, '0.00', '30.00', 't');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_pelanggan`
--

CREATE TABLE `tb_pelanggan` (
  `id` int(11) NOT NULL,
  `nama_pelanggan` varchar(255) NOT NULL,
  `notelp` varchar(255) NOT NULL,
  `alamat` text NOT NULL,
  `statusenabled` enum('t','f') NOT NULL DEFAULT 't'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `tb_pelanggan`
--

INSERT INTO `tb_pelanggan` (`id`, `nama_pelanggan`, `notelp`, `alamat`, `statusenabled`) VALUES
(1, 'beru', '111', 'jusa', 'f'),
(2, 'Joni Eka Putra', '082297821198', 'Tiku', 't'),
(3, 'Fajri Rahmat', '082265789011', 'Batam', 't'),
(4, 'Anisa Bahar', '082189734444', 'Pekanbaru', 't'),
(5, 'Salman Khan', '087277679023', 'India', 't');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_role`
--

CREATE TABLE `tb_role` (
  `id` int(11) NOT NULL,
  `nama_role` varchar(255) NOT NULL,
  `statusenabled` enum('t','f') NOT NULL DEFAULT 't'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `tb_role`
--

INSERT INTO `tb_role` (`id`, `nama_role`, `statusenabled`) VALUES
(1, 'Admin', 't'),
(2, 'Apoteker', 't');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_satuan`
--

CREATE TABLE `tb_satuan` (
  `id` int(11) NOT NULL,
  `nama_satuan` varchar(255) NOT NULL,
  `statusenabled` enum('t','f') NOT NULL DEFAULT 't'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `tb_satuan`
--

INSERT INTO `tb_satuan` (`id`, `nama_satuan`, `statusenabled`) VALUES
(1, 'Pcs', 't'),
(2, 'Box', 't'),
(3, 'Kg', 't'),
(4, 'hallo dek', 'f'),
(5, 'bodoh', 'f'),
(6, 'saas', 'f'),
(7, 'Tab', 't');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_supplier`
--

CREATE TABLE `tb_supplier` (
  `id` int(11) NOT NULL,
  `nama_supplier` varchar(255) NOT NULL,
  `notelp` varchar(255) NOT NULL,
  `alamat` text NOT NULL,
  `statusenabled` enum('t','f') NOT NULL DEFAULT 't'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `tb_supplier`
--

INSERT INTO `tb_supplier` (`id`, `nama_supplier`, `notelp`, `alamat`, `statusenabled`) VALUES
(1, 'Farhan', '082285409077', 'Padang', 't'),
(2, 'Budi Santoso', '082345607366', 'Dharmasraya', 't'),
(3, 'Sintia Putri Andini', '082290887777', 'Pesisir Selatan', 't'),
(4, 'Suhaimi', '082298347789', 'Surabaya', 't');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_transaksi_pembelian`
--

CREATE TABLE `tb_transaksi_pembelian` (
  `id` int(11) NOT NULL,
  `id_supplier` int(11) NOT NULL,
  `no_transaksi_pembelian` varchar(255) NOT NULL,
  `tanggal_pembelian` datetime NOT NULL,
  `total_harga` decimal(10,2) NOT NULL,
  `statusenabled` enum('t','f') NOT NULL DEFAULT 't'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `tb_transaksi_pembelian`
--

INSERT INTO `tb_transaksi_pembelian` (`id`, `id_supplier`, `no_transaksi_pembelian`, `tanggal_pembelian`, `total_harga`, `statusenabled`) VALUES
(1, 1, 'SUP-1749298704', '2025-06-07 19:17:00', '123628.00', 't'),
(2, 2, 'SUP-1749301534', '2025-06-07 20:05:00', '344652.00', 't');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_transaksi_penjualan`
--

CREATE TABLE `tb_transaksi_penjualan` (
  `id` int(11) NOT NULL,
  `id_pelanggan` int(11) NOT NULL,
  `no_transaksi_penjualan` varchar(255) NOT NULL,
  `tanggal_transaksi` datetime NOT NULL,
  `total_harga` decimal(10,2) NOT NULL,
  `bayar` decimal(10,2) NOT NULL,
  `kembalian_bayar` decimal(10,2) NOT NULL,
  `statusenabled` enum('t','f') NOT NULL DEFAULT 't'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `tb_transaksi_penjualan`
--

INSERT INTO `tb_transaksi_penjualan` (`id`, `id_pelanggan`, `no_transaksi_penjualan`, `tanggal_transaksi`, `total_harga`, `bayar`, `kembalian_bayar`, `statusenabled`) VALUES
(6, 3, 'INV-1749302725', '2025-06-07 20:25:00', '37598.00', '100000.00', '62402.00', 't');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_user`
--

CREATE TABLE `tb_user` (
  `id` int(11) NOT NULL,
  `id_role` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(255) NOT NULL,
  `statusenabled` enum('t','f') NOT NULL DEFAULT 't',
  `createdAt` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `tb_user`
--

INSERT INTO `tb_user` (`id`, `id_role`, `username`, `password`, `nama_lengkap`, `statusenabled`, `createdAt`) VALUES
(1, 1, 'admin', 'admin', 'M. Suhairie', 't', '2025-05-30 20:19:30'),
(2, 2, 'apoteker', 'apoteker', 'Ahmad Syarif', 't', '2025-05-30 20:19:30'),
(26, 1, 's', 's', 's', 'f', '2025-05-31 03:09:11'),
(27, 1, 'jamal', 'jamal', 'Jamal', 't', '2025-05-31 03:16:54'),
(28, 2, 'sa', 'sas', 'sa', 'f', '2025-06-01 00:10:40');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `tb_batch_obat`
--
ALTER TABLE `tb_batch_obat`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `tb_detail_pembelian`
--
ALTER TABLE `tb_detail_pembelian`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `tb_detail_penjualan`
--
ALTER TABLE `tb_detail_penjualan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `tb_obat`
--
ALTER TABLE `tb_obat`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `tb_pelanggan`
--
ALTER TABLE `tb_pelanggan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `tb_role`
--
ALTER TABLE `tb_role`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `tb_satuan`
--
ALTER TABLE `tb_satuan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `tb_supplier`
--
ALTER TABLE `tb_supplier`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `tb_transaksi_pembelian`
--
ALTER TABLE `tb_transaksi_pembelian`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `tb_transaksi_penjualan`
--
ALTER TABLE `tb_transaksi_penjualan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `tb_user`
--
ALTER TABLE `tb_user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `tb_batch_obat`
--
ALTER TABLE `tb_batch_obat`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `tb_detail_pembelian`
--
ALTER TABLE `tb_detail_pembelian`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `tb_detail_penjualan`
--
ALTER TABLE `tb_detail_penjualan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `tb_obat`
--
ALTER TABLE `tb_obat`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `tb_pelanggan`
--
ALTER TABLE `tb_pelanggan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `tb_role`
--
ALTER TABLE `tb_role`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `tb_satuan`
--
ALTER TABLE `tb_satuan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `tb_supplier`
--
ALTER TABLE `tb_supplier`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `tb_transaksi_pembelian`
--
ALTER TABLE `tb_transaksi_pembelian`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `tb_transaksi_penjualan`
--
ALTER TABLE `tb_transaksi_penjualan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `tb_user`
--
ALTER TABLE `tb_user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
