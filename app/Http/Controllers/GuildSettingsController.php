<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Validation\Rule;
use App\Models\Guild;
use App\Models\GuildSettings;

class GuildSettingsController extends Controller
{
    private function userGuilds()
    {
        $resp = Http::withToken(Auth::user()->discord_access_token)
            ->get('https://discord.com/api/v10/users/@me/guilds');

        return collect($resp->json() ?: []);
    }

    private function canManage(string $guildId): bool
    {
        $g = $this->userGuilds()->firstWhere('id', $guildId);
        if (!$g) return false;
        $perm = (int) data_get($g, 'permissions', 0);
        return data_get($g, 'owner', false) || (($perm & 0x20) === 0x20); // Manage Guild
    }

    public function show(Request $request, string $id)
    {
        if (!$this->canManage($id)) abort(403, 'You do not own or manage this guild.');

        $g = $this->userGuilds()->firstWhere('id', $id) ?? [];
        Guild::updateOrCreate(
            ['id' => (string)$id],
            [
                'ownerId' => (string) (data_get($g, 'owner_id') ?? data_get($g, 'ownerId') ?? ''),
                'name'    => (string) (data_get($g, 'name') ?? 'Unknown Guild'),
                'shard'   => 0,
            ]
        );

        $guild = Guild::find((string)$id);

        $settings = GuildSettings::firstOrCreate(
            ['guildId' => (string)$id],
            [
                'locale'            => 'en-US',
                'aiEnabled'         => true,
                'automodManaged'    => true,
                'pluginSettings'    => [],
                'voiceAutoRejoin'   => true,
                'voicePreferredChan'=> null,
            ]
        );

        return view('guilds.show', compact('guild', 'settings'));
    }

    public function update(Request $request, string $id)
    {
        if (!$this->canManage($id)) abort(403, 'You do not own or manage this guild.');

        $data = $request->validate([
            'locale'            => ['required', 'string', Rule::in(['en-US','en-GB','de-DE','fr-FR','es-ES'])],
            'aiEnabled'         => ['nullable', 'boolean'],
            'automodManaged'    => ['nullable', 'boolean'],
            'voiceAutoRejoin'   => ['nullable', 'boolean'],
            'voicePreferredChan'=> ['nullable', 'string'],
        ]);

        $data['aiEnabled']       = $request->boolean('aiEnabled');
        $data['automodManaged']  = $request->boolean('automodManaged');
        $data['voiceAutoRejoin'] = $request->boolean('voiceAutoRejoin');

        GuildSettings::updateOrCreate(['guildId' => (string)$id], $data);

        DB::table('bot_audit_logs')->insert([
            'action'     => 'settings_updated',
            'guild_id'   => (string)$id,
            'user_id'    => Auth::id(),
            'meta'       => json_encode(['fields' => array_keys($data)]),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return Redirect::route('guilds.show', $id)->with('status', 'Settings saved.');
    }

    public function leave(Request $request, string $id)
    {
        if (!$this->canManage($id)) abort(403, 'You do not own or manage this guild.');

        // Queue action the bot worker will pick up
        DB::table('bot_actions')->insert([
            'action'     => 'leave_guild',
            'guild_id'   => (string)$id,
            'user_id'    => Auth::id(),
            'meta'       => json_encode(['source' => 'dashboard']),
            'status'     => 'pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('bot_audit_logs')->insert([
            'action'     => 'leave_requested',
            'guild_id'   => (string)$id,
            'user_id'    => Auth::id(),
            'meta'       => json_encode(['source' => 'dashboard']),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return Redirect::route('dashboard')->with('status', 'Leave requested. The bot will exit shortly.');
    }
}
