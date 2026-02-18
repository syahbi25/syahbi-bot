const express = require('express');
const cors = require('cors');
const axios = require('axios');
const QRCode = require('qrcode');
const pino = require('pino');
const fs = require('fs');
const path = require('path');

const app = express();
const PORT = process.env.PORT || 3001;
const LARAVEL_API = process.env.LARAVEL_API || 'http://localhost:8000/api';

// Logger setup
const logger = pino(
  pino.transport({
    target: 'pino-pretty',
    options: { colorize: true }
  })
);

// Enable CORS for all routes
app.use(cors({
  origin: ['http://localhost:8000', 'http://127.0.0.1:8000', 'http://localhost', 'http://127.0.0.1'],
  credentials: true,
  methods: ['GET', 'POST', 'OPTIONS'],
  allowedHeaders: ['Content-Type', 'Authorization']
}));

app.use(express.json());

// Store untuk WhatsApp sessions
const sessions = {};
const QR_CODES = {};

// Session manager
class WhatsAppSession {
  constructor(userId) {
    this.userId = userId;
    this.connectionState = null;
    this.socket = null;
    this.qrCode = null;
    this.phoneNumber = null;
    this.reconnectAttempts = 0;
    this.maxReconnectAttempts = 3;
    this.lastConnectionAttempt = null;
  }

  async initialize() {
    try {
      // Prevent rapid reconnection attempts
      const now = Date.now();
      if (this.lastConnectionAttempt && (now - this.lastConnectionAttempt) < 5000) {
        logger.warn(`[${this.userId}] Reconnect attempt too soon, waiting...`);
        return;
      }
      this.lastConnectionAttempt = now;

      const { default: makeWASocket, useMultiFileAuthState, DisconnectReason, fetchLatestBaileysVersion } = require('@adiwajshing/baileys');
      
      const sessionDir = path.join(__dirname, 'sessions', `user-${this.userId}`);
      if (!fs.existsSync(sessionDir)) {
        fs.mkdirSync(sessionDir, { recursive: true });
      }

      const { state, saveCreds } = await useMultiFileAuthState(`./sessions/user-${this.userId}`);
      const { version, isLatest } = await fetchLatestBaileysVersion();

      logger.info(`[${this.userId}] Initializing Socket connection... (Attempt: ${++this.reconnectAttempts}/${this.maxReconnectAttempts})`);
      
      // Close existing socket if any
      if (this.socket) {
        try {
          this.socket.end();
        } catch (e) {}
      }

      this.socket = makeWASocket({
        version,
        logger: pino({ level: 'warn' }),
        printQRInTerminal: false,
        auth: state,
        browser: ['WhatsApp Bot', 'Chrome', '121.0.6167.184'],
        syncFullHistory: false,
        shouldIgnoreJid: jid => /status@broadcast/.test(jid),
      });

      // QR Code event
      this.socket.ev.on('connection.update', async (update) => {
        const { connection, connectionState, lastDisconnect, qr, isOnline } = update;

        if (qr) {
          logger.info(`[${this.userId}] 📱 QR Event received, generating QR Code...`);
          try {
            const qrDataUrl = await QRCode.toDataURL(qr);
            this.qrCode = qrDataUrl;
            QR_CODES[this.userId] = qrDataUrl;
            this.reconnectAttempts = 0; // Reset reconnect attempts once we get QR
            
            logger.info(`[${this.userId}] ✓ QR Code generated and stored`);
            
            // Notify Laravel
            await this.notifyLaravel({
              event: 'qr_generated',
              qr_code: qrDataUrl,
              status: 'pending'
            });
          } catch (err) {
            logger.error(`[${this.userId}] ❌ QR Code generation failed:`, err.message);
          }
        }

        if (connection === 'open') {
          logger.info(`[${this.userId}] ✅ WhatsApp Connected!`);
          this.connectionState = 'connected';
          this.reconnectAttempts = 0;
          
          // Get phone number
          if (this.socket.user) {
            this.phoneNumber = this.socket.user.id.replace(/[^\d]/g, '');
          }

          await this.notifyLaravel({
            event: 'connected',
            phone_number: this.phoneNumber,
            status: 'connected'
          });
        }

        if (connection === 'close') {
          const statusCode = (lastDisconnect?.error)?.output?.statusCode;
          const errorMsg = (lastDisconnect?.error)?.message || 'Unknown';
          
          logger.warn(`[${this.userId}] ⚠️ Connection closed [Code: ${statusCode}, Error: ${errorMsg}]`);
          
          this.connectionState = 'disconnected';
          
          const isLoggedOut = statusCode === DisconnectReason.loggedOut;
          const shouldReconnect = !isLoggedOut && this.reconnectAttempts < this.maxReconnectAttempts;
          
          if (shouldReconnect) {
            logger.info(`[${this.userId}] 🔄 Reconnecting in 5 seconds...`);
            setTimeout(() => this.initialize(), 5000);
          } else {
            logger.info(`[${this.userId}] 🛑 No more reconnect attempts or logged out.`);
            delete sessions[this.userId];
            delete QR_CODES[this.userId];
            await this.notifyLaravel({
              event: 'logged_out',
              status: 'disconnected'
            });
          }
        }
      });

      // Listen to creds update
      this.socket.ev.on('creds.update', saveCreds);

      // Listen to incoming messages
      this.socket.ev.on('messages.upsert', async (m) => {
        const message = m.messages[0];
        if (!message.key.fromMe && message.message) {
          try {
            const from = message.key.remoteJid;
            const messageText = message.message.conversation || 
                               message.message.extendedTextMessage?.text ||
                               '[Media Message]';

            logger.info(`[${this.userId}] Incoming from ${from}: ${messageText.substring(0, 50)}`);

            // Send to Laravel API
            await axios.post(`${LARAVEL_API}/incoming-message`, {
              user_id: this.userId,
              from: from,
              message: messageText,
              message_id: message.key.id,
              timestamp: message.messageTimestamp
            }).catch(err => {
              logger.error(`[${this.userId}] Failed to notify Laravel:`, err.message);
            });
          } catch (err) {
            logger.error(`[${this.userId}] Error processing message:`, err);
          }
        }
      });

      logger.info(`[${this.userId}] ✓ Socket listener registered, waiting for QR event...`);
    } catch (err) {
      logger.error(`[${this.userId}] ❌ Socket initialization error:`, err.message);
      this.connectionState = 'error';
      
      // Retry after delay
      if (this.reconnectAttempts < this.maxReconnectAttempts) {
        logger.info(`[${this.userId}] 🔄 Retrying in 5 seconds...`);
        setTimeout(() => this.initialize(), 5000);
      }
    }
  }

  async notifyLaravel(data) {
    try {
      await axios.post(`${LARAVEL_API}/wa-session-update`, {
        user_id: this.userId,
        ...data
      }, {
        timeout: 5000
      });
    } catch (err) {
      logger.error(`[${this.userId}] Notify Laravel error:`, err.message);
    }
  }

  async sendMessage(to, message) {
    try {
      if (!this.socket || !this.connectionState === 'connected') {
        throw new Error('WhatsApp not connected');
      }

      const jid = to.includes('@') ? to : `${to}@s.whatsapp.net`;
      
      await this.socket.sendMessage(jid, { text: message });
      
      logger.info(`[${this.userId}] Message sent to ${to}`);
      
      // Notify Laravel
      await this.notifyLaravel({
        event: 'message_sent',
        to: to,
        message: message,
        status: 'sent'
      });

      return { success: true, message: 'Message sent' };
    } catch (err) {
      logger.error(`[${this.userId}] Send message error:`, err.message);
      throw err;
    }
  }

  async disconnect() {
    try {
      if (this.socket) {
        await this.socket.logout();
        this.socket = null;
      }
      this.connectionState = 'disconnected';
      delete sessions[this.userId];
      delete QR_CODES[this.userId];
      logger.info(`[${this.userId}] Disconnected`);
    } catch (err) {
      logger.error(`[${this.userId}] Disconnect error:`, err);
    }
  }
}

// Routes

// Get or create QR code
app.post('/api/get-qr/:userId', async (req, res) => {
  try {
    const { userId } = req.params;
    
    // If session exists and has QR, return it
    if (sessions[userId] && QR_CODES[userId]) {
      return res.json({
        success: true,
        qr_code: QR_CODES[userId],
        status: 'pending'
      });
    }

    // Create new session
    if (!sessions[userId]) {
      sessions[userId] = new WhatsAppSession(userId);
      await sessions[userId].initialize();
    }

    // Wait for QR code (max 30 seconds)
    let attempts = 0;
    while (!QR_CODES[userId] && attempts < 60) {
      await new Promise(r => setTimeout(r, 500));
      attempts++;
    }

    if (QR_CODES[userId]) {
      res.json({
        success: true,
        qr_code: QR_CODES[userId],
        status: 'pending'
      });
    } else {
      res.status(500).json({
        success: false,
        message: 'Failed to generate QR code'
      });
    }
  } catch (err) {
    logger.error('Get QR error:', err);
    res.status(500).json({
      success: false,
      message: err.message
    });
  }
});

// Check session status
app.get('/api/status/:userId', (req, res) => {
  try {
    const { userId } = req.params;
    const session = sessions[userId];

    if (!session) {
      return res.json({
        success: true,
        status: 'not_connected',
        phone_number: null
      });
    }

    res.json({
      success: true,
      status: session.connectionState || 'pending',
      phone_number: session.phoneNumber
    });
  } catch (err) {
    logger.error('Check status error:', err);
    res.status(500).json({
      success: false,
      message: err.message
    });
  }
});

// Send message
app.post('/api/send-message/:userId', async (req, res) => {
  try {
    const { userId } = req.params;
    const { to, message } = req.body;

    const session = sessions[userId];
    if (!session) {
      return res.status(400).json({
        success: false,
        message: 'Session not found'
      });
    }

    const result = await session.sendMessage(to, message);
    res.json(result);
  } catch (err) {
    logger.error('Send message error:', err);
    res.status(500).json({
      success: false,
      message: err.message
    });
  }
});

// Disconnect
app.post('/api/disconnect/:userId', async (req, res) => {
  try {
    const { userId } = req.params;
    const session = sessions[userId];

    if (session) {
      await session.disconnect();
    }

    res.json({
      success: true,
      message: 'Disconnected'
    });
  } catch (err) {
    logger.error('Disconnect error:', err);
    res.status(500).json({
      success: false,
      message: err.message
    });
  }
});

// Health check
app.get('/health', (req, res) => {
  res.json({
    status: 'ok',
    timestamp: new Date().toISOString(),
    sessions: Object.keys(sessions).length
  });
});

// Start server
app.listen(PORT, () => {
  logger.info(`WhatsApp Bot Service listening on port ${PORT}`);
});
