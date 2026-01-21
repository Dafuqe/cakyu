-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 08 Jan 2026 pada 15.22
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `cakyu_order`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `customersession`
--

CREATE TABLE `customersession` (
  `IdSession` int(11) NOT NULL,
  `NomorMeja` int(11) NOT NULL,
  `NamaPelanggan` varchar(100) NOT NULL,
  `WaktuAkses` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `customersession`
--

INSERT INTO `customersession` (`IdSession`, `NomorMeja`, `NamaPelanggan`, `WaktuAkses`) VALUES
(1, 5, '7', '2025-12-08 09:56:21'),
(2, 2, 'habibi', '2025-12-11 22:18:18'),
(3, 3, 'tio', '2025-12-12 07:31:46'),
(4, 1, 'surya', '2025-12-12 12:59:17'),
(5, 3, 'prima', '2025-12-14 14:09:22'),
(6, 4, 'ngatno', '2025-12-15 03:33:28'),
(7, 2, 'ade', '2025-12-15 13:57:13'),
(8, 6, 'reza', '2025-12-17 05:50:37'),
(9, 1, 'dede', '2025-12-17 07:44:43'),
(10, 3, 'riko', '2025-12-17 07:53:14'),
(11, 7, 'bib', '2025-12-17 07:57:38'),
(12, 8, 'ari', '2025-12-17 08:02:14'),
(13, 9, 'diano', '2025-12-17 08:12:40'),
(14, 11, 'raka', '2025-12-17 10:54:19'),
(15, 15, 'riska', '2025-12-17 10:56:30'),
(16, 16, 'budi', '2025-12-17 14:55:44'),
(17, 17, 'tirta', '2025-12-18 17:10:32'),
(18, 10, 'deni cagur', '2026-01-01 12:47:15'),
(19, 13, 'bilar', '2026-01-01 17:32:00'),
(20, 16, 'reno', '2026-01-02 00:25:28'),
(21, 11, 'Diki', '2026-01-02 01:32:36'),
(22, 5, 'Nabil', '2026-01-02 02:06:20'),
(23, 6, 'Sandi', '2026-01-03 02:35:57'),
(24, 16, 'vio', '2026-01-03 04:13:34'),
(25, 11, 'sebina', '2026-01-03 04:28:50'),
(26, 13, 'Farno', '2026-01-03 04:40:59'),
(27, 5, 'Bintang', '2026-01-03 05:50:46'),
(28, 3, 'sebina', '2026-01-03 06:35:50'),
(29, 13, 'riski', '2026-01-05 03:48:27'),
(30, 4, 'nabil', '2026-01-05 03:54:53');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori`
--

CREATE TABLE `kategori` (
  `IdKategori` int(11) NOT NULL,
  `NamaKategori` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kategori`
--

INSERT INTO `kategori` (`IdKategori`, `NamaKategori`) VALUES
(1, 'Makanan'),
(2, 'Minuman'),
(3, 'Gorengan');

-- --------------------------------------------------------

--
-- Struktur dari tabel `meja`
--

CREATE TABLE `meja` (
  `id_meja` int(11) NOT NULL,
  `nomor_meja` int(11) NOT NULL,
  `kapasitas` int(11) DEFAULT 4,
  `status` enum('tersedia','terisi') DEFAULT 'tersedia',
  `qr_code` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `meja`
--

INSERT INTO `meja` (`id_meja`, `nomor_meja`, `kapasitas`, `status`, `qr_code`) VALUES
(1, 1, 4, 'tersedia', NULL),
(2, 2, 4, 'tersedia', NULL),
(3, 3, 2, 'tersedia', NULL),
(4, 4, 4, 'tersedia', NULL),
(5, 5, 6, 'tersedia', NULL),
(6, 6, 4, 'tersedia', NULL),
(7, 7, 4, 'tersedia', NULL),
(8, 8, 2, 'tersedia', NULL),
(9, 9, 4, 'tersedia', NULL),
(10, 10, 6, 'tersedia', NULL),
(11, 11, 4, 'tersedia', NULL),
(12, 12, 4, 'tersedia', NULL),
(13, 13, 2, 'tersedia', NULL),
(14, 14, 4, 'tersedia', NULL),
(15, 15, 4, 'tersedia', NULL),
(16, 16, 4, 'tersedia', NULL),
(17, 17, 2, 'tersedia', NULL),
(18, 18, 4, 'tersedia', NULL),
(19, 19, 6, 'tersedia', NULL),
(20, 20, 4, 'tersedia', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `menu`
--

CREATE TABLE `menu` (
  `IdMenu` int(11) NOT NULL,
  `NamaMenu` varchar(100) NOT NULL,
  `Kategori` varchar(50) NOT NULL,
  `Deskripsi` text DEFAULT NULL,
  `Harga` decimal(10,2) NOT NULL,
  `Foto` varchar(255) DEFAULT NULL,
  `Status` enum('tersedia','habis') NOT NULL,
  `IdKategori` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `menu`
--

INSERT INTO `menu` (`IdMenu`, `NamaMenu`, `Kategori`, `Deskripsi`, `Harga`, `Foto`, `Status`, `IdKategori`) VALUES
(2, 'Nasi Goreng', 'Makanan', 'Mantap Lezat dan Bergizi', 15000.00, 'menu_1765469946.jpg', 'tersedia', 0),
(3, 'Es Teh', 'Minuman', 'Segerrr dan Berenergi', 3000.00, 'menu_1765470250.jpg', 'tersedia', 0),
(5, 'Tempe Mendoan', 'Gorengan', 'Renyah dan Lezat', 1000.00, 'menu_1765470958.jpg', 'tersedia', 0),
(6, 'Soto Lamongan', 'Makanan', 'Segerrr dan Bergizi', 10000.00, 'menu_1765503334.jpg', 'tersedia', 0);

-- --------------------------------------------------------

--
-- Struktur dari tabel `orderdetail`
--

CREATE TABLE `orderdetail` (
  `IdDetail` int(11) NOT NULL,
  `IdOrder` int(11) NOT NULL,
  `IdMenu` int(11) NOT NULL,
  `Jumlah` int(11) NOT NULL,
  `SubTotal` decimal(10,2) NOT NULL,
  `Catatan` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `orderdetail`
--

INSERT INTO `orderdetail` (`IdDetail`, `IdOrder`, `IdMenu`, `Jumlah`, `SubTotal`, `Catatan`) VALUES
(11, 3, 6, 1, 10000.00, NULL),
(12, 4, 2, 3, 45000.00, NULL),
(13, 4, 3, 2, 6000.00, NULL),
(14, 4, 6, 1, 10000.00, NULL),
(15, 4, 5, 5, 5000.00, NULL),
(16, 5, 2, 3, 45000.00, NULL),
(17, 5, 3, 2, 6000.00, NULL),
(18, 5, 5, 5, 5000.00, NULL),
(19, 5, 6, 1, 10000.00, NULL),
(20, 6, 2, 2, 30000.00, NULL),
(21, 7, 6, 1, 10000.00, NULL),
(22, 7, 3, 1, 3000.00, NULL),
(23, 8, 2, 1, 15000.00, NULL),
(24, 8, 6, 2, 20000.00, NULL),
(25, 9, 2, 3, 45000.00, NULL),
(26, 9, 6, 3, 30000.00, NULL),
(27, 9, 3, 3, 9000.00, NULL),
(28, 10, 2, 1, 15000.00, NULL),
(29, 11, 2, 2, 30000.00, NULL),
(30, 11, 6, 1, 10000.00, NULL),
(31, 12, 2, 2, 30000.00, NULL),
(32, 13, 2, 2, 30000.00, NULL),
(33, 14, 2, 1, 15000.00, NULL),
(34, 14, 3, 1, 3000.00, NULL),
(35, 15, 2, 1, 15000.00, NULL),
(37, 17, 6, 2, 20000.00, NULL),
(38, 17, 3, 1, 3000.00, NULL),
(39, 18, 2, 2, 30000.00, NULL),
(40, 18, 3, 1, 3000.00, NULL),
(41, 19, 2, 2, 30000.00, NULL),
(42, 20, 6, 1, 10000.00, NULL),
(43, 20, 2, 2, 30000.00, NULL),
(44, 21, 2, 2, 30000.00, 'kurangi bawang'),
(45, 21, 6, 2, 20000.00, 'kuahnya dibanyakin'),
(46, 22, 2, 1, 15000.00, 'nasi goreng pedes'),
(47, 22, 6, 1, 10000.00, 'kuah dikurangin'),
(53, 23, 6, 3, 30000.00, ''),
(54, 23, 2, 1, 15000.00, 'tidak pedas'),
(80, 24, 3, 1, 3000.00, ''),
(84, 26, 6, 1, 10000.00, 'kurangi kuahnya'),
(86, 27, 2, 1, 15000.00, 'Kurangi pedas'),
(88, 28, 2, 1, 15000.00, ''),
(91, 29, 2, 1, 15000.00, 'Cabe nya setengah saja'),
(92, 29, 3, 1, 3000.00, 'Gula sedikit saja'),
(97, 30, 2, 1, 15000.00, 'Agak pedes'),
(98, 30, 3, 1, 3000.00, 'Es teh Tawar'),
(101, 31, 2, 1, 15000.00, 'pedas'),
(103, 32, 6, 1, 10000.00, ''),
(106, 33, 2, 2, 30000.00, 'pedas banget'),
(107, 33, 3, 1, 3000.00, 'tawar'),
(111, 34, 2, 1, 15000.00, 'Tanpa Bawang'),
(112, 34, 3, 1, 3000.00, 'Es tawar'),
(113, 34, 5, 1, 1000.00, ''),
(116, 35, 2, 1, 15000.00, ''),
(117, 35, 3, 1, 3000.00, ''),
(122, 36, 5, 1, 1000.00, ''),
(123, 36, 2, 1, 15000.00, ''),
(125, 37, 6, 1, 10000.00, 'tidak pedas'),
(128, 38, 5, 1, 1000.00, ''),
(129, 38, 6, 1, 10000.00, 'pedes'),
(130, 39, 5, 1, 1000.00, ''),
(131, 39, 6, 1, 10000.00, 'pedes');

-- --------------------------------------------------------

--
-- Struktur dari tabel `orders`
--

CREATE TABLE `orders` (
  `IdOrder` int(11) NOT NULL,
  `IdSession` int(11) NOT NULL,
  `TanggalOrder` datetime DEFAULT current_timestamp(),
  `TotalHarga` decimal(10,2) NOT NULL DEFAULT 0.00,
  `Catatan` text DEFAULT NULL,
  `Status` enum('Menunggu Konfirmasi','Diproses','Selesai','Dibatalkan') NOT NULL,
  `snap_token` text DEFAULT NULL,
  `midtrans_order_id` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `orders`
--

INSERT INTO `orders` (`IdOrder`, `IdSession`, `TanggalOrder`, `TotalHarga`, `Catatan`, `Status`, `snap_token`, `midtrans_order_id`) VALUES
(1, 2, '2025-12-11 22:42:22', 0.00, NULL, 'Selesai', NULL, NULL),
(2, 2, '2025-12-11 22:52:56', 0.00, NULL, 'Selesai', NULL, NULL),
(3, 4, '2025-12-12 12:59:48', 0.00, NULL, 'Selesai', NULL, NULL),
(4, 5, '2025-12-14 14:09:26', 66000.00, 'pedas sedikit', 'Selesai', NULL, NULL),
(5, 5, '2025-12-14 14:45:00', 66000.00, 'tidak pedas', 'Selesai', NULL, NULL),
(6, 5, '2025-12-14 15:15:01', 30000.00, 'pedas', 'Selesai', NULL, NULL),
(7, 5, '2025-12-14 15:22:54', 13000.00, NULL, 'Selesai', NULL, NULL),
(8, 6, '2025-12-15 03:39:19', 35000.00, NULL, 'Selesai', NULL, NULL),
(9, 6, '2025-12-15 04:10:57', 84000.00, NULL, 'Selesai', NULL, NULL),
(10, 7, '2025-12-15 16:29:06', 15000.00, 'enak', 'Selesai', NULL, NULL),
(11, 8, '2025-12-17 05:50:52', 40000.00, NULL, 'Selesai', NULL, NULL),
(12, 9, '2025-12-17 07:44:56', 30000.00, 'enak', 'Selesai', NULL, NULL),
(13, 9, '2025-12-17 07:46:06', 30000.00, NULL, 'Selesai', NULL, NULL),
(14, 10, '2025-12-17 07:53:17', 18000.00, NULL, 'Selesai', NULL, NULL),
(15, 11, '2025-12-17 07:57:41', 15000.00, NULL, 'Selesai', NULL, NULL),
(16, 12, '2025-12-17 08:02:17', 0.00, NULL, 'Selesai', NULL, NULL),
(17, 12, '2025-12-17 08:31:25', 23000.00, NULL, 'Selesai', NULL, NULL),
(18, 14, '2025-12-17 10:54:33', 33000.00, 'enak', 'Selesai', NULL, NULL),
(19, 15, '2025-12-17 10:56:32', 30000.00, NULL, 'Selesai', NULL, NULL),
(20, 18, '2026-01-01 12:47:17', 40000.00, 'enakk', 'Selesai', NULL, NULL),
(21, 18, '2026-01-01 13:13:19', 50000.00, 'enak', 'Selesai', NULL, NULL),
(22, 18, '2026-01-01 13:42:44', 25000.00, NULL, 'Selesai', NULL, NULL),
(23, 18, '2026-01-01 14:40:42', 45000.00, 'makanan terenak', 'Selesai', NULL, NULL),
(24, 18, '2026-01-01 15:35:13', 3000.00, NULL, 'Selesai', NULL, NULL),
(25, 19, '2026-01-01 17:32:14', 0.00, NULL, 'Selesai', NULL, NULL),
(26, 20, '2026-01-02 00:25:32', 10000.00, 'tambahin nasi putih', 'Selesai', NULL, NULL),
(27, 21, '2026-01-02 01:32:56', 15000.00, 'Enak', 'Selesai', NULL, NULL),
(28, 21, '2026-01-02 01:33:42', 15000.00, NULL, 'Selesai', NULL, NULL),
(29, 22, '2026-01-02 02:06:38', 18000.00, NULL, 'Selesai', NULL, NULL),
(30, 23, '2026-01-03 02:36:18', 18000.00, 'Dipercepat ya kak', 'Selesai', NULL, NULL),
(31, 24, '2026-01-03 04:13:42', 15000.00, NULL, 'Selesai', 'e76fdd42-a70a-4524-a44c-eefc59b768ff', 'CAKYU-31-1767410040'),
(32, 24, '2026-01-03 04:16:28', 10000.00, NULL, 'Selesai', 'aa6d5fa7-e801-4093-b864-726cb864ed0f', 'CAKYU-32-1767410190'),
(33, 25, '2026-01-03 04:29:05', 33000.00, NULL, 'Selesai', '965a0aaa-2b49-4ff4-aeea-82422c3d86eb', 'CAKYU-33-1767411139'),
(34, 26, '2026-01-03 04:41:01', 19000.00, 'Kalau bisa agak cepat', 'Selesai', '1bdbd2d7-a440-4601-8128-71a2cd35b380', 'CAKYU-34-1767411686'),
(35, 27, '2026-01-03 05:50:48', 18000.00, NULL, 'Selesai', '4512a569-e91a-4340-a91d-6dd4f099ac42', 'CAKYU-35-1767416186'),
(36, 25, '2026-01-03 06:36:50', 16000.00, NULL, 'Selesai', 'aca27323-742d-450f-8eed-03e4c3ffe443', 'CAKYU-36-1767418748'),
(37, 29, '2026-01-05 03:48:30', 10000.00, NULL, 'Selesai', 'f1060651-441e-4e12-a125-757f1fbd043b', 'CAKYU-37-1767581331'),
(38, 30, '2026-01-05 03:55:14', 11000.00, NULL, 'Selesai', 'fee30900-702e-4872-bddd-276f5e0e8eb5', 'CAKYU-38-1767581723'),
(39, 30, '2026-01-05 03:57:33', 11000.00, NULL, 'Selesai', '0b0cbe30-84cb-4cd1-b943-df524865c968', 'CAKYU-39-1767581863');

-- --------------------------------------------------------

--
-- Struktur dari tabel `payment`
--

CREATE TABLE `payment` (
  `IdPayment` int(11) NOT NULL,
  `IdOrder` int(11) NOT NULL,
  `Metode` enum('QRIS','COD') NOT NULL,
  `StatusBayar` enum('Menunggu Verifikasi','Lunas','Gagal') NOT NULL,
  `transaction_id` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `payment`
--

INSERT INTO `payment` (`IdPayment`, `IdOrder`, `Metode`, `StatusBayar`, `transaction_id`) VALUES
(1, 4, 'COD', 'Menunggu Verifikasi', NULL),
(2, 5, 'QRIS', 'Menunggu Verifikasi', NULL),
(3, 5, 'QRIS', 'Menunggu Verifikasi', NULL),
(4, 6, 'COD', 'Menunggu Verifikasi', NULL),
(5, 7, 'COD', 'Menunggu Verifikasi', NULL),
(6, 8, 'QRIS', 'Menunggu Verifikasi', NULL),
(7, 9, 'COD', 'Menunggu Verifikasi', NULL),
(8, 9, 'COD', 'Menunggu Verifikasi', NULL),
(9, 10, 'QRIS', 'Menunggu Verifikasi', NULL),
(10, 11, 'QRIS', 'Menunggu Verifikasi', NULL),
(11, 12, 'QRIS', 'Menunggu Verifikasi', NULL),
(12, 13, 'COD', 'Menunggu Verifikasi', NULL),
(13, 15, 'QRIS', 'Menunggu Verifikasi', NULL),
(14, 18, 'QRIS', 'Menunggu Verifikasi', NULL),
(15, 19, 'QRIS', 'Menunggu Verifikasi', NULL),
(16, 20, 'COD', 'Menunggu Verifikasi', NULL),
(17, 21, 'COD', 'Menunggu Verifikasi', NULL),
(18, 22, 'COD', 'Menunggu Verifikasi', NULL),
(19, 23, 'COD', 'Menunggu Verifikasi', NULL),
(20, 24, 'QRIS', 'Menunggu Verifikasi', NULL),
(21, 26, 'COD', 'Menunggu Verifikasi', NULL),
(22, 27, 'QRIS', 'Menunggu Verifikasi', NULL),
(23, 29, 'COD', 'Menunggu Verifikasi', NULL),
(24, 30, 'QRIS', 'Menunggu Verifikasi', NULL),
(25, 31, '', 'Menunggu Verifikasi', '4a596732-45ae-4e4e-8fc9-615b16fc9446'),
(26, 32, '', 'Menunggu Verifikasi', '3b0ae32b-cbe1-4691-ad33-f84dc6d2e924'),
(27, 33, '', 'Menunggu Verifikasi', 'e906a5b8-c1a4-4355-82e7-898dd2e8c613'),
(28, 34, '', 'Menunggu Verifikasi', '9d8e5da0-56e5-4aed-ba1a-97282c1ed560'),
(29, 35, '', 'Menunggu Verifikasi', '69944d7f-3248-42fd-8cf7-a6c042484caa'),
(30, 36, '', 'Menunggu Verifikasi', '3f10d2b0-f96b-471d-aaae-80fdc4e45f96'),
(31, 37, '', 'Menunggu Verifikasi', 'a1433d08-c79a-48c4-81d1-157b9ca8b78b'),
(32, 39, '', 'Menunggu Verifikasi', '0c71711b-1840-4ace-ab46-d1c39587f96c');

-- --------------------------------------------------------

--
-- Struktur dari tabel `payment_settings`
--

CREATE TABLE `payment_settings` (
  `id` int(11) NOT NULL,
  `qris_image` varchar(255) DEFAULT NULL,
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `payment_settings`
--

INSERT INTO `payment_settings` (`id`, `qris_image`, `updated_at`) VALUES
(1, 'qris_1765721558.jpg', '2025-12-14 15:12:38');

-- --------------------------------------------------------

--
-- Struktur dari tabel `user`
--

CREATE TABLE `user` (
  `IdUser` int(11) NOT NULL,
  `Username` varchar(50) NOT NULL,
  `Password` varchar(255) NOT NULL,
  `Role` enum('admin','pemilik') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `user`
--

INSERT INTO `user` (`IdUser`, `Username`, `Password`, `Role`) VALUES
(1, 'admincakyu', 'e10adc3949ba59abbe56e057f20f883e', 'pemilik');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `customersession`
--
ALTER TABLE `customersession`
  ADD PRIMARY KEY (`IdSession`);

--
-- Indeks untuk tabel `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`IdKategori`);

--
-- Indeks untuk tabel `meja`
--
ALTER TABLE `meja`
  ADD PRIMARY KEY (`id_meja`),
  ADD UNIQUE KEY `nomor_meja` (`nomor_meja`);

--
-- Indeks untuk tabel `menu`
--
ALTER TABLE `menu`
  ADD PRIMARY KEY (`IdMenu`),
  ADD KEY `IdKategori` (`IdKategori`);

--
-- Indeks untuk tabel `orderdetail`
--
ALTER TABLE `orderdetail`
  ADD PRIMARY KEY (`IdDetail`),
  ADD KEY `IdOrder` (`IdOrder`),
  ADD KEY `IdMenu` (`IdMenu`);

--
-- Indeks untuk tabel `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`IdOrder`),
  ADD KEY `IdSession` (`IdSession`);

--
-- Indeks untuk tabel `payment`
--
ALTER TABLE `payment`
  ADD PRIMARY KEY (`IdPayment`),
  ADD KEY `IdOrder` (`IdOrder`);

--
-- Indeks untuk tabel `payment_settings`
--
ALTER TABLE `payment_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`IdUser`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `customersession`
--
ALTER TABLE `customersession`
  MODIFY `IdSession` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT untuk tabel `kategori`
--
ALTER TABLE `kategori`
  MODIFY `IdKategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `meja`
--
ALTER TABLE `meja`
  MODIFY `id_meja` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT untuk tabel `menu`
--
ALTER TABLE `menu`
  MODIFY `IdMenu` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `orderdetail`
--
ALTER TABLE `orderdetail`
  MODIFY `IdDetail` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=132;

--
-- AUTO_INCREMENT untuk tabel `orders`
--
ALTER TABLE `orders`
  MODIFY `IdOrder` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT untuk tabel `payment`
--
ALTER TABLE `payment`
  MODIFY `IdPayment` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT untuk tabel `payment_settings`
--
ALTER TABLE `payment_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `user`
--
ALTER TABLE `user`
  MODIFY `IdUser` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `orderdetail`
--
ALTER TABLE `orderdetail`
  ADD CONSTRAINT `orderdetail_ibfk_1` FOREIGN KEY (`IdOrder`) REFERENCES `orders` (`IdOrder`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `orderdetail_ibfk_2` FOREIGN KEY (`IdMenu`) REFERENCES `menu` (`IdMenu`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`IdSession`) REFERENCES `customersession` (`IdSession`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `payment`
--
ALTER TABLE `payment`
  ADD CONSTRAINT `payment_ibfk_1` FOREIGN KEY (`IdOrder`) REFERENCES `orders` (`IdOrder`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
