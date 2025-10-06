<?php

namespace App\Http\Controllers;

use App\Models\Guild;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class HealthController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth'); // only signed-in users
    }

    public function index(Request $request)
    {
        $user = Auth::user();

        // Discord OAuth token status for this user
        $oauthExpiresAt = $user->discord_expires_at ?? null;

        // Basic DB sync signal: how many guilds and most recent touch
        $guildCount = Guild::count();
        $latestUpdate = Guild::max('updatedAt');

        // Try fetching the bot user via Bot token
        $botOk = false;
        $botUser = null;
        $botCheckErr = null;

        $botToken = config('services.discord.bot_token');

        if ($botToken) {
            try {
                $resp = Http::withHeaders([
                    'Authorization' => 'Bot ' . $botToken,
                ])->get('https://discord.com/api/v10/users/@me');

                if ($resp->successful()) {
                    $botOk = true;
                    $botUser = $resp->json();
                } else {
                    $botCheckErr = 'HTTP '.$resp->status().' '.$resp->body();
                }
            } catch (\Throwable $e) {
                $botCheckErr = $e->getMessage();
            }
        } else {
            $botCheckErr = 'DISCORD_BOT_TOKEN not set.';
        }

        return view('health', [
            'oauthExpiresAt' => $oauthExpiresAt,
            'guildCount'     => $guildCount,
            'latestUpdate'   => $latestUpdate,
            'botOk'          => $botOk,
            'botUser'        => $botUser,
            'botCheckErr'    => $botCheckErr,
        ]);
    }
}
