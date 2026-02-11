-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3308
-- Generation Time: Sep 27, 2024 at 05:27 AM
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
-- Table structure for table `tbl_admins`
--

DROP TABLE IF EXISTS `tbl_admins`;
CREATE TABLE IF NOT EXISTS `tbl_admins` (
  `id` int NOT NULL AUTO_INCREMENT,
  `userID` varchar(20) NOT NULL,
  `lastname` varchar(100) NOT NULL,
  `firstname` varchar(100) NOT NULL,
  `mi` varchar(3) NOT NULL,
  `address` varchar(50) NOT NULL,
  `email` varchar(25) NOT NULL,
  `contactno` varchar(15) NOT NULL,
  `birthdate` varchar(11) NOT NULL,
  `region` varchar(5) NOT NULL,
  `createddate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_assessment`
--

DROP TABLE IF EXISTS `tbl_assessment`;
CREATE TABLE IF NOT EXISTS `tbl_assessment` (
  `id` int NOT NULL AUTO_INCREMENT,
  `createddate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `trimester` varchar(5) NOT NULL,
  `subjectID` varchar(25) NOT NULL,
  `titleID` varchar(150) NOT NULL,
  `title` varchar(150) NOT NULL,
  `totalscore` varchar(25) NOT NULL,
  `instructor` varchar(150) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_assessment`
--

INSERT INTO `tbl_assessment` (`id`, `createddate`, `trimester`, `subjectID`, `titleID`, `title`, `totalscore`, `instructor`) VALUES
(1, '2024-01-15 00:50:25', '1', '1000', '2000', 'PROJECT 1', '100', 'RF2024001'),
(2, '2024-02-13 09:13:39', '1', '1004', '2001', 'ASSIGNMENT', '25', 'RA0001'),
(3, '2024-02-19 03:54:37', '1', '1004', '2002', 'QUIZ 21524', '40', 'RA0001'),
(4, '2024-02-21 07:20:31', '1', '1004', '2003', 'MIDTERM EXAM', '60', 'RA0001');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_finalgrades`
--

DROP TABLE IF EXISTS `tbl_finalgrades`;
CREATE TABLE IF NOT EXISTS `tbl_finalgrades` (
  `id` int NOT NULL AUTO_INCREMENT,
  `createddate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `subjectID` varchar(25) NOT NULL,
  `studentID` varchar(100) NOT NULL,
  `1st` varchar(10) NOT NULL,
  `2nd` varchar(10) NOT NULL,
  `3rd` varchar(10) NOT NULL,
  `4th` varchar(10) NOT NULL,
  `5th` varchar(10) NOT NULL,
  `6th` varchar(10) NOT NULL,
  `overall` varchar(10) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_finals`
--

DROP TABLE IF EXISTS `tbl_finals`;
CREATE TABLE IF NOT EXISTS `tbl_finals` (
  `id` int NOT NULL AUTO_INCREMENT,
  `studentID` varchar(50) NOT NULL,
  `trimester` int NOT NULL DEFAULT '1',
  `midterm` varchar(10) NOT NULL,
  `finals` varchar(10) NOT NULL,
  `average` varchar(10) NOT NULL,
  `subjectID` varchar(25) NOT NULL,
  `instructorID` varchar(25) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=146 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_finals`
--

INSERT INTO `tbl_finals` (`id`, `studentID`, `trimester`, `midterm`, `finals`, `average`, `subjectID`, `instructorID`) VALUES
(1, '20240213006', 1, '', '', '96', '1000', 'RF0004'),
(2, '20240213000', 1, '', '', '94', '1000', 'RF0004'),
(3, '20240213001', 1, '', '', '96', '1000', 'RF0004'),
(4, '20220321000001', 1, '', '', '95', '1000', 'RF0004'),
(5, '20240213003', 1, '', '', '96', '1000', 'RF0004'),
(6, '20240213002', 1, '', '', '92', '1000', 'RF0004'),
(7, '20240213014', 1, '', '', '', '1000', 'RF0004'),
(8, '20240213004', 1, '', '', '93', '1000', 'RF0004'),
(9, '20240213009', 1, '', '', '89', '1000', 'RF0004'),
(10, '20210423000002', 1, '', '', '96', '1000', 'RF0004'),
(11, '20240213005', 1, '', '', '96', '1000', 'RF0004'),
(12, '20240213008', 1, '', '', '96', '1000', 'RF0004'),
(13, '20240213012', 1, '', '', '92', '1000', 'RF0004'),
(14, '20240213013', 1, '', '', '88', '1000', 'RF0004'),
(15, '20220321000000', 1, '', '', '96', '1000', 'RF0004'),
(16, '20240213010', 1, '', '', '94', '1000', 'RF0004'),
(17, '20240213007', 1, '', '', '92', '1000', 'RF0004'),
(18, '20240213006', 1, '', '', '93', '1006', 'RF0003'),
(19, '20240213000', 1, '', '', '91', '1006', 'RF0003'),
(20, '20240213001', 1, '', '', '92', '1006', 'RF0003'),
(21, '20220321000001', 1, '', '', '88', '1006', 'RF0003'),
(22, '20240213003', 1, '', '', '90', '1006', 'RF0003'),
(23, '20240213002', 1, '', '', '76', '1006', 'RF0003'),
(24, '20240213004', 1, '', '', '84', '1006', 'RF0003'),
(25, '20240213009', 1, '', '', '76', '1006', 'RF0003'),
(26, '20210423000002', 1, '', '', '90', '1006', 'RF0003'),
(27, '20240213005', 1, '', '', '88', '1006', 'RF0003'),
(28, '20240213008', 1, '', '', '93', '1006', 'RF0003'),
(29, '20240213012', 1, '', '', '76', '1006', 'RF0003'),
(30, '20240213013', 1, '', '', '76', '1006', 'RF0003'),
(31, '20220321000000', 1, '', '', '95', '1006', 'RF0003'),
(32, '20240213010', 1, '', '', '94', '1006', 'RF0003'),
(33, '20240213007', 1, '', '', '76', '1006', 'RF0003'),
(34, '20240213006', 1, '', '', '85', '1003', 'RF0001'),
(35, '20240213000', 1, '', '', '83.5', '1003', 'RF0001'),
(36, '20240213001', 1, '', '', '85', '1003', 'RF0001'),
(37, '20220321000001', 1, '', '', '88', '1003', 'RF0001'),
(38, '20240213003', 1, '', '', '83.5', '1003', 'RF0001'),
(39, '20240213002', 1, '', '', '80', '1003', 'RF0001'),
(40, '20240213004', 1, '', '', '86', '1003', 'RF0001'),
(41, '20240213009', 1, '', '', '80.5', '1003', 'RF0001'),
(42, '20210423000002', 1, '', '', '86.5', '1003', 'RF0001'),
(43, '20240213005', 1, '', '', '85.5', '1003', 'RF0001'),
(44, '20240213008', 1, '', '', '90', '1003', 'RF0001'),
(45, '20240213012', 1, '', '', '79', '1003', 'RF0001'),
(46, '20240213013', 1, '', '', '78.5', '1003', 'RF0001'),
(47, '20220321000000', 1, '', '', '85.5', '1003', 'RF0001'),
(48, '20240213010', 1, '', '', '85', '1003', 'RF0001'),
(49, '20240213007', 1, '', '', '79', '1003', 'RF0001'),
(50, '20240213006', 1, '', '', '86', '1001', 'RA0002'),
(51, '20240213000', 1, '', '', '84', '1001', 'RA0002'),
(52, '20240213001', 1, '', '', '87', '1001', 'RA0002'),
(53, '20220321000001', 1, '', '', '90', '1001', 'RA0002'),
(54, '20240213003', 1, '', '', '85.5', '1001', 'RA0002'),
(55, '20240213002', 1, '', '', '80.5', '1001', 'RA0002'),
(56, '20240213004', 1, '', '', '88', '1001', 'RA0002'),
(57, '20240213009', 1, '', '', '81.5', '1001', 'RA0002'),
(58, '20210423000002', 1, '', '', '89.5', '1001', 'RA0002'),
(59, '20240213005', 1, '', '', '86.5', '1001', 'RA0002'),
(60, '20240213008', 1, '', '', '91', '1001', 'RA0002'),
(61, '20240213012', 1, '', '', '79.5', '1001', 'RA0002'),
(62, '20240213013', 1, '', '', '78.5', '1001', 'RA0002'),
(63, '20220321000000', 1, '', '', '86.5', '1001', 'RA0002'),
(64, '20240213010', 1, '', '', '87', '1001', 'RA0002'),
(65, '20240213007', 1, '', '', '80.5', '1001', 'RA0002'),
(66, '20240213006', 1, '', '', '83', '1005', 'RA0002'),
(67, '20240213000', 1, '', '', '81', '1005', 'RA0002'),
(68, '20240213001', 1, '', '', '83.5', '1005', 'RA0002'),
(69, '20220321000001', 1, '', '', '88', '1005', 'RA0002'),
(70, '20240213003', 1, '', '', '82.5', '1005', 'RA0002'),
(71, '20240213002', 1, '', '', '79', '1005', 'RA0002'),
(72, '20240213004', 1, '', '', '83.5', '1005', 'RA0002'),
(73, '20240213009', 1, '', '', '80', '1005', 'RA0002'),
(74, '20210423000002', 1, '', '', '85', '1005', 'RA0002'),
(75, '20240213005', 1, '', '', '83', '1005', 'RA0002'),
(76, '20240213008', 1, '', '', '89', '1005', 'RA0002'),
(77, '20240213012', 1, '', '', '79.5', '1005', 'RA0002'),
(78, '20240213013', 1, '', '', '79', '1005', 'RA0002'),
(79, '20220321000000', 1, '', '', '84', '1005', 'RA0002'),
(80, '20240213010', 1, '', '', '83', '1005', 'RA0002'),
(81, '20240213007', 1, '', '', '79', '1005', 'RA0002'),
(82, '20240213006', 1, '', '', '90.6', '1007', 'RF0006'),
(83, '20240213000', 1, '', '', '82.5', '1007', 'RF0006'),
(84, '20240213001', 1, '', '', '85.55', '1007', 'RF0006'),
(85, '20220321000001', 1, '', '', '97.25', '1007', 'RF0006'),
(86, '20240213003', 1, '', '', '93.9', '1007', 'RF0006'),
(88, '20240213004', 1, '', '', '89.75', '1007', 'RF0006'),
(90, '20210423000002', 1, '', '', '95.75', '1007', 'RF0006'),
(91, '20240213005', 1, '', '', '93.35', '1007', 'RF0006'),
(92, '20240213008', 1, '', '', '97.9', '1007', 'RF0006'),
(95, '20220321000000', 1, '', '', '91.85', '1007', 'RF0006'),
(96, '20240213010', 1, '', '', '95.45', '1007', 'RF0006'),
(103, '20240213002', 1, '', '', '69.05', '1007', 'RF0006'),
(105, '20240213009', 1, '', '', '72.65', '1007', 'RF0006'),
(109, '20240213012', 1, '', '', '61.8', '1007', 'RF0006'),
(110, '20240213013', 1, '', '', '57.9', '1007', 'RF0006'),
(113, '20240213007', 1, '', '', '71.15', '1007', 'RF0006'),
(114, '20240213006', 1, '', '', '92', '1004', 'RA0001'),
(115, '20240213000', 1, '', '', '92', '1004', 'RA0001'),
(116, '20240213001', 1, '', '', '91', '1004', 'RA0001'),
(117, '20220321000001', 1, '', '', '97', '1004', 'RA0001'),
(118, '20240213003', 1, '', '', '98', '1004', 'RA0001'),
(119, '20240213002', 1, '', '', '81', '1004', 'RA0001'),
(120, '20240213004', 1, '', '', '93', '1004', 'RA0001'),
(121, '20240213009', 1, '', '', '81', '1004', 'RA0001'),
(122, '20210423000002', 1, '', '', '95', '1004', 'RA0001'),
(123, '20240213005', 1, '', '', '94', '1004', 'RA0001'),
(124, '20240213008', 1, '', '', '98', '1004', 'RA0001'),
(125, '20240213012', 1, '', '', '73', '1004', 'RA0001'),
(126, '20240213013', 1, '', '', '76', '1004', 'RA0001'),
(127, '20220321000000', 1, '', '', '96', '1004', 'RA0001'),
(128, '20240213010', 1, '', '', '92', '1004', 'RA0001'),
(129, '20240213007', 1, '', '', '79', '1004', 'RA0001'),
(130, '20240213006', 1, '', '', '93', '1002', 'RF0002'),
(131, '20240213000', 1, '', '', '84', '1002', 'RF0002'),
(132, '20240213001', 1, '', '', '91', '1002', 'RF0002'),
(133, '20220321000001', 1, '', '', '94', '1002', 'RF0002'),
(134, '20240213003', 1, '', '', '92', '1002', 'RF0002'),
(135, '20240213002', 1, '', '', '78', '1002', 'RF0002'),
(136, '20240213004', 1, '', '', '87', '1002', 'RF0002'),
(137, '20240213009', 1, '', '', '79', '1002', 'RF0002'),
(138, '20210423000002', 1, '', '', '92', '1002', 'RF0002'),
(139, '20240213005', 1, '', '', '94', '1002', 'RF0002'),
(140, '20240213008', 1, '', '', '95', '1002', 'RF0002'),
(141, '20240213012', 1, '', '', '76', '1002', 'RF0002'),
(142, '20240213013', 1, '', '', '72', '1002', 'RF0002'),
(143, '20220321000000', 1, '', '', '95', '1002', 'RF0002'),
(144, '20240213010', 1, '', '', '86', '1002', 'RF0002'),
(145, '20240213007', 1, '', '', '80', '1002', 'RF0002');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_grades`
--

DROP TABLE IF EXISTS `tbl_grades`;
CREATE TABLE IF NOT EXISTS `tbl_grades` (
  `id` int NOT NULL AUTO_INCREMENT,
  `createddate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `titleID` varchar(50) NOT NULL,
  `score` varchar(100) NOT NULL,
  `studentID` varchar(150) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=36 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_grades`
--

INSERT INTO `tbl_grades` (`id`, `createddate`, `titleID`, `score`, `studentID`) VALUES
(1, '2024-02-13 09:13:51', '2001', '25', '20240213000'),
(23, '2024-04-23 01:43:43', '2003', '52', '20240213000'),
(3, '2024-02-19 03:51:30', '2001', '25', '20240213001'),
(4, '2024-02-19 03:51:47', '2001', '25', '20240213002'),
(5, '2024-02-19 03:51:59', '2001', '25', '20240213003'),
(6, '2024-02-19 03:52:08', '2001', '25', '20240213004'),
(7, '2024-02-19 03:52:18', '2001', '25', '20240213005'),
(8, '2024-02-19 03:52:31', '2001', '25', '20240213006'),
(9, '2024-02-19 03:52:39', '2001', '25', '20240213007'),
(10, '2024-02-19 03:52:49', '2001', '25', '20240213008'),
(11, '2024-02-19 03:52:58', '2001', '25', '20240213009'),
(12, '2024-02-19 03:54:53', '2002', '32', '20240213000'),
(13, '2024-02-19 03:55:18', '2002', '28', '20240213004'),
(14, '2024-02-19 03:55:35', '2002', '14', '20240213009'),
(15, '2024-02-19 03:55:54', '2002', '30', '20240213005'),
(16, '2024-02-19 03:56:07', '2002', '38', '20240213008'),
(17, '2024-02-19 03:56:26', '2002', '10', '20240213007'),
(18, '2024-02-19 03:56:42', '2002', '30', '20240213006'),
(19, '2024-02-19 03:56:58', '2002', '28', '20240213001'),
(20, '2024-02-19 03:57:11', '2002', '40', '20240213003'),
(21, '2024-02-19 03:57:25', '2002', '13', '20240213002'),
(22, '2024-02-19 03:58:35', '2002', '30', '20240213010'),
(24, '2024-04-23 01:44:09', '2003', '38', '20240213001'),
(25, '2024-04-23 01:44:27', '2003', '14', '20240213002'),
(26, '2024-04-23 01:44:57', '2003', '56', '20240213003'),
(27, '2024-04-23 01:45:19', '2003', '50', '20240213004'),
(28, '2024-04-23 01:45:30', '2003', '52', '20240213005'),
(29, '2024-04-23 01:47:40', '2003', '14', '20240213009'),
(30, '2024-04-23 01:48:16', '2003', '42', '20240213006'),
(31, '2024-04-23 01:48:36', '2003', '12', '20240213007'),
(32, '2024-04-23 01:49:06', '2003', '52', '20240213010'),
(33, '2024-04-23 01:49:41', '2003', '24', '20240213012'),
(34, '2024-04-23 01:50:06', '2002', '20', '20240213013'),
(35, '2024-04-23 01:59:05', '2003', '60', '20240213008');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_instructors`
--

DROP TABLE IF EXISTS `tbl_instructors`;
CREATE TABLE IF NOT EXISTS `tbl_instructors` (
  `id` int NOT NULL AUTO_INCREMENT,
  `createddate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `instructorID` varchar(15) NOT NULL,
  `Firstname` varchar(25) NOT NULL,
  `Lastname` varchar(25) NOT NULL,
  `desig` varchar(10) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=14 DEFAULT CHARSET=latin1;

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
(13, '2024-09-04 08:38:39', 'RF0008', 'ARIEL', 'BONITE', 'RF');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_login`
--

DROP TABLE IF EXISTS `tbl_login`;
CREATE TABLE IF NOT EXISTS `tbl_login` (
  `id` int NOT NULL AUTO_INCREMENT,
  `userID` varchar(150) NOT NULL,
  `username` varchar(150) NOT NULL,
  `password` varchar(25) NOT NULL,
  `Firstname` varchar(25) NOT NULL,
  `MI` varchar(5) NOT NULL,
  `Lastname` varchar(25) NOT NULL,
  `designation` varchar(20) NOT NULL,
  `createdDate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=47 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_login`
--

INSERT INTO `tbl_login` (`id`, `userID`, `username`, `password`, `Firstname`, `MI`, `Lastname`, `designation`, `createdDate`) VALUES
(1, '00000', 'it', 'it', 'IT', '', '', 'IT', '2024-01-14 17:18:32'),
(7, '20240213000', 'RS120240213000', 'APURA000', 'JAMES', 'SOLIV', 'APURA', 'RS', '2024-02-13 07:09:35'),
(8, '20240213001', 'RS120240213001', 'BOHOL001', 'EMMANUEL JOSHUA', 'S.', 'BOHOL', 'RS', '2024-02-13 07:21:20'),
(4, 'RA0001', 'registrar', 'cabanag0614', 'EMMIE', '', 'CABANAG', 'RA', '2024-02-13 06:34:27'),
(5, 'RA0002', 'headdean', 'carbajosa1211', 'MA. CHERYL', '', 'CARBAJOSA', 'RA', '2024-02-13 06:58:42'),
(6, 'RA0003', 'admin', 'matcha123', 'JEEZRYL', '', 'INOT', 'RA', '2024-02-13 06:59:12'),
(9, '20240213002', 'RS120240213002', 'CALIMPONG002', 'MARJUN', 'POYOS', 'CALIMPONG', 'RS', '2024-02-13 07:21:36'),
(20, 'RF0001', 'RF0001', 'carbajosa001', 'JERRY SR', '', 'CARBAJOSA', 'RF', '2024-02-13 09:01:35'),
(21, 'RF0002', 'RF0002', 'keyes0002', 'APOSTLE MIKE, SR', '', 'KEYES', 'RF', '2024-02-13 09:03:01'),
(12, '20240213003', 'RS120240213003', 'CABIARA003', 'JUNE MARK', 'B.', 'CABIARA', 'RS', '2024-02-13 07:36:52'),
(13, '20240213004', 'RS120240213004', 'GOLOSINO004', 'KARELL', 'R', 'GOLOSINO', 'RS', '2024-02-13 07:43:16'),
(14, '20240213005', 'RS120240213005', 'MERCADO005', 'NICHELLE', 'BALIV', 'MERCADO', 'RS', '2024-02-13 07:49:19'),
(15, '20240213006', 'RS120240213006', 'AGAC-AC006', 'CALEB', 'PATAN', 'AGAC-AC', 'RS', '2024-02-13 07:53:41'),
(16, '20240213007', 'RS120240213007', 'TUMUBO007', 'MARJIE', 'MANGG', 'TUMUBO', 'RS', '2024-02-13 07:59:11'),
(17, '20240213008', 'RS120240213008', 'OSORIO008', 'JUANA', 'M', 'OSORIO', 'RS', '2024-02-13 08:04:17'),
(18, '20240213009', 'RS120240213009', 'LUMANTAM009', 'DINAFE', 'COBIL', 'LUMANTAM', 'RS', '2024-02-13 08:15:34'),
(19, '20240213010', 'RS120240213010', 'SIMBAJON010', 'JAY', 'BARRO', 'SIMBAJON', 'RS', '2024-02-13 08:41:14'),
(22, 'RF0003', 'RF0003', 'pamaran0003', 'ROLANDO', '', 'PAMARAN', 'RF', '2024-02-13 09:04:24'),
(23, 'RF0004', 'RF0004', 'popowich0004', 'PAUL SR.', '', 'POPOWICH', 'RF', '2024-02-13 09:05:35'),
(24, 'RF0005', 'RF0005', 'popowich0005', 'JENNIFER', '', 'POPOWICH', 'RF', '2024-02-13 09:07:18'),
(25, 'RF0006', 'RF0006', 'panerio0006', 'JESARDY', '', 'PANERIO', 'RF', '2024-02-13 09:11:14'),
(37, '20240213014', 'RS120240213014', 'CALIMPONG014', 'MARJUN', 'POYOS', 'CALIMPONG', 'RS', '2024-02-23 14:49:21'),
(27, '20240213012', 'RS120240213012', 'QUIAP012', 'JOEL', 'CALIN', 'QUIAP', 'RS', '2024-02-20 04:42:03'),
(28, '20240213013', 'RS120240213013', 'REDOBLADO013', 'JEMBRESS', 'MARSA', 'REDOBLADO', 'RS', '2024-02-20 04:46:31'),
(38, '20220321000000', 'RS320220321000000', 'REYES000', 'JERICHO JOSE', 'CUEST', 'REYES', 'RS', '2024-03-21 07:00:29'),
(39, '20220321000001', 'RS320220321000001', 'BOHOL000001', 'LITTLE OHMS', 'S.', 'BOHOL', 'RS', '2024-03-21 07:18:54'),
(42, '20240706014', 'RS220240706014', 'PALCONIT014', 'RECHEL', 'O', 'PALCONIT', 'RS', '2024-07-06 11:48:54'),
(41, '20210423000002', 'RS520210423000002', 'Manlangit000002', 'Divine Grace', 'A.', 'Manlangit', 'RS', '2024-04-23 22:31:06'),
(43, '20240706015', 'RS220240706015', 'LLARENA015', 'EDUARDO', 'M', 'LLARENA', 'RS', '2024-07-06 11:50:53'),
(44, '20240706016', 'RS220240706016', 'BLAGAN016', 'STEVESON', 'D', 'BLAGAN', 'RS', '2024-07-06 11:52:40'),
(45, 'RF0007', 'rf0007', 'ekeyes7', 'ETHEL', '', 'KEYES', 'RF', '2024-09-04 08:37:25'),
(46, 'RF0008', 'rf0008', 'abonite8', 'ARIEL', '', 'BONITE', 'RF', '2024-09-04 08:38:39');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_region`
--

DROP TABLE IF EXISTS `tbl_region`;
CREATE TABLE IF NOT EXISTS `tbl_region` (
  `id` int NOT NULL AUTO_INCREMENT,
  `regionid` varchar(11) NOT NULL,
  `regionname` varchar(50) NOT NULL,
  `rd_id` varchar(5) NOT NULL,
  `regiondirectors` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_region`
--

INSERT INTO `tbl_region` (`id`, `regionid`, `regionname`, `rd_id`, `regiondirectors`) VALUES
(1, 'R01', 'Balatero Region', 'RD01', 'Rev. Ronnie Balatero'),
(2, 'R02', 'Batislaon Region', 'RD02', 'Rev. George Batislaon'),
(3, 'R03', 'Bonite Region', 'RD03', 'Rev. Ariel Bonite'),
(4, 'R04', 'Esic Region', 'RD04', 'Rev. Rodrigo Esic'),
(5, 'R05', 'Illurimo Region', 'RD05', 'Rev. Sabas Inot'),
(6, 'R06', 'Lumasag Region', 'RD06', 'Rev. Jesusa & Jewel Lumasag'),
(7, 'R07', 'Navas Region', 'RD07', 'Rev. Dennis Navas'),
(8, 'R08', 'Tutor Region', 'RD08', 'Rev. Ramon Tutor');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_requests`
--

DROP TABLE IF EXISTS `tbl_requests`;
CREATE TABLE IF NOT EXISTS `tbl_requests` (
  `id` int NOT NULL AUTO_INCREMENT,
  `createdDate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `requestno` varchar(15) DEFAULT NULL,
  `adminno` varchar(20) NOT NULL,
  `requesttitle` varchar(50) NOT NULL,
  `reasons` mediumtext NOT NULL,
  `status` varchar(20) NOT NULL,
  `statustag` varchar(5) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_student`
--

DROP TABLE IF EXISTS `tbl_student`;
CREATE TABLE IF NOT EXISTS `tbl_student` (
  `id` int NOT NULL AUTO_INCREMENT,
  `createdDate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `sID` varchar(150) NOT NULL,
  `lastname` varchar(15) NOT NULL,
  `Firstname` varchar(15) NOT NULL,
  `MI` varchar(3) NOT NULL,
  `birthdate` varchar(11) NOT NULL,
  `status` varchar(5) NOT NULL,
  `statustag` int NOT NULL,
  `remarks` varchar(15) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=33 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_student`
--

INSERT INTO `tbl_student` (`id`, `createdDate`, `sID`, `lastname`, `Firstname`, `MI`, `birthdate`, `status`, `statustag`, `remarks`) VALUES
(1, '2024-02-13 07:09:35', '20240213000', 'APURA', 'JAMES', 'S', '1995-01-03', 'New', 1, 'Approved'),
(2, '2024-02-13 07:21:20', '20240213001', 'BOHOL', 'EMMANUEL JOSHUA', 'S', '1992-04-03', 'New', 1, 'Approved'),
(13, '2024-02-13 08:41:14', '20240213010', 'SIMBAJON', 'JAY', 'B', '1989-01-09', 'New', 1, 'Approved'),
(5, '2024-02-13 07:30:27', '20240213002', 'CALIMPONG', 'MARJUN', 'P', '1989-01-09', 'New', 1, 'Approved'),
(6, '2024-02-13 07:36:52', '20240213003', 'CABIARA', 'JUNE MARK', 'B', '2002-06-16', 'New', 1, 'Approved'),
(7, '2024-02-13 07:43:16', '20240213004', 'GOLOSINO', 'KARELL', 'R', '2005-03-05', 'New', 1, 'Approved'),
(8, '2024-02-13 07:49:19', '20240213005', 'MERCADO', 'NICHELLE', 'B', '1997-06-01', 'New', 1, 'Approved'),
(9, '2024-02-13 07:53:41', '20240213006', 'AGAC-AC', 'CALEB', 'P', '2004-08-05', 'New', 1, 'Approved'),
(10, '2024-02-13 07:59:11', '20240213007', 'TUMUBO', 'MARJIE', 'M', '2005-09-07', 'New', 1, 'Approved'),
(11, '2024-02-13 08:04:17', '20240213008', 'OSORIO', 'JUANA', 'M', '1997-04-07', 'New', 1, 'Approved'),
(12, '2024-02-13 08:15:34', '20240213009', 'LUMANTAM', 'DINAFE', 'C', '1992-12-12', 'New', 1, 'Approved'),
(15, '2024-02-20 04:42:03', '20240213012', 'QUIAP', 'JOEL', 'C', '2004-08-15', 'New', 1, 'Approved'),
(16, '2024-02-20 04:46:31', '20240213013', 'REDOBLADO', 'JEMBRESS', 'M', '2005-01-22', 'New', 1, 'Approved'),
(26, '2024-03-21 07:00:29', '20220321000000', 'REYES', 'JERICHO JOSE', 'C', '2001-05-08', 'Old', 1, 'Approved'),
(27, '2024-03-21 07:18:54', '20220321000001', 'BOHOL', 'LITTLE OHMS', 'S', '2000-11-05', 'Old', 1, 'Approved'),
(30, '2024-07-06 11:48:54', '20240706014', 'PALCONIT', 'RECHEL', 'O', '2006-01-25', 'New', 1, 'Approved'),
(31, '2024-07-06 11:50:53', '20240706015', 'LLARENA', 'EDUARDO', 'M', '1997-08-27', 'New', 1, 'Approved'),
(29, '2024-04-23 22:31:06', '20210423000002', 'Manlangit', 'Divine Grace', 'A', '2001-01-27', 'Old', 1, 'Approved'),
(32, '2024-07-06 11:52:40', '20240706016', 'BLAGAN', 'STEVESON', 'D', '2004-07-02', 'New', 1, 'Approved');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_studentdetails`
--

DROP TABLE IF EXISTS `tbl_studentdetails`;
CREATE TABLE IF NOT EXISTS `tbl_studentdetails` (
  `id` int NOT NULL AUTO_INCREMENT,
  `createdDate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `sID` varchar(150) NOT NULL,
  `yearenrolled` varchar(5) NOT NULL,
  `trimester` varchar(5) NOT NULL,
  `address` varchar(100) NOT NULL,
  `churchname` varchar(100) NOT NULL,
  `churchaddress` varchar(120) NOT NULL,
  `seniorpastor` varchar(120) NOT NULL,
  `RDirector` varchar(10) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=33 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_studentdetails`
--

INSERT INTO `tbl_studentdetails` (`id`, `createdDate`, `sID`, `yearenrolled`, `trimester`, `address`, `churchname`, `churchaddress`, `seniorpastor`, `RDirector`) VALUES
(1, '2024-02-13 07:09:35', '20240213000', '2024', '1', 'P.C HILL COTABATO CITY', 'FCLIAM', 'GOVERNOR GUTIEREZ AVE. COTABATO CITY', 'PASTORA JANET LUMASAG', 'RD06'),
(2, '2024-02-13 07:21:20', '20240213001', '2024', '1', 'DON VIRGILIO GONZALES, MEDELLIN ,CEBU', 'ATWOC- SAN REMEGIO', 'CURVADA SAN REMEGIO', 'RUBEN DAMAYO', 'RD05'),
(15, '2024-02-20 04:42:03', '20240213012', '2024', '1', 'DOÑA CONSUELO, OZAMIS CITY, MISAMIS OCCIDETAL', 'ATWOC VILLA', 'P3 DOÑA CONSUELO, OZAMIS CITY MISAMIS OCCIDENTAL', 'ARIEL BONITE', 'RD03'),
(13, '2024-02-13 08:41:14', '20240213010', '2024', '1', 'P17 POBLACION PROSPERIDAD, AGUSAN DEL SUR', 'MESSIAH COMMUNITY CHURCH', 'P-6 POBLACION PROSPERIDAD, AGUSAN DEL SUR', 'PTR. JERSON C. TUTOR', 'RD08'),
(5, '2024-02-13 07:30:27', '20240213002', '2024', '1', 'GUMA, P-3, MIDSALIP,ZAMBOANGA DEL SUR', 'ATWOC', 'TANGUB CITY', 'RONNIE BALATERO', 'RD01'),
(6, '2024-02-13 07:36:52', '20240213003', '2024', '1', 'POBLACION BAJO, SERGIO OSMEÑA SR., ZAMBOANGA DEL NORTE', 'BORN AGAIN CHRISTIAN FELLOWSHIP - (MREMI)', 'POBLACION BAJO, SERGIO OSMEÑA SR., ZAMBOANGA DEL NORTE', 'PASTOR FEDERICO MANLANGIT', 'RD08'),
(7, '2024-02-13 07:43:16', '20240213004', '2024', '1', 'PRK.2 MARIA CRISTINA RIVERSIDE BALO-I LANAO DEL NORTE', 'THRONE OF GRACE GLOBAL FELLOWSHIP', 'TUBOD HIGHWAY ILIGAN CITY', 'RODRIGO A ESIC', 'RD04'),
(8, '2024-02-13 07:49:19', '20240213005', '2024', '1', 'PUROK-5, AMBAGO, BUTUAN CITY', 'MESSIAH REVIVAL EVANGELISTC MISSION INC.', 'PUROK-5 AMBAGO, BUTUAN CITY AGUSAN DEL SUR', 'RAMON C. TUTOR', 'RD08'),
(9, '2024-02-13 07:53:41', '20240213006', '2024', '1', 'NEW TANGUB SERGIO OSMEÑA ZAMBOANGA DEL NORTE', 'MESSIAH REVIVAL EVANGELISTIC  MISSION INCORPORATED', 'NEW TANGUB SERGIO OSMEÑA ZAMBOANGA DEL NORTE', 'ALBERTO AGAC-AC', 'RD08'),
(10, '2024-02-13 07:59:11', '20240213007', '2024', '1', 'DON VICTORIANO MISAMIS OCCIDENTAL', 'ATWOC', 'TANGUB', 'RONNIE BALATERO', 'RD01'),
(11, '2024-02-13 08:04:17', '20240213008', '2024', '1', 'P5 - AMBAGO , BUTUAN CITY , AGUSAN DEL NORTE', 'MESSIAH REVIVAL EVANGELISTIC  MISSION INCORPORATED', 'P5 - AMBAGO , BUTUAN CITY , AGUSAN DEL NORTE', 'BISHOP RAMON  TUTOR', 'RD08'),
(12, '2024-02-13 08:15:34', '20240213009', '2024', '1', 'SEBUGUEY LAKEWOOD ZAMBOANGA DEL SUR', 'ATWOC', 'SEBUGUEY LAKEWOOD ZAMBOANGA DEL SUR', 'PASTOR ROLLY ANSALAY', 'RD07'),
(16, '2024-02-20 04:46:31', '20240213013', '2024', '1', 'BARANGAY PATAG, CAGAYAN DE ORO CITY', 'ATWOC - VILLA', 'P3 DOÑA CONSUELO, OZAMIS CITY, MISAMIS OCCIDENTAL', 'ARIEL BONITE', 'RD03'),
(26, '2024-03-21 07:00:29', '20220321000000', '2022', '3', 'SAMBAG, SAN VICENTE, LILOAN CITY, CEBU', 'ATWOC LILOAN', 'SAMBAG, SAN VICENTE, LILOAN CITY, CEBU', 'PTR. SABAS P. INOT', 'RD05'),
(27, '2024-03-21 07:18:54', '20220321000001', '2022', '3', 'DON VIRGILIO GONZALES, MEDELLIN, CEBU', 'ATWOC SAN REMEGIO', 'CURVADA, SAN REMEGIO, CEBU', 'PASTOR RUBEN DAMAYO', 'RD05'),
(30, '2024-07-06 11:48:54', '20240706014', '2024', '2', 'SJKDNJFNSD', 'DFSGSGS', 'SFGSF', 'SGFSG', ''),
(31, '2024-07-06 11:50:53', '20240706015', '2024', '2', 'DVSDS', 'SDSDFG', 'SGDFGSD', 'SDGSDF', ''),
(32, '2024-07-06 11:52:40', '20240706016', '2024', '2', 'FDSBSFD', 'SDFGSD', 'SDFGSDF', 'SDFGSDF', ''),
(29, '2024-04-23 22:31:06', '20210423000002', '2021', '5', 'Pob. Bajo Sergio Osmeña Zamboanga del Norte', 'MREMI BORN AGAIN CHRISTIAN FELLOWSHIP', 'Pob. Bajo Sergio Osmeña Zamboanga del Norte', 'Pastor Federico J. Manlangit', 'RD08');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_studenthistory`
--

DROP TABLE IF EXISTS `tbl_studenthistory`;
CREATE TABLE IF NOT EXISTS `tbl_studenthistory` (
  `id` int NOT NULL AUTO_INCREMENT,
  `EntryDate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `sID` varchar(25) NOT NULL,
  `status` varchar(10) NOT NULL,
  `remarks` varchar(100) NOT NULL,
  `createdDate` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=24 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_studenthistory`
--

INSERT INTO `tbl_studenthistory` (`id`, `EntryDate`, `sID`, `status`, `remarks`, `createdDate`) VALUES
(1, '2024-02-13 08:57:38', '20240213000', 'New', 'Approved', '2024-02-13 15:09:35'),
(2, '2024-02-13 08:57:47', '20240213001', 'New', 'Approved', '2024-02-13 15:21:20'),
(3, '2024-02-13 08:57:52', '20240213002', 'New', 'Approved', '2024-02-13 15:30:27'),
(4, '2024-02-13 08:57:58', '20240213003', 'New', 'Approved', '2024-02-13 15:36:52'),
(5, '2024-02-13 08:58:03', '20240213004', 'New', 'Approved', '2024-02-13 15:43:16'),
(6, '2024-02-13 08:58:08', '20240213005', 'New', 'Approved', '2024-02-13 15:49:19'),
(7, '2024-02-13 08:58:12', '20240213006', 'New', 'Approved', '2024-02-13 15:53:41'),
(8, '2024-02-13 08:58:24', '20240213007', 'New', 'Approved', '2024-02-13 15:59:11'),
(9, '2024-02-13 08:58:28', '20240213008', 'New', 'Approved', '2024-02-13 16:04:17'),
(10, '2024-02-13 08:58:33', '20240213009', 'New', 'Approved', '2024-02-13 16:15:34'),
(11, '2024-02-13 08:58:39', '20240213010', 'New', 'Approved', '2024-02-13 16:41:14'),
(12, '2024-02-21 07:19:28', '20240213012', 'New', 'Approved', '2024-02-20 12:42:03'),
(13, '2024-02-21 07:19:34', '20240213013', 'New', 'Approved', '2024-02-20 12:46:31'),
(17, '2024-02-24 01:51:12', '20240213014', 'New', 'Approved', '2024-02-23 22:49:21'),
(18, '2024-04-17 03:36:43', '20220321000000', 'Old', 'Approved', '2024-03-21 15:00:29'),
(19, '2024-04-17 03:36:48', '20220321000001', 'Old', 'Approved', '2024-03-21 15:18:54'),
(20, '2024-04-25 06:59:38', '20210423000002', 'Old', 'Approved', '2024-04-24 06:31:06'),
(21, '2024-09-04 08:41:14', '20240706014', 'New', 'Approved', '2024-07-06 19:48:54'),
(22, '2024-09-04 09:08:01', '20240706015', 'New', 'Approved', '2024-07-06 19:50:53'),
(23, '2024-09-04 09:09:19', '20240706016', 'New', 'Approved', '2024-07-06 19:52:40');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_subjects`
--

DROP TABLE IF EXISTS `tbl_subjects`;
CREATE TABLE IF NOT EXISTS `tbl_subjects` (
  `id` int NOT NULL AUTO_INCREMENT,
  `createddate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `trimester` int NOT NULL,
  `triperiod` varchar(70) NOT NULL,
  `subjectid` varchar(10) NOT NULL,
  `title` varchar(200) NOT NULL,
  `instructors` varchar(15) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=30 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_subjects`
--

INSERT INTO `tbl_subjects` (`id`, `createddate`, `trimester`, `triperiod`, `subjectid`, `title`, `instructors`) VALUES
(1, '2024-01-14 13:01:00', 1, '2024-01-08 - 2024-03-31', '1000', 'Bible Interpretation', 'RF0004'),
(2, '2024-01-14 13:02:51', 1, '2024-01-08 - 2024-03-31', '1001', 'Christian Marriage and Family', 'RA0002'),
(3, '2024-01-14 13:03:16', 1, '2024-01-08 - 2024-03-31', '1002', 'Ephesians', 'RF0002'),
(4, '2024-01-14 13:03:33', 1, '2024-01-08 - 2024-03-31', '1003', 'Ministerial Ethics', 'RF0001'),
(5, '2024-01-14 13:03:59', 1, '2024-01-08 - 2024-03-31', '1004', 'Practical Worship Skills', 'RA0001'),
(6, '2024-01-14 13:04:30', 1, '2024-01-08 - 2024-03-31', '1005', 'Public Speaking', 'RA0002'),
(7, '2024-01-14 13:04:50', 1, '2024-01-08 - 2024-03-31', '1006', 'Pulpit Speech', 'RF0003'),
(8, '2024-01-14 13:05:12', 1, '2024-01-08 - 2024-03-31', '1007', 'The Great Commission', 'RF0006'),
(9, '2024-01-14 13:05:41', 1, '2024-01-08 - 2024-03-31', '1008', 'Music Class', 'RF0006'),
(10, '2024-01-14 13:06:49', 2, '2024-06-03 - 2024-08-24', '1009', 'Bible Research and Study Methods', 'RF0006'),
(11, '2024-01-14 13:07:20', 2, '2024-06-03 - 2024-08-24', '1010', 'Childrens Ministry in Small Churches', 'RF0005'),
(12, '2024-01-14 13:07:44', 2, '2024-06-03 - 2024-08-24', '1011', 'Christianity and World Religions', 'RF0003'),
(13, '2024-01-14 13:08:10', 2, '2024-06-03 - 2024-08-24', '1012', 'Faith Library 2', 'RF0002'),
(14, '2024-01-14 13:08:34', 2, '2024-06-03 - 2024-08-24', '1013', 'Godâ€™s Sovereignty & Manâ€™s Dominion', 'RF0001'),
(15, '2024-01-14 13:08:56', 2, '2024-06-03 - 2024-08-24', '1014', 'Making Marriage A Love Story', 'RF0007'),
(16, '2024-01-14 13:09:55', 2, '2024-06-03 - 2024-08-24', '1015', 'Redemptive Realities', 'RF0008'),
(17, '2024-01-14 13:10:19', 2, '2024-06-03 - 2024-08-24', '1016', 'Spiritology', 'RA0002'),
(18, '2024-01-14 13:10:43', 2, '2024-06-03 - 2024-08-24', '1017', 'Success Foundation', 'RF0004'),
(19, '2024-01-14 13:11:11', 2, '2024-06-03 - 2024-08-24', '1018', 'Music Class', ''),
(20, '2024-01-14 13:12:41', 3, '2024-09-09 - 2024-11-29', '1019', 'Angels and Demons', ''),
(21, '2024-01-14 13:13:11', 3, '2024-09-09 - 2024-11-29', '1020', 'Discipleship and Mentoring', ''),
(22, '2024-01-14 13:13:31', 3, '2024-09-09 - 2024-11-29', '1021', 'Faith Library 1', ''),
(23, '2024-01-14 13:13:50', 3, '2024-09-09 - 2024-11-29', '1022', 'Foundation of Pentecostal Theology', ''),
(24, '2024-01-14 13:14:16', 3, '2024-09-09 - 2024-11-29', '1023', 'Intro to World Missions', ''),
(25, '2024-01-14 13:15:13', 3, '2024-09-09 - 2024-11-29', '1024', 'Leadership Principles', ''),
(26, '2024-01-14 13:15:38', 3, '2024-09-09 - 2024-11-29', '1025', 'Principles of New Testament Prayers', ''),
(27, '2024-01-14 13:16:01', 3, '2024-09-09 - 2024-11-29', '1026', 'Spiritual Priorities', ''),
(28, '2024-01-14 13:16:23', 3, '2024-09-09 - 2024-11-29', '1027', 'Submission and Authority', ''),
(29, '2024-01-14 13:16:45', 3, '2024-09-09 - 2024-11-29', '1028', 'Music Class', '');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
