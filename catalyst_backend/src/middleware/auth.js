'use strict';

const jwt = require('jsonwebtoken');
const { fail } = require('../utils/response');

const JWT_SECRET = process.env.JWT_SECRET || 'astra-dev-fallback-secret-change-in-production';

function signToken(user) {
  return jwt.sign(
    {
      user_id: user.user_id,
      username: user.username,
      role: user.role || 'staff',
      email: user.email || null,
    },
    JWT_SECRET,
    { expiresIn: '3650d' }
  );
}

function requireAuth(req, res, next) {
  const authHeader = req.headers.authorization || '';
  const token = authHeader.startsWith('Bearer ') ? authHeader.slice(7).trim() : '';

  if (!token) {
    return fail(res, 'Authentication required. Provide Bearer token.', 401);
  }

  try {
    req.user = jwt.verify(token, JWT_SECRET);
    return next();
  } catch {
    return fail(res, 'Invalid or expired token.', 401);
  }
}

function requireAdmin(req, res, next) {
  return requireAuth(req, res, () => {
    if (req.user?.role !== 'admin') {
      return fail(res, 'Admin privileges required.', 403);
    }
    return next();
  });
}

function requireAdminOrWebhook(req, res, next) {
  const webhookSecret = process.env.CACHE_WEBHOOK_SECRET;
  const provided = req.headers['x-cache-secret'];
  if (webhookSecret && provided && provided === webhookSecret) {
    return next();
  }
  return requireAuth(req, res, next);
}

module.exports = { signToken, requireAuth, requireAdmin, requireAdminOrWebhook };
