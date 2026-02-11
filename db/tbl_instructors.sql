-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Sep 27, 2025 at 03:07 AM
-- Server version: 5.7.36
-- PHP Version: 7.4.26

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
-- Table structure for table `tbl_instructors`
--

DROP TABLE IF EXISTS `tbl_instructors`;
CREATE TABLE IF NOT EXISTS `tbl_instructors` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `createddate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `instructorID` varchar(15) NOT NULL,
  `Firstname` varchar(25) NOT NULL,
  `Lastname` varchar(25) NOT NULL,
  `desig` varchar(10) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=15 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_instructors`
--

INSERT INTO `tbl_instructors` (`id`, `createddate`, `instructorID`, `Firstname`, `Lastname`, `desig`) VALUES
(1, '2024-01-14 17:18:53', '00000', 'IT', '', 'IT'),
(6, '2024-02-13 09:01:35', 'RF0001', 'JERRY SR', 'CARBAJOSA', 'RF'),
(3, '2024-02-13 06:34:27', 'RA0001', 'EMMIE', 'CABANAG', 'RA'),
(4, '2024-02-13 06:58:42', 'RA0002', 'MA. CHERYL', 'CARBAJOSA', 'RA'),
(5, '2024-02-13 06:59:12', 'RA0003', 'JEEZRYL', 'INOT', 'RA'),
(7, '2024-02-13 09:03:01', 'RF0002', 'APOSTLE MIKE, SR', 'KEYES', 'RF'),
(8, '2024-02-13 09:04:24', 'RF0003', 'ROLANDO', 'PAMARAN', 'RF'),
(9, '2024-02-13 09:05:35', 'RF0004', 'PAUL SR.', 'POPOWICH', 'RF'),
(10, '2024-02-13 09:07:18', 'RF0005', 'JENNIFER', 'POPOWICH', 'RF'),
(11, '2024-02-13 09:11:14', 'RF0006', 'JESARDY', 'PANERIO', 'RF'),
(12, '2024-09-04 08:37:25', 'RF0007', 'ETHEL', 'KEYES', 'RF'),
(13, '2024-09-04 08:38:39', 'RF0008', 'ARIEL', 'BONITE', 'RF'),
(14, '2025-09-27 03:04:51', 'RF0009', 'ROLLY', 'PAMARAN', 'RF');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
