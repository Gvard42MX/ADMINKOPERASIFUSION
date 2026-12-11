const crypto = require('crypto');
const http = require('http');
const { Server } = require('socket.io');
const env = require('./src/config/env');
const logger = require('./src/utils/logger');
const app = require('./src/app');
const { initAllDevices } = require('./src/whatsapp/client');
const { startWorker } = require('./src/queue/worker');

if (!env.API_KEY || (env.NODE_ENV === 'production' && env.API_KEY.length < 32)) {
  logger.error('Refusing to start: API_KEY must be set (and at least 32 characters in production).');
  process.exit(1);
}

function isValidSocketKey(provided) {
  if (typeof provided !== 'string' || !env.API_KEY) {
    return false;
  }
  const a = Buffer.from(provided, 'utf8');
  const b = Buffer.from(env.API_KEY, 'utf8');
  return a.length === b.length && crypto.timingSafeEqual(a, b);
}

const allowedOrigins = env.CORS_ORIGIN
  ? env.CORS_ORIGIN.split(',').map((o) => o.trim()).filter(Boolean)
  : [];

const server = http.createServer(app);
let io;

if (env.SOCKET_ENABLED) {
  io = new Server(server, {
    cors: { origin: allowedOrigins.length > 0 ? allowedOrigins : false }
  });

  io.use((socket, next) => {
    const provided = socket.handshake.auth?.apiKey || socket.handshake.headers[env.API_KEY_HEADER];
    if (!isValidSocketKey(provided)) {
      return next(new Error('Unauthorized'));
    }
    return next();
  });

  io.on('connection', (socket) => {
    logger.info(`Socket connected: ${socket.id}`);
  });
}

if (env.RUN_WORKER) {
  initAllDevices({ io }).catch((err) => {
    logger.error(`WhatsApp init failed: ${err.message}`);
  });

  startWorker().catch((err) => {
    logger.error(`Worker failed: ${err.message}`);
  });
} else {
  logger.info('RUN_WORKER=false. API will run without WhatsApp connection.');
}

server.listen(env.PORT, env.HOST, () => {
  logger.info(`Server running on http://${env.HOST}:${env.PORT}`);
});
