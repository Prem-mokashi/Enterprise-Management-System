-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 03, 2022 at 02:46 PM
-- Server version: 10.4.24-MariaDB
-- PHP Version: 7.4.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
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
-- Table structure for table `account_master`
--

CREATE TABLE `account_master` (
  `ac_id` int(10) NOT NULL,
  `ac_msg_provider_name` varchar(255) DEFAULT NULL,
  `ac_name` varchar(255) DEFAULT NULL,
  `ac_mobile_no` varchar(255) DEFAULT NULL,
  `ac_email_id` varchar(255) DEFAULT NULL,
  `ac_password` varchar(255) DEFAULT NULL,
  `ac_auth_key` varchar(255) DEFAULT NULL,
  `ac_status` int(10) DEFAULT 0,
  `ac_user_name` varchar(255) DEFAULT NULL,
  `ac_user_email` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `account_master`
--

INSERT INTO `account_master` (`ac_id`, `ac_msg_provider_name`, `ac_name`, `ac_mobile_no`, `ac_email_id`, `ac_password`, `ac_auth_key`, `ac_status`, `ac_user_name`, `ac_user_email`, `created_at`, `updated_at`) VALUES
(1, 'Msg91', 'Infysky', '8888888888', 'infysky.test@gmail.com', '12345', '189678ATYLB2IE0rc5a40d957', 0, 'Sneha', 'snehapatil123@gmail.com', '2020-07-03 21:16:33', '2020-07-03 21:16:33');

-- --------------------------------------------------------

--
-- Table structure for table `address_master`
--

CREATE TABLE `address_master` (
  `adm_id` int(10) NOT NULL,
  `adm_company_name` varchar(255) DEFAULT NULL,
  `adm_gstin` varchar(20) DEFAULT NULL,
  `adm_email` varchar(100) DEFAULT NULL,
  `adm_contact_no` varchar(100) DEFAULT NULL,
  `adm_address` varchar(500) DEFAULT NULL,
  `adm_status` int(10) DEFAULT 0,
  `adm_user_name` varchar(100) DEFAULT NULL,
  `adm_user_email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `address_master`
--

INSERT INTO `address_master` (`adm_id`, `adm_company_name`, `adm_gstin`, `adm_email`, `adm_contact_no`, `adm_address`, `adm_status`, `adm_user_name`, `adm_user_email`, `created_at`, `updated_at`) VALUES
(1, 'Infysky', '29abced1234f1z2', 'infysky@gmail.com', '3254353', 'sadashiv nagar, Belagavi, Karnataka', 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-05-03 02:05:23', '2020-05-03 10:24:56'),
(2, 'dsf1', 'dsf3423434wedsf', 'dsfdfd@gmail.com', '3243534534345', 'fdfgdfef', 1, 'Karthik H', 'snehapatil123@gmail.com', '2020-05-03 02:10:36', '2020-05-03 02:11:05');

-- --------------------------------------------------------

--
-- Table structure for table `advance_amount`
--

CREATE TABLE `advance_amount` (
  `aa_id` int(20) NOT NULL,
  `aa_date` date DEFAULT NULL,
  `aa_order_no` varchar(100) NOT NULL,
  `aa_customer_name` varchar(255) DEFAULT NULL,
  `aa_advance_amount` float(10,2) DEFAULT NULL,
  `aa_previous_amount` float(10,2) NOT NULL DEFAULT 0.00,
  `aa_balance_amount` float(10,2) DEFAULT NULL,
  `aa_total_amount` float(10,2) NOT NULL,
  `aa_status` int(5) NOT NULL DEFAULT 0,
  `aa_user_name` varchar(100) DEFAULT NULL,
  `aa_user_email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `amc`
--

CREATE TABLE `amc` (
  `amc_id` int(10) NOT NULL,
  `amc_no` varchar(10) NOT NULL,
  `amc_date` date DEFAULT NULL,
  `amc_customer_name` varchar(100) DEFAULT NULL,
  `amc_email_id` varchar(100) DEFAULT NULL,
  `amc_mobile_no` varchar(100) DEFAULT NULL,
  `amc_area` varchar(100) DEFAULT NULL,
  `amc_city` varchar(100) DEFAULT NULL,
  `amc_subject` text DEFAULT NULL,
  `amc_name_of_building` varchar(100) DEFAULT NULL,
  `amc_no_of_units` varchar(100) DEFAULT NULL,
  `amc_travels` varchar(100) DEFAULT NULL,
  `amc_type_of_lift` varchar(100) DEFAULT NULL,
  `amc_no_of_floors` varchar(100) DEFAULT NULL,
  `amc_contract_period_from` varchar(100) DEFAULT NULL,
  `amc_contract_period_to` varchar(100) DEFAULT NULL,
  `amc_charges` varchar(100) DEFAULT NULL,
  `amc_total_no_of_lifts` varchar(100) DEFAULT NULL,
  `amc_total_year_maintenance` varchar(100) DEFAULT NULL,
  `amc_sgst` float(10,2) DEFAULT NULL,
  `amc_cgst` float(10,2) DEFAULT NULL,
  `amc_gross_amount` float(10,2) DEFAULT NULL,
  `amc_status` int(5) NOT NULL DEFAULT 0,
  `amc_user_name` varchar(100) DEFAULT NULL,
  `amc_user_email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `approve_master`
--

CREATE TABLE `approve_master` (
  `ap_id` int(20) NOT NULL,
  `ap_name` varchar(255) NOT NULL,
  `ap_email` varchar(255) NOT NULL,
  `ap_department` varchar(255) NOT NULL,
  `ap_designation` varchar(255) NOT NULL,
  `ap_leave_type` varchar(255) NOT NULL,
  `ap_manager` varchar(255) NOT NULL,
  `ap_date_from` date NOT NULL,
  `ap_date_to` date NOT NULL,
  `ap_days` int(20) NOT NULL,
  `ap_reason` varchar(1000) NOT NULL,
  `ap_remarks` varchar(255) NOT NULL,
  `ap_status` varchar(255) NOT NULL,
  `ap_created_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `attendance_master`
--

CREATE TABLE `attendance_master` (
  `am_id` int(20) NOT NULL,
  `am_no` varchar(255) NOT NULL,
  `am_machine_no` varchar(255) NOT NULL,
  `am_emp_no` varchar(255) NOT NULL,
  `am_emp_name` varchar(255) NOT NULL,
  `am_mode` varchar(255) NOT NULL,
  `am_iomode` varchar(255) NOT NULL,
  `am_date_and_time` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `audit_account_master`
--

CREATE TABLE `audit_account_master` (
  `au_ac_id` int(10) NOT NULL,
  `au_ac_msg_provider_name` varchar(255) DEFAULT NULL,
  `au_ac_name` varchar(255) DEFAULT NULL,
  `au_ac_mobile_no` varchar(255) DEFAULT NULL,
  `au_ac_email_id` varchar(255) DEFAULT NULL,
  `au_ac_password` varchar(255) DEFAULT NULL,
  `au_ac_auth_key` varchar(255) DEFAULT NULL,
  `au_ac_action` varchar(100) DEFAULT NULL,
  `au_ac_user_name` varchar(255) DEFAULT NULL,
  `au_ac_user_email` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `audit_account_master`
--

INSERT INTO `audit_account_master` (`au_ac_id`, `au_ac_msg_provider_name`, `au_ac_name`, `au_ac_mobile_no`, `au_ac_email_id`, `au_ac_password`, `au_ac_auth_key`, `au_ac_action`, `au_ac_user_name`, `au_ac_user_email`, `created_at`, `updated_at`) VALUES
(1, 'Msg91', 'Infysky', '8888888888', 'infysky.test@gmail.com', '12345', '189678ATYLB2IE0rc5a40d957', 'add', 'Sneha', 'snehapatil123@gmail.com', '2020-07-03 21:16:33', '2020-07-03 21:16:33');

-- --------------------------------------------------------

--
-- Table structure for table `audit_address_master`
--

CREATE TABLE `audit_address_master` (
  `au_adm_id` int(10) NOT NULL,
  `au_adm_company_name` varchar(255) DEFAULT NULL,
  `au_adm_gstin` varchar(20) DEFAULT NULL,
  `au_adm_email` varchar(100) DEFAULT NULL,
  `au_adm_contact_no` varchar(100) DEFAULT NULL,
  `au_adm_address` varchar(500) DEFAULT NULL,
  `au_adm_status` int(10) DEFAULT 0,
  `au_adm_user_name` varchar(100) DEFAULT NULL,
  `au_adm_user_email` varchar(100) DEFAULT NULL,
  `au_adm_action` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `audit_address_master`
--

INSERT INTO `audit_address_master` (`au_adm_id`, `au_adm_company_name`, `au_adm_gstin`, `au_adm_email`, `au_adm_contact_no`, `au_adm_address`, `au_adm_status`, `au_adm_user_name`, `au_adm_user_email`, `au_adm_action`, `created_at`, `updated_at`) VALUES
(1, 'Infysky', NULL, 'infysky@gmail.com', '3254353', 'sadashiv nagar', 0, 'Karthik H', 'snehapatil123@gmail.com', 'update', '2020-05-03 02:08:42', '2020-05-03 02:08:42'),
(2, 'Infysky', '29abced1234f1z2', 'infysky@gmail.com', '3254353', 'sadashiv nagar', 0, 'Karthik H', 'snehapatil123@gmail.com', 'update', '2020-05-03 02:08:51', '2020-05-03 02:08:51'),
(3, 'dsf', 'dsf3423434wedsf', 'dsfdfd@gmail.com', '3243534534345', 'fdfgdf', 0, 'Karthik H', 'snehapatil123@gmail.com', 'insert', '2020-05-03 02:10:36', '2020-05-03 02:10:36'),
(4, 'dsf1', NULL, 'dsfdfd@gmail.com', '3243534534345', 'fdfgdfef', 0, 'Karthik H', 'snehapatil123@gmail.com', 'update', '2020-05-03 02:10:55', '2020-05-03 02:10:55'),
(5, 'dsf1', 'dsf3423434wedsf', 'dsfdfd@gmail.com', '3243534534345', 'fdfgdfef', 0, 'Karthik H', 'snehapatil123@gmail.com', 'update', '2020-05-03 02:11:05', '2020-05-03 02:11:05'),
(6, 'Infysky', NULL, 'infysky@gmail.com', '3254353', 'sadashiv nagar, Belagavi, Karnataka', 0, 'Karthik H', 'snehapatil123@gmail.com', 'update', '2020-05-03 10:24:56', '2020-05-03 10:24:56');

-- --------------------------------------------------------

--
-- Table structure for table `audit_advance_amount`
--

CREATE TABLE `audit_advance_amount` (
  `au_aa_id` int(20) NOT NULL,
  `au_aa_date` date DEFAULT NULL,
  `au_aa_order_no` varchar(100) NOT NULL,
  `au_aa_customer_name` varchar(255) DEFAULT NULL,
  `au_aa_advance_amount` float(10,2) DEFAULT NULL,
  `au_aa_balance_amount` float(10,2) DEFAULT NULL,
  `au_aa_total_amount` float(10,2) NOT NULL,
  `au_aa_action` varchar(50) DEFAULT NULL,
  `au_aa_user_name` varchar(100) DEFAULT NULL,
  `au_aa_user_email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `audit_amc`
--

CREATE TABLE `audit_amc` (
  `au_amc_id` int(10) NOT NULL,
  `au_amc_no` varchar(10) NOT NULL,
  `au_amc_date` date NOT NULL,
  `au_amc_customer_name` varchar(100) DEFAULT NULL,
  `au_amc_email_id` varchar(100) DEFAULT NULL,
  `au_amc_mobile_no` varchar(20) DEFAULT NULL,
  `au_amc_area` varchar(100) DEFAULT NULL,
  `au_amc_city` varchar(100) DEFAULT NULL,
  `au_amc_subject` text DEFAULT NULL,
  `au_amc_name_of_building` varchar(100) DEFAULT NULL,
  `au_amc_no_of_units` varchar(100) DEFAULT NULL,
  `au_amc_travels` varchar(100) DEFAULT NULL,
  `au_amc_type_of_lift` varchar(100) DEFAULT NULL,
  `au_amc_no_of_floors` varchar(100) DEFAULT NULL,
  `au_amc_contract_period_from` varchar(100) DEFAULT NULL,
  `au_amc_contract_period_to` varchar(100) DEFAULT NULL,
  `au_amc_charges` varchar(100) DEFAULT NULL,
  `au_amc_total_no_of_lifts` varchar(100) DEFAULT NULL,
  `au_amc_total_year_maintenance` varchar(100) DEFAULT NULL,
  `au_amc_total_amount` float(10,2) DEFAULT NULL,
  `au_amc_sgst` float(10,2) DEFAULT NULL,
  `au_amc_cgst` float(10,2) DEFAULT NULL,
  `au_amc_gross_amount` float(10,2) DEFAULT NULL,
  `au_amc_user_name` varchar(100) DEFAULT NULL,
  `au_amc_user_email` varchar(100) DEFAULT NULL,
  `au_amc_action` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `audit_collage_master`
--

CREATE TABLE `audit_collage_master` (
  `au_clg_id` int(20) NOT NULL,
  `au_clg_name` varchar(100) NOT NULL,
  `au_clg_address` varchar(100) NOT NULL,
  `au_clg_email` varchar(100) NOT NULL,
  `au_clg_phone` varchar(100) NOT NULL,
  `au_clg_status` int(5) NOT NULL DEFAULT 0,
  `au_clg_user_name` varchar(100) NOT NULL,
  `au_clg_user_email` varchar(100) NOT NULL,
  `au_clg_action` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `audit_collage_master`
--

INSERT INTO `audit_collage_master` (`au_clg_id`, `au_clg_name`, `au_clg_address`, `au_clg_email`, `au_clg_phone`, `au_clg_status`, `au_clg_user_name`, `au_clg_user_email`, `au_clg_action`, `created_at`, `updated_at`) VALUES
(1, 'Maratha Mandal Palytechnic, Belgaum', 'Police Parade Ground, Mal-Maruti extn. opp, Belgaum, Karnataka 590016', 'marathamandal@gmail.com', '08312471395', 0, 'Karthik H', 'snehapatil123@gmail.com', 'add', '2020-04-19 05:09:45', '2020-04-19 05:09:45'),
(2, 'Maratha Mandal Palytechnic, Belgaum', 'Police Parade Ground, Mal-Maruti extn. opp, Belgaum, Karnataka 590016', 'marathamandal@gmail.com', '08312471395', 0, 'Karthik H', 'snehapatil123@gmail.com', 'edit', '2020-04-19 05:23:47', '2020-04-19 05:23:47'),
(3, 'Maratha Mandal Palytechnic, Belgaum', 'Police Parade Ground, Mal-Maruti extn. opp, Belgaum, Karnataka 590016', 'marathamandal@gmail.com', '0831247122', 0, 'Karthik H', 'snehapatil123@gmail.com', 'edit', '2020-04-19 05:24:20', '2020-04-19 05:24:20'),
(4, 'Maratha Mandal Palytechnic, Belgaum', 'Police Parade Ground, Mal-Maruti extn. opp, Belgaum, Karnataka 590016', 'marathamandal@gmail.com', '0831247122', 0, 'Karthik H', 'snehapatil123@gmail.com', 'edit', '2020-04-20 02:20:29', '2020-04-20 02:20:29'),
(5, 'Jyoti P.U College', 'Club Road Belgaum', 'jyotipu@gmail.com', '2345675609', 0, 'Karthik H', 'snehapatil123@gmail.com', 'add', '2020-04-20 04:52:24', '2020-04-20 04:52:24');

-- --------------------------------------------------------

--
-- Table structure for table `audit_config_question`
--

CREATE TABLE `audit_config_question` (
  `au_con_id` int(10) NOT NULL,
  `au_con_reg_type` varchar(100) DEFAULT NULL,
  `au_con_title` varchar(100) DEFAULT NULL,
  `au_con_question` varchar(100) DEFAULT NULL,
  `au_con_option1` varchar(100) DEFAULT NULL,
  `au_con_option2` varchar(100) DEFAULT NULL,
  `au_con_option3` varchar(100) DEFAULT NULL,
  `au_con_option4` varchar(100) DEFAULT NULL,
  `au_con_option5` varchar(100) DEFAULT NULL,
  `au_con_chk_option` int(100) DEFAULT NULL,
  `au_con_chk_comment` int(10) DEFAULT NULL,
  `au_con_status` int(5) DEFAULT 0,
  `au_con_action` varchar(100) DEFAULT NULL,
  `au_con_user_name` varchar(100) DEFAULT NULL,
  `au_con_user_email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `audit_config_question`
--

INSERT INTO `audit_config_question` (`au_con_id`, `au_con_reg_type`, `au_con_title`, `au_con_question`, `au_con_option1`, `au_con_option2`, `au_con_option3`, `au_con_option4`, `au_con_option5`, `au_con_chk_option`, `au_con_chk_comment`, `au_con_status`, `au_con_action`, `au_con_user_name`, `au_con_user_email`, `created_at`, `updated_at`) VALUES
(1, '1', 'PHP', 'Please rate your overall satisfaction with the format of the course.', 'Best', 'Good', 'Satisfactory', 'Not Worth', 'Poor', 1, 1, 0, 'add', 'Sneha', 'snehapatil123@gmail.com', '2020-06-27 21:27:11', '2020-06-27 21:27:11'),
(2, '2', 'Python', 'How are you?', 'Good', 'Bad', 'Satisfactory', 'Not worth', 'Poor', NULL, NULL, 0, 'add', 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-23 10:08:25', '2021-01-23 10:08:25');

-- --------------------------------------------------------

--
-- Table structure for table `audit_course_history`
--

CREATE TABLE `audit_course_history` (
  `au_ch_id` int(10) NOT NULL,
  `au_ch_pay_mode` varchar(100) NOT NULL,
  `au_ch_pay_date` date NOT NULL,
  `au_ch_transaction_id` varchar(100) NOT NULL,
  `au_ch_pay_image` varchar(200) NOT NULL,
  `au_ch_pay_amount` float(10,2) NOT NULL,
  `au_ch_staus` int(5) NOT NULL,
  `au_ch_user_name` varchar(100) NOT NULL,
  `au_ch_user_email` varchar(100) NOT NULL,
  `au_ch_action` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `audit_course_master`
--

CREATE TABLE `audit_course_master` (
  `au_cr_id` int(20) NOT NULL,
  `au_cr_course_name` varchar(100) NOT NULL,
  `au_cr_status` int(5) NOT NULL DEFAULT 0,
  `au_cr_user_name` varchar(100) NOT NULL,
  `au_cr_user_email` varchar(100) NOT NULL,
  `au_cr_action` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `audit_course_master`
--

INSERT INTO `audit_course_master` (`au_cr_id`, `au_cr_course_name`, `au_cr_status`, `au_cr_user_name`, `au_cr_user_email`, `au_cr_action`, `created_at`, `updated_at`) VALUES
(1, 'php', 0, 'Karthik H', 'snehapatil123@gmail.com', 'add', '2020-04-19 05:50:00', '2020-04-19 05:50:00'),
(2, 'Java', 0, 'Karthik H', 'snehapatil123@gmail.com', 'add', '2020-04-20 04:47:06', '2020-04-20 04:47:06'),
(3, 'Python', 0, 'Karthik H', 'snehapatil123@gmail.com', 'add', '2020-04-20 04:47:21', '2020-04-20 04:47:21');

-- --------------------------------------------------------

--
-- Table structure for table `audit_course_payment`
--

CREATE TABLE `audit_course_payment` (
  `au_cpay_id` int(20) NOT NULL,
  `au_cpay_cg_id` int(100) NOT NULL,
  `au_cpay_payment_mode` varchar(100) DEFAULT NULL,
  `au_cpay_transaction_id` varchar(100) DEFAULT NULL,
  `au_cpay_pay_date` date DEFAULT NULL,
  `au_cpay_amount` float(10,2) DEFAULT NULL,
  `au_cpay_pay_image` varchar(200) DEFAULT NULL,
  `au_cpay_user_name` varchar(100) NOT NULL,
  `au_cpay_user_email` varchar(100) NOT NULL,
  `au_cpay_status` varchar(5) NOT NULL DEFAULT '0',
  `au_cpay_action` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `audit_course_payment`
--

INSERT INTO `audit_course_payment` (`au_cpay_id`, `au_cpay_cg_id`, `au_cpay_payment_mode`, `au_cpay_transaction_id`, `au_cpay_pay_date`, `au_cpay_amount`, `au_cpay_pay_image`, `au_cpay_user_name`, `au_cpay_user_email`, `au_cpay_status`, `au_cpay_action`, `created_at`, `updated_at`) VALUES
(1, 1, 'Google Pay', 'us123487', '2020-04-18', 250.00, 'http://localhost/registration/uploaded-images/course/payment/INFCR01.jpg.jpg', 'Karthik H', 'snehapatil123@gmail.com', '0', 'add', '2020-04-20 05:35:45', '2020-04-20 05:35:45'),
(2, 2, NULL, NULL, NULL, NULL, 'NoImage', 'Karthik H', 'snehapatil123@gmail.com', '0', 'add', '2020-04-20 05:43:28', '2020-04-20 05:43:28'),
(3, 3, 'Phone Pay', 'wr234578', '2020-04-17', 10000.00, 'http://localhost/registration/uploaded-images/course/payment/INFCR03.jpg.jpg', 'Karthik H', 'snehapatil123@gmail.com', '0', 'add', '2020-04-20 05:50:47', '2020-04-20 05:50:47'),
(4, 4, 'Phone Pay', '-', '2020-04-28', 10.00, 'http://localhost/registration/uploaded-images/course/payment/INFCR04.jpg.jpg', 'Karthik H', 'snehapatil123@gmail.com', '0', 'add', '2020-04-29 07:47:03', '2020-04-29 07:47:03'),
(5, 5, NULL, NULL, NULL, NULL, 'NoImage', 'Karthik H', 'snehapatil123@gmail.com', '0', 'add', '2020-04-30 00:07:54', '2020-04-30 00:07:54'),
(6, 6, 'Google Pay', '-', '2020-05-03', 10.00, 'http://localhost/registration/uploaded-images/course/payment/INFCR06.jpg.jpg', 'Karthik H', 'snehapatil123@gmail.com', '0', 'add', '2020-05-03 09:50:40', '2020-05-03 09:50:40'),
(7, 6, 'Google Pay', '-', '2020-05-03', 10.00, 'http://localhost/registration/uploaded-images/course/payment/INFCR06.jpg.jpg', 'Karthik H', 'snehapatil123@gmail.com', '0', 'add', '2020-05-03 09:57:47', '2020-05-03 09:57:47'),
(8, 7, 'Google Pay', '-', '2020-05-06', 100.00, 'http://localhost/registration/uploaded-images/course/payment/INFCR07.jpg.jpg', 'Karthik H', 'snehapatil123@gmail.com', '0', 'add', '2020-05-06 06:25:17', '2020-05-06 06:25:17'),
(9, 8, 'Google Pay', '-', '2020-05-06', 10.00, 'http://localhost/registration/uploaded-images/course/payment/INFCR08.jpg.jpg', 'Karthik H', 'snehapatil123@gmail.com', '0', 'add', '2020-05-06 07:08:07', '2020-05-06 07:08:07'),
(10, 9, NULL, NULL, NULL, NULL, '', 'Karthik H', 'snehapatil123@gmail.com', '0', 'add', '2020-05-06 07:12:28', '2020-05-06 07:12:28'),
(11, 10, NULL, NULL, NULL, NULL, '', 'Karthik H', 'snehapatil123@gmail.com', '0', 'add', '2020-05-10 06:00:17', '2020-05-10 06:00:17'),
(12, 10, NULL, NULL, NULL, NULL, '', 'Karthik H', 'snehapatil123@gmail.com', '0', 'add', '2020-05-10 06:01:12', '2020-05-10 06:01:12'),
(13, 10, 'Google Pay', '345345345', '2020-09-07', 100.00, 'http://localhost/registration/uploaded-images/course/payment/INFCR010Update.jpg', 'regEmployee', 'reg@gmail.com', '0', 'edit', '2020-09-07 07:17:16', '2020-09-07 07:17:16'),
(14, 10, 'Google Pay', '43534', '2020-09-07', 100.00, 'http://localhost/registration/uploaded-images/course/payment/INFCR010Update.jpg', 'regEmployee', 'reg@gmail.com', '0', 'edit', '2020-09-07 07:53:29', '2020-09-07 07:53:29'),
(15, 10, 'Google Pay', '43534', '2020-09-07', 10.00, '../uploaded-images/course/payment/INFCR010Update.png', 'regEmployee', 'reg@gmail.com', '0', 'edit', '2020-09-07 10:58:50', '2020-09-07 10:58:50'),
(16, 11, NULL, NULL, NULL, 0.00, '', 'Vilas Patil', 'vilas.patil@infysky.com', '0', 'add', '2021-01-22 07:31:08', '2021-01-22 07:31:08'),
(17, 11, NULL, NULL, NULL, 0.00, '', 'Vilas Patil', 'vilas.patil@infysky.com', '0', 'add', '2021-01-22 07:32:24', '2021-01-22 07:32:24'),
(18, 11, 'Google Pay', '23423ewrewr', '2021-01-22', 500.00, '../infysky_modules/uploaded-images/course/payment/INFCR011Update.png', 'Vilas Patil', 'vilas.patil@infysky.com', '0', 'edit', '2021-01-22 07:34:37', '2021-01-22 07:34:37'),
(19, 11, 'Google Pay', '23423ewrewr', '2021-01-22', 100.00, '../infysky_modules/uploaded-images/course/payment/INFCR011Update.png', 'Vilas Patil', 'vilas.patil@infysky.com', '0', 'edit', '2021-01-22 07:49:47', '2021-01-22 07:49:47');

-- --------------------------------------------------------

--
-- Table structure for table `audit_course_registration`
--

CREATE TABLE `audit_course_registration` (
  `au_creg_id` int(20) NOT NULL,
  `au_creg_reg_id` varchar(100) NOT NULL,
  `au_creg_student_fullname` varchar(100) NOT NULL,
  `au_creg_stu_email` varchar(100) NOT NULL,
  `au_creg_stu_phone_no` varchar(100) NOT NULL,
  `au_creg_stu_photo` varchar(100) NOT NULL,
  `au_creg_course_name` varchar(100) NOT NULL,
  `au_creg_duration` varchar(100) NOT NULL,
  `au_creg_occupation` varchar(100) NOT NULL,
  `au_creg_collage_name` varchar(100) DEFAULT NULL,
  `au_creg_department` varchar(100) DEFAULT NULL,
  `au_creg_semester` varchar(100) DEFAULT NULL,
  `au_creg_working_details` varchar(100) DEFAULT NULL,
  `au_creg_company_name` varchar(255) DEFAULT NULL,
  `au_creg_gstin` varchar(100) DEFAULT NULL,
  `au_creg_email` varchar(255) DEFAULT NULL,
  `au_creg_contact` varchar(100) DEFAULT NULL,
  `au_creg_company_address` varchar(255) DEFAULT NULL,
  `au_creg_area` varchar(100) NOT NULL,
  `au_creg_city` varchar(100) NOT NULL,
  `au_creg_pincode` varchar(100) NOT NULL,
  `au_creg_state` varchar(100) NOT NULL,
  `au_creg_country` varchar(100) NOT NULL,
  `au_creg_per_area` varchar(100) NOT NULL,
  `au_creg_per_city` varchar(100) NOT NULL,
  `au_creg_per_pincode` varchar(10) NOT NULL,
  `au_creg_per_state` varchar(100) NOT NULL,
  `au_creg_per_country` varchar(100) NOT NULL,
  `au_creg_reg_date` date NOT NULL,
  `au_creg_feedback_link` varchar(255) DEFAULT NULL,
  `au_creg_reg_status` int(5) NOT NULL,
  `au_creg_total_fees` float(10,2) DEFAULT 0.00,
  `au_creg_fees_paid` float(10,2) DEFAULT 0.00,
  `au_creg_fees_bal` float(10,2) DEFAULT 0.00,
  `au_creg_status` int(5) NOT NULL DEFAULT 0,
  `au_creg_user_name` varchar(100) NOT NULL,
  `au_creg_user_email` varchar(100) NOT NULL,
  `au_creg_action` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `audit_course_registration`
--

INSERT INTO `audit_course_registration` (`au_creg_id`, `au_creg_reg_id`, `au_creg_student_fullname`, `au_creg_stu_email`, `au_creg_stu_phone_no`, `au_creg_stu_photo`, `au_creg_course_name`, `au_creg_duration`, `au_creg_occupation`, `au_creg_collage_name`, `au_creg_department`, `au_creg_semester`, `au_creg_working_details`, `au_creg_company_name`, `au_creg_gstin`, `au_creg_email`, `au_creg_contact`, `au_creg_company_address`, `au_creg_area`, `au_creg_city`, `au_creg_pincode`, `au_creg_state`, `au_creg_country`, `au_creg_per_area`, `au_creg_per_city`, `au_creg_per_pincode`, `au_creg_per_state`, `au_creg_per_country`, `au_creg_reg_date`, `au_creg_feedback_link`, `au_creg_reg_status`, `au_creg_total_fees`, `au_creg_fees_paid`, `au_creg_fees_bal`, `au_creg_status`, `au_creg_user_name`, `au_creg_user_email`, `au_creg_action`, `created_at`, `updated_at`) VALUES
(1, 'INFCR01', 'Dakshata Sutar', 'dp124@gmail.com', '2345678912', 'http://localhost/registration/uploaded-images/course/student-photo/INFCR01.jpg.jpg', 'php', '3', 'Student', 'Jyoti P.U College', 'Computer Science', '2', NULL, '', '', '', '', '', 'plot no.23', 'pune', '123456', 'Maharastra', 'India', 'plot no.23', 'pune', '123456', 'Maharastra', 'India', '2020-04-24', NULL, 2, 260.00, 250.00, 10.00, 0, 'Karthik H', 'snehapatil123@gmail.com', 'add', '2020-04-20 05:35:45', '2020-04-20 05:35:45'),
(2, 'INFCR02', 'Radhika Patil', 'rd12@gmail.com', '2345612345', 'http://localhost/registration/uploaded-images/course/student-photo/INFCR02.jpg.jpg', 'php,Java,Python', '12', 'Student', 'Maratha Mandal Palytechnic, Belgaum', 'Mechanical', '2', NULL, '', '', '', '', '', 'Neharu Chowk, Tilakwadi', 'Belgaum', '430018', 'Karnataka', 'India', 'Neharu Chowk, Tilakwadi', 'Belgaum', '430018', 'Karnataka', 'India', '2020-04-08', NULL, 1, NULL, NULL, NULL, 0, 'Karthik H', 'snehapatil123@gmail.com', 'add', '2020-04-20 05:43:28', '2020-04-20 05:43:28'),
(3, 'INFCR03', 'swaranjali', 'sw1234@gmail.com', '1234565634', 'http://localhost/registration/uploaded-images/course/student-photo/INFCR03.jpg.jpg', 'Java', '3', 'Working', NULL, NULL, NULL, 'Infysky Belgaum', '', '', '', '', '', 'shahu Nagar', 'Belgaum', '345678', 'Karnataka', 'India', 'shahu Nagar', 'Belgaum', '345678', 'Karnataka', 'India', '2020-03-25', NULL, 3, 10000.00, 10000.00, 0.00, 0, 'Karthik H', 'snehapatil123@gmail.com', 'add', '2020-04-20 05:50:47', '2020-04-20 05:50:47'),
(4, 'INFCR01', 'Dakshata Sutar', 'dp124@gmail.com', '2345678912', 'http://localhost/registration/uploaded-images/course/student-photo/INFCR01Update.png', 'php', '3', 'Student', 'Jyoti P.U College', 'Computer Science', '2', NULL, '', '', '', '', '', 'plot no.23', 'pune', '123456', 'Maharastra', 'India', 'plot no.23', 'pune', '123456', 'Maharastra', 'India', '2020-04-24', NULL, 2, 260.00, 250.00, 10.00, 0, 'Karthik H', 'snehapatil123@gmail.com', 'edit', '2020-04-20 06:11:27', '2020-04-20 06:11:27'),
(5, 'INFCR02', 'Radhika Patil', 'rd12@gmail.com', '2345612345', 'http://localhost/registration/uploaded-images/course/student-photo/INFCR02Update.jpg', 'php,Java,Python', '12', 'Student', 'Maratha Mandal Palytechnic, Belgaum', 'Mechanical', '2', NULL, '', '', '', '', '', 'Neharu Chowk, Tilakwadi', 'Belgaum', '430018', 'Karnataka', 'India', 'Neharu Chowk, Tilakwadi', 'Belgaum', '430018', 'Karnataka', 'India', '2020-04-08', NULL, 1, NULL, NULL, NULL, 0, 'Karthik H', 'snehapatil123@gmail.com', 'edit', '2020-04-20 06:11:42', '2020-04-20 06:11:42'),
(6, 'INFCR03', 'swaranjali', 'sw1234@gmail.com', '1234565634', 'http://localhost/registration/uploaded-images/course/student-photo/INFCR03Update.jpg', 'Java', '3', 'Working', NULL, NULL, NULL, 'Infysky Belgaum', '', '', '', '', '', 'shahu Nagar', 'Belgaum', '345678', 'Karnataka', 'India', 'shahu Nagar', 'Belgaum', '345678', 'Karnataka', 'India', '2020-03-25', NULL, 3, 10000.00, 10000.00, 0.00, 0, 'Karthik H', 'snehapatil123@gmail.com', 'edit', '2020-04-20 06:11:59', '2020-04-20 06:11:59'),
(7, 'INFCR04', 'ds', 'sd@gmail.com', '3545555555', 'http://localhost/registration/uploaded-images/course/student-photo/INFCR04.jpg.jpg', 'php', '2', 'Student', 'Maratha Mandal Palytechnic, Belgaum', 'physics', '1', NULL, '', '', '', '', '', 'ert', 'ergt', '3434', 'dfg', 'dfgd', 'ert', 'ergt', '3434', 'dfg', 'dfgd', '2020-04-06', NULL, 2, 100.00, 10.00, 90.00, 0, 'Karthik H', 'snehapatil123@gmail.com', 'add', '2020-04-29 07:47:03', '2020-04-29 07:47:03'),
(8, 'INFCR04', 'ds', 'sd@gmail.com', '3545555555', 'http://localhost/registration/uploaded-images/course/student-photo/INFCR04.jpg.jpg', '', '2', 'Student', 'Maratha Mandal Palytechnic, Belgaum', 'physics', '1', NULL, '', '', '', '', '', 'ert', 'ergt', '3434', 'dfg', 'dfgd', 'ert', 'ergt', '3434', 'dfg', 'dfgd', '2020-04-06', NULL, 2, 100.00, 10.00, 90.00, 0, 'Karthik H', 'snehapatil123@gmail.com', 'edit', '2020-04-29 07:47:18', '2020-04-29 07:47:18'),
(9, 'INFCR04', 'ds', 'sd@gmail.com', '3545555555', 'http://localhost/registration/uploaded-images/course/student-photo/INFCR04.jpg.jpg', 'php', '2', 'Student', 'Maratha Mandal Palytechnic, Belgaum', 'physics', '1', NULL, '', '', '', '', '', 'ert', 'ergt', '3434', 'dfg', 'dfgd', 'ert', 'ergt', '3434', 'dfg', 'dfgd', '2020-04-06', NULL, 2, 100.00, 10.00, 90.00, 0, 'Karthik H', 'snehapatil123@gmail.com', 'edit', '2020-04-30 00:02:36', '2020-04-30 00:02:36'),
(10, 'INFCR05', 'fgf', 'fhgf@gmail.com', '4546456546', 'http://localhost/registration/uploaded-images/course/student-photo/INFCR05.jpg.jpg', 'Java', '2', 'Working', NULL, NULL, NULL, 'rdgttdh', '', '', '', '', '', 'dgd', 'fgd', '654645', 'dfg', 'fcg', 'dgd', 'fgd', '654645', 'dfg', 'fcg', '2020-04-29', NULL, 1, 1000.00, NULL, NULL, 0, 'Karthik H', 'snehapatil123@gmail.com', 'add', '2020-04-30 00:07:54', '2020-04-30 00:07:54'),
(11, 'INFCR03', 'swaranjali', 'sw1234@gmail.com', '1234565634', 'http://localhost/registration/uploaded-images/course/student-photo/INFCR03Update.jpg', 'Java', '3', 'Working', NULL, NULL, NULL, 'Infysky Belgaum', '', '', '', '', '', 'shahu Nagar', 'Belgaum', '345678', 'Karnataka', 'India', 'shahu Nagar', 'Belgaum', '345678', 'Karnataka', 'India', '2020-03-25', NULL, 3, 10000.00, 10000.00, 0.00, 0, 'Karthik H', 'snehapatil123@gmail.com', 'edit', '2020-04-30 11:00:19', '2020-04-30 11:00:19'),
(12, 'INFCR06', 'regeg', 'gdf@gmail.com', '3242343232', 'http://localhost/registration/uploaded-images/course/student-photo/INFCR06.jpg.jpg', 'php', '2', 'Student', 'Maratha Mandal Palytechnic, Belgaum', 'physics', '2', NULL, 'Infysky', '29abced1234f1z2', 'infysky@gmail.com', '3254353', 'sadashiv nagar', 'ewf', 'fdf', '324234', 'sdff', 'dsffs', 'ewf', 'fdf', '324234', 'sdff', 'dsffs', '2020-05-03', NULL, 2, 1000.00, 10.00, 990.00, 0, 'Karthik H', 'snehapatil123@gmail.com', 'add', '2020-05-03 09:50:39', '2020-05-03 09:50:39'),
(13, 'INFCR06', 'ddsdfs', 'dsf@gmail.com', '5565556453', 'http://localhost/registration/uploaded-images/course/student-photo/INFCR06.jpg.jpg', 'php', '2', 'Student', 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '1', NULL, 'Infysky', '29abced1234f1z2', 'infysky@gmail.com', '3254353', 'sadashiv nagar', 'af', 'dds', '453453', 'fdf', 'dfgg', 'af', 'dds', '453453', 'fdf', 'dfgg', '2020-05-03', NULL, 2, 100.00, 10.00, 90.00, 0, 'Karthik H', 'snehapatil123@gmail.com', 'add', '2020-05-03 09:57:47', '2020-05-03 09:57:47'),
(14, 'INFCR06', 'ddsdfs', 'dsf@gmail.com', '5565556453', 'http://localhost/registration/uploaded-images/course/student-photo/INFCR06.jpg.jpg', 'php', '2', 'Student', 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '1', NULL, 'Infysky', '29abced1234f1z2', 'infysky@gmail.com', '3254353', 'sadashiv nagar', 'af', 'dds', '453453', 'fdf', 'dfgg', 'af', 'dds', '453453', 'fdf', 'dfgg', '2020-05-03', NULL, 2, 100.00, 10.00, 90.00, 0, 'Karthik H', 'snehapatil123@gmail.com', 'edit', '2020-05-03 10:01:28', '2020-05-03 10:01:28'),
(15, 'INFCR06', 'ddsdfs', 'dsf@gmail.com', '5565556453', 'http://localhost/registration/uploaded-images/course/student-photo/INFCR06.jpg.jpg', 'php', '2', 'Student', 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '1', NULL, 'Infysky', '29abced1234f1z2', 'infysky@gmail.com', '3254353', 'sadashiv nagar', 'af', 'dds', '453453', 'fdf', 'dfgg', 'af', 'dds', '453453', 'fdf', 'dfgg', '2020-05-03', NULL, 2, 100.00, 10.00, 90.00, 0, 'Karthik H', 'snehapatil123@gmail.com', 'edit', '2020-05-03 10:07:58', '2020-05-03 10:07:58'),
(16, 'INFCR06', 'ddsdfs', 'dsf@gmail.com', '5565556453', 'http://localhost/registration/uploaded-images/course/student-photo/INFCR06.jpg.jpg', 'php', '2', 'Student', 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '1', NULL, 'Infysky', '29abced1234f1z2', 'infysky@gmail.com', '3254353', 'sadashiv nagar, Belagavi, Karnataka', 'af', 'dds', '453453', 'fdf', 'dfgg', 'af', 'dds', '453453', 'fdf', 'dfgg', '2020-05-03', NULL, 2, 100.00, 10.00, 90.00, 0, 'Karthik H', 'snehapatil123@gmail.com', 'edit', '2020-05-03 10:25:27', '2020-05-03 10:25:27'),
(17, 'INFCR06', 'ddsdfs', 'dsf@gmail.com', '5565556453', 'http://localhost/registration/uploaded-images/course/student-photo/INFCR06.jpg.jpg', 'php', '2', 'Student', 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '1', NULL, 'Infysky', '29abced1234f1z2', 'infysky@gmail.com', '3254353', 'sadashiv nagar, Belagavi, Karnataka', 'af', 'dds', '453453', 'fdf', 'dfgg', 'af', 'dds', '453453', 'fdf', 'dfgg', '2020-05-03', NULL, 2, 100.00, 10.00, 90.00, 0, 'Karthik H', 'snehapatil123@gmail.com', 'edit', '2020-05-06 04:11:09', '2020-05-06 04:11:09'),
(18, 'INFCR07', 'dsfdf', 'dfsd@gamil.com', '3453453453', 'http://localhost/registration/uploaded-images/course/student-photo/INFCR07.jpg.jpg', 'php', '2', 'Student', 'Maratha Mandal Palytechnic, Belgaum', 'physics', '1', NULL, 'Infysky', '29abced1234f1z2', 'infysky@gmail.com', '3254353', 'sadashiv nagar, Belagavi, Karnataka', 'dfg', 'dfgd', '453453', 'fggfgf', 'gf', 'dfg', 'dfgd', '453453', 'fggfgf', 'gf', '2020-05-06', NULL, 2, 1000.00, 100.00, 900.00, 0, 'Karthik H', 'snehapatil123@gmail.com', 'add', '2020-05-06 06:25:17', '2020-05-06 06:25:17'),
(19, 'INFCR08', 'sfsdf', 'dsf@gmail.com', '3435345465', 'http://localhost/registration/uploaded-images/course/student-photo/INFCR08.jpg.jpg', 'php', '2', 'Working', NULL, NULL, NULL, 'sfd', 'Infysky', '29abced1234f1z2', 'infysky@gmail.com', '3254353', 'sadashiv nagar, Belagavi, Karnataka', 'df', 'dsfd', '342334', 'ffgf', 'hgjghj', 'df', 'dsfd', '342334', 'ffgf', 'hgjghj', '2020-05-06', NULL, 2, 100.00, 10.00, 90.00, 0, 'Karthik H', 'snehapatil123@gmail.com', 'add', '2020-05-06 07:08:07', '2020-05-06 07:08:07'),
(20, 'INFCR09', 'fhfh', 'dg@gmail.com', '4546456575', 'http://localhost/registration/uploaded-images/course/student-photo/INFCR09.jpg.jpg', 'php', '2', 'Working', NULL, NULL, NULL, 't5uyu', 'Infysky', '29abced1234f1z2', 'infysky@gmail.com', '3254353', 'sadashiv nagar, Belagavi, Karnataka', 'fugyu', 'yuy', '465464', 'gyjgu', 'gjgyj', 'fugyu', 'yuy', '465464', 'gyjgu', 'gjgyj', '2020-05-06', NULL, 2, 100.00, NULL, NULL, 0, 'Karthik H', 'snehapatil123@gmail.com', 'add', '2020-05-06 07:12:27', '2020-05-06 07:12:27'),
(21, 'INFCR09', 'fhfh', 'dg@gmail.com', '4546456575', 'http://localhost/registration/uploaded-images/course/student-photo/INFCR09.jpg.jpg', 'php', '2', 'Working', NULL, NULL, NULL, 't5uyu', 'Infysky', '29abced1234f1z2', 'infysky@gmail.com', '3254353', 'sadashiv nagar, Belagavi, Karnataka', 'fugyu', 'yuy', '465464', 'gyjgu', 'gjgyj', 'fugyu', 'yuy', '465464', 'gyjgu', 'gjgyj', '2020-05-06', NULL, 2, 100.00, NULL, NULL, 0, 'Karthik H', 'snehapatil123@gmail.com', 'edit', '2020-05-07 05:58:12', '2020-05-07 05:58:12'),
(22, 'INFCR09', 'fhfh', 'dg@gmail.com', '4546456575', 'http://localhost/registration/uploaded-images/course/student-photo/INFCR09.jpg.jpg', 'php', '2', 'Working', NULL, NULL, NULL, 't5uyu', 'Infysky', '29abced1234f1z2', 'infysky@gmail.com', '3254353', 'sadashiv nagar, Belagavi, Karnataka', 'fugyu', 'yuy', '465464', 'gyjgu', 'gjgyj', 'fugyu', 'yuy', '465464', 'gyjgu', 'gjgyj', '2020-05-06', NULL, 2, 100.00, NULL, NULL, 0, 'Karthik H', 'snehapatil123@gmail.com', 'edit', '2020-05-07 05:59:59', '2020-05-07 05:59:59'),
(23, 'INFCR01', 'Dakshata Sutar', 'dp124@gmail.com', '2345678912', 'http://localhost/registration/uploaded-images/course/student-photo/INFCR01Update.png', 'php', '3', 'Student', 'Jyoti P.U College', 'Computer Science', '2', NULL, 'Infysky', '29abced1234f1z2', 'infysky@gmail.com', '3254353', 'sadashiv nagar, Belagavi, Karnataka', 'plot no.23', 'pune', '123456', 'Maharastra', 'India', 'plot no.23', 'pune', '123456', 'Maharastra', 'India', '2020-04-24', NULL, 2, 260.00, 260.00, 0.00, 0, 'Karthik H', 'snehapatil123@gmail.com', 'edit', '2020-05-07 06:17:43', '2020-05-07 06:17:43'),
(24, 'INFCR09', 'fhfh', 'dg@gmail.com', '4546456575', 'http://localhost/registration/uploaded-images/course/student-photo/INFCR09.jpg.jpg', 'php', '2', 'Working', NULL, NULL, NULL, 't5uyu', 'Infysky', '29abced1234f1z2', 'infysky@gmail.com', '3254353', 'sadashiv nagar, Belagavi, Karnataka', 'fugyu', 'yuy', '465464', 'gyjgu', 'gjgyj', 'fugyu', 'yuy', '465464', 'gyjgu', 'gjgyj', '2020-05-06', NULL, 2, 100.00, NULL, NULL, 0, 'Karthik H', 'snehapatil123@gmail.com', 'edit', '2020-05-07 09:27:28', '2020-05-07 09:27:28'),
(25, 'INFCR010', 'dfgd', 'fg@gmail.com', '4564654657', 'http://localhost/registration/uploaded-images/course/student-photo/INFCR010.jpg.jpg', 'php', '2', 'Student', 'Maratha Mandal Palytechnic, Belgaum', 'physics', '2', NULL, 'Infysky', NULL, NULL, NULL, NULL, 'sfsz', 'dxg', '564565', 'fhft', 'hfh', 'sfsz', 'dxg', '564565', 'fhft', 'hfh', '2020-05-10', NULL, 1, 1000.00, NULL, NULL, 0, 'Karthik H', 'snehapatil123@gmail.com', 'add', '2020-05-10 06:00:16', '2020-05-10 06:00:16'),
(26, 'INFCR010', 'dfgd', 'fg@gmail.com', '4564654657', 'http://localhost/registration/uploaded-images/course/student-photo/INFCR010.jpg.jpg', 'php', '2', 'Student', 'Maratha Mandal Palytechnic, Belgaum', 'physics', '2', NULL, 'Infysky', NULL, NULL, NULL, NULL, 'sfsz', 'dxg', '564565', 'fhft', 'hfh', 'sfsz', 'dxg', '564565', 'fhft', 'hfh', '2020-05-10', NULL, 1, 1000.00, NULL, NULL, 0, 'Karthik H', 'snehapatil123@gmail.com', 'add', '2020-05-10 06:01:12', '2020-05-10 06:01:12'),
(27, 'INFCR010', 'dfgd', 'fg@gmail.com', '4564654657', 'http://localhost/registration/uploaded-images/course/student-photo/INFCR010.jpg.jpg', 'php', '2', 'Student', 'Maratha Mandal Palytechnic, Belgaum', 'physics', '2', NULL, 'Infysky', NULL, NULL, NULL, NULL, 'sfsz', 'dxg', '564565', 'fhft', 'hfh', 'sfsz', 'dxg', '564565', 'fhft', 'hfh', '2020-05-10', NULL, 1, 1000.00, 100.00, 900.00, 0, 'regEmployee', 'reg@gmail.com', 'edit', '2020-09-07 07:17:16', '2020-09-07 07:17:16'),
(28, 'INFCR010', 'dfgd', 'fg@gmail.com', '4564654657', 'http://localhost/registration/uploaded-images/course/student-photo/INFCR010.jpg.jpg', '', '2', 'Student', 'Maratha Mandal Palytechnic, Belgaum', 'physics', '2', NULL, 'Infysky', NULL, NULL, NULL, NULL, 'sfsz', 'dxg', '564565', 'fhft', 'hfh', 'sfsz', 'dxg', '564565', 'fhft', 'hfh', '2020-05-10', NULL, 1, 1000.00, 100.00, 900.00, 0, 'regEmployee', 'reg@gmail.com', 'edit', '2020-09-07 07:53:29', '2020-09-07 07:53:29'),
(29, 'INFCR010', 'dfgd', 'fg@gmail.com', '4564654657', 'http://localhost/registration/uploaded-images/course/student-photo/INFCR010Update.png', '', '2', 'Student', 'Maratha Mandal Palytechnic, Belgaum', 'physics', '2', NULL, 'Infysky', NULL, NULL, NULL, NULL, 'sfsz', 'dxg', '564565', 'fhft', 'hfh', 'sfsz', 'dxg', '564565', 'fhft', 'hfh', '2020-05-10', NULL, 1, 1000.00, 100.00, 900.00, 0, 'regEmployee', 'reg@gmail.com', 'edit', '2020-09-07 10:54:53', '2020-09-07 10:54:53'),
(30, 'INFCR010', 'dfgd', 'fg@gmail.com', '4564654657', 'http://localhost/registration/uploaded-images/course/student-photo/INFCR010Update.png', '', '2', 'Student', 'Maratha Mandal Palytechnic, Belgaum', 'physics', '2', NULL, 'Infysky', NULL, NULL, NULL, NULL, 'sfsz', 'dxg', '564565', 'fhft', 'hfh', 'sfsz', 'dxg', '564565', 'fhft', 'hfh', '2020-05-10', NULL, 1, 1000.00, 10.00, 990.00, 0, 'regEmployee', 'reg@gmail.com', 'edit', '2020-09-07 10:58:50', '2020-09-07 10:58:50'),
(31, 'INFCR010', 'dfgd', 'fg@gmail.com', '4564654657', 'http://localhost/registration/uploaded-images/course/student-photo/INFCR010Update.png', '', '2', 'Student', 'Maratha Mandal Palytechnic, Belgaum', 'physics', '2', NULL, 'Infysky', NULL, NULL, NULL, NULL, 'sfsz', 'dxg', '564565', 'fhft', 'hfh', 'sfsz', 'dxg', '564565', 'fhft', 'hfh', '2020-05-10', NULL, 1, 1000.00, 10.00, 990.00, 0, 'regEmployee', 'reg@gmail.com', 'edit', '2020-09-07 11:04:26', '2020-09-07 11:04:26'),
(32, 'INFCR010', 'dfgd', 'fg@gmail.com', '4564654657', '../infysky_modules/uploaded-images/course/student-photo/INFCR010Update.png', '', '2', 'Student', 'Maratha Mandal Palytechnic, Belgaum', 'physics', '2', NULL, 'Infysky', NULL, NULL, NULL, NULL, 'sfsz', 'dxg', '564565', 'fhft', 'hfh', 'sfsz', 'dxg', '564565', 'fhft', 'hfh', '2020-05-10', NULL, 1, 1000.00, 10.00, 990.00, 0, 'regEmployee', 'reg@gmail.com', 'edit', '2020-09-07 11:09:48', '2020-09-07 11:09:48'),
(33, 'INFCR011', 'Sneha Patil', 'sneha.patil@infysky.com', '9986520615', '../infysky_modules/uploaded-images/course/student-photo/INFCR011.jpg.jpg', 'php,Java', '2 Week', 'Student', 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '4', NULL, 'Infysky', '29abced1234f1z2', 'infysky@gmail.com', '3254353', 'sadashiv nagar, Belagavi, Karnataka', 'H.No 23/23 2nd main 5th cross sadashiv nagar', 'belgaum', '590001', 'Karnataka', 'India', 'H.No 23/23 2nd main 5th cross sadashiv nagar', 'belgaum', '590001', 'Karnataka', 'India', '2021-01-22', '../infysky_modules/feedback_login?regtype=1&reg=php,Java', 1, 1000.00, NULL, NULL, 0, 'Vilas Patil', 'vilas.patil@infysky.com', 'add', '2021-01-22 07:31:08', '2021-01-22 07:31:08'),
(34, 'INFCR011', 'Sneha Patil', 'sneha.patil@infysky.com', '9986520615', '../infysky_modules/uploaded-images/course/student-photo/INFCR011.jpg.jpg', 'php,Java', '2 Week', 'Student', 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '4', NULL, 'Infysky', '29abced1234f1z2', 'infysky@gmail.com', '3254353', 'sadashiv nagar, Belagavi, Karnataka', 'H.No 23/23 2nd main 5th cross sadashiv nagar', 'belgaum', '590001', 'Karnataka', 'India', 'H.No 23/23 2nd main 5th cross sadashiv nagar', 'belgaum', '590001', 'Karnataka', 'India', '2021-01-22', '../infysky_modules/feedback_login?regtype=1&reg=php,Java', 1, 1000.00, NULL, NULL, 0, 'Vilas Patil', 'vilas.patil@infysky.com', 'add', '2021-01-22 07:32:24', '2021-01-22 07:32:24'),
(35, 'INFCR011', 'Sneha Patil', 'sneha.patil@infysky.com', '9986520615', '../infysky_modules/uploaded-images/course/student-photo/INFCR011.jpg.jpg', 'php,Java', '2 Week', 'Student', 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '4', NULL, 'Infysky', '29abced1234f1z2', 'infysky@gmail.com', '3254353', 'sadashiv nagar, Belagavi, Karnataka', 'H.No 23/23 2nd main 5th cross sadashiv nagar', 'belgaum', '590001', 'Karnataka', 'India', 'H.No 23/23 2nd main 5th cross sadashiv nagar', 'belgaum', '590001', 'Karnataka', 'India', '2021-01-22', NULL, 1, 1000.00, 500.00, 500.00, 0, 'Vilas Patil', 'vilas.patil@infysky.com', 'edit', '2021-01-22 07:34:37', '2021-01-22 07:34:37'),
(36, 'INFCR011', 'Sneha Patil', 'sneha.patil@infysky.com', '9986520615', '../infysky_modules/uploaded-images/course/student-photo/INFCR011.jpg.jpg', 'php,Java', '2 Week', 'Student', 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '4', NULL, 'Infysky', '29abced1234f1z2', 'infysky@gmail.com', '3254353', 'sadashiv nagar, Belagavi, Karnataka', 'H.No 23/23 2nd main 5th cross sadashiv nagar', 'belgaum', '590001', 'Karnataka', 'India', 'H.No 23/23 2nd main 5th cross sadashiv nagar', 'belgaum', '590001', 'Karnataka', 'India', '2021-01-22', NULL, 1, 1000.00, 100.00, 400.00, 0, 'Vilas Patil', 'vilas.patil@infysky.com', 'edit', '2021-01-22 07:49:47', '2021-01-22 07:49:47');

-- --------------------------------------------------------

--
-- Table structure for table `audit_credit_purchase_data`
--

CREATE TABLE `audit_credit_purchase_data` (
  `au_cr_id` int(20) NOT NULL,
  `au_cr_date` date NOT NULL,
  `au_cr_supplier` text NOT NULL,
  `au_cr_gstin` varchar(50) NOT NULL,
  `au_cr_invoice_no` text NOT NULL,
  `au_cr_0a` float(10,2) DEFAULT NULL,
  `au_cr_0b` float(10,2) DEFAULT NULL,
  `au_cr_0c` float(10,2) DEFAULT NULL,
  `au_cr_0d` float(10,2) DEFAULT NULL,
  `au_cr_0e` float(10,2) DEFAULT NULL,
  `au_cr_5a` float(10,2) DEFAULT NULL,
  `au_cr_5b` float(10,2) DEFAULT NULL,
  `au_cr_5c` float(10,2) DEFAULT NULL,
  `au_cr_5d` float(10,2) DEFAULT NULL,
  `au_cr_5e` float(10,2) DEFAULT NULL,
  `au_cr_12a` float(10,2) DEFAULT NULL,
  `au_cr_12b` float(10,2) DEFAULT NULL,
  `au_cr_12c` float(10,2) DEFAULT NULL,
  `au_cr_12d` float(10,2) DEFAULT NULL,
  `au_cr_12e` float(10,2) DEFAULT NULL,
  `au_cr_18a` float(10,2) DEFAULT NULL,
  `au_cr_18b` float(10,2) DEFAULT NULL,
  `au_cr_18c` float(10,2) DEFAULT NULL,
  `au_cr_18d` float(10,2) DEFAULT NULL,
  `au_cr_18e` float(10,2) DEFAULT NULL,
  `au_cr_28a` float(10,2) DEFAULT NULL,
  `au_cr_28b` float(10,2) DEFAULT NULL,
  `au_cr_28c` float(10,2) DEFAULT NULL,
  `au_cr_28d` float(10,2) DEFAULT NULL,
  `au_cr_28e` float(10,2) DEFAULT NULL,
  `au_cr_total` float(10,2) NOT NULL,
  `au_cr_cgst` float(10,2) NOT NULL,
  `au_cr_sgst` float(10,2) NOT NULL,
  `au_cr_igst` float(10,2) DEFAULT NULL,
  `au_cr_graTotal` float(10,2) NOT NULL,
  `au_cr_au_credit` float(10,2) DEFAULT NULL,
  `au_cr_au_credit_amt` float(10,2) DEFAULT NULL,
  `au_cr_round` float(10,2) DEFAULT NULL,
  `au_cr_pay_amount` float(10,2) DEFAULT NULL,
  `au_cr_company_id` int(10) NOT NULL,
  `au_cr_action` varchar(50) DEFAULT NULL,
  `au_cr_user_name` varchar(100) DEFAULT NULL,
  `au_cr_user_email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `audit_credit_purchase_data`
--

INSERT INTO `audit_credit_purchase_data` (`au_cr_id`, `au_cr_date`, `au_cr_supplier`, `au_cr_gstin`, `au_cr_invoice_no`, `au_cr_0a`, `au_cr_0b`, `au_cr_0c`, `au_cr_0d`, `au_cr_0e`, `au_cr_5a`, `au_cr_5b`, `au_cr_5c`, `au_cr_5d`, `au_cr_5e`, `au_cr_12a`, `au_cr_12b`, `au_cr_12c`, `au_cr_12d`, `au_cr_12e`, `au_cr_18a`, `au_cr_18b`, `au_cr_18c`, `au_cr_18d`, `au_cr_18e`, `au_cr_28a`, `au_cr_28b`, `au_cr_28c`, `au_cr_28d`, `au_cr_28e`, `au_cr_total`, `au_cr_cgst`, `au_cr_sgst`, `au_cr_igst`, `au_cr_graTotal`, `au_cr_au_credit`, `au_cr_au_credit_amt`, `au_cr_round`, `au_cr_pay_amount`, `au_cr_company_id`, `au_cr_action`, `au_cr_user_name`, `au_cr_user_email`, `created_at`, `updated_at`) VALUES
(1, '2020-09-04', 'Karthik Hanasi', '29UYT345FDREDDD', '011', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 100.00, 6.00, 6.00, 0.00, 112.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 100.00, 6.00, 6.00, 0.00, 112.00, NULL, NULL, 0.00, 0.00, 0, NULL, 'Karthik', 'k@gmail.com', '2020-09-04 11:33:55', '2020-09-04 11:33:55'),
(2, '2020-09-04', 'Karthik Hanasi', '29UYT345FDREDDD', '100', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 100.00, 6.00, 6.00, 0.00, 112.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 100.00, 6.00, 6.00, 0.00, 112.00, NULL, NULL, 0.00, 0.00, 0, NULL, 'Karthik', 'k@gmail.com', '2020-09-04 11:47:57', '2020-09-04 11:47:57');

-- --------------------------------------------------------

--
-- Table structure for table `audit_customer_master`
--

CREATE TABLE `audit_customer_master` (
  `au_cm_id` int(20) NOT NULL,
  `au_cm_name` text DEFAULT NULL,
  `au_cm_mobile_no` text DEFAULT NULL,
  `au_cm_email_id` text DEFAULT NULL,
  `au_cm_gstin_no` text DEFAULT NULL,
  `au_cm_address` text DEFAULT NULL,
  `au_cm_company_id` int(20) DEFAULT NULL,
  `au_cm_action` varchar(100) DEFAULT NULL,
  `au_cm_user_name` varchar(255) DEFAULT NULL,
  `au_cm_user_email` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `audit_customer_master`
--

INSERT INTO `audit_customer_master` (`au_cm_id`, `au_cm_name`, `au_cm_mobile_no`, `au_cm_email_id`, `au_cm_gstin_no`, `au_cm_address`, `au_cm_company_id`, `au_cm_action`, `au_cm_user_name`, `au_cm_user_email`, `created_at`, `updated_at`) VALUES
(1, 'Karthik Hanasi', '9611860465', 'k@gmail.com', NULL, 'Ram Nagar', NULL, 'insert', 'Karthik', 'k@gmail.com', '2020-09-04 10:31:28', '2020-09-04 10:31:28'),
(2, 'Sunita Patil', '9611865555', NULL, NULL, 'Ram Nagar', NULL, 'insert', 'Karthik', 'k@gmail.com', '2020-09-04 10:56:10', '2020-09-04 10:56:10');

-- --------------------------------------------------------

--
-- Table structure for table `audit_debit_sale_data`
--

CREATE TABLE `audit_debit_sale_data` (
  `au_db_id` int(20) NOT NULL,
  `au_db_sale_no` text DEFAULT NULL,
  `au_db_date` date DEFAULT NULL,
  `au_db_cus_name` text DEFAULT NULL,
  `au_db_gstin` text DEFAULT NULL,
  `au_db_mobile_no` text DEFAULT NULL,
  `au_db_address` text DEFAULT NULL,
  `au_db_transport_name` text DEFAULT NULL,
  `au_db_transport_vehicle_no` varchar(255) DEFAULT NULL,
  `au_db_cgst` float(10,2) DEFAULT NULL,
  `au_db_sgst` float(10,2) DEFAULT NULL,
  `au_db_igst` float(10,2) DEFAULT NULL,
  `au_db_sub_total` float(10,2) DEFAULT NULL,
  `au_db_grand_total` float(10,2) DEFAULT NULL,
  `au_db_round_off` text NOT NULL,
  `au_db_paid_amount` float(10,2) NOT NULL,
  `au_db_previous_balance` float(10,2) DEFAULT NULL,
  `au_db_company_id` int(10) NOT NULL,
  `au_db_action` varchar(50) DEFAULT NULL,
  `au_db_user_name` varchar(100) DEFAULT NULL,
  `au_db_user_email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `audit_debit_sale_data`
--

INSERT INTO `audit_debit_sale_data` (`au_db_id`, `au_db_sale_no`, `au_db_date`, `au_db_cus_name`, `au_db_gstin`, `au_db_mobile_no`, `au_db_address`, `au_db_transport_name`, `au_db_transport_vehicle_no`, `au_db_cgst`, `au_db_sgst`, `au_db_igst`, `au_db_sub_total`, `au_db_grand_total`, `au_db_round_off`, `au_db_paid_amount`, `au_db_previous_balance`, `au_db_company_id`, `au_db_action`, `au_db_user_name`, `au_db_user_email`, `created_at`, `updated_at`) VALUES
(1, '001', '2020-09-04', 'Karthik Hanasi', NULL, '9611860465', 'Ram Nagar', 'Ram Nagar', 'Ram Nagar', 6.00, 6.00, 0.00, 100.00, 112.00, '', 0.00, 1050.00, 0, 'insert', 'Karthik', 'k@gmail.com', '2020-09-04 12:00:19', '2020-09-04 12:00:19');

-- --------------------------------------------------------

--
-- Table structure for table `audit_department_master`
--

CREATE TABLE `audit_department_master` (
  `au_dp_id` int(20) NOT NULL,
  `au_dp_higher_education` varchar(100) NOT NULL,
  `au_dp_department_name` varchar(100) NOT NULL,
  `au_dp_status` int(5) NOT NULL DEFAULT 0,
  `au_dp_user_name` varchar(100) NOT NULL,
  `au_dp_user_email` varchar(100) NOT NULL,
  `au_dp_action` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `audit_department_master`
--

INSERT INTO `audit_department_master` (`au_dp_id`, `au_dp_higher_education`, `au_dp_department_name`, `au_dp_status`, `au_dp_user_name`, `au_dp_user_email`, `au_dp_action`, `created_at`, `updated_at`) VALUES
(1, 'DIPLOMA', 'Computer Science', 0, 'Karthik H', 'snehapatil123@gmail.com', 'add', '2020-04-19 05:50:30', '2020-04-19 05:50:30'),
(2, 'PG', 'physics', 0, 'Karthik H', 'snehapatil123@gmail.com', 'add', '2020-04-20 05:36:34', '2020-04-20 05:36:34'),
(3, 'UG', 'Mechanical', 0, 'Karthik H', 'snehapatil123@gmail.com', 'add', '2020-04-20 05:37:18', '2020-04-20 05:37:18'),
(4, 'DIPLOMA', 'ENC', 0, 'Karthik H', 'snehapatil123@gmail.com', 'add', '2020-05-05 04:42:05', '2020-05-05 04:42:05'),
(5, 'DIPLOMA', 'ENC1', 0, 'Karthik H', 'snehapatil123@gmail.com', 'edit', '2020-05-05 04:42:20', '2020-05-05 04:42:20'),
(6, 'DIPLOMA', 'ENC1', 0, 'Karthik H', 'snehapatil123@gmail.com', 'delete', '2020-05-05 04:42:25', '2020-05-05 04:42:25');

-- --------------------------------------------------------

--
-- Table structure for table `audit_department_master_hrms`
--

CREATE TABLE `audit_department_master_hrms` (
  `au_dp_id` int(20) NOT NULL,
  `au_dp_department` varchar(255) NOT NULL,
  `au_dp_department_code` varchar(255) NOT NULL,
  `au_dp_action` varchar(50) NOT NULL,
  `au_dp_user_name` varchar(100) NOT NULL,
  `au_dp_user_email` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `audit_department_master_hrms`
--

INSERT INTO `audit_department_master_hrms` (`au_dp_id`, `au_dp_department`, `au_dp_department_code`, `au_dp_action`, `au_dp_user_name`, `au_dp_user_email`, `created_at`, `updated_at`) VALUES
(1, 'IOT embedded', 'DP-1', 'insert', 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 04:15:25', '2021-01-22 04:15:25'),
(2, 'Software Department', 'DP-2', 'insert', 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 04:15:47', '2021-01-22 04:15:47'),
(3, 'Lift Management and Marketing', 'DP-3', 'insert', 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 04:16:08', '2021-01-22 04:16:08'),
(4, 'Marketing', 'DP-4', 'insert', 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 04:16:16', '2021-01-22 04:16:16'),
(5, 'Marketing', 'DP-4', 'update', 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 04:16:22', '2021-01-22 04:16:22'),
(6, 'Mechanical Engineering', 'DP-5', 'insert', 'HR', 'hr@gmail.com', '2022-07-03 12:19:29', '2022-07-03 12:19:29');

-- --------------------------------------------------------

--
-- Table structure for table `audit_designation_level`
--

CREATE TABLE `audit_designation_level` (
  `au_dl_id` int(20) NOT NULL,
  `au_dl_name` varchar(255) NOT NULL,
  `au_dl_code` varchar(255) NOT NULL,
  `au_dl_action` varchar(50) NOT NULL,
  `au_dl_user_name` varchar(100) NOT NULL,
  `au_dl_user_email` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `audit_designation_level`
--

INSERT INTO `audit_designation_level` (`au_dl_id`, `au_dl_name`, `au_dl_code`, `au_dl_action`, `au_dl_user_name`, `au_dl_user_email`, `created_at`, `updated_at`) VALUES
(1, 'First Level', 'DL-1', 'insert', 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 04:29:30', '2021-01-22 04:29:30'),
(2, 'Second Level', 'DL-2', 'insert', 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 04:29:41', '2021-01-22 04:29:41'),
(3, 'Third Level', 'DL-3', 'insert', 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 04:29:56', '2021-01-22 04:29:56'),
(4, 'Third Level', 'DL-3', 'update', 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 04:30:00', '2021-01-22 04:30:00'),
(5, 'Four', 'DL-4', 'insert', 'HR', 'hr@gmail.com', '2022-07-03 12:25:52', '2022-07-03 12:25:52'),
(6, 'Four Level', 'DL-4', 'update', 'HR', 'hr@gmail.com', '2022-07-03 12:26:50', '2022-07-03 12:26:50');

-- --------------------------------------------------------

--
-- Table structure for table `audit_designation_master`
--

CREATE TABLE `audit_designation_master` (
  `au_dm_id` int(255) NOT NULL,
  `au_dm_department` varchar(255) NOT NULL,
  `au_dm_designation` varchar(255) NOT NULL,
  `au_dm_designation_code` varchar(255) NOT NULL,
  `au_dm_level` varchar(255) NOT NULL,
  `au_dm_action` varchar(11) NOT NULL,
  `au_dm_user_name` varchar(100) NOT NULL,
  `au_dm_user_email` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `audit_designation_master`
--

INSERT INTO `audit_designation_master` (`au_dm_id`, `au_dm_department`, `au_dm_designation`, `au_dm_designation_code`, `au_dm_level`, `au_dm_action`, `au_dm_user_name`, `au_dm_user_email`, `created_at`, `updated_at`) VALUES
(1, 'IOT embedded', 'software engineer', 'DS-1', 'First Level', 'insert', 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 04:38:02', '2021-01-22 04:38:02'),
(2, 'IOT embedded', 'Lead', 'DS-2', 'First Level', 'insert', 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 04:38:30', '2021-01-22 04:38:30'),
(3, 'Software Department', 'software engineer', 'DS-3', 'Second Level', 'insert', 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 05:34:22', '2021-01-22 05:34:22'),
(4, 'Software Department', 'Lead', 'DS-4', 'First Level', 'insert', 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 05:34:53', '2021-01-22 05:34:53'),
(5, 'Lift Management and Marketing', 'Marketing Manager', 'DS-5', 'First Level', 'insert', 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 05:35:19', '2021-01-22 05:35:19'),
(6, 'Lift Management and Marketing', 'Marketing Manager', 'DS-5', 'First Level', 'update', 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 05:35:28', '2021-01-22 05:35:28'),
(7, 'Software Department', 'software engineer', 'DS-3', 'Second Level', 'update', 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 06:00:58', '2021-01-22 06:00:58'),
(8, 'Mechanical Engineering', 'Senior Professor', 'DS-6', 'First Level', 'insert', 'HR', 'hr@gmail.com', '2022-07-03 12:20:37', '2022-07-03 12:20:37');

-- --------------------------------------------------------

--
-- Table structure for table `audit_employee_master`
--

CREATE TABLE `audit_employee_master` (
  `au_em_id` int(255) NOT NULL,
  `au_em_code` varchar(50) NOT NULL,
  `au_em_department` varchar(255) NOT NULL,
  `au_em_designation` varchar(255) NOT NULL,
  `au_em_first_name` varchar(30) NOT NULL,
  `au_em_middle_name` varchar(255) DEFAULT NULL,
  `au_em_last_name` varchar(30) NOT NULL,
  `au_em_gender` varchar(50) NOT NULL,
  `au_em_education` varchar(255) NOT NULL,
  `au_em_DOB` date NOT NULL,
  `au_em_DOJ` date NOT NULL,
  `au_em_mobile_no` bigint(100) NOT NULL,
  `au_em_alternate_mobile_no` bigint(100) DEFAULT NULL,
  `au_em_landline_no` bigint(13) DEFAULT NULL,
  `au_em_permanent_address` varchar(1000) NOT NULL,
  `au_em_corresponding_address` varchar(1000) DEFAULT NULL,
  `au_em_email_id` varchar(100) DEFAULT NULL,
  `au_em_designation_level` int(255) DEFAULT NULL,
  `au_em_action` varchar(50) NOT NULL DEFAULT '0',
  `au_em_user_name` varchar(100) NOT NULL,
  `au_em_user_email` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `audit_employee_master`
--

INSERT INTO `audit_employee_master` (`au_em_id`, `au_em_code`, `au_em_department`, `au_em_designation`, `au_em_first_name`, `au_em_middle_name`, `au_em_last_name`, `au_em_gender`, `au_em_education`, `au_em_DOB`, `au_em_DOJ`, `au_em_mobile_no`, `au_em_alternate_mobile_no`, `au_em_landline_no`, `au_em_permanent_address`, `au_em_corresponding_address`, `au_em_email_id`, `au_em_designation_level`, `au_em_action`, `au_em_user_name`, `au_em_user_email`, `created_at`, `updated_at`) VALUES
(1, 'EM-1', 'IOT embedded', 'software engineer', 'Sunita', NULL, 'patil', 'Female', 'Electronics and Communications Engineering', '1991-06-11', '2019-01-20', 9999999999, 9999999999, NULL, 'R/O 471 1st Floor,  2nd main 1st cross sadashiv nagar belgavi - 590001', 'R/O 471 1st Floor,  2nd main 1st cross sadashiv nagar belgavi - 590001', 'sunita.patil@infysky.com', 1, '0', 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 04:52:34', '2021-01-22 04:52:34'),
(2, 'EM-1', 'IOT embedded', 'software engineer', 'Sunita', NULL, 'patil', 'Female', 'Electronics and Communications Engineering', '1991-06-11', '2019-01-20', 9999999999, 9999999999, NULL, 'R/O 471 1st Floor,  2nd main 1st cross sadashiv nagar belgavi - 590001', 'R/O 471 1st Floor,  2nd main 1st cross sadashiv nagar belgavi - 590001', 'sunita.patil@infysky.com', NULL, 'update', 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 04:52:45', '2021-01-22 04:52:45'),
(3, 'EM-2', 'Software Department', 'software engineer', 'Sneha', NULL, 'Patil', 'Female', 'Diploma in Computer Science', '1998-11-27', '2019-03-03', 9999999999, 9999999999, NULL, 'R/O 471 1st Floor 2nd main 1st Cross sadashiv nagar belgavi 590001', 'R/O 471 1st Floor 2nd main 1st Cross sadashiv nagar belgavi 590001', 'sneha.patil@infysky.com', 1, '0', 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 05:38:00', '2021-01-22 05:38:00'),
(4, 'EM-3', 'Software Department', 'software engineer', 'Trupti', NULL, 'Hongekar', 'Female', 'Computer Science Engineering', '1995-06-13', '2020-03-01', 9999999999, 9999999999, NULL, 'R/O 471 1st Floor 2nd main 1st cross sadashiv nagar belgavi - 59001', 'R/O 471 1st Floor 2nd main 1st cross sadashiv nagar belgavi - 59001', 'trupti.hongekar@infysky.com', 1, '0', 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 05:41:03', '2021-01-22 05:41:03'),
(5, 'EM-4', 'Software Department', 'software engineer', 'Preeti', NULL, 'Singh', 'Female', 'Computer Science Engineering', '1995-11-26', '2020-07-15', 9999999999, 9999999999, NULL, 'R/O 471 1st Floor 2nd main 2st cross sadashiv nagar belgavi - 590001', 'R/O 471 1st Floor 2nd main 2st cross sadashiv nagar belgavi - 590001', 'preeti.kumari@infysky.com', 1, '0', 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 05:43:04', '2021-01-22 05:43:04'),
(6, 'EM-5', 'IOT embedded', 'software engineer', 'Priyanka', NULL, 'Patil', 'Female', 'Electronics and Communications Engineering', '1996-07-17', '2020-06-09', 9999999999, 9999999999, NULL, 'R/O 471 1st Floor 2nd main 1st cross sadashiv nagar belgavi - 590001', 'R/O 471 1st Floor 2nd main 1st cross sadashiv nagar belgavi - 590001', 'priyanka.patil@infysky.com', 1, '0', 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 05:45:12', '2021-01-22 05:45:12'),
(7, 'EM-6', 'Software Department', 'software engineer', 'Akshata', NULL, 'Tallur', 'Female', 'Electronics and Communications Engineering', '1996-01-20', '2020-11-01', 9999999999, 9999999999, NULL, 'R/O 471 1st Floor 2nd main 1st cross sadashiv nagar belgavi - 590001', 'R/O 471 1st Floor 2nd main 1st cross sadashiv nagar belgavi - 590001', 'akshata.tallur@infysky.com', 1, '0', 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 05:48:25', '2021-01-22 05:48:25'),
(8, 'EM-7', 'Lift Management and Marketing', 'Marketing Manager', 'Ravi', NULL, 'Maled', 'Male', 'Bachelor of Computer Applications', '1994-06-07', '2019-03-03', 9999999999, 9999999999, NULL, 'R/O 471 1st Floor 2nd Main 1st cross sadashiv nagar belgavi- 590001', 'R/O 471 1st Floor 2nd Main 1st cross sadashiv nagar belgavi- 590001', 'ravi.maled@infysky.com', 1, '0', 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 05:50:53', '2021-01-22 05:50:53'),
(9, 'EM-1', 'Mechanical Engineering', 'Senior Professor', 'Nikita', 'C', 'Arukar', 'Female', 'MCA', '2005-04-06', '2022-06-27', 9856666666, NULL, NULL, 'Address', 'Address', 'nikita@gmail.com', 1, '0', 'HR', 'hr@gmail.com', '2022-07-03 12:22:14', '2022-07-03 12:22:14');

-- --------------------------------------------------------

--
-- Table structure for table `audit_feedback_data`
--

CREATE TABLE `audit_feedback_data` (
  `au_fd_id` int(10) NOT NULL,
  `au_fd_reg_type` varchar(100) DEFAULT NULL,
  `au_fd_reg_date` varchar(255) NOT NULL,
  `au_fd_reg_course` varchar(100) DEFAULT NULL,
  `au_fd_stu_name` varchar(100) DEFAULT NULL,
  `au_fd_stu_mobile` varchar(100) DEFAULT NULL,
  `au_fd_stu_email` varchar(100) DEFAULT NULL,
  `au_fd_stu_college` varchar(255) DEFAULT NULL,
  `au_fd_question` varchar(255) DEFAULT NULL,
  `au_fd_option1` varchar(100) DEFAULT NULL,
  `au_fd_option2` varchar(100) DEFAULT NULL,
  `au_fd_option3` varchar(100) DEFAULT NULL,
  `au_fd_option4` varchar(100) DEFAULT NULL,
  `au_fd_option5` varchar(100) DEFAULT NULL,
  `au_fd_comment` varchar(255) DEFAULT NULL,
  `au_fd_action` varchar(100) DEFAULT NULL,
  `au_fd_user_name` varchar(100) DEFAULT NULL,
  `au_fd_user_email` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `audit_gst`
--

CREATE TABLE `audit_gst` (
  `au_gst_id` int(20) NOT NULL,
  `au_gst_name` text NOT NULL,
  `au_gst_company_id` int(10) DEFAULT NULL,
  `au_gst_action` varchar(50) DEFAULT NULL,
  `au_gst_user_name` varchar(255) DEFAULT NULL,
  `au_gst_user_email` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `audit_gst`
--

INSERT INTO `audit_gst` (`au_gst_id`, `au_gst_name`, `au_gst_company_id`, `au_gst_action`, `au_gst_user_name`, `au_gst_user_email`, `created_at`, `updated_at`) VALUES
(1, '18', NULL, 'insert', 'Karthik', 'k@gmail.com', '2020-09-04 10:50:46', '2020-09-04 10:50:46'),
(2, '28', NULL, 'insert', 'Karthik', 'k@gmail.com', '2020-09-04 10:50:51', '2020-09-04 10:50:51');

-- --------------------------------------------------------

--
-- Table structure for table `audit_holiday_master`
--

CREATE TABLE `audit_holiday_master` (
  `au_lh_id` int(20) NOT NULL,
  `au_lh_occasion` varchar(255) NOT NULL,
  `au_lh_date` varchar(255) NOT NULL,
  `au_lh_day` varchar(255) NOT NULL,
  `au_lh_action` varchar(50) NOT NULL,
  `au_lh_user_name` varchar(100) NOT NULL,
  `au_lh_user_email` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `audit_holiday_master`
--

INSERT INTO `audit_holiday_master` (`au_lh_id`, `au_lh_occasion`, `au_lh_date`, `au_lh_day`, `au_lh_action`, `au_lh_user_name`, `au_lh_user_email`, `created_at`, `updated_at`) VALUES
(1, 'Republic Day', '2021-01-26', 'Tuesday', 'insert', 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 04:18:19', '2021-01-22 04:18:19'),
(2, 'Maha Shivratri', '2021-03-11', 'Thursday', 'insert', 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 04:24:15', '2021-01-22 04:24:15'),
(3, 'Good Friday', '2021-04-02', 'Friday', 'insert', 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 04:24:40', '2021-01-22 04:24:40'),
(4, 'Ugadi (Gudi Padwa)', '2021-04-13', 'Tuesday', 'insert', 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 04:25:04', '2021-01-22 04:25:04'),
(5, 'Labour Day', '2021-05-01', 'Saturday', 'insert', 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 04:25:28', '2021-01-22 04:25:28'),
(6, 'Indian Independence Day', '2021-08-15', 'Sunday', 'insert', 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 04:25:52', '2021-01-22 04:25:52'),
(7, 'Ganesh Chaturthi', '2021-09-10', 'Friday', 'insert', 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 04:26:17', '2021-01-22 04:26:17'),
(8, 'Gandhi Jayanti', '2021-10-02', 'Saturday', 'insert', 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 04:26:34', '2021-01-22 04:26:34'),
(9, 'Dussehra', '2021-10-15', 'Friday', 'insert', 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 04:27:13', '2021-01-22 04:27:13'),
(10, 'Karnataka Rajyotsava', '2021-11-01', 'Monday', 'insert', 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 04:27:32', '2021-01-22 04:27:32'),
(11, 'Diwali', '2021-11-04', 'Thursday', 'insert', 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 04:27:57', '2021-01-22 04:27:57'),
(12, 'Christmas Day', '2021-12-25', 'Saturday', 'insert', 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 04:28:17', '2021-01-22 04:28:17'),
(13, 'Christmas Day', '2021-12-25', 'Saturday', 'update', 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 04:28:27', '2021-01-22 04:28:27'),
(14, 'Deepavali', '2022-07-03', 'Sunday', 'insert', 'HR', 'hr@gmail.com', '2022-07-03 12:30:21', '2022-07-03 12:30:21');

-- --------------------------------------------------------

--
-- Table structure for table `audit_internship_payment`
--

CREATE TABLE `audit_internship_payment` (
  `au_ipay_id` int(10) NOT NULL,
  `au_ipay_ig_id` varchar(100) NOT NULL,
  `au_ipay_payment_mode` varchar(100) DEFAULT NULL,
  `au_ipay_transaction_id` varchar(100) DEFAULT NULL,
  `au_ipay_pay_date` date DEFAULT NULL,
  `au_ipay_amount` float(10,2) DEFAULT NULL,
  `au_ipay_pay_image` varchar(100) DEFAULT NULL,
  `au_ipay_user_name` varchar(100) NOT NULL,
  `au_ipay_user_email` varchar(100) NOT NULL,
  `au_ipay_action` varchar(100) NOT NULL,
  `au_ipay_status` int(5) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `audit_internship_payment`
--

INSERT INTO `audit_internship_payment` (`au_ipay_id`, `au_ipay_ig_id`, `au_ipay_payment_mode`, `au_ipay_transaction_id`, `au_ipay_pay_date`, `au_ipay_amount`, `au_ipay_pay_image`, `au_ipay_user_name`, `au_ipay_user_email`, `au_ipay_action`, `au_ipay_status`, `created_at`, `updated_at`) VALUES
(1, '1', NULL, NULL, NULL, NULL, 'NoImage', 'Karthik H', 'snehapatil123@gmail.com', 'add', 0, '2020-04-20 06:00:01', '2020-04-20 06:00:01'),
(2, '2', 'Google Pay', 'df3455', '2020-04-09', 350.00, 'http://localhost/registration/uploaded-images/internship/payment/INFIR02.jpg.jpg', 'Karthik H', 'snehapatil123@gmail.com', 'add', 0, '2020-04-20 06:07:40', '2020-04-20 06:07:40'),
(3, '3', 'Phone Pay', 'f4334', '2020-04-20', 50.00, 'http://localhost/registration/uploaded-images/internship/payment/INFIR03.jpg.jpg', 'Karthik H', 'snehapatil123@gmail.com', 'add', 0, '2020-04-20 06:21:29', '2020-04-20 06:21:29'),
(4, '3', 'Google Pay', 'g645', '2020-04-15', 10.00, 'http://localhost/registration/uploaded-images/internship/payment/INFCR03Update.png', 'Karthik H', 'snehapatil123@gmail.com', 'edit', 0, '2020-04-20 06:22:40', '2020-04-20 06:22:40'),
(5, '4', 'Google Pay', '-', '2020-05-06', 50000.00, 'http://localhost/registration/uploaded-images/internship/payment/INFIR04.jpg.jpg', 'Karthik H', 'snehapatil123@gmail.com', 'add', 0, '2020-05-06 03:56:39', '2020-05-06 03:56:39'),
(6, '5', NULL, NULL, NULL, NULL, 'NoImage', 'Karthik H', 'snehapatil123@gmail.com', 'add', 0, '2020-05-07 06:19:19', '2020-05-07 06:19:19'),
(7, '5', 'Google Pay', '-', '2020-05-07', 10.00, 'http://localhost/registration/uploaded-images/internship/payment/INFIR05.jpg.jpg', 'Karthik H', 'snehapatil123@gmail.com', 'add', 0, '2020-05-07 06:23:22', '2020-05-07 06:23:22'),
(8, '5', 'Google Pay', '-', '2020-05-07', 10.00, 'http://localhost/registration/uploaded-images/internship/payment/INFIR05.jpg.jpg', 'Karthik H', 'snehapatil123@gmail.com', 'add', 0, '2020-05-07 06:26:03', '2020-05-07 06:26:03'),
(9, '5', 'Google Pay', '343432', '2020-09-07', 20.00, 'http://localhost/registration/uploaded-images/internship/payment/INFCR05Update.png', 'regEmployee', 'reg@gmail.com', 'edit', 0, '2020-09-07 07:54:39', '2020-09-07 07:54:39'),
(10, '6', NULL, NULL, NULL, 0.00, '', 'Vilas Patil', 'vilas.patil@infysky.com', 'add', 0, '2021-01-22 07:55:00', '2021-01-22 07:55:00'),
(11, '6', NULL, NULL, NULL, 0.00, '', 'Vilas Patil', 'vilas.patil@infysky.com', 'add', 0, '2021-01-22 07:56:07', '2021-01-22 07:56:07'),
(12, '6', 'Google Pay', 'sfsd33434', '2021-01-22', 100.00, '../infysky_modules/uploaded-images/internship/payment/INFCR06Update.jpg', 'Vilas Patil', 'vilas.patil@infysky.com', 'edit', 0, '2021-01-22 08:00:40', '2021-01-22 08:00:40'),
(13, '6', 'Google Pay', 'sfsd33434', '2021-01-23', 100.00, '../infysky_modules/uploaded-images/internship/payment/INFCR06Update.jpg', 'Vilas Patil', 'vilas.patil@infysky.com', 'edit', 0, '2021-01-23 07:55:50', '2021-01-23 07:55:50');

-- --------------------------------------------------------

--
-- Table structure for table `audit_internship_reg`
--

CREATE TABLE `audit_internship_reg` (
  `au_in_id` int(20) NOT NULL,
  `au_in_reg_id` varchar(100) NOT NULL,
  `au_in_student_fullname` varchar(100) NOT NULL,
  `au_in_stu_email` varchar(100) NOT NULL,
  `au_in_stu_phone_no` varchar(100) NOT NULL,
  `au_in_stu_photo` varchar(100) NOT NULL,
  `au_in_field_name` varchar(100) NOT NULL,
  `au_in_internship_plan` varchar(255) NOT NULL,
  `au_in_clg_name` varchar(255) DEFAULT NULL,
  `au_in_department` varchar(100) NOT NULL,
  `au_in_semester` varchar(100) NOT NULL,
  `au_in_company_name` varchar(255) DEFAULT NULL,
  `au_in_gstin` varchar(100) DEFAULT NULL,
  `au_in_contact` varchar(100) DEFAULT NULL,
  `au_in_email` varchar(100) DEFAULT NULL,
  `au_in_company_address` varchar(255) DEFAULT NULL,
  `au_in_area` varchar(100) NOT NULL,
  `au_in_city` varchar(100) NOT NULL,
  `au_in_pincode` int(10) NOT NULL,
  `au_in_state` varchar(100) NOT NULL,
  `au_in_country` varchar(100) NOT NULL,
  `au_in_per_area` varchar(100) NOT NULL,
  `au_in_per_city` varchar(100) NOT NULL,
  `au_in_per_pincode` int(10) NOT NULL,
  `au_in_per_state` varchar(100) NOT NULL,
  `au_in_per_country` varchar(100) NOT NULL,
  `au_in_duration` varchar(100) NOT NULL,
  `au_in_reg_date` date NOT NULL,
  `au_in_feedback_link` varchar(255) DEFAULT NULL,
  `au_in_reg_status` int(5) NOT NULL,
  `au_in_total_fees` varchar(100) DEFAULT NULL,
  `au_in_fees_paid` varchar(100) DEFAULT NULL,
  `au_in_fees_bal` varchar(100) DEFAULT NULL,
  `au_in_status` int(5) NOT NULL DEFAULT 0,
  `au_in_user_name` varchar(100) NOT NULL,
  `au_in_user_email` varchar(100) NOT NULL,
  `au_in_action` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `audit_internship_reg`
--

INSERT INTO `audit_internship_reg` (`au_in_id`, `au_in_reg_id`, `au_in_student_fullname`, `au_in_stu_email`, `au_in_stu_phone_no`, `au_in_stu_photo`, `au_in_field_name`, `au_in_internship_plan`, `au_in_clg_name`, `au_in_department`, `au_in_semester`, `au_in_company_name`, `au_in_gstin`, `au_in_contact`, `au_in_email`, `au_in_company_address`, `au_in_area`, `au_in_city`, `au_in_pincode`, `au_in_state`, `au_in_country`, `au_in_per_area`, `au_in_per_city`, `au_in_per_pincode`, `au_in_per_state`, `au_in_per_country`, `au_in_duration`, `au_in_reg_date`, `au_in_feedback_link`, `au_in_reg_status`, `au_in_total_fees`, `au_in_fees_paid`, `au_in_fees_bal`, `au_in_status`, `au_in_user_name`, `au_in_user_email`, `au_in_action`, `created_at`, `updated_at`) VALUES
(1, 'INFIR01', 'Sonali kulkarni', 'sk12346@gmail.com', '1223445555', 'http://localhost/registration/uploaded-images/internship/student-photo/INFIR01.jpg', 'Python', 'PHP is a server side scripting language. that is used to develop Static websites or Dynamic websites or Web applications. PHP stands for Hypertext Pre-processor', 'Maratha Mandal Palytechnic, Belgaum', '', '', '', '', '', '', '', 'H.No.266 Halga', 'Belgaum', 234567, 'Karnataka', 'India', 'H.No.266 Halga', 'Belgaum', 234567, 'Karnataka', 'India', '6', '2020-04-03', NULL, 1, NULL, NULL, NULL, 0, 'Karthik H', 'snehapatil123@gmail.com', 'add', '2020-04-20 06:00:01', '2020-04-20 06:00:01'),
(2, 'INFIR02', 'Chinmay Ketkar', 'cg234@gmail.com', '12341', 'http://localhost/registration/uploaded-images/internship/student-photo/INFIR02.jpg', 'Python', 'PHP is a popular general-purpose scripting language that is especially suited to web', 'Maratha Mandal Palytechnic, Belgaum', '', '', '', '', '', '', '', 'Nartaki Chowk Samarth Nagar', 'Belgaum', 456735, 'Karnataka', 'India', 'Nartaki Chowk Samarth Nagar', 'Belgaum', 456735, 'Karnataka', 'India', '3', '2020-04-25', NULL, 2, '350', '350', '0', 0, 'Karthik H', 'snehapatil123@gmail.com', 'add', '2020-04-20 06:07:40', '2020-04-20 06:07:40'),
(3, 'INFIR01', 'Sonali kulkarni', 'sk12346@gmail.com', '1223445555', 'http://localhost/registration/uploaded-images/internship/student-photo/INFIR01Update.png', 'Python', 'PHP is a server side scripting language. that is used to develop Static websites or Dynamic websites or Web applications. PHP stands for Hypertext Pre-processor', 'Maratha Mandal Palytechnic, Belgaum', '', '', '', '', '', '', '', 'H.No.266 Halga', 'Belgaum', 234567, 'Karnataka', 'India', 'H.No.266 Halga', 'Belgaum', 234567, 'Karnataka', 'India', '6', '2020-04-03', NULL, 1, NULL, NULL, NULL, 0, 'Karthik H', 'snehapatil123@gmail.com', 'edit', '2020-04-20 06:09:40', '2020-04-20 06:09:40'),
(4, 'INFIR02', 'Chinmay Ketkar', 'cg234@gmail.com', '12341', 'http://localhost/registration/uploaded-images/internship/student-photo/INFIR02Update.jpg', 'Python', 'PHP is a popular general-purpose scripting language that is especially suited to web', 'Maratha Mandal Palytechnic, Belgaum', '', '', '', '', '', '', '', 'Nartaki Chowk Samarth Nagar', 'Belgaum', 456735, 'Karnataka', 'India', 'Nartaki Chowk Samarth Nagar', 'Belgaum', 456735, 'Karnataka', 'India', '3', '2020-04-25', NULL, 2, '350', '350', '0', 0, 'Karthik H', 'snehapatil123@gmail.com', 'edit', '2020-04-20 06:09:54', '2020-04-20 06:09:54'),
(5, 'INFIR03', 'Janhavi pradhan', 'jp123456@gmail.com', '34567', 'http://localhost/registration/uploaded-images/internship/student-photo/INFIR03.jpg', 'Python', 'PHP is a popular general-purpose scripting language that is especially suited to web', 'Maratha Mandal Palytechnic, Belgaum', '', '', '', '', '', '', '', 'plot no.12 swargate pune', 'pune', 345678, 'Maharashtra', 'India', 'plot no.12 swargate pune', 'pune', 345678, 'Maharashtra', 'India', '3', '2020-04-07', NULL, 2, '100', '50', '50', 0, 'Karthik H', 'snehapatil123@gmail.com', 'add', '2020-04-20 06:21:29', '2020-04-20 06:21:29'),
(6, 'INFIR03', 'Janhavi pradhan', 'jp123456@gmail.com', '34567', 'http://localhost/registration/uploaded-images/internship/student-photo/INFIR03Update.png', 'Python', 'PHP is a popular general-purpose scripting language that is especially suited to web', 'Maratha Mandal Palytechnic, Belgaum', '', '', '', '', '', '', '', 'plot no.12 swargate pune', 'pune', 345678, 'Maharashtra', 'India', 'plot no.12 swargate pune', 'pune', 345678, 'Maharashtra', 'India', '3', '2020-04-07', NULL, 2, '100', '50', '50', 0, 'Karthik H', 'snehapatil123@gmail.com', 'edit', '2020-04-20 06:22:03', '2020-04-20 06:22:03'),
(7, 'INFIR03', 'Janhavi pradhan', 'jp123456@gmail.com', '34567', 'http://localhost/registration/uploaded-images/internship/student-photo/INFIR03Update.png', 'Python', 'PHP is a popular general-purpose scripting language that is especially suited to web', 'Maratha Mandal Palytechnic, Belgaum', '', '', '', '', '', '', '', 'plot no.12 swargate pune', 'pune', 345678, 'Maharashtra', 'India', 'plot no.12 swargate pune', 'pune', 345678, 'Maharashtra', 'India', '3', '2020-04-07', NULL, 2, '100', '60', '40', 0, 'Karthik H', 'snehapatil123@gmail.com', 'edit', '2020-04-20 06:22:39', '2020-04-20 06:22:39'),
(8, 'INFIR01', 'Sonali kulkarni', 'sk12346@gmail.com', '1223445555', 'http://localhost/registration/uploaded-images/internship/student-photo/INFIR01Update.png', 'Python', 'PHP is a server side scripting language. that is used to develop Static websites or Dynamic websites or Web applications. PHP stands for Hypertext Pre-processor', 'Jyoti P.U College', '', '', '', '', '', '', '', 'H.No.266 Halga', 'Belgaum', 234567, 'Karnataka', 'India', 'H.No.266 Halga', 'Belgaum', 234567, 'Karnataka', 'India', '6', '2020-04-03', NULL, 1, NULL, NULL, NULL, 0, 'Karthik H', 'snehapatil123@gmail.com', 'edit', '2020-04-25 05:37:24', '2020-04-25 05:37:24'),
(9, 'INFIR03', 'Janhavi pradhan', 'jp123456@gmail.com', '3456734234', 'http://localhost/registration/uploaded-images/internship/student-photo/INFIR03Update.jpg', 'Python', 'PHP is a popular general-purpose scripting language that is especially suited to web', 'Maratha Mandal Palytechnic, Belgaum', '', '', 'Infysky', '29abced1234f1z2', '3254353', 'infysky@gmail.com', 'sadashiv nagar, Belagavi, Karnataka', 'plot no.12 swargate pune', 'pune', 345678, 'Maharashtra', 'India', 'plot no.12 swargate pune', 'pune', 345678, 'Maharashtra', 'India', '3', '2020-04-07', NULL, 2, '100', '85', '15', 0, 'Karthik H', 'snehapatil123@gmail.com', 'edit', '2020-05-05 01:19:42', '2020-05-05 01:19:42'),
(10, 'INFIR03', 'Janhavi pradhan', 'jp123456@gmail.com', '3456734234', 'http://localhost/registration/uploaded-images/internship/student-photo/INFIR03Update.jpg', 'Python', 'PHP is a popular general-purpose scripting language that is especially suited to web', 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '6', 'Infysky', NULL, NULL, NULL, NULL, 'plot no.12 swargate pune', 'pune', 345678, 'Maharashtra', 'India', 'plot no.12 swargate pune', 'pune', 345678, 'Maharashtra', 'India', '3', '2020-04-07', NULL, 2, '100', '85', '15', 0, 'Karthik H', 'snehapatil123@gmail.com', 'edit', '2020-05-06 03:37:51', '2020-05-06 03:37:51'),
(11, 'INFIR03', 'Janhavi pradhan', 'jp123456@gmail.com', '3456734234', 'http://localhost/registration/uploaded-images/internship/student-photo/INFIR03Update.jpg', 'Python', 'PHP is a popular general-purpose scripting language that is especially suited to web', 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '6', 'Infysky', NULL, NULL, NULL, NULL, 'plot no.12 swargate pune', 'pune', 345678, 'Maharashtra', 'India', 'plot no.12 swargate pune', 'pune', 345678, 'Maharashtra', 'India', '3', '2020-04-07', NULL, 2, '100', '85', '15', 0, 'Karthik H', 'snehapatil123@gmail.com', 'edit', '2020-05-06 03:39:20', '2020-05-06 03:39:20'),
(12, 'INFIR03', 'Janhavi pradhan', 'jp123456@gmail.com', '3456734234', 'http://localhost/registration/uploaded-images/internship/student-photo/INFIR03Update.jpg', 'Python', 'PHP is a popular general-purpose scripting language that is especially suited to web', 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '6', 'Infysky', NULL, NULL, NULL, NULL, 'plot no.12 swargate pune', 'pune', 345678, 'Maharashtra', 'India', 'plot no.12 swargate pune', 'pune', 345678, 'Maharashtra', 'India', '3', '2020-04-07', NULL, 2, '100', '85', '15', 0, 'Karthik H', 'snehapatil123@gmail.com', 'edit', '2020-05-06 03:40:30', '2020-05-06 03:40:30'),
(13, 'INFIR03', 'Janhavi pradhan', 'jp123456@gmail.com', '3456734234', 'http://localhost/registration/uploaded-images/internship/student-photo/INFIR03Update.jpg', 'Python', 'PHP is a popular general-purpose scripting language that is especially suited to web', 'Maratha Mandal Palytechnic, Belgaum', 'physics', '1', NULL, NULL, NULL, NULL, NULL, 'plot no.12 swargate pune', 'pune', 345678, 'Maharashtra', 'India', 'plot no.12 swargate pune', 'pune', 345678, 'Maharashtra', 'India', '3', '2020-04-07', NULL, 2, '100', '85', '15', 0, 'Karthik H', 'snehapatil123@gmail.com', 'edit', '2020-05-06 03:49:02', '2020-05-06 03:49:02'),
(14, 'INFIR04', 'Karthik Hanasi', 'karthikhanasi123@gmail.com', '9611860475', 'http://localhost/registration/uploaded-images/internship/student-photo/INFIR04.jpg', 'Python', '2 weeks Plan', 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '1', 'Infysky', '29abced1234f1z2', '3254353', 'infysky@gmail.com', 'sadashiv nagar, Belagavi, Karnataka', 'H.No-1499', 'BELAGAVI', 590010, 'KARNATAKA', 'INDIA', 'H.No-1499', 'BELAGAVI', 590010, 'KARNATAKA', 'INDIA', '5', '2020-05-06', NULL, 3, '50000', '50000', '0', 0, 'Karthik H', 'snehapatil123@gmail.com', 'add', '2020-05-06 03:56:38', '2020-05-06 03:56:38'),
(15, 'INFIR04', 'Karthik Hanasi', 'karthikhanasi123@gmail.com', '9611860475', 'http://localhost/registration/uploaded-images/internship/student-photo/INFIR04.jpg', 'Python', '2 weeks Plan', 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '1', NULL, NULL, NULL, NULL, NULL, 'H.No-1499', 'BELAGAVI', 590010, 'KARNATAKA', 'INDIA', 'H.No-1499', 'BELAGAVI', 590010, 'KARNATAKA', 'INDIA', '5', '2020-05-06', NULL, 3, '50000', '50000', '0', 0, 'Karthik H', 'snehapatil123@gmail.com', 'edit', '2020-05-06 03:57:24', '2020-05-06 03:57:24'),
(16, 'INFIR04', 'Karthik Hanasi', 'karthikhanasi123@gmail.com', '9611860475', 'http://localhost/registration/uploaded-images/internship/student-photo/INFIR04.jpg', 'Python', '2 weeks Plan', 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '1', NULL, NULL, NULL, NULL, NULL, 'H.No-1499', 'BELAGAVI', 590010, 'KARNATAKA', 'INDIA', 'H.No-1499', 'BELAGAVI', 590010, 'KARNATAKA', 'INDIA', '5', '2020-05-06', NULL, 3, '50000', '50000', '0', 0, 'Karthik H', 'snehapatil123@gmail.com', 'edit', '2020-05-06 03:58:48', '2020-05-06 03:58:48'),
(17, 'INFIR04', 'Karthik Hanasi', 'karthikhanasi123@gmail.com', '9611860475', 'http://localhost/registration/uploaded-images/internship/student-photo/INFIR04.jpg', 'Python', '2 weeks Plan', 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '1', NULL, NULL, NULL, NULL, NULL, 'H.No-1499', 'BELAGAVI', 590010, 'KARNATAKA', 'INDIA', 'H.No-1499', 'BELAGAVI', 590010, 'KARNATAKA', 'INDIA', '5', '2020-05-06', NULL, 3, '50000', '50000', '0', 0, 'Karthik H', 'snehapatil123@gmail.com', 'edit', '2020-05-06 04:01:45', '2020-05-06 04:01:45'),
(18, 'INFIR04', 'Karthik Hanasi', 'karthikhanasi123@gmail.com', '9611860475', 'http://localhost/registration/uploaded-images/internship/student-photo/INFIR04.jpg', 'Python', '2 weeks Plan', 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '1', 'Infysky', '29abced1234f1z2', '3254353', 'infysky@gmail.com', 'sadashiv nagar, Belagavi, Karnataka', 'H.No-1499', 'BELAGAVI', 590010, 'KARNATAKA', 'INDIA', 'H.No-1499', 'BELAGAVI', 590010, 'KARNATAKA', 'INDIA', '5', '2020-05-06', NULL, 3, '50000', '50000', '0', 0, 'Karthik H', 'snehapatil123@gmail.com', 'edit', '2020-05-06 04:04:58', '2020-05-06 04:04:58'),
(19, 'INFIR04', 'Karthik Hanasi', 'karthikhanasi123@gmail.com', '9611860475', 'http://localhost/registration/uploaded-images/internship/student-photo/INFIR04.jpg', 'Python', '2 weeks Plan', 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '1', 'Infysky', '29abced1234f1z2', '3254353', 'infysky@gmail.com', 'sadashiv nagar, Belagavi, Karnataka', 'H.No-1499', 'BELAGAVI', 590010, 'KARNATAKA', 'INDIA', 'H.No-1499', 'BELAGAVI', 590010, 'KARNATAKA', 'INDIA', '5', '2020-05-06', NULL, 3, '50000', '50000', '0', 0, 'Karthik H', 'snehapatil123@gmail.com', 'edit', '2020-05-07 06:18:20', '2020-05-07 06:18:20'),
(20, 'INFIR05', 'sfdf', 'dsf@gmail.com', '3243242342', 'http://localhost/registration/uploaded-images/internship/student-photo/INFIR05.jpg', 'Python', 'xvxcv', 'Maratha Mandal Palytechnic, Belgaum', 'physics', '2', NULL, '29abced1234f1z2', '3254353', 'infysky@gmail.com', 'sadashiv nagar, Belagavi, Karnataka', 'cv', 'cxv', 324234, 'cxvxc', 'cxvv', 'cv', 'cxv', 324234, 'cxvxc', 'cxvv', '2', '2020-05-06', NULL, 1, '100', NULL, NULL, 0, 'Karthik H', 'snehapatil123@gmail.com', 'add', '2020-05-07 06:19:19', '2020-05-07 06:19:19'),
(21, 'INFIR05', 'sad', 'asd@gmail.com', '3243234342', 'http://localhost/registration/uploaded-images/internship/student-photo/INFIR05.jpg', 'Python', 'dfgdg', 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '7', NULL, '29abced1234f1z2', '3254353', 'infysky@gmail.com', 'sadashiv nagar, Belagavi, Karnataka', 'df', 'df', 345345, 'dfg', 'df', 'df', 'df', 345345, 'dfg', 'df', '2', '2020-05-07', NULL, 2, '100', '10', '90', 0, 'Karthik H', 'snehapatil123@gmail.com', 'add', '2020-05-07 06:23:21', '2020-05-07 06:23:21'),
(22, 'INFIR05', 'sad', 'asd@gmail.com', '3243234342', 'http://localhost/registration/uploaded-images/internship/student-photo/INFIR05.jpg', 'Python', 'dfgdg', 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '7', NULL, '29abced1234f1z2', '3254353', 'infysky@gmail.com', 'sadashiv nagar, Belagavi, Karnataka', 'df', 'df', 345345, 'dfg', 'df', 'df', 'df', 345345, 'dfg', 'df', '2', '2020-05-07', NULL, 2, '100', '10', '90', 0, 'Karthik H', 'snehapatil123@gmail.com', 'add', '2020-05-07 06:26:03', '2020-05-07 06:26:03'),
(23, 'INFIR01', 'Sonali kulkarni', 'sk12346@gmail.com', '1223445555', 'http://localhost/registration/uploaded-images/internship/student-photo/INFIR01Update.png', 'Python', 'PHP is a server side scripting language. that is used to develop Static websites or Dynamic websites or Web applications. PHP stands for Hypertext Pre-processor', 'Jyoti P.U College', 'Computer Science', '2', 'Infysky', '29abced1234f1z2', '3254353', 'infysky@gmail.com', 'sadashiv nagar, Belagavi, Karnataka', 'H.No.266 Halga', 'Belgaum', 234567, 'Karnataka', 'India', 'H.No.266 Halga', 'Belgaum', 234567, 'Karnataka', 'India', '6', '2020-04-03', NULL, 1, NULL, NULL, NULL, 0, 'Karthik H', 'snehapatil123@gmail.com', 'edit', '2020-05-07 06:31:39', '2020-05-07 06:31:39'),
(24, 'INFIR05', 'sad', 'asd@gmail.com', '3243234342', 'http://localhost/registration/uploaded-images/internship/student-photo/INFIR05.jpg', 'Python', 'dfgdg', 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '7', NULL, '29abced1234f1z2', '3254353', 'infysky@gmail.com', 'sadashiv nagar, Belagavi, Karnataka', 'df', 'df', 345345, 'dfg', 'df', 'df', 'df', 345345, 'dfg', 'df', '2', '2020-05-07', NULL, 2, '100', '20', '80', 0, 'regEmployee', 'reg@gmail.com', 'edit', '2020-09-07 07:54:39', '2020-09-07 07:54:39'),
(25, 'INFIR05', 'sad', 'asd@gmail.com', '3243234342', '../infysky_modules/uploaded-images/internship/student-photo/INFIR05Update.jpg', 'Python', 'dfgdg', 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '7', NULL, '29abced1234f1z2', '3254353', 'infysky@gmail.com', 'sadashiv nagar, Belagavi, Karnataka', 'df', 'df', 345345, 'dfg', 'df', 'df', 'df', 345345, 'dfg', 'df', '2', '2020-05-07', NULL, 2, '100', '20', '80', 0, 'regEmployee', 'reg@gmail.com', 'edit', '2020-09-07 11:12:37', '2020-09-07 11:12:37'),
(26, 'INFIR05', 'sad', 'asd@gmail.com', '3243234342', '../infysky_modules/uploaded-images/internship/student-photo/INFIR05Update.jpg', 'Python', 'dfgdg', 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '7', 'Infysky', '29abced1234f1z2', '3254353', 'infysky@gmail.com', 'sadashiv nagar, Belagavi, Karnataka', 'df', 'df', 345345, 'dfg', 'df', 'df', 'df', 345345, 'dfg', 'df', '2', '2020-05-07', NULL, 2, '100', '20', '80', 0, 'regEmployee', 'reg@gmail.com', 'edit', '2020-09-07 11:24:08', '2020-09-07 11:24:08'),
(27, 'INFIR06', 'Sneha Patil', 'sneha.patil@infysky.com', '9986520615', '../infysky_modules/uploaded-images/internship/student-photo/INFIR06.jpg', 'php', 'An internship is a program offered by an employer that provides potential employees with work experience. Internships are typically targeted towards students, who work between one-and-four months at their chosen company to gain practical on-the-job or res', 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '4', 'Infysky', '29abced1234f1z2', '3254353', 'infysky@gmail.com', 'sadashiv nagar, Belagavi, Karnataka', 'H.No 23/23 2nd main 5th cross sadashiv nagar', 'belgaum', 590001, 'Karnataka', 'India', 'H.No 23/23 2nd main 5th cross sadashiv nagar', 'belgaum', 590001, 'Karnataka', 'India', '2 weeks', '2021-01-22', '../infysky_modules/feedback_login?regtype=2&reg=php', 1, '1000', NULL, NULL, 0, 'Vilas Patil', 'vilas.patil@infysky.com', 'add', '2021-01-22 07:55:00', '2021-01-22 07:55:00'),
(28, 'INFIR06', 'Sneha Patil', 'sneha.patil@infysky.com', '9986520615', '../infysky_modules/uploaded-images/internship/student-photo/INFIR06.jpg', 'php', 'An internship is a program offered by an employer that provides potential employees with work experience. Internships are typically targeted towards students, who work between one-and-four months at their chosen company to gain practical on-the-job or res', 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '4', 'Infysky', '29abced1234f1z2', '3254353', 'infysky@gmail.com', 'sadashiv nagar, Belagavi, Karnataka', 'H.No 23/23 2nd main 5th cross sadashiv nagar', 'belgaum', 590001, 'Karnataka', 'India', 'H.No 23/23 2nd main 5th cross sadashiv nagar', 'belgaum', 590001, 'Karnataka', 'India', '2 weeks', '2021-01-22', '../infysky_modules/feedback_login?regtype=2&reg=php', 1, '1000', NULL, NULL, 0, 'Vilas Patil', 'vilas.patil@infysky.com', 'add', '2021-01-22 07:56:07', '2021-01-22 07:56:07'),
(29, 'INFIR06', 'Sneha Patil', 'sneha.patil@infysky.com', '9986520615', '../infysky_modules/uploaded-images/internship/student-photo/INFIR06.jpg', 'php', 'An internship is a program offered by an employer that provides potential employees with work experience. Internships are typically targeted towards students, who work between one-and-four months at their chosen company to gain practical on-the-job or res', 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '4', 'Infysky', '29abced1234f1z2', '3254353', 'infysky@gmail.com', 'sadashiv nagar, Belagavi, Karnataka', 'H.No 23/23 2nd main 5th cross sadashiv nagar', 'belgaum', 590001, 'Karnataka', 'India', 'H.No 23/23 2nd main 5th cross sadashiv nagar', 'belgaum', 590001, 'Karnataka', 'India', '2 weeks', '2021-01-22', NULL, 1, '1000', '100', '900', 0, 'Vilas Patil', 'vilas.patil@infysky.com', 'edit', '2021-01-22 08:00:40', '2021-01-22 08:00:40'),
(30, 'INFIR06', 'Sneha Patil', 'sneha.patil@infysky.com', '9986520615', '../infysky_modules/uploaded-images/internship/student-photo/INFIR06.jpg', 'php', 'An internship is a program offered by an employer that provides potential employees with work experience. Internships are typically targeted towards students, who work between one-and-four months at their chosen company to gain practical on-the-job or res', 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '4', 'Infysky', '29abced1234f1z2', '3254353', 'infysky@gmail.com', 'sadashiv nagar, Belagavi, Karnataka', 'H.No 23/23 2nd main 5th cross sadashiv nagar', 'belgaum', 590001, 'Karnataka', 'India', 'H.No 23/23 2nd main 5th cross sadashiv nagar', 'belgaum', 590001, 'Karnataka', 'India', '2 weeks', '2021-01-22', NULL, 1, '1000', '100', '800', 0, 'Vilas Patil', 'vilas.patil@infysky.com', 'edit', '2021-01-23 07:55:49', '2021-01-23 07:55:49');

-- --------------------------------------------------------

--
-- Table structure for table `audit_leave_master`
--

CREATE TABLE `audit_leave_master` (
  `au_al_id` int(20) NOT NULL,
  `au_al_name` varchar(255) NOT NULL,
  `au_al_email` varchar(255) NOT NULL,
  `au_al_department` varchar(255) NOT NULL,
  `au_al_designation` varchar(255) NOT NULL,
  `au_al_leave` varchar(255) NOT NULL,
  `au_al_manager` varchar(255) NOT NULL,
  `au_al_date_from` date NOT NULL,
  `au_al_date_to` date NOT NULL,
  `au_al_days` varchar(255) NOT NULL,
  `au_al_reason` varchar(1000) NOT NULL,
  `au_al_remarks` varchar(255) DEFAULT NULL,
  `au_al_status` int(5) NOT NULL DEFAULT 0,
  `au_al_action` varchar(255) NOT NULL,
  `au_al_user_name` varchar(100) NOT NULL,
  `au_al_user_email` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `audit_leave_master`
--

INSERT INTO `audit_leave_master` (`au_al_id`, `au_al_name`, `au_al_email`, `au_al_department`, `au_al_designation`, `au_al_leave`, `au_al_manager`, `au_al_date_from`, `au_al_date_to`, `au_al_days`, `au_al_reason`, `au_al_remarks`, `au_al_status`, `au_al_action`, `au_al_user_name`, `au_al_user_email`, `created_at`, `updated_at`) VALUES
(1, 'Sneha', 'sneha.patil@infysky.com', 'Software Department', 'software engineer', 'Paid leave', 'santosh.yadav@infysky.com', '2021-01-22', '2021-01-22', '1', 'family health problems', NULL, 2, 'insert', 'Sneha', 'sneha.patil@infysky.com', '2021-01-22 06:17:50', '2021-01-22 06:17:50'),
(2, 'Sneha', 'sneha.patil@infysky.com', 'Software Department', 'software engineer', 'Paid leave', 'santosh.yadav@infysky.com', '2021-01-22', '2021-01-22', '1', 'family health problems', NULL, 0, 'Vilas Patil-approved', 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 06:26:06', '2021-01-22 06:26:06'),
(3, 'Nikita', 'nikita@gmail.com', 'Mechanical Engineering', 'Senior Professor', 'Sick leave', 'ch@gmail.com', '2022-07-04', '2022-07-06', '3', 'Sick', NULL, 2, 'insert', 'Nikita', 'nikita@gmail.com', '2022-07-03 12:34:54', '2022-07-03 12:34:54'),
(4, 'Nikita', 'nikita@gmail.com', 'Mechanical Engineering', 'Senior Professor', 'Sick leave', 'ch@gmail.com', '2022-07-04', '2022-07-06', '3', 'Sick', NULL, 0, 'HR-approved', 'HR', 'hr@gmail.com', '2022-07-03 12:42:28', '2022-07-03 12:42:28'),
(5, 'Nikita', 'nikita@gmail.com', 'Mechanical Engineering', 'Senior Professor', 'Sick leave', 'ch@gmail.com', '2022-07-04', '2022-07-06', '3', 'Sick', NULL, 0, 'HR-approved', 'HR', 'hr@gmail.com', '2022-07-03 12:44:29', '2022-07-03 12:44:29');

-- --------------------------------------------------------

--
-- Table structure for table `audit_leave_type_master`
--

CREATE TABLE `audit_leave_type_master` (
  `au_lm_id` int(20) NOT NULL,
  `au_lm_leave_type` varchar(255) DEFAULT NULL,
  `au_lm_short` varchar(25) NOT NULL,
  `au_lm_level` varchar(255) NOT NULL,
  `au_lm_no_leaves` float(10,2) NOT NULL,
  `au_lm_action` varchar(50) DEFAULT NULL,
  `au_lm_user_name` varchar(100) NOT NULL,
  `au_lm_user_email` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `audit_leave_type_master`
--

INSERT INTO `audit_leave_type_master` (`au_lm_id`, `au_lm_leave_type`, `au_lm_short`, `au_lm_level`, `au_lm_no_leaves`, `au_lm_action`, `au_lm_user_name`, `au_lm_user_email`, `created_at`, `updated_at`) VALUES
(1, 'Sick leave', 'SL', 'First Level', 10.00, 'insert', 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 04:32:07', '2021-01-22 04:32:07'),
(2, 'Casual leave', 'CL', 'First Level', 10.00, 'insert', 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 04:32:38', '2021-01-22 04:32:38'),
(3, 'Paid leave', 'PL', 'First Level', 5.00, 'insert', 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 04:34:38', '2021-01-22 04:34:38'),
(4, 'Paid leave', 'PL', 'First Level', 5.00, 'update', 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 04:35:07', '2021-01-22 04:35:07'),
(5, 'LWP', 'LWP', 'Third Level', 12.00, 'insert', 'HR', 'hr@gmail.com', '2022-07-03 12:28:39', '2022-07-03 12:28:39');

-- --------------------------------------------------------

--
-- Table structure for table `audit_managers_master`
--

CREATE TABLE `audit_managers_master` (
  `au_mm_id` int(20) NOT NULL,
  `au_mm_department` varchar(255) NOT NULL,
  `au_mm_name` varchar(255) NOT NULL,
  `au_mm_email_id` varchar(255) NOT NULL,
  `au_mm_code` varchar(255) NOT NULL,
  `au_mm_action` varchar(50) DEFAULT NULL,
  `au_mm_user_name` varchar(100) NOT NULL,
  `au_mm_user_email` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `audit_managers_master`
--

INSERT INTO `audit_managers_master` (`au_mm_id`, `au_mm_department`, `au_mm_name`, `au_mm_email_id`, `au_mm_code`, `au_mm_action`, `au_mm_user_name`, `au_mm_user_email`, `created_at`, `updated_at`) VALUES
(1, 'Software Department', 'Santosh Yadav', 'santosh.yadav@infysky.com', 'MM-1', 'insert', 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 04:35:54', '2021-01-22 04:35:54'),
(2, 'Software Department', 'Santosh Yadav', 'santosh.yadav@infysky.com', 'MM-1', 'update', 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 04:35:59', '2021-01-22 04:35:59'),
(3, 'Software Department', 'Santosh Yadav', 'santosh.yadav@infysky.com', 'MM-1', 'delete', 'HR', 'hr@gmail.com', '2022-07-03 12:29:02', '2022-07-03 12:29:02'),
(4, 'Mechanical Engineering', 'Chandrashekar', 'ch@gmail.com', 'MM-1', 'insert', 'HR', 'hr@gmail.com', '2022-07-03 12:29:43', '2022-07-03 12:29:43');

-- --------------------------------------------------------

--
-- Table structure for table `audit_modern_data`
--

CREATE TABLE `audit_modern_data` (
  `au_md_id` int(10) NOT NULL,
  `au_md_date` date DEFAULT NULL,
  `au_md_modern_no` varchar(50) DEFAULT NULL,
  `au_md_customer_name` varchar(100) DEFAULT NULL,
  `au_md_area` varchar(100) DEFAULT NULL,
  `au_md_city` varchar(100) DEFAULT NULL,
  `au_md_subject` text DEFAULT NULL,
  `au_md_name_of_building` varchar(100) DEFAULT NULL,
  `au_md_no_of_lifts` varchar(100) DEFAULT NULL,
  `au_md_travels` varchar(100) DEFAULT NULL,
  `au_md_type_of_lift` varchar(100) DEFAULT NULL,
  `au_md_no_of_floors` varchar(100) DEFAULT NULL,
  `au_md_sub_total` float(10,2) DEFAULT NULL,
  `au_md_gst` float(10,2) DEFAULT NULL,
  `au_md_grand_total` float(10,2) DEFAULT NULL,
  `au_md_action` varchar(100) DEFAULT NULL,
  `au_md_user_name` varchar(100) DEFAULT NULL,
  `au_md_user_email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `audit_msg_config`
--

CREATE TABLE `audit_msg_config` (
  `au_msg_id` int(10) NOT NULL,
  `au_msg_provider_name` varchar(255) DEFAULT NULL,
  `au_msg_account_name` varchar(255) DEFAULT NULL,
  `au_msg_action` varchar(100) DEFAULT NULL,
  `au_msg_user_name` varchar(255) DEFAULT NULL,
  `au_msg_user_email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `audit_msg_config`
--

INSERT INTO `audit_msg_config` (`au_msg_id`, `au_msg_provider_name`, `au_msg_account_name`, `au_msg_action`, `au_msg_user_name`, `au_msg_user_email`, `created_at`, `updated_at`) VALUES
(1, 'Msg91', 'infysky.test@gmail.com', 'add', 'regEmployee', 'reg@gmail.com', '2020-09-07 09:37:43', '2020-09-07 09:37:43');

-- --------------------------------------------------------

--
-- Table structure for table `audit_occupation_master`
--

CREATE TABLE `audit_occupation_master` (
  `au_oc_id` int(20) NOT NULL,
  `au_oc_occupation` varchar(100) NOT NULL,
  `au_oc_status` int(5) NOT NULL DEFAULT 0,
  `au_oc_user_name` varchar(100) NOT NULL,
  `au_oc_user_email` varchar(100) NOT NULL,
  `au_oc_action` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `audit_occupation_master`
--

INSERT INTO `audit_occupation_master` (`au_oc_id`, `au_oc_occupation`, `au_oc_status`, `au_oc_user_name`, `au_oc_user_email`, `au_oc_action`, `created_at`, `updated_at`) VALUES
(1, 'Student', 0, 'Karthik H', 'snehapatil123@gmail.com', 'add', '2020-04-19 05:50:55', '2020-04-19 05:50:55'),
(2, 'Working', 0, 'Karthik H', 'snehapatil123@gmail.com', 'add', '2020-04-19 05:51:12', '2020-04-19 05:51:12'),
(3, 'Working', 0, 'Karthik H', 'snehapatil123@gmail.com', 'edit', '2020-04-20 03:05:12', '2020-04-20 03:05:12');

-- --------------------------------------------------------

--
-- Table structure for table `audit_ordercopy`
--

CREATE TABLE `audit_ordercopy` (
  `au_oc_id` int(10) NOT NULL,
  `au_oc_quotation_no` varchar(50) NOT NULL,
  `au_oc_order_no` varchar(100) DEFAULT NULL,
  `au_oc_dated` varchar(100) DEFAULT NULL,
  `au_oc_date` date DEFAULT NULL,
  `au_oc_customer_name` varchar(100) DEFAULT NULL,
  `au_oc_area` varchar(100) DEFAULT NULL,
  `au_oc_city` varchar(100) DEFAULT NULL,
  `au_oc_sub` varchar(100) DEFAULT NULL,
  `au_oc_body1` text DEFAULT NULL,
  `au_oc_body2` text DEFAULT NULL,
  `au_oc_user_name` varchar(100) DEFAULT NULL,
  `au_oc_user_email` varchar(100) DEFAULT NULL,
  `au_oc_action` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `audit_payment_master`
--

CREATE TABLE `audit_payment_master` (
  `au_pm_id` int(20) NOT NULL,
  `au_pm_payment` varchar(100) NOT NULL,
  `au_pm_status` int(5) NOT NULL DEFAULT 0,
  `au_pm_user_name` varchar(100) NOT NULL,
  `au_pm_user_email` varchar(100) NOT NULL,
  `au_pm_action` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `audit_payment_master`
--

INSERT INTO `audit_payment_master` (`au_pm_id`, `au_pm_payment`, `au_pm_status`, `au_pm_user_name`, `au_pm_user_email`, `au_pm_action`, `created_at`, `updated_at`) VALUES
(1, 'Google Pay', 0, 'Karthik H', 'snehapatil123@gmail.com', 'add', '2020-04-19 05:51:41', '2020-04-19 05:51:41'),
(2, 'Phone Pay', 0, 'Karthik H', 'snehapatil123@gmail.com', 'add', '2020-04-20 03:05:28', '2020-04-20 03:05:28'),
(3, 'Paytm', 0, 'Karthik H', 'snehapatil123@gmail.com', 'add', '2020-04-20 03:05:39', '2020-04-20 03:05:39'),
(4, 'Bank Transfer', 0, 'Karthik H', 'snehapatil123@gmail.com', 'add', '2020-04-20 03:05:59', '2020-04-20 03:05:59');

-- --------------------------------------------------------

--
-- Table structure for table `audit_payroll_add`
--

CREATE TABLE `audit_payroll_add` (
  `au_pa_id` int(20) NOT NULL,
  `au_pa_level` varchar(100) NOT NULL,
  `au_pa_basic_salary` float(10,2) NOT NULL,
  `au_pa_hra` float(10,2) NOT NULL,
  `au_pa_bonus` float(10,2) NOT NULL,
  `au_pa_other_allowances` float(10,2) NOT NULL,
  `au_pa_incentives` float(10,2) NOT NULL,
  `au_pa_pf` float(10,2) NOT NULL,
  `au_pa_loan` float(10,2) NOT NULL,
  `au_pa_tax` float(10,2) NOT NULL,
  `au_pa_insurance` float(10,2) NOT NULL,
  `au_pa_gross_salary` float(10,2) NOT NULL,
  `au_pa_action` varchar(50) NOT NULL DEFAULT '0',
  `au_pa_user_name` varchar(100) NOT NULL,
  `au_pa_user_email` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `audit_payroll_add`
--

INSERT INTO `audit_payroll_add` (`au_pa_id`, `au_pa_level`, `au_pa_basic_salary`, `au_pa_hra`, `au_pa_bonus`, `au_pa_other_allowances`, `au_pa_incentives`, `au_pa_pf`, `au_pa_loan`, `au_pa_tax`, `au_pa_insurance`, `au_pa_gross_salary`, `au_pa_action`, `au_pa_user_name`, `au_pa_user_email`, `created_at`, `updated_at`) VALUES
(1, 'First Level', 15000.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 15000.00, 'insert', 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 04:50:09', '2021-01-22 04:50:09'),
(2, 'Second Level', 10000.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 10000.00, 'insert', 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 04:50:25', '2021-01-22 04:50:25'),
(3, 'Third Level', 5000.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 5000.00, 'insert', 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 04:50:35', '2021-01-22 04:50:35');

-- --------------------------------------------------------

--
-- Table structure for table `audit_payroll_default`
--

CREATE TABLE `audit_payroll_default` (
  `au_pd_id` int(20) NOT NULL,
  `au_pd_em_id` varchar(50) DEFAULT NULL,
  `au_pd_name` varchar(255) DEFAULT NULL,
  `au_pd_email_id` varchar(200) DEFAULT NULL,
  `au_pd_designation` varchar(255) DEFAULT NULL,
  `au_pd_basic_salary` text DEFAULT NULL,
  `au_pd_hra` text DEFAULT NULL,
  `au_pd_bonus` text DEFAULT NULL,
  `au_pd_other_allowance` text DEFAULT NULL,
  `au_pd_incentives` text DEFAULT NULL,
  `au_pd_pf` text DEFAULT NULL,
  `au_pd_loan` text DEFAULT NULL,
  `au_pd_tax` text DEFAULT NULL,
  `au_pd_insurance` text DEFAULT NULL,
  `au_pd_gross_salary` text DEFAULT NULL,
  `au_pd_action` varchar(50) DEFAULT '0',
  `au_pd_user_name` varchar(100) DEFAULT NULL,
  `au_pd_user_email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `audit_payroll_default`
--

INSERT INTO `audit_payroll_default` (`au_pd_id`, `au_pd_em_id`, `au_pd_name`, `au_pd_email_id`, `au_pd_designation`, `au_pd_basic_salary`, `au_pd_hra`, `au_pd_bonus`, `au_pd_other_allowance`, `au_pd_incentives`, `au_pd_pf`, `au_pd_loan`, `au_pd_tax`, `au_pd_insurance`, `au_pd_gross_salary`, `au_pd_action`, `au_pd_user_name`, `au_pd_user_email`, `created_at`, `updated_at`) VALUES
(1, 'EM-1', 'Sunita patil', 'sunita.patil@infysky.com', 'software engineer', '15000', '0', '0', '0', '0', '0', '0', '0', '0', '15000', 'insert', 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 04:52:34', '2021-01-22 04:52:34'),
(2, 'EM-2', 'Sneha Patil', 'sneha.patil@infysky.com', 'software engineer', '15000', '0', '0', '0', '0', '0', '0', '0', '0', '15000', 'insert', 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 05:38:00', '2021-01-22 05:38:00'),
(3, 'EM-3', 'Trupti Hongekar', 'trupti.hongekar@infysky.com', 'software engineer', '15000', '0', '0', '0', '0', '0', '0', '0', '0', '15000', 'insert', 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 05:41:03', '2021-01-22 05:41:03'),
(4, 'EM-4', 'Preeti Singh', 'preeti.kumari@infysky.com', 'software engineer', '15000', '0', '0', '0', '0', '0', '0', '0', '0', '15000', 'insert', 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 05:43:05', '2021-01-22 05:43:05'),
(5, 'EM-5', 'Priyanka Patil', 'priyanka.patil@infysky.com', 'software engineer', '15000', '0', '0', '0', '0', '0', '0', '0', '0', '15000', 'insert', 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 05:45:12', '2021-01-22 05:45:12'),
(6, 'EM-6', 'Akshata Tallur', 'akshata.tallur@infysky.com', 'software engineer', '15000', '0', '0', '0', '0', '0', '0', '0', '0', '15000', 'insert', 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 05:48:25', '2021-01-22 05:48:25'),
(7, 'EM-7', 'Ravi Maled', 'ravi.maled@infysky.com', 'Marketing Manager', '15000', '0', '0', '0', '0', '0', '0', '0', '0', '15000', 'insert', 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 05:50:54', '2021-01-22 05:50:54'),
(8, 'EM-1', 'Nikita Arukar', 'nikita@gmail.com', 'Senior Professor', '15000', '0', '0', '0', '0', '0', '0', '0', '0', '15000', 'insert', 'HR', 'hr@gmail.com', '2022-07-03 12:22:14', '2022-07-03 12:22:14'),
(9, 'EM-1', 'Sunita patil', 'sunita.patil@infysky.com', 'software engineer', '15000', '0', '0', '0', '0', '0', '0', '0', '0', '15000', 'delete', 'HR', 'hr@gmail.com', '2022-07-03 12:24:40', '2022-07-03 12:24:40'),
(10, 'EM-2', 'Sneha Patil', 'sneha.patil@infysky.com', 'software engineer', '15000', '0', '0', '0', '0', '0', '0', '0', '0', '15000', 'delete', 'HR', 'hr@gmail.com', '2022-07-03 12:24:46', '2022-07-03 12:24:46'),
(11, 'EM-3', 'Trupti Hongekar', 'trupti.hongekar@infysky.com', 'software engineer', '15000', '0', '0', '0', '0', '0', '0', '0', '0', '15000', 'delete', 'HR', 'hr@gmail.com', '2022-07-03 12:24:51', '2022-07-03 12:24:51'),
(12, 'EM-4', 'Preeti Singh', 'preeti.kumari@infysky.com', 'software engineer', '15000', '0', '0', '0', '0', '0', '0', '0', '0', '15000', 'delete', 'HR', 'hr@gmail.com', '2022-07-03 12:24:56', '2022-07-03 12:24:56'),
(13, 'EM-5', 'Priyanka Patil', 'priyanka.patil@infysky.com', 'software engineer', '15000', '0', '0', '0', '0', '0', '0', '0', '0', '15000', 'delete', 'HR', 'hr@gmail.com', '2022-07-03 12:25:05', '2022-07-03 12:25:05'),
(14, 'EM-6', 'Akshata Tallur', 'akshata.tallur@infysky.com', 'software engineer', '15000', '0', '0', '0', '0', '0', '0', '0', '0', '15000', 'delete', 'HR', 'hr@gmail.com', '2022-07-03 12:25:28', '2022-07-03 12:25:28'),
(15, 'EM-7', 'Ravi Maled', 'ravi.maled@infysky.com', 'Marketing Manager', '15000', '0', '0', '0', '0', '0', '0', '0', '0', '15000', 'delete', 'HR', 'hr@gmail.com', '2022-07-03 12:25:33', '2022-07-03 12:25:33');

-- --------------------------------------------------------

--
-- Table structure for table `audit_payroll_master`
--

CREATE TABLE `audit_payroll_master` (
  `au_pm_id` int(20) NOT NULL,
  `au_pm_date` date NOT NULL,
  `au_pm_em_id` varchar(100) DEFAULT NULL,
  `au_pm_name` varchar(255) NOT NULL,
  `au_pm_email_id` varchar(255) NOT NULL,
  `au_pm_designation` varchar(255) NOT NULL,
  `au_pm_basic_salary` float(10,2) NOT NULL,
  `au_pm_hra` float(10,2) NOT NULL,
  `au_pm_bonus` float(10,2) NOT NULL,
  `au_pm_other_allowance` float(10,2) NOT NULL,
  `au_pm_incentives` float(10,2) NOT NULL,
  `au_pm_pf` float(10,2) NOT NULL,
  `au_pm_loan` float(10,2) NOT NULL,
  `au_pm_tax` float(10,2) NOT NULL,
  `au_pm_insurance` float(10,2) NOT NULL,
  `au_pm_gross_salary` float(10,2) NOT NULL,
  `au_pm_action` varchar(50) NOT NULL,
  `au_pm_user_name` varchar(100) NOT NULL,
  `au_pm_user_email` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `audit_payroll_master`
--

INSERT INTO `audit_payroll_master` (`au_pm_id`, `au_pm_date`, `au_pm_em_id`, `au_pm_name`, `au_pm_email_id`, `au_pm_designation`, `au_pm_basic_salary`, `au_pm_hra`, `au_pm_bonus`, `au_pm_other_allowance`, `au_pm_incentives`, `au_pm_pf`, `au_pm_loan`, `au_pm_tax`, `au_pm_insurance`, `au_pm_gross_salary`, `au_pm_action`, `au_pm_user_name`, `au_pm_user_email`, `created_at`, `updated_at`) VALUES
(1, '2021-01-22', 'EM-1', 'Sunita patil', 'sunita.patil@infysky.com', 'software engineer', 15000.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 15000.00, 'insert', 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 04:52:34', '2021-01-22 04:52:34'),
(2, '2021-01-22', 'EM-2', 'Sneha Patil', 'sneha.patil@infysky.com', 'software engineer', 15000.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 15000.00, 'insert', 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 05:38:00', '2021-01-22 05:38:00'),
(3, '2021-01-22', 'EM-3', 'Trupti Hongekar', 'trupti.hongekar@infysky.com', 'software engineer', 15000.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 15000.00, 'insert', 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 05:41:03', '2021-01-22 05:41:03'),
(4, '2021-01-22', 'EM-4', 'Preeti Singh', 'preeti.kumari@infysky.com', 'software engineer', 15000.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 15000.00, 'insert', 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 05:43:05', '2021-01-22 05:43:05'),
(5, '2021-01-22', 'EM-5', 'Priyanka Patil', 'priyanka.patil@infysky.com', 'software engineer', 15000.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 15000.00, 'insert', 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 05:45:12', '2021-01-22 05:45:12'),
(6, '2021-01-22', 'EM-6', 'Akshata Tallur', 'akshata.tallur@infysky.com', 'software engineer', 15000.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 15000.00, 'insert', 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 05:48:25', '2021-01-22 05:48:25'),
(7, '2021-01-22', 'EM-7', 'Ravi Maled', 'ravi.maled@infysky.com', 'Marketing Manager', 15000.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 15000.00, 'insert', 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 05:50:54', '2021-01-22 05:50:54'),
(8, '2022-07-03', 'EM-1', 'Nikita Arukar', 'nikita@gmail.com', 'Senior Professor', 15000.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 15000.00, 'insert', 'HR', 'hr@gmail.com', '2022-07-03 12:22:14', '2022-07-03 12:22:14');

-- --------------------------------------------------------

--
-- Table structure for table `audit_product_master`
--

CREATE TABLE `audit_product_master` (
  `au_pd_id` int(20) NOT NULL,
  `au_pd_product_name` text NOT NULL,
  `au_pd_hsn_sac` text DEFAULT NULL,
  `au_pd_qty` int(20) NOT NULL DEFAULT 0,
  `au_pd_sqft_sqmt` text DEFAULT NULL,
  `au_pd_rate` float(10,2) DEFAULT NULL,
  `au_pd_company_id` int(10) NOT NULL,
  `au_pd_action` varchar(50) DEFAULT '0',
  `au_pd_user_name` varchar(100) DEFAULT NULL,
  `au_pd_user_email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `audit_product_master`
--

INSERT INTO `audit_product_master` (`au_pd_id`, `au_pd_product_name`, `au_pd_hsn_sac`, `au_pd_qty`, `au_pd_sqft_sqmt`, `au_pd_rate`, `au_pd_company_id`, `au_pd_action`, `au_pd_user_name`, `au_pd_user_email`, `created_at`, `updated_at`) VALUES
(1, 'Product Name', '12345', 0, '10', NULL, 0, 'insert', 'Karthik', 'k@gmail.com', '2020-09-04 10:19:08', '2020-09-04 10:19:08'),
(2, 'Product Name', '12345', 10, '10', NULL, 0, 'adding qty', 'Karthik', 'k@gmail.com', '2020-09-04 10:19:17', '2020-09-04 10:19:17'),
(3, 'Product Name', '12345', 0, '10', NULL, 0, 'removing qty', 'Karthik', 'k@gmail.com', '2020-09-04 10:19:22', '2020-09-04 10:19:22'),
(4, 'Product Name', NULL, 10, NULL, NULL, 0, 'update qty', 'Karthik', 'k@gmail.com', '2020-09-04 10:19:28', '2020-09-04 10:19:28'),
(5, 'Product Name1', '12345', 0, '10', NULL, 0, 'insert', 'Karthik', 'k@gmail.com', '2020-09-04 10:54:04', '2020-09-04 10:54:04'),
(6, 'Product Name', '12345', 100, '10', NULL, 0, 'adding qty', 'Karthik', 'k@gmail.com', '2020-09-04 10:54:11', '2020-09-04 10:54:11'),
(7, 'Product Name1', '12345', 10, '10', NULL, 0, 'adding qty', 'Karthik', 'k@gmail.com', '2020-09-04 10:54:16', '2020-09-04 10:54:16');

-- --------------------------------------------------------

--
-- Table structure for table `audit_project_reg`
--

CREATE TABLE `audit_project_reg` (
  `au_pro_id` int(20) NOT NULL,
  `au_pro_reg_id` varchar(100) DEFAULT NULL,
  `au_pro_led_fullname` varchar(100) DEFAULT NULL,
  `au_pro_led_photo` varchar(100) DEFAULT NULL,
  `au_pro_led_email` varchar(100) DEFAULT NULL,
  `au_pro_led_mobile_no` varchar(100) DEFAULT NULL,
  `au_pro_asso_fullname1` varchar(100) DEFAULT NULL,
  `au_pro_asso_photo1` varchar(100) DEFAULT NULL,
  `au_pro_asso_email1` varchar(100) DEFAULT NULL,
  `au_pro_asso_mobile_no1` varchar(100) DEFAULT NULL,
  `au_pro_asso_fullname2` varchar(100) DEFAULT NULL,
  `au_pro_asso_photo2` varchar(100) DEFAULT NULL,
  `au_pro_asso_email2` varchar(100) DEFAULT NULL,
  `au_pro_asso_mobile_no2` varchar(100) DEFAULT NULL,
  `au_pro_asso_fullname3` varchar(100) NOT NULL,
  `au_pro_asso_photo3` varchar(100) NOT NULL,
  `au_pro_asso_email3` varchar(100) NOT NULL,
  `au_pro_asso_mobile_no3` varchar(100) NOT NULL,
  `au_pro_asso_fullname4` varchar(100) NOT NULL,
  `au_pro_asso_photo4` varchar(100) NOT NULL,
  `au_pro_asso_email4` varchar(100) NOT NULL,
  `au_pro_asso_mobile_no4` varchar(100) NOT NULL,
  `au_pro_stu_clg_name` varchar(100) DEFAULT NULL,
  `au_pro_stu_department_name` varchar(100) DEFAULT NULL,
  `au_pro_stud_sem` varchar(100) DEFAULT NULL,
  `au_pro_title` varchar(100) DEFAULT NULL,
  `au_pro_company_name` varchar(255) NOT NULL,
  `au_pro_gstin` varchar(100) DEFAULT NULL,
  `au_pro_email` varchar(100) DEFAULT NULL,
  `au_pro_contact` varchar(100) DEFAULT NULL,
  `au_pro_company_address` varchar(255) DEFAULT NULL,
  `au_pro_reg_date` date DEFAULT NULL,
  `au_pro_feedback_link` varchar(255) DEFAULT NULL,
  `au_pro_reg_status` int(5) NOT NULL,
  `au_pro_total_fees` float(10,2) DEFAULT NULL,
  `au_pro_fees_paid` varchar(100) DEFAULT NULL,
  `au_pro_fees_bal` varchar(100) DEFAULT NULL,
  `au_pro_status` int(5) DEFAULT 0,
  `au_pro_user_name` varchar(100) DEFAULT NULL,
  `au_pro_user_email` varchar(100) DEFAULT NULL,
  `au_pro_action` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `audit_project_reg`
--

INSERT INTO `audit_project_reg` (`au_pro_id`, `au_pro_reg_id`, `au_pro_led_fullname`, `au_pro_led_photo`, `au_pro_led_email`, `au_pro_led_mobile_no`, `au_pro_asso_fullname1`, `au_pro_asso_photo1`, `au_pro_asso_email1`, `au_pro_asso_mobile_no1`, `au_pro_asso_fullname2`, `au_pro_asso_photo2`, `au_pro_asso_email2`, `au_pro_asso_mobile_no2`, `au_pro_asso_fullname3`, `au_pro_asso_photo3`, `au_pro_asso_email3`, `au_pro_asso_mobile_no3`, `au_pro_asso_fullname4`, `au_pro_asso_photo4`, `au_pro_asso_email4`, `au_pro_asso_mobile_no4`, `au_pro_stu_clg_name`, `au_pro_stu_department_name`, `au_pro_stud_sem`, `au_pro_title`, `au_pro_company_name`, `au_pro_gstin`, `au_pro_email`, `au_pro_contact`, `au_pro_company_address`, `au_pro_reg_date`, `au_pro_feedback_link`, `au_pro_reg_status`, `au_pro_total_fees`, `au_pro_fees_paid`, `au_pro_fees_bal`, `au_pro_status`, `au_pro_user_name`, `au_pro_user_email`, `au_pro_action`, `created_at`, `updated_at`) VALUES
(1, 'INFPR01', 'Deepali Naik', 'http://localhost/registration/uploaded-images/project/student-photo/INFPR01.jpg', 'dp@gmail.com', '345678989', 'Deesha Rathod', 'http://localhost/registration/uploaded-images/project/asso-image/1-1.jpg', 'sp@gmail.com', '12345', '', '', '', '', '', '', '', '', '', '', '', '', 'Jyoti P.U College', 'physics', '1', 'civil register', '', '', '', '', '', '2020-04-01', NULL, 2, NULL, NULL, NULL, 0, 'Karthik H', 'snehapatil123@gmail.com', 'add', '2020-04-20 06:35:43', '2020-04-20 06:35:43'),
(2, 'INFPR02', 'Shiv Thakare', 'http://localhost/registration/uploaded-images/project/student-photo/INFPR02.jpg', 'rr23@gmail.com', '23456777', 'Radhika', 'http://localhost/registration/uploaded-images/project/asso-image/2-1.jpg', 'rss@gmail.com', '344567', '', '', '', '', '', '', '', '', '', '', '', '', 'Jyoti P.U College', 'physics', '6', 'smart shopping', '', '', '', '', '', '2020-04-11', NULL, 2, NULL, NULL, NULL, 0, 'Karthik H', 'snehapatil123@gmail.com', 'add', '2020-04-20 06:41:15', '2020-04-20 06:41:15'),
(3, 'INFPR03', 'vaibhav', 'http://localhost/registration/uploaded-images/project/student-photo/INFPR03.jpg', 'vaibhav@gmail.com', '5454364565', 'prathana', 'http://localhost/registration/uploaded-images/project/asso-image/3-1.jpg', 'prathana@gmail.com', '35345666', '', '', '', '', '', '', '', '', '', '', '', '', 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '1', 'IOT', '', '', '', '', '', '2020-04-06', NULL, 2, 1000.00, '100', '900', 0, 'Karthik H', 'snehapatil123@gmail.com', 'add', '2020-04-27 04:53:13', '2020-04-27 04:53:13'),
(4, 'INFPR03', 'vaibhav', 'http://localhost/registration/uploaded-images/project/student-photo/INFPR03.jpg', 'vaibhav@gmail.com', '5454364565', 'prathana', 'http://localhost/registration/uploaded-images/project/asso-image/3-1.jpg', 'prathana@gmail.com', '35345666', '', '', '', '', '', '', '', '', '', '', '', '', 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '1', 'IOT', '', '', '', '', '', '2020-04-06', NULL, 2, 1000.00, NULL, '800', 0, 'Karthik H', 'snehapatil123@gmail.com', 'edit', '2020-04-27 06:11:19', '2020-04-27 06:11:19'),
(5, 'INFPR03', 'vaibhav', 'http://localhost/registration/uploaded-images/project/student-photo/INFPR03.jpg', 'vaibhav@gmail.com', '5454364565', 'prathana', 'http://localhost/registration/uploaded-images/project/asso-image/3-1.jpg', 'prathana@gmail.com', '35345666', '', '', '', '', '', '', '', '', '', '', '', '', 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '1', 'IOT', '', '', '', '', '', '2020-04-06', NULL, 2, 1000.00, NULL, '900', 0, 'Karthik H', 'snehapatil123@gmail.com', 'edit', '2020-04-27 06:13:41', '2020-04-27 06:13:41'),
(6, 'INFPR03', 'vaibhav', 'http://localhost/registration/uploaded-images/project/student-photo/INFPR03.jpg', 'vaibhav@gmail.com', '5454364565', 'prathana', 'http://localhost/registration/uploaded-images/project/asso-image/3-1.jpg', 'prathana@gmail.com', '35345666', '', '', '', '', '', '', '', '', '', '', '', '', 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '1', 'IOT', '', '', '', '', '', '2020-04-06', NULL, 2, 1000.00, NULL, '800', 0, 'Karthik H', 'snehapatil123@gmail.com', 'edit', '2020-04-27 06:14:02', '2020-04-27 06:14:02'),
(7, 'INFPR04', 'xvdg', 'http://localhost/registration/uploaded-images/project/student-photo/INFPR04.jpg', 'dgfvr@gmail.com', '4534', 'es', 'http://localhost/registration/uploaded-images/project/asso-image/4-1.jpg', 'sdfs', 'w3534', '', '', '', '', '', '', '', '', '', '', '', '', 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '1', 'erw', '', '', '', '', '', '2020-04-07', NULL, 1, NULL, NULL, NULL, 0, 'Karthik H', 'snehapatil123@gmail.com', 'add', '2020-04-27 06:18:13', '2020-04-27 06:18:13'),
(8, 'INFPR04', 'xvdg', 'http://localhost/registration/uploaded-images/project/student-photo/INFPR04.jpg', 'dgfvr@gmail.com', '4534', 'es', 'http://localhost/registration/uploaded-images/project/asso-image/4-1.jpg', 'sdfs', 'w3534', '', '', '', '', '', '', '', '', '', '', '', '', 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '1', 'erw', '', '', '', '', '', '2020-04-07', NULL, 1, NULL, NULL, NULL, 0, 'Karthik H', 'snehapatil123@gmail.com', 'delete', '2020-04-27 06:18:34', '2020-04-27 06:18:34'),
(9, 'INFPR03', 'vaibhav', 'http://localhost/registration/uploaded-images/project/student-photo/INFPR03Update.png', 'vaibhav@gmail.com', '5454364565', '', 'http://localhost/registration/uploaded-images/project/asso-image/3-1.jpg', '', '', '', '', '', '', '', '', '', '', '', '', '', '', 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '1', 'IOT', '', '', '', '', '', '2020-04-06', NULL, 2, 1000.00, NULL, '800', 0, 'Karthik H', 'snehapatil123@gmail.com', 'edit', '2020-04-27 08:39:48', '2020-04-27 08:39:48'),
(10, 'INFPR05', 'sneha', 'http://localhost/registration/uploaded-images/project/student-photo/INFPR05.jpg', 'sneha@gmail.com', '3432434325', 'Karthik', 'http://localhost/registration/uploaded-images/project/asso-image/5-1.jpg', 'karthik@gmail.com', '5435353445', 'sunita', 'http://localhost/registration/uploaded-images/project/asso-image/5-2.jpg', 'sunita@gmail.com', '45654645654', '', '', '', '', '', '', '', '', 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '2', 'abc', '', '', '', '', '', '2020-04-20', NULL, 2, 100.00, '10', '90', 0, 'Karthik H', 'snehapatil123@gmail.com', 'add', '2020-04-28 01:17:47', '2020-04-28 01:17:47'),
(11, 'INFPR05', 'sneha', 'http://localhost/registration/uploaded-images/project/student-photo/INFPR05Update.jpg', 'sneha@gmail.com', '3432434325', 'Karthik', 'http://localhost/registration/uploaded-images/project/asso-image/5-1.jpg', 'karthik@gmail.com', '5435353445', 'sunita', 'http://localhost/registration/uploaded-images/project/asso-image/5-2.jpg', 'sunita@gmail.com', '45654645654', '', '', '', '', '', '', '', '', 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '2', 'abc', '', '', '', '', '', '2020-04-20', NULL, 2, 100.00, NULL, '90', 0, 'Karthik H', 'snehapatil123@gmail.com', 'edit', '2020-04-28 01:26:25', '2020-04-28 01:26:25'),
(12, 'INFPR05', 'sneha', 'http://localhost/registration/uploaded-images/project/student-photo/INFPR05Update.jpg', 'sneha@gmail.com', '3432434325', 'Karthik', 'http://localhost/registration/uploaded-images/project/asso-image/5-1.jpg', 'karthik@gmail.com', '5435353445', 'sunita', 'http://localhost/registration/uploaded-images/project/asso-image/5-2.jpg', 'sunita@gmail.com', '45654645654', '', '', '', '', '', '', '', '', 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '2', 'abc', '', '', '', '', '', '2020-04-20', NULL, 2, 100.00, NULL, '90', 0, 'Karthik H', 'snehapatil123@gmail.com', 'edit', '2020-04-28 01:38:12', '2020-04-28 01:38:12'),
(13, 'INFPR05', 'sneha', 'http://localhost/registration/uploaded-images/project/student-photo/INFPR05Update.jpg', 'sneha@gmail.com', '3432434325', 'Karthik', 'http://localhost/registration/uploaded-images/project/asso-image/5-1.jpg', 'karthik@gmail.com', '5435353445', 'sunita', 'http://localhost/registration/uploaded-images/project/asso-image/5-2.jpg', 'sunita@gmail.com', '45654645654', '', '', '', '', '', '', '', '', 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '2', 'abc', '', '', '', '', '', '2020-04-20', NULL, 2, 100.00, NULL, '90', 0, 'Karthik H', 'snehapatil123@gmail.com', 'edit', '2020-04-28 01:38:52', '2020-04-28 01:38:52'),
(14, 'INFPR06', 'karthik', 'http://localhost/registration/uploaded-images/project/student-photo/INFPR06.jpg', 'karthik@gmail.com', '2344444444', 'sunita', 'http://localhost/registration/uploaded-images/project/asso-image/6-1.jpg', 'sunita@gmail.com', '2423423433', '', '', '', '', '', '', '', '', '', '', '', '', 'Maratha Mandal Palytechnic, Belgaum', 'physics', '2', 'abc', '', '', '', '', '', '2020-04-28', NULL, 2, 100.00, '10', '90', 0, 'Karthik H', 'snehapatil123@gmail.com', 'add', '2020-04-28 01:44:51', '2020-04-28 01:44:51'),
(15, 'INFPR06', 'karthik', 'http://localhost/registration/uploaded-images/project/student-photo/INFPR06.jpg', 'karthik@gmail.com', '2344444444', 'sunita', 'http://localhost/registration/uploaded-images/project/asso-image/6-1.jpg', 'sunita@gmail.com', '2423423433', '', '', '', '', '', '', '', '', '', '', '', '', 'Maratha Mandal Palytechnic, Belgaum', 'physics', '2', 'abc', '', '', '', '', '', '2020-04-28', NULL, 2, 100.00, NULL, '90', 0, 'Karthik H', 'snehapatil123@gmail.com', 'edit', '2020-04-28 01:44:59', '2020-04-28 01:44:59'),
(16, 'INFPR06', 'karthik', 'http://localhost/registration/uploaded-images/project/student-photo/INFPR06.jpg', 'karthik@gmail.com', '2344444444', 'sunita', 'http://localhost/registration/uploaded-images/project/asso-image/6-1.jpg', 'sunita@gmail.com', '2423423433', '', '', '', '', '', '', '', '', '', '', '', '', 'Maratha Mandal Palytechnic, Belgaum', 'physics', '2', 'abc', 'Infysky', '29abced1234f1z2', 'infysky@gmail.com', '3254353', 'sadashiv nagar, Belagavi, Karnataka', '2020-04-28', NULL, 2, 100.00, NULL, '70', 0, 'Karthik H', 'snehapatil123@gmail.com', 'edit', '2020-05-05 01:35:21', '2020-05-05 01:35:21'),
(17, 'INFPR06', 'karthik', 'http://localhost/registration/uploaded-images/project/student-photo/INFPR06.jpg', 'karthik@gmail.com', '2344444444', 'sunita', 'http://localhost/registration/uploaded-images/project/asso-image/6-1.jpg', 'sunita@gmail.com', '2423423433', '', '', '', '', '', '', '', '', '', '', '', '', 'Maratha Mandal Palytechnic, Belgaum', 'physics', '2', 'abc', 'Infysky', '29abced1234f1z2', 'infysky@gmail.com', '3254353', 'sadashiv nagar, Belagavi, Karnataka', '2020-04-28', NULL, 2, 100.00, NULL, '70', 0, 'Karthik H', 'snehapatil123@gmail.com', 'edit', '2020-05-05 01:37:56', '2020-05-05 01:37:56'),
(18, 'INFPR06', 'karthik', 'http://localhost/registration/uploaded-images/project/student-photo/INFPR06.jpg', 'karthik@gmail.com', '2344444444', 'sunita', 'http://localhost/registration/uploaded-images/project/asso-image/6-1.jpg', 'sunita@gmail.com', '2423423433', '', '', '', '', '', '', '', '', '', '', '', '', 'Maratha Mandal Palytechnic, Belgaum', 'physics', '2', 'abc', 'Infysky', '29abced1234f1z2', 'infysky@gmail.com', '3254353', 'sadashiv nagar, Belagavi, Karnataka', '2020-04-28', NULL, 2, 100.00, NULL, '70', 0, 'Karthik H', 'snehapatil123@gmail.com', 'edit', '2020-05-06 04:14:29', '2020-05-06 04:14:29'),
(19, 'INFPR07', 'sdfc', 'http://localhost/registration/uploaded-images/project/student-photo/INFPR07.jpg', 'dsv@gmail.com', '3243243432', 'dsv', 'http://localhost/registration/uploaded-images/project/asso-image/7-1.jpg', 'dc@gmail.com', '34234234324', '', '', '', '', '', '', '', '', '', '', '', '', 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '2', 'dvsdv', 'Infysky', '29abced1234f1z2', 'infysky@gmail.com', '3254353', 'sadashiv nagar, Belagavi, Karnataka', '2020-05-07', NULL, 2, 1000.00, NULL, NULL, 0, 'Karthik H', 'snehapatil123@gmail.com', 'add', '2020-05-07 06:42:22', '2020-05-07 06:42:22'),
(20, 'INFPR07', 'sdfc', 'http://localhost/registration/uploaded-images/project/student-photo/INFPR07.jpg', 'dsv@gmail.com', '3243243432', 'dsv', 'http://localhost/registration/uploaded-images/project/asso-image/7-1.jpg', 'dc@gmail.com', '34234234324', '', '', '', '', '', '', '', '', '', '', '', '', 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '2', 'dvsdv', 'Infysky', '29abced1234f1z2', 'infysky@gmail.com', '3254353', 'sadashiv nagar, Belagavi, Karnataka', '2020-05-07', NULL, 2, 1000.00, NULL, NULL, 0, 'Karthik H', 'snehapatil123@gmail.com', 'edit', '2020-05-07 06:48:44', '2020-05-07 06:48:44'),
(21, 'INFPR07', 'sdfc', 'http://localhost/registration/uploaded-images/project/student-photo/INFPR07Update.png', 'dsv@gmail.com', '3243243432', 'dsv', 'http://localhost/registration/uploaded-images/project/asso-image/7-1.jpg', 'dc@gmail.com', '34234234324', '', '', '', '', '', '', '', '', '', '', '', '', 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '2', 'dvsdv', 'Infysky', '29abced1234f1z2', 'infysky@gmail.com', '3254353', 'sadashiv nagar, Belagavi, Karnataka', '2020-05-07', NULL, 2, 1000.00, NULL, NULL, 0, 'regEmployee', 'reg@gmail.com', 'edit', '2020-09-07 11:29:09', '2020-09-07 11:29:09'),
(22, 'INFPR07', 'sdfc', '../infysky_modules/uploaded-images/project/student-photo/INFPR07Update.png', 'dsv@gmail.com', '3243243432', 'dsv', '../infysky_modules/uploaded-images/project/asso-image/7-1.jpg', 'dc@gmail.com', '34234234324', '', '', '', '', '', '', '', '', '', '', '', '', 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '2', 'dvsdv', 'Infysky', '29abced1234f1z2', 'infysky@gmail.com', '3254353', 'sadashiv nagar, Belagavi, Karnataka', '2020-05-07', NULL, 2, 1000.00, NULL, NULL, 0, 'regEmployee', 'reg@gmail.com', 'edit', '2020-09-07 11:33:34', '2020-09-07 11:33:34'),
(23, 'INFPR09', 'Sneha Patil', '../infysky_modules/uploaded-images/project/student-photo/INFPR09.jpg', 'sneha.patil@infysky.com', '9986520615', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '5', 'Apllication', 'Infysky', NULL, NULL, NULL, NULL, '2021-01-23', '../infysky_modules/feedback_login?regtype=3&reg=Apllication', 2, 2000.00, '1000', '1000', 0, 'Vilas Patil', 'vilas.patil@infysky.com', 'add', '2021-01-23 08:16:50', '2021-01-23 08:16:50');

-- --------------------------------------------------------

--
-- Table structure for table `audit_purchase_data`
--

CREATE TABLE `audit_purchase_data` (
  `au_pd_id` int(20) NOT NULL,
  `au_pd_date` date NOT NULL,
  `au_pd_supplier` text NOT NULL,
  `au_pd_gstin` text DEFAULT NULL,
  `au_pd_invoice_no` text NOT NULL,
  `au_pd_0a` float(10,2) DEFAULT NULL,
  `au_pd_0b` float(10,2) DEFAULT NULL,
  `au_pd_0c` float(10,2) DEFAULT NULL,
  `au_pd_0d` float(10,2) DEFAULT NULL,
  `au_pd_0e` float(10,2) DEFAULT NULL,
  `au_pd_5a` float(10,2) DEFAULT NULL,
  `au_pd_5b` float(10,2) DEFAULT NULL,
  `au_pd_5c` float(10,2) DEFAULT NULL,
  `au_pd_5d` float(10,2) DEFAULT 0.00,
  `au_pd_5e` float(10,2) DEFAULT NULL,
  `au_pd_12a` float(10,2) DEFAULT NULL,
  `au_pd_12b` float(10,2) DEFAULT NULL,
  `au_pd_12c` float(10,2) DEFAULT NULL,
  `au_pd_12d` float(10,2) DEFAULT 0.00,
  `au_pd_12e` float(10,2) DEFAULT NULL,
  `au_pd_18a` float(10,2) DEFAULT NULL,
  `au_pd_18b` float(10,2) DEFAULT NULL,
  `au_pd_18c` float(10,2) DEFAULT NULL,
  `au_pd_18d` float(10,2) DEFAULT 0.00,
  `au_pd_18e` float(10,2) DEFAULT NULL,
  `au_pd_28a` float(10,2) DEFAULT NULL,
  `au_pd_28b` float(10,2) DEFAULT NULL,
  `au_pd_28c` float(10,2) DEFAULT NULL,
  `au_pd_28d` float(10,2) DEFAULT 0.00,
  `au_pd_28e` float(10,2) DEFAULT NULL,
  `au_pd_total` float(10,2) DEFAULT NULL,
  `au_pd_cgst` float(10,2) DEFAULT NULL,
  `au_pd_sgst` float(10,2) DEFAULT NULL,
  `au_pd_igst` float(10,2) DEFAULT NULL,
  `au_pd_grand_total` float(10,2) NOT NULL,
  `au_pd_round` float(10,2) DEFAULT NULL,
  `au_pd_pay_amount` float(10,2) NOT NULL DEFAULT 0.00,
  `au_pd_action` varchar(50) DEFAULT '0',
  `au_pd_company_id` int(10) NOT NULL,
  `au_pd_user_name` varchar(100) DEFAULT NULL,
  `au_pd_user_email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `audit_purchase_data`
--

INSERT INTO `audit_purchase_data` (`au_pd_id`, `au_pd_date`, `au_pd_supplier`, `au_pd_gstin`, `au_pd_invoice_no`, `au_pd_0a`, `au_pd_0b`, `au_pd_0c`, `au_pd_0d`, `au_pd_0e`, `au_pd_5a`, `au_pd_5b`, `au_pd_5c`, `au_pd_5d`, `au_pd_5e`, `au_pd_12a`, `au_pd_12b`, `au_pd_12c`, `au_pd_12d`, `au_pd_12e`, `au_pd_18a`, `au_pd_18b`, `au_pd_18c`, `au_pd_18d`, `au_pd_18e`, `au_pd_28a`, `au_pd_28b`, `au_pd_28c`, `au_pd_28d`, `au_pd_28e`, `au_pd_total`, `au_pd_cgst`, `au_pd_sgst`, `au_pd_igst`, `au_pd_grand_total`, `au_pd_round`, `au_pd_pay_amount`, `au_pd_action`, `au_pd_company_id`, `au_pd_user_name`, `au_pd_user_email`, `created_at`, `updated_at`) VALUES
(1, '2020-09-04', 'Karthik Hanasi', '29UYT345FDREDDD', '001', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 200.00, 12.00, 12.00, 0.00, 224.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 200.00, 12.00, 12.00, 0.00, 224.00, 0.00, 0.00, '0', 0, 'Karthik', 'k@gmail.com', '2020-09-04 11:22:20', '2020-09-04 11:22:20'),
(2, '2020-09-04', 'Karthik Hanasi', '29UYT345FDREDDD', '001', 0.00, 0.00, 0.00, 0.00, 0.00, 100.00, 2.50, 2.50, 0.00, 105.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 100.00, 2.50, 2.50, 0.00, 105.00, 0.00, 0.00, '0', 0, 'Karthik', 'k@gmail.com', '2020-09-04 11:25:18', '2020-09-04 11:25:18'),
(3, '2020-09-04', 'Karthik Hanasi', '29UYT345FDREDDD', '201', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 200.00, 18.00, 18.00, 0.00, 236.00, 0.00, 0.00, 0.00, 0.00, 0.00, 200.00, 18.00, 18.00, 0.00, 236.00, 0.00, 2.00, '0', 0, 'Karthik', 'k@gmail.com', '2020-09-04 11:49:42', '2020-09-04 11:49:42');

-- --------------------------------------------------------

--
-- Table structure for table `audit_question_master`
--

CREATE TABLE `audit_question_master` (
  `au_qm_id` int(10) NOT NULL,
  `au_qm_question` varchar(255) DEFAULT NULL,
  `au_qm_option1` varchar(100) DEFAULT NULL,
  `au_qm_option2` varchar(100) DEFAULT NULL,
  `au_qm_option3` varchar(100) DEFAULT NULL,
  `au_qm_option4` varchar(100) DEFAULT NULL,
  `au_qm_option5` varchar(100) DEFAULT NULL,
  `au_qm_chkbox_option` int(10) DEFAULT NULL,
  `au_qm_comment` varchar(255) DEFAULT NULL,
  `au_qm_chkbox_comment` varchar(100) DEFAULT NULL,
  `au_qm_status` int(10) DEFAULT NULL,
  `au_qm_user_name` varchar(100) DEFAULT NULL,
  `au_qm_user_email` varchar(100) DEFAULT NULL,
  `au_qm_action` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `audit_question_master`
--

INSERT INTO `audit_question_master` (`au_qm_id`, `au_qm_question`, `au_qm_option1`, `au_qm_option2`, `au_qm_option3`, `au_qm_option4`, `au_qm_option5`, `au_qm_chkbox_option`, `au_qm_comment`, `au_qm_chkbox_comment`, `au_qm_status`, `au_qm_user_name`, `au_qm_user_email`, `au_qm_action`, `created_at`, `updated_at`) VALUES
(1, 'How are you?', 'Good', 'Bad', 'Satisfactory', 'Not worth', 'Poor', NULL, NULL, NULL, NULL, 'Karthik H', 'snehapatil123@gmail.com', 'add', '2020-05-12 04:50:36', '2020-05-12 04:50:36'),
(2, 'adf', 'df', 'sf', 'dsf', 'd', 'd', NULL, NULL, NULL, NULL, 'Karthik H', 'snehapatil123@gmail.com', 'add', '2020-05-12 04:55:43', '2020-05-12 04:55:43'),
(3, 'dc', 'ds', 'dsf', 'dsf', 'dsf', 'dsf', 0, NULL, NULL, NULL, 'Karthik H', 'snehapatil123@gmail.com', 'add', '2020-05-12 05:02:56', '2020-05-12 05:02:56'),
(4, 'das', 'dsf', 'sdf', 'dsf', 'dfs', 'dsf', 0, NULL, NULL, NULL, 'Karthik H', 'snehapatil123@gmail.com', 'add', '2020-05-12 05:03:57', '2020-05-12 05:03:57'),
(5, 'gh', 'g', 'gf', 'df', 'reg', 'dfg', 1, NULL, NULL, NULL, 'Karthik H', 'snehapatil123@gmail.com', 'add', '2020-05-12 05:17:04', '2020-05-12 05:17:04'),
(6, 'frew', 'wer', 'wr', 'wr', 'wer', 'wer', 1, NULL, '1', NULL, 'Karthik H', 'snehapatil123@gmail.com', 'add', '2020-05-12 05:19:24', '2020-05-12 05:19:24'),
(7, 'frew1', 'wer1', 'wr1', 'wr1', 'wer1', 'wer1', 1, NULL, '1', NULL, 'Karthik H', 'snehapatil123@gmail.com', 'edit', '2020-05-12 05:57:09', '2020-05-12 05:57:09'),
(8, 'frew1', 'wer1', 'wr1', 'wr1', 'wer1', 'wer1', 1, NULL, '1', NULL, 'Karthik H', 'snehapatil123@gmail.com', 'delete', '2020-05-12 05:57:17', '2020-05-12 05:57:17'),
(9, 'das', 'dsf', 'sdf', 'dsf', 'dfs', 'dsf', 1, NULL, '1', NULL, 'Karthik H', 'snehapatil123@gmail.com', 'edit', '2020-05-12 06:09:50', '2020-05-12 06:09:50');

-- --------------------------------------------------------

--
-- Table structure for table `audit_quotation`
--

CREATE TABLE `audit_quotation` (
  `au_qt_id` int(10) NOT NULL,
  `au_qt_cus_name` varchar(100) DEFAULT NULL,
  `au_qt_area` varchar(100) DEFAULT NULL,
  `au_qt_city` varchar(100) DEFAULT NULL,
  `au_qt_quotation_no` varchar(100) DEFAULT NULL,
  `au_qt_date` date DEFAULT NULL,
  `au_qt_subject` text DEFAULT NULL,
  `au_qt_elevator_no` varchar(100) DEFAULT NULL,
  `au_qt_no_of_units` varchar(100) DEFAULT NULL,
  `au_qt_clear_shift_dimension` varchar(100) DEFAULT NULL,
  `au_qt_pit_depth` varchar(100) DEFAULT NULL,
  `au_qt_min_floor_height` varchar(100) DEFAULT NULL,
  `au_qt_overhead_height` varchar(100) DEFAULT NULL,
  `au_qt_lintel_height` varchar(100) DEFAULT NULL,
  `au_qt_lockable_storage_room` varchar(100) DEFAULT NULL,
  `au_qt_still_area_under_roof` varchar(100) DEFAULT NULL,
  `au_qt_rated_load` varchar(100) DEFAULT NULL,
  `au_qt_no_of_passengers` varchar(100) DEFAULT NULL,
  `au_qt_no_of_stop` varchar(100) DEFAULT NULL,
  `au_qt_speed_of_travel` varchar(100) DEFAULT NULL,
  `au_qt_drive_system` varchar(100) DEFAULT NULL,
  `au_qt_control` varchar(100) DEFAULT NULL,
  `au_qt_control_operation` varchar(100) DEFAULT NULL,
  `au_qt_indicators` varchar(100) DEFAULT NULL,
  `au_qt_position_of_opening` varchar(100) DEFAULT NULL,
  `au_qt_clear_car_size` varchar(100) DEFAULT NULL,
  `au_qt_car_cabin_finishing` varchar(100) DEFAULT NULL,
  `au_qt_car_cabin_door` varchar(100) DEFAULT NULL,
  `au_qt_landing_door` varchar(100) DEFAULT NULL,
  `au_qt_clear_opening` varchar(100) DEFAULT NULL,
  `au_qt_car_cabin_flooring` varchar(100) DEFAULT NULL,
  `au_qt_entrance_door_frame` varchar(100) DEFAULT NULL,
  `au_qt_safety_system` varchar(100) DEFAULT NULL,
  `au_qt_major_guide_rails` varchar(100) DEFAULT NULL,
  `au_qt_minor_guide_rails` varchar(100) DEFAULT NULL,
  `au_qt_power_requirement` varchar(100) DEFAULT NULL,
  `au_qt_conformity` varchar(100) DEFAULT NULL,
  `au_qt_list_of_items` varchar(100) DEFAULT NULL,
  `au_qt_product_line` varchar(100) DEFAULT NULL,
  `au_qt_passenger` varchar(100) DEFAULT NULL,
  `au_qt_stops` varchar(50) DEFAULT NULL,
  `au_qt_qty` varchar(100) DEFAULT NULL,
  `au_qt_price_validity` varchar(100) DEFAULT NULL,
  `au_qt_handover_validity` varchar(100) DEFAULT NULL,
  `au_qt_basic_value` varchar(100) DEFAULT NULL,
  `au_qt_gst` varchar(100) DEFAULT NULL,
  `au_qt_total_price` varchar(100) DEFAULT NULL,
  `au_qt_user_name` varchar(100) DEFAULT NULL,
  `au_qt_user_email` varchar(100) DEFAULT NULL,
  `au_qt_action` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `audit_quotation_data`
--

CREATE TABLE `audit_quotation_data` (
  `au_qd_id` int(20) NOT NULL,
  `au_qd_sale_no` varchar(50) DEFAULT NULL,
  `au_qd_date` date NOT NULL,
  `au_qd_cus_name` text DEFAULT NULL,
  `au_qd_gstin` text DEFAULT NULL,
  `au_qd_mobile_no` text DEFAULT NULL,
  `au_qd_address` text DEFAULT NULL,
  `au_qd_transport_name` text DEFAULT NULL,
  `au_qd_transport_vehicle_no` text DEFAULT NULL,
  `au_qd_delivery_address` varchar(255) DEFAULT NULL,
  `au_qd_cgst` float(10,2) DEFAULT NULL,
  `au_qd_sgst` float(10,2) DEFAULT NULL,
  `au_qd_igst` float(10,2) DEFAULT NULL,
  `au_qd_sub_total` float(10,2) DEFAULT NULL,
  `au_qd_grand_total` float(10,2) DEFAULT NULL,
  `au_qd_round_off` float(10,2) DEFAULT NULL,
  `au_qd_paid_amount` float(10,2) DEFAULT NULL,
  `au_qd_previous_balance` text DEFAULT NULL,
  `au_qd_company_id` int(10) DEFAULT NULL,
  `au_qd_action` varchar(100) DEFAULT '0',
  `au_qd_user_name` varchar(100) DEFAULT NULL,
  `au_qd_user_email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `audit_quotation_data`
--

INSERT INTO `audit_quotation_data` (`au_qd_id`, `au_qd_sale_no`, `au_qd_date`, `au_qd_cus_name`, `au_qd_gstin`, `au_qd_mobile_no`, `au_qd_address`, `au_qd_transport_name`, `au_qd_transport_vehicle_no`, `au_qd_delivery_address`, `au_qd_cgst`, `au_qd_sgst`, `au_qd_igst`, `au_qd_sub_total`, `au_qd_grand_total`, `au_qd_round_off`, `au_qd_paid_amount`, `au_qd_previous_balance`, `au_qd_company_id`, `au_qd_action`, `au_qd_user_name`, `au_qd_user_email`, `created_at`, `updated_at`) VALUES
(1, '001', '2021-01-21', 'Karthik Hanasi', 'undefined', '9611860465', 'Ram Nagar', 'Ram Nagar', 'Ram Nagar', NULL, NULL, NULL, NULL, 100.00, NULL, NULL, NULL, NULL, NULL, 'update', 'Main Admin', 'mainadmin@infysky.com', '2021-01-21 10:29:29', '2021-01-21 10:29:29'),
(2, '002', '2021-01-21', 'Sunita Patil', 'undefined', '9611865555', 'Ram Nagar', 'undefined', 'undefined', NULL, NULL, NULL, NULL, 1000.00, NULL, NULL, NULL, NULL, NULL, 'insert', 'Main Admin', 'mainadmin@infysky.com', '2021-01-21 11:03:05', '2021-01-21 11:03:05'),
(3, '003', '2021-01-21', 'Sunita Patil', 'undefined', '9611865555', 'Ram Nagar', 'undefined', 'undefined', NULL, NULL, NULL, NULL, 100.00, NULL, NULL, NULL, NULL, NULL, 'insert', 'Main Admin', 'mainadmin@infysky.com', '2021-01-21 11:09:50', '2021-01-21 11:09:50'),
(4, '003', '2021-01-21', 'Sunita Patil', 'undefined', '9611865555', 'Ram Nagar', 'Ram Nagar', 'Ram Nagar', NULL, NULL, NULL, NULL, 3300.00, NULL, NULL, NULL, NULL, NULL, 'update', 'Main Admin', 'mainadmin@infysky.com', '2021-01-21 11:13:42', '2021-01-21 11:13:42');

-- --------------------------------------------------------

--
-- Table structure for table `audit_quotation_table`
--

CREATE TABLE `audit_quotation_table` (
  `au_qt_id` int(20) NOT NULL,
  `au_qt_date` date NOT NULL,
  `au_qt_cus_name` text DEFAULT NULL,
  `au_qt_gstin` text DEFAULT NULL,
  `au_qt_sale_no` text DEFAULT NULL,
  `au_qt_particulars` text DEFAULT NULL,
  `au_qt_hsn` text DEFAULT NULL,
  `au_qt_qty` int(10) DEFAULT NULL,
  `au_qt_sqft_sqmt` text DEFAULT NULL,
  `au_qt_rate` float(10,2) DEFAULT 0.00,
  `au_qt_gst_rate` float(10,2) DEFAULT 0.00,
  `au_qt_cgst` float(10,2) DEFAULT 0.00,
  `au_qt_sgst` float(10,2) DEFAULT 0.00,
  `au_qt_igst` float(10,2) DEFAULT 0.00,
  `au_qt_amount` float(10,2) DEFAULT 0.00,
  `au_qt_company_id` int(10) NOT NULL,
  `au_qt_action` varchar(100) DEFAULT '0',
  `au_qt_user_name` varchar(100) DEFAULT NULL,
  `au_qt_user_email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `audit_sale_data`
--

CREATE TABLE `audit_sale_data` (
  `au_sd_id` int(20) NOT NULL,
  `au_sd_sale_no` text DEFAULT NULL,
  `au_sd_date` date DEFAULT NULL,
  `au_sd_cus_name` text DEFAULT NULL,
  `au_sd_gstin` text DEFAULT NULL,
  `au_sd_mobile_no` text DEFAULT NULL,
  `au_sd_address` text DEFAULT NULL,
  `au_sd_transport_name` text DEFAULT NULL,
  `au_sd_transport_vehicle_no` text DEFAULT NULL,
  `au_sd_cgst` float(10,2) DEFAULT NULL,
  `au_sd_sgst` float(10,2) DEFAULT NULL,
  `au_sd_igst` float(10,2) DEFAULT NULL,
  `au_sd_sub_total` float(10,2) DEFAULT NULL,
  `au_sd_grand_total` float(10,2) DEFAULT NULL,
  `au_sd_round_off` text DEFAULT NULL,
  `au_sd_paid_amount` float(10,2) NOT NULL DEFAULT 0.00,
  `au_sd_previous_balance` text DEFAULT NULL,
  `au_sd_company_id` int(20) DEFAULT NULL,
  `au_sd_action` varchar(50) DEFAULT NULL,
  `au_sd_user_name` varchar(100) DEFAULT NULL,
  `au_sd_user_email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `audit_student_details`
--

CREATE TABLE `audit_student_details` (
  `au_sd_id` int(10) NOT NULL,
  `au_sd_name` varchar(255) DEFAULT NULL,
  `au_sd_email` varchar(255) DEFAULT NULL,
  `au_sd_mobile_no` varchar(100) DEFAULT NULL,
  `au_sd_qualification` varchar(255) DEFAULT NULL,
  `au_sd_college_name` varchar(255) DEFAULT NULL,
  `au_sd_department` varchar(255) DEFAULT NULL,
  `au_sd_sem` varchar(255) DEFAULT NULL,
  `au_sd_working_details` varchar(255) DEFAULT NULL,
  `au_sd_reg_date` date DEFAULT NULL,
  `au_sd_status` int(10) DEFAULT 0,
  `au_sd_user_name` varchar(255) DEFAULT NULL,
  `au_sd_user_email` varchar(255) DEFAULT NULL,
  `au_sd_action` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `audit_student_details`
--

INSERT INTO `audit_student_details` (`au_sd_id`, `au_sd_name`, `au_sd_email`, `au_sd_mobile_no`, `au_sd_qualification`, `au_sd_college_name`, `au_sd_department`, `au_sd_sem`, `au_sd_working_details`, `au_sd_reg_date`, `au_sd_status`, `au_sd_user_name`, `au_sd_user_email`, `au_sd_action`, `created_at`, `updated_at`) VALUES
(1, 'dsfdf', 'dfsd@gamil.com', '3453453453', 'Student', 'Maratha Mandal Palytechnic, Belgaum', 'physics', '1', NULL, '0000-00-00', NULL, 'Karthik H', 'snehapatil123@gmail.com', NULL, '2020-05-06 06:25:17', '2020-05-06 06:25:17'),
(2, 'sfsdf', 'dsf@gmail.com', '3435345465', 'Working', NULL, NULL, NULL, 'sfd', '0000-00-00', 0, 'Karthik H', 'snehapatil123@gmail.com', 'add', '2020-05-06 07:08:07', '2020-05-06 07:08:07'),
(3, 'fhfh', 'dg@gmail.com', '4546456575', 'Working', NULL, NULL, NULL, 't5uyu', '0000-00-00', 0, 'Karthik H', 'snehapatil123@gmail.com', 'add', '2020-05-06 07:12:27', '2020-05-06 07:12:27'),
(4, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '0000-00-00', 0, 'Karthik H', 'snehapatil123@gmail.com', 'edit', '2020-05-07 05:59:59', '2020-05-07 05:59:59'),
(5, 'Dakshata Sutar', 'dp124@gmail.com', '2345678912', 'Student', 'Jyoti P.U College', 'Computer Science', '2', NULL, '0000-00-00', 0, 'Karthik H', 'snehapatil123@gmail.com', 'edit', '2020-05-07 06:17:43', '2020-05-07 06:17:43'),
(6, 'sfdf', 'dsf@gmail.com', '3243242342', NULL, 'Maratha Mandal Palytechnic, Belgaum', 'physics', '2', NULL, '0000-00-00', 0, 'Karthik H', 'snehapatil123@gmail.com', 'add', '2020-05-07 06:19:19', '2020-05-07 06:19:19'),
(7, 'sad', 'asd@gmail.com', '3243234342', NULL, 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '7', NULL, '0000-00-00', 0, 'Karthik H', 'snehapatil123@gmail.com', 'add', '2020-05-07 06:23:21', '2020-05-07 06:23:21'),
(8, 'sad', 'asd@gmail.com', '3243234342', NULL, 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '7', NULL, '0000-00-00', 0, 'Karthik H', 'snehapatil123@gmail.com', 'add', '2020-05-07 06:26:03', '2020-05-07 06:26:03'),
(9, 'Sonali kulkarni', 'sk12346@gmail.com', '1223445555', NULL, 'Jyoti P.U College', 'Computer Science', '2', NULL, '0000-00-00', 0, 'Karthik H', 'snehapatil123@gmail.com', 'edit', '2020-05-07 06:31:39', '2020-05-07 06:31:39'),
(10, 'sdfc', 'dsv@gmail.com', '3243243432', NULL, 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '2', NULL, '0000-00-00', 0, 'Karthik H', 'snehapatil123@gmail.com', 'add', '2020-05-07 06:42:22', '2020-05-07 06:42:22'),
(11, 'sdfc', 'dsv@gmail.com', '3243243432', NULL, 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '2', NULL, '0000-00-00', 0, 'Karthik H', 'snehapatil123@gmail.com', 'edit', '2020-05-07 06:48:45', '2020-05-07 06:48:45'),
(12, 'fhfh', 'dg@gmail.com', '4546456575', 'Working', NULL, NULL, NULL, 't5uyu', '2020-05-06', 0, 'Karthik H', 'snehapatil123@gmail.com', 'edit', '2020-05-07 09:27:28', '2020-05-07 09:27:28'),
(13, 'dfgd', 'fg@gmail.com', '4564654657', 'Student', 'Maratha Mandal Palytechnic, Belgaum', 'physics', '2', NULL, '2020-05-10', 0, 'Karthik H', 'snehapatil123@gmail.com', 'add', '2020-05-10 05:58:51', '2020-05-10 05:58:51'),
(14, 'dfgd', 'fg@gmail.com', '4564654657', 'Student', 'Maratha Mandal Palytechnic, Belgaum', 'physics', '2', NULL, '2020-05-10', 0, 'Karthik H', 'snehapatil123@gmail.com', 'add', '2020-05-10 05:59:04', '2020-05-10 05:59:04'),
(15, 'dfgd', 'fg@gmail.com', '4564654657', 'Student', 'Maratha Mandal Palytechnic, Belgaum', 'physics', '2', NULL, '2020-05-10', 0, 'Karthik H', 'snehapatil123@gmail.com', 'add', '2020-05-10 06:00:16', '2020-05-10 06:00:16'),
(16, 'dfgd', 'fg@gmail.com', '4564654657', 'Student', 'Maratha Mandal Palytechnic, Belgaum', 'physics', '2', NULL, '2020-05-10', 0, 'Karthik H', 'snehapatil123@gmail.com', 'add', '2020-05-10 06:01:12', '2020-05-10 06:01:12'),
(17, 'dfgd', 'fg@gmail.com', '4564654657', 'Student', 'Maratha Mandal Palytechnic, Belgaum', 'physics', '2', NULL, '2020-05-10', 0, 'regEmployee', 'reg@gmail.com', 'edit', '2020-09-07 07:17:16', '2020-09-07 07:17:16'),
(18, 'dfgd', 'fg@gmail.com', '4564654657', 'Student', 'Maratha Mandal Palytechnic, Belgaum', 'physics', '2', NULL, '2020-05-10', 0, 'regEmployee', 'reg@gmail.com', 'edit', '2020-09-07 07:53:29', '2020-09-07 07:53:29'),
(19, 'sad', 'asd@gmail.com', '3243234342', NULL, 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '7', NULL, '0000-00-00', 0, 'regEmployee', 'reg@gmail.com', 'edit', '2020-09-07 07:54:39', '2020-09-07 07:54:39'),
(20, 'dfgd', 'fg@gmail.com', '4564654657', 'Student', 'Maratha Mandal Palytechnic, Belgaum', 'physics', '2', NULL, '2020-05-10', 0, 'regEmployee', 'reg@gmail.com', 'edit', '2020-09-07 10:54:54', '2020-09-07 10:54:54'),
(21, 'dfgd', 'fg@gmail.com', '4564654657', 'Student', 'Maratha Mandal Palytechnic, Belgaum', 'physics', '2', NULL, '2020-05-10', 0, 'regEmployee', 'reg@gmail.com', 'edit', '2020-09-07 10:58:50', '2020-09-07 10:58:50'),
(22, 'dfgd', 'fg@gmail.com', '4564654657', 'Student', 'Maratha Mandal Palytechnic, Belgaum', 'physics', '2', NULL, '2020-05-10', 0, 'regEmployee', 'reg@gmail.com', 'edit', '2020-09-07 11:04:26', '2020-09-07 11:04:26'),
(23, 'dfgd', 'fg@gmail.com', '4564654657', 'Student', 'Maratha Mandal Palytechnic, Belgaum', 'physics', '2', NULL, '2020-05-10', 0, 'regEmployee', 'reg@gmail.com', 'edit', '2020-09-07 11:09:48', '2020-09-07 11:09:48'),
(24, 'sad', 'asd@gmail.com', '3243234342', NULL, 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '7', NULL, '0000-00-00', 0, 'regEmployee', 'reg@gmail.com', 'edit', '2020-09-07 11:12:37', '2020-09-07 11:12:37'),
(25, 'sad', 'asd@gmail.com', '3243234342', NULL, 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '7', NULL, '0000-00-00', 0, 'regEmployee', 'reg@gmail.com', 'edit', '2020-09-07 11:24:09', '2020-09-07 11:24:09'),
(26, 'sdfc', 'dsv@gmail.com', '3243243432', NULL, 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '2', NULL, '0000-00-00', 0, 'regEmployee', 'reg@gmail.com', 'edit', '2020-09-07 11:29:09', '2020-09-07 11:29:09'),
(27, 'sdfc', 'dsv@gmail.com', '3243243432', NULL, 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '2', NULL, '0000-00-00', 0, 'regEmployee', 'reg@gmail.com', 'edit', '2020-09-07 11:33:34', '2020-09-07 11:33:34'),
(28, 'Sneha Patil', 'sneha.patil@infysky.com', '9986520615', 'Student', 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '4', NULL, '2021-01-22', 0, 'Vilas Patil', 'vilas.patil@infysky.com', 'add', '2021-01-22 07:29:18', '2021-01-22 07:29:18'),
(29, 'Sneha Patil', 'sneha.patil@infysky.com', '9986520615', 'Student', 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '4', NULL, '2021-01-22', 0, 'Vilas Patil', 'vilas.patil@infysky.com', 'add', '2021-01-22 07:31:08', '2021-01-22 07:31:08'),
(30, 'Sneha Patil', 'sneha.patil@infysky.com', '9986520615', 'Student', 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '4', NULL, '2021-01-22', 0, 'Vilas Patil', 'vilas.patil@infysky.com', 'add', '2021-01-22 07:32:24', '2021-01-22 07:32:24'),
(31, 'Sneha Patil', 'sneha.patil@infysky.com', '9986520615', 'Student', 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '4', NULL, '2021-01-22', 0, 'Vilas Patil', 'vilas.patil@infysky.com', 'edit', '2021-01-22 07:34:37', '2021-01-22 07:34:37'),
(32, 'Sneha Patil', 'sneha.patil@infysky.com', '9986520615', 'Student', 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '4', NULL, '2021-01-22', 0, 'Vilas Patil', 'vilas.patil@infysky.com', 'edit', '2021-01-22 07:49:47', '2021-01-22 07:49:47'),
(33, 'Sneha Patil', 'sneha.patil@infysky.com', '9986520615', NULL, 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '4', NULL, NULL, 0, 'Vilas Patil', 'vilas.patil@infysky.com', 'add', '2021-01-22 07:53:36', '2021-01-22 07:53:36'),
(34, 'Sneha Patil', 'sneha.patil@infysky.com', '9986520615', NULL, 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '4', NULL, NULL, 0, 'Vilas Patil', 'vilas.patil@infysky.com', 'add', '2021-01-22 07:55:00', '2021-01-22 07:55:00'),
(35, 'Sneha Patil', 'sneha.patil@infysky.com', '9986520615', NULL, 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '4', NULL, NULL, 0, 'Vilas Patil', 'vilas.patil@infysky.com', 'add', '2021-01-22 07:56:07', '2021-01-22 07:56:07'),
(36, 'Sneha Patil', 'sneha.patil@infysky.com', '9986520615', NULL, 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '4', NULL, NULL, 0, 'Vilas Patil', 'vilas.patil@infysky.com', 'edit', '2021-01-22 08:00:40', '2021-01-22 08:00:40'),
(37, 'Sneha Patil', 'sneha.patil@infysky.com', '9986520615', NULL, 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '4', NULL, NULL, 0, 'Vilas Patil', 'vilas.patil@infysky.com', 'edit', '2021-01-23 07:55:50', '2021-01-23 07:55:50'),
(38, 'Sneha Patil', 'sneha.patil@infysky.com', '9986520615', NULL, 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '5', NULL, NULL, 0, 'Vilas Patil', 'vilas.patil@infysky.com', 'add', '2021-01-23 08:16:50', '2021-01-23 08:16:50');

-- --------------------------------------------------------

--
-- Table structure for table `audit_vendor_master`
--

CREATE TABLE `audit_vendor_master` (
  `au_vm_id` int(20) NOT NULL,
  `au_vm_name` text DEFAULT NULL,
  `au_vm_gstin` text DEFAULT NULL,
  `au_vm_pan_no` text DEFAULT NULL,
  `au_vm_street_address1` text DEFAULT NULL,
  `au_vm_street_address2` text DEFAULT NULL,
  `au_vm_city` text NOT NULL,
  `au_vm_state` text DEFAULT NULL,
  `au_vm_zipcode` int(11) DEFAULT NULL,
  `au_vm_phone` text DEFAULT NULL,
  `au_vm_mobile_no` text DEFAULT NULL,
  `au_vm_email_id` text DEFAULT NULL,
  `au_vm_web_address` text DEFAULT NULL,
  `au_vm_action` varchar(50) DEFAULT NULL,
  `au_vm_company_id` int(20) DEFAULT NULL,
  `au_vm_user_name` varchar(100) DEFAULT NULL,
  `au_vm_user_email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `audit_workshop_master`
--

CREATE TABLE `audit_workshop_master` (
  `au_ws_id` int(20) NOT NULL,
  `au_ws_title` varchar(100) NOT NULL,
  `au_ws_status` int(5) NOT NULL DEFAULT 0,
  `au_ws_user_name` varchar(100) NOT NULL,
  `au_ws_user_email` varchar(100) NOT NULL,
  `au_ws_action` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `audit_workshop_master`
--

INSERT INTO `audit_workshop_master` (`au_ws_id`, `au_ws_title`, `au_ws_status`, `au_ws_user_name`, `au_ws_user_email`, `au_ws_action`, `created_at`, `updated_at`) VALUES
(1, 'IOT', 0, 'Karthik H', 'snehapatil123@gmail.com', 'add', '2020-04-19 05:52:05', '2020-04-19 05:52:05'),
(2, 'PSPL', 0, 'Karthik H', 'snehapatil123@gmail.com', 'add', '2020-04-20 03:06:30', '2020-04-20 03:06:30');

-- --------------------------------------------------------

--
-- Table structure for table `audit_workshop_payment`
--

CREATE TABLE `audit_workshop_payment` (
  `au_wpay_id` int(10) NOT NULL,
  `au_wpay_wg_id` int(100) NOT NULL,
  `au_wpay_payment_mode` varchar(100) DEFAULT NULL,
  `au_wpay_transaction_id` varchar(100) DEFAULT NULL,
  `au_wpay_date` date DEFAULT NULL,
  `au_wpay_amount` float(10,2) DEFAULT NULL,
  `au_wpay_pay_image` varchar(100) DEFAULT NULL,
  `au_wpay_user_name` varchar(100) NOT NULL,
  `au_wpay_user_email` varchar(100) NOT NULL,
  `au_wpay_action` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `audit_workshop_payment`
--

INSERT INTO `audit_workshop_payment` (`au_wpay_id`, `au_wpay_wg_id`, `au_wpay_payment_mode`, `au_wpay_transaction_id`, `au_wpay_date`, `au_wpay_amount`, `au_wpay_pay_image`, `au_wpay_user_name`, `au_wpay_user_email`, `au_wpay_action`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, NULL, NULL, NULL, 'NoImage', 'Karthik H', 'snehapatil123@gmail.com', 'add', '2020-04-19 06:16:20', '2020-04-19 06:16:20'),
(2, 2, 'Google Pay', '-', '2020-04-17', 80.00, 'http://localhost/registration/uploaded-images/workshop/payment/INFWS02.jpg.jpg', 'Karthik H', 'snehapatil123@gmail.com', 'add', '2020-04-19 06:18:09', '2020-04-19 06:18:09'),
(3, 3, 'Phone Pay', '-', '2020-04-14', 10.00, 'http://localhost/registration/uploaded-images/workshop/payment/INFWS03.jpg.jpg', 'Karthik H', 'snehapatil123@gmail.com', 'add', '2020-04-28 09:16:14', '2020-04-28 09:16:14');

-- --------------------------------------------------------

--
-- Table structure for table `audit_workshop_reg`
--

CREATE TABLE `audit_workshop_reg` (
  `au_wreg_id` int(20) NOT NULL,
  `au_wreg_reg_id` varchar(100) NOT NULL,
  `au_wreg_title` varchar(100) NOT NULL,
  `au_wreg_name_of_clg` varchar(100) NOT NULL,
  `au_wreg_clg_address` varchar(100) NOT NULL,
  `au_wreg_con_per_name` varchar(100) NOT NULL,
  `au_wreg_con_mobile_no` varchar(100) NOT NULL,
  `au_wreg_con_email` varchar(100) NOT NULL,
  `au_wreg_start_date` date NOT NULL,
  `au_wreg_end_date` date NOT NULL,
  `au_wreg_hrs_or_day` varchar(100) NOT NULL,
  `au_wreg_no_of_student` varchar(100) NOT NULL,
  `au_wreg_company_name` varchar(255) NOT NULL,
  `au_wreg_gstin` varchar(100) NOT NULL,
  `au_wreg_email` varchar(100) NOT NULL,
  `au_wreg_contact` varchar(100) NOT NULL,
  `au_wreg_company_address` varchar(255) NOT NULL,
  `au_wreg_reg_date` date NOT NULL,
  `au_wreg_reg_status` int(5) NOT NULL,
  `au_wreg_total_fees` float(10,2) DEFAULT NULL,
  `au_wreg_fees_paid` float(10,2) DEFAULT NULL,
  `au_wreg_fees_bal` float(10,2) DEFAULT NULL,
  `au_wreg_status` int(5) NOT NULL DEFAULT 0,
  `au_wreg_user_name` varchar(100) NOT NULL,
  `au_wreg_user_email` varchar(100) NOT NULL,
  `au_wreg_action` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `audit_workshop_reg`
--

INSERT INTO `audit_workshop_reg` (`au_wreg_id`, `au_wreg_reg_id`, `au_wreg_title`, `au_wreg_name_of_clg`, `au_wreg_clg_address`, `au_wreg_con_per_name`, `au_wreg_con_mobile_no`, `au_wreg_con_email`, `au_wreg_start_date`, `au_wreg_end_date`, `au_wreg_hrs_or_day`, `au_wreg_no_of_student`, `au_wreg_company_name`, `au_wreg_gstin`, `au_wreg_email`, `au_wreg_contact`, `au_wreg_company_address`, `au_wreg_reg_date`, `au_wreg_reg_status`, `au_wreg_total_fees`, `au_wreg_fees_paid`, `au_wreg_fees_bal`, `au_wreg_status`, `au_wreg_user_name`, `au_wreg_user_email`, `au_wreg_action`, `created_at`, `updated_at`) VALUES
(1, 'INFWS01', 'gyhyfy', 'Maratha Mandal Palytechnic, Belgaum', 'Police Parade Ground, Mal-Maruti extn. opp, Belgaum, Karnataka 590016', 'sneha', '7667675665', 'sneha@gmail.com', '2020-03-05', '2020-04-14', '30', '23', '', '', '', '', '', '2020-03-12', 1, NULL, NULL, NULL, 0, 'Karthik H', 'snehapatil123@gmail.com', 'add', '2020-04-19 06:16:19', '2020-04-19 06:16:19'),
(2, 'INFWS02', 'ghhfyff', 'Maratha Mandal Palytechnic, Belgaum', 'Police Parade Ground, Mal-Maruti extn. opp, Belgaum, Karnataka 590016', 'karthik', '7676575656', 'karthik@gmail.com', '2020-04-18', '2020-04-19', '2', '5', '', '', '', '', '', '2020-04-17', 2, 100.00, 80.00, 20.00, 0, 'Karthik H', 'snehapatil123@gmail.com', 'add', '2020-04-19 06:18:09', '2020-04-19 06:18:09'),
(3, 'INFWS03', 'abc', 'Maratha Mandal Palytechnic, Belgaum', 'Police Parade Ground, Mal-Maruti extn. opp, Belgaum, Karnataka 590016', 'sneha', '3534546456', 'sneha@gmail.com', '2020-04-06', '2020-04-14', '2', '4', '', '', '', '', '', '2020-04-13', 2, 100.00, 10.00, 90.00, 0, 'Karthik H', 'snehapatil123@gmail.com', 'add', '2020-04-28 09:16:14', '2020-04-28 09:16:14'),
(4, 'INFWS03', 'abc', 'Maratha Mandal Palytechnic, Belgaum', 'Police Parade Ground, Mal-Maruti extn. opp, Belgaum, Karnataka 590016', 'sneha', '3534546456', 'sneha@gmail.com', '2020-04-06', '2020-04-14', '2', '4', 'Infysky', '29abced1234f1z2', 'infysky@gmail.com', '3254353', 'sadashiv nagar, Belagavi, Karnataka', '2020-04-13', 2, 100.00, 30.00, 70.00, 0, 'Karthik H', 'snehapatil123@gmail.com', 'edit', '2020-05-05 01:43:08', '2020-05-05 01:43:08'),
(5, 'INFWS03', 'IOT', 'Maratha Mandal Palytechnic, Belgaum', 'Police Parade Ground, Mal-Maruti extn. opp, Belgaum, Karnataka 590016', 'sneha', '3534546456', 'sneha@gmail.com', '2020-04-06', '2020-04-14', '2', '4', 'Infysky', '29abced1234f1z2', 'infysky@gmail.com', '3254353', 'sadashiv nagar, Belagavi, Karnataka', '2020-04-13', 2, 100.00, 30.00, 70.00, 0, 'regEmployee', 'reg@gmail.com', 'edit', '2020-09-07 07:24:10', '2020-09-07 07:24:10');

-- --------------------------------------------------------

--
-- Table structure for table `category_master`
--

CREATE TABLE `category_master` (
  `cm_id` int(20) NOT NULL,
  `cm_category` varchar(255) NOT NULL,
  `cm_status` int(11) NOT NULL DEFAULT 0,
  `cm_user_name` varchar(100) DEFAULT NULL,
  `cm_user_email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `category_master`
--

INSERT INTO `category_master` (`cm_id`, `cm_category`, `cm_status`, `cm_user_name`, `cm_user_email`, `created_at`, `updated_at`) VALUES
(1, 'Register', 1, 'InventoryEmployee', 'inventory1@gmail.com', '2020-06-28 02:06:33', '2020-07-15 04:43:00'),
(2, 'Register', 0, 'Karthik', 'k@gmail.com', '2020-07-15 04:42:51', '2020-07-15 04:42:51'),
(3, 'Switch', 0, 'Karthik', 'k@gmail.com', '2020-07-15 04:43:13', '2020-07-15 04:43:13'),
(4, 'Category1', 0, 'Karthik', 'k@gmail.com', '2020-07-15 04:43:42', '2020-07-15 04:43:42');

-- --------------------------------------------------------

--
-- Table structure for table `collage_master`
--

CREATE TABLE `collage_master` (
  `clg_id` int(20) NOT NULL,
  `clg_name` varchar(100) NOT NULL,
  `clg_address` varchar(100) NOT NULL,
  `clg_email` varchar(100) NOT NULL,
  `clg_phone` varchar(100) NOT NULL,
  `clg_status` int(5) NOT NULL DEFAULT 0,
  `clg_user_name` varchar(100) NOT NULL,
  `clg_user_email` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `collage_master`
--

INSERT INTO `collage_master` (`clg_id`, `clg_name`, `clg_address`, `clg_email`, `clg_phone`, `clg_status`, `clg_user_name`, `clg_user_email`, `created_at`, `updated_at`) VALUES
(1, 'Maratha Mandal Palytechnic, Belgaum', 'Police Parade Ground, Mal-Maruti extn. opp, Belgaum, Karnataka 590016', 'marathamandal@gmail.com', '0831247122', 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-04-19 05:09:45', '2020-04-20 02:20:29'),
(2, 'Jyoti P.U College', 'Club Road Belgaum', 'jyotipu@gmail.com', '2345675609', 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-04-20 04:52:24', '2020-04-20 04:52:24');

-- --------------------------------------------------------

--
-- Table structure for table `comment`
--

CREATE TABLE `comment` (
  `co_id` int(20) NOT NULL,
  `co_post_id` int(20) NOT NULL,
  `co_name` varchar(255) NOT NULL,
  `co_comment` varchar(5000) DEFAULT NULL,
  `co_created_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `component_master`
--

CREATE TABLE `component_master` (
  `cl_id` int(20) NOT NULL,
  `cl_category` varchar(255) NOT NULL,
  `cl_component` varchar(255) NOT NULL,
  `cl_status` int(11) NOT NULL DEFAULT 0,
  `cl_user_name` varchar(100) DEFAULT NULL,
  `cl_user_email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `component_master`
--

INSERT INTO `component_master` (`cl_id`, `cl_category`, `cl_component`, `cl_status`, `cl_user_name`, `cl_user_email`, `created_at`, `updated_at`) VALUES
(1, 'Register', 'Reg1', 0, 'Karthik', 'k@gmail.com', '2020-07-15 04:42:23', '2020-07-15 04:42:23'),
(2, 'Switch', 'switch1', 0, 'Karthik', 'k@gmail.com', '2020-07-15 04:44:00', '2020-07-15 04:44:00'),
(3, 'Switch', 'switch2', 0, 'Karthik', 'k@gmail.com', '2020-07-15 04:44:11', '2020-07-15 04:44:11');

-- --------------------------------------------------------

--
-- Table structure for table `config_question`
--

CREATE TABLE `config_question` (
  `con_id` int(10) NOT NULL,
  `con_reg_type` varchar(100) DEFAULT NULL,
  `con_title` varchar(100) DEFAULT NULL,
  `con_question` varchar(100) DEFAULT NULL,
  `con_option1` varchar(100) DEFAULT NULL,
  `con_option2` varchar(100) DEFAULT NULL,
  `con_option3` varchar(100) DEFAULT NULL,
  `con_option4` varchar(100) DEFAULT NULL,
  `con_option5` varchar(100) DEFAULT NULL,
  `con_chk_option` int(100) DEFAULT NULL,
  `con_chk_comment` int(10) DEFAULT NULL,
  `con_status` int(5) DEFAULT 0,
  `con_user_name` varchar(100) DEFAULT NULL,
  `con_user_email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `config_question`
--

INSERT INTO `config_question` (`con_id`, `con_reg_type`, `con_title`, `con_question`, `con_option1`, `con_option2`, `con_option3`, `con_option4`, `con_option5`, `con_chk_option`, `con_chk_comment`, `con_status`, `con_user_name`, `con_user_email`, `created_at`, `updated_at`) VALUES
(1, '1', 'PHP', 'Please rate your overall satisfaction with the format of the course.', 'Best', 'Good', 'Satisfactory', 'Not Worth', 'Poor', 1, 1, 0, 'Sneha', 'snehapatil123@gmail.com', '2020-06-27 21:27:11', '2020-06-27 21:27:11'),
(2, '2', 'Python', 'How are you?', 'Good', 'Bad', 'Satisfactory', 'Not worth', 'Poor', NULL, NULL, 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-23 10:08:25', '2021-01-23 10:08:25');

-- --------------------------------------------------------

--
-- Table structure for table `country_master`
--

CREATE TABLE `country_master` (
  `ct_id` int(10) NOT NULL,
  `ct_country_name` varchar(100) NOT NULL,
  `ct_status` int(5) NOT NULL DEFAULT 0,
  `ct_user_name` varchar(100) NOT NULL,
  `ct_user_email` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `course_history`
--

CREATE TABLE `course_history` (
  `ch_id` int(10) NOT NULL,
  `ch_pay_mode` varchar(100) NOT NULL,
  `ch_pay_date` date NOT NULL,
  `ch_transaction_id` varchar(100) NOT NULL,
  `ch_pay_image` varchar(200) NOT NULL,
  `ch_pay_amount` float(10,2) NOT NULL,
  `ch_staus` int(5) NOT NULL DEFAULT 0,
  `ch_user_name` varchar(100) NOT NULL,
  `ch_user_email` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `course_master`
--

CREATE TABLE `course_master` (
  `cr_id` int(20) NOT NULL,
  `cr_course_name` varchar(100) NOT NULL,
  `cr_status` int(5) NOT NULL DEFAULT 0,
  `cr_user_name` varchar(100) NOT NULL,
  `cr_user_email` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `course_master`
--

INSERT INTO `course_master` (`cr_id`, `cr_course_name`, `cr_status`, `cr_user_name`, `cr_user_email`, `created_at`, `updated_at`) VALUES
(1, 'php', 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-04-19 05:50:00', '2020-04-19 05:50:00'),
(2, 'Java', 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-04-20 04:47:06', '2020-04-20 04:47:06'),
(3, 'Python', 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-04-20 04:47:21', '2020-04-20 04:47:21');

-- --------------------------------------------------------

--
-- Table structure for table `course_payment`
--

CREATE TABLE `course_payment` (
  `cpay_id` int(20) NOT NULL,
  `cpay_cg_id` int(100) NOT NULL,
  `cpay_payment_mode` varchar(100) DEFAULT NULL,
  `cpay_transaction_id` varchar(100) DEFAULT NULL,
  `cpay_pay_date` date DEFAULT NULL,
  `cpay_amount` float(10,2) DEFAULT NULL,
  `cpay_pay_image` varchar(200) DEFAULT NULL,
  `cpay_user_name` varchar(100) NOT NULL,
  `cpay_user_email` varchar(100) NOT NULL,
  `cpay_status` varchar(5) NOT NULL DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `course_payment`
--

INSERT INTO `course_payment` (`cpay_id`, `cpay_cg_id`, `cpay_payment_mode`, `cpay_transaction_id`, `cpay_pay_date`, `cpay_amount`, `cpay_pay_image`, `cpay_user_name`, `cpay_user_email`, `cpay_status`, `created_at`, `updated_at`) VALUES
(1, 1, 'Google Pay', 'us123487', '2020-04-18', 250.00, 'http://localhost/registration/uploaded-images/course/payment/INFCR01.jpg.jpg', 'Karthik H', 'snehapatil123@gmail.com', '0', '2020-04-20 05:35:45', '2020-04-20 05:35:45'),
(2, 2, NULL, NULL, NULL, NULL, 'NoImage', 'Karthik H', 'snehapatil123@gmail.com', '0', '2020-04-20 05:43:28', '2020-04-20 05:43:28'),
(3, 3, 'Phone Pay', 'wr234578', '2020-04-17', 10000.00, 'http://localhost/registration/uploaded-images/course/payment/INFCR03Update.png', 'Karthik H', 'snehapatil123@gmail.com', '0', '2020-04-20 05:50:47', '2020-04-29 06:08:56'),
(4, 1, 'Google Pay', '-', '2020-04-20', 10.00, 'http://localhost/registration/uploaded-images/course/payment/INFCR01Update.png', 'Karthik H', 'snehapatil123@gmail.com', '0', '2020-04-20 09:17:59', '2020-04-20 09:17:59'),
(5, 4, 'Phone Pay', '-', '2020-04-28', 10.00, 'http://localhost/registration/uploaded-images/course/payment/INFCR04.jpg.jpg', 'Karthik H', 'snehapatil123@gmail.com', '0', '2020-04-29 07:47:03', '2020-04-29 07:47:03'),
(6, 5, NULL, NULL, NULL, NULL, 'NoImage', 'Karthik H', 'snehapatil123@gmail.com', '0', '2020-04-30 00:07:54', '2020-04-30 00:07:54'),
(7, 6, 'Google Pay', '-', '2020-05-03', 10.00, 'http://localhost/registration/uploaded-images/course/payment/INFCR06.jpg.jpg', 'Karthik H', 'snehapatil123@gmail.com', '0', '2020-05-03 09:50:40', '2020-05-03 09:50:40'),
(8, 6, 'Google Pay', '-', '2020-05-03', 10.00, 'http://localhost/registration/uploaded-images/course/payment/INFCR06.jpg.jpg', 'Karthik H', 'snehapatil123@gmail.com', '0', '2020-05-03 09:57:47', '2020-05-03 09:57:47'),
(9, 7, 'Google Pay', '-', '2020-05-06', 100.00, 'http://localhost/registration/uploaded-images/course/payment/INFCR07.jpg.jpg', 'Karthik H', 'snehapatil123@gmail.com', '0', '2020-05-06 06:25:17', '2020-05-06 06:25:17'),
(10, 8, 'Google Pay', '-', '2020-05-06', 10.00, 'http://localhost/registration/uploaded-images/course/payment/INFCR08.jpg.jpg', 'Karthik H', 'snehapatil123@gmail.com', '0', '2020-05-06 07:08:08', '2020-05-06 07:08:08'),
(11, 9, NULL, NULL, NULL, NULL, '', 'Karthik H', 'snehapatil123@gmail.com', '0', '2020-05-06 07:12:28', '2020-05-06 07:12:28'),
(12, 10, NULL, NULL, NULL, NULL, '', 'Karthik H', 'snehapatil123@gmail.com', '0', '2020-05-10 06:00:17', '2020-05-10 06:00:17'),
(13, 10, NULL, NULL, NULL, NULL, '', 'Karthik H', 'snehapatil123@gmail.com', '0', '2020-05-10 06:01:12', '2020-05-10 06:01:12'),
(14, 10, 'Google Pay', '345345345', '2020-09-07', 100.00, '../infysky_modules/uploaded-images/course/payment/INFCR014Update.jpg', 'regEmployee', 'reg@gmail.com', '0', '2020-09-07 07:17:16', '2020-09-07 11:09:23'),
(15, 10, 'Google Pay', '43534', '2020-09-07', 100.00, 'http://localhost/registration/uploaded-images/course/payment/INFCR010Update.jpg', 'regEmployee', 'reg@gmail.com', '0', '2020-09-07 07:53:29', '2020-09-07 07:53:29'),
(16, 10, 'Google Pay', '43534', '2020-09-07', 10.00, '../uploaded-images/course/payment/INFCR010Update.png', 'regEmployee', 'reg@gmail.com', '0', '2020-09-07 10:58:50', '2020-09-07 10:58:50'),
(17, 0, NULL, NULL, NULL, NULL, NULL, '', '', '0', '2021-01-22 07:31:08', '2021-01-22 07:31:08'),
(18, 0, NULL, NULL, NULL, NULL, NULL, '', '', '0', '2021-01-22 07:32:24', '2021-01-22 07:32:24'),
(19, 11, 'Google Pay', '23423ewrewr', '2021-01-22', 500.00, '../infysky_modules/uploaded-images/course/payment/INFCR011Update.png', 'Vilas Patil', 'vilas.patil@infysky.com', '0', '2021-01-22 07:34:37', '2021-01-22 07:34:37'),
(20, 11, 'Google Pay', '23423ewrewr', '2021-01-22', 100.00, '../infysky_modules/uploaded-images/course/payment/INFCR011Update.png', 'Vilas Patil', 'vilas.patil@infysky.com', '0', '2021-01-22 07:49:47', '2021-01-22 07:49:47'),
(21, 4, 'Google Pay', '23423ewrewr', '2021-01-23', 10.00, '../infysky_modules/uploaded-images/course/payment/INFCR04Update.jpg', 'Vilas Patil', 'vilas.patil@infysky.com', '0', '2021-01-23 10:01:41', '2021-01-23 10:01:41');

-- --------------------------------------------------------

--
-- Table structure for table `course_registration`
--

CREATE TABLE `course_registration` (
  `creg_id` int(20) NOT NULL,
  `creg_reg_id` varchar(100) NOT NULL,
  `creg_student_fullname` varchar(100) NOT NULL,
  `creg_stu_email` varchar(100) NOT NULL,
  `creg_stu_phone_no` varchar(100) NOT NULL,
  `creg_stu_photo` varchar(100) NOT NULL,
  `creg_course_name` varchar(100) NOT NULL,
  `creg_duration` varchar(100) NOT NULL,
  `creg_occupation` varchar(100) NOT NULL,
  `creg_collage_name` varchar(100) DEFAULT NULL,
  `creg_department` varchar(100) DEFAULT NULL,
  `creg_semester` varchar(100) DEFAULT NULL,
  `creg_working_details` varchar(100) DEFAULT NULL,
  `creg_company_name` varchar(255) DEFAULT NULL,
  `creg_gstin` varchar(100) DEFAULT NULL,
  `creg_email` varchar(255) DEFAULT NULL,
  `creg_contact` varchar(100) DEFAULT NULL,
  `creg_company_address` varchar(255) DEFAULT NULL,
  `creg_area` varchar(100) NOT NULL,
  `creg_city` varchar(100) NOT NULL,
  `creg_pincode` varchar(10) NOT NULL,
  `creg_state` varchar(100) NOT NULL,
  `creg_country` varchar(100) NOT NULL,
  `creg_per_area` varchar(100) NOT NULL,
  `creg_per_city` varchar(100) NOT NULL,
  `creg_per_pincode` int(10) NOT NULL,
  `creg_per_state` varchar(100) NOT NULL,
  `creg_per_country` varchar(100) NOT NULL,
  `creg_reg_date` date NOT NULL,
  `creg_feedback_link` varchar(255) DEFAULT NULL,
  `creg_reg_status` int(5) NOT NULL,
  `creg_total_fees` float(10,2) DEFAULT 0.00,
  `creg_fees_paid` float(10,2) DEFAULT 0.00,
  `creg_fees_bal` float(10,2) DEFAULT 0.00,
  `creg_status` int(5) NOT NULL DEFAULT 0,
  `creg_user_name` varchar(100) NOT NULL,
  `creg_user_email` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `course_registration`
--

INSERT INTO `course_registration` (`creg_id`, `creg_reg_id`, `creg_student_fullname`, `creg_stu_email`, `creg_stu_phone_no`, `creg_stu_photo`, `creg_course_name`, `creg_duration`, `creg_occupation`, `creg_collage_name`, `creg_department`, `creg_semester`, `creg_working_details`, `creg_company_name`, `creg_gstin`, `creg_email`, `creg_contact`, `creg_company_address`, `creg_area`, `creg_city`, `creg_pincode`, `creg_state`, `creg_country`, `creg_per_area`, `creg_per_city`, `creg_per_pincode`, `creg_per_state`, `creg_per_country`, `creg_reg_date`, `creg_feedback_link`, `creg_reg_status`, `creg_total_fees`, `creg_fees_paid`, `creg_fees_bal`, `creg_status`, `creg_user_name`, `creg_user_email`, `created_at`, `updated_at`) VALUES
(1, 'INFCR01', 'Dakshata Sutar', 'dp124@gmail.com', '2345678912', 'http://localhost/registration/uploaded-images/course/student-photo/INFCR01Update.png', 'php', '3', 'Student', 'Jyoti P.U College', 'Computer Science', '2', NULL, 'Infysky', '29abced1234f1z2', 'infysky@gmail.com', '3254353', 'sadashiv nagar, Belagavi, Karnataka', 'plot no.23', 'pune', '123456', 'Maharastra', 'India', 'plot no.23', 'pune', 123456, 'Maharastra', 'India', '2020-04-24', NULL, 3, 260.00, 260.00, 0.00, 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-04-20 05:35:45', '2020-09-07 07:37:57'),
(2, 'INFCR02', 'Radhika Patil', 'rd12@gmail.com', '2345612345', 'http://localhost/registration/uploaded-images/course/student-photo/INFCR02Update.jpg', 'php,Java,Python', '12', 'Student', 'Maratha Mandal Palytechnic, Belgaum', 'Mechanical', '2', NULL, '', '', '', '', '', 'Neharu Chowk, Tilakwadi', 'Belgaum', '430018', 'Karnataka', 'India', 'Neharu Chowk, Tilakwadi', 'Belgaum', 430018, 'Karnataka', 'India', '2020-04-08', NULL, 1, NULL, NULL, NULL, 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-04-20 05:43:28', '2020-04-25 05:16:26'),
(3, 'INFCR03', 'swaranjali', 'sw1234@gmail.com', '1234565634', 'http://localhost/registration/uploaded-images/course/student-photo/INFCR03Update.jpg', 'Java', '3', 'Working', NULL, NULL, NULL, 'Infysky Belgaum', '', '', '', '', '', 'shahu Nagar', 'Belgaum', '345678', 'Karnataka', 'India', 'shahu Nagar', 'Belgaum', 345678, 'Karnataka', 'India', '2020-03-25', NULL, 3, 10000.00, 10000.00, 0.00, 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-04-20 05:50:47', '2020-04-30 11:00:19'),
(4, 'INFCR04', 'ds', 'sd@gmail.com', '3545555555', 'http://localhost/registration/uploaded-images/course/student-photo/INFCR04.jpg.jpg', 'php', '2', 'Student', 'Maratha Mandal Palytechnic, Belgaum', 'physics', '1', NULL, '', '', '', '', '', 'ert', 'ergt', '3434', 'dfg', 'dfgd', 'ert', 'ergt', 3434, 'dfg', 'dfgd', '2020-04-06', NULL, 2, 100.00, 20.00, 80.00, 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-04-29 07:47:04', '2021-01-23 10:01:41'),
(5, 'INFCR05', 'fgf', 'fhgf@gmail.com', '4546456546', 'http://localhost/registration/uploaded-images/course/student-photo/INFCR05.jpg.jpg', 'Java', '2', 'Working', NULL, NULL, NULL, 'rdgttdh', '', '', '', '', '', 'dgd', 'fgd', '654645', 'dfg', 'fcg', 'dgd', 'fgd', 654645, 'dfg', 'fcg', '2020-04-29', NULL, 1, 1000.00, NULL, NULL, 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-04-30 00:07:54', '2020-04-30 00:07:54'),
(6, 'INFCR06', 'ddsdfs', 'dsf@gmail.com', '5565556453', 'http://localhost/registration/uploaded-images/course/student-photo/INFCR06.jpg.jpg', 'php', '2', 'Student', 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '1', NULL, 'Infysky', '29abced1234f1z2', 'infysky@gmail.com', '3254353', 'sadashiv nagar, Belagavi, Karnataka', 'af', 'dds', '453453', 'fdf', 'dfgg', 'af', 'dds', 453453, 'fdf', 'dfgg', '2020-05-03', NULL, 2, 100.00, 10.00, 90.00, 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-05-03 09:57:47', '2020-05-06 04:11:09'),
(7, 'INFCR07', 'dsfdf', 'dfsd@gamil.com', '3453453453', 'http://localhost/registration/uploaded-images/course/student-photo/INFCR07.jpg.jpg', 'php', '2', 'Student', 'Maratha Mandal Palytechnic, Belgaum', 'physics', '1', NULL, 'Infysky', '29abced1234f1z2', 'infysky@gmail.com', '3254353', 'sadashiv nagar, Belagavi, Karnataka', 'dfg', 'dfgd', '453453', 'fggfgf', 'gf', 'dfg', 'dfgd', 453453, 'fggfgf', 'gf', '2020-05-06', NULL, 2, 1000.00, 100.00, 900.00, 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-05-06 06:25:17', '2020-05-06 06:25:17'),
(8, 'INFCR08', 'sfsdf', 'dsf@gmail.com', '3435345465', 'http://localhost/registration/uploaded-images/course/student-photo/INFCR08.jpg.jpg', 'php', '2', 'Working', NULL, NULL, NULL, 'sfd', 'Infysky', '29abced1234f1z2', 'infysky@gmail.com', '3254353', 'sadashiv nagar, Belagavi, Karnataka', 'df', 'dsfd', '342334', 'ffgf', 'hgjghj', 'df', 'dsfd', 342334, 'ffgf', 'hgjghj', '2020-05-06', NULL, 2, 100.00, 10.00, 90.00, 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-05-06 07:08:08', '2020-05-06 07:08:08'),
(9, 'INFCR09', 'fhfh', 'dg@gmail.com', '4546456575', 'http://localhost/registration/uploaded-images/course/student-photo/INFCR09.jpg.jpg', 'php', '2', 'Working', NULL, NULL, NULL, 't5uyu', 'Infysky', '29abced1234f1z2', 'infysky@gmail.com', '3254353', 'sadashiv nagar, Belagavi, Karnataka', 'fugyu', 'yuy', '465464', 'gyjgu', 'gjgyj', 'fugyu', 'yuy', 465464, 'gyjgu', 'gjgyj', '2020-05-06', NULL, 2, 100.00, NULL, NULL, 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-05-06 07:12:28', '2020-05-07 09:27:28'),
(10, 'INFCR010', 'dfgd', 'fg@gmail.com', '4564654657', '../infysky_modules/uploaded-images/course/student-photo/INFCR010Update.png', '', '2', 'Student', 'Maratha Mandal Palytechnic, Belgaum', 'physics', '2', NULL, 'Infysky', NULL, NULL, NULL, NULL, 'sfsz', 'dxg', '564565', 'fhft', 'hfh', 'sfsz', 'dxg', 564565, 'fhft', 'hfh', '2020-05-10', NULL, 1, 1000.00, 10.00, 990.00, 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-05-10 06:01:12', '2020-09-07 13:27:58'),
(11, 'INFCR011', 'Sneha Patil', 'sneha.patil@infysky.com', '9986520615', '../infysky_modules/uploaded-images/course/student-photo/INFCR011.jpg.jpg', 'php,Java', '2 Week', 'Student', 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '4', NULL, 'Infysky', '29abced1234f1z2', 'infysky@gmail.com', '3254353', 'sadashiv nagar, Belagavi, Karnataka', 'H.No 23/23 2nd main 5th cross sadashiv nagar', 'belgaum', '590001', 'Karnataka', 'India', 'H.No 23/23 2nd main 5th cross sadashiv nagar', 'belgaum', 590001, 'Karnataka', 'India', '2021-01-22', '../infysky_modules/feedback_login?regtype=1&reg=php,Java', 1, 1000.00, 100.00, 400.00, 3, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 07:32:24', '2021-01-22 07:56:34');

-- --------------------------------------------------------

--
-- Table structure for table `credit_purchase_data`
--

CREATE TABLE `credit_purchase_data` (
  `cr_id` int(20) NOT NULL,
  `cr_date` date NOT NULL,
  `cr_supplier` text NOT NULL,
  `cr_gstin` varchar(50) DEFAULT NULL,
  `cr_invoice_no` text NOT NULL,
  `cr_0a` float(10,2) DEFAULT NULL,
  `cr_0b` float(10,2) DEFAULT NULL,
  `cr_0c` float(10,2) DEFAULT NULL,
  `cr_0d` float(10,2) DEFAULT NULL,
  `cr_0e` float(10,2) DEFAULT NULL,
  `cr_5a` float(10,2) DEFAULT NULL,
  `cr_5b` float(10,2) DEFAULT NULL,
  `cr_5c` float(10,2) DEFAULT NULL,
  `cr_5d` float(10,2) DEFAULT NULL,
  `cr_5e` float(10,2) DEFAULT NULL,
  `cr_12a` float(10,2) DEFAULT NULL,
  `cr_12b` float(10,2) DEFAULT NULL,
  `cr_12c` float(10,2) DEFAULT NULL,
  `cr_12d` float(10,2) DEFAULT NULL,
  `cr_12e` float(10,2) DEFAULT NULL,
  `cr_18a` float(10,2) DEFAULT NULL,
  `cr_18b` float(10,2) DEFAULT NULL,
  `cr_18c` float(10,2) DEFAULT NULL,
  `cr_18d` float(10,2) DEFAULT NULL,
  `cr_18e` float(10,2) DEFAULT NULL,
  `cr_28a` float(10,2) DEFAULT NULL,
  `cr_28b` float(10,2) DEFAULT NULL,
  `cr_28c` float(10,2) DEFAULT NULL,
  `cr_28d` float(10,2) DEFAULT NULL,
  `cr_28e` float(10,2) DEFAULT NULL,
  `cr_total` float(10,2) NOT NULL,
  `cr_cgst` float(10,2) NOT NULL,
  `cr_sgst` float(10,2) NOT NULL,
  `cr_igst` float(10,2) DEFAULT NULL,
  `cr_graTotal` float(10,2) NOT NULL,
  `cr_credit` float(10,2) DEFAULT NULL,
  `cr_credit_amt` float(10,2) DEFAULT NULL,
  `cr_round` float(10,2) DEFAULT NULL,
  `cr_pay_amount` float(10,2) DEFAULT 0.00,
  `cr_company_id` int(10) NOT NULL,
  `cr_status` int(10) DEFAULT 0,
  `cr_user_name` varchar(100) DEFAULT NULL,
  `cr_user_email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `credit_purchase_table`
--

CREATE TABLE `credit_purchase_table` (
  `ct_id` int(20) NOT NULL,
  `ct_date` date NOT NULL,
  `ct_supplier` text NOT NULL,
  `ct_gstin` text DEFAULT NULL,
  `ct_invoice_no` text NOT NULL,
  `ct_product_name` text NOT NULL,
  `ct_hsn_sac` text NOT NULL,
  `ct_qty` int(20) DEFAULT NULL,
  `ct_sqft_sqmt` text DEFAULT NULL,
  `ct_rate` float(10,2) DEFAULT 0.00,
  `ct_cgst` float(10,2) DEFAULT 0.00,
  `ct_sgst` float(10,2) DEFAULT 0.00,
  `ct_igst` float(10,2) DEFAULT 0.00,
  `ct_gst` float(10,2) DEFAULT 0.00,
  `ct_basic_amt` float(10,2) DEFAULT 0.00,
  `ct_subtotal` float(10,2) DEFAULT 0.00,
  `ct_company_id` int(10) NOT NULL,
  `ct_status` int(10) DEFAULT 0,
  `ct_user_name` varchar(100) DEFAULT NULL,
  `ct_user_email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `customer_master`
--

CREATE TABLE `customer_master` (
  `cm_id` int(20) NOT NULL,
  `cm_name` text DEFAULT NULL,
  `cm_mobile_no` text DEFAULT NULL,
  `cm_email_id` text DEFAULT NULL,
  `cm_gstin_no` text DEFAULT NULL,
  `cm_address` text DEFAULT NULL,
  `cm_company_id` int(20) DEFAULT NULL,
  `cm_status` int(20) DEFAULT 0,
  `cm_user_name` varchar(255) DEFAULT NULL,
  `cm_user_email` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `customer_master`
--

INSERT INTO `customer_master` (`cm_id`, `cm_name`, `cm_mobile_no`, `cm_email_id`, `cm_gstin_no`, `cm_address`, `cm_company_id`, `cm_status`, `cm_user_name`, `cm_user_email`, `created_at`, `updated_at`) VALUES
(1, 'Karthik Hanasi', '9611860475', 'k@gmail.com', NULL, 'Ram Nagar', NULL, 0, 'Karthik', 'k@gmail.com', '2020-09-04 10:28:37', '2020-09-04 10:28:37'),
(2, 'Karthik Hanasi', '9611860465', 'k@gmail.com', NULL, 'Ram Nagar', NULL, 0, 'Karthik', 'k@gmail.com', '2020-09-04 10:31:28', '2020-09-04 10:31:28'),
(3, 'Sunita Patil', '9611865555', NULL, NULL, 'Ram Nagar', NULL, 0, 'Karthik', 'k@gmail.com', '2020-09-04 10:56:10', '2020-09-04 10:56:10');

-- --------------------------------------------------------

--
-- Table structure for table `customer_master_comp`
--

CREATE TABLE `customer_master_comp` (
  `cu_id` int(20) NOT NULL,
  `cu_date` date NOT NULL,
  `cu_controller_serialno` varchar(100) DEFAULT NULL,
  `cu_cus_name` varchar(255) DEFAULT NULL,
  `cu_product` varchar(255) DEFAULT NULL,
  `cu_mobile_no` varchar(25) DEFAULT NULL,
  `cu_gst_no` varchar(15) DEFAULT NULL,
  `cu_pan_no` varchar(10) DEFAULT NULL,
  `cu_bill_no` varchar(50) DEFAULT NULL,
  `cu_address` varchar(500) DEFAULT NULL,
  `cu_password` varchar(30) DEFAULT NULL,
  `cu_city` varchar(25) DEFAULT NULL,
  `cu_email_id` varchar(255) DEFAULT NULL,
  `cu_website` varchar(50) DEFAULT NULL,
  `cu_status` int(11) NOT NULL DEFAULT 0,
  `cu_user_name` varchar(100) DEFAULT NULL,
  `cu_user_email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `customer_master_comp`
--

INSERT INTO `customer_master_comp` (`cu_id`, `cu_date`, `cu_controller_serialno`, `cu_cus_name`, `cu_product`, `cu_mobile_no`, `cu_gst_no`, `cu_pan_no`, `cu_bill_no`, `cu_address`, `cu_password`, `cu_city`, `cu_email_id`, `cu_website`, `cu_status`, `cu_user_name`, `cu_user_email`, `created_at`, `updated_at`) VALUES
(1, '2020-07-04', 'dfgfdg', 'fdgfd', 'ggfg', '4343243243', NULL, NULL, 'rr122', 'fdgfdg', 'gfdg', 'fgfdg', NULL, 'sdsad', 0, 'Karthik', 'k@gmail.com', '2020-07-15 07:42:49', '2020-07-15 07:42:49'),
(2, '2020-09-04', '123456', 'Karthik Hanasi', 'Product Name 20X30', '9611860476', NULL, NULL, '001', 'Address', '2250', 'Belagavi', 'k@gmail.com', 'www.w3school.com', 0, 'Karthik', 'k@gmail.com', '2020-09-04 12:19:05', '2020-09-04 12:19:05');

-- --------------------------------------------------------

--
-- Table structure for table `damage_master`
--

CREATE TABLE `damage_master` (
  `dm_id` int(20) NOT NULL,
  `dm_component` varchar(255) NOT NULL,
  `dm_barcode_no` varchar(200) DEFAULT NULL,
  `dm_qty` int(20) NOT NULL,
  `dm_remarks` varchar(255) NOT NULL,
  `dm_status` int(11) NOT NULL DEFAULT 0,
  `dm_user_name` varchar(100) DEFAULT NULL,
  `dm_user_email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `debit_sale_data`
--

CREATE TABLE `debit_sale_data` (
  `db_id` int(20) NOT NULL,
  `db_sale_no` text DEFAULT NULL,
  `db_date` date DEFAULT NULL,
  `db_cus_name` text DEFAULT NULL,
  `db_gstin` text DEFAULT NULL,
  `db_mobile_no` text DEFAULT NULL,
  `db_address` text DEFAULT NULL,
  `db_transport_name` text DEFAULT NULL,
  `db_transport_vehicle_no` varchar(255) DEFAULT NULL,
  `db_cgst` float(10,2) DEFAULT NULL,
  `db_sgst` float(10,2) DEFAULT NULL,
  `db_igst` float(10,2) DEFAULT NULL,
  `db_sub_total` float(10,2) DEFAULT NULL,
  `db_grand_total` float(10,2) DEFAULT NULL,
  `db_round_off` text NOT NULL,
  `db_paid_amount` float(10,2) NOT NULL,
  `db_previous_balance` float(10,2) DEFAULT NULL,
  `db_status` int(10) DEFAULT 0,
  `db_company_id` int(10) NOT NULL,
  `db_user_name` varchar(100) DEFAULT NULL,
  `db_user_email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `debit_sale_data`
--

INSERT INTO `debit_sale_data` (`db_id`, `db_sale_no`, `db_date`, `db_cus_name`, `db_gstin`, `db_mobile_no`, `db_address`, `db_transport_name`, `db_transport_vehicle_no`, `db_cgst`, `db_sgst`, `db_igst`, `db_sub_total`, `db_grand_total`, `db_round_off`, `db_paid_amount`, `db_previous_balance`, `db_status`, `db_company_id`, `db_user_name`, `db_user_email`, `created_at`, `updated_at`) VALUES
(1, '001', '2020-09-04', 'Karthik Hanasi', NULL, '9611860465', 'Ram Nagar', 'Ram Nagar', 'Ram Nagar', 6.00, 6.00, 0.00, 100.00, 112.00, '', 0.00, 1050.00, 0, 0, 'Karthik', 'k@gmail.com', '2020-09-04 12:00:19', '2020-09-04 12:00:19');

-- --------------------------------------------------------

--
-- Table structure for table `debit_sale_table`
--

CREATE TABLE `debit_sale_table` (
  `dt_id` int(20) NOT NULL,
  `dt_date` date NOT NULL,
  `dt_cus_name` text NOT NULL,
  `dt_gstin` text DEFAULT NULL,
  `dt_sale_no` text DEFAULT NULL,
  `dt_particulars` text DEFAULT NULL,
  `dt_hsn` text DEFAULT NULL,
  `dt_qty` int(10) DEFAULT NULL,
  `dt_sqft_sqmt` text DEFAULT NULL,
  `dt_rate` float(10,2) DEFAULT 0.00,
  `dt_gst_rate` float(10,2) DEFAULT 0.00,
  `dt_cgst` float(10,2) DEFAULT 0.00,
  `dt_sgst` float(10,2) DEFAULT 0.00,
  `dt_igst` float(10,2) DEFAULT 0.00,
  `dt_amount` float(10,2) DEFAULT 0.00,
  `dt_company_id` int(20) NOT NULL,
  `dt_status` int(10) DEFAULT 0,
  `dt_user_name` varchar(100) DEFAULT NULL,
  `dt_user_email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `debit_sale_table`
--

INSERT INTO `debit_sale_table` (`dt_id`, `dt_date`, `dt_cus_name`, `dt_gstin`, `dt_sale_no`, `dt_particulars`, `dt_hsn`, `dt_qty`, `dt_sqft_sqmt`, `dt_rate`, `dt_gst_rate`, `dt_cgst`, `dt_sgst`, `dt_igst`, `dt_amount`, `dt_company_id`, `dt_status`, `dt_user_name`, `dt_user_email`, `created_at`, `updated_at`) VALUES
(1, '2020-09-04', 'Karthik Hanasi', NULL, '001', 'Product Name', '12345', 10, '0', 10.00, 0.00, 6.00, 6.00, 0.00, 100.00, 0, 0, 'Karthik', 'k@gmail.com', '2020-09-04 12:00:19', '2020-09-04 12:00:19');

-- --------------------------------------------------------

--
-- Table structure for table `department_master`
--

CREATE TABLE `department_master` (
  `dp_id` int(20) NOT NULL,
  `dp_higher_education` varchar(100) NOT NULL,
  `dp_department_name` varchar(100) NOT NULL,
  `dp_status` int(5) NOT NULL DEFAULT 0,
  `dp_user_name` varchar(100) NOT NULL,
  `dp_user_email` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `department_master`
--

INSERT INTO `department_master` (`dp_id`, `dp_higher_education`, `dp_department_name`, `dp_status`, `dp_user_name`, `dp_user_email`, `created_at`, `updated_at`) VALUES
(1, 'DIPLOMA', 'Computer Science', 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-04-19 05:50:30', '2020-04-19 05:50:30'),
(2, 'PG', 'physics', 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-04-20 05:36:34', '2020-04-20 05:36:34'),
(3, 'UG', 'Mechanical', 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-04-20 05:37:18', '2020-04-20 05:37:18'),
(4, 'DIPLOMA', 'ENC1', 1, 'Karthik H', 'snehapatil123@gmail.com', '2020-05-05 04:42:05', '2020-05-05 04:42:25');

-- --------------------------------------------------------

--
-- Table structure for table `department_master_hrms`
--

CREATE TABLE `department_master_hrms` (
  `dp_id` int(20) NOT NULL,
  `dp_department` varchar(2555) NOT NULL,
  `dp_department_code` varchar(255) NOT NULL,
  `dp_status` int(5) NOT NULL DEFAULT 0,
  `dp_user_name` varchar(100) NOT NULL,
  `dp_user_email` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `department_master_hrms`
--

INSERT INTO `department_master_hrms` (`dp_id`, `dp_department`, `dp_department_code`, `dp_status`, `dp_user_name`, `dp_user_email`, `created_at`, `updated_at`) VALUES
(1, 'IOT embedded', 'DP-1', 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 04:15:25', '2021-01-22 04:15:25'),
(2, 'Software Department', 'DP-2', 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 04:15:47', '2021-01-22 04:15:47'),
(3, 'Lift Management and Marketing', 'DP-3', 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 04:16:08', '2021-01-22 04:16:08'),
(4, 'Marketing', 'DP-4', 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 04:16:16', '2021-01-22 04:16:22'),
(5, 'Mechanical Engineering', 'DP-5', 0, 'HR', 'hr@gmail.com', '2022-07-03 12:19:29', '2022-07-03 12:19:29');

-- --------------------------------------------------------

--
-- Table structure for table `designation_level`
--

CREATE TABLE `designation_level` (
  `dl_id` int(20) NOT NULL,
  `dl_name` varchar(255) NOT NULL,
  `dl_number` int(10) NOT NULL,
  `dl_code` varchar(255) NOT NULL,
  `dl_status` int(5) NOT NULL DEFAULT 0,
  `dl_user_name` varchar(100) DEFAULT NULL,
  `dl_user_email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `designation_level`
--

INSERT INTO `designation_level` (`dl_id`, `dl_name`, `dl_number`, `dl_code`, `dl_status`, `dl_user_name`, `dl_user_email`, `created_at`, `updated_at`) VALUES
(1, 'First Level', 1, 'DL-1', 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 04:29:30', '2021-01-22 04:29:30'),
(2, 'Second Level', 2, 'DL-2', 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 04:29:41', '2021-01-22 04:29:41'),
(3, 'Third Level', 3, 'DL-3', 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 04:29:56', '2021-01-22 04:30:00'),
(4, 'Four Level', 4, 'DL-4', 0, 'HR', 'hr@gmail.com', '2022-07-03 12:25:52', '2022-07-03 12:26:50');

-- --------------------------------------------------------

--
-- Table structure for table `designation_master`
--

CREATE TABLE `designation_master` (
  `dm_id` int(255) NOT NULL,
  `dm_department` varchar(255) NOT NULL,
  `dm_designation` varchar(255) NOT NULL,
  `dm_designation_code` varchar(255) NOT NULL,
  `dm_level` varchar(255) NOT NULL,
  `dm_level_no` int(11) NOT NULL DEFAULT 0,
  `dm_status` int(5) NOT NULL DEFAULT 0,
  `dm_user_name` varchar(100) NOT NULL,
  `dm_user_email` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `designation_master`
--

INSERT INTO `designation_master` (`dm_id`, `dm_department`, `dm_designation`, `dm_designation_code`, `dm_level`, `dm_level_no`, `dm_status`, `dm_user_name`, `dm_user_email`, `created_at`, `updated_at`) VALUES
(1, 'IOT embedded', 'software engineer', 'DS-1', 'First Level', 0, 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 04:38:02', '2021-01-22 04:38:02'),
(2, 'IOT embedded', 'Lead', 'DS-2', 'First Level', 0, 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 04:38:29', '2021-01-22 04:38:29'),
(3, 'Software Department', 'software engineer', 'DS-3', 'Second Level', 0, 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 05:34:21', '2021-01-22 06:00:58'),
(4, 'Software Department', 'Lead', 'DS-4', 'First Level', 0, 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 05:34:53', '2021-01-22 05:34:53'),
(5, 'Lift Management and Marketing', 'Marketing Manager', 'DS-5', 'First Level', 0, 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 05:35:19', '2021-01-22 05:35:28'),
(6, 'Mechanical Engineering', 'Senior Professor', 'DS-6', 'First Level', 0, 0, 'HR', 'hr@gmail.com', '2022-07-03 12:20:37', '2022-07-03 12:20:37');

-- --------------------------------------------------------

--
-- Table structure for table `district_master`
--

CREATE TABLE `district_master` (
  `dt_id` int(10) NOT NULL,
  `dt_country_name` varchar(100) NOT NULL,
  `dt_state_name` varchar(100) NOT NULL,
  `dt_district_name` varchar(100) NOT NULL,
  `dt_status` int(5) DEFAULT 0,
  `dt_user_name` varchar(100) NOT NULL,
  `dt_user_email` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `employee_master`
--

CREATE TABLE `employee_master` (
  `em_id` int(255) NOT NULL,
  `em_code` varchar(50) NOT NULL,
  `em_department` varchar(255) NOT NULL,
  `em_designation` varchar(255) NOT NULL,
  `em_first_name` varchar(30) NOT NULL,
  `em_middle_name` varchar(255) DEFAULT NULL,
  `em_last_name` varchar(30) NOT NULL,
  `em_gender` varchar(50) NOT NULL,
  `em_education` varchar(255) NOT NULL,
  `em_dob` date NOT NULL,
  `em_doj` date NOT NULL,
  `em_mobile_no` bigint(100) NOT NULL,
  `em_alternate_mobile_no` bigint(100) DEFAULT NULL,
  `em_landline_no` bigint(13) DEFAULT NULL,
  `em_permanent_address` varchar(1000) NOT NULL,
  `em_corresponding_address` varchar(1000) DEFAULT NULL,
  `em_email_id` varchar(100) NOT NULL,
  `em_designation_level` int(255) DEFAULT NULL,
  `em_status` int(5) NOT NULL DEFAULT 0,
  `em_user_name` varchar(100) NOT NULL,
  `em_user_email` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `employee_master`
--

INSERT INTO `employee_master` (`em_id`, `em_code`, `em_department`, `em_designation`, `em_first_name`, `em_middle_name`, `em_last_name`, `em_gender`, `em_education`, `em_dob`, `em_doj`, `em_mobile_no`, `em_alternate_mobile_no`, `em_landline_no`, `em_permanent_address`, `em_corresponding_address`, `em_email_id`, `em_designation_level`, `em_status`, `em_user_name`, `em_user_email`, `created_at`, `updated_at`) VALUES
(1, 'EM-1', 'Mechanical Engineering', 'Senior Professor', 'Nikita', 'C', 'Arukar', 'Female', 'MCA', '2005-04-06', '2022-06-27', 9856666666, NULL, NULL, 'Address', 'Address', 'nikita@gmail.com', 1, 0, 'HR', 'hr@gmail.com', '2022-07-03 12:22:14', '2022-07-03 12:22:14');

-- --------------------------------------------------------

--
-- Table structure for table `employment_master`
--

CREATE TABLE `employment_master` (
  `el_id` int(20) NOT NULL,
  `el_employment_type` varchar(255) NOT NULL,
  `el_created_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `event_master`
--

CREATE TABLE `event_master` (
  `ev_id` int(20) NOT NULL,
  `ev_name` varchar(255) NOT NULL,
  `ev_description` varchar(255) NOT NULL,
  `ev_start_date` date NOT NULL,
  `ev_start_time` varchar(255) NOT NULL,
  `ev_end_date` date NOT NULL,
  `ev_end_time` varchar(255) NOT NULL,
  `ev_location` varchar(255) NOT NULL,
  `ev_members` varchar(255) NOT NULL,
  `ev_message` text DEFAULT NULL,
  `ev_user` varchar(200) NOT NULL,
  `ev_status` int(11) NOT NULL,
  `ev_created_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `feedback_data`
--

CREATE TABLE `feedback_data` (
  `fd_id` int(10) NOT NULL,
  `fd_reg_type` varchar(100) DEFAULT NULL,
  `fd_reg_date` varchar(255) NOT NULL,
  `fd_reg_course` varchar(100) DEFAULT NULL,
  `fd_stu_name` varchar(100) DEFAULT NULL,
  `fd_stu_mobile` varchar(100) DEFAULT NULL,
  `fd_stu_email` varchar(100) DEFAULT NULL,
  `fd_stu_college` varchar(255) DEFAULT NULL,
  `fd_question` varchar(255) DEFAULT NULL,
  `fd_option1` varchar(100) DEFAULT NULL,
  `fd_comment` varchar(255) DEFAULT NULL,
  `fd_status` int(10) DEFAULT 0,
  `fd_user_name` varchar(100) DEFAULT NULL,
  `fd_user_email` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `forgot_password`
--

CREATE TABLE `forgot_password` (
  `fp_id` int(20) NOT NULL,
  `fp_email_id` varchar(255) NOT NULL,
  `fp_otp` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `gst`
--

CREATE TABLE `gst` (
  `gst_id` int(20) NOT NULL,
  `gst_name` text NOT NULL,
  `gst_company_id` int(10) DEFAULT NULL,
  `gst_status` int(10) DEFAULT 0,
  `gst_user_name` varchar(255) DEFAULT NULL,
  `gst_user_email` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `gst`
--

INSERT INTO `gst` (`gst_id`, `gst_name`, `gst_company_id`, `gst_status`, `gst_user_name`, `gst_user_email`, `created_at`, `updated_at`) VALUES
(1, '0', NULL, 0, 'Karthik', 'k@gmail.com', '2020-09-04 10:46:36', '2020-09-04 10:46:36'),
(2, '5', NULL, 0, 'Karthik', 'k@gmail.com', '2020-09-04 10:47:28', '2020-09-04 10:47:28'),
(3, '12', NULL, 0, 'Karthik', 'k@gmail.com', '2020-09-04 10:50:28', '2020-09-04 10:50:28'),
(4, '18', NULL, 0, 'Karthik', 'k@gmail.com', '2020-09-04 10:50:46', '2020-09-04 10:50:46'),
(5, '28', NULL, 0, 'Karthik', 'k@gmail.com', '2020-09-04 10:50:51', '2020-09-04 10:50:51');

-- --------------------------------------------------------

--
-- Table structure for table `holiday_master`
--

CREATE TABLE `holiday_master` (
  `lh_id` int(20) NOT NULL,
  `lh_occasion` varchar(255) NOT NULL,
  `lh_date` varchar(255) NOT NULL,
  `lh_day` varchar(255) NOT NULL,
  `lh_status` int(5) NOT NULL DEFAULT 0,
  `lh_user_name` varchar(100) NOT NULL,
  `lh_user_email` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `holiday_master`
--

INSERT INTO `holiday_master` (`lh_id`, `lh_occasion`, `lh_date`, `lh_day`, `lh_status`, `lh_user_name`, `lh_user_email`, `created_at`, `updated_at`) VALUES
(1, 'Republic Day', '2021-01-26', 'Tuesday', 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 04:18:19', '2021-01-22 04:18:19'),
(2, 'Maha Shivratri', '2021-03-11', 'Thursday', 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 04:24:15', '2021-01-22 04:24:15'),
(3, 'Good Friday', '2021-04-02', 'Friday', 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 04:24:39', '2021-01-22 04:24:39'),
(4, 'Ugadi (Gudi Padwa)', '2021-04-13', 'Tuesday', 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 04:25:04', '2021-01-22 04:25:04'),
(5, 'Labour Day', '2021-05-01', 'Saturday', 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 04:25:28', '2021-01-22 04:25:28'),
(6, 'Indian Independence Day', '2021-08-15', 'Sunday', 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 04:25:52', '2021-01-22 04:25:52'),
(7, 'Ganesh Chaturthi', '2021-09-10', 'Friday', 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 04:26:17', '2021-01-22 04:26:17'),
(8, 'Gandhi Jayanti', '2021-10-02', 'Saturday', 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 04:26:33', '2021-01-22 04:26:33'),
(9, 'Dussehra', '2021-10-15', 'Friday', 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 04:27:13', '2021-01-22 04:27:13'),
(10, 'Karnataka Rajyotsava', '2021-11-01', 'Monday', 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 04:27:32', '2021-01-22 04:27:32'),
(11, 'Diwali', '2021-11-04', 'Thursday', 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 04:27:57', '2021-01-22 04:27:57'),
(12, 'Christmas Day', '2021-12-25', 'Saturday', 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 04:28:17', '2021-01-22 04:28:27'),
(13, 'Deepavali', '2022-07-03', 'Sunday', 0, 'HR', 'hr@gmail.com', '2022-07-03 12:30:21', '2022-07-03 12:30:21');

-- --------------------------------------------------------

--
-- Table structure for table `holiday_select`
--

CREATE TABLE `holiday_select` (
  `hs_id` int(20) NOT NULL,
  `hs_holiday` varchar(100) NOT NULL,
  `hs_status` int(5) NOT NULL,
  `hs_day` varchar(100) NOT NULL,
  `hs_user_name` varchar(100) DEFAULT NULL,
  `hs_user_email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `holiday_select`
--

INSERT INTO `holiday_select` (`hs_id`, `hs_holiday`, `hs_status`, `hs_day`, `hs_user_name`, `hs_user_email`, `created_at`, `updated_at`) VALUES
(1, '0', 0, 'Sunday', NULL, NULL, '2019-03-15 01:33:20', '2022-07-03 12:31:23'),
(2, '1', 0, 'Monday', NULL, NULL, '2019-03-15 01:33:20', '2020-05-25 21:35:00'),
(3, '2', 0, 'Tuesday', NULL, NULL, '2019-03-15 01:33:20', '2019-03-15 01:33:20'),
(4, '3', 0, 'Wednesday', NULL, NULL, '2019-03-15 01:33:20', '2020-05-25 21:27:41'),
(5, '4', 0, 'Thursday', NULL, NULL, '2019-03-15 01:33:20', '2019-03-15 01:33:20'),
(6, '5', 0, 'Friday', NULL, NULL, '2019-03-15 01:33:20', '2019-03-15 01:33:20'),
(7, '6', 0, 'Saturday', NULL, NULL, '2019-03-15 01:33:20', '2019-03-15 01:33:20');

-- --------------------------------------------------------

--
-- Table structure for table `internship_payment`
--

CREATE TABLE `internship_payment` (
  `ipay_id` int(10) NOT NULL,
  `ipay_ig_id` varchar(100) DEFAULT NULL,
  `ipay_payment_mode` varchar(100) DEFAULT NULL,
  `ipay_transaction_id` varchar(100) DEFAULT NULL,
  `ipay_pay_date` date DEFAULT NULL,
  `ipay_amount` float(10,2) DEFAULT NULL,
  `ipay_pay_image` varchar(100) DEFAULT NULL,
  `ipay_status` int(5) NOT NULL DEFAULT 0,
  `ipay_user_name` varchar(100) DEFAULT NULL,
  `ipay_user_email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `internship_payment`
--

INSERT INTO `internship_payment` (`ipay_id`, `ipay_ig_id`, `ipay_payment_mode`, `ipay_transaction_id`, `ipay_pay_date`, `ipay_amount`, `ipay_pay_image`, `ipay_status`, `ipay_user_name`, `ipay_user_email`, `created_at`, `updated_at`) VALUES
(1, '1', NULL, NULL, NULL, NULL, 'NoImage', 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-04-20 06:00:01', '2020-04-20 06:00:01'),
(2, '2', 'Google Pay', 'df3455', '2020-04-09', 350.00, 'http://localhost/registration/uploaded-images/internship/payment/INFIR02.jpg.jpg', 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-04-20 06:07:40', '2020-04-20 06:07:40'),
(3, '3', 'Phone Pay', 'f4334', '2020-04-20', 50.00, 'http://localhost/registration/uploaded-images/internship/payment/INFIR03.jpg.jpg', 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-04-20 06:21:29', '2020-04-20 06:21:29'),
(4, '3', 'Google Pay', 'g645', '2020-04-15', 10.00, 'http://localhost/registration/uploaded-images/internship/payment/INFCR03Update.png', 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-04-20 06:22:40', '2020-04-20 06:22:40'),
(5, '3', 'Google Pay', '-', '2020-04-27', 5.00, 'http://localhost/registration/uploaded-images/internship/payment/INFIR05Update.jpg', 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-04-27 02:28:16', '2020-04-27 07:11:00'),
(6, '4', 'Google Pay', '-', '2020-05-06', 50000.00, 'http://localhost/registration/uploaded-images/internship/payment/INFIR04.jpg.jpg', 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-05-06 03:56:39', '2020-05-06 03:56:39'),
(7, '5', NULL, NULL, NULL, NULL, 'NoImage', 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-05-07 06:19:19', '2020-05-07 06:19:19'),
(8, '5', 'Google Pay', '-', '2020-05-07', 10.00, 'http://localhost/registration/uploaded-images/internship/payment/INFIR05.jpg.jpg', 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-05-07 06:23:22', '2020-05-07 06:23:22'),
(9, '5', 'Google Pay', '-', '2020-05-07', 10.00, 'http://localhost/registration/uploaded-images/internship/payment/INFIR05.jpg.jpg', 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-05-07 06:26:03', '2020-05-07 06:26:03'),
(10, '3', 'Google Pay', '43534', '2020-09-07', 10.00, 'http://localhost/registration/uploaded-images/internship/payment/INFIR03Update.jpg', 0, 'regEmployee', 'reg@gmail.com', '2020-09-07 07:37:22', '2020-09-07 07:37:22'),
(11, '5', 'Google Pay', '343432', '2020-09-07', 20.00, '../infysky_modules/uploaded-images/internship/payment/INFIR011Update.jpg', 0, 'regEmployee', 'reg@gmail.com', '2020-09-07 07:54:39', '2020-09-07 11:25:28'),
(12, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, '2021-01-22 07:55:00', '2021-01-22 07:55:00'),
(13, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, '2021-01-22 07:56:07', '2021-01-22 07:56:07'),
(14, '6', 'Google Pay', 'sfsd33434', '2021-01-22', 100.00, '../infysky_modules/uploaded-images/internship/payment/INFCR06Update.jpg', 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 08:00:40', '2021-01-22 08:00:40'),
(15, '6', 'Google Pay', 'sfsd33434', '2021-01-23', 100.00, '../infysky_modules/uploaded-images/internship/payment/INFCR06Update.jpg', 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-23 07:55:50', '2021-01-23 07:55:50');

-- --------------------------------------------------------

--
-- Table structure for table `internship_reg`
--

CREATE TABLE `internship_reg` (
  `in_id` int(20) NOT NULL,
  `in_reg_id` varchar(100) DEFAULT NULL,
  `in_student_fullname` varchar(100) NOT NULL,
  `in_stu_email` varchar(100) NOT NULL,
  `in_stu_phone_no` varchar(100) DEFAULT NULL,
  `in_stu_photo` varchar(100) DEFAULT NULL,
  `in_field_name` varchar(100) DEFAULT NULL,
  `in_internship_plan` varchar(255) NOT NULL,
  `in_clg_name` varchar(255) DEFAULT NULL,
  `in_department` varchar(100) NOT NULL,
  `in_semester` varchar(100) NOT NULL,
  `in_company_name` varchar(255) DEFAULT NULL,
  `in_gstin` varchar(100) DEFAULT NULL,
  `in_email` varchar(255) DEFAULT NULL,
  `in_contact` varchar(100) DEFAULT NULL,
  `in_company_address` varchar(255) DEFAULT NULL,
  `in_area` varchar(100) NOT NULL,
  `in_city` varchar(100) NOT NULL,
  `in_pincode` int(10) NOT NULL,
  `in_state` varchar(100) NOT NULL,
  `in_country` varchar(100) NOT NULL,
  `in_per_area` varchar(100) NOT NULL,
  `in_per_city` varchar(100) NOT NULL,
  `in_per_pincode` int(10) NOT NULL,
  `in_per_state` varchar(100) NOT NULL,
  `in_per_country` varchar(100) NOT NULL,
  `in_duration` varchar(100) NOT NULL,
  `in_reg_date` date NOT NULL,
  `in_feedback_link` varchar(255) DEFAULT NULL,
  `in_reg_status` int(5) NOT NULL,
  `in_total_fees` varchar(100) DEFAULT NULL,
  `in_fees_paid` varchar(100) DEFAULT NULL,
  `in_fees_bal` varchar(100) DEFAULT NULL,
  `in_status` int(5) NOT NULL DEFAULT 0,
  `in_user_name` varchar(100) NOT NULL,
  `in_user_email` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `internship_reg`
--

INSERT INTO `internship_reg` (`in_id`, `in_reg_id`, `in_student_fullname`, `in_stu_email`, `in_stu_phone_no`, `in_stu_photo`, `in_field_name`, `in_internship_plan`, `in_clg_name`, `in_department`, `in_semester`, `in_company_name`, `in_gstin`, `in_email`, `in_contact`, `in_company_address`, `in_area`, `in_city`, `in_pincode`, `in_state`, `in_country`, `in_per_area`, `in_per_city`, `in_per_pincode`, `in_per_state`, `in_per_country`, `in_duration`, `in_reg_date`, `in_feedback_link`, `in_reg_status`, `in_total_fees`, `in_fees_paid`, `in_fees_bal`, `in_status`, `in_user_name`, `in_user_email`, `created_at`, `updated_at`) VALUES
(1, 'INFIR01', 'Sonali kulkarni', 'sk12346@gmail.com', '1223445555', 'http://localhost/registration/uploaded-images/internship/student-photo/INFIR01Update.png', 'Python', 'PHP is a server side scripting language. that is used to develop Static websites or Dynamic websites or Web applications. PHP stands for Hypertext Pre-processor', 'Jyoti P.U College', 'Computer Science', '2', 'Infysky', '29abced1234f1z2', 'infysky@gmail.com', '3254353', 'sadashiv nagar, Belagavi, Karnataka', 'H.No.266 Halga', 'Belgaum', 234567, 'Karnataka', 'India', 'H.No.266 Halga', 'Belgaum', 234567, 'Karnataka', 'India', '6', '2020-04-03', NULL, 1, NULL, NULL, NULL, 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-04-20 06:00:02', '2020-05-07 06:31:39'),
(2, 'INFIR02', 'Chinmay Ketkar', 'cg234@gmail.com', '12341', 'http://localhost/registration/uploaded-images/internship/student-photo/INFIR02Update.jpg', 'Python', 'PHP is a popular general-purpose scripting language that is especially suited to web', 'Maratha Mandal Palytechnic, Belgaum', '', '', '', '', '', '', '', 'Nartaki Chowk Samarth Nagar', 'Belgaum', 456735, 'Karnataka', 'India', 'Nartaki Chowk Samarth Nagar', 'Belgaum', 456735, 'Karnataka', 'India', '3', '2020-04-25', NULL, 3, '350', '350', '0', 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-04-20 06:07:40', '2020-04-27 01:33:02'),
(3, 'INFIR03', 'Janhavi pradhan', 'jp123456@gmail.com', '3456734234', 'http://localhost/registration/uploaded-images/internship/student-photo/INFIR03Update.jpg', 'Python', 'PHP is a popular general-purpose scripting language that is especially suited to web', 'Maratha Mandal Palytechnic, Belgaum', '', '', 'Infysky', '29abced1234f1z2', 'infysky@gmail.com', '3254353', 'sadashiv nagar, Belagavi, Karnataka', 'plot no.12 swargate pune', 'pune', 345678, 'Maharashtra', 'India', 'plot no.12 swargate pune', 'pune', 345678, 'Maharashtra', 'India', '3', '2020-04-07', NULL, 2, '100', '95', '5', 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-04-20 06:21:29', '2020-09-07 07:37:22'),
(4, 'INFIR04', 'Karthik Hanasi', 'karthikhanasi123@gmail.com', '9611860475', 'http://localhost/registration/uploaded-images/internship/student-photo/INFIR04.jpg', 'Python', '2 weeks Plan', 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '1', 'Infysky', '29abced1234f1z2', 'infysky@gmail.com', '3254353', 'sadashiv nagar, Belagavi, Karnataka', 'H.No-1499', 'BELAGAVI', 590010, 'KARNATAKA', 'INDIA', 'H.No-1499', 'BELAGAVI', 590010, 'KARNATAKA', 'INDIA', '5', '2020-05-06', NULL, 3, '50000', '50000', '0', 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-05-06 03:56:39', '2020-05-07 06:18:20'),
(5, 'INFIR05', 'sad', 'asd@gmail.com', '3243234342', '../infysky_modules/uploaded-images/internship/student-photo/INFIR05Update.jpg', 'Python', 'dfgdg', 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '7', 'Infysky', '29abced1234f1z2', 'infysky@gmail.com', '3254353', 'sadashiv nagar, Belagavi, Karnataka', 'df', 'df', 345345, 'dfg', 'df', 'df', 'df', 345345, 'dfg', 'df', '2', '2020-05-07', NULL, 2, '100', '20', '80', 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-05-07 06:26:03', '2020-09-07 11:24:09'),
(6, 'INFIR06', 'Sneha Patil', 'sneha.patil@infysky.com', '9986520615', '../infysky_modules/uploaded-images/internship/student-photo/INFIR06.jpg', 'php', 'An internship is a program offered by an employer that provides potential employees with work experience. Internships are typically targeted towards students, who work between one-and-four months at their chosen company to gain practical on-the-job or res', 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '4', 'Infysky', '29abced1234f1z2', 'infysky@gmail.com', '3254353', 'sadashiv nagar, Belagavi, Karnataka', 'H.No 23/23 2nd main 5th cross sadashiv nagar', 'belgaum', 590001, 'Karnataka', 'India', 'H.No 23/23 2nd main 5th cross sadashiv nagar', 'belgaum', 590001, 'Karnataka', 'India', '2 weeks', '2021-01-22', '../infysky_modules/feedback_login?regtype=2&reg=php', 1, '1000', '100', '800', 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 07:56:07', '2021-01-23 07:55:50');

-- --------------------------------------------------------

--
-- Table structure for table `invoice`
--

CREATE TABLE `invoice` (
  `in_id` int(20) NOT NULL,
  `in_date` date NOT NULL,
  `in_supplier` varchar(255) NOT NULL,
  `in_invoice_no` varchar(255) NOT NULL,
  `in_0a` float(10,2) NOT NULL,
  `in_0b` float(10,2) NOT NULL,
  `in_0c` float(10,2) NOT NULL,
  `in_0d` float(10,2) NOT NULL,
  `in_0e` float(10,2) NOT NULL,
  `in_5a` float(10,2) NOT NULL,
  `in_5b` float(10,2) NOT NULL,
  `in_5c` float(10,2) NOT NULL,
  `in_5d` float(10,2) NOT NULL,
  `in_5e` float(10,2) NOT NULL,
  `in_12a` float(10,2) NOT NULL,
  `in_12b` float(10,2) NOT NULL,
  `in_12c` float(10,2) NOT NULL,
  `in_12d` float(10,2) NOT NULL,
  `in_12e` float(10,2) NOT NULL,
  `in_18a` float(10,2) NOT NULL,
  `in_18b` float(10,2) NOT NULL,
  `in_18c` float(10,2) NOT NULL,
  `in_18d` float(10,2) NOT NULL,
  `in_18e` float(10,2) NOT NULL,
  `in_28a` float(10,2) NOT NULL,
  `in_28b` float(10,2) NOT NULL,
  `in_28c` float(10,2) NOT NULL,
  `in_28d` float(10,2) NOT NULL,
  `in_28e` float(10,2) NOT NULL,
  `in_total` float(10,2) NOT NULL,
  `in_cgst` float(10,2) NOT NULL,
  `in_sgst` float(10,2) NOT NULL,
  `in_disc` float(10,2) NOT NULL,
  `in_graTotal` float(10,2) NOT NULL,
  `in_credit` varchar(255) NOT NULL,
  `in_credit_amt` float(10,2) DEFAULT NULL,
  `in_round` varchar(255) NOT NULL,
  `in_created_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `invoice_table`
--

CREATE TABLE `invoice_table` (
  `it_id` int(20) NOT NULL,
  `it_date` date NOT NULL,
  `it_supplier` varchar(255) NOT NULL,
  `it_invoice_no` varchar(50) NOT NULL,
  `it_product` varchar(255) NOT NULL,
  `it_batch_no` varchar(255) NOT NULL,
  `it_expiry` varchar(5) NOT NULL,
  `it_qty` int(25) UNSIGNED NOT NULL,
  `it_free` int(255) NOT NULL,
  `it_rate` float(10,2) NOT NULL,
  `it_mrp` float(10,2) NOT NULL,
  `it_discount` float(10,2) NOT NULL,
  `it_cgst` float(10,2) NOT NULL,
  `it_sgst` float(10,2) NOT NULL,
  `it_igst` float(10,2) NOT NULL,
  `it_gst` float(10,2) NOT NULL,
  `it_basic_amt` float(10,2) NOT NULL,
  `it_subtotal` float(10,2) NOT NULL,
  `it_created_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `job_application`
--

CREATE TABLE `job_application` (
  `ja_id` int(20) NOT NULL,
  `ja_job_code` varchar(100) NOT NULL,
  `ja_date_time` varchar(100) NOT NULL,
  `ja_name` varchar(200) NOT NULL,
  `ja_mobile_no` bigint(20) NOT NULL,
  `ja_email_id` varchar(100) NOT NULL,
  `ja_skills` varchar(255) NOT NULL,
  `ja_experience` varchar(255) NOT NULL,
  `ja_cv` varchar(255) NOT NULL,
  `ja_created_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `job_post`
--

CREATE TABLE `job_post` (
  `jp_id` int(20) NOT NULL,
  `jp_job_code` varchar(255) NOT NULL,
  `jp_link` varchar(255) NOT NULL,
  `jp_title` varchar(100) NOT NULL,
  `jp_employment_type` varchar(200) NOT NULL,
  `jp_qualification` varchar(255) NOT NULL,
  `jp_job_description` varchar(500) NOT NULL,
  `jp_experience` varchar(100) NOT NULL,
  `jp_salary` varchar(100) NOT NULL,
  `jp_location` varchar(100) NOT NULL,
  `jp_skills` varchar(250) NOT NULL,
  `jp_created_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `leave_balance_master`
--

CREATE TABLE `leave_balance_master` (
  `lb_id` int(20) NOT NULL,
  `lb_email` varchar(255) NOT NULL,
  `lb_designation` varchar(255) NOT NULL,
  `lb_leave_type` varchar(255) NOT NULL,
  `lb_short` varchar(10) NOT NULL,
  `lb_leave_balance` float(10,2) UNSIGNED NOT NULL,
  `lb_status` int(5) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `leave_balance_master`
--

INSERT INTO `leave_balance_master` (`lb_id`, `lb_email`, `lb_designation`, `lb_leave_type`, `lb_short`, `lb_leave_balance`, `lb_status`, `created_at`, `updated_at`) VALUES
(1, 'sunita.patil@infysky.com', 'software engineer', 'Sick leave', 'SL', 10.00, 0, '2021-01-22 10:11:44', '2021-01-22 10:11:44'),
(2, 'sunita.patil@infysky.com', 'software engineer', 'Casual leave', 'CL', 10.00, 0, '2021-01-22 10:11:44', '2021-01-22 10:11:44'),
(3, 'sunita.patil@infysky.com', 'software engineer', 'Paid leave', 'PL', 5.00, 0, '2021-01-22 10:11:44', '2021-01-22 10:11:44'),
(4, 'sunita.patil@infysky.com', 'software engineer', 'Sick leave', 'SL', 10.00, 0, '2021-01-22 10:14:51', '2021-01-22 10:14:51'),
(5, 'sunita.patil@infysky.com', 'software engineer', 'Casual leave', 'CL', 10.00, 0, '2021-01-22 10:14:51', '2021-01-22 10:14:51'),
(6, 'sunita.patil@infysky.com', 'software engineer', 'Paid leave', 'PL', 5.00, 0, '2021-01-22 10:14:51', '2021-01-22 10:14:51'),
(7, 'sunita.patil@infysky.com', 'software engineer', 'Sick leave', 'SL', 10.00, 0, '2021-01-22 10:22:33', '2021-01-22 10:22:33'),
(8, 'sunita.patil@infysky.com', 'software engineer', 'Casual leave', 'CL', 10.00, 0, '2021-01-22 10:22:33', '2021-01-22 10:22:33'),
(9, 'sunita.patil@infysky.com', 'software engineer', 'Paid leave', 'PL', 5.00, 0, '2021-01-22 10:22:33', '2021-01-22 10:22:33'),
(10, 'sneha.patil@infysky.com', 'software engineer', 'Sick leave', 'SL', 4.00, 0, '2021-01-22 11:07:59', '2021-01-22 11:56:12'),
(11, 'sneha.patil@infysky.com', 'software engineer', 'Casual leave', 'CL', 10.00, 0, '2021-01-22 11:07:59', '2021-01-22 11:07:59'),
(12, 'sneha.patil@infysky.com', 'software engineer', 'Paid leave', 'PL', 5.00, 0, '2021-01-22 11:07:59', '2021-01-22 11:07:59'),
(13, 'trupti.hongekar@infysky.com', 'software engineer', 'Sick leave', 'SL', 10.00, 0, '2021-01-22 11:11:02', '2021-01-22 11:11:02'),
(14, 'trupti.hongekar@infysky.com', 'software engineer', 'Casual leave', 'CL', 10.00, 0, '2021-01-22 11:11:02', '2021-01-22 11:11:02'),
(15, 'trupti.hongekar@infysky.com', 'software engineer', 'Paid leave', 'PL', 5.00, 0, '2021-01-22 11:11:03', '2021-01-22 11:11:03'),
(16, 'preeti.kumari@infysky.com', 'software engineer', 'Sick leave', 'SL', 10.00, 0, '2021-01-22 11:13:04', '2021-01-22 11:13:04'),
(17, 'preeti.kumari@infysky.com', 'software engineer', 'Casual leave', 'CL', 10.00, 0, '2021-01-22 11:13:04', '2021-01-22 11:13:04'),
(18, 'preeti.kumari@infysky.com', 'software engineer', 'Paid leave', 'PL', 5.00, 0, '2021-01-22 11:13:04', '2021-01-22 11:13:04'),
(19, 'priyanka.patil@infysky.com', 'software engineer', 'Sick leave', 'SL', 10.00, 0, '2021-01-22 11:15:11', '2021-01-22 11:15:11'),
(20, 'priyanka.patil@infysky.com', 'software engineer', 'Casual leave', 'CL', 10.00, 0, '2021-01-22 11:15:11', '2021-01-22 11:15:11'),
(21, 'priyanka.patil@infysky.com', 'software engineer', 'Paid leave', 'PL', 5.00, 0, '2021-01-22 11:15:11', '2021-01-22 11:15:11'),
(22, 'akshata.tallur@infysky.com', 'software engineer', 'Sick leave', 'SL', 10.00, 0, '2021-01-22 11:18:24', '2021-01-22 11:18:24'),
(23, 'akshata.tallur@infysky.com', 'software engineer', 'Casual leave', 'CL', 10.00, 0, '2021-01-22 11:18:24', '2021-01-22 11:18:24'),
(24, 'akshata.tallur@infysky.com', 'software engineer', 'Paid leave', 'PL', 5.00, 0, '2021-01-22 11:18:24', '2021-01-22 11:18:24'),
(25, 'ravi.maled@infysky.com', 'Marketing Manager', 'Sick leave', 'SL', 10.00, 0, '2021-01-22 11:20:53', '2021-01-22 11:20:53'),
(26, 'ravi.maled@infysky.com', 'Marketing Manager', 'Casual leave', 'CL', 10.00, 0, '2021-01-22 11:20:53', '2021-01-22 11:20:53'),
(27, 'ravi.maled@infysky.com', 'Marketing Manager', 'Paid leave', 'PL', 5.00, 0, '2021-01-22 11:20:53', '2021-01-22 11:20:53'),
(28, 'nikita@gmail.com', 'Senior Professor', 'Sick leave', 'SL', 2.00, 0, '2022-07-03 17:52:14', '2022-07-03 18:14:29'),
(29, 'nikita@gmail.com', 'Senior Professor', 'Casual leave', 'CL', 5.00, 0, '2022-07-03 17:52:14', '2022-07-03 17:52:14'),
(30, 'nikita@gmail.com', 'Senior Professor', 'Paid leave', 'PL', 3.00, 0, '2022-07-03 17:52:14', '2022-07-03 17:52:14');

-- --------------------------------------------------------

--
-- Table structure for table `leave_master`
--

CREATE TABLE `leave_master` (
  `al_id` int(20) NOT NULL,
  `al_name` varchar(255) NOT NULL,
  `al_email` varchar(255) NOT NULL,
  `al_department` varchar(255) NOT NULL,
  `al_designation` varchar(255) NOT NULL,
  `al_leave` varchar(255) NOT NULL,
  `al_manager` varchar(255) NOT NULL,
  `al_date_from` date NOT NULL,
  `al_date_to` date NOT NULL,
  `al_days` varchar(255) NOT NULL,
  `al_desig_level` int(10) NOT NULL,
  `al_reason` varchar(1000) NOT NULL,
  `al_remarks` varchar(1000) DEFAULT NULL,
  `al_status` int(5) NOT NULL,
  `al_user_name` varchar(100) NOT NULL,
  `al_user_email` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `leave_master`
--

INSERT INTO `leave_master` (`al_id`, `al_name`, `al_email`, `al_department`, `al_designation`, `al_leave`, `al_manager`, `al_date_from`, `al_date_to`, `al_days`, `al_desig_level`, `al_reason`, `al_remarks`, `al_status`, `al_user_name`, `al_user_email`, `created_at`, `updated_at`) VALUES
(2, 'Nikita', 'nikita@gmail.com', 'Mechanical Engineering', 'Senior Professor', 'Sick leave', 'ch@gmail.com', '2022-07-04', '2022-07-06', '3', 0, 'Sick', NULL, 0, 'Nikita', 'nikita@gmail.com', '2022-07-03 12:34:54', '2022-07-03 12:44:29');

-- --------------------------------------------------------

--
-- Table structure for table `leave_type_master`
--

CREATE TABLE `leave_type_master` (
  `lm_id` int(20) NOT NULL,
  `lm_leave_type` varchar(255) DEFAULT NULL,
  `lm_short` varchar(25) NOT NULL,
  `lm_level` varchar(255) NOT NULL,
  `lm_no_leaves` float(10,2) NOT NULL,
  `lm_status` int(5) NOT NULL DEFAULT 0,
  `lm_user_name` varchar(100) NOT NULL,
  `lm_user_email` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `leave_type_master`
--

INSERT INTO `leave_type_master` (`lm_id`, `lm_leave_type`, `lm_short`, `lm_level`, `lm_no_leaves`, `lm_status`, `lm_user_name`, `lm_user_email`, `created_at`, `updated_at`) VALUES
(1, 'Sick leave', 'SL', 'First Level', 10.00, 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 04:32:07', '2021-01-22 04:32:07'),
(2, 'Casual leave', 'CL', 'First Level', 10.00, 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 04:32:38', '2021-01-22 04:32:38'),
(3, 'Paid leave', 'PL', 'First Level', 5.00, 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 04:34:38', '2021-01-22 04:35:07'),
(4, 'LWP', 'LWP', 'Third Level', 12.00, 0, 'HR', 'hr@gmail.com', '2022-07-03 12:28:39', '2022-07-03 12:28:39');

-- --------------------------------------------------------

--
-- Table structure for table `login_master`
--

CREATE TABLE `login_master` (
  `ld_id` int(20) NOT NULL,
  `ld_name` varchar(255) DEFAULT NULL,
  `ld_status` int(11) NOT NULL DEFAULT 0,
  `ld_user_name` varchar(100) DEFAULT NULL,
  `ld_user_email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `managers_master`
--

CREATE TABLE `managers_master` (
  `mm_id` int(20) NOT NULL,
  `mm_department` varchar(255) NOT NULL,
  `mm_name` varchar(255) NOT NULL,
  `mm_email_id` varchar(255) NOT NULL,
  `mm_code` varchar(255) NOT NULL,
  `mm_status` int(5) NOT NULL DEFAULT 0,
  `mm_user_name` varchar(100) NOT NULL,
  `mm_user_email` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `managers_master`
--

INSERT INTO `managers_master` (`mm_id`, `mm_department`, `mm_name`, `mm_email_id`, `mm_code`, `mm_status`, `mm_user_name`, `mm_user_email`, `created_at`, `updated_at`) VALUES
(1, 'Software Department', 'Santosh Yadav', 'santosh.yadav@infysky.com', 'MM-1', 1, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 04:35:54', '2022-07-03 12:29:02'),
(2, 'Mechanical Engineering', 'Chandrashekar', 'ch@gmail.com', 'MM-1', 0, 'HR', 'hr@gmail.com', '2022-07-03 12:29:43', '2022-07-03 12:29:43');

-- --------------------------------------------------------

--
-- Table structure for table `message_provider_master`
--

CREATE TABLE `message_provider_master` (
  `mp_id` int(10) NOT NULL,
  `mp_provider_name` varchar(255) DEFAULT NULL,
  `mp_status` int(10) DEFAULT 0,
  `mp_user_name` varchar(255) DEFAULT NULL,
  `mp_user_email` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `message_provider_master`
--

INSERT INTO `message_provider_master` (`mp_id`, `mp_provider_name`, `mp_status`, `mp_user_name`, `mp_user_email`, `created_at`, `updated_at`) VALUES
(1, 'msg91', 0, 'Karthik', 'k@gmail.com', '2020-06-28 07:16:46', '2020-06-28 07:16:56');

-- --------------------------------------------------------

--
-- Table structure for table `modern_data`
--

CREATE TABLE `modern_data` (
  `md_id` int(10) NOT NULL,
  `md_modern_no` varchar(50) DEFAULT NULL,
  `md_date` date DEFAULT NULL,
  `md_customer_name` varchar(100) DEFAULT NULL,
  `md_area` varchar(100) DEFAULT NULL,
  `md_city` varchar(100) DEFAULT NULL,
  `md_subject` text DEFAULT NULL,
  `md_name_of_building` varchar(100) DEFAULT NULL,
  `md_no_of_lifts` varchar(100) DEFAULT NULL,
  `md_travels` varchar(100) DEFAULT NULL,
  `md_type_of_lift` varchar(100) DEFAULT NULL,
  `md_no_of_floors` varchar(100) DEFAULT NULL,
  `md_sub_total` float(10,2) DEFAULT NULL,
  `md_gst` float(10,2) DEFAULT NULL,
  `md_grand_total` float(10,2) DEFAULT NULL,
  `md_status` int(5) NOT NULL DEFAULT 0,
  `md_user_name` varchar(100) DEFAULT NULL,
  `md_user_email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `modern_table`
--

CREATE TABLE `modern_table` (
  `mt_id` int(10) NOT NULL,
  `mt_modern_no` varchar(50) DEFAULT NULL,
  `mt_particular` varchar(100) DEFAULT NULL,
  `mt_quantity` varchar(100) DEFAULT NULL,
  `mt_price` float(10,2) DEFAULT NULL,
  `mt_amount` float(10,2) DEFAULT NULL,
  `mt_user_name` varchar(100) DEFAULT NULL,
  `mt_user_email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `msg_config`
--

CREATE TABLE `msg_config` (
  `msg_id` int(10) NOT NULL,
  `msg_provider_name` varchar(255) DEFAULT NULL,
  `msg_account_name` varchar(255) DEFAULT NULL,
  `msg_status` int(10) DEFAULT 2,
  `msg_user_name` varchar(255) DEFAULT NULL,
  `msg_user_email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `msg_config`
--

INSERT INTO `msg_config` (`msg_id`, `msg_provider_name`, `msg_account_name`, `msg_status`, `msg_user_name`, `msg_user_email`, `created_at`, `updated_at`) VALUES
(1, 'Msg91', 'infysky.test@gmail.com', 2, 'regEmployee', 'reg@gmail.com', '2020-09-07 09:37:43', '2020-09-07 09:37:43');

-- --------------------------------------------------------

--
-- Table structure for table `notification_components`
--

CREATE TABLE `notification_components` (
  `nc_id` int(20) NOT NULL,
  `nc_name` varchar(255) NOT NULL,
  `nc_list` varchar(255) NOT NULL,
  `nc_qty` int(20) NOT NULL,
  `nc_to` varchar(255) NOT NULL,
  `nc_status` int(20) NOT NULL,
  `nc_msg` varchar(255) NOT NULL,
  `nc_user_name` varchar(100) DEFAULT NULL,
  `nc_user_email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `occupation_master`
--

CREATE TABLE `occupation_master` (
  `oc_id` int(20) NOT NULL,
  `oc_occupation` varchar(100) NOT NULL,
  `oc_status` int(5) NOT NULL DEFAULT 0,
  `oc_user_name` varchar(100) NOT NULL,
  `oc_user_email` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `occupation_master`
--

INSERT INTO `occupation_master` (`oc_id`, `oc_occupation`, `oc_status`, `oc_user_name`, `oc_user_email`, `created_at`, `updated_at`) VALUES
(1, 'Student', 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-04-19 05:50:55', '2020-04-19 05:50:55'),
(2, 'Working', 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-04-19 05:51:12', '2020-04-20 03:05:12');

-- --------------------------------------------------------

--
-- Table structure for table `ordercopy`
--

CREATE TABLE `ordercopy` (
  `oc_id` int(10) NOT NULL,
  `oc_quotation_no` varchar(50) NOT NULL,
  `oc_order_no` varchar(100) DEFAULT NULL,
  `oc_dated` varchar(100) DEFAULT NULL,
  `oc_date` date DEFAULT NULL,
  `oc_customer_name` varchar(200) DEFAULT NULL,
  `oc_area` varchar(100) DEFAULT NULL,
  `oc_city` varchar(100) DEFAULT NULL,
  `oc_sub` varchar(100) DEFAULT NULL,
  `oc_body1` text DEFAULT NULL,
  `oc_body2` text DEFAULT NULL,
  `oc_total_amount` float(10,2) DEFAULT NULL,
  `oc_status` int(5) NOT NULL DEFAULT 0,
  `oc_user_name` varchar(100) DEFAULT NULL,
  `oc_user_email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `pr_id` int(20) NOT NULL,
  `email` varchar(255) NOT NULL,
  `token` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `payment_history`
--

CREATE TABLE `payment_history` (
  `ph_id` int(20) NOT NULL,
  `ph_bill_no` varchar(100) NOT NULL,
  `ph_date` varchar(100) NOT NULL DEFAULT '',
  `ph_identify` int(10) DEFAULT NULL,
  `ph_mobile_no` text DEFAULT NULL,
  `ph_transaction_id` varchar(100) NOT NULL DEFAULT '',
  `ph_transaction_date` varchar(100) NOT NULL DEFAULT '',
  `ph_purchase_amount` float(10,2) NOT NULL DEFAULT 0.00,
  `ph_debit_amount` float(10,2) NOT NULL DEFAULT 0.00,
  `ph_credit` float(10,2) NOT NULL DEFAULT 0.00,
  `ph_debit` float(10,2) NOT NULL DEFAULT 0.00,
  `ph_pay_history` float(10,2) NOT NULL DEFAULT 0.00,
  `ph_receive_history` float(10,2) NOT NULL DEFAULT 0.00,
  `ph_total_balance` float(10,2) NOT NULL DEFAULT 0.00,
  `ph_company_id` int(20) NOT NULL,
  `ph_status` int(20) DEFAULT 0,
  `ph_user_name` varchar(100) DEFAULT NULL,
  `ph_user_email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `payment_history`
--

INSERT INTO `payment_history` (`ph_id`, `ph_bill_no`, `ph_date`, `ph_identify`, `ph_mobile_no`, `ph_transaction_id`, `ph_transaction_date`, `ph_purchase_amount`, `ph_debit_amount`, `ph_credit`, `ph_debit`, `ph_pay_history`, `ph_receive_history`, `ph_total_balance`, `ph_company_id`, `ph_status`, `ph_user_name`, `ph_user_email`, `created_at`, `updated_at`) VALUES
(1, '', '2020-09-04', 5, '9611860475', '', '', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, NULL, NULL, '2020-09-04 10:28:37', '2020-09-04 10:28:37'),
(2, '', '2020-09-04', 5, '9611860465', '', '', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, NULL, NULL, '2020-09-04 10:31:28', '2020-09-04 10:31:28'),
(3, '001', '2020-09-04', 1, '9611860465', '', '', 1050.00, 0.00, 0.00, 0.00, 0.00, 0.00, 1050.00, 0, 0, NULL, NULL, '2020-09-04 10:53:02', '2020-09-04 10:53:02'),
(4, '', '2020-09-04', 5, '9611865555', '', '', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, NULL, NULL, '2020-09-04 10:56:10', '2020-09-04 10:56:10'),
(5, '002', '2020-09-04', 1, '9611865555', '', '', 1232.00, 0.00, 0.00, 0.00, 0.00, 0.00, 1232.00, 0, 0, NULL, NULL, '2020-09-04 10:57:36', '2020-09-04 10:57:36'),
(6, '001', '2020-09-04', 7, '9611860465', '', '', 112.00, 0.00, 0.00, 0.00, 0.00, 0.00, 938.00, 0, 0, NULL, NULL, '2020-09-04 12:00:19', '2020-09-04 12:00:19'),
(7, '', '', NULL, NULL, '', '', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, NULL, NULL, '2021-01-21 11:03:05', '2021-01-21 11:03:05'),
(8, '', '', NULL, NULL, '', '', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, NULL, NULL, '2021-01-21 11:09:50', '2021-01-21 11:09:50');

-- --------------------------------------------------------

--
-- Table structure for table `payment_history_purchase`
--

CREATE TABLE `payment_history_purchase` (
  `pp_id` int(20) NOT NULL,
  `pp_bill_no` varchar(100) DEFAULT NULL,
  `pp_date` date DEFAULT NULL,
  `pp_identify` int(20) DEFAULT NULL,
  `pp_supplier_name` varchar(200) NOT NULL DEFAULT '',
  `pp_transaction_date` varchar(200) NOT NULL DEFAULT '',
  `pp_transaction_id` varchar(100) NOT NULL DEFAULT '',
  `pp_purchase_amount` float(10,2) NOT NULL DEFAULT 0.00,
  `pp_credit_amount` float(10,2) DEFAULT 0.00,
  `pp_credit` float(10,2) DEFAULT 0.00,
  `pp_debit` float(10,2) DEFAULT 0.00,
  `pp_pay_history` float(10,2) DEFAULT 0.00,
  `pp_receive_history` float(10,2) DEFAULT 0.00,
  `pp_total_balance` float(10,2) DEFAULT 0.00,
  `pp_company_id` int(10) NOT NULL,
  `pp_status` int(10) NOT NULL DEFAULT 0,
  `pp_user_name` varchar(100) DEFAULT NULL,
  `pp_user_email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `payment_history_purchase`
--

INSERT INTO `payment_history_purchase` (`pp_id`, `pp_bill_no`, `pp_date`, `pp_identify`, `pp_supplier_name`, `pp_transaction_date`, `pp_transaction_id`, `pp_purchase_amount`, `pp_credit_amount`, `pp_credit`, `pp_debit`, `pp_pay_history`, `pp_receive_history`, `pp_total_balance`, `pp_company_id`, `pp_status`, `pp_user_name`, `pp_user_email`, `created_at`, `updated_at`) VALUES
(1, NULL, '2020-09-04', 5, 'Karthik Hanasi', '', '', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, NULL, NULL, '2020-09-04 10:39:52', '2020-09-04 10:39:52'),
(2, '001', '2020-09-04', 1, 'Karthik Hanasi', '', '', 200.00, 0.00, NULL, 0.00, 0.00, 0.00, 224.00, 0, 0, NULL, NULL, '2020-09-04 11:22:20', '2020-09-04 11:22:20'),
(3, '001', '2020-09-04', 1, 'Karthik Hanasi', '', '', 105.00, 0.00, 0.00, 0.00, 0.00, 0.00, 329.00, 0, 0, NULL, NULL, '2020-09-04 11:25:17', '2020-09-04 11:25:17'),
(4, '011', '2020-09-04', 2, 'Karthik Hanasi', '', '', 0.00, 112.00, 0.00, 0.00, 0.00, 0.00, 217.00, 0, 0, NULL, NULL, '2020-09-04 11:33:55', '2020-09-04 11:33:55'),
(5, '100', '2020-09-04', 2, 'Karthik Hanasi', '', '', 0.00, 112.00, 0.00, 0.00, 0.00, 0.00, 105.00, 0, 0, NULL, NULL, '2020-09-04 11:47:57', '2020-09-04 11:47:57'),
(6, '201', '2020-09-04', 1, 'Karthik Hanasi', '', '', 200.00, 0.00, NULL, 0.00, 0.00, 0.00, 339.00, 0, 0, NULL, NULL, '2020-09-04 11:49:43', '2020-09-04 11:49:43');

-- --------------------------------------------------------

--
-- Table structure for table `payment_master`
--

CREATE TABLE `payment_master` (
  `pm_id` int(20) NOT NULL,
  `pm_payment` varchar(100) NOT NULL,
  `pm_status` int(5) NOT NULL DEFAULT 0,
  `pm_user_name` varchar(100) NOT NULL,
  `pm_user_email` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `payment_master`
--

INSERT INTO `payment_master` (`pm_id`, `pm_payment`, `pm_status`, `pm_user_name`, `pm_user_email`, `created_at`, `updated_at`) VALUES
(1, 'Google Pay', 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-04-19 05:51:40', '2020-04-19 05:51:40'),
(2, 'Phone Pay', 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-04-20 03:05:28', '2020-04-20 03:05:28'),
(3, 'Paytm', 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-04-20 03:05:39', '2020-04-20 03:05:39'),
(4, 'Bank Transfer', 1, 'Karthik H', 'snehapatil123@gmail.com', '2020-04-20 03:05:59', '2020-04-20 03:06:05');

-- --------------------------------------------------------

--
-- Table structure for table `payroll_add`
--

CREATE TABLE `payroll_add` (
  `pa_id` int(20) NOT NULL,
  `pa_level` varchar(100) NOT NULL,
  `pa_basic_salary` float(10,2) NOT NULL,
  `pa_hra` float(10,2) NOT NULL,
  `pa_bonus` float(10,2) NOT NULL,
  `pa_other_allowances` float(10,2) NOT NULL,
  `pa_incentives` float(10,2) NOT NULL,
  `pa_pf` float(10,2) NOT NULL,
  `pa_loan` float(10,2) NOT NULL,
  `pa_tax` float(10,2) NOT NULL,
  `pa_insurance` float(10,2) NOT NULL,
  `pa_gross_salary` float(10,2) NOT NULL,
  `pa_status` int(5) NOT NULL DEFAULT 0,
  `pa_user_name` varchar(100) NOT NULL,
  `pa_user_email` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `payroll_add`
--

INSERT INTO `payroll_add` (`pa_id`, `pa_level`, `pa_basic_salary`, `pa_hra`, `pa_bonus`, `pa_other_allowances`, `pa_incentives`, `pa_pf`, `pa_loan`, `pa_tax`, `pa_insurance`, `pa_gross_salary`, `pa_status`, `pa_user_name`, `pa_user_email`, `created_at`, `updated_at`) VALUES
(1, 'First Level', 15000.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 15000.00, 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 04:50:09', '2021-01-22 04:50:09'),
(2, 'Second Level', 10000.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 10000.00, 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 04:50:25', '2021-01-22 04:50:25'),
(3, 'Third Level', 5000.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 5000.00, 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 04:50:35', '2021-01-22 04:50:35');

-- --------------------------------------------------------

--
-- Table structure for table `payroll_default`
--

CREATE TABLE `payroll_default` (
  `pd_id` int(20) NOT NULL,
  `pd_em_id` varchar(50) DEFAULT NULL,
  `pd_name` varchar(255) DEFAULT NULL,
  `pd_email_id` varchar(200) DEFAULT NULL,
  `pd_designation` varchar(255) DEFAULT NULL,
  `pd_basic_salary` float(10,2) DEFAULT NULL,
  `pd_hra` float(10,2) DEFAULT NULL,
  `pd_bonus` float(10,2) DEFAULT NULL,
  `pd_other_allowance` float(10,2) DEFAULT NULL,
  `pd_incentives` float(10,2) DEFAULT NULL,
  `pd_pf` float(10,2) DEFAULT NULL,
  `pd_loan` float(10,2) DEFAULT NULL,
  `pd_tax` float(10,2) DEFAULT NULL,
  `pd_insurance` float(10,2) DEFAULT NULL,
  `pd_gross_salary` float(10,2) DEFAULT NULL,
  `pd_status` int(5) DEFAULT 0,
  `pd_user_name` varchar(100) DEFAULT NULL,
  `pd_user_email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `payroll_default`
--

INSERT INTO `payroll_default` (`pd_id`, `pd_em_id`, `pd_name`, `pd_email_id`, `pd_designation`, `pd_basic_salary`, `pd_hra`, `pd_bonus`, `pd_other_allowance`, `pd_incentives`, `pd_pf`, `pd_loan`, `pd_tax`, `pd_insurance`, `pd_gross_salary`, `pd_status`, `pd_user_name`, `pd_user_email`, `created_at`, `updated_at`) VALUES
(1, 'EM-1', 'Sunita patil', 'sunita.patil@infysky.com', 'software engineer', 15000.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 15000.00, 1, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 04:52:34', '2022-07-03 12:24:40'),
(2, 'EM-2', 'Sneha Patil', 'sneha.patil@infysky.com', 'software engineer', 15000.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 15000.00, 1, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 05:38:00', '2022-07-03 12:24:46'),
(3, 'EM-3', 'Trupti Hongekar', 'trupti.hongekar@infysky.com', 'software engineer', 15000.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 15000.00, 1, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 05:41:03', '2022-07-03 12:24:51'),
(4, 'EM-4', 'Preeti Singh', 'preeti.kumari@infysky.com', 'software engineer', 15000.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 15000.00, 1, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 05:43:05', '2022-07-03 12:24:56'),
(5, 'EM-5', 'Priyanka Patil', 'priyanka.patil@infysky.com', 'software engineer', 15000.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 15000.00, 1, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 05:45:12', '2022-07-03 12:25:05'),
(6, 'EM-6', 'Akshata Tallur', 'akshata.tallur@infysky.com', 'software engineer', 15000.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 15000.00, 1, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 05:48:25', '2022-07-03 12:25:28'),
(7, 'EM-7', 'Ravi Maled', 'ravi.maled@infysky.com', 'Marketing Manager', 15000.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 15000.00, 1, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 05:50:54', '2022-07-03 12:25:33'),
(8, 'EM-1', 'Nikita Arukar', 'nikita@gmail.com', 'Senior Professor', 15000.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 15000.00, 0, 'HR', 'hr@gmail.com', '2022-07-03 12:22:14', '2022-07-03 12:22:14');

-- --------------------------------------------------------

--
-- Table structure for table `payroll_master`
--

CREATE TABLE `payroll_master` (
  `pm_id` int(20) NOT NULL,
  `pm_date` date NOT NULL,
  `pm_em_id` varchar(100) NOT NULL,
  `pm_name` varchar(255) NOT NULL,
  `pm_email_id` varchar(255) NOT NULL,
  `pm_designation` varchar(255) NOT NULL,
  `pm_basic_salary` float(10,2) NOT NULL,
  `pm_hra` float(10,2) NOT NULL,
  `pm_bonus` float(10,2) NOT NULL,
  `pm_other_allowance` float(10,2) NOT NULL,
  `pm_incentives` float(10,2) NOT NULL,
  `pm_pf` float(10,2) NOT NULL,
  `pm_loan` float(10,2) NOT NULL,
  `pm_tax` float(10,2) NOT NULL,
  `pm_insurance` float(10,2) NOT NULL,
  `pm_leave_amount` float(10,2) DEFAULT 0.00,
  `pm_gross_salary` float(10,2) NOT NULL,
  `pm_status` int(5) NOT NULL DEFAULT 0,
  `pm_user_name` varchar(100) NOT NULL,
  `pm_user_email` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `payroll_master`
--

INSERT INTO `payroll_master` (`pm_id`, `pm_date`, `pm_em_id`, `pm_name`, `pm_email_id`, `pm_designation`, `pm_basic_salary`, `pm_hra`, `pm_bonus`, `pm_other_allowance`, `pm_incentives`, `pm_pf`, `pm_loan`, `pm_tax`, `pm_insurance`, `pm_leave_amount`, `pm_gross_salary`, `pm_status`, `pm_user_name`, `pm_user_email`, `created_at`, `updated_at`) VALUES
(1, '2021-01-22', 'EM-1', 'Sunita patil', 'sunita.patil@infysky.com', 'software engineer', 15000.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 15000.00, 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 04:52:34', '2021-01-22 04:52:34'),
(2, '2021-01-22', 'EM-2', 'Sneha Patil', 'sneha.patil@infysky.com', 'software engineer', 15000.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 15000.00, 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 05:38:00', '2021-01-22 05:38:00'),
(3, '2021-01-22', 'EM-3', 'Trupti Hongekar', 'trupti.hongekar@infysky.com', 'software engineer', 15000.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 15000.00, 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 05:41:03', '2021-01-22 05:41:03'),
(4, '2021-01-22', 'EM-4', 'Preeti Singh', 'preeti.kumari@infysky.com', 'software engineer', 15000.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 15000.00, 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 05:43:04', '2021-01-22 05:43:04'),
(5, '2021-01-22', 'EM-5', 'Priyanka Patil', 'priyanka.patil@infysky.com', 'software engineer', 15000.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 15000.00, 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 05:45:12', '2021-01-22 05:45:12'),
(6, '2021-01-22', 'EM-6', 'Akshata Tallur', 'akshata.tallur@infysky.com', 'software engineer', 15000.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 15000.00, 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 05:48:25', '2021-01-22 05:48:25'),
(7, '2021-01-22', 'EM-7', 'Ravi Maled', 'ravi.maled@infysky.com', 'Marketing Manager', 15000.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 15000.00, 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 05:50:54', '2021-01-22 05:50:54'),
(8, '2022-07-03', 'EM-1', 'Nikita Arukar', 'nikita@gmail.com', 'Senior Professor', 15000.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 15000.00, 0, 'HR', 'hr@gmail.com', '2022-07-03 12:22:14', '2022-07-03 12:22:14');

-- --------------------------------------------------------

--
-- Table structure for table `product_master`
--

CREATE TABLE `product_master` (
  `pd_id` int(20) NOT NULL,
  `pd_product_name` text NOT NULL,
  `pd_hsn_sac` text DEFAULT NULL,
  `pd_qty` int(20) NOT NULL DEFAULT 0,
  `pd_sqft_sqmt` varchar(100) DEFAULT NULL,
  `pd_rate` float(10,2) DEFAULT NULL,
  `pd_company_id` int(10) NOT NULL,
  `pd_status` int(10) DEFAULT 0,
  `pd_user_name` varchar(100) DEFAULT NULL,
  `pd_user_email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `product_master`
--

INSERT INTO `product_master` (`pd_id`, `pd_product_name`, `pd_hsn_sac`, `pd_qty`, `pd_sqft_sqmt`, `pd_rate`, `pd_company_id`, `pd_status`, `pd_user_name`, `pd_user_email`, `created_at`, `updated_at`) VALUES
(1, 'Product Name', '12345', 50, '10', NULL, 0, 0, 'Karthik', 'k@gmail.com', '2020-09-04 10:19:08', '2021-01-21 11:10:32'),
(2, 'Product Name1', '12345', 30, '10', NULL, 0, 0, 'Karthik', 'k@gmail.com', '2020-09-04 10:54:04', '2020-09-04 11:49:37'),
(3, 'Pen', '001', -10, NULL, NULL, 0, 0, NULL, NULL, '2021-01-21 10:21:58', '2021-01-21 11:10:13');

-- --------------------------------------------------------

--
-- Table structure for table `product_qty`
--

CREATE TABLE `product_qty` (
  `pq_id` int(20) NOT NULL,
  `pq_category` varchar(255) NOT NULL,
  `pq_component` varchar(255) NOT NULL,
  `pq_qty` int(20) NOT NULL,
  `pq_status` int(5) DEFAULT 0,
  `pq_user_name` varchar(100) NOT NULL,
  `pq_user_email` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `product_qty`
--

INSERT INTO `product_qty` (`pq_id`, `pq_category`, `pq_component`, `pq_qty`, `pq_status`, `pq_user_name`, `pq_user_email`, `created_at`, `updated_at`) VALUES
(1, 'Register', 'Reg1', 0, 0, '', '', '2020-07-15 06:16:24', '2020-09-04 12:19:05'),
(2, 'Category1', 'j', 1, 0, '', '', '2020-07-15 06:16:24', '2020-07-15 06:16:24');

-- --------------------------------------------------------

--
-- Table structure for table `project_payment`
--

CREATE TABLE `project_payment` (
  `pro_pay_id` int(10) NOT NULL,
  `pro_pay_pg_id` varchar(100) DEFAULT NULL,
  `pro_pay_payment_mode` varchar(255) DEFAULT NULL,
  `pro_pay_transaction_id` varchar(255) DEFAULT NULL,
  `pro_pay_date` date DEFAULT NULL,
  `pro_pay_amount` float(10,2) DEFAULT NULL,
  `pro_pay_image` varchar(255) DEFAULT NULL,
  `pro_pay_status` int(10) DEFAULT 0,
  `pro_pay_user_name` varchar(255) DEFAULT NULL,
  `pro_pay_user_email` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `project_payment`
--

INSERT INTO `project_payment` (`pro_pay_id`, `pro_pay_pg_id`, `pro_pay_payment_mode`, `pro_pay_transaction_id`, `pro_pay_date`, `pro_pay_amount`, `pro_pay_image`, `pro_pay_status`, `pro_pay_user_name`, `pro_pay_user_email`, `created_at`, `updated_at`) VALUES
(1, '1', NULL, NULL, NULL, NULL, 'NoImage', 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-04-20 06:35:43', '2020-04-20 06:35:43'),
(2, '2', NULL, NULL, NULL, NULL, 'NoImage', 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-04-20 06:41:15', '2020-04-20 06:41:15'),
(3, '3', 'Google Pay', '-', '2020-04-20', 100.00, 'http://localhost/registration/uploaded-images/project/payment/INFPR03.jpg.jpg', 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-04-27 04:53:13', '2020-04-27 04:53:13'),
(4, '3', 'Phone Pay', '--', '2020-04-27', 100.00, 'http://localhost/registration/uploaded-images/project/payment/3.jpg.jpg', 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-04-27 06:14:02', '2020-04-27 06:14:02'),
(5, '5', 'Google Pay', '-', '2020-04-20', 10.00, 'http://localhost/registration/uploaded-images/project/payment/INFPR05.jpg.jpg', 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-04-28 01:17:47', '2020-04-28 01:17:47'),
(6, '6', 'Paytm', '-', '2020-04-27', 10.00, 'http://localhost/registration/uploaded-images/project/payment/INFPR06.jpg.jpg', 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-04-28 01:44:51', '2020-04-28 01:44:51'),
(7, '6', 'Google Pay', '-', '2020-04-27', 10.00, 'http://localhost/registration/uploaded-images/project/payment/INFPR06Update.jpg', 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-04-28 04:02:28', '2020-04-28 04:02:28'),
(8, '6', 'Phone Pay', '-', '2020-04-19', 10.00, 'http://localhost/registration/uploaded-images/project/payment/INFPR06Update.png', 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-04-28 04:04:42', '2020-04-28 04:04:42'),
(9, '7', NULL, NULL, NULL, NULL, '../infysky_modules/uploaded-images/project/payment/INFPR09Update.png', 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-05-07 06:42:22', '2020-09-07 11:38:32'),
(10, '9', 'Google Pay', '23423', '2021-01-23', 1000.00, '../infysky_modules/uploaded-images/project/payment/INFPR09.jpg.jpg', 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-23 08:16:50', '2021-01-23 08:16:50');

-- --------------------------------------------------------

--
-- Table structure for table `project_reg`
--

CREATE TABLE `project_reg` (
  `pro_id` int(20) NOT NULL,
  `pro_reg_id` varchar(100) DEFAULT NULL,
  `pro_led_fullname` varchar(100) DEFAULT NULL,
  `pro_led_photo` varchar(100) DEFAULT NULL,
  `pro_led_email` varchar(100) DEFAULT NULL,
  `pro_led_mobile_no` varchar(100) DEFAULT NULL,
  `pro_asso_fullname1` varchar(100) DEFAULT NULL,
  `pro_asso_photo1` varchar(100) DEFAULT NULL,
  `pro_asso_email1` varchar(100) DEFAULT NULL,
  `pro_asso_mobile_no1` varchar(100) DEFAULT NULL,
  `pro_asso_fullname2` varchar(100) DEFAULT NULL,
  `pro_asso_photo2` varchar(100) DEFAULT NULL,
  `pro_asso_email2` varchar(100) DEFAULT NULL,
  `pro_asso_mobile_no2` varchar(100) DEFAULT NULL,
  `pro_asso_fullname3` varchar(100) DEFAULT NULL,
  `pro_asso_email3` varchar(100) DEFAULT NULL,
  `pro_asso_mobile_no3` varchar(15) DEFAULT NULL,
  `pro_asso_photo3` varchar(100) DEFAULT NULL,
  `pro_asso_fullname4` varchar(100) DEFAULT NULL,
  `pro_asso_email4` varchar(100) DEFAULT NULL,
  `pro_asso_mobile_no4` varchar(100) DEFAULT NULL,
  `pro_asso_photo4` varchar(100) DEFAULT NULL,
  `pro_stu_clg_name` varchar(100) DEFAULT NULL,
  `pro_stu_department_name` varchar(100) DEFAULT NULL,
  `pro_stud_sem` varchar(100) DEFAULT NULL,
  `pro_title` varchar(100) DEFAULT NULL,
  `pro_company_name` varchar(255) NOT NULL,
  `pro_gstin` varchar(100) DEFAULT NULL,
  `pro_email` varchar(100) DEFAULT NULL,
  `pro_contact` varchar(100) DEFAULT NULL,
  `pro_company_address` varchar(255) DEFAULT NULL,
  `pro_reg_date` date DEFAULT NULL,
  `pro_feedback_link` varchar(255) DEFAULT NULL,
  `pro_reg_status` int(5) NOT NULL,
  `pro_total_fees` float(10,2) DEFAULT NULL,
  `pro_fees_paid` varchar(100) DEFAULT NULL,
  `pro_fees_bal` varchar(100) DEFAULT NULL,
  `pro_status` int(5) DEFAULT 0,
  `pro_user_name` varchar(100) DEFAULT NULL,
  `pro_user_email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `project_reg`
--

INSERT INTO `project_reg` (`pro_id`, `pro_reg_id`, `pro_led_fullname`, `pro_led_photo`, `pro_led_email`, `pro_led_mobile_no`, `pro_asso_fullname1`, `pro_asso_photo1`, `pro_asso_email1`, `pro_asso_mobile_no1`, `pro_asso_fullname2`, `pro_asso_photo2`, `pro_asso_email2`, `pro_asso_mobile_no2`, `pro_asso_fullname3`, `pro_asso_email3`, `pro_asso_mobile_no3`, `pro_asso_photo3`, `pro_asso_fullname4`, `pro_asso_email4`, `pro_asso_mobile_no4`, `pro_asso_photo4`, `pro_stu_clg_name`, `pro_stu_department_name`, `pro_stud_sem`, `pro_title`, `pro_company_name`, `pro_gstin`, `pro_email`, `pro_contact`, `pro_company_address`, `pro_reg_date`, `pro_feedback_link`, `pro_reg_status`, `pro_total_fees`, `pro_fees_paid`, `pro_fees_bal`, `pro_status`, `pro_user_name`, `pro_user_email`, `created_at`, `updated_at`) VALUES
(1, 'INFPR01', 'Deepali Naik', 'http://localhost/registration/uploaded-images/project/student-photo/INFPR01Update.jpg', 'dp@gmail.com', '3456789894', 'dv', 'http://localhost/registration/uploaded-images/project/asso-image/1-1.jpg', 'vdfv@gmail.com', '3453455445', '', '', '', '', '', '', '', '', '', '', '', '', 'Jyoti P.U College', 'physics', '1', 'civil register', '', '', '', '', '', '2020-04-01', NULL, 2, 100.00, NULL, NULL, 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-04-20 06:35:42', '2020-09-07 09:42:56'),
(2, 'INFPR02', 'Shiv Thakare', 'undefined', 'rr23@gmail.com', '23456777', '', 'http://localhost/registration/uploaded-images/project/asso-image/2-1.jpg', '', '', '', '', '', '', '', '', '', '', '', '', '', '', 'Jyoti P.U College', 'physics', '6', 'smart shopping', '', '', '', '', '', '2020-04-11', NULL, 2, 500.00, NULL, NULL, 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-04-20 06:41:15', '2020-04-28 00:28:44'),
(3, 'INFPR03', 'vaibhav', 'http://localhost/registration/uploaded-images/project/student-photo/INFPR03Update.png', 'vaibhav@gmail.com', '5454364565', '', 'http://localhost/registration/uploaded-images/project/asso-image/3-1.jpg', '', '', '', '', '', '', '', '', '', '', '', '', '', '', 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '1', 'IOT', '', '', '', '', '', '2020-04-06', NULL, 2, 1000.00, '200', '800', 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-04-27 04:53:13', '2020-04-27 08:39:48'),
(4, 'INFPR04', 'xvdg', 'http://localhost/registration/uploaded-images/project/student-photo/INFPR04.jpg', 'dgfvr@gmail.com', '4534', 'es', 'http://localhost/registration/uploaded-images/project/asso-image/4-1.jpg', 'sdfs', 'w3534', '', '', '', '', '', '', '', '', '', '', '', '', 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '1', 'erw', '', '', '', '', '', '2020-04-07', NULL, 1, NULL, NULL, NULL, 1, 'Karthik H', 'snehapatil123@gmail.com', '2020-04-27 06:18:13', '2020-04-27 06:18:34'),
(5, 'INFPR05', 'sneha', 'undefined', 'sneha@gmail.com', '3432434325', 'Karthik', 'http://localhost/registration/uploaded-images/project/asso-image/5-1.jpg', 'karthik@gmail.com', '5435353445', 'sunita', 'http://localhost/registration/uploaded-images/project/asso-image/5-2.jpg', 'sunita@gmail.com', '45654645654', '', '', '', '', '', '', '', '', 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '2', 'abc', '', '', '', '', '', '2020-04-20', NULL, 2, 100.00, '10', '90', 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-04-28 01:17:47', '2020-04-28 01:52:54'),
(6, 'INFPR06', 'karthik', 'http://localhost/registration/uploaded-images/project/student-photo/INFPR06.jpg', 'karthik@gmail.com', '2344444444', 'sunita', 'http://localhost/registration/uploaded-images/project/asso-image/6-1.jpg', 'sunita@gmail.com', '2423423433', '', '', '', '', '', '', '', '', '', '', '', '', 'Maratha Mandal Palytechnic, Belgaum', 'physics', '2', 'abc', 'Infysky', '29abced1234f1z2', 'infysky@gmail.com', '3254353', 'sadashiv nagar, Belagavi, Karnataka', '2020-04-28', NULL, 2, 100.00, '30', '70', 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-04-28 01:44:51', '2020-05-06 04:14:29'),
(7, 'INFPR07', 'sdfc', '../infysky_modules/uploaded-images/project/student-photo/INFPR07Update.png', 'dsv@gmail.com', '3243243432', 'dsv', '../infysky_modules/uploaded-images/project/asso-image/7-1.jpg', 'dc@gmail.com', '34234234324', '', '', '', '', '', '', '', '', '', '', '', '', 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '2', 'dvsdv', 'Infysky', '29abced1234f1z2', 'infysky@gmail.com', '3254353', 'sadashiv nagar, Belagavi, Karnataka', '2020-05-07', NULL, 2, 1000.00, NULL, NULL, 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-05-07 06:42:22', '2020-09-07 11:33:34'),
(8, 'INFPR08', 'Sneha Patil', '../infysky_modules/uploaded-images/project/student-photo/INFPR08.jpg', 'sneha.patil@infysky.com', '9986520615', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '5', 'Apllication', 'Infysky', NULL, NULL, NULL, NULL, '2021-01-23', '../infysky_modules/feedback_login?regtype=3&reg=Apllication', 2, 2000.00, '1000', '1000', 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-23 08:15:41', '2021-01-23 08:15:41'),
(9, 'INFPR09', 'Sneha Patil', '../infysky_modules/uploaded-images/project/student-photo/INFPR09.jpg', 'sneha.patil@infysky.com', '9986520615', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '5', 'Apllication', 'Infysky', NULL, NULL, NULL, NULL, '2021-01-23', '../infysky_modules/feedback_login?regtype=3&reg=Apllication', 2, 2000.00, '1000', '1000', 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-23 08:16:50', '2021-01-23 08:16:50');

-- --------------------------------------------------------

--
-- Table structure for table `purchase_data`
--

CREATE TABLE `purchase_data` (
  `pd_id` int(20) NOT NULL,
  `pd_date` date NOT NULL,
  `pd_supplier` text NOT NULL,
  `pd_gstin` text DEFAULT NULL,
  `pd_invoice_no` text NOT NULL,
  `pd_0a` float(10,2) DEFAULT NULL,
  `pd_0b` float(10,2) DEFAULT NULL,
  `pd_0c` float(10,2) DEFAULT NULL,
  `pd_0d` float(10,2) NOT NULL DEFAULT 0.00,
  `pd_0e` float(10,2) DEFAULT NULL,
  `pd_5a` float(10,2) DEFAULT NULL,
  `pd_5b` float(10,2) DEFAULT NULL,
  `pd_5c` float(10,2) DEFAULT NULL,
  `pd_5d` float(10,2) NOT NULL DEFAULT 0.00,
  `pd_5e` float(10,2) DEFAULT NULL,
  `pd_12a` float(10,2) DEFAULT NULL,
  `pd_12b` float(10,2) DEFAULT NULL,
  `pd_12c` float(10,2) DEFAULT NULL,
  `pd_12d` float(10,2) NOT NULL DEFAULT 0.00,
  `pd_12e` float(10,2) DEFAULT NULL,
  `pd_18a` float(10,2) DEFAULT NULL,
  `pd_18b` float(10,2) DEFAULT NULL,
  `pd_18c` float(10,2) DEFAULT NULL,
  `pd_18d` float(10,2) NOT NULL DEFAULT 0.00,
  `pd_18e` float(10,2) DEFAULT NULL,
  `pd_28a` float(10,2) DEFAULT NULL,
  `pd_28b` float(10,2) DEFAULT NULL,
  `pd_28c` float(10,2) DEFAULT NULL,
  `pd_28d` float(10,2) NOT NULL DEFAULT 0.00,
  `pd_28e` float(10,2) DEFAULT NULL,
  `pd_total` float(10,2) DEFAULT NULL,
  `pd_cgst` float(10,2) DEFAULT NULL,
  `pd_sgst` float(10,2) DEFAULT NULL,
  `pd_igst` float(10,2) DEFAULT NULL,
  `pd_grand_total` float(10,2) NOT NULL,
  `pd_round` float(10,2) DEFAULT NULL,
  `pd_pay_amount` float(10,2) NOT NULL DEFAULT 0.00,
  `pd_status` int(10) DEFAULT 0,
  `pd_company_id` int(50) NOT NULL,
  `pd_user_name` varchar(100) DEFAULT NULL,
  `pd_user_email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `purchase_data`
--

INSERT INTO `purchase_data` (`pd_id`, `pd_date`, `pd_supplier`, `pd_gstin`, `pd_invoice_no`, `pd_0a`, `pd_0b`, `pd_0c`, `pd_0d`, `pd_0e`, `pd_5a`, `pd_5b`, `pd_5c`, `pd_5d`, `pd_5e`, `pd_12a`, `pd_12b`, `pd_12c`, `pd_12d`, `pd_12e`, `pd_18a`, `pd_18b`, `pd_18c`, `pd_18d`, `pd_18e`, `pd_28a`, `pd_28b`, `pd_28c`, `pd_28d`, `pd_28e`, `pd_total`, `pd_cgst`, `pd_sgst`, `pd_igst`, `pd_grand_total`, `pd_round`, `pd_pay_amount`, `pd_status`, `pd_company_id`, `pd_user_name`, `pd_user_email`, `created_at`, `updated_at`) VALUES
(1, '2020-09-04', 'Karthik Hanasi', '29UYT345FDREDDD', '001', 0.00, 0.00, 0.00, 0.00, 0.00, 100.00, 2.50, 2.50, 0.00, 105.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 100.00, 2.50, 2.50, 0.00, 105.00, 0.00, 0.00, 0, 0, 'Karthik', 'k@gmail.com', '2020-09-04 11:22:20', '2020-09-04 11:25:18'),
(2, '2020-09-04', 'Karthik Hanasi', '29UYT345FDREDDD', '201', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 200.00, 18.00, 18.00, 0.00, 236.00, 0.00, 0.00, 0.00, 0.00, 0.00, 200.00, 18.00, 18.00, 0.00, 236.00, 0.00, 2.00, 0, 0, 'Karthik', 'k@gmail.com', '2020-09-04 11:49:42', '2020-09-04 11:49:42');

-- --------------------------------------------------------

--
-- Table structure for table `purchase_master`
--

CREATE TABLE `purchase_master` (
  `cm_id` int(20) NOT NULL,
  `cm_category` varchar(255) DEFAULT NULL,
  `cm_component` varchar(255) DEFAULT NULL,
  `cm_barcode_no` varchar(100) DEFAULT NULL,
  `cm_qty` int(100) DEFAULT NULL,
  `cm_status` int(5) NOT NULL,
  `cm_user_name` varchar(100) DEFAULT NULL,
  `cm_user_email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `purchase_master`
--

INSERT INTO `purchase_master` (`cm_id`, `cm_category`, `cm_component`, `cm_barcode_no`, `cm_qty`, `cm_status`, `cm_user_name`, `cm_user_email`, `created_at`, `updated_at`) VALUES
(1, '', '', '', NULL, 0, 'Karthik', 'k@gmail.com', '2020-07-15 05:51:40', '2020-07-15 05:51:40'),
(2, 'Register', 'Reg1', '8902361003015', NULL, 0, 'Karthik', 'k@gmail.com', '2020-07-15 05:56:11', '2020-07-15 05:56:11'),
(3, 'Register', 'Reg1', '8902361003015', NULL, 0, 'Karthik', 'k@gmail.com', '2020-07-15 05:56:11', '2020-07-15 05:56:11'),
(4, 'Register', 'Reg1', '8902361003015', NULL, 0, 'Karthik', 'k@gmail.com', '2020-07-15 05:56:56', '2020-07-15 05:56:56'),
(5, 'Switch', 'switch1', '8902361003015', NULL, 0, 'Karthik', 'k@gmail.com', '2020-07-15 05:56:56', '2020-07-15 05:56:56'),
(6, 'Register', 'Reg1', '8902361003015', NULL, 0, 'Karthik', 'k@gmail.com', '2020-07-15 06:14:47', '2020-07-15 06:14:47'),
(7, 'Category1', 'h', '8902361003015', NULL, 0, 'Karthik', 'k@gmail.com', '2020-07-15 06:14:47', '2020-07-15 06:14:47'),
(8, 'Register', 'Reg1', '8902361003015', NULL, 0, 'Karthik', 'k@gmail.com', '2020-07-15 06:16:24', '2020-07-15 06:16:24'),
(9, 'Register', 'Reg1', '8902361003015', NULL, 0, 'Karthik', 'k@gmail.com', '2020-07-15 06:16:24', '2020-07-15 06:16:24'),
(10, 'Category1', 'j', '8902361003015', NULL, 0, 'Karthik', 'k@gmail.com', '2020-07-15 06:16:24', '2020-07-15 06:16:24'),
(11, 'Register', 'Reg1', '8902361003015', NULL, 0, 'Karthik', 'k@gmail.com', '2020-07-15 06:17:39', '2020-07-15 06:17:39'),
(12, NULL, NULL, '1234', 10, 0, NULL, NULL, '2021-01-23 10:28:41', '2021-01-23 10:28:41');

-- --------------------------------------------------------

--
-- Table structure for table `purchase_table`
--

CREATE TABLE `purchase_table` (
  `pt_id` int(20) NOT NULL,
  `pt_date` date NOT NULL,
  `pt_supplier` text NOT NULL,
  `pt_gstin` text DEFAULT NULL,
  `pt_invoice_no` text NOT NULL,
  `pt_product_name` text NOT NULL,
  `pt_hsn_sac` text NOT NULL,
  `pt_qty` int(10) UNSIGNED DEFAULT NULL,
  `pt_sqft_sqmt` text DEFAULT NULL,
  `pt_rate` float(10,2) DEFAULT NULL,
  `pt_cgst` float(10,2) DEFAULT NULL,
  `pt_sgst` float(10,2) DEFAULT NULL,
  `pt_igst` float(10,2) DEFAULT NULL,
  `pt_gst` float(10,2) DEFAULT NULL,
  `pt_basic_amt` float(10,2) DEFAULT NULL,
  `pt_subtotal` float(10,2) DEFAULT NULL,
  `pt_status` int(10) DEFAULT 0,
  `pt_company_id` int(50) NOT NULL,
  `pt_user_name` varchar(100) DEFAULT NULL,
  `pt_user_email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `purchase_table`
--

INSERT INTO `purchase_table` (`pt_id`, `pt_date`, `pt_supplier`, `pt_gstin`, `pt_invoice_no`, `pt_product_name`, `pt_hsn_sac`, `pt_qty`, `pt_sqft_sqmt`, `pt_rate`, `pt_cgst`, `pt_sgst`, `pt_igst`, `pt_gst`, `pt_basic_amt`, `pt_subtotal`, `pt_status`, `pt_company_id`, `pt_user_name`, `pt_user_email`, `created_at`, `updated_at`) VALUES
(3, '2020-09-04', 'Karthik Hanasi', '29UYT345FDREDDD', '001', 'Product Name', '12345', 10, '1', 10.00, 2.50, 2.50, 0.00, 5.00, 100.00, 105.00, 0, 0, 'Karthik', 'k@gmail.com', '2020-09-04 11:25:18', '2020-09-04 11:25:18'),
(4, '2020-09-04', 'Karthik Hanasi', '29UYT345FDREDDD', '201', 'Product Name', '12345', 10, '1', 10.00, 9.00, 9.00, 0.00, 18.00, 100.00, 118.00, 0, 0, 'Karthik', 'k@gmail.com', '2020-09-04 11:49:42', '2020-09-04 11:49:42'),
(5, '2020-09-04', 'Karthik Hanasi', '29UYT345FDREDDD', '201', 'Product Name1', '12345', 10, '1', 10.00, 9.00, 9.00, 0.00, 18.00, 100.00, 118.00, 0, 0, 'Karthik', 'k@gmail.com', '2020-09-04 11:49:42', '2020-09-04 11:49:42');

-- --------------------------------------------------------

--
-- Table structure for table `question_master`
--

CREATE TABLE `question_master` (
  `qm_id` int(10) NOT NULL,
  `qm_question` varchar(255) NOT NULL,
  `qm_option1` varchar(100) DEFAULT NULL,
  `qm_option2` varchar(100) DEFAULT NULL,
  `qm_option3` varchar(100) DEFAULT NULL,
  `qm_option4` varchar(100) DEFAULT NULL,
  `qm_option5` varchar(100) DEFAULT NULL,
  `qm_chkbox_option` int(10) DEFAULT NULL,
  `qm_comment` varchar(255) DEFAULT NULL,
  `qm_chkbox_comment` varchar(100) DEFAULT NULL,
  `qm_status` int(10) DEFAULT 0,
  `qm_user_name` varchar(100) DEFAULT NULL,
  `qm_user_email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `question_master`
--

INSERT INTO `question_master` (`qm_id`, `qm_question`, `qm_option1`, `qm_option2`, `qm_option3`, `qm_option4`, `qm_option5`, `qm_chkbox_option`, `qm_comment`, `qm_chkbox_comment`, `qm_status`, `qm_user_name`, `qm_user_email`, `created_at`, `updated_at`) VALUES
(1, 'How are you?', 'Good', 'Bad', 'Satisfactory', 'Not worth', 'Poor', NULL, NULL, NULL, 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-05-12 04:50:36', '2020-05-12 04:50:36'),
(2, 'adf', 'df', 'sf', 'dsf', 'd', 'd', NULL, NULL, NULL, 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-05-12 04:55:42', '2020-05-12 04:55:42'),
(3, 'dc', 'ds', 'dsf', 'dsf', 'dsf', 'dsf', NULL, NULL, NULL, 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-05-12 05:02:56', '2020-05-12 05:02:56'),
(4, 'das', 'dsf', 'sdf', 'dsf', 'dfs', 'dsf', 1, NULL, '1', 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-05-12 05:03:57', '2020-05-12 06:09:50'),
(5, 'gh', 'g', 'gf', 'df', 'reg', 'dfg', 1, NULL, NULL, 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-05-12 05:17:04', '2020-05-12 05:17:04'),
(6, 'frew1', 'wer1', 'wr1', 'wr1', 'wer1', 'wer1', 1, NULL, '1', 1, 'Karthik H', 'snehapatil123@gmail.com', '2020-05-12 05:19:24', '2020-05-12 05:57:17');

-- --------------------------------------------------------

--
-- Table structure for table `quotation`
--

CREATE TABLE `quotation` (
  `qt_id` int(10) NOT NULL,
  `qt_cus_name` varchar(100) DEFAULT NULL,
  `qt_area` varchar(100) DEFAULT NULL,
  `qt_city` varchar(100) DEFAULT NULL,
  `qt_mobile_no` bigint(15) DEFAULT NULL,
  `qt_alternate_mobile` bigint(15) DEFAULT NULL,
  `qt_quotation_no` varchar(100) DEFAULT NULL,
  `qt_date` date DEFAULT NULL,
  `qt_subject` text DEFAULT NULL,
  `qt_elevator_no` varchar(100) DEFAULT NULL,
  `qt_no_of_units` varchar(100) DEFAULT NULL,
  `qt_clear_shift_dimension` varchar(100) DEFAULT NULL,
  `qt_pit_depth` varchar(100) DEFAULT NULL,
  `qt_min_floor_height` varchar(100) DEFAULT NULL,
  `qt_overhead_height` varchar(100) DEFAULT NULL,
  `qt_lintel_height` varchar(100) DEFAULT NULL,
  `qt_lockable_storage_room` varchar(100) DEFAULT NULL,
  `qt_still_area_under_roof` varchar(100) DEFAULT NULL,
  `qt_rated_load` varchar(100) DEFAULT NULL,
  `qt_no_of_passengers` varchar(100) DEFAULT NULL,
  `qt_no_of_stop` varchar(100) DEFAULT NULL,
  `qt_speed_of_travel` varchar(100) DEFAULT NULL,
  `qt_drive_system` varchar(100) DEFAULT NULL,
  `qt_control` varchar(100) DEFAULT NULL,
  `qt_control_operation` varchar(100) DEFAULT NULL,
  `qt_indicators` varchar(100) DEFAULT NULL,
  `qt_position_of_opening` varchar(100) DEFAULT NULL,
  `qt_clear_car_size` varchar(100) DEFAULT NULL,
  `qt_car_cabin_finishing` varchar(100) DEFAULT NULL,
  `qt_car_cabin_door` varchar(100) DEFAULT NULL,
  `qt_landing_door` varchar(100) DEFAULT NULL,
  `qt_clear_opening` varchar(100) DEFAULT NULL,
  `qt_car_cabin_flooring` varchar(100) DEFAULT NULL,
  `qt_entrance_door_frame` varchar(100) DEFAULT NULL,
  `qt_safety_system` varchar(100) DEFAULT NULL,
  `qt_major_guide_rails` varchar(100) DEFAULT NULL,
  `qt_minor_guide_rails` varchar(100) DEFAULT NULL,
  `qt_power_requirement` varchar(100) DEFAULT NULL,
  `qt_conformity` varchar(100) DEFAULT NULL,
  `qt_list_of_items` varchar(100) DEFAULT NULL,
  `qt_product_line` varchar(100) DEFAULT NULL,
  `qt_passenger` varchar(100) DEFAULT NULL,
  `qt_stops` int(5) DEFAULT 0,
  `qt_qty` varchar(100) DEFAULT NULL,
  `qt_price_validity` varchar(100) DEFAULT NULL,
  `qt_handover_validity` varchar(100) DEFAULT NULL,
  `qt_basic_value` float(10,2) DEFAULT 0.00,
  `qt_gst` float(10,2) DEFAULT 0.00,
  `qt_total_price` float(10,2) DEFAULT 0.00,
  `qt_basic_value_ms` float(10,2) DEFAULT 0.00,
  `qt_gst_ms` float(10,2) DEFAULT 0.00,
  `qt_total_price_ms` float(10,2) DEFAULT 0.00,
  `qt_total_material_value` float(10,2) DEFAULT 0.00,
  `qt_total_material_gst` float(10,2) DEFAULT 0.00,
  `qt_transportation` float(10,2) DEFAULT 0.00,
  `qt_transportation_gst` float(10,2) DEFAULT 0.00,
  `qt_installation_testing` float(10,2) DEFAULT 0.00,
  `qt_grand_total` float(10,2) DEFAULT 0.00,
  `qt_name_of_customer` varchar(100) DEFAULT NULL,
  `qt_mobile_table_no` bigint(15) DEFAULT NULL,
  `qt_project_name` varchar(500) DEFAULT NULL,
  `qt_permanent_address` text DEFAULT NULL,
  `qt_site_address` text DEFAULT NULL,
  `qt_status` int(5) NOT NULL DEFAULT 0,
  `qt_type_of_lift` int(5) NOT NULL,
  `qt_user_name` varchar(100) DEFAULT NULL,
  `qt_user_email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `quotation_data`
--

CREATE TABLE `quotation_data` (
  `qd_id` int(20) NOT NULL,
  `qd_sale_no` varchar(50) DEFAULT NULL,
  `qd_date` date NOT NULL,
  `qd_cus_name` text DEFAULT NULL,
  `qd_gstin` text DEFAULT NULL,
  `qd_mobile_no` text DEFAULT NULL,
  `qd_address` text DEFAULT NULL,
  `qd_transport_name` text DEFAULT NULL,
  `qd_transport_vehicle_no` text DEFAULT NULL,
  `qd_delivery_address` varchar(255) DEFAULT NULL,
  `qd_cgst` float(10,2) DEFAULT NULL,
  `qd_sgst` float(10,2) DEFAULT NULL,
  `qd_igst` float(10,2) DEFAULT NULL,
  `qd_sub_total` float(10,2) DEFAULT NULL,
  `qd_grand_total` float(10,2) DEFAULT NULL,
  `qd_round_off` float(10,2) DEFAULT NULL,
  `qd_paid_amount` float(10,2) DEFAULT NULL,
  `qd_previous_balance` text DEFAULT NULL,
  `qd_company_id` int(10) DEFAULT NULL,
  `qd_status` int(10) DEFAULT 0,
  `qd_user_name` varchar(100) DEFAULT NULL,
  `qd_user_email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `quotation_data`
--

INSERT INTO `quotation_data` (`qd_id`, `qd_sale_no`, `qd_date`, `qd_cus_name`, `qd_gstin`, `qd_mobile_no`, `qd_address`, `qd_transport_name`, `qd_transport_vehicle_no`, `qd_delivery_address`, `qd_cgst`, `qd_sgst`, `qd_igst`, `qd_sub_total`, `qd_grand_total`, `qd_round_off`, `qd_paid_amount`, `qd_previous_balance`, `qd_company_id`, `qd_status`, `qd_user_name`, `qd_user_email`, `created_at`, `updated_at`) VALUES
(1, '001', '2021-01-21', 'Karthik Hanasi', 'undefined', '9611860465', 'Ram Nagar', 'undefined', 'undefined', 'undefined', NULL, NULL, NULL, 100.00, 100.00, NULL, NULL, NULL, NULL, 0, 'Main Admin', 'mainadmin@infysky.com', '2021-01-21 10:25:53', '2021-01-21 10:29:29'),
(2, '002', '2021-01-21', 'Sunita Patil', 'undefined', '9611865555', 'Ram Nagar', 'undefined', 'undefined', 'undefined', NULL, NULL, NULL, 1000.00, 1000.00, NULL, NULL, NULL, NULL, 0, 'Main Admin', 'mainadmin@infysky.com', '2021-01-21 11:03:05', '2021-01-21 11:03:05'),
(3, '003', '2021-01-21', 'Sunita Patil', 'undefined', '9611865555', 'Ram Nagar', 'undefined', 'undefined', 'undefined', NULL, NULL, NULL, 3300.00, 3300.00, NULL, NULL, NULL, NULL, 0, 'Main Admin', 'mainadmin@infysky.com', '2021-01-21 11:09:50', '2021-01-21 11:13:41');

-- --------------------------------------------------------

--
-- Table structure for table `quotation_table`
--

CREATE TABLE `quotation_table` (
  `qt_id` int(20) NOT NULL,
  `qt_date` date NOT NULL,
  `qt_cus_name` text DEFAULT NULL,
  `qt_gstin` text DEFAULT NULL,
  `qt_sale_no` text DEFAULT NULL,
  `qt_particulars` text DEFAULT NULL,
  `qt_hsn` text DEFAULT NULL,
  `qt_qty` int(10) DEFAULT NULL,
  `qt_sqft_sqmt` text DEFAULT NULL,
  `qt_rate` float(10,2) DEFAULT 0.00,
  `qt_gst_rate` float(10,2) DEFAULT 0.00,
  `qt_cgst` float(10,2) DEFAULT 0.00,
  `qt_sgst` float(10,2) DEFAULT 0.00,
  `qt_igst` float(10,2) DEFAULT 0.00,
  `qt_amount` float(10,2) DEFAULT 0.00,
  `qt_company_id` int(10) NOT NULL,
  `qt_status` int(10) DEFAULT 0,
  `qt_user_name` varchar(100) DEFAULT NULL,
  `qt_user_email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `quotation_table`
--

INSERT INTO `quotation_table` (`qt_id`, `qt_date`, `qt_cus_name`, `qt_gstin`, `qt_sale_no`, `qt_particulars`, `qt_hsn`, `qt_qty`, `qt_sqft_sqmt`, `qt_rate`, `qt_gst_rate`, `qt_cgst`, `qt_sgst`, `qt_igst`, `qt_amount`, `qt_company_id`, `qt_status`, `qt_user_name`, `qt_user_email`, `created_at`, `updated_at`) VALUES
(2, '2021-01-21', 'Karthik Hanasi', 'undefined', '001', 'Pen', NULL, 0, '10', 100.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 'Main Admin', 'mainadmin@infysky.com', '2021-01-21 10:29:29', '2021-01-21 10:29:29'),
(3, '2021-01-21', 'Sunita Patil', 'undefined', '002', 'Pen', NULL, 0, '10', 1000.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, 'Main Admin', 'mainadmin@infysky.com', '2021-01-21 11:03:05', '2021-01-21 11:03:05'),
(6, '2021-01-21', 'Sunita Patil', 'undefined', '003', 'Pen', NULL, 10, '0', 10.00, 0.00, 0.00, 0.00, 0.00, 100.00, 0, 0, 'Main Admin', 'mainadmin@infysky.com', '2021-01-21 11:13:41', '2021-01-21 11:13:41'),
(7, '2021-01-21', 'Sunita Patil', 'undefined', '003', 'Product Name', NULL, 10, '32', 10.00, 0.00, 0.00, 0.00, 0.00, 3200.00, 0, 0, 'Main Admin', 'mainadmin@infysky.com', '2021-01-21 11:13:41', '2021-01-21 11:13:41');

-- --------------------------------------------------------

--
-- Table structure for table `request_master`
--

CREATE TABLE `request_master` (
  `rc_id` int(20) NOT NULL,
  `rc_name` varchar(255) NOT NULL,
  `rc_list` varchar(255) DEFAULT NULL,
  `rc_qty` int(20) UNSIGNED NOT NULL DEFAULT 0,
  `rc_fullfill` int(20) UNSIGNED NOT NULL DEFAULT 0,
  `rc_remaining` int(20) UNSIGNED NOT NULL DEFAULT 0,
  `rc_to` varchar(255) DEFAULT NULL,
  `rc_status` int(11) NOT NULL DEFAULT 0,
  `rc_user_name` varchar(100) DEFAULT NULL,
  `rc_user_email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `request_master`
--

INSERT INTO `request_master` (`rc_id`, `rc_name`, `rc_list`, `rc_qty`, `rc_fullfill`, `rc_remaining`, `rc_to`, `rc_status`, `rc_user_name`, `rc_user_email`, `created_at`, `updated_at`) VALUES
(1, 'Vilas Patil', 'switch1', 10, 0, 0, 'Sunita', 0, NULL, NULL, '2021-01-23 10:29:39', '2021-01-23 10:29:39');

-- --------------------------------------------------------

--
-- Table structure for table `sale_component`
--

CREATE TABLE `sale_component` (
  `sc_id` int(20) NOT NULL,
  `sc_component` varchar(255) NOT NULL,
  `sc_barcode` varchar(255) DEFAULT NULL,
  `sc_qty` int(20) NOT NULL,
  `sc_remarks` varchar(255) NOT NULL,
  `sc_status` int(11) NOT NULL DEFAULT 0,
  `sc_user_name` varchar(100) DEFAULT NULL,
  `sc_user_email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `sale_component`
--

INSERT INTO `sale_component` (`sc_id`, `sc_component`, `sc_barcode`, `sc_qty`, `sc_remarks`, `sc_status`, `sc_user_name`, `sc_user_email`, `created_at`, `updated_at`) VALUES
(1, 'switch1', NULL, 3, 'asfsdf', 0, 'Karthik', NULL, '2020-07-15 08:04:23', '2020-07-15 08:04:23'),
(2, 'switch1', NULL, 3, 'uiuyi', 0, 'Karthik', NULL, '2020-07-15 08:05:44', '2020-07-15 08:05:44'),
(3, 'switch13', NULL, 3, 'wdewsd', 0, 'Karthik', NULL, '2020-07-15 08:08:52', '2020-09-04 12:10:54'),
(4, 'Reg1', NULL, 10, '100', 1, 'Karthik', NULL, '2020-09-04 12:09:25', '2020-09-04 12:10:48');

-- --------------------------------------------------------

--
-- Table structure for table `sale_data`
--

CREATE TABLE `sale_data` (
  `sd_id` int(20) NOT NULL,
  `sd_sale_no` varchar(50) DEFAULT NULL,
  `sd_date` date NOT NULL,
  `sd_cus_name` text DEFAULT NULL,
  `sd_gstin` text DEFAULT NULL,
  `sd_mobile_no` text DEFAULT NULL,
  `sd_address` text DEFAULT NULL,
  `sd_transport_name` text DEFAULT NULL,
  `sd_transport_vehicle_no` text DEFAULT NULL,
  `sd_delivery_address` varchar(255) DEFAULT NULL,
  `sd_cgst` float(10,2) DEFAULT NULL,
  `sd_sgst` float(10,2) DEFAULT NULL,
  `sd_igst` float(10,2) DEFAULT NULL,
  `sd_sub_total` float(10,2) DEFAULT NULL,
  `sd_grand_total` float(10,2) DEFAULT NULL,
  `sd_round_off` float(10,2) DEFAULT NULL,
  `sd_paid_amount` float(10,2) NOT NULL DEFAULT 0.00,
  `sd_previous_balance` text DEFAULT NULL,
  `sd_company_id` int(10) DEFAULT NULL,
  `sd_status` int(10) DEFAULT 0,
  `sd_user_name` varchar(100) DEFAULT NULL,
  `sd_user_email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `sale_data`
--

INSERT INTO `sale_data` (`sd_id`, `sd_sale_no`, `sd_date`, `sd_cus_name`, `sd_gstin`, `sd_mobile_no`, `sd_address`, `sd_transport_name`, `sd_transport_vehicle_no`, `sd_delivery_address`, `sd_cgst`, `sd_sgst`, `sd_igst`, `sd_sub_total`, `sd_grand_total`, `sd_round_off`, `sd_paid_amount`, `sd_previous_balance`, `sd_company_id`, `sd_status`, `sd_user_name`, `sd_user_email`, `created_at`, `updated_at`) VALUES
(1, '001', '2020-09-04', 'Karthik Hanasi', NULL, '9611860465', 'Ram Nagar', NULL, NULL, NULL, 25.00, 25.00, 0.00, 1000.00, 1050.00, NULL, 0.00, '0', NULL, 0, 'Karthik', 'k@gmail.com', '2020-09-04 10:53:02', '2020-09-04 10:53:02'),
(2, '002', '2020-09-04', 'Sunita Patil', NULL, '9611865555', 'Ram Nagar', NULL, NULL, NULL, 66.00, 66.00, 0.00, 1100.00, 1232.00, NULL, 0.00, '0', NULL, 0, 'Karthik', 'k@gmail.com', '2020-09-04 10:57:36', '2020-09-04 10:57:36');

-- --------------------------------------------------------

--
-- Table structure for table `sale_data_comp`
--

CREATE TABLE `sale_data_comp` (
  `sd_id` int(20) NOT NULL,
  `sd_unique_no` int(255) DEFAULT NULL,
  `sd_sale_no` varchar(255) DEFAULT NULL,
  `sd_cus_name` varchar(255) NOT NULL,
  `sd_gstin` varchar(20) DEFAULT NULL,
  `sd_mobile_no` bigint(15) DEFAULT NULL,
  `sd_email_id` varchar(255) DEFAULT NULL,
  `sd_sale_date` varchar(100) DEFAULT NULL,
  `sd_warranty` varchar(50) DEFAULT NULL,
  `sd_address` varchar(300) DEFAULT NULL,
  `sd_address1` varchar(100) DEFAULT NULL,
  `sd_sub_total` float(10,2) DEFAULT NULL,
  `sd_cgst` float(10,2) DEFAULT 0.00,
  `sd_sgst` float(10,2) DEFAULT 0.00,
  `sd_igst` float(10,2) DEFAULT 0.00,
  `sd_is_igst` int(5) NOT NULL DEFAULT 0,
  `sd_total` float(10,2) DEFAULT NULL,
  `sd_discount` varchar(100) DEFAULT NULL,
  `sd_beneficiary_name` varchar(255) DEFAULT NULL,
  `sd_account_no` varchar(255) DEFAULT NULL,
  `sd_ifsc_code` varchar(100) NOT NULL,
  `sd_user_name` varchar(100) DEFAULT NULL,
  `sd_user_email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `sale_table`
--

CREATE TABLE `sale_table` (
  `st_id` int(20) NOT NULL,
  `st_date` date NOT NULL,
  `st_cus_name` text DEFAULT NULL,
  `st_gstin` text DEFAULT NULL,
  `st_sale_no` text DEFAULT NULL,
  `st_particulars` text DEFAULT NULL,
  `st_hsn` text DEFAULT NULL,
  `st_qty` int(10) DEFAULT NULL,
  `st_sqft_sqmt` text DEFAULT NULL,
  `st_rate` float(10,2) DEFAULT 0.00,
  `st_gst_rate` float(10,2) DEFAULT 0.00,
  `st_cgst` float(10,2) DEFAULT 0.00,
  `st_sgst` float(10,2) DEFAULT 0.00,
  `st_igst` float(10,2) DEFAULT 0.00,
  `st_amount` float(10,2) DEFAULT 0.00,
  `st_company_id` int(10) NOT NULL,
  `st_status` int(10) DEFAULT 0,
  `st_user_name` varchar(100) DEFAULT NULL,
  `st_user_email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `sale_table`
--

INSERT INTO `sale_table` (`st_id`, `st_date`, `st_cus_name`, `st_gstin`, `st_sale_no`, `st_particulars`, `st_hsn`, `st_qty`, `st_sqft_sqmt`, `st_rate`, `st_gst_rate`, `st_cgst`, `st_sgst`, `st_igst`, `st_amount`, `st_company_id`, `st_status`, `st_user_name`, `st_user_email`, `created_at`, `updated_at`) VALUES
(1, '2020-09-04', 'Karthik Hanasi', NULL, '001', 'Product Name', '12345', 10, '1', 100.00, 5.00, 25.00, 25.00, 0.00, 1000.00, 0, 0, 'Karthik', 'k@gmail.com', '2020-09-04 10:53:02', '2020-09-04 10:53:02'),
(2, '2020-09-04', 'Sunita Patil', NULL, '002', 'Product Name', '12345', 10, '1', 10.00, 12.00, 6.00, 6.00, 0.00, 100.00, 0, 0, 'Karthik', 'k@gmail.com', '2020-09-04 10:57:35', '2020-09-04 10:57:35'),
(3, '2020-09-04', 'Sunita Patil', NULL, '002', 'Product Name', '12345', 10, '10', 10.00, 12.00, 60.00, 60.00, 0.00, 1000.00, 0, 0, 'Karthik', 'k@gmail.com', '2020-09-04 10:57:35', '2020-09-04 10:57:35');

-- --------------------------------------------------------

--
-- Table structure for table `sale_table_comp`
--

CREATE TABLE `sale_table_comp` (
  `st_id` int(20) NOT NULL,
  `st_unique_no` int(255) DEFAULT NULL,
  `st_sale_no` varchar(255) DEFAULT NULL,
  `st_product_desc` varchar(500) DEFAULT NULL,
  `st_hsn` varchar(100) DEFAULT NULL,
  `st_qty` int(10) NOT NULL,
  `st_rate` float(10,2) NOT NULL,
  `st_gst` float(10,2) NOT NULL,
  `st_cgst` float(10,2) NOT NULL DEFAULT 0.00,
  `st_sgst` float(10,2) NOT NULL DEFAULT 0.00,
  `st_igst` float(10,2) DEFAULT 0.00,
  `st_is_igst` int(11) NOT NULL DEFAULT 0,
  `st_total` float(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `state_master`
--

CREATE TABLE `state_master` (
  `sm_id` int(10) NOT NULL,
  `sm_country_name` varchar(100) NOT NULL,
  `sm_state_name` varchar(100) NOT NULL,
  `sm_status` int(5) DEFAULT 0,
  `sm_user_name` varchar(100) NOT NULL,
  `sm_user_email` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `student_details`
--

CREATE TABLE `student_details` (
  `sd_id` int(10) NOT NULL,
  `sd_name` varchar(255) DEFAULT NULL,
  `sd_email` varchar(255) DEFAULT NULL,
  `sd_mobile_no` varchar(100) DEFAULT NULL,
  `sd_qualification` varchar(255) DEFAULT NULL,
  `sd_college_name` varchar(255) DEFAULT NULL,
  `sd_department` varchar(255) DEFAULT NULL,
  `sd_sem` varchar(255) DEFAULT NULL,
  `sd_working_details` varchar(255) DEFAULT NULL,
  `sd_workshop_id` varchar(255) DEFAULT NULL,
  `sd_reg_date` varchar(100) NOT NULL,
  `sd_status` int(10) DEFAULT 0,
  `sd_user_name` varchar(255) DEFAULT NULL,
  `sd_user_email` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `student_details`
--

INSERT INTO `student_details` (`sd_id`, `sd_name`, `sd_email`, `sd_mobile_no`, `sd_qualification`, `sd_college_name`, `sd_department`, `sd_sem`, `sd_working_details`, `sd_workshop_id`, `sd_reg_date`, `sd_status`, `sd_user_name`, `sd_user_email`, `created_at`, `updated_at`) VALUES
(1, 'dsfdf', 'dfsd@gamil.com', '3453453453', 'Student', 'Maratha Mandal Palytechnic, Belgaum', 'physics', '1', NULL, NULL, '0000-00-00', 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-05-06 06:25:17', '2020-05-06 06:25:17'),
(2, 'sfsdf', 'dsf@gmail.com', '3435345465', 'Working', NULL, NULL, NULL, 'sfd', NULL, '0000-00-00', 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-05-06 07:08:07', '2020-05-06 07:08:07'),
(3, 'fhfh', 'dg@gmail.com', '4546456575', 'Working', NULL, NULL, NULL, 't5uyu', NULL, '0000-00-00', 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-05-06 07:12:27', '2020-05-06 07:12:27'),
(4, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '0000-00-00', 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-05-07 05:59:59', '2020-05-07 05:59:59'),
(5, 'Dakshata Sutar', 'dp124@gmail.com', '2345678912', 'Student', 'Jyoti P.U College', 'Computer Science', '2', NULL, NULL, '0000-00-00', 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-05-07 06:17:43', '2020-05-07 06:17:43'),
(6, 'sfdf', 'dsf@gmail.com', '3243242342', NULL, 'Maratha Mandal Palytechnic, Belgaum', 'physics', '2', NULL, NULL, '0000-00-00', 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-05-07 06:19:19', '2020-05-07 06:19:19'),
(7, 'sad', 'asd@gmail.com', '3243234342', NULL, 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '7', NULL, NULL, '0000-00-00', 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-05-07 06:23:21', '2020-05-07 06:23:21'),
(8, 'sad', 'asd@gmail.com', '3243234342', NULL, 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '7', NULL, NULL, '0000-00-00', 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-05-07 06:26:03', '2020-05-07 06:26:03'),
(9, 'Sonali kulkarni', 'sk12346@gmail.com', '1223445555', NULL, 'Jyoti P.U College', 'Computer Science', '2', NULL, NULL, '0000-00-00', 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-05-07 06:31:39', '2020-05-07 06:31:39'),
(10, 'sdfc', 'dsv@gmail.com', '3243243432', NULL, 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '2', NULL, NULL, '0000-00-00', 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-05-07 06:42:22', '2020-05-07 06:42:22'),
(11, 'sdfc', 'dsv@gmail.com', '3243243432', NULL, 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '2', NULL, NULL, '0000-00-00', 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-05-07 06:48:45', '2020-05-07 06:48:45'),
(12, 'fhfh', 'dg@gmail.com', '4546456575', 'Working', NULL, NULL, NULL, 't5uyu', NULL, '2020-05-06', 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-05-07 09:27:28', '2020-05-07 09:27:28'),
(13, 'Sneha Patil', 'sneha@gmail.com', '3326476326', 'Diploma', 'Maratha Mandal', 'Computer Science', '6th', NULL, NULL, '43873', 0, NULL, NULL, '2020-05-09 08:59:00', '2020-05-09 08:59:00'),
(14, 'Karthik Hansi', 'karthik@gmail.com', '3466744647', 'BE', 'Jain', 'Computer Science', '8', NULL, NULL, '43873', 0, NULL, NULL, '2020-05-09 08:59:00', '2020-05-09 08:59:00'),
(15, 'Sneha Patil', 'sneha@gmail.com', '3326476326', 'Diploma', 'Maratha Mandal', 'Computer Science', '6th', NULL, NULL, '43873', 0, 'Karthik H', NULL, '2020-05-09 09:04:27', '2020-05-09 09:04:27'),
(16, 'Karthik Hansi', 'karthik@gmail.com', '3466744647', 'BE', 'Jain', 'Computer Science', '8', NULL, NULL, '43873', 0, 'Karthik H', NULL, '2020-05-09 09:04:27', '2020-05-09 09:04:27'),
(17, 'Sneha Patil', 'sneha@gmail.com', '3326476326', 'Diploma', 'Maratha Mandal', 'Computer Science', '6th', NULL, NULL, '43873', 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-05-09 09:05:51', '2020-05-09 09:05:51'),
(18, 'Karthik Hansi', 'karthik@gmail.com', '3466744647', 'BE', 'Jain', 'Computer Science', '8', NULL, NULL, '43873', 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-05-09 09:05:51', '2020-05-09 09:05:51'),
(19, 'dfgd', 'fg@gmail.com', '4564654657', 'Student', 'Maratha Mandal Palytechnic, Belgaum', 'physics', '2', NULL, NULL, '2020-05-10', 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-05-10 05:58:51', '2020-05-10 05:58:51'),
(20, 'dfgd', 'fg@gmail.com', '4564654657', 'Student', 'Maratha Mandal Palytechnic, Belgaum', 'physics', '2', NULL, NULL, '2020-05-10', 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-05-10 05:59:04', '2020-05-10 05:59:04'),
(21, 'dfgd', 'fg@gmail.com', '4564654657', 'Student', 'Maratha Mandal Palytechnic, Belgaum', 'physics', '2', NULL, NULL, '2020-05-10', 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-05-10 06:00:16', '2020-05-10 06:00:16'),
(22, 'dfgd', 'fg@gmail.com', '4564654657', 'Student', 'Maratha Mandal Palytechnic, Belgaum', 'physics', '2', NULL, NULL, '2020-05-10', 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-05-10 06:01:12', '2020-05-10 06:01:12'),
(23, 'dfgd', 'fg@gmail.com', '4564654657', 'Student', 'Maratha Mandal Palytechnic, Belgaum', 'physics', '2', NULL, NULL, '2020-05-10', 0, 'regEmployee', 'reg@gmail.com', '2020-09-07 07:17:16', '2020-09-07 07:17:16'),
(24, 'dfgd', 'fg@gmail.com', '4564654657', 'Student', 'Maratha Mandal Palytechnic, Belgaum', 'physics', '2', NULL, NULL, '2020-05-10', 0, 'regEmployee', 'reg@gmail.com', '2020-09-07 07:53:29', '2020-09-07 07:53:29'),
(25, 'sad', 'asd@gmail.com', '3243234342', NULL, 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '7', NULL, NULL, '', 0, 'regEmployee', 'reg@gmail.com', '2020-09-07 07:54:39', '2020-09-07 07:54:39'),
(26, 'dfgd', 'fg@gmail.com', '4564654657', 'Student', 'Maratha Mandal Palytechnic, Belgaum', 'physics', '2', NULL, NULL, '2020-05-10', 0, 'regEmployee', 'reg@gmail.com', '2020-09-07 10:54:53', '2020-09-07 10:54:53'),
(27, 'dfgd', 'fg@gmail.com', '4564654657', 'Student', 'Maratha Mandal Palytechnic, Belgaum', 'physics', '2', NULL, NULL, '2020-05-10', 0, 'regEmployee', 'reg@gmail.com', '2020-09-07 10:58:50', '2020-09-07 10:58:50'),
(28, 'dfgd', 'fg@gmail.com', '4564654657', 'Student', 'Maratha Mandal Palytechnic, Belgaum', 'physics', '2', NULL, NULL, '2020-05-10', 0, 'regEmployee', 'reg@gmail.com', '2020-09-07 11:04:26', '2020-09-07 11:04:26'),
(29, 'dfgd', 'fg@gmail.com', '4564654657', 'Student', 'Maratha Mandal Palytechnic, Belgaum', 'physics', '2', NULL, NULL, '2020-05-10', 0, 'regEmployee', 'reg@gmail.com', '2020-09-07 11:09:48', '2020-09-07 11:09:48'),
(30, 'sad', 'asd@gmail.com', '3243234342', NULL, 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '7', NULL, NULL, '', 0, 'regEmployee', 'reg@gmail.com', '2020-09-07 11:12:37', '2020-09-07 11:12:37'),
(31, 'sad', 'asd@gmail.com', '3243234342', NULL, 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '7', NULL, NULL, '', 0, 'regEmployee', 'reg@gmail.com', '2020-09-07 11:24:09', '2020-09-07 11:24:09'),
(32, 'sdfc', 'dsv@gmail.com', '3243243432', NULL, 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '2', NULL, NULL, '', 0, 'regEmployee', 'reg@gmail.com', '2020-09-07 11:29:09', '2020-09-07 11:29:09'),
(33, 'sdfc', 'dsv@gmail.com', '3243243432', NULL, 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '2', NULL, NULL, '', 0, 'regEmployee', 'reg@gmail.com', '2020-09-07 11:33:34', '2020-09-07 11:33:34'),
(34, 'Sneha Patil', 'sneha.patil@infysky.com', '9986520615', 'Student', 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '4', NULL, NULL, '2021-01-22', 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 07:29:18', '2021-01-22 07:29:18'),
(35, 'Sneha Patil', 'sneha.patil@infysky.com', '9986520615', 'Student', 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '4', NULL, NULL, '2021-01-22', 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 07:31:08', '2021-01-22 07:31:08'),
(36, 'Sneha Patil', 'sneha.patil@infysky.com', '9986520615', 'Student', 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '4', NULL, NULL, '2021-01-22', 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 07:32:24', '2021-01-22 07:32:24'),
(37, 'Sneha Patil', 'sneha.patil@infysky.com', '9986520615', 'Student', 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '4', NULL, NULL, '2021-01-22', 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 07:34:37', '2021-01-22 07:34:37'),
(38, 'Sneha Patil', 'sneha.patil@infysky.com', '9986520615', 'Student', 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '4', NULL, NULL, '2021-01-22', 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 07:49:47', '2021-01-22 07:49:47'),
(39, 'Sneha Patil', 'sneha.patil@infysky.com', '9986520615', NULL, 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '4', NULL, NULL, '2021-01-22', 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 07:51:38', '2021-01-22 07:51:38'),
(40, 'Sneha Patil', 'sneha.patil@infysky.com', '9986520615', NULL, 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '4', NULL, NULL, '2021-01-22', 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 07:53:36', '2021-01-22 07:53:36'),
(41, 'Sneha Patil', 'sneha.patil@infysky.com', '9986520615', NULL, 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '4', NULL, NULL, '2021-01-22', 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 07:55:00', '2021-01-22 07:55:00'),
(42, 'Sneha Patil', 'sneha.patil@infysky.com', '9986520615', NULL, 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '4', NULL, NULL, '2021-01-22', 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 07:56:07', '2021-01-22 07:56:07'),
(43, 'Sneha Patil', 'sneha.patil@infysky.com', '9986520615', NULL, 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '4', NULL, NULL, '', 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-22 08:00:40', '2021-01-22 08:00:40'),
(44, 'Sneha Patil', 'sneha.patil@infysky.com', '9986520615', NULL, 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '4', NULL, NULL, '', 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-23 07:55:49', '2021-01-23 07:55:49'),
(45, 'Sneha Patil', 'sneha.patil@infysky.com', '9986520615', NULL, 'Maratha Mandal Palytechnic, Belgaum', 'Computer Science', '5', NULL, NULL, '2021-01-23', 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-23 08:16:50', '2021-01-23 08:16:50'),
(46, 'Sneha Patil', 'snehapatildp@gmail.com', '3326476326', 'Diploma', 'Maratha Mandal', 'Computer Science', '6', NULL, '3', '43959', 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-23 09:59:18', '2021-01-23 09:59:18'),
(47, 'Karthik Hansi', 'karthikhanasi123@gmail.com', '9611860475', 'BE', 'Jain', 'Computer Science', '8', NULL, '3', '44019', 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-23 09:59:18', '2021-01-23 09:59:18'),
(48, 'Infysky', 'infysky.test@gmail.com', '9999999999', 'BE', 'VTU', 'Computer Science', '7', NULL, '3', '44006', 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-23 09:59:18', '2021-01-23 09:59:18'),
(49, 'Sneha Patil', 'snehapatildp@gmail.com', '3326476326', 'Diploma', 'Maratha Mandal', 'Computer Science', '6', NULL, '3', '43959', 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-23 09:59:41', '2021-01-23 09:59:41'),
(50, 'Karthik Hansi', 'karthikhanasi123@gmail.com', '9611860475', 'BE', 'Jain', 'Computer Science', '8', NULL, '3', '44019', 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-23 09:59:41', '2021-01-23 09:59:41'),
(51, 'Infysky', 'infysky.test@gmail.com', '9999999999', 'BE', 'VTU', 'Computer Science', '7', NULL, '3', '44006', 0, 'Vilas Patil', 'vilas.patil@infysky.com', '2021-01-23 09:59:41', '2021-01-23 09:59:41');

-- --------------------------------------------------------

--
-- Table structure for table `taluka_master`
--

CREATE TABLE `taluka_master` (
  `tm_id` int(10) NOT NULL,
  `tm_country_name` varchar(100) NOT NULL,
  `tm_state_name` varchar(100) NOT NULL,
  `tm_district_name` varchar(100) NOT NULL,
  `tm_taluka_name` varchar(100) NOT NULL,
  `tm_status` int(5) DEFAULT 0,
  `tm_user_name` varchar(100) NOT NULL,
  `tm_user_email` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `track_order`
--

CREATE TABLE `track_order` (
  `to_id` int(25) NOT NULL,
  `to_product_name` varchar(255) NOT NULL,
  `to_qty` varchar(255) NOT NULL,
  `to_vendor` varchar(255) NOT NULL,
  `to_traveller` varchar(255) NOT NULL,
  `to_order_date` date NOT NULL,
  `to_shipped_date` date NOT NULL,
  `to_website` varchar(255) NOT NULL,
  `to_amount` varchar(255) NOT NULL,
  `to_status` int(11) NOT NULL DEFAULT 0,
  `to_user_name` varchar(100) DEFAULT NULL,
  `to_user_email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `track_order`
--

INSERT INTO `track_order` (`to_id`, `to_product_name`, `to_qty`, `to_vendor`, `to_traveller`, `to_order_date`, `to_shipped_date`, `to_website`, `to_amount`, `to_status`, `to_user_name`, `to_user_email`, `created_at`, `updated_at`) VALUES
(1, 'P10 RED 32X16', '10', 'M', 'VRL', '2020-07-15', '2020-07-18', 'www.website.com', '1000', 0, NULL, NULL, '2020-07-13 23:08:23', '2020-07-13 23:08:23'),
(2, 'Reg1', '3', 'Vendor', '34fdsf', '2020-07-15', '2020-07-15', 'fdsf', '4343', 0, NULL, NULL, '2020-07-15 05:09:27', '2020-07-15 05:09:27'),
(3, 'Reg1', '3', 'Vendor', '34fdsf', '2020-07-04', '2020-07-17', 'fdsf', '123333', 0, NULL, NULL, '2020-07-15 05:51:40', '2020-07-15 05:51:40'),
(4, 'Reg1', '3', 'ew', 'rew', '2020-07-09', '2020-07-16', 'fdsf', '344', 0, NULL, NULL, '2020-07-15 05:56:11', '2020-07-15 05:56:11'),
(5, 'Reg1', '3', 'wer', 'rwer', '2020-07-17', '2020-07-16', 'werewr', '344', 0, NULL, NULL, '2020-07-15 05:56:56', '2020-07-15 05:56:56'),
(6, 'Reg1', '3', 'Vendor', '34fdsf', '2020-07-04', '2020-07-17', 'fdsf', '4343', 0, NULL, NULL, '2020-07-15 06:14:47', '2020-07-15 06:14:47'),
(7, 'Reg1', '3', 'Vendor', '34fdsf', '2020-07-17', '2020-07-16', 'fdsf', '4343', 0, NULL, NULL, '2020-07-15 06:16:24', '2020-07-15 06:16:24'),
(8, 'Reg1', '3', 'Vendor', '34fdsf', '2020-07-17', '2020-07-17', 'fdsf', '4343', 0, NULL, NULL, '2020-07-15 06:17:39', '2020-07-15 06:17:39');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) NOT NULL,
  `photo` varchar(2000) DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` int(3) NOT NULL,
  `status` int(3) NOT NULL,
  `mobile_no` varchar(15) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `desig_level` int(10) NOT NULL DEFAULT 0,
  `module_hrms` int(5) DEFAULT 0,
  `module_reg` int(5) DEFAULT 0,
  `module_inventory` int(5) DEFAULT 0,
  `module_billing` int(10) DEFAULT 0,
  `postal_address` varchar(1000) DEFAULT NULL,
  `status1` int(5) NOT NULL DEFAULT 0,
  `super_admin` int(5) NOT NULL DEFAULT 0,
  `user_name` varchar(100) DEFAULT NULL,
  `user_email` varchar(255) DEFAULT NULL,
  `remember_token` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `photo`, `name`, `username`, `password`, `role`, `status`, `mobile_no`, `email`, `desig_level`, `module_hrms`, `module_reg`, `module_inventory`, `module_billing`, `postal_address`, `status1`, `super_admin`, `user_name`, `user_email`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, '', 'Super Admin', 'superadmin@infysky.com', '$2y$10$MCH48zreyCkpm5AZRczXduFv45k8Ykgj7EL2lxLpopmoZl6GtJK1C', 1, 1, '9999999999', 'superadmin@infysky.com', 0, 0, 0, 0, 0, 'H.No Beside Hari Mandir.', 0, 1, '', NULL, '', '2019-06-16 01:49:51', '2019-10-11 01:12:44'),
(34, '', 'Main Admin', 'mainadmin@infysky.com', '$2y$10$MCH48zreyCkpm5AZRczXduFv45k8Ykgj7EL2lxLpopmoZl6GtJK1C', 4, 1, '9999999999', 'mainadmin@gmail.com', 0, NULL, NULL, NULL, NULL, 'Sadashiv Nagar', 0, 0, 'Karthik H', 'admin@infysky.com', NULL, '2020-06-27 07:35:55', '2022-07-03 12:17:24'),
(46, NULL, 'User', NULL, '$2y$10$jK8cBN1.fhRGGqhFdLF4LeSsAWMG0liI2nPhfLJw3om1cT3BqGOC2', 4, 1, '9856325555', 'user@gmail.com', 0, NULL, NULL, NULL, NULL, 'Address', 0, 0, 'Main Admin', 'mainadmin@infysky.com', NULL, '2022-07-03 12:02:30', '2022-07-03 12:18:11'),
(47, NULL, 'HR', NULL, '$2y$10$hyEgeHh.qiR89I1Lz5hhleL1Z5PCsk/cvrSLanRdLkTUvC1.PZvf2', 3, 1, '9999999988', 'hr@gmail.com', 0, NULL, NULL, NULL, NULL, 'Address', 0, 0, 'Main Admin', 'mainadmin@infysky.com', NULL, '2022-07-03 12:08:25', '2022-07-03 12:08:25'),
(48, NULL, 'Nikita', NULL, '$2y$10$3BgLyMETrHJmdZQs1wtSF.IzNeqnr0//iBfZ5m.asDE6h5G2ZhHwq', 4, 1, '9879778978', 'nikita@gmail.com', 0, NULL, NULL, NULL, NULL, 'Address', 0, 0, 'HR', 'hr@gmail.com', NULL, '2022-07-03 12:18:58', '2022-07-03 12:18:58');

-- --------------------------------------------------------

--
-- Table structure for table `user_management`
--

CREATE TABLE `user_management` (
  `um_id` int(20) NOT NULL,
  `um_email_id` varchar(100) NOT NULL,
  `um_role` int(20) NOT NULL,
  `um_insert` int(10) NOT NULL,
  `um_update` int(10) NOT NULL,
  `um_delete` int(10) NOT NULL,
  `um_status` int(5) NOT NULL,
  `um_user_name` varchar(100) DEFAULT NULL,
  `um_user_email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `vendor_master`
--

CREATE TABLE `vendor_master` (
  `vm_id` int(20) NOT NULL,
  `vm_name` text DEFAULT NULL,
  `vm_gstin` text DEFAULT NULL,
  `vm_pan_no` text DEFAULT NULL,
  `vm_street_address1` text DEFAULT NULL,
  `vm_street_address2` text DEFAULT NULL,
  `vm_city` text NOT NULL,
  `vm_state` text DEFAULT NULL,
  `vm_zipcode` int(11) DEFAULT NULL,
  `vm_phone` text DEFAULT NULL,
  `vm_mobile_no` text DEFAULT NULL,
  `vm_email_id` text DEFAULT NULL,
  `vm_web_address` text DEFAULT NULL,
  `vm_company_id` int(20) DEFAULT NULL,
  `vm_status` int(20) DEFAULT 0,
  `vm_user_name` varchar(100) DEFAULT NULL,
  `vm_user_email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `vendor_master`
--

INSERT INTO `vendor_master` (`vm_id`, `vm_name`, `vm_gstin`, `vm_pan_no`, `vm_street_address1`, `vm_street_address2`, `vm_city`, `vm_state`, `vm_zipcode`, `vm_phone`, `vm_mobile_no`, `vm_email_id`, `vm_web_address`, `vm_company_id`, `vm_status`, `vm_user_name`, `vm_user_email`, `created_at`, `updated_at`) VALUES
(1, 'Karthik Hanasi', '29UYT345FDREDDD', NULL, 'Ram Nagar', 'Kangrali K H', 'Belagavi', 'Karnataka', 590010, '2324271', '9611860475', 'k@gmail.com', 'www.infysky.com', NULL, 0, 'Karthik', 'k@gmail.com', '2020-09-04 10:39:52', '2020-09-04 10:39:52');

-- --------------------------------------------------------

--
-- Table structure for table `vendor_master_comp`
--

CREATE TABLE `vendor_master_comp` (
  `vm_id` int(20) NOT NULL,
  `vm_name` varchar(255) DEFAULT NULL,
  `vm_gstin` varchar(255) DEFAULT NULL,
  `vm_pan_no` varchar(255) DEFAULT NULL,
  `vm_street_address1` varchar(255) DEFAULT NULL,
  `vm_street_address2` varchar(255) DEFAULT NULL,
  `vm_city` varchar(255) DEFAULT NULL,
  `vm_state` varchar(255) DEFAULT NULL,
  `vm_zipcode` bigint(15) DEFAULT NULL,
  `vm_phone` varchar(15) DEFAULT NULL,
  `vm_fax_no` varchar(255) DEFAULT NULL,
  `vm_mobile_no` bigint(255) DEFAULT NULL,
  `vm_email_id` varchar(255) DEFAULT NULL,
  `vm_company_name` varchar(255) DEFAULT NULL,
  `vm_web_address` varchar(255) DEFAULT NULL,
  `vm_status` int(11) DEFAULT 0,
  `vm_user_name` varchar(100) DEFAULT NULL,
  `vm_user_email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `vendor_master_comp`
--

INSERT INTO `vendor_master_comp` (`vm_id`, `vm_name`, `vm_gstin`, `vm_pan_no`, `vm_street_address1`, `vm_street_address2`, `vm_city`, `vm_state`, `vm_zipcode`, `vm_phone`, `vm_fax_no`, `vm_mobile_no`, `vm_email_id`, `vm_company_name`, `vm_web_address`, `vm_status`, `vm_user_name`, `vm_user_email`, `created_at`, `updated_at`) VALUES
(1, 'Karthik Hanasi', '29UYT345FDREDDD', NULL, 'Ram Nagar', 'Kangrali K H', 'Belagavi', 'Karnataka', 590010, '2324271', NULL, 9611860475, 'admin@gmail.com', 'reee', 'www.infysky.com', 0, 'Karthik', 'k@gmail.com', '2020-09-04 12:50:07', '2020-09-04 12:50:07');

-- --------------------------------------------------------

--
-- Table structure for table `workshop_master`
--

CREATE TABLE `workshop_master` (
  `ws_id` int(20) NOT NULL,
  `ws_title` varchar(100) NOT NULL,
  `ws_status` int(5) NOT NULL DEFAULT 0,
  `ws_user_name` varchar(100) NOT NULL,
  `ws_user_email` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `workshop_master`
--

INSERT INTO `workshop_master` (`ws_id`, `ws_title`, `ws_status`, `ws_user_name`, `ws_user_email`, `created_at`, `updated_at`) VALUES
(1, 'IOT', 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-04-19 05:52:05', '2020-04-19 05:52:05'),
(2, 'PSPL', 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-04-20 03:06:30', '2020-04-20 03:06:30');

-- --------------------------------------------------------

--
-- Table structure for table `workshop_payment`
--

CREATE TABLE `workshop_payment` (
  `wpay_id` int(10) NOT NULL,
  `wpay_wg_id` int(100) NOT NULL,
  `wpay_payment_mode` varchar(100) DEFAULT NULL,
  `wpay_transaction_id` varchar(100) DEFAULT NULL,
  `wpay_date` date DEFAULT NULL,
  `wpay_amount` float(10,2) DEFAULT NULL,
  `wpay_pay_image` varchar(100) DEFAULT NULL,
  `wpay_user_name` varchar(100) NOT NULL,
  `wpay_user_email` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `workshop_payment`
--

INSERT INTO `workshop_payment` (`wpay_id`, `wpay_wg_id`, `wpay_payment_mode`, `wpay_transaction_id`, `wpay_date`, `wpay_amount`, `wpay_pay_image`, `wpay_user_name`, `wpay_user_email`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, NULL, NULL, NULL, 'NoImage', 'Karthik H', 'snehapatil123@gmail.com', '2020-04-19 06:16:19', '2020-04-19 06:16:19'),
(2, 2, 'Google Pay', '-', '2020-04-17', 80.00, 'http://localhost/registration/uploaded-images/workshop/payment/INFWS02Update.jpg', 'Karthik H', 'snehapatil123@gmail.com', '2020-04-19 06:18:09', '2020-04-27 07:14:57'),
(3, 3, 'Phone Pay', '-', '2020-04-14', 10.00, 'http://localhost/registration/uploaded-images/workshop/payment/INFWS03.jpg.jpg', 'Karthik H', 'snehapatil123@gmail.com', '2020-04-28 09:16:13', '2020-04-28 09:16:13'),
(4, 3, 'Phone Pay', '-', '2020-04-21', 10.00, '../infysky_modules/uploaded-images/workshop/payment/INFWS04Update.jpg', 'Karthik H', 'snehapatil123@gmail.com', '2020-04-28 09:16:44', '2020-09-07 11:41:32'),
(5, 3, 'Google Pay', '-', '2020-04-20', 10.00, 'http://localhost/registration/uploaded-images/workshop/payment/INFWS03Update.jpg', 'Karthik H', 'snehapatil123@gmail.com', '2020-04-29 00:41:39', '2020-04-29 00:41:39');

-- --------------------------------------------------------

--
-- Table structure for table `workshop_reg`
--

CREATE TABLE `workshop_reg` (
  `wreg_id` int(20) NOT NULL,
  `wreg_reg_id` varchar(100) NOT NULL,
  `wreg_title` varchar(100) NOT NULL,
  `wreg_name_of_clg` varchar(100) NOT NULL,
  `wreg_clg_address` varchar(100) NOT NULL,
  `wreg_con_per_name` varchar(100) NOT NULL,
  `wreg_con_mobile_no` varchar(100) NOT NULL,
  `wreg_con_email` varchar(100) NOT NULL,
  `wreg_start_date` date NOT NULL,
  `wreg_end_date` date NOT NULL,
  `wreg_hrs_or_day` varchar(100) NOT NULL,
  `wreg_no_of_student` varchar(100) NOT NULL,
  `wreg_company_name` varchar(255) NOT NULL,
  `wreg_gstin` varchar(100) NOT NULL,
  `wreg_email` varchar(100) NOT NULL,
  `wreg_contact` varchar(100) NOT NULL,
  `wreg_company_address` varchar(255) NOT NULL,
  `wreg_reg_date` date NOT NULL,
  `wreg_excel_status` int(10) DEFAULT NULL,
  `wreg_reg_status` int(5) NOT NULL,
  `wreg_total_fees` float(10,2) DEFAULT NULL,
  `wreg_fees_paid` float(10,2) DEFAULT NULL,
  `wreg_fees_bal` float(10,2) DEFAULT NULL,
  `wreg_status` int(5) NOT NULL DEFAULT 0,
  `wreg_user_name` varchar(100) NOT NULL,
  `wreg_user_email` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `workshop_reg`
--

INSERT INTO `workshop_reg` (`wreg_id`, `wreg_reg_id`, `wreg_title`, `wreg_name_of_clg`, `wreg_clg_address`, `wreg_con_per_name`, `wreg_con_mobile_no`, `wreg_con_email`, `wreg_start_date`, `wreg_end_date`, `wreg_hrs_or_day`, `wreg_no_of_student`, `wreg_company_name`, `wreg_gstin`, `wreg_email`, `wreg_contact`, `wreg_company_address`, `wreg_reg_date`, `wreg_excel_status`, `wreg_reg_status`, `wreg_total_fees`, `wreg_fees_paid`, `wreg_fees_bal`, `wreg_status`, `wreg_user_name`, `wreg_user_email`, `created_at`, `updated_at`) VALUES
(1, 'INFWS01', 'gyhyfy', 'Maratha Mandal Palytechnic, Belgaum', 'Police Parade Ground, Mal-Maruti extn. opp, Belgaum, Karnataka 590016', 'sneha', '7667675665', 'sneha@gmail.com', '2020-03-05', '2020-04-14', '30', '23', '', '', '', '', '', '2020-03-12', NULL, 1, NULL, NULL, NULL, 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-04-19 06:16:19', '2020-04-19 06:16:19'),
(2, 'INFWS02', 'ghhfyff', 'Maratha Mandal Palytechnic, Belgaum', 'Police Parade Ground, Mal-Maruti extn. opp, Belgaum, Karnataka 590016', 'karthik', '7676575656', 'karthik@gmail.com', '2020-04-18', '2020-04-19', '2', '5', '', '', '', '', '', '2020-04-17', NULL, 2, 100.00, 100.00, 0.00, 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-04-19 06:18:09', '2020-04-28 09:07:34'),
(3, 'INFWS03', 'IOT', 'Maratha Mandal Palytechnic, Belgaum', 'Police Parade Ground, Mal-Maruti extn. opp, Belgaum, Karnataka 590016', 'sneha', '3534546456', 'sneha@gmail.com', '2020-04-06', '2020-04-14', '2', '4', 'Infysky', '29abced1234f1z2', 'infysky@gmail.com', '3254353', 'sadashiv nagar, Belagavi, Karnataka', '2020-04-13', 2, 2, 100.00, 30.00, 70.00, 0, 'Karthik H', 'snehapatil123@gmail.com', '2020-04-28 09:16:14', '2021-01-23 09:59:41');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `account_master`
--
ALTER TABLE `account_master`
  ADD PRIMARY KEY (`ac_id`);

--
-- Indexes for table `address_master`
--
ALTER TABLE `address_master`
  ADD PRIMARY KEY (`adm_id`);

--
-- Indexes for table `advance_amount`
--
ALTER TABLE `advance_amount`
  ADD PRIMARY KEY (`aa_id`);

--
-- Indexes for table `amc`
--
ALTER TABLE `amc`
  ADD PRIMARY KEY (`amc_id`);

--
-- Indexes for table `approve_master`
--
ALTER TABLE `approve_master`
  ADD PRIMARY KEY (`ap_id`);

--
-- Indexes for table `attendance_master`
--
ALTER TABLE `attendance_master`
  ADD PRIMARY KEY (`am_id`);

--
-- Indexes for table `audit_account_master`
--
ALTER TABLE `audit_account_master`
  ADD PRIMARY KEY (`au_ac_id`);

--
-- Indexes for table `audit_address_master`
--
ALTER TABLE `audit_address_master`
  ADD PRIMARY KEY (`au_adm_id`);

--
-- Indexes for table `audit_advance_amount`
--
ALTER TABLE `audit_advance_amount`
  ADD PRIMARY KEY (`au_aa_id`);

--
-- Indexes for table `audit_amc`
--
ALTER TABLE `audit_amc`
  ADD PRIMARY KEY (`au_amc_id`);

--
-- Indexes for table `audit_collage_master`
--
ALTER TABLE `audit_collage_master`
  ADD PRIMARY KEY (`au_clg_id`);

--
-- Indexes for table `audit_config_question`
--
ALTER TABLE `audit_config_question`
  ADD PRIMARY KEY (`au_con_id`);

--
-- Indexes for table `audit_course_history`
--
ALTER TABLE `audit_course_history`
  ADD PRIMARY KEY (`au_ch_id`);

--
-- Indexes for table `audit_course_master`
--
ALTER TABLE `audit_course_master`
  ADD PRIMARY KEY (`au_cr_id`);

--
-- Indexes for table `audit_course_payment`
--
ALTER TABLE `audit_course_payment`
  ADD PRIMARY KEY (`au_cpay_id`);

--
-- Indexes for table `audit_course_registration`
--
ALTER TABLE `audit_course_registration`
  ADD PRIMARY KEY (`au_creg_id`);

--
-- Indexes for table `audit_credit_purchase_data`
--
ALTER TABLE `audit_credit_purchase_data`
  ADD PRIMARY KEY (`au_cr_id`);

--
-- Indexes for table `audit_customer_master`
--
ALTER TABLE `audit_customer_master`
  ADD PRIMARY KEY (`au_cm_id`);

--
-- Indexes for table `audit_debit_sale_data`
--
ALTER TABLE `audit_debit_sale_data`
  ADD PRIMARY KEY (`au_db_id`);

--
-- Indexes for table `audit_department_master`
--
ALTER TABLE `audit_department_master`
  ADD PRIMARY KEY (`au_dp_id`);

--
-- Indexes for table `audit_department_master_hrms`
--
ALTER TABLE `audit_department_master_hrms`
  ADD PRIMARY KEY (`au_dp_id`);

--
-- Indexes for table `audit_designation_level`
--
ALTER TABLE `audit_designation_level`
  ADD PRIMARY KEY (`au_dl_id`);

--
-- Indexes for table `audit_designation_master`
--
ALTER TABLE `audit_designation_master`
  ADD PRIMARY KEY (`au_dm_id`);

--
-- Indexes for table `audit_employee_master`
--
ALTER TABLE `audit_employee_master`
  ADD PRIMARY KEY (`au_em_id`);

--
-- Indexes for table `audit_feedback_data`
--
ALTER TABLE `audit_feedback_data`
  ADD PRIMARY KEY (`au_fd_id`);

--
-- Indexes for table `audit_gst`
--
ALTER TABLE `audit_gst`
  ADD PRIMARY KEY (`au_gst_id`);

--
-- Indexes for table `audit_holiday_master`
--
ALTER TABLE `audit_holiday_master`
  ADD PRIMARY KEY (`au_lh_id`);

--
-- Indexes for table `audit_internship_payment`
--
ALTER TABLE `audit_internship_payment`
  ADD PRIMARY KEY (`au_ipay_id`);

--
-- Indexes for table `audit_internship_reg`
--
ALTER TABLE `audit_internship_reg`
  ADD PRIMARY KEY (`au_in_id`);

--
-- Indexes for table `audit_leave_master`
--
ALTER TABLE `audit_leave_master`
  ADD PRIMARY KEY (`au_al_id`);

--
-- Indexes for table `audit_leave_type_master`
--
ALTER TABLE `audit_leave_type_master`
  ADD PRIMARY KEY (`au_lm_id`);

--
-- Indexes for table `audit_managers_master`
--
ALTER TABLE `audit_managers_master`
  ADD PRIMARY KEY (`au_mm_id`);

--
-- Indexes for table `audit_modern_data`
--
ALTER TABLE `audit_modern_data`
  ADD PRIMARY KEY (`au_md_id`);

--
-- Indexes for table `audit_msg_config`
--
ALTER TABLE `audit_msg_config`
  ADD PRIMARY KEY (`au_msg_id`);

--
-- Indexes for table `audit_occupation_master`
--
ALTER TABLE `audit_occupation_master`
  ADD PRIMARY KEY (`au_oc_id`);

--
-- Indexes for table `audit_ordercopy`
--
ALTER TABLE `audit_ordercopy`
  ADD PRIMARY KEY (`au_oc_id`);

--
-- Indexes for table `audit_payment_master`
--
ALTER TABLE `audit_payment_master`
  ADD PRIMARY KEY (`au_pm_id`);

--
-- Indexes for table `audit_payroll_add`
--
ALTER TABLE `audit_payroll_add`
  ADD PRIMARY KEY (`au_pa_id`);

--
-- Indexes for table `audit_payroll_default`
--
ALTER TABLE `audit_payroll_default`
  ADD PRIMARY KEY (`au_pd_id`);

--
-- Indexes for table `audit_payroll_master`
--
ALTER TABLE `audit_payroll_master`
  ADD PRIMARY KEY (`au_pm_id`);

--
-- Indexes for table `audit_product_master`
--
ALTER TABLE `audit_product_master`
  ADD PRIMARY KEY (`au_pd_id`);

--
-- Indexes for table `audit_project_reg`
--
ALTER TABLE `audit_project_reg`
  ADD PRIMARY KEY (`au_pro_id`);

--
-- Indexes for table `audit_purchase_data`
--
ALTER TABLE `audit_purchase_data`
  ADD PRIMARY KEY (`au_pd_id`);

--
-- Indexes for table `audit_question_master`
--
ALTER TABLE `audit_question_master`
  ADD PRIMARY KEY (`au_qm_id`);

--
-- Indexes for table `audit_quotation`
--
ALTER TABLE `audit_quotation`
  ADD PRIMARY KEY (`au_qt_id`);

--
-- Indexes for table `audit_quotation_data`
--
ALTER TABLE `audit_quotation_data`
  ADD PRIMARY KEY (`au_qd_id`);

--
-- Indexes for table `audit_quotation_table`
--
ALTER TABLE `audit_quotation_table`
  ADD PRIMARY KEY (`au_qt_id`);

--
-- Indexes for table `audit_sale_data`
--
ALTER TABLE `audit_sale_data`
  ADD PRIMARY KEY (`au_sd_id`);

--
-- Indexes for table `audit_student_details`
--
ALTER TABLE `audit_student_details`
  ADD PRIMARY KEY (`au_sd_id`);

--
-- Indexes for table `audit_vendor_master`
--
ALTER TABLE `audit_vendor_master`
  ADD PRIMARY KEY (`au_vm_id`);

--
-- Indexes for table `audit_workshop_master`
--
ALTER TABLE `audit_workshop_master`
  ADD PRIMARY KEY (`au_ws_id`);

--
-- Indexes for table `audit_workshop_payment`
--
ALTER TABLE `audit_workshop_payment`
  ADD PRIMARY KEY (`au_wpay_id`);

--
-- Indexes for table `audit_workshop_reg`
--
ALTER TABLE `audit_workshop_reg`
  ADD PRIMARY KEY (`au_wreg_id`);

--
-- Indexes for table `category_master`
--
ALTER TABLE `category_master`
  ADD PRIMARY KEY (`cm_id`);

--
-- Indexes for table `collage_master`
--
ALTER TABLE `collage_master`
  ADD PRIMARY KEY (`clg_id`);

--
-- Indexes for table `comment`
--
ALTER TABLE `comment`
  ADD PRIMARY KEY (`co_id`);

--
-- Indexes for table `component_master`
--
ALTER TABLE `component_master`
  ADD PRIMARY KEY (`cl_id`);

--
-- Indexes for table `config_question`
--
ALTER TABLE `config_question`
  ADD PRIMARY KEY (`con_id`);

--
-- Indexes for table `country_master`
--
ALTER TABLE `country_master`
  ADD PRIMARY KEY (`ct_id`);

--
-- Indexes for table `course_history`
--
ALTER TABLE `course_history`
  ADD PRIMARY KEY (`ch_id`);

--
-- Indexes for table `course_master`
--
ALTER TABLE `course_master`
  ADD PRIMARY KEY (`cr_id`);

--
-- Indexes for table `course_payment`
--
ALTER TABLE `course_payment`
  ADD PRIMARY KEY (`cpay_id`);

--
-- Indexes for table `course_registration`
--
ALTER TABLE `course_registration`
  ADD PRIMARY KEY (`creg_id`);

--
-- Indexes for table `credit_purchase_table`
--
ALTER TABLE `credit_purchase_table`
  ADD PRIMARY KEY (`ct_id`);

--
-- Indexes for table `customer_master`
--
ALTER TABLE `customer_master`
  ADD PRIMARY KEY (`cm_id`);

--
-- Indexes for table `customer_master_comp`
--
ALTER TABLE `customer_master_comp`
  ADD PRIMARY KEY (`cu_id`);

--
-- Indexes for table `damage_master`
--
ALTER TABLE `damage_master`
  ADD PRIMARY KEY (`dm_id`);

--
-- Indexes for table `debit_sale_data`
--
ALTER TABLE `debit_sale_data`
  ADD PRIMARY KEY (`db_id`);

--
-- Indexes for table `debit_sale_table`
--
ALTER TABLE `debit_sale_table`
  ADD PRIMARY KEY (`dt_id`);

--
-- Indexes for table `department_master`
--
ALTER TABLE `department_master`
  ADD PRIMARY KEY (`dp_id`);

--
-- Indexes for table `department_master_hrms`
--
ALTER TABLE `department_master_hrms`
  ADD PRIMARY KEY (`dp_id`);

--
-- Indexes for table `designation_level`
--
ALTER TABLE `designation_level`
  ADD PRIMARY KEY (`dl_id`);

--
-- Indexes for table `designation_master`
--
ALTER TABLE `designation_master`
  ADD PRIMARY KEY (`dm_id`);

--
-- Indexes for table `district_master`
--
ALTER TABLE `district_master`
  ADD PRIMARY KEY (`dt_id`);

--
-- Indexes for table `employee_master`
--
ALTER TABLE `employee_master`
  ADD PRIMARY KEY (`em_id`);

--
-- Indexes for table `employment_master`
--
ALTER TABLE `employment_master`
  ADD PRIMARY KEY (`el_id`);

--
-- Indexes for table `event_master`
--
ALTER TABLE `event_master`
  ADD PRIMARY KEY (`ev_id`);

--
-- Indexes for table `feedback_data`
--
ALTER TABLE `feedback_data`
  ADD PRIMARY KEY (`fd_id`);

--
-- Indexes for table `forgot_password`
--
ALTER TABLE `forgot_password`
  ADD PRIMARY KEY (`fp_id`);

--
-- Indexes for table `gst`
--
ALTER TABLE `gst`
  ADD PRIMARY KEY (`gst_id`);

--
-- Indexes for table `holiday_master`
--
ALTER TABLE `holiday_master`
  ADD PRIMARY KEY (`lh_id`);

--
-- Indexes for table `holiday_select`
--
ALTER TABLE `holiday_select`
  ADD PRIMARY KEY (`hs_id`);

--
-- Indexes for table `internship_payment`
--
ALTER TABLE `internship_payment`
  ADD PRIMARY KEY (`ipay_id`);

--
-- Indexes for table `internship_reg`
--
ALTER TABLE `internship_reg`
  ADD PRIMARY KEY (`in_id`);

--
-- Indexes for table `invoice`
--
ALTER TABLE `invoice`
  ADD PRIMARY KEY (`in_id`);

--
-- Indexes for table `invoice_table`
--
ALTER TABLE `invoice_table`
  ADD PRIMARY KEY (`it_id`);

--
-- Indexes for table `job_application`
--
ALTER TABLE `job_application`
  ADD PRIMARY KEY (`ja_id`);

--
-- Indexes for table `job_post`
--
ALTER TABLE `job_post`
  ADD PRIMARY KEY (`jp_id`);

--
-- Indexes for table `leave_balance_master`
--
ALTER TABLE `leave_balance_master`
  ADD PRIMARY KEY (`lb_id`);

--
-- Indexes for table `leave_master`
--
ALTER TABLE `leave_master`
  ADD PRIMARY KEY (`al_id`);

--
-- Indexes for table `leave_type_master`
--
ALTER TABLE `leave_type_master`
  ADD PRIMARY KEY (`lm_id`);

--
-- Indexes for table `login_master`
--
ALTER TABLE `login_master`
  ADD PRIMARY KEY (`ld_id`);

--
-- Indexes for table `managers_master`
--
ALTER TABLE `managers_master`
  ADD PRIMARY KEY (`mm_id`);

--
-- Indexes for table `message_provider_master`
--
ALTER TABLE `message_provider_master`
  ADD PRIMARY KEY (`mp_id`);

--
-- Indexes for table `modern_data`
--
ALTER TABLE `modern_data`
  ADD PRIMARY KEY (`md_id`);

--
-- Indexes for table `modern_table`
--
ALTER TABLE `modern_table`
  ADD PRIMARY KEY (`mt_id`);

--
-- Indexes for table `msg_config`
--
ALTER TABLE `msg_config`
  ADD PRIMARY KEY (`msg_id`);

--
-- Indexes for table `notification_components`
--
ALTER TABLE `notification_components`
  ADD PRIMARY KEY (`nc_id`);

--
-- Indexes for table `occupation_master`
--
ALTER TABLE `occupation_master`
  ADD PRIMARY KEY (`oc_id`);

--
-- Indexes for table `ordercopy`
--
ALTER TABLE `ordercopy`
  ADD PRIMARY KEY (`oc_id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`pr_id`);

--
-- Indexes for table `payment_history`
--
ALTER TABLE `payment_history`
  ADD PRIMARY KEY (`ph_id`);

--
-- Indexes for table `payment_history_purchase`
--
ALTER TABLE `payment_history_purchase`
  ADD PRIMARY KEY (`pp_id`);

--
-- Indexes for table `payment_master`
--
ALTER TABLE `payment_master`
  ADD PRIMARY KEY (`pm_id`);

--
-- Indexes for table `payroll_add`
--
ALTER TABLE `payroll_add`
  ADD PRIMARY KEY (`pa_id`);

--
-- Indexes for table `payroll_default`
--
ALTER TABLE `payroll_default`
  ADD PRIMARY KEY (`pd_id`);

--
-- Indexes for table `payroll_master`
--
ALTER TABLE `payroll_master`
  ADD PRIMARY KEY (`pm_id`);

--
-- Indexes for table `product_master`
--
ALTER TABLE `product_master`
  ADD PRIMARY KEY (`pd_id`);

--
-- Indexes for table `product_qty`
--
ALTER TABLE `product_qty`
  ADD PRIMARY KEY (`pq_id`);

--
-- Indexes for table `project_payment`
--
ALTER TABLE `project_payment`
  ADD PRIMARY KEY (`pro_pay_id`);

--
-- Indexes for table `project_reg`
--
ALTER TABLE `project_reg`
  ADD PRIMARY KEY (`pro_id`);

--
-- Indexes for table `purchase_data`
--
ALTER TABLE `purchase_data`
  ADD PRIMARY KEY (`pd_id`);

--
-- Indexes for table `purchase_master`
--
ALTER TABLE `purchase_master`
  ADD PRIMARY KEY (`cm_id`);

--
-- Indexes for table `purchase_table`
--
ALTER TABLE `purchase_table`
  ADD PRIMARY KEY (`pt_id`);

--
-- Indexes for table `question_master`
--
ALTER TABLE `question_master`
  ADD PRIMARY KEY (`qm_id`);

--
-- Indexes for table `quotation`
--
ALTER TABLE `quotation`
  ADD PRIMARY KEY (`qt_id`);

--
-- Indexes for table `quotation_data`
--
ALTER TABLE `quotation_data`
  ADD PRIMARY KEY (`qd_id`);

--
-- Indexes for table `quotation_table`
--
ALTER TABLE `quotation_table`
  ADD PRIMARY KEY (`qt_id`);

--
-- Indexes for table `request_master`
--
ALTER TABLE `request_master`
  ADD PRIMARY KEY (`rc_id`);

--
-- Indexes for table `sale_component`
--
ALTER TABLE `sale_component`
  ADD PRIMARY KEY (`sc_id`);

--
-- Indexes for table `sale_data`
--
ALTER TABLE `sale_data`
  ADD PRIMARY KEY (`sd_id`);

--
-- Indexes for table `sale_data_comp`
--
ALTER TABLE `sale_data_comp`
  ADD PRIMARY KEY (`sd_id`);

--
-- Indexes for table `sale_table`
--
ALTER TABLE `sale_table`
  ADD PRIMARY KEY (`st_id`);

--
-- Indexes for table `sale_table_comp`
--
ALTER TABLE `sale_table_comp`
  ADD PRIMARY KEY (`st_id`);

--
-- Indexes for table `state_master`
--
ALTER TABLE `state_master`
  ADD PRIMARY KEY (`sm_id`);

--
-- Indexes for table `student_details`
--
ALTER TABLE `student_details`
  ADD PRIMARY KEY (`sd_id`);

--
-- Indexes for table `taluka_master`
--
ALTER TABLE `taluka_master`
  ADD PRIMARY KEY (`tm_id`);

--
-- Indexes for table `track_order`
--
ALTER TABLE `track_order`
  ADD PRIMARY KEY (`to_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_management`
--
ALTER TABLE `user_management`
  ADD PRIMARY KEY (`um_id`);

--
-- Indexes for table `vendor_master`
--
ALTER TABLE `vendor_master`
  ADD PRIMARY KEY (`vm_id`);

--
-- Indexes for table `vendor_master_comp`
--
ALTER TABLE `vendor_master_comp`
  ADD PRIMARY KEY (`vm_id`);

--
-- Indexes for table `workshop_master`
--
ALTER TABLE `workshop_master`
  ADD PRIMARY KEY (`ws_id`);

--
-- Indexes for table `workshop_payment`
--
ALTER TABLE `workshop_payment`
  ADD PRIMARY KEY (`wpay_id`);

--
-- Indexes for table `workshop_reg`
--
ALTER TABLE `workshop_reg`
  ADD PRIMARY KEY (`wreg_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `account_master`
--
ALTER TABLE `account_master`
  MODIFY `ac_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `address_master`
--
ALTER TABLE `address_master`
  MODIFY `adm_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `advance_amount`
--
ALTER TABLE `advance_amount`
  MODIFY `aa_id` int(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `amc`
--
ALTER TABLE `amc`
  MODIFY `amc_id` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `approve_master`
--
ALTER TABLE `approve_master`
  MODIFY `ap_id` int(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `attendance_master`
--
ALTER TABLE `attendance_master`
  MODIFY `am_id` int(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `audit_account_master`
--
ALTER TABLE `audit_account_master`
  MODIFY `au_ac_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `audit_address_master`
--
ALTER TABLE `audit_address_master`
  MODIFY `au_adm_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `audit_advance_amount`
--
ALTER TABLE `audit_advance_amount`
  MODIFY `au_aa_id` int(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `audit_amc`
--
ALTER TABLE `audit_amc`
  MODIFY `au_amc_id` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `audit_collage_master`
--
ALTER TABLE `audit_collage_master`
  MODIFY `au_clg_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `audit_config_question`
--
ALTER TABLE `audit_config_question`
  MODIFY `au_con_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `audit_course_history`
--
ALTER TABLE `audit_course_history`
  MODIFY `au_ch_id` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `audit_course_master`
--
ALTER TABLE `audit_course_master`
  MODIFY `au_cr_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `audit_course_payment`
--
ALTER TABLE `audit_course_payment`
  MODIFY `au_cpay_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `audit_course_registration`
--
ALTER TABLE `audit_course_registration`
  MODIFY `au_creg_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `audit_credit_purchase_data`
--
ALTER TABLE `audit_credit_purchase_data`
  MODIFY `au_cr_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `audit_customer_master`
--
ALTER TABLE `audit_customer_master`
  MODIFY `au_cm_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `audit_debit_sale_data`
--
ALTER TABLE `audit_debit_sale_data`
  MODIFY `au_db_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `audit_department_master`
--
ALTER TABLE `audit_department_master`
  MODIFY `au_dp_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `audit_department_master_hrms`
--
ALTER TABLE `audit_department_master_hrms`
  MODIFY `au_dp_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `audit_designation_level`
--
ALTER TABLE `audit_designation_level`
  MODIFY `au_dl_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `audit_designation_master`
--
ALTER TABLE `audit_designation_master`
  MODIFY `au_dm_id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `audit_employee_master`
--
ALTER TABLE `audit_employee_master`
  MODIFY `au_em_id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `audit_feedback_data`
--
ALTER TABLE `audit_feedback_data`
  MODIFY `au_fd_id` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `audit_gst`
--
ALTER TABLE `audit_gst`
  MODIFY `au_gst_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `audit_holiday_master`
--
ALTER TABLE `audit_holiday_master`
  MODIFY `au_lh_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `audit_internship_payment`
--
ALTER TABLE `audit_internship_payment`
  MODIFY `au_ipay_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `audit_internship_reg`
--
ALTER TABLE `audit_internship_reg`
  MODIFY `au_in_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `audit_leave_master`
--
ALTER TABLE `audit_leave_master`
  MODIFY `au_al_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `audit_leave_type_master`
--
ALTER TABLE `audit_leave_type_master`
  MODIFY `au_lm_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `audit_managers_master`
--
ALTER TABLE `audit_managers_master`
  MODIFY `au_mm_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `audit_modern_data`
--
ALTER TABLE `audit_modern_data`
  MODIFY `au_md_id` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `audit_msg_config`
--
ALTER TABLE `audit_msg_config`
  MODIFY `au_msg_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `audit_occupation_master`
--
ALTER TABLE `audit_occupation_master`
  MODIFY `au_oc_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `audit_ordercopy`
--
ALTER TABLE `audit_ordercopy`
  MODIFY `au_oc_id` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `audit_payment_master`
--
ALTER TABLE `audit_payment_master`
  MODIFY `au_pm_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `audit_payroll_add`
--
ALTER TABLE `audit_payroll_add`
  MODIFY `au_pa_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `audit_payroll_default`
--
ALTER TABLE `audit_payroll_default`
  MODIFY `au_pd_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `audit_payroll_master`
--
ALTER TABLE `audit_payroll_master`
  MODIFY `au_pm_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `audit_product_master`
--
ALTER TABLE `audit_product_master`
  MODIFY `au_pd_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `audit_project_reg`
--
ALTER TABLE `audit_project_reg`
  MODIFY `au_pro_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `audit_purchase_data`
--
ALTER TABLE `audit_purchase_data`
  MODIFY `au_pd_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `audit_question_master`
--
ALTER TABLE `audit_question_master`
  MODIFY `au_qm_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `audit_quotation`
--
ALTER TABLE `audit_quotation`
  MODIFY `au_qt_id` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `audit_quotation_data`
--
ALTER TABLE `audit_quotation_data`
  MODIFY `au_qd_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `audit_quotation_table`
--
ALTER TABLE `audit_quotation_table`
  MODIFY `au_qt_id` int(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `audit_sale_data`
--
ALTER TABLE `audit_sale_data`
  MODIFY `au_sd_id` int(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `audit_student_details`
--
ALTER TABLE `audit_student_details`
  MODIFY `au_sd_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `audit_vendor_master`
--
ALTER TABLE `audit_vendor_master`
  MODIFY `au_vm_id` int(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `audit_workshop_master`
--
ALTER TABLE `audit_workshop_master`
  MODIFY `au_ws_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `audit_workshop_payment`
--
ALTER TABLE `audit_workshop_payment`
  MODIFY `au_wpay_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `audit_workshop_reg`
--
ALTER TABLE `audit_workshop_reg`
  MODIFY `au_wreg_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `category_master`
--
ALTER TABLE `category_master`
  MODIFY `cm_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `collage_master`
--
ALTER TABLE `collage_master`
  MODIFY `clg_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `comment`
--
ALTER TABLE `comment`
  MODIFY `co_id` int(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `component_master`
--
ALTER TABLE `component_master`
  MODIFY `cl_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `config_question`
--
ALTER TABLE `config_question`
  MODIFY `con_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `country_master`
--
ALTER TABLE `country_master`
  MODIFY `ct_id` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `course_history`
--
ALTER TABLE `course_history`
  MODIFY `ch_id` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `course_master`
--
ALTER TABLE `course_master`
  MODIFY `cr_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `course_payment`
--
ALTER TABLE `course_payment`
  MODIFY `cpay_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `course_registration`
--
ALTER TABLE `course_registration`
  MODIFY `creg_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `credit_purchase_table`
--
ALTER TABLE `credit_purchase_table`
  MODIFY `ct_id` int(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `customer_master`
--
ALTER TABLE `customer_master`
  MODIFY `cm_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `customer_master_comp`
--
ALTER TABLE `customer_master_comp`
  MODIFY `cu_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `damage_master`
--
ALTER TABLE `damage_master`
  MODIFY `dm_id` int(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `debit_sale_data`
--
ALTER TABLE `debit_sale_data`
  MODIFY `db_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `debit_sale_table`
--
ALTER TABLE `debit_sale_table`
  MODIFY `dt_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `department_master`
--
ALTER TABLE `department_master`
  MODIFY `dp_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `department_master_hrms`
--
ALTER TABLE `department_master_hrms`
  MODIFY `dp_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `designation_level`
--
ALTER TABLE `designation_level`
  MODIFY `dl_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `designation_master`
--
ALTER TABLE `designation_master`
  MODIFY `dm_id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `district_master`
--
ALTER TABLE `district_master`
  MODIFY `dt_id` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `employee_master`
--
ALTER TABLE `employee_master`
  MODIFY `em_id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `employment_master`
--
ALTER TABLE `employment_master`
  MODIFY `el_id` int(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `event_master`
--
ALTER TABLE `event_master`
  MODIFY `ev_id` int(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `feedback_data`
--
ALTER TABLE `feedback_data`
  MODIFY `fd_id` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `forgot_password`
--
ALTER TABLE `forgot_password`
  MODIFY `fp_id` int(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gst`
--
ALTER TABLE `gst`
  MODIFY `gst_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `holiday_master`
--
ALTER TABLE `holiday_master`
  MODIFY `lh_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `holiday_select`
--
ALTER TABLE `holiday_select`
  MODIFY `hs_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `internship_payment`
--
ALTER TABLE `internship_payment`
  MODIFY `ipay_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `internship_reg`
--
ALTER TABLE `internship_reg`
  MODIFY `in_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `invoice`
--
ALTER TABLE `invoice`
  MODIFY `in_id` int(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `invoice_table`
--
ALTER TABLE `invoice_table`
  MODIFY `it_id` int(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `job_application`
--
ALTER TABLE `job_application`
  MODIFY `ja_id` int(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `job_post`
--
ALTER TABLE `job_post`
  MODIFY `jp_id` int(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `leave_balance_master`
--
ALTER TABLE `leave_balance_master`
  MODIFY `lb_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `leave_master`
--
ALTER TABLE `leave_master`
  MODIFY `al_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `leave_type_master`
--
ALTER TABLE `leave_type_master`
  MODIFY `lm_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `login_master`
--
ALTER TABLE `login_master`
  MODIFY `ld_id` int(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `managers_master`
--
ALTER TABLE `managers_master`
  MODIFY `mm_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `message_provider_master`
--
ALTER TABLE `message_provider_master`
  MODIFY `mp_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `modern_data`
--
ALTER TABLE `modern_data`
  MODIFY `md_id` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `modern_table`
--
ALTER TABLE `modern_table`
  MODIFY `mt_id` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `msg_config`
--
ALTER TABLE `msg_config`
  MODIFY `msg_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `notification_components`
--
ALTER TABLE `notification_components`
  MODIFY `nc_id` int(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `occupation_master`
--
ALTER TABLE `occupation_master`
  MODIFY `oc_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `ordercopy`
--
ALTER TABLE `ordercopy`
  MODIFY `oc_id` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `pr_id` int(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payment_history`
--
ALTER TABLE `payment_history`
  MODIFY `ph_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `payment_history_purchase`
--
ALTER TABLE `payment_history_purchase`
  MODIFY `pp_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `payment_master`
--
ALTER TABLE `payment_master`
  MODIFY `pm_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `payroll_add`
--
ALTER TABLE `payroll_add`
  MODIFY `pa_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `payroll_default`
--
ALTER TABLE `payroll_default`
  MODIFY `pd_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `payroll_master`
--
ALTER TABLE `payroll_master`
  MODIFY `pm_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `product_master`
--
ALTER TABLE `product_master`
  MODIFY `pd_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `product_qty`
--
ALTER TABLE `product_qty`
  MODIFY `pq_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `project_payment`
--
ALTER TABLE `project_payment`
  MODIFY `pro_pay_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `project_reg`
--
ALTER TABLE `project_reg`
  MODIFY `pro_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `purchase_data`
--
ALTER TABLE `purchase_data`
  MODIFY `pd_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `purchase_master`
--
ALTER TABLE `purchase_master`
  MODIFY `cm_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `purchase_table`
--
ALTER TABLE `purchase_table`
  MODIFY `pt_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `question_master`
--
ALTER TABLE `question_master`
  MODIFY `qm_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `quotation`
--
ALTER TABLE `quotation`
  MODIFY `qt_id` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `quotation_data`
--
ALTER TABLE `quotation_data`
  MODIFY `qd_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `quotation_table`
--
ALTER TABLE `quotation_table`
  MODIFY `qt_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `request_master`
--
ALTER TABLE `request_master`
  MODIFY `rc_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `sale_component`
--
ALTER TABLE `sale_component`
  MODIFY `sc_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `sale_data`
--
ALTER TABLE `sale_data`
  MODIFY `sd_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `sale_data_comp`
--
ALTER TABLE `sale_data_comp`
  MODIFY `sd_id` int(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sale_table`
--
ALTER TABLE `sale_table`
  MODIFY `st_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `sale_table_comp`
--
ALTER TABLE `sale_table_comp`
  MODIFY `st_id` int(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `state_master`
--
ALTER TABLE `state_master`
  MODIFY `sm_id` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `student_details`
--
ALTER TABLE `student_details`
  MODIFY `sd_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT for table `taluka_master`
--
ALTER TABLE `taluka_master`
  MODIFY `tm_id` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `track_order`
--
ALTER TABLE `track_order`
  MODIFY `to_id` int(25) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT for table `user_management`
--
ALTER TABLE `user_management`
  MODIFY `um_id` int(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `vendor_master`
--
ALTER TABLE `vendor_master`
  MODIFY `vm_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `vendor_master_comp`
--
ALTER TABLE `vendor_master_comp`
  MODIFY `vm_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `workshop_master`
--
ALTER TABLE `workshop_master`
  MODIFY `ws_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `workshop_payment`
--
ALTER TABLE `workshop_payment`
  MODIFY `wpay_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `workshop_reg`
--
ALTER TABLE `workshop_reg`
  MODIFY `wreg_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
