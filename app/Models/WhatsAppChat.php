<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WhatsAppChat extends Model
{
    protected $table = 'wa_chats';

    protected $fillable = [
        'user_id',
        'contact_phone',
        'message',
        'direction',
        'status',
        'media_url',
        'message_type',
        'external_id',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function logs(): HasMany
    {
        return $this->hasMany(WhatsAppLog::class, 'wa_chat_id');
    }
}
