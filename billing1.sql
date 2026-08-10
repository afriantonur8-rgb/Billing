-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 06, 2026 at 10:52 AM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `billing`
--

-- --------------------------------------------------------

--
-- Table structure for table `churn_customers`
--

CREATE TABLE `churn_customers` (
  `id` int(11) NOT NULL,
  `id_karyawan` int(11) NOT NULL,
  `nama_pelanggan` varchar(255) NOT NULL,
  `paket_layanan` varchar(100) NOT NULL,
  `monthly_fee` decimal(12,2) NOT NULL,
  `tenure_months` int(11) NOT NULL,
  `support_tickets` int(11) NOT NULL,
  `payment_failures` int(11) NOT NULL,
  `avg_weekly_usage_hours` decimal(10,2) NOT NULL,
  `last_login_days_ago` int(11) NOT NULL,
  `prediction_result` tinyint(1) NOT NULL,
  `prediction_probability` decimal(5,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `churn_customers`
--

INSERT INTO `churn_customers` (`id`, `id_karyawan`, `nama_pelanggan`, `paket_layanan`, `monthly_fee`, `tenure_months`, `support_tickets`, `payment_failures`, `avg_weekly_usage_hours`, `last_login_days_ago`, `prediction_result`, `prediction_probability`, `created_at`, `updated_at`) VALUES
(1, 1, 'PT LocalMedia', 'Elite', '7999.00', 5, 1, 1, '2.00', 7, 1, '88.50', '2026-08-06 01:43:21', '2026-08-06 01:43:21'),
(2, 2, 'PT Sejahtera Utama', 'Elite', '7999.00', 4, 2, 0, '5.00', 3, 0, '27.48', '2026-08-06 01:43:21', '2026-08-06 01:43:21');

-- --------------------------------------------------------

--
-- Table structure for table `invoice`
--

CREATE TABLE `invoice` (
  `id_invoice` int(11) NOT NULL,
  `nomor_invoice` varchar(50) NOT NULL,
  `id_karyawan` int(11) NOT NULL,
  `tipe_paket` enum('Pro','Elite','Custom') NOT NULL,
  `deskripsi_paket` text DEFAULT NULL,
  `periode_langganan` int(11) NOT NULL,
  `tanggal_mulai` date NOT NULL,
  `tanggal_berakhir` date NOT NULL,
  `harga_per_bulan` decimal(15,2) NOT NULL,
  `subtotal` decimal(15,2) NOT NULL,
  `discount_percentage` decimal(5,2) DEFAULT 0.00,
  `discount_amount` decimal(15,2) DEFAULT 0.00,
  `subtotal_setelah_diskon` decimal(15,2) NOT NULL,
  `pajak_percentage` decimal(5,2) DEFAULT 0.00,
  `pajak_amount` decimal(15,2) DEFAULT 0.00,
  `total_harga` decimal(15,2) NOT NULL,
  `tanggal_invoice` date NOT NULL,
  `tanggal_jatuh_tempo` date NOT NULL,
  `status_invoice` enum('unpaid','paid') DEFAULT 'unpaid',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `invoice`
--

INSERT INTO `invoice` (`id_invoice`, `nomor_invoice`, `id_karyawan`, `tipe_paket`, `deskripsi_paket`, `periode_langganan`, `tanggal_mulai`, `tanggal_berakhir`, `harga_per_bulan`, `subtotal`, `discount_percentage`, `discount_amount`, `subtotal_setelah_diskon`, `pajak_percentage`, `pajak_amount`, `total_harga`, `tanggal_invoice`, `tanggal_jatuh_tempo`, `status_invoice`, `created_at`) VALUES
(1, 'INV-20251012-AE4IRV', 1, 'Pro', 'Langganan Paket Pro selama 1 bulan.', 1, '2025-10-12', '2025-11-12', '4999.00', '4999.00', '0.00', '0.00', '4999.00', '0.00', '0.00', '4999.00', '2025-10-12', '2025-10-19', 'unpaid', '2025-10-12 05:02:33'),
(2, 'INV-20251012-TRGGTI', 1, 'Pro', 'Langganan Paket Pro selama 2 bulan.', 2, '2025-10-12', '2025-12-12', '4999.00', '9998.00', '1.00', '99.98', '9898.02', '0.00', '0.00', '9898.02', '2025-10-12', '2025-10-19', 'unpaid', '2025-10-12 05:28:16'),
(3, 'INV-20251013-L4LFKT', 2, 'Elite', 'Langganan Paket Elite selama 3 bulan.', 3, '2025-10-13', '2026-01-13', '7999.00', '23997.00', '0.00', '0.00', '23997.00', '2.00', '479.94', '24476.94', '2025-10-13', '2025-10-20', 'unpaid', '2025-10-12 20:40:27'),
(4, 'INV-20251014-H88QCZ', 1, 'Elite', 'Langganan Paket Elite selama 5 bulan.', 5, '2025-10-14', '2026-03-14', '7999.00', '39995.00', '0.00', '0.00', '39995.00', '3.00', '1199.85', '41194.85', '2025-10-14', '2025-10-21', 'unpaid', '2025-10-14 00:18:03'),
(5, 'INV-20251015-DVP0FY', 2, 'Elite', 'Langganan Paket Elite selama 4 bulan.', 4, '2025-10-15', '2026-02-15', '7999.00', '31996.00', '5.00', '1599.80', '30396.20', '3.00', '911.89', '31308.09', '2025-10-15', '2025-10-22', 'paid', '2025-10-14 22:47:22');

-- --------------------------------------------------------

--
-- Table structure for table `karyawan`
--

CREATE TABLE `karyawan` (
  `id_karyawan` int(11) NOT NULL,
  `nama_perusahaan` varchar(255) NOT NULL,
  `alamat_perusahaan` text DEFAULT NULL,
  `telepon_perusahaan` varchar(20) DEFAULT NULL,
  `email_perusahaan` varchar(255) DEFAULT NULL,
  `nama_pic` varchar(100) DEFAULT NULL,
  `jabatan_pic` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `support_tickets` int(11) NOT NULL DEFAULT 0,
  `avg_weekly_usage_hours` decimal(10,2) NOT NULL DEFAULT 0.00,
  `last_login_days_ago` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `karyawan`
--

INSERT INTO `karyawan` (`id_karyawan`, `nama_perusahaan`, `alamat_perusahaan`, `telepon_perusahaan`, `email_perusahaan`, `nama_pic`, `jabatan_pic`, `created_at`, `updated_at`, `support_tickets`, `avg_weekly_usage_hours`, `last_login_days_ago`) VALUES
(1, 'PT LocalMedia', 'Karangdowo,Klaten', '087655743', 'infoLocalMedia@support.com', 'Ridwan Wahyu Febriyanto', 'Manager', '2025-10-09 07:41:56', '2026-08-06 01:22:12', 1, '2.00', 7),
(2, 'PT Sejahtera Utama', 'Cemani, Tipes, Kota Surakarta', '09874532290', 'SejahteraUtama@gmail.com', 'Aliefian Hendra Wardana', 'Direktur', '2025-10-13 03:36:52', '2026-08-06 01:23:17', 2, '5.00', 3),
(3, 'PT Solo Murni', 'Jl. Ahmad yani, Kerten', '085772805692', 'SoloMurni@gmail.com', 'Yoseph Yandi Bria', 'Manager', '2026-08-06 01:50:59', '2026-08-06 01:51:31', 1, '3.00', 6);

-- --------------------------------------------------------

--
-- Table structure for table `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id_pembayaran` int(11) NOT NULL,
  `id_invoice` int(11) DEFAULT NULL,
  `nomor_invoice` varchar(50) DEFAULT NULL,
  `metode_pembayaran` enum('transfer','virtual_account','credit_card','e-wallet') NOT NULL,
  `bank_tujuan` varchar(50) DEFAULT NULL,
  `nominal_bayar` decimal(15,2) NOT NULL,
  `tanggal_bayar` date DEFAULT NULL,
  `tanggal_konfirmasi` date DEFAULT NULL,
  `bukti_bayar` varchar(255) DEFAULT NULL,
  `status_pembayaran` enum('confirmed','rejected') DEFAULT 'confirmed',
  `catatan_admin` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pembayaran`
--

INSERT INTO `pembayaran` (`id_pembayaran`, `id_invoice`, `nomor_invoice`, `metode_pembayaran`, `bank_tujuan`, `nominal_bayar`, `tanggal_bayar`, `tanggal_konfirmasi`, `bukti_bayar`, `status_pembayaran`, `catatan_admin`, `created_at`, `updated_at`) VALUES
(1, 1, 'INV-20251012-AE4IRV', 'virtual_account', '', '4999.00', '2025-10-13', '2025-10-13', '1760370892_b07e8863737e6881294a.jpg', 'confirmed', '', '2025-10-13 08:54:52', '2025-10-13 08:54:52'),
(2, 5, 'INV-20251015-DVP0FY', 'virtual_account', '', '3130809.00', '2025-10-15', '2025-10-15', '1760507436_122af578a51b2bd99c20.jpg', 'confirmed', '', '2025-10-14 22:50:36', '2025-10-14 22:50:36');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `created_at`, `updated_at`) VALUES
(1, 'JasonTan', 'JasonTan@gmail.com', 'admin45', '2025-10-09 06:05:43', '2025-10-09 06:05:43');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `churn_customers`
--
ALTER TABLE `churn_customers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_churn_customer` (`id_karyawan`);

--
-- Indexes for table `invoice`
--
ALTER TABLE `invoice`
  ADD PRIMARY KEY (`id_invoice`),
  ADD UNIQUE KEY `nomor_invoice` (`nomor_invoice`),
  ADD KEY `id_karyawan` (`id_karyawan`);

--
-- Indexes for table `karyawan`
--
ALTER TABLE `karyawan`
  ADD PRIMARY KEY (`id_karyawan`);

--
-- Indexes for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id_pembayaran`),
  ADD KEY `id_invoice` (`id_invoice`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `churn_customers`
--
ALTER TABLE `churn_customers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `invoice`
--
ALTER TABLE `invoice`
  MODIFY `id_invoice` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `karyawan`
--
ALTER TABLE `karyawan`
  MODIFY `id_karyawan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id_pembayaran` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `churn_customers`
--
ALTER TABLE `churn_customers`
  ADD CONSTRAINT `fk_churn_customer` FOREIGN KEY (`id_karyawan`) REFERENCES `karyawan` (`id_karyawan`) ON DELETE CASCADE;

--
-- Constraints for table `invoice`
--
ALTER TABLE `invoice`
  ADD CONSTRAINT `fk_invoice_karyawan` FOREIGN KEY (`id_karyawan`) REFERENCES `karyawan` (`id_karyawan`) ON DELETE CASCADE;

--
-- Constraints for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `pembayaran_ibfk_1` FOREIGN KEY (`id_invoice`) REFERENCES `invoice` (`id_invoice`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
