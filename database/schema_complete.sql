-- ============================================================================
-- ASTRA 2026 — Complete Unified Database Schema & Safe Migration
-- Target DB : u671259361_Astra2k26 (Hostinger MySQL / MariaDB)
-- Charset   : utf8mb4 / utf8mb4_unicode_ci
-- Safe to run multiple times (idempotent CREATE IF NOT EXISTS + guarded seeds)
-- ============================================================================

SET NAMES utf8mb4;
SET time_zone = '+00:00';

-- 1. Core Master Members (existing table preserved)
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
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`asso_id`),
  UNIQUE KEY `regno` (`regno`),
  UNIQUE KEY `email` (`email`),
  KEY `idx_user_type` (`user_type`),
  KEY `idx_batch` (`batch`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Admin / Staff Users (existing table preserved)
CREATE TABLE IF NOT EXISTS `users` (
  `user_id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `role` enum('admin','staff') DEFAULT 'staff',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Association Mentors (existing table preserved)
CREATE TABLE IF NOT EXISTS `association_mentors` (
  `mentor_id` int(11) NOT NULL AUTO_INCREMENT,
  `asso_id` varchar(50) DEFAULT NULL,
  `position_title` varchar(100) DEFAULT NULL,
  `display_order` int(11) DEFAULT 0,
  `academic_year` varchar(20) DEFAULT '',
  PRIMARY KEY (`mentor_id`),
  KEY `fk_mentor_asso` (`asso_id`),
  CONSTRAINT `fk_mentor_asso` FOREIGN KEY (`asso_id`) REFERENCES `master` (`asso_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Committees (existing table preserved)
CREATE TABLE IF NOT EXISTS `committees` (
  `committee_id` int(11) NOT NULL AUTO_INCREMENT,
  `committee_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `icon_url` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`committee_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Committee Members (enhanced with role & year_of_study)
CREATE TABLE IF NOT EXISTS `committee_members` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `committee_id` int(11) DEFAULT NULL,
  `asso_id` varchar(50) DEFAULT NULL,
  `academic_year` varchar(20) DEFAULT NULL,
  `role` varchar(100) DEFAULT 'Member',
  `year_of_study` varchar(30) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_committee_member` (`asso_id`),
  KEY `idx_cm_committee_year` (`committee_id`, `academic_year`),
  CONSTRAINT `fk_committee_member` FOREIGN KEY (`asso_id`) REFERENCES `master` (`asso_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Activities (enhanced with structured JSON schedule/highlights/report)
CREATE TABLE IF NOT EXISTS `activities` (
  `activity_id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `event_date` date DEFAULT NULL,
  `venue` varchar(255) DEFAULT NULL,
  `academic_year` varchar(20) DEFAULT NULL,
  `chief_guest_name` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `banner_url` varchar(255) DEFAULT NULL,
  `report_title` varchar(255) DEFAULT NULL,
  `report_pdf_url` varchar(255) DEFAULT NULL,
  `report_content` longtext DEFAULT NULL,
  `event_schedule` json DEFAULT NULL,
  `event_highlights` json DEFAULT NULL,
  `has_report` tinyint(1) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`activity_id`),
  KEY `idx_activity_year` (`academic_year`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. Chief Guests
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
  `alumni_batch` varchar(50) DEFAULT NULL,
  `about` text DEFAULT NULL,
  PRIMARY KEY (`guest_id`),
  KEY `fk_guest_activity` (`activity_id`),
  KEY `idx_guest_year` (`academic_year`),
  CONSTRAINT `fk_guest_activity` FOREIGN KEY (`activity_id`) REFERENCES `activities` (`activity_id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. Announcements
CREATE TABLE IF NOT EXISTS `announcements` (
  `announcement_id` int(11) NOT NULL AUTO_INCREMENT,
  `category` enum('Important','Event','Academic','Career') NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `posted_date` date DEFAULT NULL,
  `icon_type` varchar(50) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`announcement_id`),
  KEY `idx_ann_active_date` (`is_active`, `posted_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 9. Marquee / Ticker Announcements
CREATE TABLE IF NOT EXISTS `marquee_announcements` (
  `marquee_id` int(11) NOT NULL AUTO_INCREMENT,
  `text_content` varchar(255) NOT NULL,
  `display_priority` int(11) DEFAULT 1,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`marquee_id`),
  KEY `idx_marquee_active` (`is_active`, `display_priority`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 10. Awards & Achievements (enhanced with batch & event label)
CREATE TABLE IF NOT EXISTS `awards` (
  `award_id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `achievement_date` date DEFAULT NULL,
  `event_date_label` varchar(100) DEFAULT NULL,
  `academic_year` varchar(20) DEFAULT NULL,
  `batch` varchar(100) DEFAULT NULL,
  `role_label` varchar(120) DEFAULT NULL,
  `category` varchar(80) DEFAULT 'Achievement',
  `description` text DEFAULT NULL,
  `award_img_url` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`award_id`),
  KEY `idx_award_year` (`academic_year`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 11. Placements
CREATE TABLE IF NOT EXISTS `placements` (
  `placement_id` int(11) NOT NULL AUTO_INCREMENT,
  `asso_id` varchar(50) DEFAULT NULL,
  `company_name` varchar(150) DEFAULT NULL,
  `company_logo_url` varchar(255) DEFAULT NULL,
  `role` varchar(150) DEFAULT NULL,
  `location` varchar(150) DEFAULT NULL,
  `academic_year` varchar(20) DEFAULT NULL,
  `package_info` varchar(80) DEFAULT NULL,
  `is_featured` tinyint(1) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`placement_id`),
  KEY `fk_placement_asso` (`asso_id`),
  KEY `idx_placement_year` (`academic_year`),
  CONSTRAINT `fk_placement_asso` FOREIGN KEY (`asso_id`) REFERENCES `master` (`asso_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 12. Gallery
CREATE TABLE IF NOT EXISTS `gallery` (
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

-- 13. Intro Media Slider
CREATE TABLE IF NOT EXISTS `intro_media_slider` (
  `slider_id` int(11) NOT NULL AUTO_INCREMENT,
  `media_type` enum('image','video') NOT NULL DEFAULT 'image',
  `media_url` varchar(255) NOT NULL,
  `thumbnail_url` varchar(255) DEFAULT NULL,
  `title_caption` varchar(150) DEFAULT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `display_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`slider_id`),
  KEY `idx_slider_active_order` (`is_active`, `display_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 14. Testimonials
CREATE TABLE IF NOT EXISTS `testimonials` (
  `testimonial_id` int(11) NOT NULL AUTO_INCREMENT,
  `asso_id` varchar(50) DEFAULT NULL,
  `company_name` varchar(150) DEFAULT NULL,
  `company_logo_url` varchar(255) DEFAULT NULL,
  `role` varchar(150) DEFAULT NULL,
  `quote` text NOT NULL,
  `is_featured` tinyint(1) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`testimonial_id`),
  KEY `fk_testimonial_asso` (`asso_id`),
  CONSTRAINT `fk_testimonial_asso` FOREIGN KEY (`asso_id`) REFERENCES `master` (`asso_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 15. Contact Submissions (enhanced with status workflow)
CREATE TABLE IF NOT EXISTS `contact_submissions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `mobile` varchar(20) DEFAULT NULL,
  `reason_type` varchar(100) DEFAULT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `status` enum('new','read','replied') NOT NULL DEFAULT 'new',
  `submitted_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_contact_status` (`status`, `submitted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 16. NEW — Partners & Collaborators (was missing from SQL dump!)
CREATE TABLE IF NOT EXISTS `partners` (
  `partner_id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `logo_url` varchar(255) DEFAULT NULL,
  `website_url` varchar(255) DEFAULT NULL,
  `type` enum('academic','industry','sponsor') NOT NULL DEFAULT 'academic',
  `display_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`partner_id`),
  KEY `idx_partner_type_active` (`type`, `is_active`, `display_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 17. NEW — Unified Question Bank (from questionbank/ PHP module)
-- Mobile app STRICTLY queries graduation='UG' AND course LIKE '%C.A%' / 'BCA'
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
  KEY `idx_qp_lookup` (`graduation`, `course`, `semester`, `year`),
  KEY `idx_qp_active` (`is_active`, `year`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 18. NEW — Social Media Links (managed in CRM, reflected live in mobile app)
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

-- 19. NEW — App Settings (About, History, Vision, Mission, Contact Info, URLs)
CREATE TABLE IF NOT EXISTS `app_settings` (
  `setting_key` varchar(80) NOT NULL,
  `setting_value` longtext DEFAULT NULL,
  `setting_group` varchar(50) NOT NULL DEFAULT 'general',
  `label` varchar(120) DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- Seed Default App Settings (INSERT IGNORE preserves any CRM edits)
-- ============================================================================
INSERT IGNORE INTO `app_settings` (`setting_key`, `setting_value`, `setting_group`, `label`) VALUES
('app_title', 'ASTRA Association', 'general', 'App Display Title'),
('app_tagline', 'Association of Strategic Tech Research & Algorithm', 'general', 'App Tagline'),
('department_name', 'Department of Computer Applications (BCA)', 'general', 'Department Name'),
('college_name', 'Government Arts and Science College, Palkulam', 'contact', 'College Name'),
('college_address', 'Government Arts and Science College, Palkulam, Agastheeswaram Taluk, Variyoor Post, Kanyakumari District - 629401.', 'contact', 'College Address'),
('college_landmark', 'Near Vattakottai, Tamil Nadu, India', 'contact', 'Landmark'),
('college_phone', '04652-263507', 'contact', 'Phone Number'),
('college_email', 'gasckk01@gmail.com', 'contact', 'Official Email'),
('college_map_url', 'https://maps.app.goo.gl/8k5ou56MRVynp4WHA?g_st=aw', 'contact', 'Google Maps URL'),
('website_url', 'https://asca.gasckk.org.in/', 'links', 'Association Website URL'),
('library_url', 'https://gasckk.org.in/', 'links', 'College / Library URL'),
('history_title', 'A Legacy of Excellence', 'about', 'Our History Title'),
('history_body', 'Established with a commitment to academic distinction, our institution has a rich history of fostering innovation, nurturing talent, and shaping leaders across diverse fields of computer applications for decades.', 'about', 'Our History Content'),
('vision_title', 'Customizing Futures', 'about', 'Our Vision Title'),
('vision_body', 'Our vision is to be a transformative force in education, empowering BCA students to customize their futures with cutting-edge technical skills, a global perspective, and a passion for lifelong learning.', 'about', 'Our Vision Content'),
('mission_title', 'A Mission of Empowerment', 'about', 'Our Mission Title'),
('mission_body', 'We are on a mission to deliver a holistic educational experience that combines rigorous academics with ethical principles, preparing our students to contribute meaningfully to society and excel in the tech industry.', 'about', 'Our Mission Content'),
('about_astra_p1', 'Association of Strategic Tech Research & Algorithm (ASTRA) is an integral part of the BCA Department, committed to promoting both academic and administrative excellence among students. The association serves as a platform for students to enhance their skills, explore opportunities, and actively participate in technical and professional activities.', 'about', 'About ASTRA Paragraph 1'),
('about_astra_p2', 'At ASTRA, we follow a structured 3-Tier System that ensures efficient organization and smooth execution of events. Outgoing students take on leadership roles as Event Organizers, guided by the Organizing Secretary and supported by the Organizing Committee Members and esteemed faculty of the department.', 'about', 'About ASTRA Paragraph 2');

-- Seed Social Links
INSERT IGNORE INTO `social_links` (`platform`, `handle`, `url`, `icon_key`, `action_label`, `display_order`, `is_active`) VALUES
('Instagram', '@asca629401', 'https://www.instagram.com/asca629401?igsh=MThyNnN0djhuNGhhZg==', 'instagram', 'Follow', 1, 1),
('LinkedIn', 'ASCA Palkulam', 'https://www.linkedin.com/in/asca-paulkulam-b7a54b378', 'linkedin', 'Connect', 2, 1),
('X (Twitter)', '@asca_paulkulam', 'https://x.com/asca_paulkulam?t=FMNkwBwdvC1uGduF6KsxOQ&s=08', 'x', 'Follow', 3, 1),
('Facebook', 'ASCA Palkulam', 'https://www.facebook.com/share/1FfWn52QwQ/', 'facebook', 'Follow', 4, 1),
('YouTube', '@asca_palkulam', 'https://youtube.com/@asca_palkulam', 'youtube', 'Subscribe', 5, 1);

-- Seed Partners
INSERT IGNORE INTO `partners` (`partner_id`, `name`, `logo_url`, `website_url`, `type`, `display_order`, `is_active`) VALUES
(1, 'Infosys', NULL, 'https://www.infosys.com', 'industry', 1, 1),
(2, 'Naan Mudhalvan', NULL, 'https://naanmudhalvan.tn.gov.in', 'academic', 2, 1),
(3, 'TN Skills', NULL, 'https://www.tnskill.tn.gov.in', 'academic', 3, 1),
(4, 'Tata Consultancy Services', NULL, 'https://www.tcs.com', 'industry', 4, 1),
(5, 'Zoho Corporation', NULL, 'https://www.zoho.com', 'industry', 5, 1),
(6, 'Oracle Academy', NULL, 'https://academy.oracle.com', 'academic', 6, 1),
(7, 'Palnar Transmedia', NULL, 'https://www.palnar.com', 'industry', 7, 1),
(8, 'Foxconn India', NULL, 'https://www.foxconn.com', 'industry', 8, 1);
