<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Models\Guild;

class DashboardController extends Controller
{
    /**
     * Fetch and normalize the current user's Discord guilds.
     */
    private function userGuilds(): \Illuminate\Support\Collection
    {
        $token = Auth::user()->discord_access_token ?? null;
        if (!$token) return collect();

        $resp = Http::withToken($token)->get('https://discord.com/api/v10/users/@me/guilds');
        $list = $resp->successful() ? ($resp->json() ?: []) : [];

        return collect($list)->map(function ($g) {
            return [
                'id'    => (string)($g['id'] ?? ''),
                'name'  => (string)($g['name'] ?? 'Unknown Server'),
                'owner' => (bool)($g['owner'] ?? false),
                'perms' => (int)($g['permissions'] ?? 0),
                'icon'  => $g['icon'] ?? null,
            ];
        });
    }

    /**
     * Owner or has MANAGE_GUILD (0x20).
     */
    private function canManageGuildArray(array $g): bool
    {
        $perms = (int)($g['perms'] ?? 0);
        return !empty($g['owner']) || (($perms & 0x20) === 0x20);
    }

    public function index(Request $request)
    {
        // ---- Invite params exposed to Blade ----
        $inviteClientId = config('services.discord.client_id', env('DISCORD_CLIENT_ID'));

        // IMPORTANT: use the human form here, not pre-encoded.
        // We'll urlencode() it when building the URL.
        $inviteScopes = 'bot applications.commands';

        // Whatever permissions you want to request
        $invitePerms = (string) env('DISCORD_INVITE_PERMS', '412317196032');

        // ---- Build joined / joinable lists ----
        $userGuilds = $this->userGuilds()
            ->filter(fn ($g) => $this->canManageGuildArray($g))
            ->values();

        // Bot-known guilds (your Guild model/table)
        $botGuildIds = Guild::query()
            ->pluck('id')
            ->map(fn ($x) => (string) $x)
            ->all();

        // Split into joined / joinable
        [$joined, $joinable] = $userGuilds->partition(
            fn ($g) => in_array($g['id'], $botGuildIds, true)
        );

        // Precompute invite URLs for the "joinable" list
        $joinable = $joinable->map(function ($g) use ($inviteClientId, $inviteScopes, $invitePerms) {
            $inviteUrl = 'https://discord.com/oauth2/authorize'
                . '?client_id=' . urlencode($inviteClientId)
                . '&scope=' . urlencode($inviteScopes) // encode once here
                . '&permissions=' . urlencode($invitePerms)
                . '&guild_id=' . urlencode($g['id'])
                . '&disable_guild_select=true'
                // response_type is NOT required for adding the bot; omit it
                . '&redirect_uri=' . urlencode(route('discord.callback'));

            return $g + ['invite_url' => $inviteUrl];
        });

        // ---- Paginate "joined" so Blade can just call ->links() ----
        $perPage = 10;
        $page    = max(1, (int) $request->query('page', 1));
        $total   = $joined->count();
        $items   = $joined->slice(($page - 1) * $perPage, $perPage)->values();

        $joined = new LengthAwarePaginator(
            $items,
            $total,
            $perPage,
            $page,
            [
                'path'  => route('dashboard'),
                'query' => $request->query(), // preserves current filters in links
            ]
        );

        // ---- Audit log filters & query ----
        $filters = [
            'q'      => trim((string) $request->query('q', '')),
            'action' => trim((string) $request->query('action', '')),
            'guild'  => trim((string) $request->query('guild', '')),
        ];

        $logQuery = DB::table('bot_audit_logs')->orderByDesc('id');

        if ($filters['action'] !== '') {
            $logQuery->where('action', $filters['action']);
        }
        if ($filters['guild'] !== '') {
            $logQuery->where('guild_id', $filters['guild']);
        }
        if ($filters['q'] !== '') {
            $q = $filters['q'];
            $logQuery->where(function ($qb) use ($q) {
                $qb->where('summary', 'like', '%' . $q . '%')
                   ->orWhere('meta', 'like', '%' . $q . '%')
                   ->orWhere('action', 'like', '%' . $q . '%');
            });
        }

        $logs = $logQuery->paginate(10)->withQueryString();
        $actionsForFilter = DB::table('bot_audit_logs')
            ->select('action')->distinct()->pluck('action')->all();

        return view('dashboard', [
            'joined'           => $joined,         // LengthAwarePaginator
            'joinable'         => $joinable,       // Collection with invite_url
            'inviteClientId'   => $inviteClientId,
            'inviteScopes'     => $inviteScopes,   // human form, for reference
            'invitePerms'      => $invitePerms,
            'logs'             => $logs,           // LengthAwarePaginator
            'filters'          => $filters,
            'actionsForFilter' => $actionsForFilter,
        ]);
    }
}
