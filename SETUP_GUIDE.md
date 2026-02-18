# WhatsApp Bot - Setup Guide

Ini adalah aplikasi WhatsApp Bot berbasis Laravel yang terintegrasi dengan Groq AI untuk automatic response.

## Fitur

- ✅ **Login/Authentication** - Login dan logout dengan role-based access (Admin, Operator)
- ✅ **QR Code Scanner** - Scan QR code untuk menghubungkan WhatsApp
- ✅ **Chat Management** - View dan kelola chat dari berbagai kontak
- ✅ **Database Logging** - Log semua pesan (incoming/outgoing), success, dan error
- ✅ **Groq AI Integration** - Auto-reply messages menggunakan Groq AI (gratis!)
- ✅ **Dashboard** - Lihat statistik, chat terbaru, dan logs

## Tech Stack

- **Framework**: Laravel 12
- **Database**: MySQL
- **Frontend**: Blade Templates (HTML/CSS/JavaScript)
- **AI Integration**: Groq API (Gratis)
- **Server**: PHP dengan Laragon

## Setup Instructions

### 1. Syarat Sistem

- PHP >= 8.2
- MySQL/MariaDB
- Composer
- Laragon (atau XAMPP/WAMP)

### 2. Instalasi

Aplikasi sudah diinstal di: `c:\Project_syahbi\laragon\www\syahbi-bot`

#### Step 1: Install Dependencies
```bash
cd c:\Project_syahbi\laragon\www\syahbi-bot
composer install
```

#### Step 2: Generate App Key
```bash
php artisan key:generate
```

Key sudah di-generate otomatis saat instalasi Laravel.

#### Step 3: Setup Database

1. Buka Database (PhpMyAdmin atau MySQL CLI)
2. Buat database dengan nama `wabi`
3. Database konfig sudah ada di `.env`

#### Step 4: Run Migrations
```bash
php artisan migrate
```

Ini akan membuat semua table yang diperlukan:
- `users` - User account management
- `wa_sessions` - WhatsApp session/QR code storage
- `wa_chats` - Chat history (incoming/outgoing)
- `wa_logs` - Activity logs

#### Step 5: Seed Database
```bash
php artisan db:seed
```

Ini akan membuat user test:
- **Email**: `admin@example.com` | **Password**: `password123` (Role: Admin)
- **Email**: `operator@example.com` | **Password**: `password123` (Role: Operator)

#### Step 6: Setup Groq API (Optional untuk AI)

1. Daftar di https://console.groq.com
2. Dapatkan API Key dari dashboard
3. Buka `.env` dan cari line:
   ```
   GROQ_API_KEY=your_groq_api_key_here
   ```
4. Ganti dengan API key Anda:
   ```
   GROQ_API_KEY=gsk_xxxxxxxxxxxxxxxxxxxx
   ```

### 3. Menjalankan Aplikasi

#### Option A: Menggunakan Laragon
1. Buka Laragon
2. Klik "Start All"
3. Buka browser: `http://localhost/syahbi-bot` atau `http://wabi.test`

#### Option B: Menggunakan PHP Built-in Server
```bash
cd c:\Project_syahbi\laragon\www\syahbi-bot
php artisan serve
```
Buka: `http://127.0.0.1:8000`

### 4. Akses Aplikasi

1. Buka browser: `http://localhost/syahbi-bot`
2. Login dengan:
   - **Email**: `admin@example.com`
   - **Password**: `password123`

## Halaman-Halaman Utama

### 1. **Login** (`/login`)
- Form login untuk authentication
- Role-based access (admin vs operator)

### 2. **Dashboard** (`/dashboard`)
- Statistik overview (total chats, messages sent/received)
- Status WhatsApp session
- Recent chats dan logs
- Quick access ke halaman lainnya

### 3. **Chat** (`/chat`)
- Daftar kontak yang sudah chatting
- Chat detail view dengan satu kontak
- Send message dengan auto-reply AI
- Real-time message display

### 4. **Scan QR Code** (`/whatsapp/qr`)
- Generate dan display QR code untuk WhatsApp
- Check connection status
- Disconnect session jika sudah terhubung

## Database Schema

### Users Table
```
- id (primary key)
- name
- email (unique)
- password (hashed)
- role (enum: admin, operator)
- is_active (boolean)
- timestamps
```

### wa_sessions Table
```
- id (primary key)
- user_id (foreign key)
- phone_number
- qr_code (text)
- status (enum: pending, connected, disconnected, error)
- session_data (json)
- connected_at (timestamp)
- last_activity_at (timestamp)
- timestamps
```

### wa_chats Table
```
- id (primary key)
- user_id (foreign key)
- contact_phone
- message (text)
- direction (enum: incoming, outgoing)
- status (enum: pending, sent, delivered, read, failed)
- media_url (nullable)
- message_type (text, image, document, etc)
- external_id (nullable, untuk WhatsApp API)
- timestamps
```

### wa_logs Table
```
- id (primary key)
- user_id (foreign key)
- wa_chat_id (nullable, foreign key)
- type (enum: success, error, warning, info)
- action (string, deskripsi action)
- message (text)
- data (json, untuk extra info)
- error_code (nullable)
- timestamps
```

## API Endpoints

### Authentication
- `POST /login` - Login user
- `POST /logout` - Logout user

### Dashboard
- `GET /dashboard` - Show dashboard

### Chat
- `GET /chat` - List contacts
- `GET /chat/{contactPhone}` - Show chat with contact
- `POST /chat/send` - Send message (+ auto AI reply)

### WhatsApp
- `GET /whatsapp/qr` - Show QR code page
- `POST /whatsapp/generate-qr` - Generate QR code
- `GET /whatsapp/status` - Check connection status
- `POST /whatsapp/disconnect` - Disconnect session

### Webhook (untuk future)
- `POST /webhook/whatsapp` - Receive incoming messages

## Groq AI Integration

### Cara Kerja:
1. User mengirim pesan via website
2. Pesan disimpan ke database
3. Groq AI generate response berdasarkan pesan
4. Auto-reply disimpan sebagai incoming message
5. Semua activity di-log ke database

### Models Available:
- `mixtral-8x7b-32768` - Fastest (default)
- `llama-2-70b-4096` - High quality
- `gemma-7b-it` - Balanced

### Cost:
- **Gratis!** Groq menyediakan free tier yang generous

## Troubleshooting

### Problem: Database connection error
**Solution**: 
- Pastikan MySQL running
- Check `.env` database credentials
- Jalankan: `php artisan migrate`

### Problem: Groq API not working
**Solution**:
- Pastikan GROQ_API_KEY sudah di-set di `.env`
- Check Groq API status di https://status.groq.com
- Cek logs di `storage/logs/laravel.log`

### Problem: 404 Not Found
**Solution**:
- Pastikan base URL benar di `APP_URL` di `.env`
- Jalankan: `php artisan cache:clear`
- Jalankan: `php artisan view:clear`

### Problem: Session database error
**Solution**:
```bash
php artisan migrate:fresh
php artisan db:seed
```

## File Struktur

```
syahbi-bot/
├── app/
│   ├── Http/Controllers/
│   │   ├── AuthController.php
│   │   ├── DashboardController.php
│   │   ├── ChatController.php
│   │   └── WhatsAppController.php
│   ├── Models/
│   │   ├── User.php
│   │   ├── WhatsAppChat.php
│   │   ├── WhatsAppSession.php
│   │   └── WhatsAppLog.php
│   └── Services/
│       └── GroqService.php
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/
│   └── views/
│       ├── auth/
│       │   └── login.blade.php
│       ├── chat/
│       │   ├── index.blade.php
│       │   └── show.blade.php
│       ├── whatsapp/
│       │   └── qr.blade.php
│       └── dashboard.blade.php
├── routes/
│   └── web.php
├── .env
└── ...
```

## Next Steps / TODO

Fitur yang bisa dikembangkan lebih lanjut:

1. **WhatsApp API Integration**
   - Integrate dengan WhatsApp Cloud API (official)
   - Send messages dari dashboard langsung ke WhatsApp
   - Receive real-time webhooks dari WhatsApp

2. **Advanced AI Features**
   - Custom AI personality/instructions per user
   - Training AI dengan konteks bisnis user
   - Support multiple AI providers (OpenAI, Anthropic, etc)

3. **Media Support**
   - Kirim/terima images, documents, voice messages
   - Media preview di chat interface

4. **Multi-Language**
   - Support untuk bahasa selain Indonesia
   - Localization framework setup

5. **Advanced Analytics**
   - Charts dan statistics dashboard
   - Export chat history
   - Performance monitoring

6. **User Management**
   - Kembangkan role & permission system
   - Team collaboration features
   - Shared inbox

7. **Automation**
   - Automated message rules
   - Scheduled messages
   - Smart reply suggestions

## Support & Documentation

- **Laravel Docs**: https://laravel.com/docs
- **Groq API Docs**: https://console.groq.com/docs
- **MySQL Admin**: http://localhost/phpmyadmin

## License

This project is created for educational purposes.

---

**Happy Coding! 🚀**
