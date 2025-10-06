<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BotAuditLog extends Model
{
    protected $table = 'bot_audit_logs';

    protected $fillable = [
        'action',        // invite_requested, invite_joined, leave_requested, leave_success, leave_failed
        'guild_id',
        'user_id',
        'meta',          // JSON
    ];

    protected $casts = [
        'meta' => 'array',
    ];
}
