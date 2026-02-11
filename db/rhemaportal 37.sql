-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 09, 2025 at 06:13 AM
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
-- Database: `rhemaportal`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_admins`
--

CREATE TABLE `tbl_admins` (
  `id` int(11) NOT NULL,
  `userID` varchar(20) NOT NULL,
  `lastname` varchar(100) NOT NULL,
  `firstname` varchar(100) NOT NULL,
  `mi` varchar(3) NOT NULL,
  `address` varchar(50) NOT NULL,
  `email` varchar(25) NOT NULL,
  `contactno` varchar(15) NOT NULL,
  `birthdate` varchar(11) NOT NULL,
  `region` varchar(5) NOT NULL,
  `createddate` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_assessment`
--

CREATE TABLE `tbl_assessment` (
  `id` int(11) NOT NULL,
  `createddate` timestamp NOT NULL DEFAULT current_timestamp(),
  `trimester` varchar(5) NOT NULL,
  `subjectID` varchar(25) NOT NULL,
  `titleID` varchar(150) NOT NULL,
  `title` varchar(150) NOT NULL,
  `totalscore` varchar(25) NOT NULL,
  `instructor` varchar(150) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_finalgrades`
--

CREATE TABLE `tbl_finalgrades` (
  `id` int(11) NOT NULL,
  `createddate` timestamp NOT NULL DEFAULT current_timestamp(),
  `subjectID` varchar(25) NOT NULL,
  `studentID` varchar(100) NOT NULL,
  `1st` varchar(10) NOT NULL,
  `2nd` varchar(10) NOT NULL,
  `3rd` varchar(10) NOT NULL,
  `4th` varchar(10) NOT NULL,
  `5th` varchar(10) NOT NULL,
  `6th` varchar(10) NOT NULL,
  `overall` varchar(10) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_finals`
--

CREATE TABLE `tbl_finals` (
  `id` int(11) NOT NULL,
  `studentID` varchar(50) NOT NULL,
  `trimester` int(11) NOT NULL DEFAULT 1,
  `midterm` varchar(10) NOT NULL,
  `finals` varchar(10) NOT NULL,
  `average` varchar(10) NOT NULL,
  `subjectID` varchar(25) NOT NULL,
  `instructorID` varchar(25) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_finals`
--

INSERT INTO `tbl_finals` (`id`, `studentID`, `trimester`, `midterm`, `finals`, `average`, `subjectID`, `instructorID`) VALUES
(1, '20240213000', 0, '', '', '94', '1000', 'RA0003'),
(2, '20240706016', 0, '', '', '', '1000', 'RA0003'),
(3, '20240213001', 0, '', '', '96', '1000', 'RA0003'),
(4, '20240213003', 0, '', '', '96', '1000', 'RA0003'),
(5, '20240213002', 0, '', '', '92', '1000', 'RA0003'),
(6, '20240213004', 0, '', '', '93', '1000', 'RA0003'),
(7, '20240706015', 0, '', '', '', '1000', 'RA0003'),
(8, '20240213005', 0, '', '', '96', '1000', 'RA0003'),
(9, '20240213008', 0, '', '', '96', '1000', 'RA0003'),
(10, '20240706014', 0, '', '', '', '1000', 'RA0003');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_grades`
--

CREATE TABLE `tbl_grades` (
  `id` int(11) NOT NULL,
  `createddate` timestamp NOT NULL DEFAULT current_timestamp(),
  `titleID` varchar(50) NOT NULL,
  `score` varchar(100) NOT NULL,
  `studentID` varchar(150) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_instructors`
--

CREATE TABLE `tbl_instructors` (
  `id` int(11) NOT NULL,
  `createddate` timestamp NOT NULL DEFAULT current_timestamp(),
  `instructorID` varchar(15) NOT NULL,
  `Firstname` varchar(25) NOT NULL,
  `Lastname` varchar(25) NOT NULL,
  `desig` varchar(10) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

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

CREATE TABLE `tbl_login` (
  `id` int(11) NOT NULL,
  `userID` varchar(150) NOT NULL,
  `username` varchar(150) NOT NULL,
  `password` varchar(25) NOT NULL,
  `Firstname` varchar(25) NOT NULL,
  `MI` varchar(5) NOT NULL,
  `Lastname` varchar(25) NOT NULL,
  `designation` varchar(20) NOT NULL,
  `createdDate` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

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
(46, 'RF0008', 'rf0008', 'abonite8', 'ARIEL', '', 'BONITE', 'RF', '2024-09-04 08:38:39'),
(48, '20241002017', 'RS220241002017', 'Llarena017', 'Eduardo', 'M.', 'Llarena', 'RS', '2024-10-02 07:46:57'),
(49, '20241005018', 'RS220241005018', 'PALCONIT018', 'RECHEL', 'O', 'PALCONIT', 'RS', '2024-10-05 00:30:38'),
(50, '20250606017', 'RS220250606017', 'Test017', 'Test', 'I', 'Test', 'RS', '2025-06-06 03:43:50'),
(51, '20250606018', 'RS520250606018', 'Messer018', 'Jieky', 'B.', 'Messer', 'RS', '2025-06-06 04:05:51'),
(52, '20250606019', 'RS520250606019', 'DAMAYO019', 'ISRAEL', 'ARNAD', 'DAMAYO', 'RS', '2025-06-06 04:14:40'),
(53, '20250606020', 'RS520250606020', 'QUIAPOS020', 'KRISTINE', 'L.', 'QUIAPOS', 'RS', '2025-06-06 04:21:57'),
(54, '20250606021', 'RS120250606021', 'TUTOR021', 'JORAM DAVE', 'GUANZ', 'TUTOR', 'RS', '2025-06-06 06:12:40');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_region`
--

CREATE TABLE `tbl_region` (
  `id` int(11) NOT NULL,
  `regionid` varchar(11) NOT NULL,
  `regionname` varchar(50) NOT NULL,
  `rd_id` varchar(5) NOT NULL,
  `regiondirectors` varchar(100) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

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

CREATE TABLE `tbl_requests` (
  `id` int(11) NOT NULL,
  `createdDate` timestamp NOT NULL DEFAULT current_timestamp(),
  `requestno` varchar(15) DEFAULT NULL,
  `adminno` varchar(20) NOT NULL,
  `requesttitle` varchar(50) NOT NULL,
  `reasons` mediumtext NOT NULL,
  `status` varchar(20) NOT NULL,
  `statustag` varchar(5) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_student`
--

CREATE TABLE `tbl_student` (
  `id` int(11) NOT NULL,
  `createdDate` timestamp NOT NULL DEFAULT current_timestamp(),
  `sID` varchar(150) NOT NULL,
  `lastname` varchar(15) NOT NULL,
  `Firstname` varchar(15) NOT NULL,
  `MI` varchar(3) NOT NULL,
  `birthdate` varchar(11) NOT NULL,
  `status` varchar(15) NOT NULL,
  `student_status` varchar(15) NOT NULL,
  `statustag` int(11) NOT NULL,
  `remarks` varchar(15) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_student`
--

INSERT INTO `tbl_student` (`id`, `createdDate`, `sID`, `lastname`, `Firstname`, `MI`, `birthdate`, `status`, `student_status`, `statustag`, `remarks`) VALUES
(1, '2024-02-13 07:09:35', '20240213000', 'APURA', 'JAMES', 'S', '1995-01-03', 'New', 'Enrolled', 1, 'Enrolled'),
(2, '2024-02-13 07:21:20', '20240213001', 'BOHOL', 'EMMANUEL JOSHUA', 'S', '1992-04-03', 'New', 'Enrolled', 1, 'Enrolled'),
(13, '2024-02-13 08:41:14', '20240213010', 'SIMBAJON', 'JAY', 'B', '1989-01-09', '', 'NOT ENROLLED', 4, 'NOT ENROLLED'),
(5, '2024-02-13 07:30:27', '20240213002', 'CALIMPONG', 'MARJUN', 'P', '1989-01-09', 'New', 'Enrolled', 1, 'Enrolled'),
(6, '2024-02-13 07:36:52', '20240213003', 'CABIARA', 'JUNE MARK', 'B', '2002-06-16', 'New', 'Enrolled', 1, 'Enrolled'),
(7, '2024-02-13 07:43:16', '20240213004', 'GOLOSINO', 'KARELL', 'R', '2005-03-05', 'New', 'Enrolled', 1, 'Enrolled'),
(8, '2024-02-13 07:49:19', '20240213005', 'MERCADO', 'NICHELLE', 'B', '1997-06-01', 'New', 'Enrolled', 1, 'Enrolled'),
(9, '2024-02-13 07:53:41', '20240213006', 'AGAC-AC', 'CALEB', 'P', '2004-08-05', '', 'NOT ENROLLED', 4, 'NOT ENROLLED'),
(10, '2024-02-13 07:59:11', '20240213007', 'TUMUBO', 'MARJIE', 'M', '2005-09-07', '', 'NOT ENROLLED', 4, 'NOT ENROLLED'),
(11, '2024-02-13 08:04:17', '20240213008', 'OSORIO', 'JUANA', 'M', '1997-04-07', 'New', 'Enrolled', 1, 'Enrolled'),
(12, '2024-02-13 08:15:34', '20240213009', 'LUMANTAM', 'DINAFE', 'C', '1992-12-12', '', 'NOT ENROLLED', 4, 'NOT ENROLLED'),
(15, '2024-02-20 04:42:03', '20240213012', 'QUIAP', 'JOEL', 'C', '2004-08-15', '', 'NOT ENROLLED', 4, 'NOT ENROLLED'),
(16, '2024-02-20 04:46:31', '20240213013', 'REDOBLADO', 'JEMBRESS', 'M', '2005-01-22', '', 'NOT ENROLLED', 4, 'NOT ENROLLED'),
(26, '2024-03-21 07:00:29', '20220321000000', 'REYES', 'JERICHO JOSE', 'C', '2001-05-08', '', 'NOT ENROLLED', 4, 'NOT ENROLLED'),
(27, '2024-03-21 07:18:54', '20220321000001', 'BOHOL', 'LITTLE OHMS', 'S', '2000-11-05', '', 'NOT ENROLLED', 4, 'NOT ENROLLED'),
(30, '2024-07-06 11:48:54', '20240706014', 'PALCONIT', 'RECHEL', 'O', '2006-01-25', 'New', 'Enrolled', 1, 'Enrolled'),
(31, '2024-07-06 11:50:53', '20240706015', 'LLARENA', 'EDUARDO', 'M', '1997-08-27', 'New', 'Enrolled', 1, 'Enrolled'),
(29, '2024-04-23 22:31:06', '20210423000002', 'Manlangit', 'Divine Grace', 'A', '2001-01-27', '', 'NOT ENROLLED', 4, 'NOT ENROLLED'),
(32, '2024-07-06 11:52:40', '20240706016', 'BLAGAN', 'STEVESON', 'D', '2004-07-02', 'New', 'Enrolled', 1, 'Enrolled'),
(36, '2025-06-06 03:43:50', '20250606017', 'Test', 'Test', 'I', '1998-05-06', 'Preenrolled', '', 0, 'Pending'),
(37, '2025-06-06 04:05:51', '20250606018', 'Messer', 'Jieky', 'B.', '1982-01-19', 'Preenrolled', '', 0, 'Pending'),
(38, '2025-06-06 04:14:40', '20250606019', 'DAMAYO', 'ISRAEL', 'ARN', '1997-07-12', 'Preenrolled', '', 0, 'Pending'),
(39, '2025-06-06 04:21:57', '20250606020', 'QUIAPOS', 'KRISTINE', 'L.', '2003-03-25', 'Preenrolled', '', 0, 'Pending'),
(40, '2025-06-06 06:12:40', '20250606021', 'TUTOR', 'JORAM DAVE', 'GUA', '2001-02-24', 'Preenrolled', '', 0, 'Pending');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_studentdetails`
--

CREATE TABLE `tbl_studentdetails` (
  `id` int(11) NOT NULL,
  `createdDate` timestamp NOT NULL DEFAULT current_timestamp(),
  `sID` varchar(150) NOT NULL,
  `yearenrolled` varchar(5) NOT NULL,
  `trimester` varchar(5) NOT NULL,
  `address` varchar(100) NOT NULL,
  `churchname` varchar(100) NOT NULL,
  `churchaddress` varchar(120) NOT NULL,
  `seniorpastor` varchar(120) NOT NULL,
  `RDirector` varchar(10) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_studentdetails`
--

INSERT INTO `tbl_studentdetails` (`id`, `createdDate`, `sID`, `yearenrolled`, `trimester`, `address`, `churchname`, `churchaddress`, `seniorpastor`, `RDirector`) VALUES
(1, '2024-02-13 07:09:35', '20240213000', '2024', '1', 'P.C HILL COTABATO CITY', 'FCLIAM', 'GOVERNOR GUTIEREZ AVE. COTABATO CITY', 'PASTORA JET LUMASAG', 'RD06'),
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
(29, '2024-04-23 22:31:06', '20210423000002', '2021', '5', 'Pob. Bajo Sergio Osmeña Zamboanga del Norte', 'MREMI BORN AGAIN CHRISTIAN FELLOWSHIP', 'Pob. Bajo Sergio Osmeña Zamboanga del Norte', 'Pastor Federico J. Manlangit', 'RD08'),
(34, '2024-10-02 07:46:57', '20241002017', '2024', '2', 'Esperanza, Ramon Magsaysay, Zamboanga del Sur', 'Living Covenant Ministries International', 'Molave, Zamboanga del Sur', 'George M. Roldan', ''),
(35, '2024-10-05 00:30:38', '20241005018', '2024', '2', 'Labogon, Mandaue City, Cebu', 'ATWOC MANDAUE CITY- NORTH', 'Labogon, Mandaue City, Cebu', 'Pastor Ma. Fe O. Pino', 'RD05'),
(36, '2025-06-06 03:43:50', '20250606017', '2025', '2', 'Ibo', 'ATWOC LAPULAPU', 'Sangi pajo', 'Ptr. Juliet O.', 'RD05'),
(37, '2025-06-06 04:05:51', '20250606018', '2025', '5', 'P4 Banadero Ozamiz City', 'Lighthouse International Christian Church', 'P4 Banadero Ozamiz City', 'Jieky B. Messer', ''),
(38, '2025-06-06 04:14:40', '20250606019', '2025', '5', 'J Lequin St., Purok Rosas Kahil, Gairan, Bogo City, Cebu, Philippines', 'All The World Outreach Church San Remigio', 'Curvada, San Remigio, Cebu, Philippines', 'Pastor. Ruben P. Damayo', 'RD05'),
(39, '2025-06-06 04:21:57', '20250606020', '2025', '5', 'PARANG MAGUINDANAO,DEL NORTE', 'FAITH CHRISTIAN LIFE AND ACTION MINISTRY', 'PARANG MAGUINDANAO,DEL NORTE', 'REV. JEWEL BLAKE H.LUMASAG', 'RD06'),
(40, '2025-06-06 06:12:40', '20250606021', '2025', '1', 'P-5 AMBAGO BUTUAN CITY', 'MESSIAH REVIVAL AND EVANGELISTIC MISSION', 'BUTUAN CITY', 'CHARITY FAITH SOCORIN', 'RD08');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_studenthistory`
--

CREATE TABLE `tbl_studenthistory` (
  `id` int(11) NOT NULL,
  `EntryDate` timestamp NOT NULL DEFAULT current_timestamp(),
  `sID` varchar(25) NOT NULL,
  `student_status` varchar(25) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `statustag` int NOT NULL COMMENT '0=pending,1=approved,2=clearance,3=enrolled,4=Drop',
  `remarks` varchar(100) NOT NULL,
  `createdDate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=33 DEFAULT CHARSET=latin1;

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

-- --------------------------------------------------------

--
-- Table structure for table `tbl_subjects`
--

CREATE TABLE `tbl_subjects` (
  `id` int(11) NOT NULL,
  `createddate` timestamp NOT NULL DEFAULT current_timestamp(),
  `trimester` int(11) NOT NULL,
  `triperiod` varchar(70) NOT NULL,
  `subjectid` varchar(10) NOT NULL,
  `title` varchar(200) NOT NULL,
  `instructors` varchar(15) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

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
(14, '2024-01-14 13:08:34', 2, '2024-06-03 - 2024-08-24', '1013', 'Gods Sovereignty & Mans Dominion', 'RF0001'),
(15, '2024-01-14 13:08:56', 2, '2024-06-03 - 2024-08-24', '1014', 'Making Marriage A Love Story', 'RF0007'),
(16, '2024-01-14 13:09:55', 2, '2024-06-03 - 2024-08-24', '1015', 'Redemptive Realities', 'RF0008'),
(17, '2024-01-14 13:10:19', 2, '2024-06-03 - 2024-08-24', '1016', 'Spiritology', 'RA0002'),
(18, '2024-01-14 13:10:43', 2, '2024-06-03 - 2024-08-24', '1017', 'Success Foundation', 'RF0004'),
(19, '2024-01-14 13:11:11', 2, '2024-06-03 - 2024-08-24', '1018', 'Music Class', ''),
(20, '2024-01-14 13:12:41', 3, '2024-09-09 - 2024-11-29', '1019', 'Angels and Demons', 'RF0001'),
(21, '2024-01-14 13:13:11', 3, '2024-09-09 - 2024-11-29', '1020', 'Discipleship and Mentoring', 'RF0008'),
(22, '2024-01-14 13:13:31', 3, '2024-09-09 - 2024-11-29', '1021', 'Faith Library 1', 'RF0007'),
(23, '2024-01-14 13:13:50', 3, '2024-09-09 - 2024-11-29', '1022', 'Foundation of Pentecostal Theology', 'RF0006'),
(24, '2024-01-14 13:14:16', 3, '2024-09-09 - 2024-11-29', '1023', 'Intro to World Missions', 'RF0002'),
(25, '2024-01-14 13:15:13', 3, '2024-09-09 - 2024-11-29', '1024', 'Leadership Principles', 'RA0002'),
(26, '2024-01-14 13:15:38', 3, '2024-09-09 - 2024-11-29', '1025', 'Principles of New Testament Prayers', 'RF0005'),
(27, '2024-01-14 13:16:01', 3, '2024-09-09 - 2024-11-29', '1026', 'Spiritual Priorities', 'RA0001'),
(28, '2024-01-14 13:16:23', 3, '2024-09-09 - 2024-11-29', '1027', 'Submission and Authority', 'RF0004'),
(29, '2024-01-14 13:16:45', 3, '2024-09-09 - 2024-11-29', '1028', 'Music Class', ''),
(30, '2024-11-15 08:09:50', 4, '2024-11-15 - 2024-11-15', '1029', 'Eschatology', 'RF0002'),
(31, '2024-11-15 08:09:50', 4, '2024-11-15 - 2024-11-15', '', 'Church History', ''),
(32, '2024-11-15 08:27:00', 4, '', '', 'Church Management', ''),
(33, '2024-11-15 08:27:00', 4, '', '', 'Blood Covenant', ''),
(34, '2024-11-15 08:28:12', 4, '', '', 'Old Testament Survey', ''),
(35, '2024-11-15 08:28:12', 4, '', '', 'Doctrine of Righteousness', ''),
(36, '2024-11-15 08:29:14', 4, '', '', 'Spiritual Growth Principles', ''),
(37, '2024-11-15 08:29:52', 4, '', '', 'Gospel of John', ''),
(38, '2024-11-15 08:30:06', 4, '', '', 'Leadership and Teamwork ', ''),
(39, '2024-11-15 08:30:31', 5, '', '', 'Life of Honor', ''),
(40, '2024-11-15 08:30:31', 5, '', '', 'History of the Bible', ''),
(41, '2024-11-15 08:30:52', 5, '', '', 'Doctrine of Christ', ''),
(42, '2024-11-15 08:30:52', 5, '', '', 'Church Administration', ''),
(43, '2024-11-15 08:31:15', 5, '', '', 'Ministry of the Holy Spirit', ''),
(44, '2024-11-15 08:31:15', 5, '', '', 'The Gospels', ''),
(45, '2024-11-15 08:31:34', 5, '', '', 'Authority of the Believer', ''),
(46, '2024-11-15 08:31:34', 5, '', '', 'Understanding Grace', ''),
(47, '2024-11-15 08:32:08', 5, '', '', 'Children’s Ministry ', ''),
(48, '2024-11-15 08:32:08', 6, '', '', 'Divine Healing', ''),
(49, '2024-11-15 08:32:28', 6, '', '', 'Biblical Prosperity', ''),
(50, '2024-11-15 08:32:28', 6, '', '', 'New Testament Survey', ''),
(51, '2024-11-15 08:32:52', 6, '', '', 'Old Testament People of Faith', ''),
(52, '2024-11-15 08:32:52', 6, '', '', 'Business in Ministry', ''),
(53, '2024-11-15 08:33:13', 6, '', '', 'Ministry Gifts', ''),
(54, '2024-11-15 08:33:13', 6, '', '', 'Supportive Ministry', ''),
(55, '2024-11-15 08:33:25', 6, '', '', 'Children and Youth Ministry ', '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_admins`
--
ALTER TABLE `tbl_admins`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_assessment`
--
ALTER TABLE `tbl_assessment`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_finalgrades`
--
ALTER TABLE `tbl_finalgrades`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_finals`
--
ALTER TABLE `tbl_finals`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_grades`
--
ALTER TABLE `tbl_grades`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_instructors`
--
ALTER TABLE `tbl_instructors`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_login`
--
ALTER TABLE `tbl_login`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_region`
--
ALTER TABLE `tbl_region`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_requests`
--
ALTER TABLE `tbl_requests`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_student`
--
ALTER TABLE `tbl_student`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_studentdetails`
--
ALTER TABLE `tbl_studentdetails`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_studenthistory`
--
ALTER TABLE `tbl_studenthistory`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_subjects`
--
ALTER TABLE `tbl_subjects`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_admins`
--
ALTER TABLE `tbl_admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_assessment`
--
ALTER TABLE `tbl_assessment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_finalgrades`
--
ALTER TABLE `tbl_finalgrades`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_finals`
--
ALTER TABLE `tbl_finals`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `tbl_grades`
--
ALTER TABLE `tbl_grades`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_instructors`
--
ALTER TABLE `tbl_instructors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `tbl_login`
--
ALTER TABLE `tbl_login`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- AUTO_INCREMENT for table `tbl_region`
--
ALTER TABLE `tbl_region`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `tbl_requests`
--
ALTER TABLE `tbl_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_student`
--
ALTER TABLE `tbl_student`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `tbl_studentdetails`
--
ALTER TABLE `tbl_studentdetails`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `tbl_studenthistory`
--
ALTER TABLE `tbl_studenthistory`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `tbl_subjects`
--
ALTER TABLE `tbl_subjects`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
