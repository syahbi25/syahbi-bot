<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - WhatsApp Bot</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            background: #f5f5f5;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }
        .navbar {
            background: white;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar-brand {
            font-size: 24px;
            font-weight: bold;
            color: #333;
        }
        .navbar-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .logout-btn {
            color: #dc3545;
            text-decoration: none;
            cursor: pointer;
        }
        .container {
            max-width: 1200px;
            margin: 30px auto;
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 30px;
            padding: 0 20px;
        }
        .sidebar {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        .card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        .card h3 {
            margin: 0 0 15px 0;
            color: #333;
        }
        .menu-item {
            padding: 12px 15px;
            background: #f8f9fa;
            border-radius: 5px;
            text-decoration: none;
            color: #333;
            display: block;
            transition: background 0.2s;
            margin-bottom: 10px;
        }
        .menu-item:hover {
            background: #e9ecef;
        }
        .menu-item.active {
            background: #667eea;
            color: white;
        }
        .status-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 12px;
            font-weight: 600;
        }
        .status-connected {
            background: #d4edda;
            color: #155724;
        }
        .status-pending {
            background: #fff3cd;
            color: #856404;
        }
        .status-disconnected {
            background: #f8d7da;
            color: #721c24;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }
        .stat-box {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            text-align: center;
        }
        .stat-number {
            font-size: 28px;
            font-weight: bold;
            color: #667eea;
        }
        .stat-label {
            font-size: 12px;
            color: #666;
            margin-top: 5px;
        }
        .main-content {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        .recent-section h4 {
            margin-bottom: 15px;
            color: #333;
        }
        .chat-item {
            padding: 12px;
            background: #f8f9fa;
            border-radius: 5px;
            margin-bottom: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .chat-phone {
            font-weight: 600;
            color: #333;
        }
        .chat-time {
            font-size: 12px;
            color: #999;
        }
        .log-item {
            padding: 12px;
            border-left: 4px solid #667eea;
            background: #f8f9fa;
            margin-bottom: 10px;
            border-radius: 5px;
        }
        .log-action {
            font-weight: 600;
            color: #333;
        }
        .log-message {
            font-size: 13px;
            color: #666;
            margin-top: 5px;
        }
        .log-success {
            border-color: #28a745;
        }
        .log-error {
            border-color: #dc3545;
        }
        .log-warning {
            border-color: #ffc107;
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="navbar-brand">🤖 WhatsApp Bot</div>
        <div class="navbar-right">
            <div class="user-info">
                <span>Halo, {{ Auth::user()->name }}</span>
                <form action="{{ route('auth.logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="logout-btn" style="background: none; border: none; padding: 0;">Logout</button>
                </form>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="sidebar">
            <!-- Menu -->
            <div class="card">
                <h3>Menu</h3>
                <a href="{{ route('dashboard') }}" class="menu-item active">📊 Dashboard</a>
                <a href="{{ route('chat.index') }}" class="menu-item">💬 Chat</a>
                <a href="{{ route('whatsapp.qr') }}" class="menu-item">📱 Scan QR</a>
            </div>

            <!-- WhatsApp Status -->
            <div class="card">
                <h3>Status WhatsApp</h3>
                @if ($waSession)
                    <p style="margin-bottom: 10px;">
                        Status: 
                        <span class="status-badge status-{{ $waSession->status }}">
                            {{ ucfirst($waSession->status) }}
                        </span>
                    </p>
                    @if ($waSession->phone_number)
                        <p style="margin-bottom: 10px; color: #666; font-size: 14px;">
                            Nomor: {{ $waSession->phone_number }}
                        </p>
                    @endif
                    @if ($waSession->connected_at)
                        <p style="color: #666; font-size: 13px;">
                            Terhubung: {{ $waSession->connected_at->format('d M Y H:i') }}
                        </p>
                    @endif
                @else
                    <p style="color: #666;">Belum terhubung</p>
                @endif
                <a href="{{ route('whatsapp.qr') }}" class="btn-primary" style="margin-top: 15px; width: 100%; text-align: center;">Scan QR Code</a>
            </div>

            <!-- Statistics -->
            <div class="card">
                <h3>Statistik</h3>
                <div class="stats-grid">
                    <div class="stat-box">
                        <div class="stat-number">{{ $stats['total_chats'] }}</div>
                        <div class="stat-label">Total Chat</div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-number">{{ $stats['total_messages_sent'] }}</div>
                        <div class="stat-label">Terkirim</div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-number">{{ $stats['total_messages_received'] }}</div>
                        <div class="stat-label">Diterima</div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-number">{{ $stats['error_logs'] }}</div>
                        <div class="stat-label">Error</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="main-content">
            <!-- Recent Chats -->
            <div class="card">
                <div class="recent-section">
                    <h4>Chat Terbaru</h4>
                    @forelse ($recentChats as $chat)
                        <div class="chat-item">
                            <div>
                                <div class="chat-phone">{{ $chat->contact_phone }}</div>
                                <div style="font-size: 13px; color: #666;">{{ Str::limit($chat->message, 50) }}</div>
                            </div>
                            <div class="chat-time">
                                @if ($chat->direction === 'incoming')
                                    📥
                                @else
                                    📤
                                @endif
                                {{ $chat->created_at->format('H:i') }}
                            </div>
                        </div>
                    @empty
                        <p style="color: #999;">Belum ada chat</p>
                    @endforelse
                </div>
            </div>

            <!-- Recent Logs -->
            <div class="card">
                <div class="recent-section">
                    <h4>Log Terbaru</h4>
                    @forelse ($recentLogs as $log)
                        <div class="log-item log-{{ $log->type }}">
                            <div class="log-action">{{ $log->action }}</div>
                            <div class="log-message">{{ $log->message }}</div>
                            <div style="font-size: 12px; color: #999; margin-top: 5px;">
                                {{ $log->created_at->format('d M Y H:i') }}
                            </div>
                        </div>
                    @empty
                        <p style="color: #999;">Belum ada log</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</body>
</html>
