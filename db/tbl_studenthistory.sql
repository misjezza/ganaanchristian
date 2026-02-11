-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3308
-- Generation Time: Jun 06, 2025 at 06:35 AM
-- Server version: 8.0.31
-- PHP Version: 8.0.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `rhemaportal`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_studenthistory`
--

DROP TABLE IF EXISTS `tbl_studenthistory`;
CREATE TABLE IF NOT EXISTS `tbl_studenthistory` (
  `id` int NOT NULL AUTO_INCREMENT,
  `EntryDate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `sID` varchar(25) NOT NULL,
  `student_status` varchar(10) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `statustag` int NOT NULL COMMENT '0=pending,1=approved,2=clearance,3=enrolled,4=Drop',
  `remarks` varchar(100) NOT NULL,
  `createdDate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=29 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_studenthistory`
--

INSERT INTO `tbl_studenthistory` (`id`, `EntryDate`, `sID`, `student_status`, `statustag`, `remarks`, `createdDate`) VALUES
(1, '2024-02-13 07:09:35', '20240213000', 'Enrolled', 1, 'Enrolled', '2025-06-05 09:04:57'),
(2, '2024-02-13 07:21:20', '20240213001', 'Enrolled', 1, 'Enrolled', '2025-06-05 09:05:01'),
(3, '2024-02-13 07:30:27', '20240213002', 'Enrolled', 1, 'Enrolled', '2025-06-05 09:05:04'),
(4, '2024-02-13 07:36:52', '20240213003', 'Enrolled', 1, 'Enrolled', '2025-06-05 09:05:08'),
(5, '2024-02-13 07:43:16', '20240213004', 'Enrolled', 1, 'Enrolled', '2025-06-05 09:05:12'),
(6, '2024-02-13 07:49:19', '20240213005', 'Enrolled', 1, 'Enrolled', '2025-06-05 09:05:16'),
(7, '2024-02-13 07:53:41', '20240213006', 'Enrolled', 1, 'Enrolled', '2025-06-05 09:05:20'),
(8, '2024-02-13 07:59:11', '20240213007', 'Enrolled', 1, 'Enrolled', '2025-06-05 09:05:23'),
(9, '2024-02-13 08:04:17', '20240213008', 'Enrolled', 1, 'Enrolled', '2025-06-05 09:05:27'),
(10, '2024-02-13 08:15:34', '20240213009', 'Enrolled', 1, 'Enrolled', '2025-06-05 09:05:31'),
(11, '2024-02-13 08:41:14', '20240213010', 'Enrolled', 1, 'Enrolled', '2025-06-05 09:05:34'),
(12, '2024-02-20 04:42:03', '20240213012', 'Enrolled', 1, 'Enrolled', '2025-06-05 09:05:38'),
(13, '2024-02-20 04:46:31', '20240213013', 'Enrolled', 1, 'Enrolled', '2025-06-05 09:05:41'),
(14, '2024-07-06 11:48:54', '20240706014', 'Enrolled', 1, 'Enrolled', '2025-06-05 09:06:19'),
(15, '2024-07-06 11:50:53', '20240706015', 'Enrolled', 1, 'Enrolled', '2025-06-05 09:06:23'),
(16, '2024-07-06 11:52:40', '20240706016', 'Enrolled', 1, 'Enrolled', '2025-06-05 09:06:27'),
(17, '2024-04-23 22:31:06', '20210423000002', 'Enrolled', 1, 'Enrolled', '2025-06-05 09:06:32'),
(18, '2024-03-21 07:00:29', '20220321000000', 'Enrolled', 1, 'Enrolled', '2025-06-05 09:06:37'),
(19, '2024-03-21 07:18:54', '20220321000001', 'Enrolled', 1, 'Enrolled', '2025-06-05 09:06:41'),
(20, '2025-06-05 11:17:39', '20240213006', 'NOT ENROLL', 4, 'NOT ENROLLED', '2025-06-05 11:17:39'),
(21, '2025-06-05 11:17:53', '20220321000001', 'NOT ENROLL', 4, 'NOT ENROLLED', '2025-06-05 11:17:53'),
(22, '2025-06-05 11:18:03', '20240213009', 'NOT ENROLL', 4, 'NOT ENROLLED', '2025-06-05 11:18:03'),
(23, '2025-06-05 11:18:17', '20210423000002', 'NOT ENROLL', 4, 'NOT ENROLLED', '2025-06-05 11:18:17'),
(24, '2025-06-05 11:18:28', '20240213012', 'NOT ENROLL', 4, 'NOT ENROLLED', '2025-06-05 11:18:28'),
(25, '2025-06-05 11:18:41', '20240213013', 'NOT ENROLL', 4, 'NOT ENROLLED', '2025-06-05 11:18:41'),
(26, '2025-06-05 11:18:51', '20220321000000', 'NOT ENROLL', 4, 'NOT ENROLLED', '2025-06-05 11:18:51'),
(27, '2025-06-05 11:18:57', '20240213010', 'NOT ENROLL', 4, 'NOT ENROLLED', '2025-06-05 11:18:57'),
(28, '2025-06-05 11:19:03', '20240213007', 'NOT ENROLL', 4, 'NOT ENROLLED', '2025-06-05 11:19:03');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
