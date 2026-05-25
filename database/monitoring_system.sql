-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 25, 2026 at 11:56 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `monitoring_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(100) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`, `full_name`, `created_at`) VALUES
(1, 'admin', '$2y$10$DSAOheRG3flONr0rqWMWd.NyvqVUcpLNo/1804CFeaMY7CdZypgyS', 'CCS Administrator', '2026-05-19 00:16:34');

-- --------------------------------------------------------

--
-- Table structure for table `announcements`
--

CREATE TABLE `announcements` (
  `id` int(11) NOT NULL,
  `posted_by` varchar(100) NOT NULL DEFAULT 'CCS Admin',
  `content` text NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `announcements`
--

INSERT INTO `announcements` (`id`, `posted_by`, `content`, `created_at`) VALUES
(1, 'CCS Admin', 'Hello New Students!!', '2026-05-25 17:00:31'),
(2, 'CCS Admin', 'Goodluck to your Final Exams so study well', '2026-05-25 17:00:41'),
(3, 'CCS Admin', 'Good PM Users', '2026-05-25 17:45:10');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id` int(11) NOT NULL,
  `sit_in_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `rating` int(11) NOT NULL,
  `message` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`id`, `sit_in_id`, `user_id`, `rating`, `message`, `created_at`) VALUES
(1, 18, 2312345, 2, 'Lag ang pc :(', '2026-05-25 16:59:39'),
(2, 21, 2354321, 4, 'Nays ang vibes', '2026-05-25 17:00:10'),
(3, 25, 23798606, 2, 'Lasg ang pc', '2026-05-25 17:47:22');

-- --------------------------------------------------------

--
-- Table structure for table `labs`
--

CREATE TABLE `labs` (
  `id` int(11) NOT NULL,
  `lab_number` varchar(50) NOT NULL,
  `capacity` int(11) DEFAULT 0,
  `status` varchar(20) NOT NULL DEFAULT 'ACTIVE',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `labs`
--

INSERT INTO `labs` (`id`, `lab_number`, `capacity`, `status`, `created_at`) VALUES
(1, '524', 30, 'ACTIVE', '2026-05-25 16:25:05'),
(2, '528', 30, 'ACTIVE', '2026-05-25 16:25:17'),
(3, '526', 30, 'ACTIVE', '2026-05-25 16:25:32'),
(4, '530', 30, 'ACTIVE', '2026-05-25 16:25:45'),
(5, '542', 30, 'ACTIVE', '2026-05-25 16:25:54'),
(6, '544', 30, 'ACTIVE', '2026-05-25 16:26:02');

-- --------------------------------------------------------

--
-- Table structure for table `lab_pcs`
--

CREATE TABLE `lab_pcs` (
  `id` int(11) NOT NULL,
  `lab_number` varchar(50) NOT NULL,
  `pc_number` varchar(10) NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'AVAILABLE',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lab_pcs`
--

INSERT INTO `lab_pcs` (`id`, `lab_number`, `pc_number`, `status`, `created_at`) VALUES
(1, '524', '01', 'MAINTENANCE', '2026-05-25 16:25:05'),
(2, '524', '02', 'AVAILABLE', '2026-05-25 16:25:05'),
(3, '524', '03', 'AVAILABLE', '2026-05-25 16:25:05'),
(4, '524', '04', 'AVAILABLE', '2026-05-25 16:25:05'),
(5, '524', '05', 'MAINTENANCE', '2026-05-25 16:25:05'),
(6, '524', '06', 'AVAILABLE', '2026-05-25 16:25:05'),
(7, '524', '07', 'AVAILABLE', '2026-05-25 16:25:05'),
(8, '524', '08', 'AVAILABLE', '2026-05-25 16:25:05'),
(9, '524', '09', 'AVAILABLE', '2026-05-25 16:25:05'),
(10, '524', '10', 'AVAILABLE', '2026-05-25 16:25:05'),
(11, '524', '11', 'AVAILABLE', '2026-05-25 16:25:05'),
(12, '524', '12', 'AVAILABLE', '2026-05-25 16:25:05'),
(13, '524', '13', 'AVAILABLE', '2026-05-25 16:25:05'),
(14, '524', '14', 'AVAILABLE', '2026-05-25 16:25:05'),
(15, '524', '15', 'AVAILABLE', '2026-05-25 16:25:05'),
(16, '524', '16', 'AVAILABLE', '2026-05-25 16:25:05'),
(17, '524', '17', 'AVAILABLE', '2026-05-25 16:25:05'),
(18, '524', '18', 'AVAILABLE', '2026-05-25 16:25:05'),
(19, '524', '19', 'AVAILABLE', '2026-05-25 16:25:05'),
(20, '524', '20', 'AVAILABLE', '2026-05-25 16:25:05'),
(21, '524', '21', 'AVAILABLE', '2026-05-25 16:25:05'),
(22, '524', '22', 'AVAILABLE', '2026-05-25 16:25:05'),
(23, '524', '23', 'AVAILABLE', '2026-05-25 16:25:05'),
(24, '524', '24', 'AVAILABLE', '2026-05-25 16:25:05'),
(25, '524', '25', 'AVAILABLE', '2026-05-25 16:25:05'),
(26, '524', '26', 'AVAILABLE', '2026-05-25 16:25:05'),
(27, '524', '27', 'AVAILABLE', '2026-05-25 16:25:05'),
(28, '524', '28', 'AVAILABLE', '2026-05-25 16:25:05'),
(29, '524', '29', 'AVAILABLE', '2026-05-25 16:25:05'),
(30, '524', '30', 'AVAILABLE', '2026-05-25 16:25:05'),
(31, '528', '01', 'AVAILABLE', '2026-05-25 16:25:17'),
(32, '528', '02', 'AVAILABLE', '2026-05-25 16:25:17'),
(33, '528', '03', 'AVAILABLE', '2026-05-25 16:25:17'),
(34, '528', '04', 'AVAILABLE', '2026-05-25 16:25:17'),
(35, '528', '05', 'AVAILABLE', '2026-05-25 16:25:17'),
(36, '528', '06', 'AVAILABLE', '2026-05-25 16:25:17'),
(37, '528', '07', 'AVAILABLE', '2026-05-25 16:25:17'),
(38, '528', '08', 'AVAILABLE', '2026-05-25 16:25:17'),
(39, '528', '09', 'AVAILABLE', '2026-05-25 16:25:17'),
(40, '528', '10', 'AVAILABLE', '2026-05-25 16:25:17'),
(41, '528', '11', 'AVAILABLE', '2026-05-25 16:25:17'),
(42, '528', '12', 'AVAILABLE', '2026-05-25 16:25:17'),
(43, '528', '13', 'AVAILABLE', '2026-05-25 16:25:17'),
(44, '528', '14', 'AVAILABLE', '2026-05-25 16:25:17'),
(45, '528', '15', 'AVAILABLE', '2026-05-25 16:25:17'),
(46, '528', '16', 'AVAILABLE', '2026-05-25 16:25:17'),
(47, '528', '17', 'AVAILABLE', '2026-05-25 16:25:17'),
(48, '528', '18', 'AVAILABLE', '2026-05-25 16:25:17'),
(49, '528', '19', 'AVAILABLE', '2026-05-25 16:25:17'),
(50, '528', '20', 'AVAILABLE', '2026-05-25 16:25:17'),
(51, '528', '21', 'AVAILABLE', '2026-05-25 16:25:17'),
(52, '528', '22', 'AVAILABLE', '2026-05-25 16:25:17'),
(53, '528', '23', 'AVAILABLE', '2026-05-25 16:25:17'),
(54, '528', '24', 'AVAILABLE', '2026-05-25 16:25:17'),
(55, '528', '25', 'AVAILABLE', '2026-05-25 16:25:17'),
(56, '528', '26', 'AVAILABLE', '2026-05-25 16:25:17'),
(57, '528', '27', 'AVAILABLE', '2026-05-25 16:25:17'),
(58, '528', '28', 'AVAILABLE', '2026-05-25 16:25:17'),
(59, '528', '29', 'AVAILABLE', '2026-05-25 16:25:17'),
(60, '528', '30', 'AVAILABLE', '2026-05-25 16:25:17'),
(91, '526', '01', 'AVAILABLE', '2026-05-25 16:25:32'),
(92, '526', '02', 'AVAILABLE', '2026-05-25 16:25:32'),
(93, '526', '03', 'AVAILABLE', '2026-05-25 16:25:32'),
(94, '526', '04', 'AVAILABLE', '2026-05-25 16:25:32'),
(95, '526', '05', 'AVAILABLE', '2026-05-25 16:25:32'),
(96, '526', '06', 'AVAILABLE', '2026-05-25 16:25:32'),
(97, '526', '07', 'AVAILABLE', '2026-05-25 16:25:32'),
(98, '526', '08', 'AVAILABLE', '2026-05-25 16:25:32'),
(99, '526', '09', 'AVAILABLE', '2026-05-25 16:25:32'),
(100, '526', '10', 'AVAILABLE', '2026-05-25 16:25:32'),
(101, '526', '11', 'AVAILABLE', '2026-05-25 16:25:32'),
(102, '526', '12', 'AVAILABLE', '2026-05-25 16:25:32'),
(103, '526', '13', 'AVAILABLE', '2026-05-25 16:25:32'),
(104, '526', '14', 'AVAILABLE', '2026-05-25 16:25:32'),
(105, '526', '15', 'AVAILABLE', '2026-05-25 16:25:32'),
(106, '526', '16', 'AVAILABLE', '2026-05-25 16:25:32'),
(107, '526', '17', 'AVAILABLE', '2026-05-25 16:25:32'),
(108, '526', '18', 'AVAILABLE', '2026-05-25 16:25:32'),
(109, '526', '19', 'AVAILABLE', '2026-05-25 16:25:32'),
(110, '526', '20', 'AVAILABLE', '2026-05-25 16:25:32'),
(111, '526', '21', 'AVAILABLE', '2026-05-25 16:25:32'),
(112, '526', '22', 'AVAILABLE', '2026-05-25 16:25:32'),
(113, '526', '23', 'AVAILABLE', '2026-05-25 16:25:32'),
(114, '526', '24', 'AVAILABLE', '2026-05-25 16:25:32'),
(115, '526', '25', 'AVAILABLE', '2026-05-25 16:25:32'),
(116, '526', '26', 'AVAILABLE', '2026-05-25 16:25:32'),
(117, '526', '27', 'AVAILABLE', '2026-05-25 16:25:32'),
(118, '526', '28', 'AVAILABLE', '2026-05-25 16:25:32'),
(119, '526', '29', 'AVAILABLE', '2026-05-25 16:25:32'),
(120, '526', '30', 'AVAILABLE', '2026-05-25 16:25:32'),
(121, '530', '01', 'AVAILABLE', '2026-05-25 16:25:45'),
(122, '530', '02', 'AVAILABLE', '2026-05-25 16:25:45'),
(123, '530', '03', 'AVAILABLE', '2026-05-25 16:25:45'),
(124, '530', '04', 'AVAILABLE', '2026-05-25 16:25:45'),
(125, '530', '05', 'AVAILABLE', '2026-05-25 16:25:45'),
(126, '530', '06', 'AVAILABLE', '2026-05-25 16:25:45'),
(127, '530', '07', 'AVAILABLE', '2026-05-25 16:25:45'),
(128, '530', '08', 'AVAILABLE', '2026-05-25 16:25:45'),
(129, '530', '09', 'AVAILABLE', '2026-05-25 16:25:45'),
(130, '530', '10', 'AVAILABLE', '2026-05-25 16:25:45'),
(131, '530', '11', 'AVAILABLE', '2026-05-25 16:25:45'),
(132, '530', '12', 'AVAILABLE', '2026-05-25 16:25:45'),
(133, '530', '13', 'AVAILABLE', '2026-05-25 16:25:45'),
(134, '530', '14', 'AVAILABLE', '2026-05-25 16:25:45'),
(135, '530', '15', 'AVAILABLE', '2026-05-25 16:25:45'),
(136, '530', '16', 'AVAILABLE', '2026-05-25 16:25:45'),
(137, '530', '17', 'AVAILABLE', '2026-05-25 16:25:45'),
(138, '530', '18', 'AVAILABLE', '2026-05-25 16:25:45'),
(139, '530', '19', 'AVAILABLE', '2026-05-25 16:25:45'),
(140, '530', '20', 'AVAILABLE', '2026-05-25 16:25:45'),
(141, '530', '21', 'AVAILABLE', '2026-05-25 16:25:45'),
(142, '530', '22', 'AVAILABLE', '2026-05-25 16:25:45'),
(143, '530', '23', 'AVAILABLE', '2026-05-25 16:25:45'),
(144, '530', '24', 'AVAILABLE', '2026-05-25 16:25:45'),
(145, '530', '25', 'AVAILABLE', '2026-05-25 16:25:45'),
(146, '530', '26', 'AVAILABLE', '2026-05-25 16:25:45'),
(147, '530', '27', 'AVAILABLE', '2026-05-25 16:25:45'),
(148, '530', '28', 'AVAILABLE', '2026-05-25 16:25:45'),
(149, '530', '29', 'AVAILABLE', '2026-05-25 16:25:45'),
(150, '530', '30', 'AVAILABLE', '2026-05-25 16:25:45'),
(151, '542', '01', 'AVAILABLE', '2026-05-25 16:25:54'),
(152, '542', '02', 'AVAILABLE', '2026-05-25 16:25:54'),
(153, '542', '03', 'AVAILABLE', '2026-05-25 16:25:54'),
(154, '542', '04', 'AVAILABLE', '2026-05-25 16:25:54'),
(155, '542', '05', 'AVAILABLE', '2026-05-25 16:25:54'),
(156, '542', '06', 'AVAILABLE', '2026-05-25 16:25:54'),
(157, '542', '07', 'AVAILABLE', '2026-05-25 16:25:54'),
(158, '542', '08', 'AVAILABLE', '2026-05-25 16:25:54'),
(159, '542', '09', 'AVAILABLE', '2026-05-25 16:25:54'),
(160, '542', '10', 'AVAILABLE', '2026-05-25 16:25:54'),
(161, '542', '11', 'AVAILABLE', '2026-05-25 16:25:54'),
(162, '542', '12', 'AVAILABLE', '2026-05-25 16:25:54'),
(163, '542', '13', 'AVAILABLE', '2026-05-25 16:25:54'),
(164, '542', '14', 'AVAILABLE', '2026-05-25 16:25:54'),
(165, '542', '15', 'AVAILABLE', '2026-05-25 16:25:54'),
(166, '542', '16', 'AVAILABLE', '2026-05-25 16:25:54'),
(167, '542', '17', 'AVAILABLE', '2026-05-25 16:25:54'),
(168, '542', '18', 'AVAILABLE', '2026-05-25 16:25:54'),
(169, '542', '19', 'AVAILABLE', '2026-05-25 16:25:54'),
(170, '542', '20', 'AVAILABLE', '2026-05-25 16:25:54'),
(171, '542', '21', 'AVAILABLE', '2026-05-25 16:25:54'),
(172, '542', '22', 'AVAILABLE', '2026-05-25 16:25:54'),
(173, '542', '23', 'AVAILABLE', '2026-05-25 16:25:54'),
(174, '542', '24', 'AVAILABLE', '2026-05-25 16:25:54'),
(175, '542', '25', 'AVAILABLE', '2026-05-25 16:25:54'),
(176, '542', '26', 'AVAILABLE', '2026-05-25 16:25:54'),
(177, '542', '27', 'AVAILABLE', '2026-05-25 16:25:54'),
(178, '542', '28', 'AVAILABLE', '2026-05-25 16:25:54'),
(179, '542', '29', 'AVAILABLE', '2026-05-25 16:25:54'),
(180, '542', '30', 'AVAILABLE', '2026-05-25 16:25:54'),
(181, '544', '01', 'AVAILABLE', '2026-05-25 16:26:02'),
(182, '544', '02', 'AVAILABLE', '2026-05-25 16:26:02'),
(183, '544', '03', 'AVAILABLE', '2026-05-25 16:26:02'),
(184, '544', '04', 'AVAILABLE', '2026-05-25 16:26:02'),
(185, '544', '05', 'AVAILABLE', '2026-05-25 16:26:02'),
(186, '544', '06', 'AVAILABLE', '2026-05-25 16:26:02'),
(187, '544', '07', 'AVAILABLE', '2026-05-25 16:26:02'),
(188, '544', '08', 'AVAILABLE', '2026-05-25 16:26:02'),
(189, '544', '09', 'AVAILABLE', '2026-05-25 16:26:02'),
(190, '544', '10', 'AVAILABLE', '2026-05-25 16:26:02'),
(191, '544', '11', 'AVAILABLE', '2026-05-25 16:26:02'),
(192, '544', '12', 'AVAILABLE', '2026-05-25 16:26:02'),
(193, '544', '13', 'AVAILABLE', '2026-05-25 16:26:02'),
(194, '544', '14', 'AVAILABLE', '2026-05-25 16:26:02'),
(195, '544', '15', 'AVAILABLE', '2026-05-25 16:26:02'),
(196, '544', '16', 'AVAILABLE', '2026-05-25 16:26:02'),
(197, '544', '17', 'AVAILABLE', '2026-05-25 16:26:02'),
(198, '544', '18', 'AVAILABLE', '2026-05-25 16:26:02'),
(199, '544', '19', 'AVAILABLE', '2026-05-25 16:26:02'),
(200, '544', '20', 'AVAILABLE', '2026-05-25 16:26:02'),
(201, '544', '21', 'AVAILABLE', '2026-05-25 16:26:02'),
(202, '544', '22', 'AVAILABLE', '2026-05-25 16:26:02'),
(203, '544', '23', 'AVAILABLE', '2026-05-25 16:26:02'),
(204, '544', '24', 'AVAILABLE', '2026-05-25 16:26:02'),
(205, '544', '25', 'AVAILABLE', '2026-05-25 16:26:02'),
(206, '544', '26', 'AVAILABLE', '2026-05-25 16:26:02'),
(207, '544', '27', 'AVAILABLE', '2026-05-25 16:26:02'),
(208, '544', '28', 'AVAILABLE', '2026-05-25 16:26:02'),
(209, '544', '29', 'AVAILABLE', '2026-05-25 16:26:02'),
(210, '544', '30', 'AVAILABLE', '2026-05-25 16:26:02');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `type` varchar(50) NOT NULL,
  `message` text NOT NULL,
  `icon` varchar(50) DEFAULT '?',
  `is_read` tinyint(1) DEFAULT 0,
  `last_viewed` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `type`, `message`, `icon`, `is_read`, `last_viewed`, `created_at`) VALUES
(1, 2354321, 'sit_in_logout', 'Your sit-in session has been logged out', '🚪', 0, NULL, '2026-05-25 16:31:41'),
(2, 2312345, 'sit_in_logout', 'Your sit-in session has been logged out', '🚪', 0, NULL, '2026-05-25 16:31:44'),
(3, 123321, 'sit_in_logout', 'Your sit-in session has been logged out', '🚪', 0, NULL, '2026-05-25 16:42:09'),
(4, 2312345, 'sit_in_logout', 'Your sit-in session has been logged out', '🚪', 0, NULL, '2026-05-25 16:42:11'),
(5, 2312345, 'sit_in_logout', 'Your sit-in session has been logged out', '🚪', 0, NULL, '2026-05-25 17:05:22'),
(6, 23798606, 'sit_in_logout', 'Your sit-in session has been logged out', '🚪', 0, NULL, '2026-05-25 17:05:25'),
(7, 23798606, 'sit_in_logout', 'Your sit-in session has been logged out', '🚪', 0, NULL, '2026-05-25 17:05:51'),
(8, 23798606, 'sit_in_logout', 'Your sit-in session has been logged out', '🚪', 0, NULL, '2026-05-25 17:49:35');

-- --------------------------------------------------------

--
-- Table structure for table `sit_ins`
--

CREATE TABLE `sit_ins` (
  `sit_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `purpose` varchar(100) NOT NULL,
  `lab` varchar(50) NOT NULL,
  `lab_number` varchar(50) NOT NULL DEFAULT '',
  `pc_number` varchar(10) DEFAULT NULL,
  `reservation_date` date DEFAULT NULL,
  `reservation_time` time DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `status` varchar(20) DEFAULT 'ACTIVE',
  `time_in` datetime DEFAULT NULL,
  `login_time` datetime DEFAULT NULL,
  `time_out` datetime DEFAULT NULL,
  `logout_time` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `reward_points` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sit_ins`
--

INSERT INTO `sit_ins` (`sit_id`, `student_id`, `purpose`, `lab`, `lab_number`, `pc_number`, `reservation_date`, `reservation_time`, `notes`, `status`, `time_in`, `login_time`, `time_out`, `logout_time`, `created_at`, `reward_points`) VALUES
(1, 23798606, 'C Programming', '525', '', NULL, NULL, NULL, NULL, 'COMPLETED', '2026-05-04 20:23:20', '2026-05-04 20:23:20', '2026-05-04 20:54:29', '2026-05-04 20:54:29', '2026-05-19 17:39:22', 0),
(2, 23798606, 'C Programming', '525', '', NULL, NULL, NULL, NULL, 'COMPLETED', '2026-05-04 20:23:20', '2026-05-04 20:23:20', '2026-05-04 20:44:33', '2026-05-04 20:44:33', '2026-05-19 17:39:22', 0),
(3, 23798606, 'Java Programming', '526', '', NULL, NULL, NULL, NULL, 'COMPLETED', '2026-05-04 20:28:57', '2026-05-04 20:28:57', '2026-05-04 20:39:22', '2026-05-04 20:39:22', '2026-05-19 17:39:22', 0),
(4, 23798606, 'Java Programming', '526', '', NULL, NULL, NULL, NULL, 'COMPLETED', '2026-05-04 20:55:21', '2026-05-04 20:55:21', '2026-05-04 20:55:31', '2026-05-04 20:55:31', '2026-05-19 17:39:22', 0),
(5, 23798606, 'C Programming', '525', '', NULL, NULL, NULL, NULL, 'COMPLETED', '2026-05-11 22:09:34', '2026-05-11 22:09:34', '2026-05-19 14:47:53', '2026-05-19 14:47:53', '2026-05-19 17:39:22', 0),
(6, 23798606, 'C Programming', '526', '', NULL, NULL, NULL, NULL, 'COMPLETED', '2026-05-11 22:22:11', '2026-05-11 22:22:11', '2026-05-19 14:47:35', '2026-05-19 14:47:35', '2026-05-19 17:39:22', 0),
(7, 23798606, 'Java Programming', '524', '524', '10', '2026-05-19', '22:30:00', '', 'APPROVED', NULL, NULL, NULL, NULL, '2026-05-19 19:29:55', 0),
(8, 23798606, 'C Programming', '525', '525', '13', '2026-05-20', '22:42:00', '', 'COMPLETED', '2026-05-20 00:27:36', '2026-05-20 00:27:36', '2026-05-20 00:27:45', '2026-05-20 00:27:45', '2026-05-19 19:41:44', 0),
(9, 23798606, 'Java Programming', '525', '525', '14', '2026-05-20', '23:53:00', '', 'COMPLETED', '2026-05-19 19:53:01', '2026-05-19 19:53:01', '2026-05-19 19:53:28', '2026-05-19 19:53:28', '2026-05-19 19:51:38', 0),
(10, 123321, 'Java Programming', '525', '', '14', NULL, NULL, NULL, 'COMPLETED', '2026-05-20 00:38:56', '2026-05-20 00:38:56', '2026-05-20 00:43:48', '2026-05-20 00:43:48', '2026-05-20 00:38:56', 0),
(11, 123321, 'C Programming', '525', '', '13', NULL, NULL, NULL, 'COMPLETED', '2026-05-20 00:47:32', '2026-05-20 00:47:32', '2026-05-20 00:47:38', '2026-05-20 00:47:38', '2026-05-20 00:47:32', 0),
(12, 123321, 'C Programming', '525', '', '15', NULL, NULL, NULL, 'COMPLETED', '2026-05-20 00:49:18', '2026-05-20 00:49:18', '2026-05-20 00:49:43', '2026-05-20 00:49:43', '2026-05-20 00:49:18', 0),
(13, 23798606, 'Java Programming', '526', '', '13', NULL, NULL, NULL, 'COMPLETED', '2026-05-20 00:51:43', '2026-05-20 00:51:43', '2026-05-20 00:53:33', '2026-05-20 00:51:48', '2026-05-20 00:51:43', 0),
(14, 23798606, 'Java Programming', '525', '', '12', NULL, NULL, NULL, 'COMPLETED', '2026-05-20 00:53:53', '2026-05-20 00:53:53', NULL, '2026-05-20 00:55:31', '2026-05-20 00:53:53', 1),
(15, 23798606, 'Java Programming', '525', '', '11', NULL, NULL, NULL, 'COMPLETED', '2026-05-20 00:58:27', '2026-05-20 00:58:27', '2026-05-20 01:14:31', '2026-05-20 01:14:31', '2026-05-20 00:58:27', 0),
(16, 123321, 'C Programming', '526', '', '14', NULL, NULL, NULL, 'COMPLETED', '2026-05-20 00:59:01', '2026-05-20 00:59:01', '2026-05-20 01:24:59', '2026-05-20 01:24:59', '2026-05-20 00:59:01', 1),
(17, 23798606, 'Java Programming', '526', '', '10', NULL, NULL, NULL, 'COMPLETED', '2026-05-20 01:25:12', '2026-05-20 01:25:12', '2026-05-20 01:28:18', '2026-05-20 01:28:18', '2026-05-20 01:25:12', 1),
(18, 2312345, 'Java Programming', '530', '530', '09', '2026-05-25', '21:30:00', '', 'COMPLETED', '2026-05-25 16:31:55', '2026-05-25 16:31:55', '2026-05-25 16:42:11', '2026-05-25 16:42:11', '2026-05-25 16:28:58', 1),
(19, 2312345, 'Java Programming', '542', '542', '07', '2026-05-25', '21:31:00', '', 'COMPLETED', '2026-05-25 16:30:54', '2026-05-25 16:30:54', '2026-05-25 16:31:44', '2026-05-25 16:31:44', '2026-05-25 16:29:20', 1),
(20, 2354321, 'C Programming', '544', '544', '02', '2026-05-26', '16:30:00', '', 'CANCELLED', NULL, NULL, NULL, NULL, '2026-05-25 16:29:47', 0),
(21, 2354321, 'Java Programming', '530', '530', '10', '2026-05-25', '17:29:00', '', 'COMPLETED', '2026-05-25 16:30:50', '2026-05-25 16:30:50', '2026-05-25 16:31:41', '2026-05-25 16:31:41', '2026-05-25 16:30:04', 1),
(22, 123321, 'Java Programming', '530', '', '12', NULL, NULL, NULL, 'COMPLETED', '2026-05-25 16:32:33', '2026-05-25 16:32:33', '2026-05-25 16:42:09', '2026-05-25 16:42:09', '2026-05-25 16:32:33', 1),
(23, 23798606, 'Java Programming', '530', '', '12', NULL, NULL, NULL, 'COMPLETED', '2026-05-25 17:01:50', '2026-05-25 17:01:50', '2026-05-25 17:05:25', '2026-05-25 17:05:25', '2026-05-25 17:01:50', 1),
(24, 2312345, 'Java Programming', '542', '', '11', NULL, NULL, NULL, 'COMPLETED', '2026-05-25 17:02:09', '2026-05-25 17:02:09', '2026-05-25 17:05:22', '2026-05-25 17:05:22', '2026-05-25 17:02:09', 1),
(25, 23798606, 'Python Project', '528', '', '13', NULL, NULL, NULL, 'COMPLETED', '2026-05-25 17:05:45', '2026-05-25 17:05:45', '2026-05-25 17:05:51', '2026-05-25 17:05:51', '2026-05-25 17:05:45', 1),
(26, 23798606, 'Python Project', '544', '', '27', NULL, NULL, NULL, 'ACTIVE', '2026-05-25 17:06:10', '2026-05-25 17:06:10', NULL, NULL, '2026-05-25 17:06:10', 0),
(27, 2312345, 'Research', '528', '', '14', NULL, NULL, NULL, 'ACTIVE', '2026-05-25 17:06:20', '2026-05-25 17:06:20', NULL, NULL, '2026-05-25 17:06:20', 0),
(28, 23798606, 'Capstone Project', '526', '526', '06', '2026-05-25', '18:46:00', '', 'COMPLETED', '2026-05-25 17:49:27', '2026-05-25 17:49:27', '2026-05-25 17:49:35', '2026-05-25 17:49:35', '2026-05-25 17:49:14', 1);

-- --------------------------------------------------------

--
-- Table structure for table `software_availability`
--

CREATE TABLE `software_availability` (
  `id` int(11) NOT NULL,
  `lab_number` varchar(50) NOT NULL,
  `software_name` varchar(100) NOT NULL,
  `version` varchar(50) DEFAULT NULL,
  `category` varchar(50) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `software_availability`
--

INSERT INTO `software_availability` (`id`, `lab_number`, `software_name`, `version`, `category`, `description`, `created_at`) VALUES
(1, '526', 'Git', '2.54.0', 'Version Control', 'Distributed version control system to track changes in source code.', '2026-05-25 16:34:53'),
(2, '524', 'Visual Studio', '2022 (v17.x)', 'IDE', 'Comprehensive Integrated Development Environment for enterprise software.VS CodeCode Editor1.117.xLightweight, extensible code editor for streamlined development.MySQLDatabase8.4 (LTS)Open-source relational database management system.XAMPPServer Environment8.2.x / 8.3.xLocal server stack containing Apache, MariaDB, and PHP.PythonProgramming Language3.13.xGeneral-purpose, high-level programming language.Notepad++Text Editor8.6.xFeature-rich, lightweight source code and text editor.', '2026-05-25 16:35:45'),
(3, '524', 'VS Code', '1.117.x', 'Code Editor', 'Lightweight, extensible code editor for streamlined development.', '2026-05-25 16:39:34'),
(4, '526', 'VS Code', '1.117.x', 'Code Editor', 'Lightweight, extensible code editor for streamlined development.', '2026-05-25 16:39:34'),
(5, '528', 'VS Code', '1.117.x', 'Code Editor', 'Lightweight, extensible code editor for streamlined development.', '2026-05-25 16:39:34'),
(6, '530', 'VS Code', '1.117.x', 'Code Editor', 'Lightweight, extensible code editor for streamlined development.', '2026-05-25 16:39:34'),
(7, '542', 'VS Code', '1.117.x', 'Code Editor', 'Lightweight, extensible code editor for streamlined development.', '2026-05-25 16:39:34'),
(8, '544', 'VS Code', '1.117.x', 'Code Editor', 'Lightweight, extensible code editor for streamlined development.', '2026-05-25 16:39:34'),
(9, '524', 'MySQL', '8.4 (LTS)', 'Database', 'Open-source relational database management system.', '2026-05-25 16:40:14'),
(10, '526', 'MySQL', '8.4 (LTS)', 'Database', 'Open-source relational database management system.', '2026-05-25 16:40:14'),
(11, '528', 'MySQL', '8.4 (LTS)', 'Database', 'Open-source relational database management system.', '2026-05-25 16:40:14'),
(12, '530', 'MySQL', '8.4 (LTS)', 'Database', 'Open-source relational database management system.', '2026-05-25 16:40:14'),
(13, '542', 'MySQL', '8.4 (LTS)', 'Database', 'Open-source relational database management system.', '2026-05-25 16:40:14'),
(14, '544', 'MySQL', '8.4 (LTS)', 'Database', 'Open-source relational database management system.', '2026-05-25 16:40:14');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `id_number` varchar(20) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `middle_name` varchar(50) DEFAULT NULL,
  `student_password` varchar(100) NOT NULL,
  `course` varchar(50) NOT NULL,
  `course_level` int(11) NOT NULL,
  `email` varchar(50) NOT NULL,
  `address` varchar(75) NOT NULL,
  `profile_image` varchar(100) DEFAULT 'IMG_Default.jpg',
  `session` int(11) DEFAULT 30,
  `remaining_sessions` int(11) DEFAULT 30,
  `points` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `id_number`, `last_name`, `first_name`, `middle_name`, `student_password`, `course`, `course_level`, `email`, `address`, `profile_image`, `session`, `remaining_sessions`, `points`) VALUES
(123321, '123321', 'Ocarol', 'Leandro', NULL, '$2y$10$jo/5BNBYeVJh00P6tSzZOuQOb1MjyOvmdMnRx/1Dera.4A51MQ5ji', 'BSIT', 3, '', '', 'IMG_Default.jpg', 30, 30, 2),
(2312345, '2312345', 'Aranda', 'June', 'Arnel', '$2y$10$dj3/kvKzMIC2aAeYJgSF4O76Ms5yllJTlRWimcwv/Gk.3I685k4Lm', 'BSCS', 3, 'june@gmail.com', 'Labangon,Cebu City', 'IMG_Default.jpg', 30, 30, 0),
(2354321, '2354321', 'Virgil', 'Mark', 'Jake', '$2y$10$yhq8MZ14bYDbrBIK7kPWNuvqIgBgQz.yyPqw7WmwFzKeQw0C4fVYW', 'BSIT', 3, 'mark@gmail.com', 'Guadalupe,Cebu City', 'IMG_Default.jpg', 30, 30, 1),
(23798606, '', 'Ocarol', 'Dwen', 'Cabalda', '$2y$10$hPMpSW2uG8xLSR/D60ALFOo0dE3Uv2UXr4dWb6PrneeTdzHdq2zSy', 'BSCS', 4, 'ocaroleandro@gmail.com', 'Pasil, Cebu City', 'IMG_23798606.jpg', 30, 29, 2);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `announcements`
--
ALTER TABLE `announcements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sit_in_id` (`sit_in_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `labs`
--
ALTER TABLE `labs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `lab_number` (`lab_number`);

--
-- Indexes for table `lab_pcs`
--
ALTER TABLE `lab_pcs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `lab_pc_unique` (`lab_number`,`pc_number`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `sit_ins`
--
ALTER TABLE `sit_ins`
  ADD PRIMARY KEY (`sit_id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `software_availability`
--
ALTER TABLE `software_availability`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `lab_software` (`lab_number`,`software_name`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id_number` (`id_number`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `announcements`
--
ALTER TABLE `announcements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `labs`
--
ALTER TABLE `labs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `lab_pcs`
--
ALTER TABLE `lab_pcs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=213;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `sit_ins`
--
ALTER TABLE `sit_ins`
  MODIFY `sit_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `software_availability`
--
ALTER TABLE `software_availability`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `feedback`
--
ALTER TABLE `feedback`
  ADD CONSTRAINT `feedback_ibfk_1` FOREIGN KEY (`sit_in_id`) REFERENCES `sit_ins` (`sit_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `feedback_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sit_ins`
--
ALTER TABLE `sit_ins`
  ADD CONSTRAINT `sit_ins_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
