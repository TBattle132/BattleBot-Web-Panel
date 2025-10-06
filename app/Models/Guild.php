<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guild extends Model
{
    protected $table = 'Guild';

    protected $primaryKey = 'id';
    public $incrementing = false;

    // Snowflakes can exceed PHP int on some platforms; keep as string to be safe.
    protected $keyType = 'string';

    // Enable timestamps and map them to your column names
    public $timestamps = true;
    const CREATED_AT = 'createdAt';
    const UPDATED_AT = 'updatedAt';

    protected $fillable = [
        'id', 'ownerId', 'name', 'shard',
    ];

    protected $casts = [
        'id' => 'string',
        'ownerId' => 'string',
        'shard' => 'integer',
    ];
}
