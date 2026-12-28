'use strict';

const mysql = require('mysql2/promise');

// Primary Database Pool — Hostinger MySQL (u671259361_Astra2k26)
const pool = mysql.createPool({
  host: process.env.DB_HOST || 'srv1002.hstgr.io',
  port: Number(process.env.DB_PORT || 3306),
  database: process.env.DB_NAME || 'u671259361_Astra2k26',
  user: process.env.DB_USER || 'u671259361_AstraDev',
  password: process.env.DB_PASS || '',
  waitForConnections: true,
  connectionLimit: 12,
  maxIdle: 8,
  idleTimeout: 60000,
  queueLimit: 0,
  enableKeepAlive: true,
  keepAliveInitialDelay: 10000,
  charset: 'utf8mb4',
  timezone: '+00:00',
  connectTimeout: 10000,
});

// Separate Question Bank Database Pool (u671259361_question_bank — BCA Papers!)
const qbPool = mysql.createPool({
  host: process.env.QB_DB_HOST || process.env.DB_HOST || 'srv1002.hstgr.io',
  port: Number(process.env.QB_DB_PORT || process.env.DB_PORT || 3306),
  database: process.env.QB_DB_NAME || 'u671259361_question_bank',
  user: process.env.QB_DB_USER || 'u671259361_root1',
  password: process.env.QB_DB_PASS || process.env.DB_PASS || '',
  waitForConnections: true,
  connectionLimit: 6,
  maxIdle: 4,
  idleTimeout: 60000,
  queueLimit: 0,
  enableKeepAlive: true,
  keepAliveInitialDelay: 10000,
  charset: 'utf8mb4',
  timezone: '+00:00',
  connectTimeout: 10000,
});

async function query(sql, params = []) {
  const [rows] = await pool.execute(sql, params);
  return rows;
}

async function qbQuery(sql, params = []) {
  try {
    const [rows] = await qbPool.execute(sql, params);
    return rows;
  } catch (err) {
    // Graceful fallback to primary DB only if QB DB is missing table/unavailable
    if (err.code === 'ER_NO_SUCH_TABLE' || err.code === 'ER_ACCESS_DENIED_ERROR' || err.code === 'ER_BAD_DB_ERROR') {
      const [rows] = await pool.execute(sql, params);
      return rows;
    }
    throw err;
  }
}

async function ping() {
  const [rows] = await pool.query('SELECT 1 AS ok');
  return rows && rows[0] && rows[0].ok === 1;
}

async function pingQb() {
  try {
    const [rows] = await qbPool.query('SELECT 1 AS ok');
    return rows && rows[0] && rows[0].ok === 1;
  } catch {
    return false;
  }
}

const tableColumnsCache = new Map();

async function getTableColumns(tableName) {
  if (tableColumnsCache.has(tableName)) return tableColumnsCache.get(tableName);
  const rows = await query(
    `SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS
     WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?`,
    [tableName]
  );
  const set = new Set(rows.map((r) => r.COLUMN_NAME));
  tableColumnsCache.set(tableName, set);
  return set;
}

function clearSchemaCache() {
  tableColumnsCache.clear();
}

module.exports = { pool, qbPool, query, qbQuery, ping, pingQb, getTableColumns, clearSchemaCache };
