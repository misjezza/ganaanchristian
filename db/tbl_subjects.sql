-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Sep 27, 2025 at 03:06 AM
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
-- Table structure for table `tbl_subjects`
--

DROP TABLE IF EXISTS `tbl_subjects`;
CREATE TABLE IF NOT EXISTS `tbl_subjects` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `createddate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `trimester` int(11) NOT NULL,
  `year` int(5) NOT NULL,
  `triperiod` varchar(70) NOT NULL,
  `subjectid` varchar(10) NOT NULL,
  `title` varchar(200) NOT NULL,
  `instructors` varchar(15) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=60 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_subjects`
--

INSERT INTO `tbl_subjects` (`id`, `createddate`, `trimester`, `year`, `triperiod`, `subjectid`, `title`, `instructors`) VALUES
(1, '2024-01-14 13:01:00', 1, 1, '2024-01-08 - 2024-03-31', '1000', 'Bible Interpretation', 'RF0004'),
(2, '2024-01-14 13:02:51', 1, 1, '2024-01-08 - 2024-03-31', '1001', 'Christian Marriage and Family', 'RA0002'),
(3, '2024-01-14 13:03:16', 1, 1, '2024-01-08 - 2024-03-31', '1002', 'Ephesians', 'RF0002'),
(4, '2024-01-14 13:03:33', 1, 1, '2024-01-08 - 2024-03-31', '1003', 'Ministerial Ethics', 'RF0001'),
(5, '2024-01-14 13:03:59', 1, 1, '2024-01-08 - 2024-03-31', '1004', 'Practical Worship Skills', 'RA0001'),
(6, '2024-01-14 13:04:30', 1, 1, '2024-01-08 - 2024-03-31', '1005', 'Public Speaking', 'RA0002'),
(7, '2024-01-14 13:04:50', 1, 1, '2024-01-08 - 2024-03-31', '1006', 'Pulpit Speech', 'RF0003'),
(8, '2024-01-14 13:05:12', 1, 1, '2024-01-08 - 2024-03-31', '1007', 'The Great Commission', 'RF0006'),
(9, '2024-01-14 13:05:41', 1, 1, '2024-01-08 - 2024-03-31', '1008', 'Music Class', 'RF0006'),
(10, '2024-01-14 13:06:49', 2, 1, '2024-06-03 - 2024-08-24', '1009', 'Bible Research and Study Methods', 'RF0006'),
(11, '2024-01-14 13:07:20', 2, 1, '2024-06-03 - 2024-08-24', '1010', 'Childrens Ministry in Small Churches', 'RF0005'),
(12, '2024-01-14 13:07:44', 2, 1, '2024-06-03 - 2024-08-24', '1011', 'Christianity and World Religions', 'RF0003'),
(13, '2024-01-14 13:08:10', 2, 1, '2024-06-03 - 2024-08-24', '1012', 'Faith Library 2', 'RF0002'),
(14, '2024-01-14 13:08:34', 2, 1, '2024-06-03 - 2024-08-24', '1013', 'Gods Sovereignty & Mans Dominion', 'RF0001'),
(15, '2024-01-14 13:08:56', 2, 1, '2024-06-03 - 2024-08-24', '1014', 'Making Marriage A Love Story', 'RF0007'),
(16, '2024-01-14 13:09:55', 2, 1, '2024-06-03 - 2024-08-24', '1015', 'Redemptive Realities', 'RF0008'),
(17, '2024-01-14 13:10:19', 2, 1, '2024-06-03 - 2024-08-24', '1016', 'Spiritology', 'RA0002'),
(18, '2024-01-14 13:10:43', 2, 1, '2024-06-03 - 2024-08-24', '1017', 'Success Foundation', 'RF0004'),
(19, '2024-01-14 13:11:11', 2, 1, '2024-06-03 - 2024-08-24', '1018', 'Music Class', 'RF0006'),
(20, '2024-01-14 13:12:41', 3, 1, '2024-09-09 - 2024-11-29', '1024', 'Angels and Demons', 'RF0001'),
(21, '2024-01-14 13:13:11', 3, 1, '2024-09-09 - 2024-11-29', '1027', 'Discipleship and Mentoring', 'RF0008'),
(22, '2024-01-14 13:13:31', 3, 1, '2024-09-09 - 2024-11-29', '1026', 'Faith Library 1', 'RF0007'),
(23, '2024-01-14 13:13:50', 3, 1, '2024-09-09 - 2024-11-29', '1019', 'Foundation of Pentecostal Theology', 'RF0006'),
(24, '2024-01-14 13:14:16', 3, 1, '2024-09-09 - 2024-11-29', '1025', 'Intro to World Missions', 'RF0002'),
(25, '2024-01-14 13:15:13', 3, 1, '2024-09-09 - 2024-11-29', '1020', 'Leadership Principles', 'RA0002'),
(26, '2024-01-14 13:15:38', 3, 1, '2024-09-09 - 2024-11-29', '1023', 'Principles of New Testament Prayers', 'RF0005'),
(27, '2024-01-14 13:16:01', 3, 1, '2024-09-09 - 2024-11-29', '1022', 'Spiritual Priorities', 'RA0001'),
(28, '2024-01-14 13:16:23', 3, 1, '2024-09-09 - 2024-11-29', '1021', 'Submission and Authority', 'RF0004'),
(29, '2024-01-14 13:16:45', 3, 1, '2024-09-09 - 2024-11-29', '1028', 'Music Class', 'RF0006'),
(30, '2024-11-15 08:09:50', 4, 2, '2024-11-15 - 2024-11-15', '1030', 'Church History', 'RF0004'),
(31, '2024-11-15 08:09:50', 4, 2, '2024-11-15 - 2024-11-15', '1029', 'Eschatology', 'RF0002'),
(32, '2024-11-15 08:27:00', 4, 2, '', '1031', 'Church Management', 'RF0001'),
(33, '2024-11-15 08:27:00', 4, 2, '', '1033', 'Blood Covenant', 'RF0003'),
(34, '2024-11-15 08:28:12', 4, 2, '', '1032', 'Old Testament Survey', 'RF0006'),
(35, '2024-11-15 08:28:12', 4, 2, '', '1034', 'Doctrine of Righteousness', 'RA0002'),
(36, '2024-11-15 08:29:14', 4, 2, '', '1035', 'Spiritual Growth Principles', 'RA0001'),
(37, '2024-11-15 08:29:52', 4, 2, '', '1036', 'Gospel of John', 'RF0008'),
(38, '2024-11-15 08:30:06', 4, 2, '', '1037', 'Leadership and Teamwork', 'RF0005'),
(39, '2024-11-15 08:30:31', 5, 2, '', '1039', 'Life of Honor', 'RF0008'),
(40, '2024-11-15 08:30:31', 5, 2, '', '1040', 'History of the Bible', 'RF0006'),
(41, '2024-11-15 08:30:52', 5, 2, '', '1041', 'Doctrine of Christ', 'RF0002'),
(42, '2024-11-15 08:30:52', 5, 2, '', '1042', 'Church Administration', 'RF0001'),
(43, '2024-11-15 08:31:15', 5, 2, '', '1043', 'Ministry of the Holy Spirit', 'RA0002'),
(44, '2024-11-15 08:31:15', 5, 2, '', '1044', 'The Gospels', 'RF0009'),
(45, '2024-11-15 08:31:34', 4, 2, '', '1038', 'Music Class', 'RF0006'),
(46, '2024-11-15 08:31:34', 5, 2, '', '1045', 'Authority of the Believers', 'RF0007'),
(47, '2024-11-15 08:32:08', 5, 2, '', '1046', 'Understanding Grace', 'RF0004'),
(48, '2024-11-15 08:32:08', 6, 2, '', '1049', 'Divine Healing', 'RF0007'),
(49, '2024-11-15 08:32:28', 5, 2, '', '1048', 'Music Class', 'RF0006'),
(50, '2024-11-15 08:32:28', 6, 2, '', '1053', 'Business in Ministry', 'RA0001'),
(51, '2024-11-15 08:32:52', 6, 2, '', '1052', 'Old Testament People of Faith', 'RA0002'),
(52, '2024-11-15 08:32:52', 6, 2, '', '1051', 'New Testament Survey', 'RF0002'),
(53, '2024-11-15 08:33:13', 5, 2, '', '1047', 'Childrens Ministry', 'RF0005'),
(54, '2024-11-15 08:33:13', 6, 2, '', '1050', 'Biblical Prosperity', 'RF0001'),
(55, '2024-11-15 08:33:25', 6, 2, '', '1054', 'Ministry Gifts', 'RF0009'),
(56, '2025-09-24 08:54:40', 6, 2, '', '1055', 'Practical Ministry', 'RF0006'),
(57, '2025-09-24 08:54:40', 6, 2, '', '1056', 'Supportive Ministry', 'RF0004'),
(58, '2025-09-24 08:55:19', 6, 2, '', '1057', 'Children and Youth Ministry', 'RF0005'),
(59, '2025-09-24 08:55:19', 6, 2, '', '1058', 'Music Class', 'RF0006');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
