-- ============================================================
-- Database: u671259361_Astra2k26
-- Optimized for Custom String Primary Keys
-- ============================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- ------------------------------------------------------------
-- 1. MASTER USERS (The Core Member Table)
-- ------------------------------------------------------------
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
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`asso_id`),
  UNIQUE KEY `regno` (`regno`),
  UNIQUE KEY `email` (`email`),
  KEY `idx_user_type` (`user_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 2. HOME SCREEN CONTENT (Marquee & Sliders)
-- ------------------------------------------------------------
CREATE TABLE `marquee_announcements` (
  `marquee_id` int(11) NOT NULL AUTO_INCREMENT,
  `text_content` varchar(255) NOT NULL,
  `display_priority` int(11) DEFAULT 1,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`marquee_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `intro_media_slider` (
  `slider_id` int(11) NOT NULL AUTO_INCREMENT,
  `media_type` enum('image','video') NOT NULL DEFAULT 'image',
  `media_url` varchar(255) NOT NULL,
  `thumbnail_url` varchar(255) DEFAULT NULL,
  `title_caption` varchar(100) DEFAULT NULL,
  `display_order` int(11) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`slider_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 3. COMMITTEES & MENTORS
-- ------------------------------------------------------------
CREATE TABLE `committees` (
  `committee_id` int(11) NOT NULL AUTO_INCREMENT,
  `committee_name` varchar(100) NOT NULL,
  `icon_url` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`committee_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `committee_members` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `committee_id` int(11) DEFAULT NULL,
  `asso_id` varchar(50) DEFAULT NULL,
  `academic_year` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_committee_member_asso` FOREIGN KEY (`asso_id`) REFERENCES `master` (`asso_id`) ON DELETE CASCADE,
  CONSTRAINT `fk_committee_id` FOREIGN KEY (`committee_id`) REFERENCES `committees` (`committee_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- association_mentors: stores mentor role assignments with academic year
CREATE TABLE `association_mentors` (
  `mentor_id` int(11) NOT NULL AUTO_INCREMENT,
  `asso_id` varchar(50) DEFAULT NULL,
  `position_title` varchar(100) DEFAULT NULL,
  `display_order` int(11) DEFAULT 0,
  `academic_year` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`mentor_id`),
  CONSTRAINT `fk_mentor_asso` FOREIGN KEY (`asso_id`) REFERENCES `master` (`asso_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 4. ACTIVITIES & CHIEF GUESTS
-- ------------------------------------------------------------
CREATE TABLE `activities` (
  `activity_id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `event_date` date DEFAULT NULL,
  `venue` varchar(255) DEFAULT NULL,
  `academic_year` varchar(20) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `banner_url` varchar(255) DEFAULT NULL,
  `report_title` varchar(255) DEFAULT NULL,
  `report_pdf_url` varchar(255) DEFAULT NULL,
  `has_report` tinyint(1) DEFAULT 0,
  PRIMARY KEY (`activity_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `chief_guests` (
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
  `alumni_batch` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`guest_id`),
  CONSTRAINT `fk_guest_activity` FOREIGN KEY (`activity_id`) REFERENCES `activities` (`activity_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 5. PLACEMENTS, AWARDS & TESTIMONIALS
-- ------------------------------------------------------------
CREATE TABLE `placements` (
  `placement_id` int(11) NOT NULL AUTO_INCREMENT,
  `asso_id` varchar(50) DEFAULT NULL,
  `company_name` varchar(150) DEFAULT NULL,
  `role` varchar(150) DEFAULT NULL,
  `location` varchar(150) DEFAULT NULL,
  `academic_year` varchar(20) DEFAULT NULL,
  `is_featured` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`placement_id`),
  CONSTRAINT `fk_placement_asso` FOREIGN KEY (`asso_id`) REFERENCES `master` (`asso_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `awards` (
  `award_id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `achievement_date` date DEFAULT NULL,
  `academic_year` varchar(20) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `award_img_url` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`award_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `testimonials` (
  `testimonial_id` int(11) NOT NULL AUTO_INCREMENT,
  `asso_id` varchar(50) DEFAULT NULL,
  `quote` text NOT NULL,
  `is_featured` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`testimonial_id`),
  CONSTRAINT `fk_testimonial_asso` FOREIGN KEY (`asso_id`) REFERENCES `master` (`asso_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 6. GALLERY & ANNOUNCEMENTS
-- ------------------------------------------------------------
CREATE TABLE `announcements` (
  `announcement_id` int(11) NOT NULL AUTO_INCREMENT,
  `category` enum('Important','Event','Academic','Career') NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `posted_date` date DEFAULT NULL,
  `icon_type` varchar(50) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`announcement_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `gallery` (
  `media_id` int(11) NOT NULL AUTO_INCREMENT,
  `media_type` enum('image','video') NOT NULL DEFAULT 'image',
  `file_url` varchar(255) NOT NULL,
  `thumbnail_url` varchar(255) DEFAULT NULL,
  `academic_year` varchar(20) DEFAULT NULL,
  `category` varchar(50) DEFAULT NULL,
  `caption` varchar(255) DEFAULT NULL,
  `uploaded_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`media_id`),
  KEY `idx_media_type` (`media_type`),
  KEY `idx_gallery_year` (`academic_year`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 7. CONTACT FORM
-- ------------------------------------------------------------
CREATE TABLE `contact_submissions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `mobile` varchar(20) DEFAULT NULL,
  `reason_type` varchar(100) DEFAULT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `submitted_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

COMMIT;