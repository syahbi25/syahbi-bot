#!/usr/bin/env pwsh

Write-Host ""
Write-Host "===============================================" -ForegroundColor Cyan
Write-Host "Starting WhatsApp Bot Service" -ForegroundColor Cyan
Write-Host "===============================================" -ForegroundColor Cyan
Write-Host ""

Push-Location whatsapp-service

if (-not (Test-Path node_modules)) {
    Write-Host "Installing dependencies..." -ForegroundColor Yellow
    npm install
    Write-Host ""
}

Write-Host "Starting Node.js WhatsApp Service on port 3001..." -ForegroundColor Green
Write-Host ""

npm start

Pop-Location
