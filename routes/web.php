<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\WhatsAppController;

Route::get('/', function () {
    return redirect()->route('login');
});

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('auth.login');

// Protected Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('auth.logout');
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Chat Routes
    Route::prefix('/chat')->group(function () {
        Route::get('/', [ChatController::class, 'index'])->name('chat.index');
        Route::get('/{contactPhone}', [ChatController::class, 'show'])->name('chat.show');
        Route::post('/send', [ChatController::class, 'send'])->name('chat.send');
    });
    
    // WhatsApp Routes
    Route::prefix('/whatsapp')->group(function () {
        Route::get('/qr', [WhatsAppController::class, 'showQR'])->name('whatsapp.qr');
        Route::post('/generate-qr', [WhatsAppController::class, 'generateQR'])->name('whatsapp.generate-qr');
        Route::get('/status', [WhatsAppController::class, 'checkStatus'])->name('whatsapp.check-status');
        Route::post('/confirm-scan', [WhatsAppController::class, 'confirmScan'])->name('whatsapp.confirm-scan');
        Route::post('/simulate-scan', [WhatsAppController::class, 'simulateScan'])->name('whatsapp.simulate-scan');
        Route::post('/disconnect', [WhatsAppController::class, 'disconnect'])->name('whatsapp.disconnect');
    });
});

// Webhook Route (untuk menerima incoming messages dari WhatsApp API)
Route::post('/webhook/whatsapp', [WhatsAppController::class, 'webhook']);

