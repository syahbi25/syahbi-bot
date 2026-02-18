<?php

namespace App\Http\Controllers;

use App\Models\WhatsAppChat;
use App\Models\WhatsAppLog;
use App\Services\GroqService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    private $groqService;

    public function __construct()
    {
        $this->groqService = new GroqService();
    }

    public function index()
    {
        $user = Auth::user();
        $contacts = WhatsAppChat::where('user_id', $user->id)
            ->distinct('contact_phone')
            ->latest('updated_at')
            ->get(['contact_phone', 'updated_at']);

        return view('chat.index', ['contacts' => $contacts]);
    }

    public function show($contactPhone)
    {
        $user = Auth::user();
        $messages = WhatsAppChat::where('user_id', $user->id)
            ->where('contact_phone', $contactPhone)
            ->orderBy('created_at', 'asc')
            ->get();

        return view('chat.show', [
            'contact_phone' => $contactPhone,
            'messages' => $messages,
        ]);
    }

    public function send(Request $request)
    {
        $validated = $request->validate([
            'contact_phone' => 'required|string',
            'message' => 'required|string|max:5000',
        ]);

        $user = Auth::user();

        try {
            // Save outgoing message to database
            $outgoingChat = WhatsAppChat::create([
                'user_id' => $user->id,
                'contact_phone' => $validated['contact_phone'],
                'message' => $validated['message'],
                'direction' => 'outgoing',
                'status' => 'pending',
                'message_type' => 'text',
            ]);

            // Log successful message save
            WhatsAppLog::create([
                'user_id' => $user->id,
                'wa_chat_id' => $outgoingChat->id,
                'type' => 'success',
                'action' => 'message_saved',
                'message' => 'Pesan outgoing berhasil disimpan ke database',
            ]);

            // Generate AI response using Groq
            $conversationHistory = WhatsAppChat::where('user_id', $user->id)
                ->where('contact_phone', $validated['contact_phone'])
                ->latest()
                ->limit(10)
                ->get(['message', 'direction'])
                ->reverse()
                ->toArray();

            $aiResponse = $this->groqService->generateResponse($validated['message'], $conversationHistory);

            if ($aiResponse) {
                // Auto-reply dengan AI
                $incomingChat = WhatsAppChat::create([
                    'user_id' => $user->id,
                    'contact_phone' => $validated['contact_phone'],
                    'message' => $aiResponse,
                    'direction' => 'incoming',
                    'status' => 'received',
                    'message_type' => 'text',
                ]);

                // Log AI response
                WhatsAppLog::create([
                    'user_id' => $user->id,
                    'wa_chat_id' => $incomingChat->id,
                    'type' => 'success',
                    'action' => 'ai_response_generated',
                    'message' => 'Respons AI berhasil dihasilkan menggunakan Groq',
                ]);
            } else {
                WhatsAppLog::create([
                    'user_id' => $user->id,
                    'wa_chat_id' => $outgoingChat->id,
                    'type' => 'warning',
                    'action' => 'ai_response_failed',
                    'message' => 'Gagal generate respons AI (Groq API key mungkin tidak dikonfigurasi)',
                ]);
            }

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            WhatsAppLog::create([
                'user_id' => $user->id,
                'type' => 'error',
                'action' => 'message_send_error',
                'message' => 'Error: ' . $e->getMessage(),
                'error_code' => 'SEND_FAILED',
            ]);

            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
}
