-- ============================================================================
-- u671259361_Astra2k26_ASCA_READY.sql  (FIXED — SAFE FOR EXISTING & FRESH DBs)
-- Uses CREATE TABLE IF NOT EXISTS + INSERT IGNORE + ADD COLUMN IF NOT EXISTS
-- Zero "#1050 Table already exists" / "#1062 Duplicate" / "#1068 Multiple PK" errors!
-- ============================================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Dec 25, 2026 at 02:49 PM
-- Server version: 12.3.4-MariaDB-log
-- PHP Version: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";

SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `u671259361_Astra2k26`
--

-- --------------------------------------------------------

--
-- Table structure for table `activities`
--

CREATE TABLE IF NOT EXISTS `activities` (
  `activity_id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `event_date` date DEFAULT NULL,
  `venue` varchar(255) DEFAULT NULL,
  `academic_year` varchar(20) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `banner_url` varchar(255) DEFAULT NULL,
  `report_title` varchar(255) DEFAULT NULL,
  `report_pdf_url` varchar(255) DEFAULT NULL,
  `has_report` tinyint(1) DEFAULT 0
  , PRIMARY KEY (`activity_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `announcements`
--

CREATE TABLE IF NOT EXISTS `announcements` (
  `announcement_id` int(11) NOT NULL AUTO_INCREMENT,
  `category` enum('Important','Event','Academic','Career') NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `posted_date` date DEFAULT NULL,
  `icon_type` varchar(50) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1
  , PRIMARY KEY (`announcement_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `association_mentors`
--

CREATE TABLE IF NOT EXISTS `association_mentors` (
  `mentor_id` int(11) NOT NULL AUTO_INCREMENT,
  `asso_id` varchar(50) DEFAULT NULL,
  `position_title` varchar(100) DEFAULT NULL,
  `display_order` int(11) DEFAULT 0,
  `academic_year` varchar(20) DEFAULT ''
  , PRIMARY KEY (`mentor_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `association_mentors`
--

INSERT IGNORE INTO `association_mentors` (`mentor_id`, `asso_id`, `position_title`, `display_order`, `academic_year`) VALUES
(1, 'ASCA_AP_SP', 'Convener', 1, ''),
(2, 'ASCA_AP_IVR', 'Co-Convener', 2, ''),
(3, 'ASCA_TAP_TJBJ', 'Organizing Secretary', 3, ''),
(4, 'ASCA_TAP_PV', 'Mentor', 4, ''),
(5, 'ASCA_TAP_CM', 'Mentor', 5, ''),
(6, 'ASCA_TAP_DS', 'Mentor', 6, '');

-- --------------------------------------------------------

--
-- Table structure for table `awards`
--

CREATE TABLE IF NOT EXISTS `awards` (
  `award_id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `achievement_date` date DEFAULT NULL,
  `academic_year` varchar(20) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `award_img_url` varchar(255) DEFAULT NULL
  , PRIMARY KEY (`award_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `chief_guests`
--

CREATE TABLE IF NOT EXISTS `chief_guests` (
  `guest_id` int(11) NOT NULL AUTO_INCREMENT,
  `activity_id` int(11) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `guest_img_url` varchar(255) DEFAULT NULL,
  `role` varchar(150) DEFAULT NULL,
  `company` varchar(255) DEFAULT NULL,
  `company_logo_url` varchar(255) DEFAULT NULL,
  `location` varchar(150) DEFAULT NULL,
  `academic_year` varchar(20) DEFAULT NULL,
  `is_alumni` tinyint(1) DEFAULT 0,
  `alumni_batch` varchar(50) DEFAULT NULL
  , PRIMARY KEY (`guest_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `committees`
--

CREATE TABLE IF NOT EXISTS `committees` (
  `committee_id` int(11) NOT NULL AUTO_INCREMENT,
  `committee_name` varchar(100) NOT NULL,
  `icon_url` varchar(255) DEFAULT NULL
  , PRIMARY KEY (`committee_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `committees`
--

INSERT IGNORE INTO `committees` (`committee_id`, `committee_name`, `icon_url`) VALUES
(1, 'Organizing Committee', ''),
(2, 'Hospitality Committee', NULL),
(3, 'Kolam Committee', NULL),
(4, 'Reception Committee', NULL),
(5, 'Stage Decoration Committee', NULL),
(6, 'Stage Arrangement Committee', NULL),
(7, 'Seating Committee', NULL),
(8, 'Audio-Visual Committee', NULL),
(9, 'Tea Refreshment Committee', NULL),
(10, 'Food Serving Committee', NULL),
(11, 'Purchase Committee', NULL),
(12, 'Finance Committee', NULL),
(13, 'Prize Distribution Committee', NULL),
(14, 'Event Organization Committee', NULL),
(15, 'Master of Ceremony (MC) Committee', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `committee_members`
--

CREATE TABLE IF NOT EXISTS `committee_members` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `committee_id` int(11) DEFAULT NULL,
  `asso_id` varchar(50) DEFAULT NULL,
  `academic_year` varchar(20) DEFAULT NULL
  , PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `committee_members`
--

INSERT IGNORE INTO `committee_members` (`id`, `committee_id`, `asso_id`, `academic_year`) VALUES
(1, 1, 'ASCA_19_1104', '2021-2022'),
(2, 1, 'ASCA_20_1126', '2022-2023'),
(3, 1, 'ASCA_21_1136', '2022-2023'),
(4, 1, 'ASCA_22_1129', '2024-2025'),
(5, 1, 'ASCA_23_1021', '2024-2025'),
(6, 2, 'ASCA_19_1115', '2021-2022'),
(7, 2, 'ASCA_19_1120', '2021-2022'),
(8, 2, 'ASCA_20_1122', '2022-2023'),
(9, 2, 'ASCA_20_1131', '2022-2023'),
(10, 2, 'ASCA_20_1142', '2022-2023'),
(11, 2, 'ASCA_22_1102', '2024-2025'),
(12, 2, 'ASCA_22_1103', '2024-2025'),
(13, 2, 'ASCA_22_1127', '2023-2024'),
(14, 2, 'ASCA_22_1128', '2023-2024'),
(15, 2, 'ASCA_22_1136', '2023-2024'),
(16, 2, 'ASCA_23_1011', '2023-2024'),
(17, 2, 'ASCA_23_2009', '2024-2025'),
(18, 2, 'ASCA_23_2042', '2024-2025'),
(19, 3, 'ASCA_19_1102', '2021-2022'),
(20, 3, 'ASCA_19_1108', '2021-2022'),
(21, 3, 'ASCA_19_1114', '2021-2022'),
(22, 3, 'ASCA_19_1117', '2021-2022'),
(23, 3, 'ASCA_19_1118', '2021-2022'),
(24, 3, 'ASCA_19_1140', '2021-2022'),
(25, 3, 'ASCA_20_1108', '2022-2023'),
(26, 3, 'ASCA_20_1109', '2021-2022'),
(27, 3, 'ASCA_20_1117', '2022-2023'),
(28, 3, 'ASCA_20_1137', '2022-2023'),
(29, 3, 'ASCA_21_1105', '2022-2023'),
(30, 3, 'ASCA_21_1110', '2023-2024'),
(31, 3, 'ASCA_21_1112', '2023-2024'),
(32, 3, 'ASCA_21_1113', '2022-2023'),
(33, 3, 'ASCA_21_1115', '2021-2022'),
(34, 3, 'ASCA_21_1121', '2023-2024'),
(35, 3, 'ASCA_21_1125', '2021-2022'),
(36, 3, 'ASCA_21_1132', '2023-2024'),
(37, 3, 'ASCA_22_1105', '2023-2024'),
(38, 3, 'ASCA_22_1108', '2024-2025'),
(39, 3, 'ASCA_22_1117', '2024-2025'),
(40, 3, 'ASCA_22_1124', '2024-2025'),
(41, 3, 'ASCA_22_1134', '2024-2025'),
(42, 3, 'ASCA_23_2008', '2024-2025'),
(43, 3, 'ASCA_23_2018', '2023-2024'),
(44, 3, 'ASCA_23_2039', '2024-2025'),
(45, 4, 'ASCA_19_1111', '2021-2022'),
(46, 4, 'ASCA_19_1112', '2021-2022'),
(47, 4, 'ASCA_19_1114', '2021-2022'),
(48, 4, 'ASCA_19_1142', '2021-2022'),
(49, 4, 'ASCA_20_1103', '2022-2023'),
(50, 4, 'ASCA_20_1109', '2022-2023'),
(51, 4, 'ASCA_20_1128', '2022-2023'),
(52, 4, 'ASCA_20_1144', '2022-2023'),
(53, 4, 'ASCA_21_1124', '2023-2024'),
(54, 4, 'ASCA_21_1131', '2022-2023'),
(55, 4, 'ASCA_21_1132', '2022-2023'),
(56, 4, 'ASCA_21_1133', '2021-2022'),
(57, 4, 'ASCA_21_1138', '2023-2024'),
(58, 4, 'ASCA_21_1142', '2023-2024'),
(59, 4, 'ASCA_22_1103', '2023-2024'),
(60, 4, 'ASCA_22_1106', '2023-2024'),
(61, 4, 'ASCA_22_1141', '2024-2025'),
(62, 4, 'ASCA_22_1142', '2024-2025'),
(63, 4, 'ASCA_23_2004', '2023-2024'),
(64, 5, 'ASCA_19_1118', '2021-2022'),
(65, 5, 'ASCA_19_1129', '2021-2022'),
(66, 5, 'ASCA_19_1134', '2021-2022'),
(67, 5, 'ASCA_20_1102', '2021-2022'),
(68, 5, 'ASCA_20_1106', '2022-2023'),
(69, 5, 'ASCA_20_1113', '2022-2023'),
(70, 5, 'ASCA_20_1115', '2022-2023'),
(71, 5, 'ASCA_20_1117', '2022-2023'),
(72, 5, 'ASCA_20_1118', '2022-2023'),
(73, 5, 'ASCA_20_1121', '2022-2023'),
(74, 5, 'ASCA_20_1127', '2022-2023'),
(75, 5, 'ASCA_20_1139', '2021-2022'),
(76, 5, 'ASCA_21_1103', '2022-2023'),
(77, 5, 'ASCA_21_1104', '2023-2024'),
(78, 5, 'ASCA_21_1125', '2023-2024'),
(79, 5, 'ASCA_21_1132', '2021-2022'),
(80, 5, 'ASCA_21_1137', '2022-2023'),
(81, 5, 'ASCA_21_1143', '2022-2023'),
(82, 5, 'ASCA_22_1102', '2023-2024'),
(83, 5, 'ASCA_22_1104', '2024-2025'),
(84, 5, 'ASCA_22_1110', '2024-2025'),
(85, 5, 'ASCA_22_1115', '2024-2025'),
(86, 5, 'ASCA_22_1117', '2023-2024'),
(87, 5, 'ASCA_22_1133', '2024-2025'),
(88, 5, 'ASCA_22_1140', '2024-2025'),
(89, 5, 'ASCA_23_1030', '2023-2024'),
(90, 5, 'ASCA_23_1035', '2023-2024'),
(91, 5, 'ASCA_23_2010', '2024-2025'),
(92, 5, 'ASCA_23_2034', '2024-2025'),
(93, 5, 'ASCA_23_2040', '2024-2025'),
(94, 6, 'ASCA_19_1101', '2021-2022'),
(95, 6, 'ASCA_19_1123', '2021-2022'),
(96, 6, 'ASCA_19_1124', '2021-2022'),
(97, 6, 'ASCA_19_1125', '2021-2022'),
(98, 6, 'ASCA_19_1128', '2021-2022'),
(99, 6, 'ASCA_19_1143', '2021-2022'),
(100, 6, 'ASCA_20_1116', '2022-2023'),
(101, 6, 'ASCA_20_1119', '2022-2023'),
(102, 6, 'ASCA_20_1120', '2022-2023'),
(103, 6, 'ASCA_20_1121', '2022-2023'),
(104, 6, 'ASCA_20_1124', '2022-2023'),
(105, 6, 'ASCA_20_1129', '2022-2023'),
(106, 6, 'ASCA_20_1133', '2022-2023'),
(107, 6, 'ASCA_21_1102', '2022-2023'),
(108, 6, 'ASCA_21_1103', '2023-2024'),
(109, 6, 'ASCA_21_1114', '2023-2024'),
(110, 6, 'ASCA_21_1116', '2023-2024'),
(111, 6, 'ASCA_21_1117', '2022-2023'),
(112, 6, 'ASCA_21_1128', '2023-2024'),
(113, 6, 'ASCA_22_1109', '2023-2024'),
(114, 6, 'ASCA_22_1120', '2023-2024'),
(115, 6, 'ASCA_22_1144', '2024-2025'),
(116, 6, 'ASCA_23_1014', '2023-2024'),
(117, 6, 'ASCA_23_1035', '2024-2025'),
(118, 7, 'ASCA_19_1103', '2021-2022'),
(119, 7, 'ASCA_19_1119', '2021-2022'),
(120, 7, 'ASCA_19_1129', '2021-2022'),
(121, 7, 'ASCA_19_1135', '2021-2022'),
(122, 7, 'ASCA_20_1113', '2022-2023'),
(123, 7, 'ASCA_20_1116', '2022-2023'),
(124, 7, 'ASCA_20_1120', '2022-2023'),
(125, 7, 'ASCA_20_1124', '2022-2023'),
(126, 7, 'ASCA_20_1136', '2022-2023'),
(127, 7, 'ASCA_21_1102', '2022-2023'),
(128, 7, 'ASCA_21_1103', '2022-2023'),
(129, 7, 'ASCA_21_1117', '2022-2023'),
(130, 7, 'ASCA_21_1123', '2023-2024'),
(131, 7, 'ASCA_21_1126', '2022-2023'),
(132, 7, 'ASCA_21_1130', '2023-2024'),
(133, 7, 'ASCA_21_1137', '2022-2023'),
(134, 7, 'ASCA_21_1141', '2023-2024'),
(135, 7, 'ASCA_22_1101', '2023-2024'),
(136, 7, 'ASCA_22_1111', '2023-2024'),
(137, 7, 'ASCA_22_1112', '2024-2025'),
(138, 7, 'ASCA_22_1116', '2023-2024'),
(139, 7, 'ASCA_22_1118', '2024-2025'),
(140, 7, 'ASCA_22_1119', '2024-2025'),
(141, 7, 'ASCA_22_1125', '2024-2025'),
(142, 7, 'ASCA_22_1126', '2023-2024'),
(143, 7, 'ASCA_22_1130', '2024-2025'),
(144, 7, 'ASCA_23_1003', '2023-2024'),
(145, 7, 'ASCA_23_1017', '2023-2024'),
(146, 7, 'ASCA_23_1043', '2023-2024'),
(147, 7, 'ASCA_23_2001', '2024-2025'),
(148, 7, 'ASCA_23_2006', '2024-2025'),
(149, 7, 'ASCA_23_2012', '2024-2025'),
(150, 7, 'ASCA_23_2019', '2024-2025'),
(151, 7, 'ASCA_23_2041', '2024-2025'),
(152, 8, 'ASCA_19_1110', '2021-2022'),
(153, 8, 'ASCA_19_1123', '2021-2022'),
(154, 8, 'ASCA_20_1111', '2022-2023'),
(155, 8, 'ASCA_20_1116', '2022-2023'),
(156, 8, 'ASCA_20_1136', '2022-2023'),
(157, 8, 'ASCA_20_1138', '2022-2023'),
(158, 8, 'ASCA_20_1143', '2022-2023'),
(159, 8, 'ASCA_21_1103', '2023-2024'),
(160, 8, 'ASCA_21_1107', '2022-2023'),
(161, 8, 'ASCA_21_1111', '2022-2023'),
(162, 8, 'ASCA_21_1130', '2021-2022'),
(163, 8, 'ASCA_21_1137', '2021-2022'),
(164, 8, 'ASCA_21_1143', '2023-2024'),
(165, 8, 'ASCA_22_1101', '2024-2025'),
(166, 8, 'ASCA_22_1113', '2024-2025'),
(167, 8, 'ASCA_22_1127', '2024-2025'),
(168, 8, 'ASCA_22_1128', '2024-2025'),
(169, 8, 'ASCA_22_1136', '2024-2025'),
(170, 8, 'ASCA_22_1144', '2023-2024'),
(171, 8, 'ASCA_23_1015', '2024-2025'),
(172, 8, 'ASCA_23_1038', '2024-2025'),
(173, 9, 'ASCA_19_1107', '2021-2022'),
(174, 9, 'ASCA_19_1113', '2021-2022'),
(175, 9, 'ASCA_19_1121', '2021-2022'),
(176, 9, 'ASCA_19_1126', '2021-2022'),
(177, 9, 'ASCA_19_1127', '2021-2022'),
(178, 9, 'ASCA_19_1132', '2021-2022'),
(179, 9, 'ASCA_19_1135', '2021-2022'),
(180, 9, 'ASCA_19_1136', '2021-2022'),
(181, 9, 'ASCA_19_1139', '2021-2022'),
(182, 9, 'ASCA_20_1123', '2022-2023'),
(183, 9, 'ASCA_20_1125', '2022-2023'),
(184, 9, 'ASCA_20_1130', '2022-2023'),
(185, 9, 'ASCA_20_1132', '2022-2023'),
(186, 9, 'ASCA_20_1135', '2022-2023'),
(187, 9, 'ASCA_20_1137', '2022-2023'),
(188, 9, 'ASCA_20_1139', '2022-2023'),
(189, 9, 'ASCA_20_1140', '2022-2023'),
(190, 9, 'ASCA_21_1118', '2023-2024'),
(191, 9, 'ASCA_21_1134', '2023-2024'),
(192, 9, 'ASCA_21_1135', '2023-2024'),
(193, 9, 'ASCA_22_1113', '2024-2025'),
(194, 9, 'ASCA_22_1116', '2024-2025'),
(195, 9, 'ASCA_22_1117', '2023-2024'),
(196, 9, 'ASCA_22_1122', '2023-2024'),
(197, 9, 'ASCA_22_1123', '2024-2025'),
(198, 9, 'ASCA_22_1132', '2024-2025'),
(199, 9, 'ASCA_22_1143', '2024-2025'),
(200, 9, 'ASCA_23_2018', '2023-2024'),
(201, 9, 'ASCA_23_2033', '2023-2024'),
(202, 10, 'ASCA_19_1108', '2021-2022'),
(203, 10, 'ASCA_19_1133', '2021-2022'),
(204, 10, 'ASCA_20_1142', '2022-2023'),
(205, 10, 'ASCA_21_1128', '2023-2024'),
(206, 11, 'ASCA_19_1104', '2021-2022'),
(207, 11, 'ASCA_20_1126', '2022-2023'),
(208, 11, 'ASCA_21_1136', '2022-2023'),
(209, 11, 'ASCA_22_1109', '2024-2025'),
(210, 11, 'ASCA_22_1120', '2024-2025'),
(211, 11, 'ASCA_22_1139', '2024-2025'),
(212, 11, 'ASCA_23_1021', '2023-2024'),
(213, 12, 'ASCA_19_1104', '2021-2022'),
(214, 12, 'ASCA_20_1126', '2021-2022'),
(215, 12, 'ASCA_21_1136', '2021-2022'),
(216, 12, 'ASCA_22_1128', '2024-2025'),
(217, 12, 'ASCA_22_1129', '2024-2025'),
(218, 13, 'ASCA_19_1111', '2021-2022'),
(219, 13, 'ASCA_19_1114', '2021-2022'),
(220, 13, 'ASCA_19_1142', '2021-2022'),
(221, 13, 'ASCA_20_1103', '2022-2023'),
(222, 13, 'ASCA_20_1109', '2022-2023'),
(223, 13, 'ASCA_20_1144', '2022-2023'),
(224, 13, 'ASCA_21_1124', '2023-2024'),
(225, 13, 'ASCA_21_1131', '2022-2023'),
(226, 13, 'ASCA_21_1132', '2022-2023'),
(227, 13, 'ASCA_21_1133', '2021-2022'),
(228, 13, 'ASCA_21_1138', '2023-2024'),
(229, 13, 'ASCA_21_1142', '2023-2024'),
(230, 13, 'ASCA_22_1103', '2023-2024'),
(231, 13, 'ASCA_22_1106', '2023-2024'),
(232, 13, 'ASCA_22_1107', '2024-2025'),
(233, 13, 'ASCA_23_2004', '2024-2025'),
(234, 14, 'ASCA_19_1104', '2021-2022'),
(235, 14, 'ASCA_20_1126', '2022-2023'),
(236, 14, 'ASCA_21_1136', '2022-2023'),
(237, 14, 'ASCA_22_1129', '2024-2025'),
(238, 14, 'ASCA_23_1021', '2024-2025'),
(239, 14, 'ASCA_24_1119', '2024-2025'),
(240, 15, 'ASCA_19_1103', '2021-2022'),
(241, 15, 'ASCA_19_1119', '2021-2022'),
(242, 15, 'ASCA_20_1107', '2022-2023'),
(243, 15, 'ASCA_20_1123', '2022-2023'),
(244, 15, 'ASCA_21_1113', '2023-2024'),
(245, 15, 'ASCA_21_1127', '2023-2024'),
(246, 15, 'ASCA_22_1106', '2024-2025'),
(247, 15, 'ASCA_22_1117', '2024-2025'),
(248, 15, 'ASCA_23_2042', '2023-2024'),
(249, 1, 'ASCA_TAP_TJBJ', '2021-2022'),
(250, 1, 'ASCA_TAP_PV', '2021-2022'),
(251, 1, 'ASCA_TAP_CM', '2021-2022'),
(252, 1, 'ASCA_TAP_DS', '2021-2022'),
(253, 1, 'ASCA_TAP_TJBJ', '2022-2023'),
(254, 1, 'ASCA_TAP_PV', '2022-2023'),
(255, 1, 'ASCA_TAP_CM', '2022-2023'),
(256, 1, 'ASCA_TAP_DS', '2022-2023'),
(257, 1, 'ASCA_AP_SP', '2023-2024'),
(258, 1, 'ASCA_AP_IVR', '2023-2024'),
(259, 1, 'ASCA_TAP_TJBJ', '2023-2024'),
(260, 1, 'ASCA_TAP_PV', '2023-2024'),
(261, 1, 'ASCA_TAP_CM', '2023-2024'),
(262, 1, 'ASCA_TAP_DS', '2023-2024'),
(263, 1, 'ASCA_AP_SP', '2024-2025'),
(264, 1, 'ASCA_AP_IVR', '2024-2025'),
(265, 1, 'ASCA_TAP_TJBJ', '2024-2025'),
(266, 1, 'ASCA_TAP_PV', '2024-2025'),
(267, 1, 'ASCA_TAP_CM', '2024-2025'),
(268, 1, 'ASCA_TAP_DS', '2024-2025');

-- --------------------------------------------------------

--
-- Table structure for table `contact_submissions`
--

CREATE TABLE IF NOT EXISTS `contact_submissions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `mobile` varchar(20) DEFAULT NULL,
  `reason_type` varchar(100) DEFAULT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `submitted_at` timestamp NULL DEFAULT current_timestamp()
  , PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contact_submissions`
--

INSERT IGNORE INTO `contact_submissions` (`id`, `name`, `email`, `mobile`, `reason_type`, `subject`, `message`, `submitted_at`) VALUES
(1, 'nzjwrflxtz', 'ljytrhyu@formtests.info', '', 'Select Affiliation', 'iixtevdixv', 'nndtfnnylhpvfdqvronoxztlvlztwn', '2026-09-26 22:25:43');

-- --------------------------------------------------------

--
-- Table structure for table `gallery`
--

CREATE TABLE IF NOT EXISTS `gallery` (
  `media_id` int(11) NOT NULL AUTO_INCREMENT,
  `media_type` enum('image','video') NOT NULL DEFAULT 'image',
  `file_url` varchar(255) NOT NULL,
  `thumbnail_url` varchar(255) DEFAULT NULL,
  `academic_year` varchar(20) DEFAULT NULL,
  `category` varchar(50) DEFAULT NULL,
  `caption` varchar(255) DEFAULT NULL,
  `uploaded_at` timestamp NULL DEFAULT current_timestamp()
  , PRIMARY KEY (`media_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `intro_media_slider`
--

CREATE TABLE IF NOT EXISTS `intro_media_slider` (
  `slider_id` int(11) NOT NULL AUTO_INCREMENT,
  `media_type` enum('image','video') NOT NULL DEFAULT 'image',
  `media_url` varchar(255) NOT NULL,
  `thumbnail_url` varchar(255) DEFAULT NULL,
  `title_caption` varchar(100) DEFAULT NULL,
  `display_order` int(11) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1
  , PRIMARY KEY (`slider_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `marquee_announcements`
--

CREATE TABLE IF NOT EXISTS `marquee_announcements` (
  `marquee_id` int(11) NOT NULL AUTO_INCREMENT,
  `text_content` varchar(255) NOT NULL,
  `display_priority` int(11) DEFAULT 1,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp()
  , PRIMARY KEY (`marquee_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `master`
--

CREATE TABLE IF NOT EXISTS `master` (
  `asso_id` varchar(50) NOT NULL,
  `name` varchar(255) NOT NULL,
  `regno` varchar(50) DEFAULT NULL,
  `batch` varchar(50) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `user_type` enum('Student','Faculty','Alumni') DEFAULT 'Student',
  `designation` varchar(150) DEFAULT NULL,
  `qualification` varchar(150) DEFAULT NULL,
  `img_url` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
  , PRIMARY KEY (`asso_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `master`
--

INSERT IGNORE INTO `master` (`asso_id`, `name`, `regno`, `batch`, `email`, `user_type`, `designation`, `qualification`, `img_url`, `created_at`) VALUES
('ASCA_AP_IVR', 'Dr. I. VINURAJAN', 'ASCA_AP_IVR', NULL, NULL, 'Faculty', NULL, 'M.Sc., M.Phil., Ph.D', NULL, '2026-04-07 13:27:41'),
('ASCA_AP_SP', 'Mr. S. PRADEESH', 'ASCA_AP_SP', NULL, NULL, 'Faculty', NULL, 'M.Sc., M.Phil', NULL, '2026-04-07 13:27:41'),
('ASCA_TAP_CM', 'Mrs. C. MEENAKSHI', 'ASCA_TAP_CM', NULL, NULL, 'Faculty', NULL, 'MCA., M.Phil., SET', NULL, '2026-04-07 13:27:41'),
('ASCA_TAP_DS', 'Dr. D. SHARMILA', 'ASCA_TAP_DS', NULL, NULL, 'Faculty', NULL, 'MCA., M.Phil., Ph.D', NULL, '2026-04-07 13:27:41'),
('ASCA_TAP_PV', 'Mrs. P. VASANTHI', 'ASCA_TAP_PV', NULL, NULL, 'Faculty', NULL, 'M.Sc., M.Phil., SET', NULL, '2026-04-07 13:27:41'),
('ASCA_TAP_TJBJ', 'Dr. T. J. BENEDICT JOSE', 'ASCA_TAP_TJBJ', NULL, NULL, 'Faculty', NULL, 'M.Sc., M.Phil., Ph.D', NULL, '2026-04-07 13:27:41'),
('ASCA_16_1101', 'ABISHA N', '20163071401101', '2016-2019', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_16_1102', 'ABISHA Y', '20163071401102', '2016-2019', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_16_1103', 'ANITHA R', '20163071401103', '2016-2019', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_16_1104', 'ARAVIND RAJA R', '20163071401104', '2016-2019', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_16_1106', 'ASHA T', '20163071401106', '2016-2019', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_16_1107', 'ASHLIN JENISHA A L', '20163071401107', '2016-2019', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_16_1108', 'BANUMATHI S', '20163071401108', '2016-2019', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_16_1109', 'CROSLIN HENREETA F', '20163071401109', '2016-2019', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_16_1110', 'INDHU S P', '20163071401110', '2016-2019', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_16_1111', 'JEBANISHA S', '20163071401111', '2016-2019', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_16_1112', 'JEEVA R', '20163071401112', '2016-2019', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_16_1113', 'KALALEKSHMI R', '20163071401113', '2016-2019', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_16_1115', 'MISMA BLESSY S', '20163071401115', '2016-2019', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_16_1116', 'MOHAMED RAZOOL RIYAZ S', '20163071401116', '2016-2019', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_16_1117', 'MUTHU KUMARI P', '20163071401117', '2016-2019', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_16_1119', 'PAVITHRA A', '20163071401119', '2016-2019', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_16_1120', 'PRASANTH M', '20163071401120', '2016-2019', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_16_1123', 'SAHAYA VIN MATHI A', '20163071401123', '2016-2019', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_16_1124', 'SAKTHI S', '20163071401124', '2016-2019', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_16_1125', 'SANTHOSE M', '20163071401125', '2016-2019', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_16_1126', 'SASIKALA A', '20163071401126', '2016-2019', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_16_1127', 'SATHISH KUMAR M', '20163071401127', '2016-2019', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_16_1128', 'SELVA SUGI V', '20163071401128', '2016-2019', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_16_1129', 'SHALINI R', '20163071401129', '2016-2019', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_16_1130', 'Sivapreethi K', '20163071401130', '2016-2019', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_16_1131', 'Sri Sony M', '20163071401131', '2016-2019', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_16_1132', 'Suba J', '20163071401132', '2016-2019', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_16_1133', 'Suba Shri A', '20163071401133', '2016-2019', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_16_1134', 'Subash K', '20163071401134', '2016-2019', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_16_1135', 'Subha A', '20163071401135', '2016-2019', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_16_1136', 'Sumitha M', '20163071401136', '2016-2019', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_16_1137', 'Surya Prabha P', '20163071401137', '2016-2019', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_16_1138', 'Thangarathi C', '20163071401138', '2016-2019', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_17_1101', 'Agnes Princy S', '20173071401101', '2017-2020', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_17_1102', 'Ahalya K', '20173071401102', '2017-2020', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_17_1103', 'Akash S', '20173071401103', '2017-2020', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_17_1104', 'Ananthi A', '20173071401104', '2017-2020', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_17_1106', 'Anusha L', '20173071401106', '2017-2020', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_17_1107', 'Aravinth J', '20173071401107', '2017-2020', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_17_1108', 'Arthi V S', '20173071401108', '2017-2020', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_17_1109', 'Aslin A', '20173071401109', '2017-2020', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_17_1110', 'Barath S', '20173071401110', '2017-2020', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_17_1111', 'Dhivya M', '20173071401111', '2017-2020', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_17_1112', 'Jeyanthi M', '20173071401112', '2017-2020', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_17_1113', 'Mani Mehalai A', '20173071401113', '2017-2020', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_17_1115', 'Mansheka M', '20173071401115', '2017-2020', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_17_1116', 'Mathan Kumar E', '20173071401116', '2017-2020', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_17_1117', 'Mathana Kumari N', '20173071401117', '2017-2020', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_17_1118', 'Meena B', '20173071401118', '2017-2020', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_17_1119', 'Menaka K', '20173071401119', '2017-2020', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_17_1120', 'Nandthakumar G', '20173071401120', '2017-2020', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_17_1121', 'Pavithra G', '20173071401121', '2017-2020', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_17_1122', 'Pratheeba R', '20173071401122', '2017-2020', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_17_1124', 'Ragul G', '20173071401124', '2017-2020', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_17_1125', 'Rajeshwari P', '20173071401125', '2017-2020', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_17_1126', 'Raman N', '20173071401126', '2017-2020', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_17_1127', 'Rohini P', '20173071401127', '2017-2020', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_17_1128', 'Sheik Shahul Hameed J', '20173071401128', '2017-2020', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_17_1129', 'Shiny T', '20173071401129', '2017-2020', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_17_1130', 'Sinthiya C', '20173071401130', '2017-2020', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_17_1131', 'Siva Balan L', '20173071401131', '2017-2020', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_17_1132', 'Suganya S', '20173071401132', '2017-2020', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_17_1134', 'Sukanya S', '20173071401134', '2017-2020', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_17_1135', 'Tamilarasan M A', '20173071401135', '2017-2020', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_17_1136', 'Thanusri D', '20173071401136', '2017-2020', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_17_1137', 'Valan Dino T', '20173071401137', '2017-2020', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_17_1138', 'Vincy Vimala G', '20173071401138', '2017-2020', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_18_1101', 'Aathiappan P', '20183071401101', '2018-2021', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_18_1102', 'Ajitha T', '20183071401102', '2018-2021', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_18_1103', 'Akila S', '20183071401103', '2018-2021', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_18_1105', 'Anu Prathicksha K J', '20183071401105', '2018-2021', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_18_1106', 'Arul Shyny S', '20183071401106', '2018-2021', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_18_1108', 'Babitha S', '20183071401108', '2018-2021', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_18_1109', 'Backiya Vanaja M', '20183071401109', '2018-2021', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_18_1110', 'Darsan K', '20183071401110', '2018-2021', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_18_1111', 'Kanista Kingslin J', '20183071401111', '2018-2021', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_18_1112', 'Kavuci C V', '20183071401112', '2018-2021', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_18_1113', 'Keerthika G', '20183071401113', '2018-2021', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_18_1114', 'Kiruthika L', '20183071401114', '2018-2021', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_18_1115', 'Mangalarathinam M', '20183071401115', '2018-2021', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_18_1116', 'Mohammed Sameer P', '20183071401116', '2018-2021', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_18_1117', 'Muthumari I', '20183071401117', '2018-2021', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_18_1118', 'Pavithra M', '20183071401118', '2018-2021', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_18_1120', 'Rebinsiya Princes D', '20183071401120', '2018-2021', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_18_1121', 'Rukumani S R', '20183071401121', '2018-2021', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_18_1122', 'Sabari S', '20183071401122', '2018-2021', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_18_1123', 'Sahaya Sowmiya J', '20183071401123', '2018-2021', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_18_1124', 'Santhiya K', '20183071401124', '2018-2021', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_18_1125', 'Siva Sankari M', '20183071401125', '2018-2021', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_18_1126', 'Sneha G', '20183071401126', '2018-2021', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_18_1127', 'Sudar Balji M', '20183071401127', '2018-2021', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_18_1129', 'Thameeshkumar K S', '20183071401129', '2018-2021', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_19_1101', 'Aathithan N', '20193071401101', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_19_1102', 'Abisha J', '20193071401102', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_19_1103', 'Abisha S', '20193071401103', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_19_1104', 'Ajithk Kumar G', '20193071401104', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_19_1105', 'Ajitha S', '20193071401105', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_19_1106', 'Ananthi G', '20193071401106', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_19_1107', 'Angaraj Makesh M', '20193071401107', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_19_1108', 'Anju V', '20193071401108', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_19_1109', 'Antony Jini Rose R', '20193071401109', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_19_1110', 'Austin Abish A', '20193071401110', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_19_1111', 'Babitha P', '20193071401111', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_19_1112', 'Buvaneshwari M', '20193071401112', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_19_1113', 'Deepika T', '20193071401113', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_19_1114', 'Devi K', '20193071401114', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_19_1115', 'Iswarya T', '20193071401115', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_19_1116', 'Jayanthi C', '20193071401116', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_19_1117', 'Jeyanthi L', '20193071401117', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_19_1118', 'Keerthana G', '20193071401118', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_19_1119', 'Kowsalya T', '20193071401119', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_19_1120', 'Lenish A', '20193071401120', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_19_1121', 'Malathi G', '20193071401121', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_19_1122', 'Mari Selvam P', '20193071401122', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_19_1123', 'Murali Dharan G', '20193071401123', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_19_1124', 'Mutharasu NK', '20193071401124', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_19_1125', 'Muthukumar J', '20193071401125', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_19_1126', 'Navin V', '20193071401126', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_19_1127', 'Parthlin M', '20193071401127', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_19_1128', 'Prasaanth S', '20193071401128', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_19_1129', 'Renuga Devi R', '20193071401129', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_19_1130', 'Sahaya Anto Jenisha S', '20193071401130', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_19_1131', 'Sehwag Singh J', '20193071401131', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_19_1132', 'Selva Nayagam M', '20193071401132', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_19_1133', 'Shajith Natheem M', '20193071401133', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_19_1134', 'Srimathi M', '20193071401134', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_19_1135', 'Subha Sree M', '20193071401135', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_19_1136', 'Sumathi L', '20193071401136', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_19_1137', 'Sumithra R', '20193071401137', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_19_1138', 'Surya M', '20193071401138', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_19_1139', 'Thanusha M', '20193071401139', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_19_1140', 'Varsha M', '20193071401140', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_19_1141', 'Vel Shree MP', '20193071401141', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_19_1142', 'Velammal M', '20193071401142', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_19_1143', 'Vignesh K', '20193071401143', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_19_1144', 'Vinith T', '20193071401144', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_20_1101', 'Abisha A', '20203071401101', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_20_1102', 'Abisha Kumari T', '20203071401102', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_20_1103', 'Ajitha N', '20203071401103', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_20_1104', 'Ananciya P', '20203071401104', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_20_1105', 'Anitha G', '20203071401105', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_20_1106', 'Archana R', '20203071401106', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_20_1107', 'Arthi R', '20203071401107', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_20_1108', 'Bagavathi Devi K', '20203071401108', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_20_1109', 'Bhanu Ushma M', '20203071401109', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_20_1110', 'Brintha T', '20203071401110', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_20_1111', 'Deepak G M', '20203071401111', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_20_1112', 'Dhanusha S', '20203071401112', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_20_1113', 'Dhinakaran R', '20203071401113', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_20_1114', 'Eswari S', '20203071401114', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_20_1115', 'Gajendran R', '20203071401115', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_20_1116', 'Jai Saran S', '20203071401116', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_20_1117', 'Jenova Rebolin J', '20203071401117', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_20_1118', 'Mahendran M', '20203071401118', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_20_1119', 'Mathan E', '20203071401119', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_20_1120', 'Mukesh S', '20203071401120', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_20_1121', 'Muthuganesh R', '20203071401121', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_20_1122', 'Muthuselvan K', '20203071401122', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_20_1123', 'Nagapriya H', '20203071401123', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_20_1124', 'Nandhakumar P', '20203071401124', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_20_1125', 'Pradeepa S', '20203071401125', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_20_1126', 'Prathesh Kumar A', '20203071401126', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_20_1127', 'Priya K', '20203071401127', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_20_1128', 'Queenjinny M', '20203071401128', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_20_1129', 'Ramkumar T', '20203071401129', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_20_1130', 'Rathini R', '20203071401130', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_20_1131', 'Sabarish N', '20203071401131', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_20_1132', 'Santhiya C', '20203071401132', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_20_1133', 'Serlin Raja D', '20203071401133', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_20_1134', 'Siva Priya M', '20203071401134', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_20_1135', 'Sneha T', '20203071401135', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_20_1136', 'Subash K', '20203071401136', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_20_1137', 'Subitha S', '20203071401137', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_20_1138', 'Sudharsan M', '20203071401138', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_20_1139', 'Sujithra M', '20203071401139', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_20_1140', 'Sumathi M', '20203071401140', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_20_1141', 'Thanusha S', '20203071401141', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_20_1142', 'Uthayan S', '20203071401142', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_20_1143', 'Venkatesh T', '20203071401143', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_20_1144', 'Vinisha I', '20203071401144', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_21_1101', 'Abisha R', '20213071401101', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_21_1102', 'Ajith E', '20213071401102', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_21_1103', 'Akash K', '20213071401103', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_21_1104', 'Benisha Mary J', '20213071401104', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_21_1105', 'Buvaneshwari C R', '20213071401105', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_21_1106', 'Buvana T', '20213071401106', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_21_1107', 'Chivaraam A', '20213071401107', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_21_1108', 'Dhivyalekshmi S', '20213071401108', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_21_1109', 'Gangadevi K', '20213071401109', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_21_1110', 'Gayathri S', '20213071401110', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_21_1111', 'Jeya Vincent V', '20213071401111', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_21_1112', 'Kalaivanee S', '20213071401112', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_21_1113', 'Karthika R', '20213071401113', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_21_1114', 'Lakshman Sarath A', '20213071401114', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_21_1115', 'Mahalakshmi B', '20213071401115', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_21_1116', 'Manikandan P', '20213071401116', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_21_1117', 'Manikandan S', '20213071401117', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_21_1118', 'Manosha M', '20213071401118', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_21_1119', 'Mariya Thirisha M', '20213071401119', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_21_1120', 'Mohana Priya J', '20213071401120', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_21_1121', 'Priyadharshini N', '20213071401121', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_21_1122', 'Priyadharshini T', '20213071401122', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_21_1123', 'Rajasekar R', '20213071401123', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_21_1124', 'Rajasha B', '20213071401124', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_21_1125', 'Rama Santhiya B', '20213071401125', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_21_1126', 'Ramprasath P P', '20213071401126', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_21_1127', 'Reena D', '20213071401127', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_21_1128', 'Renjith M', '20213071401128', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_21_1129', 'Rhithiska A', '20213071401129', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_21_1130', 'Sabarish G', '20213071401130', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_21_1131', 'Sakthi M', '20213071401131', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_21_1132', 'Saraswathy N', '20213071401132', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_21_1133', 'Savithra V', '20213071401133', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_21_1134', 'Sneha M', '20213071401134', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_21_1135', 'Subbulekshmi P', '20213071401135', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_21_1136', 'Sudalaipazham M', '20213071401136', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_21_1137', 'Suresh M', '20213071401137', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_21_1138', 'Suruthi J', '20213071401138', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_21_1139', 'Surya S', '20213071401139', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_21_1140', 'Thanalakshmi M', '20213071401140', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_21_1141', 'Thillai M', '20213071401141', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_21_1142', 'Vanisha S', '20213071401142', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_21_1143', 'Vignesh T', '20213071401143', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_22_1101', 'Abhiramshan P', '20223071401101', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_22_1102', 'Abinaya S', '20223071401102', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_22_1103', 'Abinaya T', '20223071401103', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_22_1104', 'Abisha M', '20223071401104', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_22_1105', 'Abitha Kumari K', '20223071401105', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_22_1106', 'Agalya A', '20223071401106', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_22_1107', 'Albi Susan A', '20223071401107', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_22_1108', 'Anna Nathiya A', '20223071401108', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_22_1109', 'Antony H', '20223071401109', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_22_1110', 'Anushiya R', '20223071401110', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_22_1111', 'Arun N', '20223071401111', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_22_1112', 'Asmin Gnana Bavya C', '20223071401112', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_22_1113', 'Bala Murugan V', '20223071401113', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_22_1114', 'Binusha B', '20223071401114', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_22_1115', 'Buvaneshwari S L', '20223071401115', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_22_1116', 'Elakkiya Subbu S', '20223071401116', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_22_1117', 'Esha B S', '20223071401117', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_22_1118', 'Jane Franga S', '20223071401118', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_22_1119', 'Jeneesha J', '20223071401119', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_22_1120', 'Kalaiyarasan M', '20223071401120', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_22_1121', 'Kerson Y', '20223071401121', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_22_1122', 'Manisha M', '20223071401122', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_22_1123', 'Naveenkumar S', '20223071401123', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_22_1124', 'Pon Abhirami G K', '20223071401124', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_22_1125', 'Pooja K', '20223071401125', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_22_1126', 'Rajesh Kumar X', '20223071401126', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_22_1127', 'Ram Prasath K', '20223071401127', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_22_1128', 'Ratheesh R S', '20223071401128', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_22_1129', 'Roshan P', '20223071401129', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_22_1130', 'Sahaya Smilin Bella S', '20223071401130', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_22_1131', 'Sahaya Vinesh S', '20223071401131', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_22_1132', 'Santhana Theerthika A', '20223071401132', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_22_1133', 'Santhiya A', '20223071401133', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_22_1134', 'Santhiya V', '20223071401134', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_22_1135', 'Saranya S', '20223071401135', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_22_1136', 'Sathish R', '20223071401136', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_22_1137', 'Sham Willkinsingh K', '20223071401137', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_22_1138', 'Sivaranjani V', '20223071401138', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_22_1139', 'Stephen A', '20223071401139', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_22_1140', 'Suha A', '20223071401140', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_22_1141', 'Sumithra M', '20223071401141', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_22_1142', 'Thanusiya T', '20223071401142', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_22_1143', 'Vidya R', '20223071401143', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_22_1144', 'Vimal Kumar M', '20223071401144', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_23_1003', 'Abishek K', '23083070500111003', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_23_1005', 'Ajay M', '23083070500111005', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_23_1011', 'Arun Nathan A J', '23083070500111011', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_23_1014', 'Cherman M', '23083070500111014', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_23_1015', 'Dhamotharan S', '23083070500111015', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_23_1017', 'Ganesh M', '23083070500111017', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_23_1021', 'Muthu Kumaran S', '23083070500111021', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_23_1024', 'Navin K', '23083070500111024', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_23_1030', 'Santhosh Noble S', '23083070500111030', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_23_1032', 'Sathish Narayanan N', '23083070500111032', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_23_1035', 'Simiyon B', '23083070500111035', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_23_1036', 'Siva Ahilan M', '23083070500111036', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_23_1038', 'Siva Murugan S', '23083070500111038', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_23_1043', 'Surendar E', '23083070500111043', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_23_1047', 'Venkatesh Kumar M', '23083070500111047', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_23_2001', 'Abinaya G', '23083070500112001', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_23_2002', 'Abisha K', '23083070500112002', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_23_2004', 'Afrin Neetu M', '23083070500112004', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_23_2006', 'Akshaya I', '23083070500112006', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_23_2007', 'Amala Mirsha G', '23083070500112007', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_23_2008', 'Ananthi L', '23083070500112008', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_23_2009', 'Anishka R', '23083070500112009', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_23_2010', 'Anushiya K', '23083070500112010', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_23_2012', 'Bala Resha J', '23083070500112012', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_23_2013', 'Boomika K', '23083070500112013', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_23_2016', 'Divya R', '23083070500112016', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_23_2018', 'Kavitha B', '23083070500112018', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_23_2019', 'Keerthika S', '23083070500112019', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_23_2022', 'Muthu Priya A', '23083070500112022', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_23_2023', 'Nagalakshmi I', '23083070500112023', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_23_2025', 'Parani Shree R', '23083070500112025', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_23_2026', 'Prithiyangaa S A', '23083070500112026', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_23_2027', 'Priyadharshini S', '23083070500112027', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_23_2028', 'Rajalakshmi V', '23083070500112028', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_23_2033', 'Sheeba V', '23083070500112033', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_23_2034', 'Shemin Eisheeba S', '23083070500112034', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_23_2037', 'Siva Santhiya C', '23083070500112037', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_23_2039', 'Soundharya N', '23083070500112039', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_23_2040', 'Sreejah V', '23083070500112040', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_23_2041', 'Stella Balan', '23083070500112041', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_23_2042', 'Subaharisha A', '23083070500112042', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_23_2044', 'Thasnee L', '23083070500112044', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_23_2045', 'Thillaimuthu M', '23083070500112045', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_23_2046', 'Usha S', '23083070500112046', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_24_1102', 'Abinesh J P', '24083070500111102', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_24_1103', 'Aloysius Jackson R F', '24083070500111103', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_24_1109', 'Dhivakaran K', '24083070500111109', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_24_1110', 'Ebidev A K', '24083070500111110', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_24_1111', 'Hemanth Babu R', '24083070500111111', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_24_1116', 'Lingesh R', '24083070500111116', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_24_1117', 'Manikandan M', '24083070500111117', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_24_1119', 'Muthu Sudhan C', '24083070500111119', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_24_1126', 'Roshan Prakash R K N', '24083070500111126', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_24_1127', 'Ruban M', '24083070500111127', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_24_1129', 'Sam Joshua Jude R H', '24083070500111129', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_24_1134', 'Shajin K', '24083070500111134', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_24_1139', 'Sugesh P', '24083070500111139', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_24_1140', 'Surya M', '24083070500111140', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_24_1141', 'Tamilazhakan G', '24083070500111141', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_24_2101', 'Aarthi G', '24083070500112101', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_24_2104', 'Ananthi T', '24083070500112104', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_24_2105', 'Arthi T', '24083070500112105', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_24_2106', 'Ashika M', '24083070500112106', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_24_2107', 'Asvitha C', '24083070500112107', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_24_2108', 'Baby P', '24083070500112108', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_24_2112', 'Jeysha R', '24083070500112112', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_24_2113', 'Kamali G', '24083070500112113', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_24_2114', 'Kaviyadharshini C', '24083070500112114', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_24_2115', 'Khohila S J', '24083070500112115', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_24_2118', 'Mary Anisha B', '24083070500112118', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_24_2120', 'Muvisha T', '24083070500112120', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_24_2121', 'Nimitha T S', '24083070500112121', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_24_2122', 'Petchiammal P', '24083070500112122', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_24_2123', 'Preethika M', '24083070500112123', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_24_2124', 'Rexy C', '24083070500112124', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_24_2125', 'Rishoba S', '24083070500112125', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_24_2128', 'Sabitha K', '24083070500112128', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_24_2130', 'Santhoshi S', '24083070500112130', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_24_2131', 'Saranya Devi C', '24083070500112131', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_24_2132', 'Sathya Priya K', '24083070500112132', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_24_2133', 'Shaji C', '24083070500112133', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_24_2135', 'Shamini P', '24083070500112135', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_24_2136', 'Sheshika A B', '24083070500112136', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_24_2137', 'Sreya B K', '24083070500112137', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_24_2138', 'Suba A', '24083070500112138', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_24_2142', 'Vaishnavi C', '24083070500112142', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_24_2143', 'Vidhya S R', '24083070500112143', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASCA_49_1049', 'ram kumar', '23083070500111049', '2023-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41');

-- --------------------------------------------------------

--
-- Table structure for table `placements`
--

CREATE TABLE IF NOT EXISTS `placements` (
  `placement_id` int(11) NOT NULL AUTO_INCREMENT,
  `asso_id` varchar(50) DEFAULT NULL,
  `company_name` varchar(150) DEFAULT NULL,
  `role` varchar(150) DEFAULT NULL,
  `location` varchar(150) DEFAULT NULL,
  `academic_year` varchar(20) DEFAULT NULL,
  `is_featured` tinyint(1) DEFAULT 1
  , PRIMARY KEY (`placement_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE IF NOT EXISTS `testimonials` (
  `testimonial_id` int(11) NOT NULL AUTO_INCREMENT,
  `asso_id` varchar(50) DEFAULT NULL,
  `quote` text NOT NULL,
  `is_featured` tinyint(1) DEFAULT 1
  , PRIMARY KEY (`testimonial_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE IF NOT EXISTS `users` (
  `user_id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `role` enum('admin','staff') DEFAULT 'staff',
  `created_at` timestamp NULL DEFAULT current_timestamp()
  , PRIMARY KEY (`user_id`), UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT IGNORE INTO `users` (`user_id`, `username`, `password`, `email`, `role`, `created_at`) VALUES
(1, 'astraadmin', '$2y$10$tH5RmmbVdiSGvAsCEAgzrOFE9DpXRSTMy6eCxIitmW3MyQOkt3S1S', 'admin@example.com', 'admin', '2026-04-01 03:43:45');

-- ============================================================================
-- ASCA — Association of Computer Application
-- COMPLETE DATABASE MIGRATION, ID RENAME (ASTRA_ -> ASCA_), & FULL DATA SEED
-- Target DB: u671259361_Astra2k26 (Hostinger MySQL / MariaDB)
-- Safe to run in phpMyAdmin (Import / SQL tab)
-- ============================================================================

SET NAMES utf8mb4;
SET time_zone = '+00:00';
SET FOREIGN_KEY_CHECKS = 0;

-- ============================================================================
-- PART 1: CREATE / ENHANCE ALL TABLES
-- ============================================================================

-- 1A. Dynamic Brand Logos Table (Main Logo + v1 / v2 / v3 managed in CRM)
CREATE TABLE IF NOT EXISTS `brand_logos` (
  `logo_id` int(11) NOT NULL AUTO_INCREMENT,
  `version_label` varchar(30) NOT NULL,
  `title` varchar(120) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `logo_url` varchar(500) NOT NULL,
  `is_main` tinyint(1) NOT NULL DEFAULT 0,
  `display_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`logo_id`),
  UNIQUE KEY `uniq_version_label` (`version_label`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 1B. Add Student & Staff App Login Columns to `master` (No open signup!)
-- Run safely (skip if column already exists in MariaDB 10.2+)
ALTER TABLE `master`
  ADD COLUMN IF NOT EXISTS `password_hash` varchar(255) DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `is_login_enabled` tinyint(1) NOT NULL DEFAULT 0,
  ADD COLUMN IF NOT EXISTS `last_login_at` timestamp NULL DEFAULT NULL;

-- 1C. Enhance existing tables safely (if not already run)
ALTER TABLE `committees`
  ADD COLUMN IF NOT EXISTS `description` text DEFAULT NULL;

ALTER TABLE `committee_members`
  ADD COLUMN IF NOT EXISTS `role` varchar(100) DEFAULT 'Member',
  ADD COLUMN IF NOT EXISTS `year_of_study` varchar(30) DEFAULT NULL;

ALTER TABLE `activities`
  ADD COLUMN IF NOT EXISTS `chief_guest_name` varchar(255) DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `report_content` longtext DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `event_schedule` longtext DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `event_highlights` longtext DEFAULT NULL;

ALTER TABLE `awards`
  ADD COLUMN IF NOT EXISTS `event_date_label` varchar(100) DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `batch` varchar(100) DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `role_label` varchar(120) DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `category` varchar(80) DEFAULT 'Achievement';

ALTER TABLE `placements`
  ADD COLUMN IF NOT EXISTS `company_logo_url` varchar(255) DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `package_info` varchar(80) DEFAULT NULL;

ALTER TABLE `chief_guests`
  ADD COLUMN IF NOT EXISTS `about` text DEFAULT NULL;

ALTER TABLE `testimonials`
  ADD COLUMN IF NOT EXISTS `company_name` varchar(150) DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `company_logo_url` varchar(255) DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `role` varchar(150) DEFAULT NULL;

ALTER TABLE `contact_submissions`
  ADD COLUMN IF NOT EXISTS `status` enum('new','read','replied') NOT NULL DEFAULT 'new';

ALTER TABLE `intro_media_slider`
  ADD COLUMN IF NOT EXISTS `subtitle` varchar(255) DEFAULT NULL;

CREATE TABLE IF NOT EXISTS `partners` (
  `partner_id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `logo_url` varchar(255) DEFAULT NULL,
  `website_url` varchar(255) DEFAULT NULL,
  `type` enum('academic','industry','sponsor') NOT NULL DEFAULT 'academic',
  `display_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`partner_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `question_papers` (
  `paper_id` int(11) NOT NULL AUTO_INCREMENT,
  `graduation` enum('UG','PG') NOT NULL DEFAULT 'UG',
  `course` varchar(150) NOT NULL,
  `semester` varchar(30) NOT NULL,
  `year` int(11) NOT NULL,
  `subject_code` varchar(50) NOT NULL,
  `paper_type` varchar(80) NOT NULL DEFAULT 'Core',
  `subject_name` varchar(255) NOT NULL,
  `file_link` varchar(500) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`paper_id`),
  UNIQUE KEY `uniq_paper` (`graduation`, `course`, `semester`, `year`, `subject_code`),
  KEY `idx_qp_lookup` (`graduation`, `course`, `semester`, `year`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `social_links` (
  `social_id` int(11) NOT NULL AUTO_INCREMENT,
  `platform` varchar(80) NOT NULL,
  `handle` varchar(120) DEFAULT NULL,
  `url` varchar(500) NOT NULL,
  `icon_key` varchar(50) NOT NULL DEFAULT 'globe',
  `action_label` varchar(40) NOT NULL DEFAULT 'Open',
  `display_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`social_id`),
  UNIQUE KEY `uniq_platform` (`platform`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `app_settings` (
  `setting_key` varchar(80) NOT NULL,
  `setting_value` longtext DEFAULT NULL,
  `setting_group` varchar(50) NOT NULL DEFAULT 'general',
  `label` varchar(120) DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- PART 2: RENAME ALL MEMBER IDs FROM ASTRA_ -> ASCA_ (ACROSS ALL TABLES!)
-- ============================================================================
UPDATE `committee_members`    SET `asso_id` = CONCAT('ASCA_', SUBSTRING(`asso_id`, 7)) WHERE `asso_id` LIKE 'ASTRA\_%';
UPDATE `association_mentors`  SET `asso_id` = CONCAT('ASCA_', SUBSTRING(`asso_id`, 7)) WHERE `asso_id` LIKE 'ASTRA\_%';
UPDATE `placements`           SET `asso_id` = CONCAT('ASCA_', SUBSTRING(`asso_id`, 7)) WHERE `asso_id` LIKE 'ASTRA\_%';
UPDATE `testimonials`         SET `asso_id` = CONCAT('ASCA_', SUBSTRING(`asso_id`, 7)) WHERE `asso_id` LIKE 'ASTRA\_%';
UPDATE `master`               SET `asso_id` = CONCAT('ASCA_', SUBSTRING(`asso_id`, 7)) WHERE `asso_id` LIKE 'ASTRA\_%';

-- ============================================================================
-- PART 3: REBRAND APP SETTINGS TO "ASCA — Association of Computer Application"
-- ============================================================================
INSERT INTO `app_settings` (`setting_key`, `setting_value`, `setting_group`, `label`) VALUES
('app_title', 'ASCA', 'general', 'App Short Title'),
('app_full_name', 'ASCA — Association of Computer Application', 'general', 'Full Association Name'),
('app_tagline', 'Association of Computer Application', 'general', 'App Tagline'),
('department_name', 'Department of Computer Applications (BCA)', 'general', 'Department Name'),
('main_logo_url', 'assets/ASCA_logo.png', 'branding', 'Main Association Logo'),
('college_name', 'Government Arts and Science College, Palkulam', 'contact', 'College Name'),
('college_address', 'Government Arts and Science College, Palkulam, Agastheeswaram Taluk, Variyoor Post, Kanyakumari District - 629401.', 'contact', 'College Address'),
('college_landmark', 'Near Vattakottai, Tamil Nadu, India', 'contact', 'Landmark'),
('college_phone', '04652-263507', 'contact', 'Phone Number'),
('college_email', 'gasckk01@gmail.com', 'contact', 'Official Email'),
('college_map_url', 'https://maps.app.goo.gl/8k5ou56MRVynp4WHA?g_st=aw', 'contact', 'Google Maps URL'),
('website_url', 'https://asca.gasckk.org.in/', 'links', 'Association Website URL'),
('library_url', 'https://gasckk.org.in/', 'links', 'College / Library URL'),
('history_title', 'A Legacy of Excellence', 'about', 'Our History Title'),
('history_body', 'Established with a commitment to academic distinction, the Department of Computer Applications and ASCA have a rich history of fostering innovation, nurturing technical talent, and shaping IT leaders for decades.', 'about', 'Our History Content'),
('vision_title', 'Customizing Futures', 'about', 'Our Vision Title'),
('vision_body', 'Our vision is to be a transformative force in computer application education, empowering BCA students with cutting-edge skills, a global perspective, and a passion for lifelong learning.', 'about', 'Our Vision Content'),
('mission_title', 'A Mission of Empowerment', 'about', 'Our Mission Title'),
('mission_body', 'We are on a mission to deliver a holistic educational experience combining rigorous academics with ethical principles, preparing students to contribute meaningfully to society and excel in the tech industry.', 'about', 'Our Mission Content'),
('about_astra_p1', 'ASCA (Association of Computer Application) is an integral part of the BCA Department, Government Arts and Science College, Palkulam, committed to promoting academic and administrative excellence among students. The association serves as a platform for students to enhance their skills, explore opportunities, and participate in technical and professional activities.', 'about', 'About ASCA Paragraph 1'),
('about_astra_p2', 'At ASCA, we follow a structured 3-Tier System ensuring smooth execution of events. Senior students take on leadership roles as Event Organizers, guided by the Organizing Secretary and supported by the Organizing Committee Members and esteemed faculty of the department.', 'about', 'About ASCA Paragraph 2'),
('privacy_policy_updated', '2026-12-25', 'legal', 'Privacy Policy Last Updated'),
('privacy_contact_note', 'If you do not have login credentials or need account updates, please contact the Student Secretary or Web Team members.', 'legal', 'Login Support Note')
ON DUPLICATE KEY UPDATE `setting_value` = VALUES(`setting_value`), `label` = VALUES(`label`);

-- ============================================================================
-- PART 4: SEED BRAND LOGOS (Main Logo + v1 / v2 / v3)
-- Note: Upload files into Hostinger public_html/uploads/logos/ or assets/
-- ============================================================================
INSERT INTO `brand_logos` (`version_label`, `title`, `description`, `logo_url`, `is_main`, `display_order`, `is_active`) VALUES
('Main', 'ASCA Official Main Logo', 'Primary official logo displayed across App, Splash Screen, and CRM Portal', 'assets/ASCA_logo.png', 1, 1, 1),
('v1',   'ASCA Emblem v1', 'First edition department association emblem', 'uploads/logos/asca_v1.png', 0, 2, 1),
('v2',   'GASCCAKK Emblem v2', 'Second edition college computer applications emblem', 'uploads/logos/gasccakk_v2.png', 0, 3, 1),
('v3',   'ASCA Modern Emblem v3', 'Latest 2026 redesigned ASCA official identity logo', 'assets/ASCA_logo.png', 0, 4, 1)
ON DUPLICATE KEY UPDATE `title` = VALUES(`title`), `logo_url` = VALUES(`logo_url`), `is_main` = VALUES(`is_main`);

-- ============================================================================
-- PART 5: UPDATE FACULTY MENTOR PHOTOS & NAMES
-- ============================================================================
UPDATE `master` SET `img_url` = 'uploads/mentors/pradeesh.png', `designation` = 'HOD & Assistant Professor' WHERE `asso_id` = 'ASCA_AP_SP';
UPDATE `master` SET `img_url` = 'uploads/mentors/vinurajan.png', `designation` = 'Assistant Professor' WHERE `asso_id` = 'ASCA_AP_IVR';
UPDATE `master` SET `img_url` = 'uploads/mentors/josesir.png', `designation` = 'Assistant Professor (Temp)' WHERE `asso_id` = 'ASCA_TAP_TJBJ';
UPDATE `master` SET `img_url` = 'uploads/mentors/vasanthi.png', `designation` = 'Assistant Professor (Temp)' WHERE `asso_id` = 'ASCA_TAP_PV';
UPDATE `master` SET `img_url` = 'uploads/mentors/meenakshi.png', `designation` = 'Assistant Professor (Temp)' WHERE `asso_id` = 'ASCA_TAP_CM';
UPDATE `master` SET `img_url` = 'uploads/mentors/sharmila.png', `designation` = 'Assistant Professor (Temp)' WHERE `asso_id` = 'ASCA_TAP_DS';

-- ============================================================================
-- PART 6: UPDATE ALL 15 COMMITTEE DESCRIPTIONS
-- ============================================================================
UPDATE `committees` SET `description` = 'The central hub for successful execution of all ASCA events — responsible for overall planning, coordination, and implementation.', `icon_url` = 'uploads/committees/organising.png' WHERE `committee_name` = 'Organizing Committee';
UPDATE `committees` SET `description` = 'Creates a welcoming and inclusive atmosphere for all event attendees, prioritizing guest comfort and satisfaction.', `icon_url` = 'uploads/committees/hospitality.png' WHERE `committee_name` = 'Hospitality Committee';
UPDATE `committees` SET `description` = 'Creates intricate and vibrant traditional South Indian kolam designs enhancing cultural appeal.', `icon_url` = 'uploads/committees/kolam.png' WHERE `committee_name` = 'Kolam Committee';
UPDATE `committees` SET `description` = 'The welcoming face of ASCA — greeting guests, assisting registration, and guiding attendees.', `icon_url` = 'uploads/committees/reception.png' WHERE `committee_name` = 'Reception Committee';
UPDATE `committees` SET `description` = 'Transforms the stage into a captivating backdrop with creative props, banners, and lighting.', `icon_url` = 'uploads/committees/stagedecoration.png' WHERE `committee_name` = 'Stage Decoration Committee';
UPDATE `committees` SET `description` = 'Handles stage layout, seating, equipment placement, and technical coordination for presenters.', `icon_url` = 'uploads/committees/stagearrangement.png' WHERE `committee_name` = 'Stage Arrangement Committee';
UPDATE `committees` SET `description` = 'Plans organized, comfortable, and accessible seating arrangements for guests and students.', `icon_url` = 'uploads/committees/seating.png' WHERE `committee_name` = 'Seating Committee';
UPDATE `committees` SET `description` = 'Manages sound, microphones, projectors, lighting, and visual media throughout events.', `icon_url` = 'uploads/committees/audiovisual.png' WHERE `committee_name` = 'Audio-Visual Committee';
UPDATE `committees` SET `description` = 'Ensures timely service of tea, coffee, and light refreshments for guests, faculty, and students.', `icon_url` = 'uploads/committees/tearefreshment.png' WHERE `committee_name` = 'Tea Refreshment Committee';
UPDATE `committees` SET `description` = 'Plans, coordinates, and serves meals hygienically and courteously during department programs.', `icon_url` = 'uploads/committees/foodserving.png' WHERE `committee_name` = 'Food Serving Committee';
UPDATE `committees` SET `description` = 'Procures required materials, supplies, and event resources cost-effectively and on schedule.', `icon_url` = 'uploads/committees/purchase.png' WHERE `committee_name` = 'Purchase Committee';
UPDATE `committees` SET `description` = 'Oversees budgeting, expense tracking, financial accountability, and transparent reporting.', `icon_url` = 'uploads/committees/finance.png' WHERE `committee_name` = 'Finance Committee';
UPDATE `committees` SET `description` = 'Organizes and coordinates prize distribution ceremonies recognizing toppers and competition winners.', `icon_url` = 'uploads/committees/prizedistribution.png' WHERE `committee_name` = 'Prize Distribution Committee';
UPDATE `committees` SET `description` = 'Coordinates scheduling, competition logistics, and cross-committee communication.', `icon_url` = 'uploads/committees/eventorganisation.png' WHERE `committee_name` = 'Event Organization Committee';
UPDATE `committees` SET `description` = 'Selects and briefs anchors/MCs to ensure a smooth, lively, and engaging program flow.', `icon_url` = 'uploads/committees/masterceremony.png' WHERE `committee_name` = 'Master of Ceremony (MC) Committee';

-- Highlight Office-Bearer roles in committee_members
UPDATE `committee_members` SET `role` = 'Student Secretary' WHERE `asso_id` IN ('ASCA_19_1104','ASCA_20_1126','ASCA_21_1136','ASCA_22_1129') AND `committee_id` = 1;
UPDATE `committee_members` SET `role` = 'Student Joint Secretary' WHERE `asso_id` IN ('ASCA_23_1021','ASCA_24_1119') AND `committee_id` = 1;
UPDATE `committee_members` SET `role` = 'Faculty Mentor' WHERE `asso_id` LIKE 'ASCA_AP_%' OR `asso_id` LIKE 'ASCA_TAP_%';

-- Populate year_of_study based on ASCA batch vs academic_year
UPDATE `committee_members` SET `year_of_study` = 'I Year'
  WHERE `asso_id` LIKE 'ASCA\_%' AND `academic_year` IS NOT NULL
    AND CAST(SUBSTRING(`academic_year`, 1, 4) AS UNSIGNED) - (2000 + CAST(SUBSTRING(`asso_id`, 6, 2) AS UNSIGNED)) = 0;
UPDATE `committee_members` SET `year_of_study` = 'II Year'
  WHERE `asso_id` LIKE 'ASCA\_%' AND `academic_year` IS NOT NULL
    AND CAST(SUBSTRING(`academic_year`, 1, 4) AS UNSIGNED) - (2000 + CAST(SUBSTRING(`asso_id`, 6, 2) AS UNSIGNED)) = 1;
UPDATE `committee_members` SET `year_of_study` = 'III Year'
  WHERE `asso_id` LIKE 'ASCA\_%' AND `academic_year` IS NOT NULL
    AND CAST(SUBSTRING(`academic_year`, 1, 4) AS UNSIGNED) - (2000 + CAST(SUBSTRING(`asso_id`, 6, 2) AS UNSIGNED)) = 2;

-- ============================================================================
-- PART 7: INSERT ALL 4 YEARS OF ACTIVITIES (Full Schedules, Highlights & Reports)
-- ============================================================================
INSERT IGNORE INTO `activities`
  (`activity_id`, `title`, `event_date`, `venue`, `academic_year`, `chief_guest_name`, `description`, `banner_url`, `report_title`, `report_content`, `event_schedule`, `event_highlights`, `has_report`)
VALUES
(1, 'Recent Trends in IT Sector — Orientation 2021-2022', '2022-04-11', 'College Conference Hall', '2021-2022', 'Ms. M. Backia Vanaja',
 'An orientation program on "Recent Trends in the IT Sector" conducted on 11th April 2022 in the College Conference Hall featuring keynote sessions by Allsec Technologies Ltd., Bengaluru.',
 'uploads/activities/orientation1.png', 'Orientation Report 2021-2022',
 'The Department of Computer Applications in association with ASCA organized an orientation program on "Recent Trends in IT Sector" on 11th April 2022 in the College Conference Hall. Ms. M. Backia Vanaja, Customer Executive, Allsec Technologies Ltd., Bengaluru delivered the Chief Guest address. Technical sessions were chaired by Dr. A. Ferdinand Christopher and Dr. D. Sharmila. Prizes were distributed to subject toppers and achievers under the guidance of Dr. T. J. Benedict Jose.',
 '[{"time":"9:30 AM","event":"Lighting of Kuthu Vizhakku","description":""},{"time":"10:00 AM","event":"Welcome Address","description":""},{"time":"10:15 AM","event":"Felicitation","description":""},{"time":"10:30 AM","event":"Presidential Address","description":""},{"time":"11:00 AM","event":"Chief Guest Address","description":"Ms. M. Backia Vanaja"},{"time":"11:45 AM","event":"First Technical Session","description":""},{"time":"1:00 PM","event":"Tea Break","description":""},{"time":"1:30 PM","event":"Second Technical Session","description":""},{"time":"2:30 PM","event":"Prize Distribution","description":""},{"time":"3:00 PM","event":"Vote of Thanks","description":""}]',
 '[{"title":"Technical Session I","description":"Recent industry trends and career readiness in IT."},{"title":"Technical Session II","description":"Emerging software tools and development workflows."},{"title":"Prize Distribution","description":"Honoring academic toppers and extracurricular achievers."}]',
 1),
(2, 'One Day Orientation on Trends in IT Sector — 2022-2023', '2022-11-04', 'College Conference Hall', '2022-2023', 'Mr. G. Ajith Kumar',
 'An orientation program led by alumnus Mr. G. Ajith Kumar (2016–2019), Junior Software Engineer at Palnar Transmedia Ltd., Technopark, Trivandrum.',
 'uploads/activities/orientation2.png', 'Orientation Report 2022-2023',
 'The Department of Computer Applications in association with ASCA organized an orientation program on 4th November 2022 in the College Conference Hall. Mr. G. Ajith Kumar, Junior Software Engineer at Palnar Transmedia Ltd., Technopark, Trivandrum delivered the keynote address. Technical sessions and competitions including Debugging, Quiz, Fun Games, and Word Chain were conducted with prize distribution.',
 '[{"time":"10:30 AM","event":"Inauguration","description":""},{"time":"11:00 AM","event":"Technical Session","description":""},{"time":"12:30 PM","event":"Lunch Break","description":""},{"time":"2:00 PM","event":"Competitions Begin","description":"Debugging, Quiz, Word Chain"},{"time":"4:00 PM","event":"Prize Distribution","description":""},{"time":"4:30 PM","event":"Closing Ceremony","description":""}]',
 '[{"title":"Debugging","description":"Identifying and resolving errors or bugs in source code."},{"title":"Quiz","description":"Contest testing computer science fundamentals."},{"title":"Fun Games","description":"Interactive team building and creativity games."},{"title":"Word Chain","description":"Fast-paced vocabulary challenge."}]',
 1),
(3, 'Recent Trends in IT Sector — Orientation 2023-2024', '2023-09-21', 'College Conference Hall', '2023-2024', 'Mr. S. Mohamed Razool Riyaz',
 'Orientation featuring alumnus Mr. S. Mohamed Razool Riyaz (2016–2019), Junior UI/UX Developer at Palnar Transmedia Pvt. Ltd., Technopark, Trivandrum.',
 'uploads/activities/orientation3.png', 'Orientation Report 2023-2024',
 'Organized on 21st September 2023 in the College Conference Hall under the guidance of Dr. T. J. Benedict Jose, HOD Mr. S. Pradeesh, Co-Convener Dr. I. Vinurajan, and Principal Dr. G. Saroja. Keynote address delivered by Mr. S. Mohamed Razool Riyaz followed by three technical sessions and student competitions.',
 '[{"time":"10:30 AM","event":"Invocation","description":"Tamil Thai Vazhthu"},{"time":"10:40 AM","event":"Welcome Address","description":"Mr. P. Roshan (II BCA)"},{"time":"10:45 AM","event":"Convenor Address","description":"Mr. S. Pradeesh (HOD)"},{"time":"10:55 AM","event":"Presidential Address","description":"Dr. G. Saroja, Principal"},{"time":"11:05 AM","event":"Keynote Address","description":"Mr. S. Mohamed Razool Riyaz"},{"time":"11:20 AM","event":"Technical Session I","description":"Mrs. P. Vasanthi"},{"time":"12:30 PM","event":"Lunch Break","description":""},{"time":"1:30 PM","event":"Technical Session II","description":"Mrs. C. Meenakshi"},{"time":"2:15 PM","event":"Technical Session III","description":"Dr. D. Sharmila"},{"time":"3:00 PM","event":"Prize Distribution","description":""},{"time":"3:15 PM","event":"Vote of Thanks","description":"Mr. S. Muthu Kumaran (I BCA)"}]',
 '[{"title":"Debugging","description":"Live code bug-fixing contest."},{"title":"Quiz","description":"Written technical quiz."},{"title":"Fun Games","description":"Creative team games."},{"title":"Word Chain","description":"Vocabulary & spontaneity challenge."}]',
 1),
(4, 'Recent Trends in IT Sector — Orientation 2024-2025', '2025-02-14', 'College Conference Hall', '2024-2025', 'Ms. S. Pradeepa Seenivasan',
 'Orientation conducted on 14th February 2025 featuring alumna Ms. S. Pradeepa Seenivasan, Geo-Spatial Analyst at Tata Consultancy Services Pvt. Ltd., Kochi.',
 'uploads/activities/orientation4.png', 'Orientation Report 2024-2025',
 'The Department of Computer Applications in association with ASCA organized an orientation program on 14th February 2025 in the College Conference Hall. Ms. S. Pradeepa Seenivasan (TCS Kochi) delivered the keynote address. Technical sessions by Mrs. P. Vasanthi, Mrs. C. Meenakshi, and Dr. D. Sharmila were followed by Debugging, Quiz, Memory Grid, and One-Hand Draw competitions.',
 '[{"time":"10:30 AM","event":"Invocation","description":"Tamil Thai Vazhthu"},{"time":"10:40 AM","event":"Welcome Address","description":"Mr. S. Muthu Kumaran (II BCA)"},{"time":"10:45 AM","event":"Convenor Address","description":"Mr. S. Pradeesh (HOD)"},{"time":"10:55 AM","event":"Presidential Address","description":"Dr. G. Saroja, Principal"},{"time":"11:05 AM","event":"Keynote Address","description":"Ms. S. Pradeepa (TCS Kochi)"},{"time":"11:20 AM","event":"Technical Session I","description":"Mrs. P. Vasanthi"},{"time":"12:30 PM","event":"Lunch Break","description":""},{"time":"1:30 PM","event":"Technical Session II","description":"Mrs. C. Meenakshi"},{"time":"2:15 PM","event":"Technical Session III","description":"Dr. D. Sharmila"},{"time":"3:00 PM","event":"Prize Distribution","description":""},{"time":"3:15 PM","event":"Vote of Thanks","description":"Mr. C. Muthu Sudhan (I BCA)"}]',
 '[{"title":"Debugging","description":"Identify and fix source code bugs."},{"title":"Quiz","description":"CS fundamentals competition."},{"title":"Memory Grid","description":"Pattern and position recall game."},{"title":"One-Hand Draw","description":"Creative team drawing challenge."}]',
 1);

-- ============================================================================
-- PART 8: INSERT CHIEF GUESTS
-- ============================================================================
INSERT IGNORE INTO `chief_guests`
  (`guest_id`, `activity_id`, `name`, `guest_img_url`, `role`, `company`, `company_logo_url`, `location`, `academic_year`, `is_alumni`, `alumni_batch`)
VALUES
(1, 1, 'Ms. M. Backia Vanaja', 'uploads/guests/vanaja1.png', 'Customer Executive', 'Allsec Technologies Ltd.', NULL, 'Bengaluru', '2021-2022', 1, '2018-2021'),
(2, 2, 'Mr. G. Ajith Kumar', 'uploads/guests/ajith1.png', 'Junior Software Engineer', 'Palnar Transmedia Pvt. Ltd.', 'uploads/partners/Palnar-logo.png', 'Technopark, Trivandrum', '2022-2023', 1, '2019-2022'),
(3, 3, 'Mr. S. Mohamed Razool Riyaz', 'uploads/guests/riyaz1.png', 'Junior UI/UX Developer', 'Palnar Transmedia Pvt. Ltd.', 'uploads/partners/Palnar-logo.png', 'Technopark, Trivandrum', '2023-2024', 1, '2016-2019'),
(4, 4, 'Ms. S. Pradeepa Seenivasan', 'uploads/guests/pradeepa1.png', 'Geo-Spatial Analyst', 'Tata Consultancy Services Pvt. Ltd.', 'uploads/partners/TCSlogo.png', 'Kochi', '2024-2025', 1, '2020-2023');

-- ============================================================================
-- PART 9: INSERT AWARDS & ACHIEVEMENTS
-- ============================================================================
INSERT IGNORE INTO `awards`
  (`award_id`, `title`, `achievement_date`, `event_date_label`, `academic_year`, `batch`, `role_label`, `category`, `description`, `award_img_url`)
VALUES
(1, 'Official College Website — Version 1', '2023-04-01', 'April 2023', '2022-2023', '2022-2023 Students', 'Web Launch', 'Innovation', 'Launched the first version of our official college website gasckk.org.in.', 'uploads/awards/weblaunch1.png'),
(2, 'Official College Website — Version 2', '2024-09-01', 'September 2024', '2024-2025', '2022-2025 Batch', 'Web Launch', 'Innovation', 'Launched the upgraded second version of our official college website gasckk.org.in.', 'uploads/awards/weblaunch2.png'),
(3, 'Principal Appreciation Certificate (2023)', '2023-06-01', 'June 2023', '2022-2023', '2020-2023 Batch', 'Web Team', 'Appreciation', 'Appreciation certificates issued to all Third Year BCA Web Team students by our Principal.', 'uploads/awards/webteam1.png'),
(4, 'Principal Appreciation Certificate (2024)', '2024-04-01', 'April 2024', '2023-2024', '2021-2024 Batch', 'Web Team', 'Appreciation', 'Appreciation certificates issued to all Third Year BCA Web Team students by our Principal.', 'uploads/awards/webteam2.png'),
(5, 'Foxconn India Campus Placement', '2024-04-15', 'April 2024', '2023-2024', '2021-2024 Batch', 'Operators', 'Placement', '3 students have been placed in Foxconn India Pvt Ltd.', 'uploads/awards/foxconn.png'),
(6, 'TCS Graduate Trainee Placement', '2023-04-15', 'April 2023', '2022-2023', '2020-2023 Batch', 'Graduate Trainees', 'Placement', '3 students have been placed in Tata Consultancy Services.', 'uploads/awards/tcs.png'),
(7, 'Palnar Transmedia Placement (.NET)', '2022-05-15', 'May 2022', '2021-2022', '2019-2022 Batch', '.NET Developers', 'Placement', '2 students have been placed in Palnar Transmedia Pvt Ltd, Technopark, Trivandrum.', 'uploads/awards/palnar.png'),
(8, 'Palnar Transmedia Placement (UI/UX)', '2022-05-20', 'May 2022', '2021-2022', '2016-2019 Batch', 'UI/UX Developer', 'Placement', '1 student has been placed in Palnar Transmedia Pvt Ltd, Technopark, Trivandrum.', 'uploads/awards/palnar.png'),
(9, 'University Rank Holders', '2024-05-01', 'Academic Honor', '2023-2024', 'BCA Department', 'Rank Holders', 'Academic', '3 students from the BCA Department have obtained University Ranks.', 'uploads/awards/capbooks.png');

-- ============================================================================
-- PART 10: INSERT PLACEMENTS & TESTIMONIALS (Using renamed ASCA_ IDs!)
-- ============================================================================
UPDATE `master` SET `img_url` = 'uploads/testimonials/murali.png' WHERE `asso_id` = 'ASCA_19_1123';
UPDATE `master` SET `img_url` = 'uploads/testimonials/ajithkumar.png' WHERE `asso_id` = 'ASCA_19_1104';
UPDATE `master` SET `img_url` = 'uploads/testimonials/mohammedriyaz.png' WHERE `asso_id` = 'ASCA_16_1116';
UPDATE `master` SET `img_url` = 'uploads/testimonials/pradeepa.png' WHERE `asso_id` = 'ASCA_20_1125';
UPDATE `master` SET `img_url` = 'uploads/testimonials/deepak.png' WHERE `asso_id` = 'ASCA_20_1111';
UPDATE `master` SET `img_url` = 'uploads/testimonials/muthuganesh.png' WHERE `asso_id` = 'ASCA_20_1121';
UPDATE `master` SET `img_url` = 'uploads/testimonials/rajasha.png' WHERE `asso_id` = 'ASCA_21_1124';
UPDATE `master` SET `img_url` = 'uploads/testimonials/manosha.png' WHERE `asso_id` = 'ASCA_21_1118';
UPDATE `master` SET `img_url` = 'uploads/testimonials/vanaja1.png' WHERE `asso_id` = 'ASCA_18_1109';

INSERT IGNORE INTO `placements` (`placement_id`, `asso_id`, `company_name`, `company_logo_url`, `role`, `location`, `academic_year`, `is_featured`) VALUES
(1, 'ASCA_19_1123', 'Iworks by Palnar', 'uploads/partners/Palnar-logo.png', 'Software Developer', 'Technopark, Trivandrum', '2021-2022', 1),
(2, 'ASCA_19_1104', 'Iworks by Palnar', 'uploads/partners/Palnar-logo.png', 'Software Engineer', 'Technopark, Trivandrum', '2021-2022', 1),
(3, 'ASCA_16_1116', 'Iworks by Palnar', 'uploads/partners/Palnar-logo.png', 'UI/UX Developer', 'Technopark, Trivandrum', '2021-2022', 1),
(4, 'ASCA_20_1125', 'Tata Consultancy Services', 'uploads/partners/TCSlogo.png', 'Data Analyst', 'Kochi', '2022-2023', 1),
(5, 'ASCA_20_1121', 'Tata Consultancy Services', 'uploads/partners/TCSlogo.png', 'Data Analyst', 'India', '2022-2023', 1),
(6, 'ASCA_20_1111', 'Tata Consultancy Services', 'uploads/partners/TCSlogo.png', 'Graduate Trainee', 'India', '2022-2023', 1),
(7, 'ASCA_21_1124', 'Foxconn India Pvt Ltd', 'uploads/partners/foxconn.png', 'Operator', 'Chennai', '2023-2024', 1),
(8, 'ASCA_21_1118', 'Foxconn India Pvt Ltd', 'uploads/partners/foxconn.png', 'Operator', 'Chennai', '2023-2024', 1),
(9, 'ASCA_18_1109', 'Allsec Technologies Ltd.', NULL, 'Customer Executive', 'Bengaluru', '2021-2022', 1);

INSERT IGNORE INTO `testimonials` (`testimonial_id`, `asso_id`, `company_name`, `company_logo_url`, `role`, `quote`, `is_featured`) VALUES
(1, 'ASCA_19_1123', 'Iworks by Palnar', 'uploads/partners/Palnar-logo.png', 'Software Developer', 'My experience at Government Arts and Science College was truly rewarding. The supportive faculty and vibrant campus inspired both academic and personal growth. I am grateful for the guidance and opportunities that shaped me into a confident individual.', 1),
(2, 'ASCA_20_1125', 'Tata Consultancy Services', 'uploads/partners/TCSlogo.png', 'Data Analyst', 'The faculties at our college inspired me to go beyond textbooks, enhancing my analytical, communication, and technical skills. Their friendly guidance and motivation helped me aim higher and discover my true potential.', 1),
(3, 'ASCA_21_1124', 'Foxconn India Pvt Ltd', 'uploads/partners/foxconn.png', 'Operator', 'Gained valuable hands-on experience in iPhone assembly and quality control, mastering precision and manufacturing standards. This experience strengthened my technical skills and understanding of hardware systems.', 1),
(4, 'ASCA_16_1116', 'Iworks by Palnar', 'uploads/partners/Palnar-logo.png', 'UI/UX Developer', 'I am proud to be an alumnus of Government Arts and Science College. The guidance from my professors and placement cell led to my placement at Iworks by Palnar.', 1),
(5, 'ASCA_19_1104', 'Iworks by Palnar', 'uploads/partners/Palnar-logo.png', 'Software Engineer', 'My journey at Government Arts and Science College (Batch 2019–2022) was filled with growth, learning, and self-discovery. I am deeply grateful to my mentors for their constant support.', 1),
(6, 'ASCA_20_1121', 'Tata Consultancy Services', 'uploads/partners/TCSlogo.png', 'Data Analyst', 'My time at this college has been truly transformative. The faculty, management, and friends provided constant support, helping me discover my passions and potential.', 1),
(7, 'ASCA_21_1118', 'Foxconn India Pvt Ltd', 'uploads/partners/foxconn.png', 'Operator', 'My journey at Government Arts and Science College was truly transformative. The BCA faculty built both my skills and confidence, leading to a fantastic start to my career.', 1);

-- ============================================================================
-- PART 11: INSERT PARTNERS, ANNOUNCEMENTS, MARQUEE, SLIDER, GALLERY & SOCIAL
-- ============================================================================
INSERT IGNORE INTO `partners` (`partner_id`, `name`, `logo_url`, `website_url`, `type`, `display_order`, `is_active`) VALUES
(1, 'Infosys', 'uploads/partners/Infosys_logo.png', 'https://www.infosys.com', 'industry', 1, 1),
(2, 'Naan Mudhalvan', 'uploads/partners/NMtn_logo.png', 'https://naanmudhalvan.tn.gov.in', 'academic', 2, 1),
(3, 'TN Skills', 'uploads/partners/tnskillslogo.png', 'https://www.tnskill.tn.gov.in', 'academic', 3, 1),
(4, 'Tata Consultancy Services', 'uploads/partners/TCSlogo.png', 'https://www.tcs.com', 'industry', 4, 1),
(5, 'Zoho Corporation', 'uploads/partners/ZOHO_logo.png', 'https://www.zoho.com', 'industry', 5, 1),
(6, 'Oracle Academy', 'uploads/partners/oracle_logo.png', 'https://academy.oracle.com', 'academic', 6, 1),
(7, 'Palnar Transmedia', 'uploads/partners/Palnar-logo.png', 'https://www.palnar.com', 'industry', 7, 1),
(8, 'Foxconn India', 'uploads/partners/foxconn.png', 'https://www.foxconn.com', 'industry', 8, 1);

INSERT IGNORE INTO `marquee_announcements` (`marquee_id`, `text_content`, `display_priority`, `is_active`) VALUES
(1, 'Welcome to ASCA — Association of Computer Application! Stay updated with latest events, placements, and BCA Question Bank.', 1, 1),
(2, 'New BCA Previous Year Question Papers are now available under Your Options -> Question Bank.', 2, 1);

INSERT IGNORE INTO `announcements` (`announcement_id`, `category`, `title`, `description`, `posted_date`, `icon_type`, `is_active`) VALUES
(1, 'Academic', 'BCA Digital Question Bank Now Live', 'All BCA students can now browse and download previous year examination papers semester-wise inside the ASCA Mobile App.', '2026-12-25', 'school', 1),
(2, 'Event', 'ASCA Annual Orientation & Tech Forum', 'Stay tuned for upcoming technical sessions, debugging contests, and alumni keynote talks managed live through the ASCA CRM.', '2026-12-20', 'event', 1),
(3, 'Career', 'Placement Highlights & Alumni Connect', 'Explore our growing list of placed graduates across TCS, Palnar Transmedia, Foxconn, and more.', '2026-12-15', 'work', 1);

INSERT IGNORE INTO `intro_media_slider` (`slider_id`, `media_type`, `media_url`, `thumbnail_url`, `title_caption`, `subtitle`, `display_order`, `is_active`) VALUES
(1, 'video', 'uploads/slider/introvideo.mp4', 'uploads/slider/img1.jpg', 'Welcome to ASCA', 'Department of Computer Applications', 1, 1),
(2, 'image', 'uploads/slider/img1.jpg', NULL, 'Innovation & Excellence', 'Empowering BCA students for tomorrow', 2, 1),
(3, 'image', 'uploads/slider/img2.jpg', NULL, 'ASCA Community', 'Students, Alumni & Faculty Connected', 3, 1);

INSERT IGNORE INTO `gallery` (`media_id`, `media_type`, `file_url`, `thumbnail_url`, `academic_year`, `category`, `caption`) VALUES
(1,  'image', 'uploads/gallery/2021_img1.png', NULL, '2021-2022', 'Orientation', 'Orientation Program 2021-22 — Highlight 1'),
(2,  'image', 'uploads/gallery/2021_img2.png', NULL, '2021-2022', 'Orientation', 'Orientation Program 2021-22 — Highlight 2'),
(3,  'image', 'uploads/gallery/2021_img3.png', NULL, '2021-2022', 'Orientation', 'Orientation Program 2021-22 — Highlight 3'),
(4,  'image', 'uploads/gallery/2021_img4.png', NULL, '2021-2022', 'Orientation', 'Orientation Program 2021-22 — Highlight 4'),
(5,  'image', 'uploads/gallery/2021_img5.png', NULL, '2021-2022', 'Orientation', 'Orientation Program 2021-22 — Highlight 5'),
(6,  'image', 'uploads/gallery/2022_img1.png', NULL, '2022-2023', 'Orientation', 'Orientation Program 2022-23 — Highlight 1'),
(7,  'image', 'uploads/gallery/2022_img2.png', NULL, '2022-2023', 'Orientation', 'Orientation Program 2022-23 — Highlight 2'),
(8,  'image', 'uploads/gallery/2022_img3.png', NULL, '2022-2023', 'Orientation', 'Orientation Program 2022-23 — Highlight 3'),
(9,  'image', 'uploads/gallery/2022_img4.png', NULL, '2022-2023', 'Orientation', 'Orientation Program 2022-23 — Highlight 4'),
(10, 'image', 'uploads/gallery/2022_img5.png', NULL, '2022-2023', 'Orientation', 'Orientation Program 2022-23 — Highlight 5'),
(11, 'image', 'uploads/gallery/2023_img1.png', NULL, '2023-2024', 'Orientation', 'Orientation Program 2023-24 — Highlight 1'),
(12, 'image', 'uploads/gallery/2023_img2.png', NULL, '2023-2024', 'Orientation', 'Orientation Program 2023-24 — Highlight 2'),
(13, 'image', 'uploads/gallery/2023_img3.png', NULL, '2023-2024', 'Orientation', 'Orientation Program 2023-24 — Highlight 3'),
(14, 'image', 'uploads/gallery/2023_img4.png', NULL, '2023-2024', 'Orientation', 'Orientation Program 2023-24 — Highlight 4'),
(15, 'image', 'uploads/gallery/2023_img5.png', NULL, '2023-2024', 'Orientation', 'Orientation Program 2023-24 — Highlight 5'),
(16, 'image', 'uploads/gallery/2024_img1.png', NULL, '2024-2025', 'Orientation', 'Orientation Program 2024-25 — Highlight 1'),
(17, 'image', 'uploads/gallery/2024_img2.png', NULL, '2024-2025', 'Orientation', 'Orientation Program 2024-25 — Highlight 2'),
(18, 'image', 'uploads/gallery/2024_img3.png', NULL, '2024-2025', 'Orientation', 'Orientation Program 2024-25 — Highlight 3'),
(19, 'image', 'uploads/gallery/2024_img4.png', NULL, '2024-2025', 'Orientation', 'Orientation Program 2024-25 — Highlight 4'),
(20, 'image', 'uploads/gallery/2024_img5.png', NULL, '2024-2025', 'Orientation', 'Orientation Program 2024-25 — Highlight 5');

INSERT INTO `social_links` (`platform`, `handle`, `url`, `icon_key`, `action_label`, `display_order`, `is_active`) VALUES
('Instagram', '@asca629401', 'https://www.instagram.com/asca629401?igsh=MThyNnN0djhuNGhhZg==', 'instagram', 'Follow', 1, 1),
('LinkedIn', 'ASCA Palkulam', 'https://www.linkedin.com/in/asca-paulkulam-b7a54b378', 'linkedin', 'Connect', 2, 1),
('X (Twitter)', '@asca_paulkulam', 'https://x.com/asca_paulkulam?t=FMNkwBwdvC1uGduF6KsxOQ&s=08', 'x', 'Follow', 3, 1),
('Facebook', 'ASCA Palkulam', 'https://www.facebook.com/share/1FfWn52QwQ/', 'facebook', 'Follow', 4, 1),
('YouTube', '@asca_palkulam', 'https://youtube.com/@asca_palkulam', 'youtube', 'Subscribe', 5, 1)
ON DUPLICATE KEY UPDATE `handle` = VALUES(`handle`), `url` = VALUES(`url`);

SET FOREIGN_KEY_CHECKS = 1;
-- ============================================================================
-- DONE! All ASTRA_ IDs are now ASCA_, all data is populated, and brand_logos
-- + student/staff login columns are ready!
-- ============================================================================

COMMIT;
SET FOREIGN_KEY_CHECKS = 1;
