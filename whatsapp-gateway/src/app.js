const crypto = require('crypto');
const express = require('express');
const cors = require('cors');
const rateLimit = require('express-rate-limit');
const env = require('./config/env');
const routes = require('./routes');
const logger = require('./utils/logger');
const { notFound, errorHandler } = require('./utils/errorHandler');

function isValidApiKey(provided, expected) {
  if (typeof provided !== 'string' || typeof expected !== 'string' || !expected) {
    return false;
  }
  const a = Buffer.from(provided, 'utf8');
  const b = Buffer.from(expected, 'utf8');
  if (a.length !== b.length) {
    return false;
  }
  return crypto.timingSafeEqual(a, b);
}

const allowedOrigins = env.CORS_ORIGIN
  ? env.CORS_ORIGIN.split(',').map((o) => o.trim()).filter(Boolean)
  : [];

const app = express();

app.use(cors({
  origin: allowedOrigins.length > 0 ? allowedOrigins : false
}));
app.use(express.json({ limit: '1mb' }));
app.use(express.urlencoded({ extended: true }));

const limiter = rateLimit({
  windowMs: env.RATE_LIMIT_WINDOW_MS,
  max: env.RATE_LIMIT_MAX,
  standardHeaders: true,
  legacyHeaders: false
});

app.use(limiter);

app.use((req, res, next) => {
  if (req.path === '/health') {
    return next();
  }

  const provided = req.headers[env.API_KEY_HEADER];
  if (!isValidApiKey(provided, env.API_KEY)) {
    return res.status(401).json({
      success: false,
      message: 'Unauthorized',
      data: {}
    });
  }

  return next();
});

app.use((req, res, next) => {
  const start = Date.now();
  res.on('finish', () => {
    const duration = Date.now() - start;
    logger.info(`${req.method} ${req.originalUrl} ${res.statusCode} ${duration}ms`);
  });
  next();
});

app.use('/', routes);

app.use(notFound);
app.use(errorHandler);

module.exports = app;
