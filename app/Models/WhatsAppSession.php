<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WhatsAppSession extends Model
{
    protected $table = 'wa_sessions';

    protected $fillable = [
        'user_id',
        'phone_number',
        'qr_code',
        'status',
        'session_data',
        'connected_at',
        'last_activity_at',
    ];

    protected function casts(): array
    {
        return [
            'session_data' => 'json',
            'connected_at' => 'datetime',
            'last_activity_at' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
