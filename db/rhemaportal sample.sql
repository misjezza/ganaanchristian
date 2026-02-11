-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3308
-- Generation Time: Feb 13, 2024 at 02:13 AM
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
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_assessment`
--

INSERT INTO `tbl_assessment` (`id`, `createddate`, `trimester`, `subjectID`, `titleID`, `title`, `totalscore`, `instructor`) VALUES
(1, '2024-01-15 00:50:25', '1', '1000', '2000', 'PROJECT 1', '100', 'RF2024001');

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
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_grades`
--

INSERT INTO `tbl_grades` (`id`, `createddate`, `titleID`, `score`, `studentID`) VALUES
(1, '2024-01-15 00:50:56', '2000', '50', '20240115000');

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
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_instructors`
--

INSERT INTO `tbl_instructors` (`id`, `createddate`, `instructorID`, `Firstname`, `Lastname`, `desig`) VALUES
(1, '2024-01-14 17:18:53', '00000', 'IT', '', 'IT'),
(2, '2024-01-15 00:49:02', 'RF2024001', 'JENNIFER', 'POPOWICH', 'RF');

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
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_login`
--

INSERT INTO `tbl_login` (`id`, `userID`, `username`, `password`, `Firstname`, `MI`, `Lastname`, `designation`, `createdDate`) VALUES
(1, '00000', 'it', 'it', 'IT', '', '', 'IT', '2024-01-14 17:18:32'),
(2, '20240115000', 'RS120240115000', 'inot000', 'jeezryl', 'b.', 'inot', 'RS', '2024-01-15 00:35:50'),
(3, 'RF2024001', 'JENNIFER', 'POPOWICH0101', 'JENNIFER', '', 'POPOWICH', 'RF', '2024-01-15 00:49:02');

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
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_student`
--

INSERT INTO `tbl_student` (`id`, `createdDate`, `sID`, `lastname`, `Firstname`, `MI`, `birthdate`, `status`, `statustag`, `remarks`) VALUES
(1, '2024-01-15 00:35:50', '20240115000', 'inot', 'jeezryl', 'b.', '1993-11-17', 'New', 1, 'Approved');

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
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_studentdetails`
--

INSERT INTO `tbl_studentdetails` (`id`, `createdDate`, `sID`, `yearenrolled`, `trimester`, `address`, `churchname`, `churchaddress`, `seniorpastor`, `RDirector`) VALUES
(1, '2024-01-15 00:35:50', '20240115000', '2024', '1', 'cebu', 'atwoc', 'cebu', 'sabas', 'RD05');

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
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_studenthistory`
--

INSERT INTO `tbl_studenthistory` (`id`, `EntryDate`, `sID`, `status`, `remarks`, `createdDate`) VALUES
(1, '2024-01-15 00:40:49', '20240115000', 'New', 'Approved', '2024-01-15 08:35:50'),
(2, '2024-01-15 00:40:50', '20240115000', 'New', 'Approved', '2024-01-15 08:35:50');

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
(1, '2024-01-14 13:01:00', 1, '2024-01-08 - 2024-03-31', '1000', 'Bible Interpretation', 'RF2024001'),
(2, '2024-01-14 13:02:51', 1, '2024-01-08 - 2024-03-31', '1001', 'Christian Marriage and Family', ''),
(3, '2024-01-14 13:03:16', 1, '2024-01-08 - 2024-03-31', '1002', 'Ephesians', ''),
(4, '2024-01-14 13:03:33', 1, '2024-01-08 - 2024-03-31', '1003', 'Ministerial Ethics', ''),
(5, '2024-01-14 13:03:59', 1, '2024-01-08 - 2024-03-31', '1004', 'Practical Worship Skills', 'RA2024010001'),
(6, '2024-01-14 13:04:30', 1, '2024-01-08 - 2024-03-31', '1005', 'Public Speaking', ''),
(7, '2024-01-14 13:04:50', 1, '2024-01-08 - 2024-03-31', '1006', 'Pulpit Speech', ''),
(8, '2024-01-14 13:05:12', 1, '2024-01-08 - 2024-03-31', '1007', 'The Great Commission', ''),
(9, '2024-01-14 13:05:41', 1, '2024-01-08 - 2024-03-31', '1008', 'Music Class', ''),
(10, '2024-01-14 13:06:49', 2, '2024-06-03 - 2024-08-24', '1009', 'Bible Research and Study Methods', ''),
(11, '2024-01-14 13:07:20', 2, '2024-06-03 - 2024-08-24', '1010', 'Childrenâ€™s Ministry in Small Churches', ''),
(12, '2024-01-14 13:07:44', 2, '2024-06-03 - 2024-08-24', '1011', 'Christianity and World Religions', ''),
(13, '2024-01-14 13:08:10', 2, '2024-06-03 - 2024-08-24', '1012', 'Faith Library 2', ''),
(14, '2024-01-14 13:08:34', 2, '2024-06-03 - 2024-08-24', '1013', 'Godâ€™s Sovereignty & Manâ€™s Dominion', ''),
(15, '2024-01-14 13:08:56', 2, '2024-06-03 - 2024-08-24', '1014', 'Making Marriage A Love Story', ''),
(16, '2024-01-14 13:09:55', 2, '2024-06-03 - 2024-08-24', '1015', 'Redemptive Realities', ''),
(17, '2024-01-14 13:10:19', 2, '2024-06-03 - 2024-08-24', '1016', 'Spiritology', ''),
(18, '2024-01-14 13:10:43', 2, '2024-06-03 - 2024-08-24', '1017', 'Success Foundation', ''),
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
