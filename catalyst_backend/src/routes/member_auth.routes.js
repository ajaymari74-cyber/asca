'use strict';

const express = require('express');
const bcrypt = require('bcryptjs');
const jwt = require('jsonwebtoken');
const { query, getTableColumns } = require('../config/db');
const { requireAuth: requireAdminToken } = require('../middleware/auth');
const { ok, fail, buildFileUrl } = require('../utils/response');

const router = express.Router();
const JWT_SECRET = process.env.JWT_SECRET || 'astra-dev-fallback-secret-change-in-production';

function signMemberToken(member) {
  return jwt.sign(
    {
      scope: 'member',
      asso_id: member.asso_id,
      name: member.name,
      user_type: member.user_type,
      regno: member.regno || '',
      batch: member.batch || '',
    },
    JWT_SECRET,
    { expiresIn: '3650d' }
  );
}

function getOptionalMember(req) {
  const authHeader = req.headers.authorization || '';
  const token = authHeader.startsWith('Bearer ') ? authHeader.slice(7).trim() : '';
  if (!token) return null;
  try {
    return jwt.verify(token, JWT_SECRET);
  } catch {
    return null;
  }
}

async function getMemberCommittees(assoId) {
  const rows = await query(
    `SELECT cm.committee_id, cm.academic_year, c.committee_name
     FROM committee_members cm
     JOIN committees c ON c.committee_id = cm.committee_id
     WHERE cm.asso_id = ?
     ORDER BY cm.academic_year DESC, c.committee_id ASC`,
    [assoId]
  );
  return rows.map((r) => ({
    committee_id: Number(r.committee_id),
    committee_name: r.committee_name,
    academic_year: r.academic_year || '',
  }));
}

// ── POST /api/app-auth/login — Student & Staff Login (No public signup!) ────
router.post('/login', async (req, res) => {
  try {
    const loginId = String(req.body?.login_id || '').trim();
    const password = String(req.body?.password || '');
    const expectedRole = String(req.body?.login_type || '').toLowerCase(); // 'student' | 'staff'

    if (!loginId || !password) {
      return fail(res, 'Please enter both Login ID and Password.', 400);
    }

    const cols = await getTableColumns('master');
    if (!cols.has('password_hash') || !cols.has('is_login_enabled')) {
      return fail(
        res,
        'Login columns are not yet enabled in the database. Please run the ASCA migration SQL first.',
        503
      );
    }

    // Match by ASCA ID, Register Number, or Email
    const rows = await query(
      `SELECT asso_id, name, regno, batch, email, user_type, designation, qualification, img_url,
              password_hash, is_login_enabled
       FROM master
       WHERE asso_id = ? OR regno = ? OR email = ?
       LIMIT 1`,
      [loginId, loginId, loginId]
    );

    if (!rows.length) {
      return fail(
        res,
        'Login ID not found. If you do not have login access, please contact the Student Secretary or Web Team members.',
        401
      );
    }

    const member = rows[0];
    const isStaff = String(member.user_type).toLowerCase() === 'faculty';
    if (expectedRole === 'staff' && !isStaff) {
      return fail(res, 'This account is not registered as Staff. Please switch to Student Login.', 403);
    }
    if (expectedRole === 'student' && isStaff) {
      return fail(res, 'This account is registered as Staff. Please switch to Staff Login.', 403);
    }

    if (!member.is_login_enabled || !member.password_hash) {
      return fail(
        res,
        'Login is not yet activated for your ID. Please contact the Student Secretary or Web Team members.',
        403
      );
    }

    const normalizedHash = String(member.password_hash).replace(/^\$2y\$/, '$2a$');
    const valid = await bcrypt.compare(password, normalizedHash);
    if (!valid) {
      return fail(res, 'Incorrect password. Please try again or contact the Web Team.', 401);
    }

    await query('UPDATE master SET last_login_at = NOW() WHERE asso_id = ?', [member.asso_id]);
    const committees = await getMemberCommittees(member.asso_id);
    const token = signMemberToken(member);

    return ok(
      res,
      {
        token,
        member: {
          asso_id: member.asso_id,
          name: member.name,
          regno: member.regno || '',
          batch: member.batch || '',
          email: member.email || '',
          user_type: member.user_type,
          designation: member.designation || '',
          qualification: member.qualification || '',
          img_url: buildFileUrl(member.img_url),
          committees,
          committee_ids: [...new Set(committees.map((c) => c.committee_id))],
        },
      },
      `Welcome back, ${member.name}!`
    );
  } catch (err) {
    console.error('[POST /api/app-auth/login]', err);
    if (err.code === 'ER_ACCESS_DENIED_ERROR' || err.code === 'ECONNREFUSED' || err.code === 'ETIMEDOUT') {
      return fail(
        res,
        'Database connection is blocked by Hostinger Remote MySQL. Whitelist Catalyst IP (103.89.74.25) or % in Hostinger hPanel.',
        503
      );
    }
    return fail(res, 'Unable to sign in right now. Please try again.');
  }
});

// ── GET /api/app-auth/me — Refresh current logged-in member & committees ────
router.get('/me', async (req, res) => {
  const payload = getOptionalMember(req);
  if (!payload || !payload.asso_id) {
    return fail(res, 'Authentication required.', 401);
  }
  try {
    const rows = await query(
      `SELECT asso_id, name, regno, batch, email, user_type, designation, qualification, img_url
       FROM master WHERE asso_id = ? LIMIT 1`,
      [payload.asso_id]
    );
    if (!rows.length) return fail(res, 'Account not found.', 404);
    const member = rows[0];
    const committees = await getMemberCommittees(member.asso_id);
    return ok(res, {
      member: {
        ...member,
        img_url: buildFileUrl(member.img_url),
        committees,
        committee_ids: [...new Set(committees.map((c) => c.committee_id))],
      },
    });
  } catch (err) {
    console.error('[GET /api/app-auth/me]', err);
    return fail(res, 'Failed to fetch profile.');
  }
});

// ── POST /api/app-auth/set-password — Admin/CRM sets Student or Staff login ─
router.post('/set-password', requireAdminToken, async (req, res) => {
  try {
    const assoId = String(req.body?.asso_id || '').trim();
    const password = String(req.body?.password || '');
    const enabled = req.body?.is_login_enabled === false || req.body?.is_login_enabled === 0 ? 0 : 1;

    if (!assoId || (enabled && password.length < 6)) {
      return fail(res, 'Valid asso_id and password (min 6 chars) are required.', 400);
    }

    if (password.length >= 6) {
      const hash = await bcrypt.hash(password, 10);
      await query('UPDATE master SET password_hash = ?, is_login_enabled = ? WHERE asso_id = ?', [
        hash,
        enabled,
        assoId,
      ]);
    } else {
      await query('UPDATE master SET is_login_enabled = ? WHERE asso_id = ?', [enabled, assoId]);
    }

    return ok(res, { asso_id: assoId, is_login_enabled: Boolean(enabled) }, 'Member login updated.');
  } catch (err) {
    console.error('[POST /api/app-auth/set-password]', err);
    return fail(res, 'Failed to update member login.');
  }
});

module.exports = router;
module.exports.getOptionalMember = getOptionalMember;
