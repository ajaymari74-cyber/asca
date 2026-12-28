'use strict';

const express = require('express');
const { qbQuery } = require('../config/db');
const cache = require('../utils/cache');
const { requireAuth } = require('../middleware/auth');
const { ok, fail } = require('../utils/response');

const router = express.Router();

function normalizeSemester(sem) {
  if (!sem) return '';
  const m = String(sem).match(/(\d+)/);
  return m ? `Semester ${m[1]}` : String(sem).trim();
}

// Strict BCA-ONLY filter — matches all variations used in questionbank/
const BCA_SQL_FILTER = `
  UPPER(graduation) = 'UG'
  AND (
    UPPER(course) LIKE '%B.C.A%'
    OR UPPER(course) LIKE '%BCA%'
    OR UPPER(course) LIKE '%COMPUTER APPLICATION%'
  )
`;

// ── GET /api/questionbank/bca — MANDATORY LOGIN + STRICT BCA-ONLY + SEPARATE QB DB ──
router.get('/bca', requireAuth, async (req, res) => {
  try {
    const semester = req.query.semester ? String(req.query.semester).trim() : '';
    const year = req.query.year ? Number(req.query.year) : 0;
    const paperType = req.query.paper_type ? String(req.query.paper_type).trim() : '';
    const search = req.query.search ? String(req.query.search).trim() : '';

    const cacheKey = `qb:bca:${semester}:${year}:${paperType}:${search}`;
    const cached = cache.get(cacheKey);
    if (cached) return ok(res, cached, 'BCA question papers fetched (cached)');

    const parts = [BCA_SQL_FILTER];
    const params = [];

    if (semester && semester !== 'All') {
      const m = semester.match(/(\d+)/);
      if (m) {
        parts.push('(LOWER(semester) = ? OR LOWER(semester) = ? OR semester LIKE ?)');
        params.push(`semester ${m[1]}`, `sem ${m[1]}`, `%${m[1]}%`);
      } else {
        parts.push('LOWER(semester) = LOWER(?)');
        params.push(semester);
      }
    }
    if (year > 0) {
      parts.push('year = ?');
      params.push(year);
    }
    if (paperType && paperType !== 'All') {
      parts.push('LOWER(paper_type) = LOWER(?)');
      params.push(paperType);
    }
    if (search) {
      parts.push('(subject_name LIKE ? OR subject_code LIKE ?)');
      params.push(`%${search}%`, `%${search}%`);
    }

    const where = `WHERE ${parts.join(' AND ')}`;

    const [papers, yearRows, semRows, typeRows] = await Promise.all([
      qbQuery(
        `SELECT paper_type, subject_code, subject_name, file_link, graduation, course, semester, year
         FROM question_papers
         ${where}
         ORDER BY year DESC, semester ASC, subject_code ASC`,
        params
      ),
      qbQuery(`SELECT DISTINCT year FROM question_papers WHERE ${BCA_SQL_FILTER} ORDER BY year DESC`),
      qbQuery(`SELECT DISTINCT semester FROM question_papers WHERE ${BCA_SQL_FILTER} ORDER BY semester ASC`),
      qbQuery(`SELECT DISTINCT paper_type FROM question_papers WHERE ${BCA_SQL_FILTER} AND paper_type IS NOT NULL AND paper_type != '' ORDER BY paper_type ASC`),
    ]);

    const data = {
      program: 'B.C.A. (Bachelor of Computer Application)',
      graduation: 'UG',
      papers: papers.map((p, idx) => ({
        paper_id: Number(p.paper_id || idx + 1),
        graduation: p.graduation,
        course: p.course,
        semester: normalizeSemester(p.semester),
        year: Number(p.year),
        subject_code: p.subject_code,
        paper_type: p.paper_type || 'Core',
        subject_name: p.subject_name,
        file_link: p.file_link,
      })),
      filters: {
        semesters: semRows.map((r) => normalizeSemester(r.semester)).filter((v, i, a) => v && a.indexOf(v) === i),
        years: yearRows.map((r) => Number(r.year)),
        paper_types: typeRows.map((r) => r.paper_type),
      },
      total: papers.length,
    };

    cache.set(cacheKey, data, 30000);
    return ok(res, data, 'BCA question papers fetched successfully.');
  } catch (err) {
    console.error('[GET /api/questionbank/bca]', err);
    return fail(res, 'Failed to fetch BCA question papers from Question Bank database.');
  }
});

// ── GET /api/questionbank — Full UG/PG query (Auth required) ─────────────────
router.get('/', requireAuth, async (req, res) => {
  try {
    const graduation = req.query.graduation ? String(req.query.graduation).trim() : '';
    const course = req.query.course ? String(req.query.course).trim() : '';
    const semester = req.query.semester ? String(req.query.semester).trim() : '';
    const year = req.query.year ? Number(req.query.year) : 0;
    const search = req.query.search ? String(req.query.search).trim() : '';

    const parts = [];
    const params = [];
    if (graduation && graduation !== 'All') { parts.push('graduation = ?'); params.push(graduation); }
    if (course && course !== 'All') { parts.push('course = ?'); params.push(course); }
    if (semester && semester !== 'All') {
      const m = semester.match(/(\d+)/);
      if (m) {
        parts.push('(LOWER(semester) = ? OR LOWER(semester) = ? OR semester LIKE ?)');
        params.push(`semester ${m[1]}`, `sem ${m[1]}`, `%${m[1]}%`);
      } else {
        parts.push('semester = ?');
        params.push(semester);
      }
    }
    if (year > 0) { parts.push('year = ?'); params.push(year); }
    if (search) {
      parts.push('(subject_name LIKE ? OR subject_code LIKE ? OR course LIKE ?)');
      params.push(`%${search}%`, `%${search}%`, `%${search}%`);
    }

    const where = parts.length ? `WHERE ${parts.join(' AND ')}` : '';
    const papers = await qbQuery(
      `SELECT graduation, course, semester, year, subject_code, paper_type, subject_name, file_link
       FROM question_papers ${where}
       ORDER BY year DESC, course ASC, semester ASC, subject_code ASC`,
      params
    );

    return ok(res, {
      papers: papers.map((p, idx) => ({
        paper_id: Number(p.paper_id || idx + 1),
        ...p,
        year: Number(p.year),
        semester: normalizeSemester(p.semester),
      })),
      total: papers.length,
    });
  } catch (err) {
    console.error('[GET /api/questionbank]', err);
    return fail(res, 'Failed to fetch question papers.');
  }
});

// ── POST /api/questionbank — Create paper (Auth required) ────────────────────
router.post('/', requireAuth, async (req, res) => {
  try {
    const graduation = String(req.body?.graduation || 'UG').toUpperCase() === 'PG' ? 'PG' : 'UG';
    const course = String(req.body?.course || '').trim();
    const semester = normalizeSemester(req.body?.semester || '');
    const year = Number(req.body?.year || 0);
    const subjectCode = String(req.body?.subject_code || '').trim().toUpperCase();
    const paperType = String(req.body?.paper_type || 'Core').trim();
    const subjectName = String(req.body?.subject_name || '').trim();
    const fileLink = String(req.body?.file_link || '').trim();

    if (!course || !semester || !year || !subjectCode || !subjectName || !fileLink) {
      return fail(res, 'course, semester, year, subject_code, subject_name, and file_link are required.', 400);
    }

    const dup = await qbQuery(
      `SELECT subject_code FROM question_papers
       WHERE graduation = ? AND course = ? AND semester = ? AND year = ? AND subject_code = ? LIMIT 1`,
      [graduation, course, semester, year, subjectCode]
    );
    if (dup.length) return fail(res, 'A question paper with this exact combination already exists.', 409);

    const result = await qbQuery(
      `INSERT INTO question_papers (graduation, course, semester, year, subject_code, paper_type, subject_name, file_link)
       VALUES (?, ?, ?, ?, ?, ?, ?, ?)`,
      [graduation, course, semester, year, subjectCode, paperType, subjectName, fileLink]
    );

    cache.invalidate(['qb:', 'home:']);
    return ok(res, { id: Number(result.insertId || 0) }, 'Question paper added successfully.', undefined, 201);
  } catch (err) {
    console.error('[POST /api/questionbank]', err);
    return fail(res, 'Failed to add question paper.');
  }
});

module.exports = router;
