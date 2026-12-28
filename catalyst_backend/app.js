'use strict';

require('dotenv').config();
const express = require('express');
const cors = require('cors');
const compression = require('compression');
const helmet = require('helmet');
const rateLimit = require('express-rate-limit');

const { ping, pingQb } = require('./src/config/db');
const cache = require('./src/utils/cache');
const publicRoutes = require('./src/routes/public.routes');
const questionBankRoutes = require('./src/routes/questionbank.routes');
const adminRoutes = require('./src/routes/admin.routes');
const memberAuthRoutes = require('./src/routes/member_auth.routes');

const app = express();

// Trust proxy behind Zoho Catalyst AppSail gateway
app.set('trust proxy', 1);

// Security, Compression & Parsing
app.use(helmet({ crossOriginResourcePolicy: false }));
app.use(compression());

const allowedOrigins = (process.env.ALLOWED_ORIGINS || '*')
  .split(',')
  .map((o) => o.trim())
  .filter(Boolean);

app.use(
  cors({
    origin: allowedOrigins.includes('*') ? true : allowedOrigins,
    methods: ['GET', 'POST', 'PUT', 'PATCH', 'DELETE', 'OPTIONS'],
    allowedHeaders: ['Content-Type', 'Authorization', 'X-App-Client', 'X-Cache-Secret'],
  })
);

app.use(express.json({ limit: '5mb' }));
app.use(express.urlencoded({ extended: true, limit: '5mb' }));

// Gentle global rate limiting (fast APIs, protected from abuse)
app.use(
  '/api/',
  rateLimit({
    windowMs: 60 * 1000,
    max: 180,
    standardHeaders: true,
    legacyHeaders: false,
    message: { success: false, message: 'Too many requests, please slow down.' },
  })
);

// ── Health Check (required by Zoho Catalyst AppSail) ─────────────────────────
app.get('/health', async (_req, res) => {
  try {
    const [dbOk, qbOk] = await Promise.all([ping(), pingQb()]);
    return res.status(dbOk ? 200 : 503).json({
      status: dbOk ? 'ok' : 'degraded',
      service: 'asca-catalyst-backend',
      db: dbOk ? 'connected' : 'unreachable',
      qb_db: qbOk ? 'connected' : 'fallback_or_unreachable',
      cache: cache.stats(),
      uptimeSec: Math.round(process.uptime()),
      timestamp: new Date().toISOString(),
    });
  } catch (err) {
    return res.status(503).json({
      status: 'error',
      db: 'unreachable',
      qb_db: 'unreachable',
      error: err.message,
    });
  }
});

// Root info
app.get('/', (_req, res) => {
  res.json({
    service: 'ASCA — Association of Computer Application Common API Backend (Zoho Catalyst)',
    version: '2.0.0',
    status: 'running',
    endpoints: {
      health: '/health',
      home: '/api/home',
      bca_question_bank: '/api/questionbank/bca',
      announcements: '/api/announcements',
      activities: '/api/activities',
      committees: '/api/committees',
      gallery: '/api/gallery',
      placements: '/api/placements',
      awards: '/api/awards',
      chief_guests: '/api/chief-guests',
      mentors: '/api/mentors',
      partners: '/api/partners',
      testimonials: '/api/testimonials',
      settings: '/api/settings',
      social_links: '/api/social-links',
      search: '/api/search?q=',
      contact: '/api/contact',
      auth: '/api/auth/login',
    },
  });
});

// ── API Routes ───────────────────────────────────────────────────────────────
app.use('/api/questionbank', questionBankRoutes);
app.use('/api/app-auth', memberAuthRoutes);
app.use('/api', publicRoutes);
app.use('/api', adminRoutes);

// 404 Handler
app.use((req, res) => {
  res.status(404).json({
    success: false,
    message: `Route not found: ${req.method} ${req.originalUrl}`,
  });
});

// Global Error Handler
app.use((err, _req, res, _next) => {
  console.error('[UNHANDLED ERROR]', err);
  res.status(err.status || 500).json({
    success: false,
    message: err.message || 'Internal server error',
  });
});

// ALWAYS use X_ZOHO_CATALYST_LISTEN_PORT on Zoho Catalyst AppSail
const PORT = Number(process.env.X_ZOHO_CATALYST_LISTEN_PORT || process.env.PORT || 9000);
const server = app.listen(PORT, '0.0.0.0', () => {
  console.log(`🚀 ASCA Catalyst Backend listening on port ${PORT}`);
});

process.on('SIGTERM', () => {
  console.log('SIGTERM received — shutting down gracefully');
  server.close(() => process.exit(0));
});
