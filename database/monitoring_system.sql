-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: May 19, 2026 at 08:10 PM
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
(1, 'CCS Admin', 'Hello USers', '2026-04-24 11:22:21'),
(2, 'CCS Admin', 'Hello Good Noon Users', '2026-04-24 11:26:16'),
(3, 'CCS Admin', 'Hiii', '2026-05-20 00:56:24');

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
(1, 6, 23798606, 5, 'sdasdw', '2026-05-19 17:38:12');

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
(2, '525', 30, 'ACTIVE', '2026-05-19 16:03:39'),
(3, '526', 30, 'ACTIVE', '2026-05-19 16:52:18'),
(4, '524', 20, 'ACTIVE', '2026-05-19 16:52:26');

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
(1, '525', '01', 'AVAILABLE', '2026-05-19 16:03:39'),
(2, '525', '02', 'AVAILABLE', '2026-05-19 16:03:39'),
(3, '525', '03', 'AVAILABLE', '2026-05-19 16:03:39'),
(4, '525', '04', 'AVAILABLE', '2026-05-19 16:03:39'),
(5, '525', '05', 'AVAILABLE', '2026-05-19 16:03:39'),
(6, '525', '06', 'AVAILABLE', '2026-05-19 16:03:39'),
(7, '525', '07', 'AVAILABLE', '2026-05-19 16:03:39'),
(8, '525', '08', 'AVAILABLE', '2026-05-19 16:03:39'),
(9, '525', '09', 'AVAILABLE', '2026-05-19 16:03:39'),
(10, '525', '10', 'AVAILABLE', '2026-05-19 16:03:39'),
(11, '525', '11', 'AVAILABLE', '2026-05-19 16:03:39'),
(12, '525', '12', 'AVAILABLE', '2026-05-19 16:03:39'),
(13, '525', '13', 'AVAILABLE', '2026-05-19 16:03:39'),
(14, '525', '14', 'AVAILABLE', '2026-05-19 16:03:39'),
(15, '525', '15', 'AVAILABLE', '2026-05-19 16:03:39'),
(16, '525', '16', 'AVAILABLE', '2026-05-19 16:03:39'),
(17, '525', '17', 'AVAILABLE', '2026-05-19 16:03:39'),
(18, '525', '18', 'AVAILABLE', '2026-05-19 16:03:39'),
(19, '525', '19', 'AVAILABLE', '2026-05-19 16:03:39'),
(20, '525', '20', 'AVAILABLE', '2026-05-19 16:03:39'),
(43, '525', '21', 'AVAILABLE', '2026-05-19 16:51:59'),
(44, '525', '22', 'AVAILABLE', '2026-05-19 16:51:59'),
(45, '525', '23', 'AVAILABLE', '2026-05-19 16:51:59'),
(46, '525', '24', 'AVAILABLE', '2026-05-19 16:51:59'),
(47, '525', '25', 'AVAILABLE', '2026-05-19 16:51:59'),
(48, '525', '26', 'AVAILABLE', '2026-05-19 16:51:59'),
(49, '525', '27', 'AVAILABLE', '2026-05-19 16:51:59'),
(50, '525', '28', 'AVAILABLE', '2026-05-19 16:51:59'),
(51, '525', '29', 'AVAILABLE', '2026-05-19 16:51:59'),
(52, '525', '30', 'AVAILABLE', '2026-05-19 16:51:59'),
(53, '526', '01', 'AVAILABLE', '2026-05-19 16:52:18'),
(54, '526', '02', 'AVAILABLE', '2026-05-19 16:52:18'),
(55, '526', '03', 'AVAILABLE', '2026-05-19 16:52:18'),
(56, '526', '04', 'AVAILABLE', '2026-05-19 16:52:18'),
(57, '526', '05', 'AVAILABLE', '2026-05-19 16:52:18'),
(58, '526', '06', 'AVAILABLE', '2026-05-19 16:52:18'),
(59, '526', '07', 'AVAILABLE', '2026-05-19 16:52:18'),
(60, '526', '08', 'AVAILABLE', '2026-05-19 16:52:18'),
(61, '526', '09', 'AVAILABLE', '2026-05-19 16:52:18'),
(62, '526', '10', 'AVAILABLE', '2026-05-19 16:52:18'),
(63, '526', '11', 'AVAILABLE', '2026-05-19 16:52:18'),
(64, '526', '12', 'AVAILABLE', '2026-05-19 16:52:18'),
(65, '526', '13', 'AVAILABLE', '2026-05-19 16:52:18'),
(66, '526', '14', 'AVAILABLE', '2026-05-19 16:52:18'),
(67, '526', '15', 'AVAILABLE', '2026-05-19 16:52:18'),
(68, '526', '16', 'AVAILABLE', '2026-05-19 16:52:18'),
(69, '526', '17', 'AVAILABLE', '2026-05-19 16:52:18'),
(70, '526', '18', 'AVAILABLE', '2026-05-19 16:52:18'),
(71, '526', '19', 'AVAILABLE', '2026-05-19 16:52:18'),
(72, '526', '20', 'AVAILABLE', '2026-05-19 16:52:18'),
(73, '526', '21', 'AVAILABLE', '2026-05-19 16:52:18'),
(74, '526', '22', 'AVAILABLE', '2026-05-19 16:52:18'),
(75, '526', '23', 'AVAILABLE', '2026-05-19 16:52:18'),
(76, '526', '24', 'AVAILABLE', '2026-05-19 16:52:18'),
(77, '526', '25', 'AVAILABLE', '2026-05-19 16:52:18'),
(78, '526', '26', 'AVAILABLE', '2026-05-19 16:52:18'),
(79, '526', '27', 'AVAILABLE', '2026-05-19 16:52:18'),
(80, '526', '28', 'AVAILABLE', '2026-05-19 16:52:18'),
(81, '526', '29', 'AVAILABLE', '2026-05-19 16:52:18'),
(82, '526', '30', 'AVAILABLE', '2026-05-19 16:52:18'),
(83, '524', '01', 'AVAILABLE', '2026-05-19 16:52:26'),
(84, '524', '02', 'AVAILABLE', '2026-05-19 16:52:26'),
(85, '524', '03', 'AVAILABLE', '2026-05-19 16:52:26'),
(86, '524', '04', 'AVAILABLE', '2026-05-19 16:52:26'),
(87, '524', '05', 'AVAILABLE', '2026-05-19 16:52:26'),
(88, '524', '06', 'AVAILABLE', '2026-05-19 16:52:26'),
(89, '524', '07', 'AVAILABLE', '2026-05-19 16:52:26'),
(90, '524', '08', 'AVAILABLE', '2026-05-19 16:52:26'),
(91, '524', '09', 'AVAILABLE', '2026-05-19 16:52:26'),
(92, '524', '10', 'AVAILABLE', '2026-05-19 16:52:26'),
(93, '524', '11', 'AVAILABLE', '2026-05-19 16:52:26'),
(94, '524', '12', 'AVAILABLE', '2026-05-19 16:52:26'),
(95, '524', '13', 'AVAILABLE', '2026-05-19 16:52:26'),
(96, '524', '14', 'AVAILABLE', '2026-05-19 16:52:26'),
(97, '524', '15', 'AVAILABLE', '2026-05-19 16:52:26'),
(98, '524', '16', 'AVAILABLE', '2026-05-19 16:52:26'),
(99, '524', '17', 'AVAILABLE', '2026-05-19 16:52:26'),
(100, '524', '18', 'AVAILABLE', '2026-05-19 16:52:26'),
(101, '524', '19', 'AVAILABLE', '2026-05-19 16:52:26'),
(102, '524', '20', 'AVAILABLE', '2026-05-19 16:52:26');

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
(1, 23798606, 'sit_in_logout', 'Your sit-in session has been logged out', '🚪', 0, NULL, '2026-05-20 00:55:31'),
(2, 23798606, 'sit_in_logout', 'Your sit-in session has been logged out', '🚪', 0, NULL, '2026-05-20 01:14:31'),
(3, 123321, 'sit_in_logout', 'Your sit-in session has been logged out', '🚪', 0, NULL, '2026-05-20 01:24:59'),
(4, 23798606, 'sit_in_logout', 'Your sit-in session has been logged out', '🚪', 0, NULL, '2026-05-20 01:28:18');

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
(17, 23798606, 'Java Programming', '526', '', '10', NULL, NULL, NULL, 'COMPLETED', '2026-05-20 01:25:12', '2026-05-20 01:25:12', '2026-05-20 01:28:18', '2026-05-20 01:28:18', '2026-05-20 01:25:12', 1);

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
(123321, '123321', 'Ocarol', 'Leandro', NULL, '$2y$10$jo/5BNBYeVJh00P6tSzZOuQOb1MjyOvmdMnRx/1Dera.4A51MQ5ji', 'BSIT', 3, '', '', 'IMG_Default.jpg', 30, 30, 1),
(23798606, '', 'Ocarol', 'Dwen', 'Cabalda', '$2y$10$hPMpSW2uG8xLSR/D60ALFOo0dE3Uv2UXr4dWb6PrneeTdzHdq2zSy', 'BSCS', 4, 'ocaroleandro@gmail.com', 'Pasil, Cebu City', 'IMG_23798606.jpg', 30, 30, 2);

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `labs`
--
ALTER TABLE `labs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `lab_pcs`
--
ALTER TABLE `lab_pcs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=103;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `sit_ins`
--
ALTER TABLE `sit_ins`
  MODIFY `sit_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `software_availability`
--
ALTER TABLE `software_availability`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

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
