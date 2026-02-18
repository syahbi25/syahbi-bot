<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WhatsAppController;

Route::post('/wa-session-update', [WhatsAppController::class, 'onSessionUpdate']);
Route::post('/incoming-message', [WhatsAppController::class, 'webhook']);
