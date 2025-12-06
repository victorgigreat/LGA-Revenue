-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 06, 2025 at 02:27 PM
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
-- Database: `ekiti_billing`
--

-- --------------------------------------------------------

--
-- Table structure for table `bills`
--

CREATE TABLE `bills` (
  `id` int(11) NOT NULL,
  `lga` varchar(100) NOT NULL,
  `payer_name` varchar(255) NOT NULL,
  `business_address` text NOT NULL,
  `receipt_no` varchar(50) NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `business_type` enum('pos','restaurant','hotel','filing station','other') NOT NULL,
  `issue_date` date DEFAULT curdate(),
  `description` text DEFAULT NULL,
  `rate_officer` varchar(255) NOT NULL,
  `remark` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `owner_code` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bills`
--

INSERT INTO `bills` (`id`, `lga`, `payer_name`, `business_address`, `receipt_no`, `amount`, `business_type`, `issue_date`, `description`, `rate_officer`, `remark`, `created_at`, `owner_code`) VALUES
(1, 'Ado', 'buch', 'ado', 'EK2025-0A3E8804', '5000.00', 'pos', '2025-12-06', '2025 shop tax bill', 'Jack Smith', 'You are given 7 days ultimatum to pay the bill to avoid expiration sanction fees', '2025-12-06 11:20:52', ''),
(3, 'Ado', 'mike James', 'Ado in Bashi', 'EK2025-120E4288', '6000.00', 'filing station', '2025-12-06', '2025 assessment bills', 'Bethel', 'Please pay your bill with 7 days of receiving this billing statement to avoid penalties of 25%', '2025-12-06 11:48:42', 'mikejamesstation'),
(5, 'Ado', 'Francis', 'Lagos', 'EK2025-0D2AB8CE', '7000.00', 'pos', '2025-12-06', 'Annual 2025 billing statement', 'Joseph Bill', 'Please pay', '2025-12-06 12:04:59', 'francisshop'),
(6, 'Ado', 'Uchenna', 'Adebayo', 'EK2025-4E4FB984', '8000.00', 'pos', '2025-12-06', 'Annual tax payment bill for 2025', 'Jude', 'Please pay up on or before 7 days upon receiving this receipt', '2025-12-06 12:34:51', 'DAVIDIT');

-- --------------------------------------------------------

--
-- Table structure for table `officers`
--

CREATE TABLE `officers` (
  `id` int(11) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `officers`
--

INSERT INTO `officers` (`id`, `fullname`, `username`, `password`, `created_at`) VALUES
(3, 'System Administrator', 'admin', '$2y$10$NdivMb1d0zot2jXYKKLCmObwVaTYH886gXg379S.0lZuhYp16qrfy', '2025-12-04 14:20:36');

-- --------------------------------------------------------

--
-- Table structure for table `shop_owners`
--

CREATE TABLE `shop_owners` (
  `id` int(11) NOT NULL,
  `business_name` varchar(255) NOT NULL,
  `owner_name` varchar(255) NOT NULL,
  `business_address` text NOT NULL,
  `lga` enum('Ado','Ikere','Ijero','Efọn','Ekiti West','Emure','Ido-Osi','Ilejemeje','Irepodun/Ifelodun','Ise/Orun','Gbonyin','Ekiti South-West','Ekiti East','Moba','Oye','Ikole') DEFAULT NULL,
  `owner_code` varchar(50) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `business_type` enum('pos','restaurant','hotel','filing station','other') DEFAULT NULL,
  `reg_date` date DEFAULT curdate(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `shop_owners`
--

INSERT INTO `shop_owners` (`id`, `business_name`, `owner_name`, `business_address`, `lga`, `owner_code`, `phone`, `email`, `business_type`, `reg_date`, `created_at`) VALUES
(1, '', 'uchenna', '', 'Ado', 'UCHENNAICT', '', '', 'pos', '2025-12-04', '2025-12-04 16:23:45'),
(3, '', 'Mike', 'Adebayo', 'Ado', 'MIKEICT', '', '', 'filing station', '2025-12-04', '2025-12-04 16:26:33'),
(5, 'Bush', 'Buch', 'Ado-Ekiti', 'Ado', 'BUCHSHOP', '', '', 'pos', '2025-12-06', '2025-12-06 11:18:29'),
(6, 'Comi', 'Uchenna David', 'Adebayo Ado Ekiti', 'Ado', 'DAVIDIT', '0893446667', '', 'pos', '2025-12-06', '2025-12-06 12:33:02');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bills`
--
ALTER TABLE `bills`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `receipt_no` (`receipt_no`),
  ADD UNIQUE KEY `owner_code` (`owner_code`),
  ADD KEY `idx_receipt` (`receipt_no`),
  ADD KEY `idx_lga` (`lga`),
  ADD KEY `idx_payer` (`payer_name`);

--
-- Indexes for table `officers`
--
ALTER TABLE `officers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `shop_owners`
--
ALTER TABLE `shop_owners`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `owner_code` (`owner_code`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bills`
--
ALTER TABLE `bills`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `officers`
--
ALTER TABLE `officers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `shop_owners`
--
ALTER TABLE `shop_owners`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
