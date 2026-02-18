<?php

namespace App\Http\Controllers;

use App\Models\WhatsAppSession;
use App\Models\WhatsAppChat;
use App\Models\WhatsAppLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class WhatsAppController extends Controller
{
    public function __construct()
    {
        $this->waService = env('WHATSAPP_SERVICE_URL', 'http://localhost:3001') . '/api';
    }

    private $waService;

    public function showQR()
    {
        $user = Auth::user();
        $waSession = WhatsAppSession::where('user_id', $user->id)->first();

        if (!$waSession) {
            $waSession = WhatsAppSession::create([
                'user_id' => $user->id,
                'status' => 'pending',
            ]);
        }

        return view('whatsapp.qr', ['waSession' => $waSession]);
    }

    public function generateQR()
    {
        $user = Auth::user();
        $userId = $user->id;

        try {
            // Call WhatsApp service untuk generate QR
            $response = Http::timeout(60)
                ->post("{$this->waService}/get-qr/{$userId}");

            if ($response->successful()) {
                $data = $response->json();
                
                // Update session
                $waSession = WhatsAppSession::where('user_id', $userId)->first();
                if (!$waSession) {
                    $waSession = WhatsAppSession::create(['user_id' => $userId]);
                }
                
                $waSession->update([
                    'qr_code' => $data['qr_code'],
                    'status' => 'pending',
                    'last_activity_at' => now(),
                ]);

                WhatsAppLog::create([
                    'user_id' => $userId,
                    'type' => 'info',
                    'action' => 'qr_generated',
                    'message' => 'QR code generated from WhatsApp service',
                ]);

                return response()->json([
                    'success' => true,
                    'qr_code' => $data['qr_code'],
                    'status' => 'pending',
                    'message' => 'QR code ready to scan',
                ]);
            }

            throw new \Exception('Failed to generate QR from service');
        } catch (\Exception $e) {
            WhatsAppLog::create([
                'user_id' => $userId,
                'type' => 'error',
                'action' => 'generate_qr_failed',
                'message' => 'QR generation error: ' . $e->getMessage(),
                'error_code' => 'QR_SERVICE_ERROR',
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal generate QR: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function checkStatus()
    {
        $user = Auth::user();
        $userId = $user->id;

        try {
            // Check status dari WhatsApp service
            $response = Http::get("{$this->waService}/status/{$userId}");

            if ($response->successful()) {
                $status = $response->json();
                
                // Update database jika ada perubahan status
                $waSession = WhatsAppSession::where('user_id', $userId)->first();
                if ($waSession && $status['status'] !== $waSession->status) {
                    $waSession->update([
                        'status' => $status['status'],
                        'phone_number' => $status['phone_number'],
                        'connected_at' => $status['status'] === 'connected' ? now() : $waSession->connected_at,
                        'last_activity_at' => now(),
                    ]);

                    if ($status['status'] === 'connected') {
                        WhatsAppLog::create([
                            'user_id' => $userId,
                            'type' => 'success',
                            'action' => 'whatsapp_connected',
                            'message' => "WhatsApp connected: {$status['phone_number']}",
                        ]);
                    }
                }

                return response()->json($status);
            }

            return response()->json([
                'status' => 'error',
                'message' => 'Service unavailable',
            ], 503);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'unknown',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function onSessionUpdate(Request $request)
    {
        // Webhook endpoint dari WhatsApp service
        $data = $request->all();
        $userId = $data['user_id'] ?? null;

        if (!$userId) {
            return response()->json(['success' => false]);
        }

        try {
            if ($data['event'] === 'qr_generated') {
                $waSession = WhatsAppSession::where('user_id', $userId)->first();
                if ($waSession) {
                    $waSession->update(['qr_code' => $data['qr_code']]);
                }
            } elseif ($data['event'] === 'connected') {
                $waSession = WhatsAppSession::where('user_id', $userId)->first();
                if ($waSession) {
                    $waSession->update([
                        'status' => 'connected',
                        'phone_number' => $data['phone_number'],
                        'connected_at' => now(),
                    ]);

                    WhatsAppLog::create([
                        'user_id' => $userId,
                        'type' => 'success',
                        'action' => 'connected',
                        'message' => "WhatsApp connected: {$data['phone_number']}",
                    ]);
                }
            }

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()]);
        }
    }

    public function webhook(Request $request)
    {
        // Handle incoming messages dari WhatsApp service
        // This is called from the Node.js service when receiving messages
        $data = $request->all();

        try {
            WhatsAppChat::create([
                'user_id' => $data['user_id'],
                'contact_phone' => $data['from'],
                'message' => $data['message'],
                'direction' => 'incoming',
                'status' => 'received',
                'message_type' => 'text',
                'external_id' => $data['message_id'],
            ]);

            WhatsAppLog::create([
                'user_id' => $data['user_id'],
                'type' => 'success',
                'action' => 'message_received',
                'message' => 'Incoming message received',
            ]);
        } catch (\Exception $e) {
            WhatsAppLog::create([
                'user_id' => $data['user_id'] ?? 0,
                'type' => 'error',
                'action' => 'webhook_error',
                'message' => $e->getMessage(),
            ]);
        }

        return response()->json(['success' => true]);
    }

    public function disconnect()
    {
        $user = Auth::user();
        $userId = $user->id;

        try {
            // Disconnect dari WhatsApp service
            Http::post("{$this->waService}/disconnect/{$userId}");

            $waSession = WhatsAppSession::where('user_id', $userId)->first();
            if ($waSession) {
                $waSession->update([
                    'status' => 'disconnected',
                    'last_activity_at' => now(),
                ]);

                WhatsAppLog::create([
                    'user_id' => $userId,
                    'type' => 'info',
                    'action' => 'disconnected',
                    'message' => 'WhatsApp session disconnected',
                ]);
            }

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
