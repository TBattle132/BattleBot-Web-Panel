<?php

return [

    // ... keep your existing services (mailgun, postmark, etc.)

    'discord' => [
        'client_id' => env('DISCORD_CLIENT_ID'),
        'client_secret' => env('DISCORD_CLIENT_SECRET'),
        'redirect' => env('DISCORD_REDIRECT_URI'),
        'bot_permissions' => env('DISCORD_BOT_PERMISSIONS', 0),
        'bot_token'     => env('DISCORD_BOT_TOKEN'),
    ],
];
