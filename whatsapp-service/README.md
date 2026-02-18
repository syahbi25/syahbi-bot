# WhatsApp Bot Service

Baileys-based WhatsApp Web integration service. Handles QR code generation, session management, and message forwarding.

## 🚀 Quick Start (Local)

```bash
# Install dependencies
npm install

# Start development
npm run dev

# Start production
npm start
```

Service runs on `http://localhost:3001` by default.

## 📁 Structure

- `server.js` - Main Express server with Baileys integration
- `package.json` - Dependencies and scripts
- `.env` - Environment variables (copy from `.env.example`)
- `sessions/` - WhatsApp authentication storage (auto-created)

## 🔧 Environment Variables

| Variable | Default | Description |
|----------|---------|-------------|
| PORT | 3001 | Server port |
| LARAVEL_API | http://localhost:8000/api | Laravel API endpoint |
| NODE_ENV | development | Environment mode |

## 📡 API Endpoints

### Health Check
```bash
GET /health
```

### Generate QR Code
```bash
POST /api/get-qr/:userId
```

### Check Status
```bash
GET /api/status/:userId
```

### Send Message
```bash
POST /api/send-message/:userId
Body: { to: "", message: "" }
```

### Disconnect
```bash
POST /api/disconnect/:userId
```

## 🌐 Deployment

### Local Docker
```bash
docker build -t whatsapp-service .
docker run -p 3001:3001 whatsapp-service
```

### Railway.app
See [RAILWAY_DEPLOYMENT_GUIDE.md](../RAILWAY_DEPLOYMENT_GUIDE.md)

### Replit
1. Fork this directory to Replit
2. Set environment variables
3. Run `npm install && npm start`

## 🐛 Troubleshooting

### QR not generating
- Check logs for "Connection Failure"
- WhatsApp may be blocking the connection
- Ensure network access is not restricted

### Messages not sending
- Verify phone is still connected
- Check Laravel API endpoint is accessible
- Review error logs for details

### Memory issues
- Increase Node memory: `node --max-old-space-size=512 server.js`
- Clear sessions folder if too many old sessions

## 📚 Documentation

- [Baileys GitHub](https://github.com/WhiskeySockets/Baileys)
- [Express.js Guide](https://expressjs.com)
- [Railway Docs](https://docs.railway.app)

## ⚠️ Legal Notice

This service uses Baileys, an unofficial WhatsApp Web library. WhatsApp does not officially support this method. Use at your own risk and comply with WhatsApp's Terms of Service.

## 📜 License

Same as parent project
