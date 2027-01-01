'use strict';

const express = require('express');
const bcrypt = require('bcryptjs');
const { query, getTableColumns } = require('../config/db');
const cache = require('../utils/cache');
const { signToken, requireAuth, requireAdmin, requireAdminOrWebhook } = require('../middleware/auth');
const { ok, fail } = require('../utils/response');

const router = express.Router();

// ── Auth ─────────────────────────────────────────────────────────────────────
router.post('/auth/login', async (req, res) => {
  try {
    const username = String(req.body?.username || '').trim();
    const password = String(req.body?.password || '');
    if (!username || !password) return fail(res, 'Username and password are required.', 400);

    const rows = await query('SELECT user_id, username, password, email, role FROM users WHERE username = ? LIMIT 1', [username]);
    if (!rows.length) return fail(res, 'Invalid username or password.', 401);

    const user = rows[0];
    // PHP password_hash uses $2y$ prefix; bcryptjs compares $2a$/$2b$ seamlessly
    const normalizedHash = String(user.password || '').replace(/^\$2y\$/, '$2a$');
    const valid = await bcrypt.compare(password, normalizedHash);
    if (!valid) return fail(res, 'Invalid username or password.', 401);

    const token = signToken(user);
    return ok(res, {
      token,
      user: {
        user_id: Number(user.user_id),
        username: user.username,
        email: user.email,
        role: user.role,
      },
    }, 'Login successful.');
  } catch (err) {
    console.error('[POST /api/auth/login]', err);
    if (err.code === 'ER_ACCESS_DENIED_ERROR' || err.code === 'ECONNREFUSED' || err.code === 'ETIMEDOUT') {
      return fail(
        res,
        'Database connection blocked by Hostinger Remote MySQL. Whitelist Catalyst IP (103.89.74.25) or % in Hostinger hPanel.',
        503
      );
    }
    return fail(res, 'Login failed.');
  }
});

router.get('/auth/me', requireAuth, (req, res) => ok(res, { user: req.user }));

// ── Instant Cache Invalidation (called by PHP CRM after any save/delete) ────
router.post('/cache/invalidate', requireAdminOrWebhook, (req, res) => {
  const prefixes = Array.isArray(req.body?.prefixes) ? req.body.prefixes : [];
  cache.invalidate(prefixes);
  return ok(res, { stats: cache.stats() }, 'Cache invalidated — mobile app will fetch fresh data immediately.');
});

// Nullable/date/unique columns where "" must become SQL NULL to prevent ER_DUP_ENTRY or date truncation
const NULLIFY_EMPTY_FIELDS = new Set([
  'email', 'regno', 'batch', 'designation', 'qualification', 'img_url',
  'event_date', 'achievement_date', 'posted_date', 'alumni_batch',
  'banner_url', 'invitation_url', 'report_pdf_url', 'report_title',
  'thumbnail_url', 'company_logo_url', 'guest_img_url', 'award_img_url',
  'website_url', 'package_info', 'location', 'icon_url', 'icon_type',
  'subtitle', 'description', 'about', 'chief_guest_name',
]);

function normalizeFieldValue(field, val) {
  if (val === undefined) return undefined;
  if (val === null) return null;
  if (typeof val === 'object') return JSON.stringify(val);
  if (typeof val === 'string') {
    const trimmed = val.trim();
    if (trimmed === '' && NULLIFY_EMPTY_FIELDS.has(field)) return null;
    return trimmed;
  }
  return val;
}

function formatDbError(err, fallback) {
  if (err.code === 'ER_DUP_ENTRY') {
    return `Duplicate value already exists (${err.sqlMessage?.match(/for key '([^']+)'/)?.[1] || 'unique field'}). Leave optional fields blank.`;
  }
  if (err.code === 'ER_ROW_IS_REFERENCED_2' || err.code === 'ER_ROW_IS_REFERENCED') {
    return 'Cannot modify or delete: this record is referenced by another table (committees, mentors, placements, or testimonials).';
  }
  if (err.code === 'ER_DATA_TOO_LONG') {
    return `Value is too long for database column (${err.sqlMessage || ''}).`;
  }
  if (err.code === 'ER_TRUNCATED_WRONG_VALUE' || err.code === 'ER_TRUNCATED_WRONG_VALUE_FOR_FIELD') {
    return `Invalid field format (${err.sqlMessage || ''}).`;
  }
  if (err.code === 'ER_BAD_FIELD_ERROR') {
    return `Database column missing: ${err.sqlMessage || ''}. Run the latest migration SQL.`;
  }
  return err.sqlMessage ? `${fallback} (${err.sqlMessage})` : fallback;
}

// ── Generic CRUD helper for admin API management ─────────────────────────────
function registerCrud(resource, { table, pk, fields, cachePrefixes = ['home:'] }) {
  router.post(`/${resource}`, requireAuth, async (req, res) => {
    try {
      const existingCols = await getTableColumns(table);
      const cols = [];
      const vals = [];
      for (const f of fields) {
        if (req.body[f] !== undefined && (!existingCols.size || existingCols.has(f))) {
          cols.push(`\`${f}\``);
          vals.push(normalizeFieldValue(f, req.body[f]));
        }
      }
      if (!cols.length) return fail(res, 'No valid fields provided.', 400);
      const placeholders = cols.map(() => '?').join(', ');
      const result = await query(`INSERT INTO \`${table}\` (${cols.join(', ')}) VALUES (${placeholders})`, vals);
      cache.invalidate(cachePrefixes);
      return ok(res, { [pk]: result.insertId ? Number(result.insertId) : req.body[pk] }, `${resource} created successfully.`, undefined, 201);
    } catch (err) {
      console.error(`[POST /api/${resource}]`, err);
      return fail(res, formatDbError(err, `Failed to create ${resource}.`), err.code === 'ER_DUP_ENTRY' ? 409 : 500);
    }
  });

  router.put(`/${resource}/:id`, requireAuth, async (req, res) => {
    try {
      const existingCols = await getTableColumns(table);
      const sets = [];
      const vals = [];
      for (const f of fields) {
        // Never overwrite primary key in UPDATE SET (breaks FK references on master.asso_id!)
        if (f === pk) continue;
        if (req.body[f] !== undefined && (!existingCols.size || existingCols.has(f))) {
          sets.push(`\`${f}\` = ?`);
          vals.push(normalizeFieldValue(f, req.body[f]));
        }
      }
      if (!sets.length) return fail(res, 'No valid fields provided.', 400);
      vals.push(req.params.id);
      await query(`UPDATE \`${table}\` SET ${sets.join(', ')} WHERE \`${pk}\` = ?`, vals);
      cache.invalidate(cachePrefixes);
      return ok(res, { [pk]: req.params.id }, `${resource} updated successfully.`);
    } catch (err) {
      console.error(`[PUT /api/${resource}/:id]`, err);
      return fail(res, formatDbError(err, `Failed to update ${resource}.`), err.code === 'ER_DUP_ENTRY' ? 409 : 500);
    }
  });

  router.delete(`/${resource}/:id`, requireAuth, async (req, res) => {
    try {
      await query(`DELETE FROM \`${table}\` WHERE \`${pk}\` = ?`, [req.params.id]);
      cache.invalidate(cachePrefixes);
      return ok(res, { deleted: true }, `${resource} deleted.`);
    } catch (err) {
      console.error(`[DELETE /api/${resource}/:id]`, err);
      return fail(res, formatDbError(err, `Failed to delete ${resource}.`), err.code === 'ER_ROW_IS_REFERENCED_2' ? 409 : 500);
    }
  });
}

registerCrud('announcements', {
  table: 'announcements',
  pk: 'announcement_id',
  fields: ['category', 'title', 'description', 'posted_date', 'icon_type', 'is_active'],
  cachePrefixes: ['home:', 'announcements:'],
});

registerCrud('marquee', {
  table: 'marquee_announcements',
  pk: 'marquee_id',
  fields: ['text_content', 'display_priority', 'is_active'],
  cachePrefixes: ['home:', 'marquee:', 'announcements:'],
});

registerCrud('activities', {
  table: 'activities',
  pk: 'activity_id',
  fields: ['title', 'event_date', 'venue', 'academic_year', 'chief_guest_name', 'description', 'banner_url', 'invitation_url', 'report_gallery', 'report_title', 'report_pdf_url', 'report_content', 'event_schedule', 'event_highlights', 'has_report'],
  cachePrefixes: ['home:', 'activities:'],
});

registerCrud('committees', {
  table: 'committees',
  pk: 'committee_id',
  fields: ['committee_name', 'description', 'icon_url'],
  cachePrefixes: ['committees:'],
});

registerCrud('committee-members', {
  table: 'committee_members',
  pk: 'id',
  fields: ['committee_id', 'asso_id', 'academic_year', 'role', 'year_of_study'],
  cachePrefixes: ['committees:'],
});

registerCrud('master', {
  table: 'master',
  pk: 'asso_id',
  fields: ['asso_id', 'name', 'regno', 'batch', 'email', 'user_type', 'designation', 'qualification', 'img_url'],
  cachePrefixes: ['home:', 'mentors:', 'committees:', 'placements:', 'testimonials:'],
});

registerCrud('mentors', {
  table: 'association_mentors',
  pk: 'mentor_id',
  fields: ['asso_id', 'position_title', 'display_order', 'academic_year'],
  cachePrefixes: ['mentors:', 'home:'],
});

registerCrud('chief-guests', {
  table: 'chief_guests',
  pk: 'guest_id',
  fields: ['activity_id', 'name', 'guest_img_url', 'role', 'company', 'company_logo_url', 'location', 'academic_year', 'is_alumni', 'alumni_batch', 'about'],
  cachePrefixes: ['guests:', 'activities:'],
});

registerCrud('placements', {
  table: 'placements',
  pk: 'placement_id',
  fields: ['asso_id', 'company_name', 'company_logo_url', 'role', 'location', 'academic_year', 'package_info', 'is_featured'],
  cachePrefixes: ['home:', 'placements:'],
});

registerCrud('awards', {
  table: 'awards',
  pk: 'award_id',
  fields: ['title', 'achievement_date', 'event_date_label', 'academic_year', 'batch', 'role_label', 'category', 'description', 'award_img_url'],
  cachePrefixes: ['home:', 'awards:'],
});

registerCrud('gallery', {
  table: 'gallery',
  pk: 'media_id',
  fields: ['media_type', 'file_url', 'thumbnail_url', 'academic_year', 'category', 'caption'],
  cachePrefixes: ['gallery:'],
});

registerCrud('intro-slider', {
  table: 'intro_media_slider',
  pk: 'slider_id',
  fields: ['media_type', 'media_url', 'thumbnail_url', 'title_caption', 'subtitle', 'display_order', 'is_active'],
  cachePrefixes: ['home:', 'slider:'],
});

registerCrud('partners', {
  table: 'partners',
  pk: 'partner_id',
  fields: ['name', 'logo_url', 'website_url', 'type', 'display_order', 'is_active'],
  cachePrefixes: ['home:', 'partners:'],
});

registerCrud('testimonials', {
  table: 'testimonials',
  pk: 'testimonial_id',
  fields: ['asso_id', 'company_name', 'company_logo_url', 'role', 'quote', 'is_featured'],
  cachePrefixes: ['home:', 'testimonials:'],
});

registerCrud('social-links', {
  table: 'social_links',
  pk: 'social_id',
  fields: ['platform', 'handle', 'url', 'icon_key', 'action_label', 'display_order', 'is_active'],
  cachePrefixes: ['home:', 'social:'],
});

registerCrud('brand-logos', {
  table: 'brand_logos',
  pk: 'logo_id',
  fields: ['version_label', 'title', 'description', 'logo_url', 'is_main', 'display_order', 'is_active'],
  cachePrefixes: ['home:', 'logos:'],
});

// ── App Settings bulk update ─────────────────────────────────────────────────
router.put('/settings', requireAuth, async (req, res) => {
  try {
    const entries = req.body?.settings && typeof req.body.settings === 'object' ? Object.entries(req.body.settings) : [];
    if (!entries.length) return fail(res, 'Provide settings object.', 400);
    for (const [key, val] of entries) {
      await query(
        `INSERT INTO app_settings (setting_key, setting_value) VALUES (?, ?)
         ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)`,
        [String(key).trim(), String(val ?? '')]
      );
    }
    cache.invalidate(['home:', 'settings:']);
    return ok(res, { updated: entries.length }, 'Settings saved and synced to mobile app.');
  } catch (err) {
    console.error('[PUT /api/settings]', err);
    return fail(res, 'Failed to update settings.');
  }
});

// ── Admin Contact Inbox ──────────────────────────────────────────────────────
router.get('/contact', requireAuth, async (_req, res) => {
  try {
    const rows = await query('SELECT * FROM contact_submissions ORDER BY submitted_at DESC, id DESC LIMIT 200');
    return ok(res, { submissions: rows, total: rows.length });
  } catch (err) {
    console.error('[GET /api/contact]', err);
    return fail(res, 'Failed to fetch contact submissions.');
  }
});

router.patch('/contact/:id/status', requireAuth, async (req, res) => {
  try {
    const status = String(req.body?.status || 'read');
    if (!['new', 'read', 'replied'].includes(status)) return fail(res, 'Invalid status.', 400);
    await query('UPDATE contact_submissions SET status = ? WHERE id = ?', [status, Number(req.params.id)]);
    return ok(res, { id: Number(req.params.id), status }, 'Status updated.');
  } catch (err) {
    console.error('[PATCH /api/contact/:id/status]', err);
    return fail(res, 'Failed to update status.');
  }
});

router.delete('/contact/:id', requireAuth, async (req, res) => {
  try {
    await query('DELETE FROM contact_submissions WHERE id = ?', [Number(req.params.id)]);
    return ok(res, { deleted: true }, 'Submission deleted.');
  } catch (err) {
    console.error('[DELETE /api/contact/:id]', err);
    return fail(res, 'Failed to delete submission.');
  }
});

// ── Admin Users Management ───────────────────────────────────────────────────
router.get('/users', requireAdmin, async (_req, res) => {
  try {
    const rows = await query('SELECT user_id, username, email, role, created_at FROM users ORDER BY user_id ASC');
    return ok(res, { users: rows });
  } catch (err) {
    console.error('[GET /api/users]', err);
    return fail(res, 'Failed to fetch users.');
  }
});

router.post('/users', requireAdmin, async (req, res) => {
  try {
    const username = String(req.body?.username || '').trim();
    const password = String(req.body?.password || '');
    const email = String(req.body?.email || '').trim() || null;
    const role = req.body?.role === 'admin' ? 'admin' : 'staff';
    if (!username || password.length < 6) return fail(res, 'Username and password (min 6 chars) required.', 400);
    const hash = await bcrypt.hash(password, 10);
    const result = await query('INSERT INTO users (username, password, email, role) VALUES (?, ?, ?, ?)', [username, hash, email, role]);
    return ok(res, { user_id: Number(result.insertId) }, 'User created.', undefined, 201);
  } catch (err) {
    return fail(res, err.code === 'ER_DUP_ENTRY' ? 'Username already exists.' : 'Failed to create user.', 400);
  }
});

router.delete('/users/:id', requireAdmin, async (req, res) => {
  try {
    if (Number(req.params.id) === Number(req.user.user_id)) return fail(res, 'Cannot delete your own account.', 400);
    await query('DELETE FROM users WHERE user_id = ?', [Number(req.params.id)]);
    return ok(res, { deleted: true }, 'User deleted.');
  } catch (err) {
    return fail(res, 'Failed to delete user.');
  }
});

module.exports = router;
