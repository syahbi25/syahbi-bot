@echo off
REM Start WhatsApp Service
echo.
echo ===============================================
echo Starting WhatsApp Bot Service
echo ===============================================
echo.

cd whatsapp-service

if not exist node_modules (
    echo Installing dependencies...
    call npm install
    echo.
)

echo Starting Node.js WhatsApp Service on port 3001...
echo.
call npm start
