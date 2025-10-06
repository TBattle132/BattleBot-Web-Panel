<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Facades\Socialite;

class DiscordController extends Controller
{
    public function redirect(): RedirectResponse
    {
        return Socialite::driver('discord')
            ->scopes(['identify', 'guilds'])
            ->redirect();
    }

    public function callback(): RedirectResponse
    {
        $discordUser = Socialite::driver('discord')->stateless()->user();

        $user = User::updateOrCreate(
            ['discord_id' => $discordUser->getId()],
            [
                'name' => $discordUser->getName() ?: $discordUser->getNickname(),
                'email' => $discordUser->getEmail() ?: null,
                'discord_username' => $discordUser->getNickname(),
                'discord_globalname' => data_get($discordUser->user, 'global_name'),
                'discord_avatar' => $discordUser->getAvatar(),
                'discord_access_token' => $discordUser->token,
                'discord_refresh_token' => $discordUser->refreshToken,
                'discord_expires_at' => isset($discordUser->expiresIn)
                    ? now()->addSeconds($discordUser->expiresIn)
                    : null,
            ]
        );

        Auth::login($user, true);
        return redirect()->route('dashboard');
    }

    public function logout(): RedirectResponse
    {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('/');
    }
}
