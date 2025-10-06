<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        // Discord fields
        'discord_id',
        'discord_username',
        'discord_globalname',
        'discord_avatar',
        'discord_access_token',
        'discord_refresh_token',
        'discord_expires_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'discord_access_token',
        'discord_refresh_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'discord_expires_at' => 'datetime',
    ];
}
