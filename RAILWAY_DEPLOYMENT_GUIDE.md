# WhatsApp Bot Service - Railway Deployment Guide

## ✅ Why Railway?

- **Free tier**: $5/month credits (enough for testing)
- **Easy deployment**: Connect GitHub, auto-deploy
- **Environment variables**: Simple configuration
- **Linux environment**: Baileys works better than Windows
- **Uptime**: 99.9% uptime SLA
- **No credit card**: Start free without payment

---

## 📋 Prerequisites

- Railway account (free signup at [railway.app](https://railway.app))
- GitHub account with this repository
- (Optional) GitHub CLI installed locally

---

## 🚀 Quick Setup (5 minutes)

### Step 1: Push Code to GitHub

```bash
cd c:\Project_syahbi\laragon\www\syahbi-bot\whatsapp-service

# Initialize git if not already done
git init
git add .
git commit -m "Initial Baileys WhatsApp service"

# Add GitHub remote and push
git remote add origin https://github.com/YOUR_USERNAME/syahbi-bot-service.git
git push -u origin main
```

### Step 2: Create Railway Project

1. Go to [railway.app](https://railway.app)
2. Click **"Create New Project"**
3. Select **"Deploy from GitHub"**
4. Connect your GitHub account
5. Select `syahbi-bot-service` repository
6. Wait for auto-detection (should detect Node.js)

### Step 3: Set Environment Variables

In Railway dashboard:
1. Go to **Variables** tab
2. Click **"New Variable"**
3. Add these variables:

```
LARAVEL_API=https://your-laravel-domain.com/api
NODE_ENV=production
```

**Important:** Replace `https://your-laravel-domain.com` with your actual Laravel URL

If testing locally:
```
LARAVEL_API=http://YOUR_IP:8000/api
```

### Step 4: Get the Public URL

1. After deployment, go to **Settings** tab
2. Look for **"Public URL"** or **"Domain"**
3. Copy the URL (format: `https://your-project-railway.app`)

### Step 5: Update Laravel Configuration

Update `.env` in your Laravel project:

```env
WHATSAPP_SERVICE_URL=https://your-project-railway.app
```

Then restart Laravel:
```bash
php artisan config:cache
php artisan cache:clear
```

---

## 🔧 Advanced Configuration

### Custom Domain (Optional)

1. In Railway dashboard → Settings
2. Add your custom domain
3. Update DNS records as shown

### Monitoring Logs

1. Railway dashboard → Settings → Logs
2. View real-time logs from your service
3. Check for errors and connection issues

### Database (If Needed)

Railway can auto-provision MySQL if needed:
1. New button in dashboard → Database
2. Select MySQL
3. Auto-linked to your project

---

## 📱 Testing the Deployment

### Test QR Generation

```bash
curl -X POST https://your-project-railway.app/api/get-qr/1 \
  -H "Content-Type: application/json"
```

Expected response:
```json
{
  "success": true,
  "qr_code": "data:image/png;base64,..."
}
```

### Test Health Check

```bash
curl https://your-project-railway.app/health
```

Expected response:
```json
{
  "status": "ok",
  "timestamp": "2026-02-18T17:00:00Z",
  "sessions": 0
}
```

---

## 🔌 Laravel Integration

### Option 1: Update .env (Recommended)

```env
WHATSAPP_SERVICE_URL=https://railway-url.railway.app
```

### Option 2: Update config/services.php

```php
'whatsapp' => [
    'url' => env('WHATSAPP_SERVICE_URL', 'http://localhost:3001'),
],
```

---

## 🛠️ Troubleshooting

### Issue: "Connection Failure (Code 405)"

**Cause**: WhatsApp API blocks the connection
**Solution**: This is normal - Baileys sometimes needs multiple reconnect attempts

### Issue: "Failed to notify Laravel"

**Cause**: LARAVEL_API environment variable is incorrect
**Solution**: 
1. Check the URL in Railway environment variables
2. Make sure Laravel is accessible from the internet
3. Check Laravel firewall/CORS settings

### Issue: Service keeps restarting

**Cause**: Socket connection failing repeatedly
**Solution**: 
1. Check logs in Railway dashboard
2. Restart the service (Redeploy option)
3. Clear sessions: Delete `/sessions` folder on next deploy

### Issue: QR code not generating after 30 seconds

**Cause**: Baileys socket still initializing or blocked
**Solution**: 
1. Check "Connection Failure" errors in logs
2. Try refreshing the page
3. Wait 1-2 minutes for QR to appear

---

## 📊 Monitoring

### Key Metrics to Watch

1. **Memory Usage**: Should stay under 512MB
2. **CPU**: Should be < 50% during idle
3. **Status Code 2xx**: QR generation endpoint should return 200
4. **Connection Attempts**: Look for rapid connection/disconnect cycles

### Set Up Alerts

In Railway Settings:
1. Enable email notifications
2. Alert if service goes down
3. Alert if memory exceeds threshold

---

## 🔐 Security Notes

1. **Never commit `.env` file** to GitHub (use `.env.example`)
2. **LARAVEL_API** should use HTTPS in production
3. **Enable API authentication** on Laravel webhook endpoints
4. **Rate limit** the `/api/get-qr` endpoint to prevent abuse

---

## 📈 Scaling

### If You Get High Usage

1. **Upgrade plan**: Railway offers paid tiers ($5, $10, $20/month)
2. **Use Database**: Store sessions in Railway MySQL instead of files
3. **Multi-instance**: Deploy multiple service instances with load balancer

---

## 🚪 Exit Railway

If you decide to switch later:

1. Download credentials/sessions from Railway storage (if needed)
2. Update WHATSAPP_SERVICE_URL in Laravel .env
3. Deploy to your own server

---

## 📞 Support

- Railway Docs: https://docs.railway.app
- Baileys GitHub: https://github.com/WhiskeySockets/Baileys
- Email: support@railway.app

---

## ✅ Deployment Checklist

- [ ] Repository pushed to GitHub
- [ ] Fork/clone into Railway
- [ ] Environment variables set (LARAVEL_API)
- [ ] Deployment completed (no errors)
- [ ] Public URL obtained
- [ ] Laravel .env updated (WHATSAPP_SERVICE_URL)
- [ ] Health check working (curl /health)
- [ ] QR endpoint responding (curl /api/get-qr/1)
- [ ] Laravel config cached (`php artisan config:cache`)
- [ ] Browser test: Open QR page
- [ ] Monitor logs for issues

---

Done! Your WhatsApp Baileys service is now running on Railway ☁️
