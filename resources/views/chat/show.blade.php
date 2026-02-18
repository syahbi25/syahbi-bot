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
        .container {
            max-width: 800px;
            margin: 0 auto;
            height: calc(100vh - 80px);
            display: flex;
            flex-direction: column;
        }
        .chat-header {
            background: white;
            padding: 20px;
            border-bottom: 1px solid #eee;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .chat-header-title {
            flex: 1;
        }
        .contact-name {
            font-size: 18px;
            font-weight: 600;
            color: #333;
        }
        .contact-status {
            font-size: 12px;
            color: #999;
        }
        .btn-back {
            background: #667eea;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
        }
        .btn-back:hover {
            background: #764ba2;
        }
        .chat-messages {
            flex: 1;
            overflow-y: auto;
            padding: 20px;
            background: white;
        }
        .message {
            display: flex;
            margin-bottom: 15px;
            animation: fadeIn 0.3s ease-in;
        }
        .message.outgoing {
            justify-content: flex-end;
        }
        .message-content {
            max-width: 60%;
            padding: 10px 15px;
            border-radius: 10px;
            word-wrap: break-word;
        }
        .message.incoming .message-content {
            background: #e5e5ea;
            color: #333;
        }
        .message.outgoing .message-content {
            background: #667eea;
            color: white;
        }
        .message-time {
            font-size: 12px;
            color: #999;
            margin-top: 5px;
            text-align: right;
        }
        .message.incoming .message-time {
            text-align: left;
        }
        .message-status {
            font-size: 11px;
            color: #999;
            margin-left: 5px;
        }
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .chat-input-area {
            background: white;
            padding: 20px;
            border-top: 1px solid #eee;
            display: flex;
            gap: 10px;
        }
        input[type="text"] {
            flex: 1;
            padding: 10px 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }
        input[type="text"]:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        .btn-send {
            background: #667eea;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
        }
        .btn-send:hover {
            background: #764ba2;
        }
        .btn-send:disabled {
            background: #ccc;
            cursor: not-allowed;
        }
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #999;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="navbar-brand">🤖 WhatsApp Bot</div>
    </div>

    <div class="container">
        <div class="chat-header">
            <a href="{{ route('chat.index') }}" class="btn-back">← Kembali</a>
            <div class="chat-header-title">
                <div class="contact-name">{{ $contact_phone }}</div>
                <div class="contact-status">Online</div>
            </div>
        </div>

        <div class="chat-messages" id="chatMessages">
            @if ($messages->count() > 0)
                @foreach ($messages as $message)
                    <div class="message {{ $message->direction }}">
                        <div>
                            <div class="message-content">
                                {{ $message->message }}
                                <div class="message-time">
                                    {{ $message->created_at->format('H:i') }}
                                    @if ($message->direction === 'outgoing')
                                        <span class="message-status">
                                            @if ($message->status === 'pending')
                                                ⏱️
                                            @elseif ($message->status === 'sent')
                                                ✓
                                            @elseif ($message->status === 'delivered')
                                                ✓✓
                                            @elseif ($message->status === 'read')
                                                ✓✓
                                            @else
                                                ✗
                                            @endif
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="empty-state">
                    <p>Belum ada pesan</p>
                </div>
            @endif
        </div>

        <form id="chatForm" class="chat-input-area" onsubmit="sendMessage(event)">
            @csrf
            <input type="hidden" name="contact_phone" value="{{ $contact_phone }}">
            <input 
                type="text" 
                id="messageInput" 
                name="message" 
                placeholder="Ketik pesan..." 
                required
            >
            <button type="submit" class="btn-send">Kirim</button>
        </form>
    </div>

    <script>
        function sendMessage(event) {
            event.preventDefault();
            
            const messageInput = document.getElementById('messageInput');
            const chatForm = document.getElementById('chatForm');
            const chatMessages = document.getElementById('chatMessages');
            
            const formData = new FormData(chatForm);
            
            fetch('{{ route("chat.send") }}', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Add message to chat
                    const messageDiv = document.createElement('div');
                    messageDiv.className = 'message outgoing';
                    messageDiv.innerHTML = `
                        <div>
                            <div class="message-content">
                                ${messageInput.value}
                                <div class="message-time">
                                    ${new Date().toLocaleTimeString('id-ID', {hour: '2-digit', minute:'2-digit'})}
                                    <span class="message-status">⏱️</span>
                                </div>
                            </div>
                        </div>
                    `;
                    chatMessages.appendChild(messageDiv);
                    messageInput.value = '';
                    chatMessages.scrollTop = chatMessages.scrollHeight;
                }
            });
        }

        // Auto-scroll to bottom on load
        document.addEventListener('DOMContentLoaded', function() {
            const chatMessages = document.getElementById('chatMessages');
            chatMessages.scrollTop = chatMessages.scrollHeight;
        });
    </script>
</body>
</html>
