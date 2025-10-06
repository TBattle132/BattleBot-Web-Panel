@extends('layouts.app')

@section('title', 'System Health')

@section('content')
<div class="container py-4">
    <h1 class="mb-4">System Health</h1>

    <div class="row g-3">
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title">Discord OAuth (You)</h5>
                    <p class="card-text mb-1">
                        <strong>Expires:</strong>
                        @if($oauthExpiresAt)
                            {{ \Carbon\Carbon::parse($oauthExpiresAt)->toDayDateTimeString() }}
                            ({{ \Carbon\Carbon::parse($oauthExpiresAt)->diffForHumans() }})
                        @else
                            Unknown
                        @endif
                    </p>
                    <p class="text-muted small mb-0">If expired, log out and in again.</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title">Bot Connection</h5>
                    @if($botOk)
                        <p class="mb-1"><strong>Status:</strong> OK ✅</p>
                        <p class="mb-0 text-muted small">
                            {{ data_get($botUser, 'username') }}#{{ data_get($botUser, 'discriminator') }}
                            (ID: {{ data_get($botUser, 'id') }})
                        </p>
                    @else
                        <p class="mb-1"><strong>Status:</strong> Error ❌</p>
                        <pre class="small mb-0">{{ $botCheckErr }}</pre>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title">DB Sync</h5>
                    <p class="mb-1"><strong>Guilds in DB:</strong> {{ $guildCount }}</p>
                    <p class="mb-0"><strong>Last Update:</strong>
                        @if($latestUpdate)
                            {{ \Carbon\Carbon::parse($latestUpdate)->toDayDateTimeString() }}
                            ({{ \Carbon\Carbon::parse($latestUpdate)->diffForHumans() }})
                        @else
                            Never
                        @endif
                    </p>
                    <p class="text-muted small mt-2 mb-0">
                        Bot writes to <code>Guild</code> on startup and on join/leave events.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
