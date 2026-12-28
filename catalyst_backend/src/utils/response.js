'use strict';

const MEDIA_BASE_URL = (process.env.MEDIA_BASE_URL || 'https://asca.gasckk.org.in').replace(/\/+$/, '');

function buildFileUrl(rawPath) {
  if (!rawPath || typeof rawPath !== 'string') return null;
  const trimmed = rawPath.trim();
  if (!trimmed) return null;
  if (/^https?:\/\//i.test(trimmed)) return trimmed;
  return `${MEDIA_BASE_URL}/${trimmed.replace(/^\/+/, '')}`;
}

function ok(res, data = null, message = 'OK', meta = undefined, statusCode = 200) {
  const payload = { success: true, message };
  if (data !== null) payload.data = data;
  if (meta !== undefined) payload.meta = meta;
  return res.status(statusCode).json(payload);
}

function fail(res, message = 'Something went wrong', statusCode = 500, errors = undefined) {
  const payload = { success: false, message };
  if (errors !== undefined) payload.errors = errors;
  return res.status(statusCode).json(payload);
}

function safeParseJson(val, fallback = []) {
  if (val === null || val === undefined) return fallback;
  if (Array.isArray(val) || typeof val === 'object') return val;
  if (typeof val === 'string') {
    const trimmed = val.trim();
    if (!trimmed) return fallback;
    try {
      return JSON.parse(trimmed);
    } catch {
      return fallback;
    }
  }
  return fallback;
}

function formatDateLabel(dateVal) {
  if (!dateVal) return null;
  const d = new Date(dateVal);
  if (Number.isNaN(d.getTime())) return String(dateVal);
  return d.toLocaleDateString('en-IN', { day: '2-digit', month: 'long', year: 'numeric' });
}

function toIsoDate(dateVal) {
  if (!dateVal) return null;
  const d = new Date(dateVal);
  if (Number.isNaN(d.getTime())) return String(dateVal);
  return d.toISOString().slice(0, 10);
}

module.exports = { buildFileUrl, ok, fail, safeParseJson, formatDateLabel, toIsoDate };
