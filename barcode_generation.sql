-- phpMyAdmin SQL Dump
-- version 4.8.5
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 08, 2021 at 01:03 PM
-- Server version: 10.1.38-MariaDB
-- PHP Version: 7.3.2

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `infysky_modules`
--

-- --------------------------------------------------------

--
-- Table structure for table `barcode_generation`
--

CREATE TABLE `barcode_generation` (
  `bg_id` int(10) NOT NULL,
  `bg_symbology` varchar(255) DEFAULT NULL,
  `bg_include_text` varchar(100) DEFAULT NULL,
  `bg_image_size` varchar(255) DEFAULT NULL,
  `bg_imgae_format` varchar(100) DEFAULT NULL,
  `bg_barcode_values` varchar(255) DEFAULT NULL,
  `bg_status` int(10) DEFAULT '0',
  `bg_user_name` varchar(100) DEFAULT NULL,
  `bg_user_email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `barcode_generation`
--

INSERT INTO `barcode_generation` (`bg_id`, `bg_symbology`, `bg_include_text`, `bg_image_size`, `bg_imgae_format`, `bg_barcode_values`, `bg_status`, `bg_user_name`, `bg_user_email`, `created_at`, `updated_at`) VALUES
(1, 'UPC_A', 'true', '100', 'png', '32543433233', 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-02-08 06:05:28', '2021-02-08 06:05:28'),
(2, 'UPC_A', 'true', '100', 'png', '32543433233', 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-02-08 06:05:28', '2021-02-08 06:05:28'),
(3, 'UPC_A', 'true', '100', 'png', '32543433233', 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-02-08 06:06:14', '2021-02-08 06:06:14'),
(4, 'UPC_A', 'true', '100', 'png', '32545678909', 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-02-08 06:07:13', '2021-02-08 06:07:13'),
(5, 'UPC_A', 'true', '100', 'png', '32545454545', 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-02-08 06:07:51', '2021-02-08 06:07:51'),
(6, 'UPC_A', 'true', '100', 'png', '32545454545', 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-02-08 06:08:26', '2021-02-08 06:08:26'),
(7, 'UPC_A', 'true', '100', 'png', '32545454545', 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-02-08 07:01:54', '2021-02-08 07:01:54'),
(8, 'UPC_A', 'true', '100', 'png', '32545454545', 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-02-08 07:07:53', '2021-02-08 07:07:53'),
(9, 'UPC_A', 'true', '100', 'png', '32545454545', 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-02-08 07:08:06', '2021-02-08 07:08:06'),
(10, 'UPC_A', 'true', '100', 'png', '32545454540\n12345678909', 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-02-08 07:08:40', '2021-02-08 07:08:40'),
(11, 'UPC_A', 'true', '100', 'png', '32545454540\n12345678909', 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-02-08 07:08:40', '2021-02-08 07:08:40'),
(12, 'UPC_A', 'true', '100', 'png', '32545454540\n12345678909', 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-02-08 07:10:28', '2021-02-08 07:10:28'),
(13, 'UPC_A', 'true', '100', 'png', '32545454540\n12345678909', 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-02-08 07:10:29', '2021-02-08 07:10:29'),
(14, 'UPC_A', 'true', '100', 'png', '12345678909\n12345678987', 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-02-08 07:11:06', '2021-02-08 07:11:06'),
(15, 'UPC_A', 'true', '100', 'png', '09876543212\n12345678909', 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-02-08 07:12:22', '2021-02-08 07:12:22');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `barcode_generation`
--
ALTER TABLE `barcode_generation`
  ADD PRIMARY KEY (`bg_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `barcode_generation`
--
ALTER TABLE `barcode_generation`
  MODIFY `bg_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
