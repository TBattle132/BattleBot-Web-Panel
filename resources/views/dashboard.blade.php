@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<style>
  /* Page-specific UI (inherits variables from layout) */
  .panel { background: var(--panel); border:1px solid var(--line); border-radius: 14px; padding: 1rem 1.25rem; }
  .title{ font-size:1.875rem; font-weight:700; margin-bottom:1rem; }
  .muted{ color:var(--muted) }
  .small{ font-size:.85rem }
  .section-title{ font-size:1.125rem; font-weight:700 }
  .hr{ height:1px; background:var(--line); border:0; margin:1rem 0 }
  .grid{ display:grid; grid-template-columns: repeat(1,minmax(0,1fr)); gap:.5rem }
  @media (min-width: 720px){ .grid{ grid-template-columns: repeat(2,minmax(0,1fr)); } }
  .card{ border-top:1px solid var(--line); padding:1rem .5rem; border-radius:10px }
  .card:hover{ background:var(--cardH) }
  .guild-line{ display:flex; gap:.75rem; align-items:flex-start; justify-content:space-between }
  .name{ font-weight:700 }
  .badge{ background:var(--badge); border:1px solid var(--line); color:var(--text); border-radius:999px; padding:.15rem .55rem; font-size:.75rem; }
  .badge.green{ background: rgba(34,197,94,.18); color:var(--green); border-color: rgba(34,197,94,.28); }
  .badge.red{ background: rgba(239,68,68,.18); color:var(--red); border-color: rgba(239,68,68,.28); }
  .actions{ display:flex; gap:.5rem; flex-wrap:wrap }
  .btn{ display:inline-flex; align-items:center; gap:.5rem; padding:.5rem .7rem; background:var(--btn); border:1px solid var(--line); color:var(--text); border-radius:10px; text-decoration:none }
  .btn:hover{ background:var(--btnH) }
  .btn.accent{ background:var(--accent); border-color:var(--accent); color:white }
  .btn.danger{ color: var(--red); border-color: rgba(239,68,68,.25); background: transparent; }
  .list { padding:.25rem .75rem }
</style>

<div class="title">BattleBotPanel</div>

<div class="panel">
  <div class="section-title">
    Your Servers
  </div>
  <p class="muted small" style="margin:.25rem 0 1rem;">
    Joined <span class="badge green">{{ $joined->count() }}</span>
    &nbsp;·&nbsp;
    Invite available <span class="badge">{{ $joinable->count() }}</span>
  </p>

  {{-- JOINED --}}
  <div style="margin-top:.25rem">
    <div class="section-title">Joined</div>
    <p class="muted small">Bot in these</p>

    @if ($joined->count() === 0)
      <div class="list muted small">Nothing here yet.</div>
    @else
      <div class="grid list">
        @foreach ($joined as $g)
          @php
            $isOwner = (bool)($g['owner'] ?? false);
            $guildId = (string)$g['id'];
            $settingsUrl = route('guilds.show', $guildId);
          @endphp
          <div class="card">
            <div class="guild-line">
              <div>
                <div style="display:flex; align-items:center; gap:.5rem">
                  <span class="name">{{ $g['name'] ?? 'Unknown Server' }}</span>
                  <span class="badge green">Bot in</span>
                  <span class="badge">{{ $isOwner ? 'Owner' : 'Manager' }}</span>
                </div>
                <div class="small muted">ID: {{ $guildId }}</div>
              </div>
              <div class="actions">
                <a class="btn small" href="{{ $settingsUrl }}">Open settings</a>
                <form method="POST" action="{{ route('guilds.leave', $guildId) }}"
                      onsubmit="return confirm('Remove the bot from this server?');">
                  @csrf
                  <button class="btn small danger" type="submit">Leave</button>
                </form>
              </div>
            </div>
          </div>
        @endforeach
      </div>
      <div style="margin-top:.75rem">{{ $joined->withQueryString()->links() }}</div>
    @endif
  </div>

  <hr class="hr" />

  {{-- INVITE --}}
  <div>
    <div class="section-title">Invite Available</div>
    <p class="muted small">Bot not in these</p>

    @if ($joinable->count() === 0)
      <div class="list muted small">You’re already set — the bot is in every manageable server.</div>
    @else
      <div class="grid list">
        @foreach ($joinable as $g)
          @php
            $guildId = (string)$g['id'];
            $isOwner = (bool)($g['owner'] ?? false);
            $inviteUrl = 'https://discord.com/oauth2/authorize'
              . '?client_id=' . urlencode($inviteClientId)
              . '&scope=' . urlencode($inviteScopes)
              . '&permissions=' . urlencode($invitePerms)
              . '&guild_id=' . urlencode($guildId)
              . '&disable_guild_select=true'
              . '&response_type=code'
              . '&redirect_uri=' . urlencode(route('discord.callback'));
          @endphp

          <div class="card">
            <div class="guild-line">
              <div>
                <div style="display:flex; align-items:center; gap:.5rem">
                  <span class="name">{{ $g['name'] ?? 'Unknown Server' }}</span>
                  <span class="badge red">Bot not in</span>
                  <span class="badge">{{ $isOwner ? 'Owner' : 'Manager' }}</span>
                </div>
                <div class="small muted">ID: {{ $guildId }}</div>
              </div>
              <div class="actions">
                <a class="btn accent" href="{{ $inviteUrl }}">Invite bot</a>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    @endif
  </div>

{{-- AUDIT --}}
<hr class="hr" />
<div>
  <div class="section-title" style="display:flex;align-items:center;gap:.5rem">
    Recent Activity
    {{-- tiny legend for badges --}}
    <span class="badge">Joined</span>
    <span class="badge green">Bot in</span>
    <span class="badge red">Bot not in</span>
  </div>

  {{-- Filters --}}
  <form method="GET" action="{{ route('dashboard') }}" class="list" style="display:flex;gap:.5rem;flex-wrap:wrap;margin:.5rem 0 1rem">
    <input
      type="text"
      name="q"
      value="{{ $filters['q'] ?? '' }}"
      placeholder="Search summary/action/meta…"
      class="btn"
      style="min-width:240px;background:var(--panel);"
    />

    <select name="action" class="btn" style="min-width:180px;background:var(--panel);">
      <option value="">All actions</option>
      @foreach($actionsForFilter as $a)
        <option value="{{ $a }}" @selected(($filters['action'] ?? '') === $a)>{{ $a }}</option>
      @endforeach
    </select>

    <input
      type="text"
      name="guild"
      value="{{ $filters['guild'] ?? '' }}"
      placeholder="Guild ID (optional)"
      class="btn"
      style="min-width:180px;background:var(--panel);"
    />

    <button class="btn accent" type="submit">Filter</button>
    <a href="{{ route('dashboard') }}" class="btn">Reset</a>
  </form>

  <div class="list">
    @forelse($logs as $log)
      <div class="small" style="display:flex;justify-content:space-between;gap:.5rem;align-items:baseline">
        <div>
          <span class="badge">{{ strtoupper($log->action) }}</span>
          @php
            $summary = $log->summary ?? '';
            if ($summary === '' && !empty($log->meta)) {
              $summary = Str::limit($log->meta, 120);
            }
          @endphp
          <span>{{ $summary }}</span>
          @if(!empty($log->guild_id))
            <span class="muted">· Guild {{ $log->guild_id }}</span>
          @endif
        </div>
        <span class="muted">{{ \Carbon\Carbon::parse($log->created_at)->diffForHumans() }}</span>
      </div>
    @empty
      <div class="muted small">No matching entries.</div>
    @endforelse
  </div>
<div class="pager" style="margin-top:.75rem">
  {{ $joined->withQueryString()->links() }}
</div>

</div>
@endsection
<script>
document.addEventListener('click', (e) => {
  const f = e.target.closest('form[action*="/guilds/"][action$="/leave"]');
  if (!f) return;
  f.addEventListener('submit', () => {
    const btn = f.querySelector('button[type="submit"]');
    if (btn) {
      btn.disabled = true;
      btn.textContent = 'Leaving…';
    }
  }, { once: true });
}, { capture: true });
</script>
