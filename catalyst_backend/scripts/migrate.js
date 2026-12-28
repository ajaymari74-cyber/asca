'use strict';

// Idempotent DB Migration Runner for Hostinger MySQL (u671259361_Astra2k26)
// Preserves ALL existing data; safely creates missing tables, columns, indexes, and default seeds.

require('dotenv').config();
const { pool, query } = require('../src/config/db');

async function hasColumn(table, column) {
  const rows = await query(
    `SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS
     WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ? LIMIT 1`,
    [table, column]
  );
  return rows.length > 0;
}

async function addColumnIfMissing(table, column, definition) {
  if (!(await hasColumn(table, column))) {
    await pool.query(`ALTER TABLE \`${table}\` ADD COLUMN \`${column}\` ${definition}`);
    console.log(`  [+] Added column ${table}.${column}`);
  } else {
    console.log(`  [=] Column exists ${table}.${column}`);
  }
}

async function run() {
  console.log('🔌 Connecting to Hostinger MySQL:', process.env.DB_HOST || 'srv1002.hstgr.io', '/', process.env.DB_NAME || 'u671259361_Astra2k26');

  // 1. Create missing tables
  await pool.query(`
    CREATE TABLE IF NOT EXISTS \`partners\` (
      \`partner_id\` int(11) NOT NULL AUTO_INCREMENT,
      \`name\` varchar(150) NOT NULL,
      \`logo_url\` varchar(255) DEFAULT NULL,
      \`website_url\` varchar(255) DEFAULT NULL,
      \`type\` enum('academic','industry','sponsor') NOT NULL DEFAULT 'academic',
      \`display_order\` int(11) DEFAULT 0,
      \`is_active\` tinyint(1) DEFAULT 1,
      \`created_at\` timestamp NULL DEFAULT current_timestamp(),
      PRIMARY KEY (\`partner_id\`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
  `);

  await pool.query(`
    CREATE TABLE IF NOT EXISTS \`question_papers\` (
      \`paper_id\` int(11) NOT NULL AUTO_INCREMENT,
      \`graduation\` enum('UG','PG') NOT NULL DEFAULT 'UG',
      \`course\` varchar(150) NOT NULL,
      \`semester\` varchar(30) NOT NULL,
      \`year\` int(11) NOT NULL,
      \`subject_code\` varchar(50) NOT NULL,
      \`paper_type\` varchar(80) NOT NULL DEFAULT 'Core',
      \`subject_name\` varchar(255) NOT NULL,
      \`file_link\` varchar(500) NOT NULL,
      \`is_active\` tinyint(1) NOT NULL DEFAULT 1,
      \`created_at\` timestamp NULL DEFAULT current_timestamp(),
      \`updated_at\` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
      PRIMARY KEY (\`paper_id\`),
      UNIQUE KEY \`uniq_paper\` (\`graduation\`, \`course\`, \`semester\`, \`year\`, \`subject_code\`),
      KEY \`idx_qp_lookup\` (\`graduation\`, \`course\`, \`semester\`, \`year\`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
  `);

  await pool.query(`
    CREATE TABLE IF NOT EXISTS \`social_links\` (
      \`social_id\` int(11) NOT NULL AUTO_INCREMENT,
      \`platform\` varchar(80) NOT NULL,
      \`handle\` varchar(120) DEFAULT NULL,
      \`url\` varchar(500) NOT NULL,
      \`icon_key\` varchar(50) NOT NULL DEFAULT 'globe',
      \`action_label\` varchar(40) NOT NULL DEFAULT 'Open',
      \`display_order\` int(11) DEFAULT 0,
      \`is_active\` tinyint(1) DEFAULT 1,
      PRIMARY KEY (\`social_id\`),
      UNIQUE KEY \`uniq_platform\` (\`platform\`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
  `);

  await pool.query(`
    CREATE TABLE IF NOT EXISTS \`app_settings\` (
      \`setting_key\` varchar(80) NOT NULL,
      \`setting_value\` longtext DEFAULT NULL,
      \`setting_group\` varchar(50) NOT NULL DEFAULT 'general',
      \`label\` varchar(120) DEFAULT NULL,
      \`updated_at\` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
      PRIMARY KEY (\`setting_key\`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
  `);

  console.log('  [✓] Ensured partners, question_papers, social_links, app_settings tables');

  // 2. Enhance existing tables safely
  await addColumnIfMissing('committees', 'description', 'TEXT DEFAULT NULL');
  await addColumnIfMissing('committee_members', 'role', "VARCHAR(100) DEFAULT 'Member'");
  await addColumnIfMissing('committee_members', 'year_of_study', 'VARCHAR(30) DEFAULT NULL');
  await addColumnIfMissing('activities', 'chief_guest_name', 'VARCHAR(255) DEFAULT NULL');
  await addColumnIfMissing('activities', 'report_content', 'LONGTEXT DEFAULT NULL');
  await addColumnIfMissing('activities', 'event_schedule', 'TEXT DEFAULT NULL');
  await addColumnIfMissing('activities', 'event_highlights', 'TEXT DEFAULT NULL');
  await addColumnIfMissing('awards', 'event_date_label', 'VARCHAR(100) DEFAULT NULL');
  await addColumnIfMissing('awards', 'batch', 'VARCHAR(100) DEFAULT NULL');
  await addColumnIfMissing('awards', 'role_label', 'VARCHAR(120) DEFAULT NULL');
  await addColumnIfMissing('awards', 'category', "VARCHAR(80) DEFAULT 'Achievement'");
  await addColumnIfMissing('placements', 'company_logo_url', 'VARCHAR(255) DEFAULT NULL');
  await addColumnIfMissing('placements', 'package_info', 'VARCHAR(80) DEFAULT NULL');
  await addColumnIfMissing('chief_guests', 'about', 'TEXT DEFAULT NULL');
  await addColumnIfMissing('testimonials', 'company_name', 'VARCHAR(150) DEFAULT NULL');
  await addColumnIfMissing('testimonials', 'company_logo_url', 'VARCHAR(255) DEFAULT NULL');
  await addColumnIfMissing('testimonials', 'role', 'VARCHAR(150) DEFAULT NULL');
  await addColumnIfMissing('contact_submissions', 'status', "ENUM('new','read','replied') NOT NULL DEFAULT 'new'");
  await addColumnIfMissing('intro_media_slider', 'subtitle', 'VARCHAR(255) DEFAULT NULL');

  // 3. Seed defaults (INSERT IGNORE preserves existing edits)
  const settingsSeeds = [
    ['app_title', 'ASTRA Association', 'general', 'App Display Title'],
    ['app_tagline', 'Association of Strategic Tech Research & Algorithm', 'general', 'App Tagline'],
    ['department_name', 'Department of Computer Applications (BCA)', 'general', 'Department Name'],
    ['college_name', 'Government Arts and Science College, Palkulam', 'contact', 'College Name'],
    ['college_address', 'Government Arts and Science College, Palkulam, Agastheeswaram Taluk, Variyoor Post, Kanyakumari District - 629401.', 'contact', 'College Address'],
    ['college_landmark', 'Near Vattakottai, Tamil Nadu, India', 'contact', 'Landmark'],
    ['college_phone', '04652-263507', 'contact', 'Phone Number'],
    ['college_email', 'gasckk01@gmail.com', 'contact', 'Official Email'],
    ['college_map_url', 'https://maps.app.goo.gl/8k5ou56MRVynp4WHA?g_st=aw', 'contact', 'Google Maps URL'],
    ['website_url', 'https://asca.gasckk.org.in/', 'links', 'Association Website URL'],
    ['library_url', 'https://gasckk.org.in/', 'links', 'College / Library URL'],
    ['history_title', 'A Legacy of Excellence', 'about', 'Our History Title'],
    ['history_body', 'Established with a commitment to academic distinction, our institution has a rich history of fostering innovation, nurturing talent, and shaping leaders across diverse fields of computer applications for decades.', 'about', 'Our History Content'],
    ['vision_title', 'Customizing Futures', 'about', 'Our Vision Title'],
    ['vision_body', 'Our vision is to be a transformative force in education, empowering BCA students to customize their futures with cutting-edge technical skills, a global perspective, and a passion for lifelong learning.', 'about', 'Our Vision Content'],
    ['mission_title', 'A Mission of Empowerment', 'about', 'Our Mission Title'],
    ['mission_body', 'We are on a mission to deliver a holistic educational experience that combines rigorous academics with ethical principles, preparing our students to contribute meaningfully to society and excel in the tech industry.', 'about', 'Our Mission Content'],
    ['about_astra_p1', 'Association of Strategic Tech Research & Algorithm (ASTRA) is an integral part of the BCA Department, committed to promoting both academic and administrative excellence among students. The association serves as a platform for students to enhance their skills, explore opportunities, and actively participate in technical and professional activities.', 'about', 'About ASTRA Paragraph 1'],
    ['about_astra_p2', 'At ASTRA, we follow a structured 3-Tier System that ensures efficient organization and smooth execution of events. Outgoing students take on leadership roles as Event Organizers, guided by the Organizing Secretary and supported by the Organizing Committee Members and esteemed faculty of the department.', 'about', 'About ASTRA Paragraph 2'],
  ];

  for (const s of settingsSeeds) {
    await query('INSERT IGNORE INTO app_settings (setting_key, setting_value, setting_group, label) VALUES (?, ?, ?, ?)', s);
  }

  const socialSeeds = [
    ['Instagram', '@asca629401', 'https://www.instagram.com/asca629401?igsh=MThyNnN0djhuNGhhZg==', 'instagram', 'Follow', 1, 1],
    ['LinkedIn', 'ASCA Palkulam', 'https://www.linkedin.com/in/asca-paulkulam-b7a54b378', 'linkedin', 'Connect', 2, 1],
    ['X (Twitter)', '@asca_paulkulam', 'https://x.com/asca_paulkulam?t=FMNkwBwdvC1uGduF6KsxOQ&s=08', 'x', 'Follow', 3, 1],
    ['Facebook', 'ASCA Palkulam', 'https://www.facebook.com/share/1FfWn52QwQ/', 'facebook', 'Follow', 4, 1],
    ['YouTube', '@asca_palkulam', 'https://youtube.com/@asca_palkulam', 'youtube', 'Subscribe', 5, 1],
  ];
  for (const s of socialSeeds) {
    await query('INSERT IGNORE INTO social_links (platform, handle, url, icon_key, action_label, display_order, is_active) VALUES (?, ?, ?, ?, ?, ?, ?)', s);
  }

  const partnerSeeds = [
    ['Infosys', 'https://www.infosys.com', 'industry', 1, 1],
    ['Naan Mudhalvan', 'https://naanmudhalvan.tn.gov.in', 'academic', 2, 1],
    ['TN Skills', 'https://www.tnskill.tn.gov.in', 'academic', 3, 1],
    ['Tata Consultancy Services', 'https://www.tcs.com', 'industry', 4, 1],
    ['Zoho Corporation', 'https://www.zoho.com', 'industry', 5, 1],
    ['Oracle Academy', 'https://academy.oracle.com', 'academic', 6, 1],
    ['Palnar Transmedia', 'https://www.palnar.com', 'industry', 7, 1],
    ['Foxconn India', 'https://www.foxconn.com', 'industry', 8, 1],
  ];
  const [{ cnt: existingPartners }] = await query('SELECT COUNT(*) AS cnt FROM partners');
  if (Number(existingPartners) === 0) {
    for (const p of partnerSeeds) {
      await query('INSERT INTO partners (name, website_url, type, display_order, is_active) VALUES (?, ?, ?, ?, ?)', p);
    }
    console.log('  [+] Seeded default partners');
  }

  const [{ cnt: tableCount }] = await query(
    'SELECT COUNT(*) AS cnt FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA = DATABASE()'
  );
  console.log(`✅ Migration completed! Total tables in database: ${tableCount}`);
}

run()
  .catch((err) => {
    console.error('❌ Migration failed:', err.message);
    process.exitCode = 1;
  })
  .finally(() => pool.end());
