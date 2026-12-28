-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Dec 25, 2026 at 02:49 PM
-- Server version: 12.3.4-MariaDB-log
-- PHP Version: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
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

CREATE TABLE `activities` (
  `activity_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `event_date` date DEFAULT NULL,
  `venue` varchar(255) DEFAULT NULL,
  `academic_year` varchar(20) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `banner_url` varchar(255) DEFAULT NULL,
  `report_title` varchar(255) DEFAULT NULL,
  `report_pdf_url` varchar(255) DEFAULT NULL,
  `has_report` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `announcements`
--

CREATE TABLE `announcements` (
  `announcement_id` int(11) NOT NULL,
  `category` enum('Important','Event','Academic','Career') NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `posted_date` date DEFAULT NULL,
  `icon_type` varchar(50) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `association_mentors`
--

CREATE TABLE `association_mentors` (
  `mentor_id` int(11) NOT NULL,
  `asso_id` varchar(50) DEFAULT NULL,
  `position_title` varchar(100) DEFAULT NULL,
  `display_order` int(11) DEFAULT 0,
  `academic_year` varchar(20) DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `association_mentors`
--

INSERT INTO `association_mentors` (`mentor_id`, `asso_id`, `position_title`, `display_order`, `academic_year`) VALUES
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

CREATE TABLE `awards` (
  `award_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `achievement_date` date DEFAULT NULL,
  `academic_year` varchar(20) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `award_img_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `chief_guests`
--

CREATE TABLE `chief_guests` (
  `guest_id` int(11) NOT NULL,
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `committees`
--

CREATE TABLE `committees` (
  `committee_id` int(11) NOT NULL,
  `committee_name` varchar(100) NOT NULL,
  `icon_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `committees`
--

INSERT INTO `committees` (`committee_id`, `committee_name`, `icon_url`) VALUES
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

CREATE TABLE `committee_members` (
  `id` int(11) NOT NULL,
  `committee_id` int(11) DEFAULT NULL,
  `asso_id` varchar(50) DEFAULT NULL,
  `academic_year` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `committee_members`
--

INSERT INTO `committee_members` (`id`, `committee_id`, `asso_id`, `academic_year`) VALUES
(1, 1, 'ASTRA_19_1104', '2021-2022'),
(2, 1, 'ASTRA_20_1126', '2022-2023'),
(3, 1, 'ASTRA_21_1136', '2022-2023'),
(4, 1, 'ASTRA_22_1129', '2024-2025'),
(5, 1, 'ASTRA_23_1021', '2024-2025'),
(6, 2, 'ASTRA_19_1115', '2021-2022'),
(7, 2, 'ASTRA_19_1120', '2021-2022'),
(8, 2, 'ASTRA_20_1122', '2022-2023'),
(9, 2, 'ASTRA_20_1131', '2022-2023'),
(10, 2, 'ASTRA_20_1142', '2022-2023'),
(11, 2, 'ASTRA_22_1102', '2024-2025'),
(12, 2, 'ASTRA_22_1103', '2024-2025'),
(13, 2, 'ASTRA_22_1127', '2023-2024'),
(14, 2, 'ASTRA_22_1128', '2023-2024'),
(15, 2, 'ASTRA_22_1136', '2023-2024'),
(16, 2, 'ASTRA_23_1011', '2023-2024'),
(17, 2, 'ASTRA_23_2009', '2024-2025'),
(18, 2, 'ASTRA_23_2042', '2024-2025'),
(19, 3, 'ASTRA_19_1102', '2021-2022'),
(20, 3, 'ASTRA_19_1108', '2021-2022'),
(21, 3, 'ASTRA_19_1114', '2021-2022'),
(22, 3, 'ASTRA_19_1117', '2021-2022'),
(23, 3, 'ASTRA_19_1118', '2021-2022'),
(24, 3, 'ASTRA_19_1140', '2021-2022'),
(25, 3, 'ASTRA_20_1108', '2022-2023'),
(26, 3, 'ASTRA_20_1109', '2021-2022'),
(27, 3, 'ASTRA_20_1117', '2022-2023'),
(28, 3, 'ASTRA_20_1137', '2022-2023'),
(29, 3, 'ASTRA_21_1105', '2022-2023'),
(30, 3, 'ASTRA_21_1110', '2023-2024'),
(31, 3, 'ASTRA_21_1112', '2023-2024'),
(32, 3, 'ASTRA_21_1113', '2022-2023'),
(33, 3, 'ASTRA_21_1115', '2021-2022'),
(34, 3, 'ASTRA_21_1121', '2023-2024'),
(35, 3, 'ASTRA_21_1125', '2021-2022'),
(36, 3, 'ASTRA_21_1132', '2023-2024'),
(37, 3, 'ASTRA_22_1105', '2023-2024'),
(38, 3, 'ASTRA_22_1108', '2024-2025'),
(39, 3, 'ASTRA_22_1117', '2024-2025'),
(40, 3, 'ASTRA_22_1124', '2024-2025'),
(41, 3, 'ASTRA_22_1134', '2024-2025'),
(42, 3, 'ASTRA_23_2008', '2024-2025'),
(43, 3, 'ASTRA_23_2018', '2023-2024'),
(44, 3, 'ASTRA_23_2039', '2024-2025'),
(45, 4, 'ASTRA_19_1111', '2021-2022'),
(46, 4, 'ASTRA_19_1112', '2021-2022'),
(47, 4, 'ASTRA_19_1114', '2021-2022'),
(48, 4, 'ASTRA_19_1142', '2021-2022'),
(49, 4, 'ASTRA_20_1103', '2022-2023'),
(50, 4, 'ASTRA_20_1109', '2022-2023'),
(51, 4, 'ASTRA_20_1128', '2022-2023'),
(52, 4, 'ASTRA_20_1144', '2022-2023'),
(53, 4, 'ASTRA_21_1124', '2023-2024'),
(54, 4, 'ASTRA_21_1131', '2022-2023'),
(55, 4, 'ASTRA_21_1132', '2022-2023'),
(56, 4, 'ASTRA_21_1133', '2021-2022'),
(57, 4, 'ASTRA_21_1138', '2023-2024'),
(58, 4, 'ASTRA_21_1142', '2023-2024'),
(59, 4, 'ASTRA_22_1103', '2023-2024'),
(60, 4, 'ASTRA_22_1106', '2023-2024'),
(61, 4, 'ASTRA_22_1141', '2024-2025'),
(62, 4, 'ASTRA_22_1142', '2024-2025'),
(63, 4, 'ASTRA_23_2004', '2023-2024'),
(64, 5, 'ASTRA_19_1118', '2021-2022'),
(65, 5, 'ASTRA_19_1129', '2021-2022'),
(66, 5, 'ASTRA_19_1134', '2021-2022'),
(67, 5, 'ASTRA_20_1102', '2021-2022'),
(68, 5, 'ASTRA_20_1106', '2022-2023'),
(69, 5, 'ASTRA_20_1113', '2022-2023'),
(70, 5, 'ASTRA_20_1115', '2022-2023'),
(71, 5, 'ASTRA_20_1117', '2022-2023'),
(72, 5, 'ASTRA_20_1118', '2022-2023'),
(73, 5, 'ASTRA_20_1121', '2022-2023'),
(74, 5, 'ASTRA_20_1127', '2022-2023'),
(75, 5, 'ASTRA_20_1139', '2021-2022'),
(76, 5, 'ASTRA_21_1103', '2022-2023'),
(77, 5, 'ASTRA_21_1104', '2023-2024'),
(78, 5, 'ASTRA_21_1125', '2023-2024'),
(79, 5, 'ASTRA_21_1132', '2021-2022'),
(80, 5, 'ASTRA_21_1137', '2022-2023'),
(81, 5, 'ASTRA_21_1143', '2022-2023'),
(82, 5, 'ASTRA_22_1102', '2023-2024'),
(83, 5, 'ASTRA_22_1104', '2024-2025'),
(84, 5, 'ASTRA_22_1110', '2024-2025'),
(85, 5, 'ASTRA_22_1115', '2024-2025'),
(86, 5, 'ASTRA_22_1117', '2023-2024'),
(87, 5, 'ASTRA_22_1133', '2024-2025'),
(88, 5, 'ASTRA_22_1140', '2024-2025'),
(89, 5, 'ASTRA_23_1030', '2023-2024'),
(90, 5, 'ASTRA_23_1035', '2023-2024'),
(91, 5, 'ASTRA_23_2010', '2024-2025'),
(92, 5, 'ASTRA_23_2034', '2024-2025'),
(93, 5, 'ASTRA_23_2040', '2024-2025'),
(94, 6, 'ASTRA_19_1101', '2021-2022'),
(95, 6, 'ASTRA_19_1123', '2021-2022'),
(96, 6, 'ASTRA_19_1124', '2021-2022'),
(97, 6, 'ASTRA_19_1125', '2021-2022'),
(98, 6, 'ASTRA_19_1128', '2021-2022'),
(99, 6, 'ASTRA_19_1143', '2021-2022'),
(100, 6, 'ASTRA_20_1116', '2022-2023'),
(101, 6, 'ASTRA_20_1119', '2022-2023'),
(102, 6, 'ASTRA_20_1120', '2022-2023'),
(103, 6, 'ASTRA_20_1121', '2022-2023'),
(104, 6, 'ASTRA_20_1124', '2022-2023'),
(105, 6, 'ASTRA_20_1129', '2022-2023'),
(106, 6, 'ASTRA_20_1133', '2022-2023'),
(107, 6, 'ASTRA_21_1102', '2022-2023'),
(108, 6, 'ASTRA_21_1103', '2023-2024'),
(109, 6, 'ASTRA_21_1114', '2023-2024'),
(110, 6, 'ASTRA_21_1116', '2023-2024'),
(111, 6, 'ASTRA_21_1117', '2022-2023'),
(112, 6, 'ASTRA_21_1128', '2023-2024'),
(113, 6, 'ASTRA_22_1109', '2023-2024'),
(114, 6, 'ASTRA_22_1120', '2023-2024'),
(115, 6, 'ASTRA_22_1144', '2024-2025'),
(116, 6, 'ASTRA_23_1014', '2023-2024'),
(117, 6, 'ASTRA_23_1035', '2024-2025'),
(118, 7, 'ASTRA_19_1103', '2021-2022'),
(119, 7, 'ASTRA_19_1119', '2021-2022'),
(120, 7, 'ASTRA_19_1129', '2021-2022'),
(121, 7, 'ASTRA_19_1135', '2021-2022'),
(122, 7, 'ASTRA_20_1113', '2022-2023'),
(123, 7, 'ASTRA_20_1116', '2022-2023'),
(124, 7, 'ASTRA_20_1120', '2022-2023'),
(125, 7, 'ASTRA_20_1124', '2022-2023'),
(126, 7, 'ASTRA_20_1136', '2022-2023'),
(127, 7, 'ASTRA_21_1102', '2022-2023'),
(128, 7, 'ASTRA_21_1103', '2022-2023'),
(129, 7, 'ASTRA_21_1117', '2022-2023'),
(130, 7, 'ASTRA_21_1123', '2023-2024'),
(131, 7, 'ASTRA_21_1126', '2022-2023'),
(132, 7, 'ASTRA_21_1130', '2023-2024'),
(133, 7, 'ASTRA_21_1137', '2022-2023'),
(134, 7, 'ASTRA_21_1141', '2023-2024'),
(135, 7, 'ASTRA_22_1101', '2023-2024'),
(136, 7, 'ASTRA_22_1111', '2023-2024'),
(137, 7, 'ASTRA_22_1112', '2024-2025'),
(138, 7, 'ASTRA_22_1116', '2023-2024'),
(139, 7, 'ASTRA_22_1118', '2024-2025'),
(140, 7, 'ASTRA_22_1119', '2024-2025'),
(141, 7, 'ASTRA_22_1125', '2024-2025'),
(142, 7, 'ASTRA_22_1126', '2023-2024'),
(143, 7, 'ASTRA_22_1130', '2024-2025'),
(144, 7, 'ASTRA_23_1003', '2023-2024'),
(145, 7, 'ASTRA_23_1017', '2023-2024'),
(146, 7, 'ASTRA_23_1043', '2023-2024'),
(147, 7, 'ASTRA_23_2001', '2024-2025'),
(148, 7, 'ASTRA_23_2006', '2024-2025'),
(149, 7, 'ASTRA_23_2012', '2024-2025'),
(150, 7, 'ASTRA_23_2019', '2024-2025'),
(151, 7, 'ASTRA_23_2041', '2024-2025'),
(152, 8, 'ASTRA_19_1110', '2021-2022'),
(153, 8, 'ASTRA_19_1123', '2021-2022'),
(154, 8, 'ASTRA_20_1111', '2022-2023'),
(155, 8, 'ASTRA_20_1116', '2022-2023'),
(156, 8, 'ASTRA_20_1136', '2022-2023'),
(157, 8, 'ASTRA_20_1138', '2022-2023'),
(158, 8, 'ASTRA_20_1143', '2022-2023'),
(159, 8, 'ASTRA_21_1103', '2023-2024'),
(160, 8, 'ASTRA_21_1107', '2022-2023'),
(161, 8, 'ASTRA_21_1111', '2022-2023'),
(162, 8, 'ASTRA_21_1130', '2021-2022'),
(163, 8, 'ASTRA_21_1137', '2021-2022'),
(164, 8, 'ASTRA_21_1143', '2023-2024'),
(165, 8, 'ASTRA_22_1101', '2024-2025'),
(166, 8, 'ASTRA_22_1113', '2024-2025'),
(167, 8, 'ASTRA_22_1127', '2024-2025'),
(168, 8, 'ASTRA_22_1128', '2024-2025'),
(169, 8, 'ASTRA_22_1136', '2024-2025'),
(170, 8, 'ASTRA_22_1144', '2023-2024'),
(171, 8, 'ASTRA_23_1015', '2024-2025'),
(172, 8, 'ASTRA_23_1038', '2024-2025'),
(173, 9, 'ASTRA_19_1107', '2021-2022'),
(174, 9, 'ASTRA_19_1113', '2021-2022'),
(175, 9, 'ASTRA_19_1121', '2021-2022'),
(176, 9, 'ASTRA_19_1126', '2021-2022'),
(177, 9, 'ASTRA_19_1127', '2021-2022'),
(178, 9, 'ASTRA_19_1132', '2021-2022'),
(179, 9, 'ASTRA_19_1135', '2021-2022'),
(180, 9, 'ASTRA_19_1136', '2021-2022'),
(181, 9, 'ASTRA_19_1139', '2021-2022'),
(182, 9, 'ASTRA_20_1123', '2022-2023'),
(183, 9, 'ASTRA_20_1125', '2022-2023'),
(184, 9, 'ASTRA_20_1130', '2022-2023'),
(185, 9, 'ASTRA_20_1132', '2022-2023'),
(186, 9, 'ASTRA_20_1135', '2022-2023'),
(187, 9, 'ASTRA_20_1137', '2022-2023'),
(188, 9, 'ASTRA_20_1139', '2022-2023'),
(189, 9, 'ASTRA_20_1140', '2022-2023'),
(190, 9, 'ASTRA_21_1118', '2023-2024'),
(191, 9, 'ASTRA_21_1134', '2023-2024'),
(192, 9, 'ASTRA_21_1135', '2023-2024'),
(193, 9, 'ASTRA_22_1113', '2024-2025'),
(194, 9, 'ASTRA_22_1116', '2024-2025'),
(195, 9, 'ASTRA_22_1117', '2023-2024'),
(196, 9, 'ASTRA_22_1122', '2023-2024'),
(197, 9, 'ASTRA_22_1123', '2024-2025'),
(198, 9, 'ASTRA_22_1132', '2024-2025'),
(199, 9, 'ASTRA_22_1143', '2024-2025'),
(200, 9, 'ASTRA_23_2018', '2023-2024'),
(201, 9, 'ASTRA_23_2033', '2023-2024'),
(202, 10, 'ASTRA_19_1108', '2021-2022'),
(203, 10, 'ASTRA_19_1133', '2021-2022'),
(204, 10, 'ASTRA_20_1142', '2022-2023'),
(205, 10, 'ASTRA_21_1128', '2023-2024'),
(206, 11, 'ASTRA_19_1104', '2021-2022'),
(207, 11, 'ASTRA_20_1126', '2022-2023'),
(208, 11, 'ASTRA_21_1136', '2022-2023'),
(209, 11, 'ASTRA_22_1109', '2024-2025'),
(210, 11, 'ASTRA_22_1120', '2024-2025'),
(211, 11, 'ASTRA_22_1139', '2024-2025'),
(212, 11, 'ASTRA_23_1021', '2023-2024'),
(213, 12, 'ASTRA_19_1104', '2021-2022'),
(214, 12, 'ASTRA_20_1126', '2021-2022'),
(215, 12, 'ASTRA_21_1136', '2021-2022'),
(216, 12, 'ASTRA_22_1128', '2024-2025'),
(217, 12, 'ASTRA_22_1129', '2024-2025'),
(218, 13, 'ASTRA_19_1111', '2021-2022'),
(219, 13, 'ASTRA_19_1114', '2021-2022'),
(220, 13, 'ASTRA_19_1142', '2021-2022'),
(221, 13, 'ASTRA_20_1103', '2022-2023'),
(222, 13, 'ASTRA_20_1109', '2022-2023'),
(223, 13, 'ASTRA_20_1144', '2022-2023'),
(224, 13, 'ASTRA_21_1124', '2023-2024'),
(225, 13, 'ASTRA_21_1131', '2022-2023'),
(226, 13, 'ASTRA_21_1132', '2022-2023'),
(227, 13, 'ASTRA_21_1133', '2021-2022'),
(228, 13, 'ASTRA_21_1138', '2023-2024'),
(229, 13, 'ASTRA_21_1142', '2023-2024'),
(230, 13, 'ASTRA_22_1103', '2023-2024'),
(231, 13, 'ASTRA_22_1106', '2023-2024'),
(232, 13, 'ASTRA_22_1107', '2024-2025'),
(233, 13, 'ASTRA_23_2004', '2024-2025'),
(234, 14, 'ASTRA_19_1104', '2021-2022'),
(235, 14, 'ASTRA_20_1126', '2022-2023'),
(236, 14, 'ASTRA_21_1136', '2022-2023'),
(237, 14, 'ASTRA_22_1129', '2024-2025'),
(238, 14, 'ASTRA_23_1021', '2024-2025'),
(239, 14, 'ASTRA_24_1119', '2024-2025'),
(240, 15, 'ASTRA_19_1103', '2021-2022'),
(241, 15, 'ASTRA_19_1119', '2021-2022'),
(242, 15, 'ASTRA_20_1107', '2022-2023'),
(243, 15, 'ASTRA_20_1123', '2022-2023'),
(244, 15, 'ASTRA_21_1113', '2023-2024'),
(245, 15, 'ASTRA_21_1127', '2023-2024'),
(246, 15, 'ASTRA_22_1106', '2024-2025'),
(247, 15, 'ASTRA_22_1117', '2024-2025'),
(248, 15, 'ASTRA_23_2042', '2023-2024'),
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

CREATE TABLE `contact_submissions` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `mobile` varchar(20) DEFAULT NULL,
  `reason_type` varchar(100) DEFAULT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `submitted_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contact_submissions`
--

INSERT INTO `contact_submissions` (`id`, `name`, `email`, `mobile`, `reason_type`, `subject`, `message`, `submitted_at`) VALUES
(1, 'nzjwrflxtz', 'ljytrhyu@formtests.info', '', 'Select Affiliation', 'iixtevdixv', 'nndtfnnylhpvfdqvronoxztlvlztwn', '2026-09-26 22:25:43');

-- --------------------------------------------------------

--
-- Table structure for table `gallery`
--

CREATE TABLE `gallery` (
  `media_id` int(11) NOT NULL,
  `media_type` enum('image','video') NOT NULL DEFAULT 'image',
  `file_url` varchar(255) NOT NULL,
  `thumbnail_url` varchar(255) DEFAULT NULL,
  `academic_year` varchar(20) DEFAULT NULL,
  `category` varchar(50) DEFAULT NULL,
  `caption` varchar(255) DEFAULT NULL,
  `uploaded_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `intro_media_slider`
--

CREATE TABLE `intro_media_slider` (
  `slider_id` int(11) NOT NULL,
  `media_type` enum('image','video') NOT NULL DEFAULT 'image',
  `media_url` varchar(255) NOT NULL,
  `thumbnail_url` varchar(255) DEFAULT NULL,
  `title_caption` varchar(100) DEFAULT NULL,
  `display_order` int(11) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `marquee_announcements`
--

CREATE TABLE `marquee_announcements` (
  `marquee_id` int(11) NOT NULL,
  `text_content` varchar(255) NOT NULL,
  `display_priority` int(11) DEFAULT 1,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `master`
--

CREATE TABLE `master` (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `master`
--

INSERT INTO `master` (`asso_id`, `name`, `regno`, `batch`, `email`, `user_type`, `designation`, `qualification`, `img_url`, `created_at`) VALUES
('ASCA_AP_IVR', 'Dr. I. VINURAJAN', 'ASCA_AP_IVR', NULL, NULL, 'Faculty', NULL, 'M.Sc., M.Phil., Ph.D', NULL, '2026-04-07 13:27:41'),
('ASCA_AP_SP', 'Mr. S. PRADEESH', 'ASCA_AP_SP', NULL, NULL, 'Faculty', NULL, 'M.Sc., M.Phil', NULL, '2026-04-07 13:27:41'),
('ASCA_TAP_CM', 'Mrs. C. MEENAKSHI', 'ASCA_TAP_CM', NULL, NULL, 'Faculty', NULL, 'MCA., M.Phil., SET', NULL, '2026-04-07 13:27:41'),
('ASCA_TAP_DS', 'Dr. D. SHARMILA', 'ASCA_TAP_DS', NULL, NULL, 'Faculty', NULL, 'MCA., M.Phil., Ph.D', NULL, '2026-04-07 13:27:41'),
('ASCA_TAP_PV', 'Mrs. P. VASANTHI', 'ASCA_TAP_PV', NULL, NULL, 'Faculty', NULL, 'M.Sc., M.Phil., SET', NULL, '2026-04-07 13:27:41'),
('ASCA_TAP_TJBJ', 'Dr. T. J. BENEDICT JOSE', 'ASCA_TAP_TJBJ', NULL, NULL, 'Faculty', NULL, 'M.Sc., M.Phil., Ph.D', NULL, '2026-04-07 13:27:41'),
('ASTRA_16_1101', 'ABISHA N', '20163071401101', '2016-2019', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_16_1102', 'ABISHA Y', '20163071401102', '2016-2019', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_16_1103', 'ANITHA R', '20163071401103', '2016-2019', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_16_1104', 'ARAVIND RAJA R', '20163071401104', '2016-2019', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_16_1106', 'ASHA T', '20163071401106', '2016-2019', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_16_1107', 'ASHLIN JENISHA A L', '20163071401107', '2016-2019', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_16_1108', 'BANUMATHI S', '20163071401108', '2016-2019', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_16_1109', 'CROSLIN HENREETA F', '20163071401109', '2016-2019', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_16_1110', 'INDHU S P', '20163071401110', '2016-2019', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_16_1111', 'JEBANISHA S', '20163071401111', '2016-2019', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_16_1112', 'JEEVA R', '20163071401112', '2016-2019', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_16_1113', 'KALALEKSHMI R', '20163071401113', '2016-2019', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_16_1115', 'MISMA BLESSY S', '20163071401115', '2016-2019', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_16_1116', 'MOHAMED RAZOOL RIYAZ S', '20163071401116', '2016-2019', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_16_1117', 'MUTHU KUMARI P', '20163071401117', '2016-2019', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_16_1119', 'PAVITHRA A', '20163071401119', '2016-2019', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_16_1120', 'PRASANTH M', '20163071401120', '2016-2019', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_16_1123', 'SAHAYA VIN MATHI A', '20163071401123', '2016-2019', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_16_1124', 'SAKTHI S', '20163071401124', '2016-2019', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_16_1125', 'SANTHOSE M', '20163071401125', '2016-2019', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_16_1126', 'SASIKALA A', '20163071401126', '2016-2019', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_16_1127', 'SATHISH KUMAR M', '20163071401127', '2016-2019', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_16_1128', 'SELVA SUGI V', '20163071401128', '2016-2019', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_16_1129', 'SHALINI R', '20163071401129', '2016-2019', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_16_1130', 'Sivapreethi K', '20163071401130', '2016-2019', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_16_1131', 'Sri Sony M', '20163071401131', '2016-2019', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_16_1132', 'Suba J', '20163071401132', '2016-2019', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_16_1133', 'Suba Shri A', '20163071401133', '2016-2019', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_16_1134', 'Subash K', '20163071401134', '2016-2019', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_16_1135', 'Subha A', '20163071401135', '2016-2019', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_16_1136', 'Sumitha M', '20163071401136', '2016-2019', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_16_1137', 'Surya Prabha P', '20163071401137', '2016-2019', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_16_1138', 'Thangarathi C', '20163071401138', '2016-2019', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_17_1101', 'Agnes Princy S', '20173071401101', '2017-2020', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_17_1102', 'Ahalya K', '20173071401102', '2017-2020', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_17_1103', 'Akash S', '20173071401103', '2017-2020', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_17_1104', 'Ananthi A', '20173071401104', '2017-2020', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_17_1106', 'Anusha L', '20173071401106', '2017-2020', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_17_1107', 'Aravinth J', '20173071401107', '2017-2020', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_17_1108', 'Arthi V S', '20173071401108', '2017-2020', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_17_1109', 'Aslin A', '20173071401109', '2017-2020', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_17_1110', 'Barath S', '20173071401110', '2017-2020', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_17_1111', 'Dhivya M', '20173071401111', '2017-2020', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_17_1112', 'Jeyanthi M', '20173071401112', '2017-2020', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_17_1113', 'Mani Mehalai A', '20173071401113', '2017-2020', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_17_1115', 'Mansheka M', '20173071401115', '2017-2020', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_17_1116', 'Mathan Kumar E', '20173071401116', '2017-2020', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_17_1117', 'Mathana Kumari N', '20173071401117', '2017-2020', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_17_1118', 'Meena B', '20173071401118', '2017-2020', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_17_1119', 'Menaka K', '20173071401119', '2017-2020', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_17_1120', 'Nandthakumar G', '20173071401120', '2017-2020', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_17_1121', 'Pavithra G', '20173071401121', '2017-2020', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_17_1122', 'Pratheeba R', '20173071401122', '2017-2020', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_17_1124', 'Ragul G', '20173071401124', '2017-2020', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_17_1125', 'Rajeshwari P', '20173071401125', '2017-2020', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_17_1126', 'Raman N', '20173071401126', '2017-2020', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_17_1127', 'Rohini P', '20173071401127', '2017-2020', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_17_1128', 'Sheik Shahul Hameed J', '20173071401128', '2017-2020', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_17_1129', 'Shiny T', '20173071401129', '2017-2020', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_17_1130', 'Sinthiya C', '20173071401130', '2017-2020', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_17_1131', 'Siva Balan L', '20173071401131', '2017-2020', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_17_1132', 'Suganya S', '20173071401132', '2017-2020', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_17_1134', 'Sukanya S', '20173071401134', '2017-2020', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_17_1135', 'Tamilarasan M A', '20173071401135', '2017-2020', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_17_1136', 'Thanusri D', '20173071401136', '2017-2020', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_17_1137', 'Valan Dino T', '20173071401137', '2017-2020', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_17_1138', 'Vincy Vimala G', '20173071401138', '2017-2020', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_18_1101', 'Aathiappan P', '20183071401101', '2018-2021', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_18_1102', 'Ajitha T', '20183071401102', '2018-2021', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_18_1103', 'Akila S', '20183071401103', '2018-2021', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_18_1105', 'Anu Prathicksha K J', '20183071401105', '2018-2021', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_18_1106', 'Arul Shyny S', '20183071401106', '2018-2021', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_18_1108', 'Babitha S', '20183071401108', '2018-2021', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_18_1109', 'Backiya Vanaja M', '20183071401109', '2018-2021', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_18_1110', 'Darsan K', '20183071401110', '2018-2021', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_18_1111', 'Kanista Kingslin J', '20183071401111', '2018-2021', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_18_1112', 'Kavuci C V', '20183071401112', '2018-2021', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_18_1113', 'Keerthika G', '20183071401113', '2018-2021', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_18_1114', 'Kiruthika L', '20183071401114', '2018-2021', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_18_1115', 'Mangalarathinam M', '20183071401115', '2018-2021', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_18_1116', 'Mohammed Sameer P', '20183071401116', '2018-2021', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_18_1117', 'Muthumari I', '20183071401117', '2018-2021', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_18_1118', 'Pavithra M', '20183071401118', '2018-2021', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_18_1120', 'Rebinsiya Princes D', '20183071401120', '2018-2021', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_18_1121', 'Rukumani S R', '20183071401121', '2018-2021', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_18_1122', 'Sabari S', '20183071401122', '2018-2021', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_18_1123', 'Sahaya Sowmiya J', '20183071401123', '2018-2021', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_18_1124', 'Santhiya K', '20183071401124', '2018-2021', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_18_1125', 'Siva Sankari M', '20183071401125', '2018-2021', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_18_1126', 'Sneha G', '20183071401126', '2018-2021', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_18_1127', 'Sudar Balji M', '20183071401127', '2018-2021', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_18_1129', 'Thameeshkumar K S', '20183071401129', '2018-2021', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_19_1101', 'Aathithan N', '20193071401101', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_19_1102', 'Abisha J', '20193071401102', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_19_1103', 'Abisha S', '20193071401103', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_19_1104', 'Ajithk Kumar G', '20193071401104', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_19_1105', 'Ajitha S', '20193071401105', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_19_1106', 'Ananthi G', '20193071401106', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_19_1107', 'Angaraj Makesh M', '20193071401107', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_19_1108', 'Anju V', '20193071401108', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_19_1109', 'Antony Jini Rose R', '20193071401109', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_19_1110', 'Austin Abish A', '20193071401110', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_19_1111', 'Babitha P', '20193071401111', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_19_1112', 'Buvaneshwari M', '20193071401112', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_19_1113', 'Deepika T', '20193071401113', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_19_1114', 'Devi K', '20193071401114', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_19_1115', 'Iswarya T', '20193071401115', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_19_1116', 'Jayanthi C', '20193071401116', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_19_1117', 'Jeyanthi L', '20193071401117', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_19_1118', 'Keerthana G', '20193071401118', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_19_1119', 'Kowsalya T', '20193071401119', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_19_1120', 'Lenish A', '20193071401120', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_19_1121', 'Malathi G', '20193071401121', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_19_1122', 'Mari Selvam P', '20193071401122', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_19_1123', 'Murali Dharan G', '20193071401123', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_19_1124', 'Mutharasu NK', '20193071401124', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_19_1125', 'Muthukumar J', '20193071401125', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_19_1126', 'Navin V', '20193071401126', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_19_1127', 'Parthlin M', '20193071401127', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_19_1128', 'Prasaanth S', '20193071401128', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_19_1129', 'Renuga Devi R', '20193071401129', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_19_1130', 'Sahaya Anto Jenisha S', '20193071401130', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_19_1131', 'Sehwag Singh J', '20193071401131', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_19_1132', 'Selva Nayagam M', '20193071401132', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_19_1133', 'Shajith Natheem M', '20193071401133', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_19_1134', 'Srimathi M', '20193071401134', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_19_1135', 'Subha Sree M', '20193071401135', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_19_1136', 'Sumathi L', '20193071401136', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_19_1137', 'Sumithra R', '20193071401137', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_19_1138', 'Surya M', '20193071401138', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_19_1139', 'Thanusha M', '20193071401139', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_19_1140', 'Varsha M', '20193071401140', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_19_1141', 'Vel Shree MP', '20193071401141', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_19_1142', 'Velammal M', '20193071401142', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_19_1143', 'Vignesh K', '20193071401143', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_19_1144', 'Vinith T', '20193071401144', '2019-2022', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_20_1101', 'Abisha A', '20203071401101', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_20_1102', 'Abisha Kumari T', '20203071401102', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_20_1103', 'Ajitha N', '20203071401103', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_20_1104', 'Ananciya P', '20203071401104', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_20_1105', 'Anitha G', '20203071401105', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_20_1106', 'Archana R', '20203071401106', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_20_1107', 'Arthi R', '20203071401107', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_20_1108', 'Bagavathi Devi K', '20203071401108', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_20_1109', 'Bhanu Ushma M', '20203071401109', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_20_1110', 'Brintha T', '20203071401110', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_20_1111', 'Deepak G M', '20203071401111', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_20_1112', 'Dhanusha S', '20203071401112', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_20_1113', 'Dhinakaran R', '20203071401113', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_20_1114', 'Eswari S', '20203071401114', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_20_1115', 'Gajendran R', '20203071401115', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_20_1116', 'Jai Saran S', '20203071401116', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_20_1117', 'Jenova Rebolin J', '20203071401117', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_20_1118', 'Mahendran M', '20203071401118', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_20_1119', 'Mathan E', '20203071401119', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_20_1120', 'Mukesh S', '20203071401120', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_20_1121', 'Muthuganesh R', '20203071401121', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_20_1122', 'Muthuselvan K', '20203071401122', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_20_1123', 'Nagapriya H', '20203071401123', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_20_1124', 'Nandhakumar P', '20203071401124', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_20_1125', 'Pradeepa S', '20203071401125', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_20_1126', 'Prathesh Kumar A', '20203071401126', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_20_1127', 'Priya K', '20203071401127', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_20_1128', 'Queenjinny M', '20203071401128', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_20_1129', 'Ramkumar T', '20203071401129', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_20_1130', 'Rathini R', '20203071401130', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_20_1131', 'Sabarish N', '20203071401131', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_20_1132', 'Santhiya C', '20203071401132', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_20_1133', 'Serlin Raja D', '20203071401133', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_20_1134', 'Siva Priya M', '20203071401134', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_20_1135', 'Sneha T', '20203071401135', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_20_1136', 'Subash K', '20203071401136', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_20_1137', 'Subitha S', '20203071401137', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_20_1138', 'Sudharsan M', '20203071401138', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_20_1139', 'Sujithra M', '20203071401139', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_20_1140', 'Sumathi M', '20203071401140', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_20_1141', 'Thanusha S', '20203071401141', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_20_1142', 'Uthayan S', '20203071401142', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_20_1143', 'Venkatesh T', '20203071401143', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_20_1144', 'Vinisha I', '20203071401144', '2020-2023', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_21_1101', 'Abisha R', '20213071401101', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_21_1102', 'Ajith E', '20213071401102', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_21_1103', 'Akash K', '20213071401103', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_21_1104', 'Benisha Mary J', '20213071401104', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_21_1105', 'Buvaneshwari C R', '20213071401105', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_21_1106', 'Buvana T', '20213071401106', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_21_1107', 'Chivaraam A', '20213071401107', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_21_1108', 'Dhivyalekshmi S', '20213071401108', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_21_1109', 'Gangadevi K', '20213071401109', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_21_1110', 'Gayathri S', '20213071401110', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_21_1111', 'Jeya Vincent V', '20213071401111', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_21_1112', 'Kalaivanee S', '20213071401112', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_21_1113', 'Karthika R', '20213071401113', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_21_1114', 'Lakshman Sarath A', '20213071401114', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_21_1115', 'Mahalakshmi B', '20213071401115', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_21_1116', 'Manikandan P', '20213071401116', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_21_1117', 'Manikandan S', '20213071401117', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_21_1118', 'Manosha M', '20213071401118', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_21_1119', 'Mariya Thirisha M', '20213071401119', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_21_1120', 'Mohana Priya J', '20213071401120', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_21_1121', 'Priyadharshini N', '20213071401121', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_21_1122', 'Priyadharshini T', '20213071401122', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_21_1123', 'Rajasekar R', '20213071401123', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_21_1124', 'Rajasha B', '20213071401124', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_21_1125', 'Rama Santhiya B', '20213071401125', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_21_1126', 'Ramprasath P P', '20213071401126', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_21_1127', 'Reena D', '20213071401127', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_21_1128', 'Renjith M', '20213071401128', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_21_1129', 'Rhithiska A', '20213071401129', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_21_1130', 'Sabarish G', '20213071401130', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_21_1131', 'Sakthi M', '20213071401131', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_21_1132', 'Saraswathy N', '20213071401132', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_21_1133', 'Savithra V', '20213071401133', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_21_1134', 'Sneha M', '20213071401134', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_21_1135', 'Subbulekshmi P', '20213071401135', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_21_1136', 'Sudalaipazham M', '20213071401136', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_21_1137', 'Suresh M', '20213071401137', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_21_1138', 'Suruthi J', '20213071401138', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_21_1139', 'Surya S', '20213071401139', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_21_1140', 'Thanalakshmi M', '20213071401140', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_21_1141', 'Thillai M', '20213071401141', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_21_1142', 'Vanisha S', '20213071401142', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_21_1143', 'Vignesh T', '20213071401143', '2021-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_22_1101', 'Abhiramshan P', '20223071401101', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_22_1102', 'Abinaya S', '20223071401102', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_22_1103', 'Abinaya T', '20223071401103', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_22_1104', 'Abisha M', '20223071401104', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_22_1105', 'Abitha Kumari K', '20223071401105', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_22_1106', 'Agalya A', '20223071401106', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_22_1107', 'Albi Susan A', '20223071401107', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_22_1108', 'Anna Nathiya A', '20223071401108', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_22_1109', 'Antony H', '20223071401109', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_22_1110', 'Anushiya R', '20223071401110', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_22_1111', 'Arun N', '20223071401111', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_22_1112', 'Asmin Gnana Bavya C', '20223071401112', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_22_1113', 'Bala Murugan V', '20223071401113', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_22_1114', 'Binusha B', '20223071401114', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_22_1115', 'Buvaneshwari S L', '20223071401115', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_22_1116', 'Elakkiya Subbu S', '20223071401116', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_22_1117', 'Esha B S', '20223071401117', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_22_1118', 'Jane Franga S', '20223071401118', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_22_1119', 'Jeneesha J', '20223071401119', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_22_1120', 'Kalaiyarasan M', '20223071401120', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_22_1121', 'Kerson Y', '20223071401121', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_22_1122', 'Manisha M', '20223071401122', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_22_1123', 'Naveenkumar S', '20223071401123', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_22_1124', 'Pon Abhirami G K', '20223071401124', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_22_1125', 'Pooja K', '20223071401125', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_22_1126', 'Rajesh Kumar X', '20223071401126', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_22_1127', 'Ram Prasath K', '20223071401127', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_22_1128', 'Ratheesh R S', '20223071401128', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_22_1129', 'Roshan P', '20223071401129', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_22_1130', 'Sahaya Smilin Bella S', '20223071401130', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_22_1131', 'Sahaya Vinesh S', '20223071401131', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_22_1132', 'Santhana Theerthika A', '20223071401132', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_22_1133', 'Santhiya A', '20223071401133', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_22_1134', 'Santhiya V', '20223071401134', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_22_1135', 'Saranya S', '20223071401135', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_22_1136', 'Sathish R', '20223071401136', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_22_1137', 'Sham Willkinsingh K', '20223071401137', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_22_1138', 'Sivaranjani V', '20223071401138', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_22_1139', 'Stephen A', '20223071401139', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_22_1140', 'Suha A', '20223071401140', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_22_1141', 'Sumithra M', '20223071401141', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_22_1142', 'Thanusiya T', '20223071401142', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_22_1143', 'Vidya R', '20223071401143', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_22_1144', 'Vimal Kumar M', '20223071401144', '2022-2025', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_23_1003', 'Abishek K', '23083070500111003', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_23_1005', 'Ajay M', '23083070500111005', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_23_1011', 'Arun Nathan A J', '23083070500111011', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_23_1014', 'Cherman M', '23083070500111014', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_23_1015', 'Dhamotharan S', '23083070500111015', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_23_1017', 'Ganesh M', '23083070500111017', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_23_1021', 'Muthu Kumaran S', '23083070500111021', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_23_1024', 'Navin K', '23083070500111024', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_23_1030', 'Santhosh Noble S', '23083070500111030', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_23_1032', 'Sathish Narayanan N', '23083070500111032', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_23_1035', 'Simiyon B', '23083070500111035', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_23_1036', 'Siva Ahilan M', '23083070500111036', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_23_1038', 'Siva Murugan S', '23083070500111038', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_23_1043', 'Surendar E', '23083070500111043', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_23_1047', 'Venkatesh Kumar M', '23083070500111047', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_23_2001', 'Abinaya G', '23083070500112001', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_23_2002', 'Abisha K', '23083070500112002', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_23_2004', 'Afrin Neetu M', '23083070500112004', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_23_2006', 'Akshaya I', '23083070500112006', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_23_2007', 'Amala Mirsha G', '23083070500112007', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_23_2008', 'Ananthi L', '23083070500112008', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_23_2009', 'Anishka R', '23083070500112009', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_23_2010', 'Anushiya K', '23083070500112010', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_23_2012', 'Bala Resha J', '23083070500112012', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_23_2013', 'Boomika K', '23083070500112013', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_23_2016', 'Divya R', '23083070500112016', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_23_2018', 'Kavitha B', '23083070500112018', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_23_2019', 'Keerthika S', '23083070500112019', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_23_2022', 'Muthu Priya A', '23083070500112022', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_23_2023', 'Nagalakshmi I', '23083070500112023', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_23_2025', 'Parani Shree R', '23083070500112025', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_23_2026', 'Prithiyangaa S A', '23083070500112026', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_23_2027', 'Priyadharshini S', '23083070500112027', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_23_2028', 'Rajalakshmi V', '23083070500112028', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_23_2033', 'Sheeba V', '23083070500112033', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_23_2034', 'Shemin Eisheeba S', '23083070500112034', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_23_2037', 'Siva Santhiya C', '23083070500112037', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_23_2039', 'Soundharya N', '23083070500112039', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_23_2040', 'Sreejah V', '23083070500112040', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_23_2041', 'Stella Balan', '23083070500112041', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_23_2042', 'Subaharisha A', '23083070500112042', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_23_2044', 'Thasnee L', '23083070500112044', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_23_2045', 'Thillaimuthu M', '23083070500112045', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_23_2046', 'Usha S', '23083070500112046', '2023-2026', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_24_1102', 'Abinesh J P', '24083070500111102', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_24_1103', 'Aloysius Jackson R F', '24083070500111103', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_24_1109', 'Dhivakaran K', '24083070500111109', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_24_1110', 'Ebidev A K', '24083070500111110', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_24_1111', 'Hemanth Babu R', '24083070500111111', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_24_1116', 'Lingesh R', '24083070500111116', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_24_1117', 'Manikandan M', '24083070500111117', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_24_1119', 'Muthu Sudhan C', '24083070500111119', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_24_1126', 'Roshan Prakash R K N', '24083070500111126', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_24_1127', 'Ruban M', '24083070500111127', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_24_1129', 'Sam Joshua Jude R H', '24083070500111129', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_24_1134', 'Shajin K', '24083070500111134', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_24_1139', 'Sugesh P', '24083070500111139', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_24_1140', 'Surya M', '24083070500111140', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_24_1141', 'Tamilazhakan G', '24083070500111141', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_24_2101', 'Aarthi G', '24083070500112101', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_24_2104', 'Ananthi T', '24083070500112104', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_24_2105', 'Arthi T', '24083070500112105', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_24_2106', 'Ashika M', '24083070500112106', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_24_2107', 'Asvitha C', '24083070500112107', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_24_2108', 'Baby P', '24083070500112108', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_24_2112', 'Jeysha R', '24083070500112112', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_24_2113', 'Kamali G', '24083070500112113', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_24_2114', 'Kaviyadharshini C', '24083070500112114', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_24_2115', 'Khohila S J', '24083070500112115', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_24_2118', 'Mary Anisha B', '24083070500112118', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_24_2120', 'Muvisha T', '24083070500112120', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_24_2121', 'Nimitha T S', '24083070500112121', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_24_2122', 'Petchiammal P', '24083070500112122', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_24_2123', 'Preethika M', '24083070500112123', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_24_2124', 'Rexy C', '24083070500112124', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_24_2125', 'Rishoba S', '24083070500112125', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_24_2128', 'Sabitha K', '24083070500112128', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_24_2130', 'Santhoshi S', '24083070500112130', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_24_2131', 'Saranya Devi C', '24083070500112131', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_24_2132', 'Sathya Priya K', '24083070500112132', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_24_2133', 'Shaji C', '24083070500112133', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_24_2135', 'Shamini P', '24083070500112135', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_24_2136', 'Sheshika A B', '24083070500112136', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_24_2137', 'Sreya B K', '24083070500112137', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_24_2138', 'Suba A', '24083070500112138', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_24_2142', 'Vaishnavi C', '24083070500112142', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_24_2143', 'Vidhya S R', '24083070500112143', '2024-2027', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41'),
('ASTRA_49_1049', 'ram kumar', '23083070500111049', '2023-2024', NULL, 'Student', NULL, NULL, NULL, '2026-04-07 13:27:41');

-- --------------------------------------------------------

--
-- Table structure for table `placements`
--

CREATE TABLE `placements` (
  `placement_id` int(11) NOT NULL,
  `asso_id` varchar(50) DEFAULT NULL,
  `company_name` varchar(150) DEFAULT NULL,
  `role` varchar(150) DEFAULT NULL,
  `location` varchar(150) DEFAULT NULL,
  `academic_year` varchar(20) DEFAULT NULL,
  `is_featured` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE `testimonials` (
  `testimonial_id` int(11) NOT NULL,
  `asso_id` varchar(50) DEFAULT NULL,
  `quote` text NOT NULL,
  `is_featured` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `role` enum('admin','staff') DEFAULT 'staff',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `password`, `email`, `role`, `created_at`) VALUES
(1, 'astraadmin', '$2y$10$tH5RmmbVdiSGvAsCEAgzrOFE9DpXRSTMy6eCxIitmW3MyQOkt3S1S', 'admin@example.com', 'admin', '2026-04-01 03:43:45');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activities`
--
ALTER TABLE `activities`
  ADD PRIMARY KEY (`activity_id`);

--
-- Indexes for table `announcements`
--
ALTER TABLE `announcements`
  ADD PRIMARY KEY (`announcement_id`);

--
-- Indexes for table `association_mentors`
--
ALTER TABLE `association_mentors`
  ADD PRIMARY KEY (`mentor_id`),
  ADD KEY `fk_mentor_asso` (`asso_id`);

--
-- Indexes for table `awards`
--
ALTER TABLE `awards`
  ADD PRIMARY KEY (`award_id`);

--
-- Indexes for table `chief_guests`
--
ALTER TABLE `chief_guests`
  ADD PRIMARY KEY (`guest_id`),
  ADD KEY `fk_guest_activity` (`activity_id`);

--
-- Indexes for table `committees`
--
ALTER TABLE `committees`
  ADD PRIMARY KEY (`committee_id`);

--
-- Indexes for table `committee_members`
--
ALTER TABLE `committee_members`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_committee_member` (`asso_id`);

--
-- Indexes for table `contact_submissions`
--
ALTER TABLE `contact_submissions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `gallery`
--
ALTER TABLE `gallery`
  ADD PRIMARY KEY (`media_id`),
  ADD KEY `idx_media_type` (`media_type`),
  ADD KEY `idx_gallery_year` (`academic_year`);

--
-- Indexes for table `intro_media_slider`
--
ALTER TABLE `intro_media_slider`
  ADD PRIMARY KEY (`slider_id`);

--
-- Indexes for table `marquee_announcements`
--
ALTER TABLE `marquee_announcements`
  ADD PRIMARY KEY (`marquee_id`);

--
-- Indexes for table `master`
--
ALTER TABLE `master`
  ADD PRIMARY KEY (`asso_id`),
  ADD UNIQUE KEY `regno` (`regno`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_user_type` (`user_type`);

--
-- Indexes for table `placements`
--
ALTER TABLE `placements`
  ADD PRIMARY KEY (`placement_id`),
  ADD KEY `fk_placement_asso` (`asso_id`);

--
-- Indexes for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`testimonial_id`),
  ADD KEY `fk_testimonial_asso` (`asso_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activities`
--
ALTER TABLE `activities`
  MODIFY `activity_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `announcements`
--
ALTER TABLE `announcements`
  MODIFY `announcement_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `association_mentors`
--
ALTER TABLE `association_mentors`
  MODIFY `mentor_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `awards`
--
ALTER TABLE `awards`
  MODIFY `award_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `chief_guests`
--
ALTER TABLE `chief_guests`
  MODIFY `guest_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `committees`
--
ALTER TABLE `committees`
  MODIFY `committee_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `committee_members`
--
ALTER TABLE `committee_members`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=269;

--
-- AUTO_INCREMENT for table `contact_submissions`
--
ALTER TABLE `contact_submissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `gallery`
--
ALTER TABLE `gallery`
  MODIFY `media_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `intro_media_slider`
--
ALTER TABLE `intro_media_slider`
  MODIFY `slider_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `marquee_announcements`
--
ALTER TABLE `marquee_announcements`
  MODIFY `marquee_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `placements`
--
ALTER TABLE `placements`
  MODIFY `placement_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `testimonial_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `association_mentors`
--
ALTER TABLE `association_mentors`
  ADD CONSTRAINT `fk_mentor_asso` FOREIGN KEY (`asso_id`) REFERENCES `master` (`asso_id`) ON DELETE CASCADE;

--
-- Constraints for table `chief_guests`
--
ALTER TABLE `chief_guests`
  ADD CONSTRAINT `fk_guest_activity` FOREIGN KEY (`activity_id`) REFERENCES `activities` (`activity_id`) ON DELETE CASCADE;

--
-- Constraints for table `committee_members`
--
ALTER TABLE `committee_members`
  ADD CONSTRAINT `fk_committee_member` FOREIGN KEY (`asso_id`) REFERENCES `master` (`asso_id`) ON DELETE CASCADE;

--
-- Constraints for table `placements`
--
ALTER TABLE `placements`
  ADD CONSTRAINT `fk_placement_asso` FOREIGN KEY (`asso_id`) REFERENCES `master` (`asso_id`) ON DELETE CASCADE;

--
-- Constraints for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD CONSTRAINT `fk_testimonial_asso` FOREIGN KEY (`asso_id`) REFERENCES `master` (`asso_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
