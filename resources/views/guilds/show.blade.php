@extends('layouts.app')
@section('title', ($guild['name'] ?? 'Guild') . ' · Settings')

@section('content')
<style>
  /* Page UI (inherits CSS vars from the layout) */
  .panel { background: var(--panel); border:1px solid var(--line); border-radius: 14px; padding: 1rem 1.25rem; }
  .title{ font-size:1.75rem; font-weight:800; margin-bottom:1rem; }
  .muted{ color:var(--muted) }
  .small{ font-size:.85rem }
  .hr{ height:1px; background:var(--line); border:0; margin:1rem 0 }
  .row{ display:flex; flex-wrap:wrap; gap:1rem }
  .col{ flex:1 1 280px }
  .badge{ background:var(--badge); border:1px solid var(--line); color:var(--text); border-radius:999px; padding:.15rem .55rem; font-size:.75rem; }
  .badge.green{ background: rgba(34,197,94,.18); color:var(--green); border-color: rgba(34,197,94,.28); }
  .badge.red{ background: rgba(239,68,68,.18); color:var(--red); border-color: rgba(239,68,68,.28); }
  .btn{ display:inline-flex; align-items:center; gap:.5rem; padding:.55rem .8rem; background:var(--btn); border:1px solid var(--line); color:var(--text); border-radius:10px; text-decoration:none; }
  .btn:hover{ background:var(--btnH) }
  .btn.accent{ background:var(--accent); border-color:var(--accent); color:#fff }
  .btn.danger{ color: var(--red); border-color: rgba(239,68,68,.25); background: transparent; }
  .group{ margin-bottom:1rem }
  .label{ font-weight:700; margin-bottom:.25rem }
  input[type="text"], select {
    width:100%; background:var(--btn); color:var(--text); border:1px solid var(--line);
    border-radius:10px; padding:.55rem .7rem;
  }
  .checkline{ display:flex; align-items:center; gap:.5rem; padding:.35rem 0 }
  .actions{ display:flex; gap:.5rem; flex-wrap:wrap }
  .alert{ padding:.6rem .8rem; border-radius:10px; border:1px solid var(--line); background:var(--cardH); margin-bottom:1rem }
</style>

@php
  $guildId = (string)($guild['id'] ?? '');
  $guildName = $guild['name'] ?? 'Unknown Server';
  $isOwner = (bool)($guild['owner'] ?? false);
@endphp

<div class="title">Settings · {{ $guildName }}</div>

@if (session('status'))
  <div class="alert small">{{ session('status') }}</div>
@endif
@if ($errors->any())
  <div class="alert small">
    <div style="font-weight:700;margin-bottom:.25rem;">Please fix the following:</div>
    <ul style="margin:.25rem 0 0 1rem;">
      @foreach ($errors->all() as $e)
        <li>{{ $e }}</li>
      @endforeach
    </ul>
  </div>
@endif

<div class="panel">
  {{-- Header / meta --}}
  <div class="row" style="align-items:flex-start; justify-content:space-between">
    <div class="col" style="flex:2 1 420px">
      <div style="display:flex; align-items:center; gap:.5rem; flex-wrap:wrap;">
        <span class="badge green">Bot in</span>
        <span class="badge">{{ $isOwner ? 'Owner' : 'Manager' }}</span>
        <span class="badge">ID: {{ $guildId }}</span>
      </div>
      <div class="muted small" style="margin-top:.35rem">
        Manage AI, automod, and voice preferences below.
      </div>
    </div>
    <div class="actions" style="flex:1 1 auto; justify-content:flex-end">
      <a class="btn" href="{{ route('dashboard') }}">← Back to dashboard</a>
      <form method="POST" action="{{ route('guilds.leave', $guildId) }}"
            onsubmit="return confirm('Remove the bot from {{ $guildName }}?');">
        @csrf
        <button type="submit" class="btn danger">Leave server</button>
      </form>
    </div>
  </div>

  <hr class="hr" />

  {{-- Settings form --}}
  <form method="POST" action="{{ route('guilds.update', $guildId) }}">
    @csrf

    <div class="row">
      <div class="col">
        <div class="group">
          <div class="label">Locale</div>
          <select name="locale">
            @php $loc = $settings->locale ?? 'en-US'; @endphp
            <option value="en-US" {{ $loc==='en-US'?'selected':'' }}>English (US)</option>
            <option value="en-GB" {{ $loc==='en-GB'?'selected':'' }}>English (UK)</option>
            <option value="de-DE" {{ $loc==='de-DE'?'selected':'' }}>Deutsch</option>
            <option value="fr-FR" {{ $loc==='fr-FR'?'selected':'' }}>Français</option>
            <option value="es-ES" {{ $loc==='es-ES'?'selected':'' }}>Español</option>
          </select>
          <div class="muted small" style="margin-top:.25rem">Affects bot replies and prompts.</div>
        </div>

        <div class="group">
          <div class="label">Voice preferred channel ID</div>
          <input type="text" name="voicePreferredChan" placeholder="e.g. 123456789012345678"
                 value="{{ old('voicePreferredChan', $settings->voicePreferredChan) }}">
          <div class="muted small" style="margin-top:.25rem">Optional. When auto-rejoin is enabled, this is used when available.</div>
        </div>
      </div>

      <div class="col">
        <div class="group">
          <div class="label">Toggles</div>
          <label class="checkline">
            <input type="checkbox" name="aiEnabled" value="1" {{ old('aiEnabled', $settings->aiEnabled ?? false) ? 'checked' : '' }}>
            <span>Enable AI features</span>
          </label>
          <label class="checkline">
            <input type="checkbox" name="automodManaged" value="1" {{ old('automodManaged', $settings->automodManaged ?? false) ? 'checked' : '' }}>
            <span>Managed automod</span>
          </label>
          <label class="checkline">
            <input type="checkbox" name="voiceAutoRejoin" value="1" {{ old('voiceAutoRejoin', $settings->voiceAutoRejoin ?? false) ? 'checked' : '' }}>
            <span>Auto-rejoin voice</span>
          </label>
        </div>
      </div>
    </div>

    <div class="actions" style="margin-top:.5rem">
      <button type="submit" class="btn accent">Save settings</button>
      <a class="btn" href="{{ route('dashboard') }}">Cancel</a>
    </div>
  </form>

  <hr class="hr" />

  {{-- Diagnostics --}}
  <div class="small muted">
    <span class="badge">Debug</span>
    Guild row exists: <strong>{{ isset($guild['id']) ? 'yes' : 'no' }}</strong> ·
    Settings row exists: <strong>{{ $settings ? 'yes' : 'no' }}</strong>
  </div>
</div>
@endsection
