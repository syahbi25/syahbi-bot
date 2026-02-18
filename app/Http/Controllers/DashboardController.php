<?php

namespace App\Http\Controllers;

use App\Models\WhatsAppSession;
use App\Models\WhatsAppChat;
use App\Models\WhatsAppLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $waSession = WhatsAppSession::where('user_id', $user->id)->first();
        $recentChats = WhatsAppChat::where('user_id', $user->id)
            ->latest()
            ->limit(10)
            ->get();
        
        $recentLogs = WhatsAppLog::where('user_id', $user->id)
            ->latest()
            ->limit(5)
            ->get();

        $stats = [
            'total_chats' => WhatsAppChat::where('user_id', $user->id)->count(),
            'total_messages_sent' => WhatsAppChat::where('user_id', $user->id)
                ->where('direction', 'outgoing')
                ->count(),
            'total_messages_received' => WhatsAppChat::where('user_id', $user->id)
                ->where('direction', 'incoming')
                ->count(),
            'error_logs' => WhatsAppLog::where('user_id', $user->id)
                ->where('type', 'error')
                ->count(),
        ];

        return view('dashboard', [
            'waSession' => $waSession,
            'recentChats' => $recentChats,
            'recentLogs' => $recentLogs,
            'stats' => $stats,
        ]);
    }
}
