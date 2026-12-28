'use strict';

const express = require('express');
const { query, qbQuery, getTableColumns } = require('../config/db');
const cache = require('../utils/cache');
const { ok, fail, buildFileUrl, safeParseJson, formatDateLabel, toIsoDate } = require('../utils/response');
const { requireAuth } = require('../middleware/auth');
const { getOptionalMember } = require('./member_auth.routes');

const router = express.Router();

// Helper: execute with graceful fallback if optional table doesn't exist yet
async function safeQuery(sql, params = [], fallback = []) {
  try {
    return await query(sql, params);
  } catch (err) {
    if (err.code === 'ER_NO_SUCH_TABLE') return fallback;
    throw err;
  }
}

async function fetchSettingsMap() {
  const rows = await safeQuery('SELECT setting_key, setting_value, setting_group, label FROM app_settings', [], []);
  const map = {};
  for (const r of rows) map[r.setting_key] = r.setting_value ?? '';
  return { map, rows };
}

async function fetchFormattedActivities({ year = null, limit = 100 } = {}) {
  const cols = await getTableColumns('activities');
  const extras = [
    cols.has('chief_guest_name') ? 'a.chief_guest_name' : 'NULL AS chief_guest_name',
    cols.has('invitation_url') ? 'a.invitation_url' : 'NULL AS invitation_url',
    cols.has('report_gallery') ? 'a.report_gallery' : 'NULL AS report_gallery',
    cols.has('report_content') ? 'a.report_content' : 'NULL AS report_content',
    cols.has('event_schedule') ? 'a.event_schedule' : 'NULL AS event_schedule',
    cols.has('event_highlights') ? 'a.event_highlights' : 'NULL AS event_highlights',
  ].join(', ');

  const params = [];
  let where = '';
  if (year) {
    where = 'WHERE a.academic_year = ?';
    params.push(year);
  }
  const lim = Math.min(Math.max(Number(limit) || 100, 1), 200);
  const rows = await query(
    `SELECT a.activity_id, a.title, a.event_date, a.venue, a.academic_year,
            a.description, a.banner_url, a.report_title, a.report_pdf_url, a.has_report,
            ${extras}
     FROM activities a ${where}
     ORDER BY a.event_date DESC, a.activity_id DESC
     LIMIT ${lim}`,
    params
  );

  return rows.map((r) => {
    const rawGallery = safeParseJson(r.report_gallery, []);
    const galleryUrls = Array.isArray(rawGallery)
      ? rawGallery.map((u) => buildFileUrl(u)).filter(Boolean)
      : [];
    return {
      activity_id: Number(r.activity_id),
      title: r.title,
      event_date: formatDateLabel(r.event_date),
      event_date_raw: toIsoDate(r.event_date),
      venue: r.venue || '',
      academic_year: r.academic_year || '',
      chief_guest_name: r.chief_guest_name || '',
      description: r.description || '',
      banner_url: buildFileUrl(r.banner_url),
      invitation_url: buildFileUrl(r.invitation_url),
      report_gallery: galleryUrls,
      report_title: r.report_title || '',
      report_pdf_url: buildFileUrl(r.report_pdf_url),
      report_content: r.report_content || '',
      event_schedule: safeParseJson(r.event_schedule, []),
      event_highlights: safeParseJson(r.event_highlights, []),
      has_report: Boolean(
        r.has_report || r.report_content || r.report_pdf_url || r.invitation_url || galleryUrls.length > 0
      ),
    };
  });
}

// ── GET /api/home — Ultra-fast single aggregate call for Flutter Home ────────
router.get('/home', async (_req, res) => {
  try {
    const cacheKey = 'home:bundle';
    const cached = cache.get(cacheKey);
    if (cached) return ok(res, cached, 'Home bundle (cached)', { cached: true });

    const [
      marquee,
      slider,
      announcements,
      partners,
      testimonials,
      socialLinks,
      brandLogos,
      settingsResult,
      memberCount,
      placementCount,
      activityCount,
      awardCount,
      bcaPaperCount,
    ] = await Promise.all([
      safeQuery(
        'SELECT marquee_id, text_content, display_priority FROM marquee_announcements WHERE is_active = 1 ORDER BY display_priority ASC, marquee_id DESC LIMIT 20'
      ),
      safeQuery(
        'SELECT slider_id, media_type, media_url, thumbnail_url, title_caption, display_order FROM intro_media_slider WHERE is_active = 1 ORDER BY display_order ASC, slider_id ASC LIMIT 10'
      ),
      safeQuery(
        'SELECT announcement_id, category, title, description, posted_date, icon_type, is_active FROM announcements WHERE is_active = 1 ORDER BY posted_date DESC, announcement_id DESC LIMIT 10'
      ),
      safeQuery(
        'SELECT partner_id, name, logo_url, website_url, type FROM partners WHERE is_active = 1 ORDER BY display_order ASC, name ASC LIMIT 30'
      ),
      safeQuery(
        `SELECT t.testimonial_id, t.asso_id, t.quote, t.is_featured,
                m.name, m.batch, m.designation, m.img_url
         FROM testimonials t
         LEFT JOIN master m ON m.asso_id = t.asso_id
         WHERE t.is_featured = 1
         ORDER BY t.testimonial_id DESC LIMIT 20`
      ),
      safeQuery(
        'SELECT social_id, platform, handle, url, icon_key, action_label, display_order FROM social_links WHERE is_active = 1 ORDER BY display_order ASC'
      ),
      safeQuery(
        'SELECT logo_id, version_label, title, description, logo_url, is_main, display_order FROM brand_logos WHERE is_active = 1 ORDER BY is_main DESC, display_order ASC'
      ),
      fetchSettingsMap(),
      safeQuery('SELECT COUNT(*) AS cnt FROM master', [], [{ cnt: 0 }]),
      safeQuery('SELECT COUNT(*) AS cnt FROM placements', [], [{ cnt: 0 }]),
      safeQuery('SELECT COUNT(*) AS cnt FROM activities', [], [{ cnt: 0 }]),
      safeQuery('SELECT COUNT(*) AS cnt FROM awards', [], [{ cnt: 0 }]),
      qbQuery(
        `SELECT COUNT(*) AS cnt FROM question_papers
         WHERE UPPER(graduation) = 'UG'
           AND (UPPER(course) LIKE '%B.C.A%' OR UPPER(course) LIKE '%BCA%' OR UPPER(course) LIKE '%COMPUTER APPLICATION%')`
      ).catch(() => [{ cnt: 0 }]),
    ]);

    const payload = {
      marquee: marquee.map((m) => ({
        marquee_id: Number(m.marquee_id),
        text_content: m.text_content,
        display_priority: Number(m.display_priority || 0),
      })),
      slider: slider.map((s) => ({
        slider_id: Number(s.slider_id),
        media_type: s.media_type,
        media_url: buildFileUrl(s.media_url),
        thumbnail_url: buildFileUrl(s.thumbnail_url),
        title_caption: s.title_caption || '',
        display_order: Number(s.display_order || 0),
      })),
      announcements: announcements.map((a) => ({
        announcement_id: Number(a.announcement_id),
        category: a.category,
        title: a.title,
        description: a.description,
        posted_date: formatDateLabel(a.posted_date),
        posted_date_raw: toIsoDate(a.posted_date),
        icon_type: a.icon_type || '',
        is_active: Boolean(a.is_active),
      })),
      partners: partners.map((p) => ({
        partner_id: Number(p.partner_id),
        name: p.name,
        logo_url: buildFileUrl(p.logo_url),
        website_url: p.website_url || '',
        type: p.type,
      })),
      testimonials: testimonials.map((t) => ({
        testimonial_id: Number(t.testimonial_id),
        asso_id: t.asso_id,
        name: t.name || 'ASCA Alumnus',
        batch: t.batch || '',
        role: t.designation || '',
        quote: t.quote,
        img_url: buildFileUrl(t.img_url),
      })),
      social_links: socialLinks.map((l) => ({
        social_id: Number(l.social_id),
        platform: l.platform,
        handle: l.handle || '',
        url: l.url,
        icon_key: l.icon_key || 'globe',
        action_label: l.action_label || 'Open',
      })),
      logos: brandLogos.map((b) => ({
        logo_id: Number(b.logo_id),
        version_label: b.version_label,
        title: b.title,
        description: b.description || '',
        logo_url: buildFileUrl(b.logo_url),
        is_main: Boolean(b.is_main),
        display_order: Number(b.display_order || 0),
      })),
      settings: settingsResult.map,
      stats: {
        members: Number(memberCount[0]?.cnt || 0),
        placements: Number(placementCount[0]?.cnt || 0),
        activities: Number(activityCount[0]?.cnt || 0),
        awards: Number(awardCount[0]?.cnt || 0),
        bca_question_papers: Number(bcaPaperCount[0]?.cnt || 0),
      },
      generated_at: new Date().toISOString(),
    };

    cache.set(cacheKey, payload, 25000);
    return ok(res, payload, 'Home bundle fetched successfully.');
  } catch (err) {
    console.error('[GET /api/home]', err);
    return fail(res, 'Failed to load home data.');
  }
});

// ── GET /api/announcements ───────────────────────────────────────────────────
router.get('/announcements', async (req, res) => {
  try {
    const category = req.query.category ? String(req.query.category).trim() : null;
    const includeAll = req.query.all === '1';
    const cacheKey = `announcements:${category || 'all'}:${includeAll}`;
    const cached = cache.get(cacheKey);
    if (cached) return ok(res, cached, 'Announcements fetched (cached)');

    const whereParts = [];
    const params = [];
    if (!includeAll) whereParts.push('is_active = 1');
    if (category && category !== 'All') {
      whereParts.push('category = ?');
      params.push(category);
    }
    const where = whereParts.length ? `WHERE ${whereParts.join(' AND ')}` : '';

    const [announcements, marquee] = await Promise.all([
      query(
        `SELECT announcement_id, category, title, description, posted_date, icon_type, is_active
         FROM announcements ${where}
         ORDER BY posted_date DESC, announcement_id DESC LIMIT 100`,
        params
      ),
      safeQuery(
        'SELECT marquee_id, text_content, display_priority, is_active FROM marquee_announcements WHERE is_active = 1 ORDER BY display_priority ASC, marquee_id DESC LIMIT 20'
      ),
    ]);

    const data = {
      announcements: announcements.map((a) => ({
        announcement_id: Number(a.announcement_id),
        category: a.category,
        title: a.title,
        description: a.description,
        posted_date: formatDateLabel(a.posted_date),
        posted_date_raw: toIsoDate(a.posted_date),
        icon_type: a.icon_type || '',
        is_active: Boolean(a.is_active),
      })),
      marquee: marquee.map((m) => ({
        marquee_id: Number(m.marquee_id),
        text_content: m.text_content,
        display_priority: Number(m.display_priority || 0),
        is_active: Boolean(m.is_active),
      })),
      total: announcements.length,
    };

    cache.set(cacheKey, data, 20000);
    return ok(res, data, 'Announcements fetched successfully.');
  } catch (err) {
    console.error('[GET /api/announcements]', err);
    return fail(res, 'Failed to fetch announcements.');
  }
});

// ── GET /api/marquee ─────────────────────────────────────────────────────────
router.get('/marquee', async (_req, res) => {
  try {
    const cacheKey = 'marquee:active';
    const cached = cache.get(cacheKey);
    if (cached) return ok(res, cached, 'Marquee fetched (cached)');
    const rows = await safeQuery(
      'SELECT marquee_id, text_content, display_priority, is_active FROM marquee_announcements WHERE is_active = 1 ORDER BY display_priority ASC, marquee_id DESC LIMIT 20'
    );
    const data = {
      marquee: rows.map((m) => ({
        marquee_id: Number(m.marquee_id),
        text_content: m.text_content,
        display_priority: Number(m.display_priority || 0),
        is_active: Boolean(m.is_active),
      })),
    };
    cache.set(cacheKey, data, 20000);
    return ok(res, data);
  } catch (err) {
    console.error('[GET /api/marquee]', err);
    return fail(res, 'Failed to fetch marquee.');
  }
});

// ── GET /api/activities ──────────────────────────────────────────────────────
router.get('/activities', async (req, res) => {
  try {
    const year = req.query.year ? String(req.query.year).trim() : null;
    const id = req.query.id ? Number(req.query.id) : null;
    if (id) {
      const list = await fetchFormattedActivities({ limit: 200 });
      const found = list.find((a) => a.activity_id === id);
      if (!found) return fail(res, 'Activity not found.', 404);
      const guests = await query(
        `SELECT guest_id, name, guest_img_url, role, company, company_logo_url, location, is_alumni, alumni_batch
         FROM chief_guests WHERE activity_id = ? ORDER BY guest_id ASC`,
        [id]
      );
      found.chief_guests = guests.map((g) => ({
        ...g,
        guest_id: Number(g.guest_id),
        is_alumni: Boolean(g.is_alumni),
        guest_img_url: buildFileUrl(g.guest_img_url),
        company_logo_url: buildFileUrl(g.company_logo_url),
      }));
      return ok(res, found, 'Activity fetched successfully.');
    }

    const cacheKey = `activities:${year || 'all'}`;
    const cached = cache.get(cacheKey);
    if (cached) return ok(res, cached, 'Activities fetched (cached)');

    const [activities, yearRows] = await Promise.all([
      fetchFormattedActivities({ year }),
      query(
        "SELECT DISTINCT academic_year FROM activities WHERE academic_year IS NOT NULL AND academic_year != '' ORDER BY academic_year DESC"
      ),
    ]);

    const data = {
      activities,
      years: yearRows.map((y) => y.academic_year),
      total: activities.length,
    };
    cache.set(cacheKey, data, 30000);
    return ok(res, data, 'Activities fetched successfully.');
  } catch (err) {
    console.error('[GET /api/activities]', err);
    return fail(res, 'Failed to fetch activities.');
  }
});

// ── GET /api/committees (MANDATORY LOGIN + Logged-in Member Highlighting!) ───
router.get('/committees', requireAuth, async (req, res) => {
  try {
    const authUser = req.user || null;
    const isAuthenticated = Boolean(authUser);
    const currentAssoId = authUser?.asso_id || null;
    const year = req.query.year ? String(req.query.year).trim() : null;

    const cmCols = await getTableColumns('committee_members');
    const cCols = await getTableColumns('committees');
    const cmRoleSel = cmCols.has('role') ? 'cm.role' : "COALESCE(m.designation, m.user_type) AS role";
    const cmYearSel = cmCols.has('year_of_study') ? 'cm.year_of_study' : 'NULL AS year_of_study';
    const cDescSel = cCols.has('description') ? 'description' : 'NULL AS description';

    const params = [];
    let where = '';
    if (year && year !== 'All') {
      where = 'WHERE cm.academic_year = ?';
      params.push(year);
    }

    const [committees, members, yearRows] = await Promise.all([
      query(`SELECT committee_id, committee_name, ${cDescSel}, icon_url FROM committees ORDER BY committee_id ASC`),
      query(
        `SELECT cm.id, cm.committee_id, cm.asso_id, cm.academic_year,
                ${cmRoleSel}, ${cmYearSel},
                c.committee_name,
                m.name, m.regno, m.batch, m.designation, m.qualification, m.img_url, m.user_type
         FROM committee_members cm
         JOIN committees c ON c.committee_id = cm.committee_id
         JOIN master m ON m.asso_id = cm.asso_id
         ${where}
         ORDER BY c.committee_id ASC, m.user_type DESC, m.name ASC`,
        params
      ),
      query(
        "SELECT DISTINCT academic_year FROM committee_members WHERE academic_year IS NOT NULL AND academic_year != '' ORDER BY academic_year DESC"
      ),
    ]);

    const myCommitteeIds = new Set();
    const formattedMembers = members.map((m) => {
      const isCurrentUser = Boolean(currentAssoId && m.asso_id === currentAssoId);
      if (isCurrentUser) myCommitteeIds.add(Number(m.committee_id));
      const rawReg = String(m.regno || '');
      const maskedReg = isAuthenticated
        ? rawReg
        : (rawReg.length > 4 ? `••••••${rawReg.slice(-4)}` : '');

      return {
        id: Number(m.id),
        committee_id: Number(m.committee_id),
        committee_name: m.committee_name,
        asso_id: m.asso_id,
        name: m.name,
        regno: maskedReg,
        is_restricted: !isAuthenticated,
        is_current_user: isCurrentUser,
        batch: m.batch || '',
        academic_year: m.academic_year || '',
        role: m.role || m.user_type || 'Member',
        year_of_study: m.year_of_study || '',
        designation: m.designation || '',
        qualification: m.qualification || '',
        user_type: m.user_type || 'Student',
        img_url: buildFileUrl(m.img_url),
      };
    });

    const membersGrouped = {};
    for (const m of formattedMembers) {
      if (!membersGrouped[m.committee_name]) membersGrouped[m.committee_name] = [];
      membersGrouped[m.committee_name].push(m);
    }

    const data = {
      committees: committees.map((c) => ({
        committee_id: Number(c.committee_id),
        committee_name: c.committee_name,
        description: c.description || '',
        icon_url: buildFileUrl(c.icon_url),
        has_user_contributed: myCommitteeIds.has(Number(c.committee_id)),
      })),
      members: formattedMembers,
      members_grouped: membersGrouped,
      years: yearRows.map((y) => y.academic_year),
      selected_year: year,
      total_members: formattedMembers.length,
      is_authenticated: isAuthenticated,
      my_committee_ids: Array.from(myCommitteeIds),
    };

    return ok(res, data, 'Committees fetched successfully.');
  } catch (err) {
    console.error('[GET /api/committees]', err);
    return fail(res, 'Failed to fetch committees.');
  }
});

// ── GET /api/gallery (MANDATORY LOGIN) ───────────────────────────────────────
router.get('/gallery', requireAuth, async (req, res) => {
  try {
    const year = req.query.year ? String(req.query.year).trim() : null;
    const type = req.query.type ? String(req.query.type).trim() : null;
    const category = req.query.category ? String(req.query.category).trim() : null;
    const limit = Math.min(Math.max(Number(req.query.limit) || 120, 1), 300);
    const offset = Math.max(Number(req.query.offset) || 0, 0);

    const cacheKey = `gallery:${year || 'all'}:${type || 'all'}:${category || 'all'}:${limit}:${offset}`;
    const cached = cache.get(cacheKey);
    if (cached) return ok(res, cached, 'Gallery fetched (cached)');

    const parts = [];
    const params = [];
    if (year && year !== 'All') { parts.push('academic_year = ?'); params.push(year); }
    if (type && (type === 'image' || type === 'video')) { parts.push('media_type = ?'); params.push(type); }
    if (category && category !== 'All') { parts.push('category = ?'); params.push(category); }
    const where = parts.length ? `WHERE ${parts.join(' AND ')}` : '';

    const [media, yearRows, catRows] = await Promise.all([
      query(
        `SELECT media_id, media_type, file_url, thumbnail_url, academic_year, category, caption, uploaded_at
         FROM gallery ${where}
         ORDER BY uploaded_at DESC, media_id DESC
         LIMIT ${limit} OFFSET ${offset}`,
        params
      ),
      query("SELECT DISTINCT academic_year FROM gallery WHERE academic_year IS NOT NULL AND academic_year != '' ORDER BY academic_year DESC"),
      query("SELECT DISTINCT category FROM gallery WHERE category IS NOT NULL AND category != '' ORDER BY category ASC"),
    ]);

    const data = {
      media: media.map((m) => ({
        media_id: Number(m.media_id),
        media_type: m.media_type,
        file_url: buildFileUrl(m.file_url),
        thumbnail_url: buildFileUrl(m.thumbnail_url),
        academic_year: m.academic_year || '',
        category: m.category || '',
        caption: m.caption || '',
        uploaded_at: m.uploaded_at,
      })),
      years: yearRows.map((y) => y.academic_year),
      categories: catRows.map((c) => c.category),
      total: media.length,
    };

    cache.set(cacheKey, data, 30000);
    return ok(res, data, 'Gallery fetched successfully.');
  } catch (err) {
    console.error('[GET /api/gallery]', err);
    return fail(res, 'Failed to fetch gallery.');
  }
});

// ── GET /api/placements ──────────────────────────────────────────────────────
router.get('/placements', async (req, res) => {
  try {
    const year = req.query.year ? String(req.query.year).trim() : null;
    const featured = req.query.featured === '1';
    const cacheKey = `placements:${year || 'all'}:${featured}`;
    const cached = cache.get(cacheKey);
    if (cached) return ok(res, cached, 'Placements fetched (cached)');

    const pCols = await getTableColumns('placements');
    const logoSel = pCols.has('company_logo_url') ? 'p.company_logo_url' : 'NULL AS company_logo_url';
    const pkgSel = pCols.has('package_info') ? 'p.package_info' : 'NULL AS package_info';

    const parts = [];
    const params = [];
    if (year && year !== 'All') { parts.push('p.academic_year = ?'); params.push(year); }
    if (featured) parts.push('p.is_featured = 1');
    const where = parts.length ? `WHERE ${parts.join(' AND ')}` : '';

    const [rows, yearRows] = await Promise.all([
      query(
        `SELECT p.placement_id, p.asso_id, p.company_name, ${logoSel}, p.role, p.location,
                p.academic_year, ${pkgSel}, p.is_featured,
                m.name, m.regno, m.batch, m.img_url
         FROM placements p
         LEFT JOIN master m ON m.asso_id = p.asso_id
         ${where}
         ORDER BY p.academic_year DESC, p.placement_id DESC`,
        params
      ),
      query("SELECT DISTINCT academic_year FROM placements WHERE academic_year IS NOT NULL AND academic_year != '' ORDER BY academic_year DESC"),
    ]);

    const data = {
      placements: rows.map((p) => ({
        placement_id: Number(p.placement_id),
        asso_id: p.asso_id,
        name: p.name || p.asso_id || '',
        regno: p.regno || '',
        batch: p.batch || '',
        img_url: buildFileUrl(p.img_url),
        company_name: p.company_name || '',
        company_logo_url: buildFileUrl(p.company_logo_url),
        role: p.role || '',
        location: p.location || '',
        academic_year: p.academic_year || '',
        package_info: p.package_info || '',
        is_featured: Boolean(p.is_featured),
      })),
      years: yearRows.map((y) => y.academic_year),
      total: rows.length,
    };

    cache.set(cacheKey, data, 30000);
    return ok(res, data, 'Placements fetched successfully.');
  } catch (err) {
    console.error('[GET /api/placements]', err);
    return fail(res, 'Failed to fetch placements.');
  }
});

// ── GET /api/awards ──────────────────────────────────────────────────────────
router.get('/awards', async (req, res) => {
  try {
    const year = req.query.year ? String(req.query.year).trim() : null;
    const cacheKey = `awards:${year || 'all'}`;
    const cached = cache.get(cacheKey);
    if (cached) return ok(res, cached, 'Awards fetched (cached)');

    const cols = await getTableColumns('awards');
    const extras = [
      cols.has('event_date_label') ? 'event_date_label' : 'NULL AS event_date_label',
      cols.has('batch') ? 'batch' : 'NULL AS batch',
      cols.has('role_label') ? 'role_label' : 'NULL AS role_label',
      cols.has('category') ? 'category' : "'Achievement' AS category",
    ].join(', ');

    const params = [];
    const where = year && year !== 'All' ? 'WHERE academic_year = ?' : '';
    if (where) params.push(year);

    const [rows, yearRows] = await Promise.all([
      query(
        `SELECT award_id, title, achievement_date, academic_year, description, award_img_url, ${extras}
         FROM awards ${where}
         ORDER BY achievement_date DESC, award_id DESC`,
        params
      ),
      query("SELECT DISTINCT academic_year FROM awards WHERE academic_year IS NOT NULL AND academic_year != '' ORDER BY academic_year DESC"),
    ]);

    const data = {
      awards: rows.map((a) => ({
        award_id: Number(a.award_id),
        title: a.title,
        achievement_date: formatDateLabel(a.achievement_date) || a.event_date_label || '',
        achievement_date_raw: toIsoDate(a.achievement_date),
        event_date_label: a.event_date_label || '',
        academic_year: a.academic_year || '',
        batch: a.batch || '',
        role_label: a.role_label || '',
        category: a.category || 'Achievement',
        description: a.description || '',
        award_img_url: buildFileUrl(a.award_img_url),
      })),
      years: yearRows.map((y) => y.academic_year),
      total: rows.length,
    };

    cache.set(cacheKey, data, 30000);
    return ok(res, data, 'Awards fetched successfully.');
  } catch (err) {
    console.error('[GET /api/awards]', err);
    return fail(res, 'Failed to fetch awards.');
  }
});

// ── GET /api/chief-guests ────────────────────────────────────────────────────
router.get('/chief-guests', async (req, res) => {
  try {
    const year = req.query.year ? String(req.query.year).trim() : null;
    const activityId = req.query.activity_id ? Number(req.query.activity_id) : null;
    const alumniOnly = req.query.alumni === '1';
    const cacheKey = `guests:${year || 'all'}:${activityId || 'all'}:${alumniOnly}`;
    const cached = cache.get(cacheKey);
    if (cached) return ok(res, cached, 'Chief guests fetched (cached)');

    const parts = [];
    const params = [];
    if (year && year !== 'All') { parts.push('cg.academic_year = ?'); params.push(year); }
    if (activityId) { parts.push('cg.activity_id = ?'); params.push(activityId); }
    if (alumniOnly) parts.push('cg.is_alumni = 1');
    const where = parts.length ? `WHERE ${parts.join(' AND ')}` : '';

    const [rows, yearRows] = await Promise.all([
      query(
        `SELECT cg.guest_id, cg.activity_id, cg.name, cg.guest_img_url, cg.role, cg.company,
                cg.company_logo_url, cg.location, cg.academic_year, cg.is_alumni, cg.alumni_batch,
                a.title AS activity_title
         FROM chief_guests cg
         LEFT JOIN activities a ON a.activity_id = cg.activity_id
         ${where}
         ORDER BY cg.academic_year DESC, cg.guest_id DESC`,
        params
      ),
      query("SELECT DISTINCT academic_year FROM chief_guests WHERE academic_year IS NOT NULL AND academic_year != '' ORDER BY academic_year DESC"),
    ]);

    const data = {
      guests: rows.map((g) => ({
        guest_id: Number(g.guest_id),
        activity_id: g.activity_id ? Number(g.activity_id) : null,
        activity_title: g.activity_title || '',
        name: g.name,
        guest_img_url: buildFileUrl(g.guest_img_url),
        role: g.role || '',
        company: g.company || '',
        company_logo_url: buildFileUrl(g.company_logo_url),
        location: g.location || '',
        academic_year: g.academic_year || '',
        is_alumni: Boolean(g.is_alumni),
        alumni_batch: g.alumni_batch || '',
      })),
      years: yearRows.map((y) => y.academic_year),
      total: rows.length,
    };

    cache.set(cacheKey, data, 30000);
    return ok(res, data, 'Chief guests fetched successfully.');
  } catch (err) {
    console.error('[GET /api/chief-guests]', err);
    return fail(res, 'Failed to fetch chief guests.');
  }
});

// ── GET /api/mentors ─────────────────────────────────────────────────────────
router.get('/mentors', async (req, res) => {
  try {
    const year = req.query.year ? String(req.query.year).trim() : null;
    const cacheKey = `mentors:${year || 'all'}`;
    const cached = cache.get(cacheKey);
    if (cached) return ok(res, cached, 'Mentors fetched (cached)');

    const params = [];
    const where = year ? 'WHERE am.academic_year = ?' : '';
    if (where) params.push(year);

    const rows = await query(
      `SELECT am.mentor_id, am.asso_id, am.position_title, am.display_order, am.academic_year,
              m.name, m.designation, m.qualification, m.email, m.img_url
       FROM association_mentors am
       JOIN master m ON m.asso_id = am.asso_id
       ${where}
       ORDER BY am.display_order ASC, am.mentor_id ASC`,
      params
    );

    const data = {
      mentors: rows.map((m) => ({
        mentor_id: Number(m.mentor_id),
        asso_id: m.asso_id,
        name: m.name,
        position_title: m.position_title || m.designation || 'Mentor',
        qualification: m.qualification || '',
        email: m.email || '',
        academic_year: m.academic_year || '',
        display_order: Number(m.display_order || 0),
        img_url: buildFileUrl(m.img_url),
      })),
      total: rows.length,
    };

    cache.set(cacheKey, data, 60000);
    return ok(res, data, 'Mentors fetched successfully.');
  } catch (err) {
    console.error('[GET /api/mentors]', err);
    return fail(res, 'Failed to fetch mentors.');
  }
});

// ── GET /api/partners ────────────────────────────────────────────────────────
router.get('/partners', async (_req, res) => {
  try {
    const cacheKey = 'partners:all';
    const cached = cache.get(cacheKey);
    if (cached) return ok(res, cached, 'Partners fetched (cached)');

    const rows = await safeQuery(
      'SELECT partner_id, name, logo_url, website_url, type, display_order, is_active FROM partners WHERE is_active = 1 ORDER BY display_order ASC, name ASC'
    );
    const data = {
      partners: rows.map((p) => ({
        partner_id: Number(p.partner_id),
        name: p.name,
        logo_url: buildFileUrl(p.logo_url),
        website_url: p.website_url || '',
        type: p.type,
        display_order: Number(p.display_order || 0),
      })),
      total: rows.length,
    };
    cache.set(cacheKey, data, 60000);
    return ok(res, data);
  } catch (err) {
    console.error('[GET /api/partners]', err);
    return fail(res, 'Failed to fetch partners.');
  }
});

// ── GET /api/testimonials ────────────────────────────────────────────────────
router.get('/testimonials', async (req, res) => {
  try {
    const featuredOnly = req.query.featured !== '0';
    const cacheKey = `testimonials:${featuredOnly}`;
    const cached = cache.get(cacheKey);
    if (cached) return ok(res, cached, 'Testimonials fetched (cached)');

    const cols = await getTableColumns('testimonials');
    const cName = cols.has('company_name') ? 't.company_name' : 'NULL AS company_name';
    const cLogo = cols.has('company_logo_url') ? 't.company_logo_url' : 'NULL AS company_logo_url';
    const cRole = cols.has('role') ? 't.role' : 'm.designation AS role';

    const where = featuredOnly ? 'WHERE t.is_featured = 1' : '';
    const rows = await query(
      `SELECT t.testimonial_id, t.asso_id, t.quote, t.is_featured, ${cName}, ${cLogo}, ${cRole},
              m.name, m.batch, m.img_url
       FROM testimonials t
       LEFT JOIN master m ON m.asso_id = t.asso_id
       ${where}
       ORDER BY t.testimonial_id DESC`
    );

    const data = {
      testimonials: rows.map((t) => ({
        testimonial_id: Number(t.testimonial_id),
        asso_id: t.asso_id,
        name: t.name || 'ASCA Alumnus',
        batch: t.batch || '',
        role: t.role || '',
        company_name: t.company_name || '',
        company_logo_url: buildFileUrl(t.company_logo_url),
        quote: t.quote,
        img_url: buildFileUrl(t.img_url),
        is_featured: Boolean(t.is_featured),
      })),
      total: rows.length,
    };

    cache.set(cacheKey, data, 60000);
    return ok(res, data);
  } catch (err) {
    console.error('[GET /api/testimonials]', err);
    return fail(res, 'Failed to fetch testimonials.');
  }
});

// ── GET /api/intro-slider ────────────────────────────────────────────────────
router.get('/intro-slider', async (_req, res) => {
  try {
    const cacheKey = 'slider:active';
    const cached = cache.get(cacheKey);
    if (cached) return ok(res, cached, 'Slider fetched (cached)');
    const rows = await safeQuery(
      'SELECT slider_id, media_type, media_url, thumbnail_url, title_caption, display_order, is_active FROM intro_media_slider WHERE is_active = 1 ORDER BY display_order ASC, slider_id ASC'
    );
    const data = {
      slides: rows.map((s) => ({
        slider_id: Number(s.slider_id),
        media_type: s.media_type,
        media_url: buildFileUrl(s.media_url),
        thumbnail_url: buildFileUrl(s.thumbnail_url),
        title_caption: s.title_caption || '',
        display_order: Number(s.display_order || 0),
      })),
    };
    cache.set(cacheKey, data, 60000);
    return ok(res, data);
  } catch (err) {
    console.error('[GET /api/intro-slider]', err);
    return fail(res, 'Failed to fetch intro slider.');
  }
});

// ── GET /api/master (MANDATORY LOGIN — Restricted member directory) ──────────
router.get('/master', requireAuth, async (req, res) => {
  try {
    const assoId = req.query.asso_id ? String(req.query.asso_id).trim() : null;
    if (assoId) {
      const rows = await query('SELECT * FROM master WHERE asso_id = ? LIMIT 1', [assoId]);
      if (!rows.length) return fail(res, 'Member not found.', 404);
      const m = rows[0];
      return ok(res, { ...m, img_url: buildFileUrl(m.img_url) });
    }

    const search = req.query.search ? String(req.query.search).trim() : '';
    const batch = req.query.batch ? String(req.query.batch).trim() : '';
    const userType = req.query.user_type ? String(req.query.user_type).trim() : '';
    const limit = Math.min(Math.max(Number(req.query.limit) || 100, 1), 500);
    const offset = Math.max(Number(req.query.offset) || 0, 0);

    const parts = [];
    const params = [];
    if (search) {
      parts.push('(name LIKE ? OR asso_id LIKE ? OR regno LIKE ?)');
      params.push(`%${search}%`, `%${search}%`, `%${search}%`);
    }
    if (batch && batch !== 'All') { parts.push('batch = ?'); params.push(batch); }
    if (userType && userType !== 'All') { parts.push('user_type = ?'); params.push(userType); }
    const where = parts.length ? `WHERE ${parts.join(' AND ')}` : '';

    const [members, countRows] = await Promise.all([
      query(`SELECT * FROM master ${where} ORDER BY user_type DESC, batch DESC, name ASC LIMIT ${limit} OFFSET ${offset}`, params),
      query(`SELECT COUNT(*) AS cnt FROM master ${where}`, params),
    ]);

    return ok(res, {
      members: members.map((m) => ({ ...m, img_url: buildFileUrl(m.img_url) })),
      total: Number(countRows[0]?.cnt || 0),
    });
  } catch (err) {
    console.error('[GET /api/master]', err);
    return fail(res, 'Failed to fetch members.');
  }
});

// ── GET /api/logos — Dynamic Main Logo + v1 / v2 / v3 ────────────────────────
router.get('/logos', async (_req, res) => {
  try {
    const cacheKey = 'logos:active';
    const cached = cache.get(cacheKey);
    if (cached) return ok(res, cached);
    const rows = await safeQuery(
      'SELECT logo_id, version_label, title, description, logo_url, is_main, display_order FROM brand_logos WHERE is_active = 1 ORDER BY is_main DESC, display_order ASC'
    );
    const logos = rows.map((b) => ({
      logo_id: Number(b.logo_id),
      version_label: b.version_label,
      title: b.title,
      description: b.description || '',
      logo_url: buildFileUrl(b.logo_url),
      is_main: Boolean(b.is_main),
      display_order: Number(b.display_order || 0),
    }));
    const mainLogo = logos.find((l) => l.is_main) || logos[0] || null;
    const data = { main_logo: mainLogo, logos };
    cache.set(cacheKey, data, 60000);
    return ok(res, data);
  } catch (err) {
    console.error('[GET /api/logos]', err);
    return fail(res, 'Failed to fetch logos.');
  }
});

// ── GET /api/settings & /api/social-links ────────────────────────────────────
router.get('/settings', async (_req, res) => {
  try {
    const cacheKey = 'settings:all';
    const cached = cache.get(cacheKey);
    if (cached) return ok(res, cached);
    const { map, rows } = await fetchSettingsMap();
    const data = { settings: map, items: rows };
    cache.set(cacheKey, data, 60000);
    return ok(res, data);
  } catch (err) {
    console.error('[GET /api/settings]', err);
    return fail(res, 'Failed to fetch settings.');
  }
});

router.get('/social-links', async (_req, res) => {
  try {
    const cacheKey = 'social:active';
    const cached = cache.get(cacheKey);
    if (cached) return ok(res, cached);
    const rows = await safeQuery(
      'SELECT social_id, platform, handle, url, icon_key, action_label, display_order FROM social_links WHERE is_active = 1 ORDER BY display_order ASC'
    );
    const data = {
      links: rows.map((l) => ({
        social_id: Number(l.social_id),
        platform: l.platform,
        handle: l.handle || '',
        url: l.url,
        icon_key: l.icon_key || 'globe',
        action_label: l.action_label || 'Open',
      })),
    };
    cache.set(cacheKey, data, 60000);
    return ok(res, data);
  } catch (err) {
    console.error('[GET /api/social-links]', err);
    return fail(res, 'Failed to fetch social links.');
  }
});

// ── GET /api/search — Global live search (restricted data requires login) ────
router.get('/search', async (req, res) => {
  try {
    const q = String(req.query.q || '').trim();
    if (q.length < 2) return ok(res, { results: [], total: 0 });
    const like = `%${q}%`;
    const isAuthed = Boolean(getOptionalMember(req));

    const [activities, announcements, placements, members, bcaPapers] = await Promise.all([
      safeQuery(
        'SELECT activity_id, title, academic_year, venue FROM activities WHERE title LIKE ? OR description LIKE ? LIMIT 6',
        [like, like]
      ),
      safeQuery(
        'SELECT announcement_id, title, category FROM announcements WHERE is_active = 1 AND (title LIKE ? OR description LIKE ?) LIMIT 6',
        [like, like]
      ),
      safeQuery(
        `SELECT p.placement_id, m.name, p.company_name, p.role
         FROM placements p LEFT JOIN master m ON m.asso_id = p.asso_id
         WHERE p.company_name LIKE ? OR p.role LIKE ? OR m.name LIKE ? LIMIT 6`,
        [like, like, like]
      ),
      isAuthed
        ? safeQuery(
            'SELECT asso_id, name, batch, user_type FROM master WHERE name LIKE ? OR asso_id LIKE ? OR regno LIKE ? LIMIT 6',
            [like, like, like]
          )
        : Promise.resolve([]),
      isAuthed
        ? qbQuery(
            `SELECT subject_code, subject_name, semester, year, file_link
             FROM question_papers
             WHERE UPPER(graduation) = 'UG'
               AND (UPPER(course) LIKE '%B.C.A%' OR UPPER(course) LIKE '%BCA%' OR UPPER(course) LIKE '%COMPUTER APPLICATION%')
               AND (subject_name LIKE ? OR subject_code LIKE ?)
             LIMIT 6`,
            [like, like]
          ).catch(() => [])
        : Promise.resolve([]),
    ]);

    const results = [
      ...announcements.map((a) => ({ type: 'announcement', id: a.announcement_id, title: a.title, subtitle: a.category })),
      ...activities.map((a) => ({ type: 'activity', id: a.activity_id, title: a.title, subtitle: `${a.academic_year || ''} • ${a.venue || ''}`.trim() })),
      ...bcaPapers.map((p, idx) => ({ type: 'question_paper', id: p.paper_id || p.subject_code || idx, title: `${p.subject_code} — ${p.subject_name}`, subtitle: `BCA • ${p.semester} • ${p.year}`, url: p.file_link })),
      ...placements.map((p) => ({ type: 'placement', id: p.placement_id, title: p.name || p.company_name, subtitle: `${p.role || ''} at ${p.company_name || ''}`.trim() })),
      ...members.map((m) => ({ type: 'member', id: m.asso_id, title: m.name, subtitle: `${m.user_type || ''} ${m.batch ? '• ' + m.batch : ''}`.trim() })),
    ];

    return ok(res, { results, total: results.length, query: q, authenticated: isAuthed });
  } catch (err) {
    console.error('[GET /api/search]', err);
    return fail(res, 'Search failed.');
  }
});

// ── POST /api/contact — Public contact form submission ───────────────────────
router.post('/contact', async (req, res) => {
  try {
    const name = String(req.body?.name || '').trim();
    const email = String(req.body?.email || '').trim();
    const mobile = String(req.body?.mobile || '').trim();
    const reasonType = String(req.body?.reason_type || 'General').trim();
    const subject = String(req.body?.subject || 'Mobile App Inquiry').trim();
    const message = String(req.body?.message || '').trim();

    if (!name || !email || !message) {
      return fail(res, 'Name, email, and message are required.', 400);
    }
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
      return fail(res, 'Please provide a valid email address.', 400);
    }

    const result = await query(
      `INSERT INTO contact_submissions (name, email, mobile, reason_type, subject, message)
       VALUES (?, ?, ?, ?, ?, ?)`,
      [name, email, mobile, reasonType, subject, message]
    );

    return ok(res, { id: Number(result.insertId) }, 'Message submitted successfully! Our team will contact you soon.', undefined, 201);
  } catch (err) {
    console.error('[POST /api/contact]', err);
    return fail(res, 'Failed to submit contact message.');
  }
});

module.exports = router;
