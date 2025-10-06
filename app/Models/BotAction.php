<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BotAction extends Model
{
    protected $table = 'bot_actions';
    public $timestamps = true;

    protected $guarded = []; // allow mass assignment
    protected $casts = [
        'meta' => 'array',
        'guild_id' => 'string', // Discord IDs are large; keep as string in PHP
        'user_id' => 'integer',
    ];
}
