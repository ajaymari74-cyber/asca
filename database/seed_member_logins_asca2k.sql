-- ============================================================================
-- ASCA — Common Member Login Seed (Password set ONLY in DB, NEVER shown in app UI)
-- Plus Activities Enhancements (invitation_url + report_gallery) & Brand Logos v1->v2->v3(Main)
-- Safe to run multiple times on Hostinger phpMyAdmin (u671259361_Astra2k26)
-- ============================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- 1. Ensure login columns exist on `master`
ALTER TABLE `master`
  ADD COLUMN IF NOT EXISTS `password_hash` varchar(255) DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `is_login_enabled` tinyint(1) NOT NULL DEFAULT 0,
  ADD COLUMN IF NOT EXISTS `last_login_at` timestamp NULL DEFAULT NULL;

-- 2. Enable login & set bcrypt hash of common password for ALL Students, Staff & Alumni
-- (Uses bcrypt cost=10 generated via bcryptjs)
UPDATE `master`
SET `password_hash` = '$2a$10$tpKeG1Eibmk/qUONp604AemKWvz4Xpc1kQ5xlYyIguaBwuLT2cRlG',
    `is_login_enabled` = 1;

-- 3. Add Activity Invitation & Report Gallery columns to `activities`
ALTER TABLE `activities`
  ADD COLUMN IF NOT EXISTS `chief_guest_name` varchar(255) DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `invitation_url` varchar(255) DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `report_gallery` longtext DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `report_content` longtext DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `event_schedule` longtext DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `event_highlights` longtext DEFAULT NULL;

-- 4. Brand Logo Evolution Table (v1 Start -> v2 Renamed -> v3 Main Final Logo)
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

DELETE FROM `brand_logos`;
INSERT INTO `brand_logos` (`version_label`, `title`, `description`, `logo_url`, `is_main`, `display_order`, `is_active`) VALUES
('v1',   'Founding Association Logo', 'Original logo used when the association first started', 'uploads/logos/asca_v1.png', 0, 1, 1),
('v2',   'Renamed Association Logo',  'Updated emblem introduced with the association name change', 'uploads/logos/gasccakk_v2.png', 0, 2, 1),
('v3',   'ASCA Official Main Logo',   'Final official logo for ASCA — Association of Computer Application', 'assets/ASCA_logo.png', 1, 3, 1);

-- 5. Sync main_logo_url & app branding settings
INSERT INTO `app_settings` (`setting_key`, `setting_value`, `setting_group`, `label`) VALUES
('app_title', 'ASCA', 'general', 'App Short Title'),
('app_full_name', 'ASCA — Association of Computer Application', 'general', 'Full Association Name'),
('app_tagline', 'Association of Computer Application', 'general', 'App Tagline'),
('main_logo_url', 'assets/ASCA_logo.png', 'branding', 'Main Association Logo')
ON DUPLICATE KEY UPDATE `setting_value` = VALUES(`setting_value`);

SET FOREIGN_KEY_CHECKS = 1;
-- Done! Every member (ASCA ID or Register No.) can now sign in.
