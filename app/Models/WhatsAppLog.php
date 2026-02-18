<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WhatsAppLog extends Model
{
    protected $table = 'wa_logs';

    protected $fillable = [
        'user_id',
        'wa_chat_id',
        'type',
        'action',
        'message',
        'data',
        'error_code',
    ];

    protected function casts(): array
    {
        return [
            'data' => 'json',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function chat(): BelongsTo
    {
        return $this->belongsTo(WhatsAppChat::class, 'wa_chat_id');
    }
}
