<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scan QR Code - WhatsApp Bot</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            background: #000;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            color: #fff;
            overflow: hidden;
        }
        .wa-container {
            display: flex;
            height: 100vh;
        }
        .wa-sidebar {
            width: 450px;
            background: #111;
            border-right: 1px solid #222;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
            text-align: center;
        }
        .wa-main {
            flex: 1;
            background: #0a0a0a;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 40px;
        }
        .wa-logo {
            font-size: 48px;
            margin-bottom: 20px;
        }
        .wa-title {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 10px;
            color: #fff;
        }
        .wa-subtitle {
            font-size: 14px;
            color: #888;
            margin-bottom: 40px;
            line-height: 1.5;
        }
        .qr-section {
            width: 100%;
            max-width: 320px;
        }
        .qr-box {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
            position: relative;
            aspect-ratio: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 320px;
        }
        #qrCode {
            max-width: 100%;
            height: auto;
        }
        .qr-placeholder {
            color: #ccc;
            font-size: 14px;
        }
        .loading-spinner {
            border: 3px solid #222;
            border-top: 3px solid #25d366;
            border-radius: 50%;
            width: 60px;
            height: 60px;
            animation: spin 1s linear infinite;
            margin: 0 auto;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        .main-instructions {
            max-width: 500px;
            margin-bottom: 40px;
        }
        .instruction-step {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
            align-items: flex-start;
        }
        .step-number {
            min-width: 40px;
            width: 40px;
            height: 40px;
            background: #25d366;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: #000;
            flex-shrink: 0;
        }
        .step-content {
            flex: 1;
        }
        .step-title {
            font-size: 15px;
            font-weight: 500;
            margin-bottom: 5px;
            color: #e5e5ea;
        }
        .step-desc {
            font-size: 13px;
            color: #888;
        }
        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            background: #111;
            border: 1px solid #25d366;
            border-radius: 20px;
            font-size: 12px;
            color: #25d366;
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .btn-group {
            display: flex;
            gap: 10px;
            width: 100%;
            max-width: 400px;
            margin-top: 30px;
        }
        .btn {
            flex: 1;
            padding: 12px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 500;
            font-size: 14px;
            transition: all 0.3s;
        }
        .btn-primary {
            background: #25d366;
            color: #000;
        }
        .btn-primary:hover {
            background: #20ba5a;
        }
        .btn-secondary {
            background: #222;
            color: #fff;
            border: 1px solid #333;
        }
        .btn-secondary:hover {
            background: #333;
        }
        .btn-danger {
            background: #d3373f;
            color: #fff;
        }
        .btn-danger:hover {
            background: #bc2f34;
        }
        .success-animation {
            animation: successPulse 0.6s ease-out;
        }
        @keyframes successPulse {
            0% {
                transform: scale(1);
                opacity: 1;
            }
            50% {
                transform: scale(1.1);
            }
            100% {
                transform: scale(1);
                opacity: 1;
            }
        }
        .status-message {
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 13px;
            text-align: center;
            display: none;
        }
        .status-message.show {
            display: block;
        }
        .status-message.success {
            background: #1a5f3d;
            color: #31a24c;
            border: 1px solid #31a24c;
        }
        .status-message.error {
            background: #5f1a1a;
            color: #ff6b6b;
            border: 1px solid #ff6b6b;
        }
        .status-message.info {
            background: #1a3a5f;
            color: #6bb3ff;
            border: 1px solid #6bb3ff;
        }
        .connected-info {
            background: #1a5f3d;
            border: 1px solid #31a24c;
            border-radius: 6px;
            padding: 16px;
            margin-top: 20px;
            color: #31a24c;
        }
        .connected-info .label {
            font-size: 12px;
            color: #888;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
        }
        .connected-info .value {
            font-size: 16px;
            font-weight: 500;
        }
        @media (max-width: 768px) {
            .wa-container {
                flex-direction: column;
            }
            .wa-sidebar {
                width: 100%;
                border-right: none;
                border-bottom: 1px solid #222;
            }
            .wa-main {
                padding: 20px;
            }
            .wa-title {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <div class="wa-container">
        <!-- Sidebar dengan instruksi -->
        <div class="wa-sidebar">
            <div class="wa-logo">📱</div>
            <div class="wa-title">WhatsApp Bot</div>
            <div class="wa-subtitle">
                Scan kode QR dengan ponsel Anda untuk menghubungkan WhatsApp secara real-time
            </div>
        </div>

        <!-- Main QR Code Area -->
        <div class="wa-main">
            <div class="main-instructions">
                <div class="status-badge" id="statusBadge">MENUNGGU SCAN</div>
                
                <div id="statusMessage" class="status-message"></div>

                <div class="qr-section">
                    <div class="qr-box" id="qrBox">
                        <div class="loading-spinner"></div>
                    </div>
                    
                    @if ($waSession->status === 'connected')
                    <div class="connected-info">
                        <div class="label">✓ Terhubung</div>
                        <div class="value">{{ $waSession->phone_number }}</div>
                    </div>
                    @endif
                </div>

                <div class="instruction-step">
                    <div class="step-number">1</div>
                    <div class="step-content">
                        <div class="step-title">Buka WhatsApp</div>
                        <div class="step-desc">di ponsel iOS atau Android</div>
                    </div>
                </div>

                <div class="instruction-step">
                    <div class="step-number">2</div>
                    <div class="step-content">
                        <div class="step-title">Tap Menu atau Settings</div>
                        <div class="step-desc">dan pilih "Linked Devices"</div>
                    </div>
                </div>

                <div class="instruction-step">
                    <div class="step-number">3</div>
                    <div class="step-content">
                        <div class="step-title">Arahkan kamera</div>
                        <div class="step-desc">ke kode QR di sebelah</div>
                    </div>
                </div>

                <div class="btn-group">
                    <button class="btn btn-primary" onclick="generateQR()">Refresh QR</button>
                    @if ($waSession->status === 'connected')
                        <button class="btn btn-danger" onclick="disconnectSession()">Disconnect</button>
                    @endif
                    <a href="{{ route('dashboard') }}" class="btn btn-secondary">Kembali</a>
                </div>
            </div>
        </div>
    </div>

    <script>
        const WA_SERVICE = 'http://localhost:3001/api';
        const USER_ID = {{ Auth::user()->id }};
        let statusCheckInterval;

        function showMessage(message, type) {
            const statusMsg = document.getElementById('statusMessage');
            statusMsg.textContent = message;
            statusMsg.className = `status-message show ${type}`;
            setTimeout(() => {
                statusMsg.classList.remove('show');
            }, 10000);
        }

        function updateStatusBadge(status) {
            const badge = document.getElementById('statusBadge');
            if (status === 'connected') {
                badge.textContent = '✓ TERHUBUNG';
                badge.style.color = '#31a24c';
                badge.style.borderColor = '#31a24c';
                badge.style.background = 'transparent';
            } else {
                badge.textContent = 'MENUNGGU SCAN';
                badge.style.color = '#888';
                badge.style.borderColor = '#333';
                badge.style.background = 'transparent';
            }
        }

        async function generateQR() {
            const qrBox = document.getElementById('qrBox');
            qrBox.innerHTML = '<div class="loading-spinner"></div>';
            
            try {
                console.log('Generating QR from service...');
                const response = await fetch(`${WA_SERVICE}/get-qr/${USER_ID}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    }
                });

                const data = await response.json();
                console.log('QR Response:', data);

                if (data.success && data.qr_code) {
                    qrBox.innerHTML = `<img src="${data.qr_code}" alt="QR Code" style="max-width: 100%; height: auto; border-radius: 8px;">`;
                    showMessage('📱 QR Code ready - Scan dengan WhatsApp di ponsel Anda', 'info');
                    startStatusCheck();
                } else {
                    qrBox.innerHTML = '<div class="qr-placeholder">Gagal membuat QR Code</div>';
                    showMessage('❌ Gagal membuat QR Code. Service mungkin tidak running.', 'error');
                    console.error('QR Error:', data);
                }
            } catch (error) {
                console.error('Error:', error);
                qrBox.innerHTML = '<div class="qr-placeholder">⚠️ Service Error</div>';
                showMessage('❌ Gagal connect ke WhatsApp Service. Pastikan server.js running di port 3001', 'error');
            }
        }

        async function checkStatusFromService() {
            try {
                const response = await fetch(`${WA_SERVICE}/status/${USER_ID}`, {
                    method: 'GET',
                    headers: {
                        'Content-Type': 'application/json',
                    }
                });

                const data = await response.json();
                console.log('Status:', data);

                updateStatusBadge(data.status);

                if (data.status === 'connected') {
                    showMessage(`✅ WhatsApp Connected! Nomor: ${data.phone_number}`, 'success');
                    clearInterval(statusCheckInterval);
                    
                    // Update session info
                    const sessionInfo = document.querySelector('.session-info');
                    if (sessionInfo) {
                        sessionInfo.innerHTML = `
                            <div class="connected-info">
                                <div class="label">✓ Terhubung</div>
                                <div class="value">${data.phone_number || 'WhatsApp Connected'}</div>
                            </div>
                        `;
                    }

                    // Hide QR after delay
                    setTimeout(() => {
                        const qrBox = document.getElementById('qrBox');
                        qrBox.style.opacity = '0.5';
                    }, 1500);
                }

                return data.status;
            } catch (error) {
                console.error('Status check error:', error);
                return null;
            }
        }

        function startStatusCheck() {
            if (statusCheckInterval) clearInterval(statusCheckInterval);
            
            console.log('Starting status check...');
            statusCheckInterval = setInterval(async () => {
                const status = await checkStatusFromService();
                if (status === 'connected') {
                    clearInterval(statusCheckInterval);
                }
            }, 2000);
        }

        async function disconnectSession() {
            if (confirm('Yakin ingin disconnect WhatsApp?')) {
                try {
                    const response = await fetch(`${WA_SERVICE}/disconnect/${USER_ID}`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        }
                    });

                    const data = await response.json();
                    if (data.success) {
                        showMessage('Disconnect berhasil', 'success');
                        setTimeout(() => location.reload(), 1500);
                    }
                } catch (error) {
                    console.error('Disconnect error:', error);
                    showMessage('Gagal disconnect', 'error');
                }
            }
        }

        // Check if service is healthy before loading
        async function checkServiceHealth() {
            try {
                console.log('Checking service health at http://localhost:3001/health');
                const response = await fetch('http://localhost:3001/health', { 
                    method: 'GET',
                    timeout: 5000 
                });
                const data = await response.json();
                console.log('Service Health:', data);
                return true;
            } catch (error) {
                console.error('Service not available:', error);
                showMessage('⚠️ WhatsApp Service tidak berjalan. Silakan jalankan: npm start di folder whatsapp-service', 'error');
                return false;
            }
        }

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', async function() {
            console.log('Page loaded. User ID:', USER_ID);
            console.log('WhatsApp Service URL:', WA_SERVICE);
            
            const serviceOk = await checkServiceHealth();
            if (serviceOk) {
                generateQR();
            }
        });

        // Cleanup on page unload
        window.addEventListener('beforeunload', function() {
            if (statusCheckInterval) clearInterval(statusCheckInterval);
        });
    </script>
</body>
</html>
