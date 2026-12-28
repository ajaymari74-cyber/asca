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
