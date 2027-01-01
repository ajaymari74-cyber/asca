-- ============================================================================
-- ASCA — Restore ALL Removed Local Assets to Database (API-driven!)
-- After uploading folders from `removed_local_assets/` via CRM -> File & Media Manager:
--   removed_local_assets/images/2021..2024_img*.png -> uploads/gallery/<year>/
--   removed_local_assets/images/<committee>.png     -> uploads/committees/
--   removed_local_assets/images/<faculty>.png       -> uploads/members/
--   removed_local_assets/images/<guest>.png         -> uploads/chief_guests/
--   removed_local_assets/partners/*.png             -> uploads/partners/
--   removed_local_assets/testimonials/*.png         -> uploads/testimonials/
--   removed_local_assets/videos/*                   -> uploads/videos/
--   removed_local_assets/images/{asca,gasccakk,astra}.png -> uploads/logos/
-- Run this SQL once in Hostinger phpMyAdmin (u671259361_Astra2k26).
-- ============================================================================

SET NAMES utf8mb4;

-- 1. All 15 Committee Icons
UPDATE `committees` SET `icon_url` = 'uploads/committees/organising.png'        WHERE `committee_id` = 1;
UPDATE `committees` SET `icon_url` = 'uploads/committees/hospitality.png'       WHERE `committee_id` = 2;
UPDATE `committees` SET `icon_url` = 'uploads/committees/kolam.png'             WHERE `committee_id` = 3;
UPDATE `committees` SET `icon_url` = 'uploads/committees/reception.png'         WHERE `committee_id` = 4;
UPDATE `committees` SET `icon_url` = 'uploads/committees/stagedecoration.png'   WHERE `committee_id` = 5;
UPDATE `committees` SET `icon_url` = 'uploads/committees/stagearrangement.png'  WHERE `committee_id` = 6;
UPDATE `committees` SET `icon_url` = 'uploads/committees/seating.png'           WHERE `committee_id` = 7;
UPDATE `committees` SET `icon_url` = 'uploads/committees/audiovisual.png'       WHERE `committee_id` = 8;
UPDATE `committees` SET `icon_url` = 'uploads/committees/tearefreshment.png'    WHERE `committee_id` = 9;
UPDATE `committees` SET `icon_url` = 'uploads/committees/foodserving.png'       WHERE `committee_id` = 10;
UPDATE `committees` SET `icon_url` = 'uploads/committees/purchase.png'          WHERE `committee_id` = 11;
UPDATE `committees` SET `icon_url` = 'uploads/committees/finance.png'           WHERE `committee_id` = 12;
UPDATE `committees` SET `icon_url` = 'uploads/committees/prizedistribution.png' WHERE `committee_id` = 13;
UPDATE `committees` SET `icon_url` = 'uploads/committees/eventorganisation.png' WHERE `committee_id` = 14;
UPDATE `committees` SET `icon_url` = 'uploads/committees/masterceremony.png'    WHERE `committee_id` = 15;

-- 2. Faculty Mentor Photos
UPDATE `master` SET `img_url` = 'uploads/members/pradeesh.png'  WHERE `asso_id` = 'ASCA_AP_SP';
UPDATE `master` SET `img_url` = 'uploads/members/vinurajan.png' WHERE `asso_id` = 'ASCA_AP_IVR';
UPDATE `master` SET `img_url` = 'uploads/members/josesir.png'   WHERE `asso_id` = 'ASCA_TAP_TJBJ';
UPDATE `master` SET `img_url` = 'uploads/members/vasanthi.png'  WHERE `asso_id` = 'ASCA_TAP_PV';
UPDATE `master` SET `img_url` = 'uploads/members/meenakshi.png' WHERE `asso_id` = 'ASCA_TAP_CM';
UPDATE `master` SET `img_url` = 'uploads/members/sharmila.png'  WHERE `asso_id` = 'ASCA_TAP_DS';

-- 3. Brand Logo Evolution (v1 -> v2 -> v3 Main)
DELETE FROM `brand_logos`;
INSERT INTO `brand_logos` (`version_label`, `title`, `description`, `logo_url`, `is_main`, `display_order`, `is_active`) VALUES
('v1', 'Founding Association Logo', 'Original emblem at association founding', 'uploads/logos/astra.png', 0, 1, 1),
('v2', 'GASCKK Renamed Logo',       'Updated emblem after department renaming', 'uploads/logos/gasccakk.png', 0, 2, 1),
('v3', 'ASCA Official Main Logo',   'Final official logo for ASCA — Association of Computer Application', 'assets/ASCA_logo.png', 1, 3, 1);

-- 4. Intro Media Slider (Video + Posters)
INSERT INTO `intro_media_slider` (`media_type`, `media_url`, `thumbnail_url`, `title_caption`, `display_order`, `is_active`) VALUES
('video', 'uploads/videos/introvideo.mp4', 'uploads/videos/img1.jpg', 'ASCA Official Introduction Film', 1, 1),
('image', 'uploads/videos/img1.jpg',       'uploads/videos/img1.jpg', 'Department of Computer Applications Highlights', 2, 1),
('image', 'uploads/videos/img2.jpg',       'uploads/videos/img2.jpg', 'ASCA Annual Association Celebrations', 3, 1);

-- 5. Partners Logos
INSERT INTO `partners` (`name`, `logo_url`, `website_url`, `type`, `display_order`, `is_active`) VALUES
('Infosys',    'uploads/partners/Infosys_logo.png', 'https://www.infosys.com/', 'Industry', 1, 1),
('TCS',        'uploads/partners/TCSlogo.png',      'https://www.tcs.com/',     'Industry', 2, 1),
('Zoho',       'uploads/partners/ZOHO_logo.png',    'https://www.zoho.com/',    'Industry', 3, 1),
('Oracle',     'uploads/partners/oracle_logo.png',  'https://www.oracle.com/',  'Industry', 4, 1),
('Foxconn',    'uploads/partners/foxconn.png',      'https://www.foxconn.com/', 'Industry', 5, 1),
('Palnar',     'uploads/partners/Palnar-logo.png',  'https://www.palnar.com/',  'Industry', 6, 1),
('TN Skills',  'uploads/partners/tnskillslogo.png', 'https://www.naanmudhalvan.tn.gov.in/', 'Training', 7, 1),
('Naan Mudhalvan', 'uploads/partners/NMtn_logo.png','https://www.naanmudhalvan.tn.gov.in/', 'Academic', 8, 1);

-- 6. Historical Gallery Photos (2021-2025 + Orientation + Web Team)
INSERT INTO `gallery` (`media_type`, `file_url`, `thumbnail_url`, `academic_year`, `category`, `caption`) VALUES
('image', 'uploads/gallery/2021-2022/2021_img1.png', NULL, '2021-2022', 'Events', 'ASCA Event 2021 — Moment 1'),
('image', 'uploads/gallery/2021-2022/2021_img2.png', NULL, '2021-2022', 'Events', 'ASCA Event 2021 — Moment 2'),
('image', 'uploads/gallery/2021-2022/2021_img3.png', NULL, '2021-2022', 'Events', 'ASCA Event 2021 — Moment 3'),
('image', 'uploads/gallery/2021-2022/2021_img4.png', NULL, '2021-2022', 'Events', 'ASCA Event 2021 — Moment 4'),
('image', 'uploads/gallery/2021-2022/2021_img5.png', NULL, '2021-2022', 'Events', 'ASCA Event 2021 — Moment 5'),
('image', 'uploads/gallery/2022-2023/2022_img1.png', NULL, '2022-2023', 'Events', 'ASCA Event 2022 — Moment 1'),
('image', 'uploads/gallery/2022-2023/2022_img2.png', NULL, '2022-2023', 'Events', 'ASCA Event 2022 — Moment 2'),
('image', 'uploads/gallery/2022-2023/2022_img3.png', NULL, '2022-2023', 'Events', 'ASCA Event 2022 — Moment 3'),
('image', 'uploads/gallery/2022-2023/2022_img4.png', NULL, '2022-2023', 'Events', 'ASCA Event 2022 — Moment 4'),
('image', 'uploads/gallery/2022-2023/2022_img5.png', NULL, '2022-2023', 'Events', 'ASCA Event 2022 — Moment 5'),
('image', 'uploads/gallery/2023-2024/2023_img1.png', NULL, '2023-2024', 'Events', 'ASCA Event 2023 — Moment 1'),
('image', 'uploads/gallery/2023-2024/2023_img2.png', NULL, '2023-2024', 'Events', 'ASCA Event 2023 — Moment 2'),
('image', 'uploads/gallery/2023-2024/2023_img3.png', NULL, '2023-2024', 'Events', 'ASCA Event 2023 — Moment 3'),
('image', 'uploads/gallery/2023-2024/2023_img4.png', NULL, '2023-2024', 'Events', 'ASCA Event 2023 — Moment 4'),
('image', 'uploads/gallery/2023-2024/2023_img5.png', NULL, '2023-2024', 'Events', 'ASCA Event 2023 — Moment 5'),
('image', 'uploads/gallery/2024-2025/2024_img1.png', NULL, '2024-2025', 'Events', 'ASCA Event 2024 — Moment 1'),
('image', 'uploads/gallery/2024-2025/2024_img2.png', NULL, '2024-2025', 'Events', 'ASCA Event 2024 — Moment 2'),
('image', 'uploads/gallery/2024-2025/2024_img3.png', NULL, '2024-2025', 'Events', 'ASCA Event 2024 — Moment 3'),
('image', 'uploads/gallery/2024-2025/2024_img4.png', NULL, '2024-2025', 'Events', 'ASCA Event 2024 — Moment 4'),
('image', 'uploads/gallery/2024-2025/2024_img5.png', NULL, '2024-2025', 'Events', 'ASCA Event 2024 — Moment 5'),
('image', 'uploads/gallery/2024-2025/orientation1.png', NULL, '2024-2025', 'Seminars', 'Orientation Program — 1'),
('image', 'uploads/gallery/2024-2025/orientation2.png', NULL, '2024-2025', 'Seminars', 'Orientation Program — 2'),
('image', 'uploads/gallery/2024-2025/orientation3.png', NULL, '2024-2025', 'Seminars', 'Orientation Program — 3'),
('image', 'uploads/gallery/2024-2025/orientation4.png', NULL, '2024-2025', 'Seminars', 'Orientation Program — 4'),
('image', 'uploads/gallery/2024-2025/weblaunch1.png',   NULL, '2024-2025', 'Campus Life', 'Website Launch — 1'),
('image', 'uploads/gallery/2024-2025/weblaunch2.png',   NULL, '2024-2025', 'Campus Life', 'Website Launch — 2'),
('image', 'uploads/gallery/2024-2025/webteam1.png',     NULL, '2024-2025', 'Campus Life', 'ASCA Web Team — 1'),
('image', 'uploads/gallery/2024-2025/webteam2.png',     NULL, '2024-2025', 'Campus Life', 'ASCA Web Team — 2');
