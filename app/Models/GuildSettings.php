<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GuildSettings extends Model
{
    protected $table = 'GuildSettings'; // PascalCase table name
    protected $primaryKey = 'guildId';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'guildId', 'locale', 'aiEnabled', 'automodManaged',
        'pluginSettings', 'voiceAutoRejoin', 'voicePreferredChan',
    ];

    protected $casts = [
        'guildId'          => 'int',
        'aiEnabled'        => 'bool',
        'automodManaged'   => 'bool',
        'voiceAutoRejoin'  => 'bool',
        'pluginSettings'   => 'array',
    ];

    public function guild()
    {
        return $this->belongsTo(Guild::class, 'guildId', 'id');
    }
}
