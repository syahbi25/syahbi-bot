<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat - WhatsApp Bot</title>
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
        .logout-btn {
            color: #dc3545;
            text-decoration: none;
            cursor: pointer;
            background: none;
            border: none;
        }
        .container {
            max-width: 1200px;
            margin: 30px auto;
            display: grid;
            grid-template-columns: 300px 1fr;
            gap: 20px;
            padding: 0 20px;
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
        .contact-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .contact-item {
            padding: 12px;
            background: #f8f9fa;
            border-radius: 5px;
            cursor: pointer;
            transition: background 0.2s;
            text-decoration: none;
            color: #333;
            display: block;
        }
        .contact-item:hover,
        .contact-item.active {
            background: #667eea;
            color: white;
        }
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #999;
        }
        .btn-back {
            background: #667eea;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        .btn-back:hover {
            background: #764ba2;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="navbar-brand">🤖 WhatsApp Bot</div>
        <div>
            <form action="{{ route('auth.logout') }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit" class="logout-btn">Logout</button>
            </form>
        </div>
    </div>

    <div class="container">
        <div>
            <div class="card">
                <h3>💬 Kontak</h3>
                @if ($contacts->count() > 0)
                    <div class="contact-list">
                        @foreach ($contacts as $contact)
                            <a href="{{ route('chat.show', $contact->contact_phone) }}" class="contact-item">
                                {{ $contact->contact_phone }}
                            </a>
                        @endforeach
                    </div>
                @else
                    <div class="empty-state">
                        <p>Belum ada kontak</p>
                    </div>
                @endif
            </div>
            <div style="margin-top: 20px;">
                <a href="{{ route('dashboard') }}" class="btn-back">← Kembali</a>
            </div>
        </div>

        <div class="card">
            <p style="color: #999; text-align: center; padding: 40px;">
                Pilih kontak untuk melihat percakapan
            </p>
        </div>
    </div>
</body>
</html>
