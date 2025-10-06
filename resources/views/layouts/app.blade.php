<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'BattleBotPanel')</title>

  {{-- THEME: set before paint (no white flash) --}}
  <script>
    (function () {
      const KEY = 'bbp_theme';
      const saved = localStorage.getItem(KEY);
      const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
      const theme = saved ?? (prefersDark ? 'dark' : 'light');
      document.documentElement.setAttribute('data-theme', theme);
      window.__bbpToggleTheme = function () {
        const next = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
        document.documentElement.setAttribute('data-theme', next);
        localStorage.setItem(KEY, next);
      };
    })();
  </script>

  <style>
    /* -------- CSS VARIABLES (light/dark) -------- */
    :root {
      --bg: #0b0f14;        --panel: #121822;     --text: #e5ebf1;    --muted:#97a2b0;
      --line:#1e2633;       --accent:#3b82f6;     --green:#22c55e;    --red:#ef4444;
      --badge:#1f2937;      --cardH:#0e141d;      --btn:#1b2431;      --btnH:#233144;
    }
    [data-theme="light"] {
      --bg:#f5f7fb; --panel:#ffffff; --text:#0b1220; --muted:#5b6472; --line:#e7ecf2;
      --accent:#2563eb; --green:#16a34a; --red:#dc2626; --badge:#eef2f7; --cardH:#f7f9fc;
      --btn:#eef2f7; --btnH:#e6ebf3;
    }

    /* -------- Base / Layout -------- */
    html, body { height: 100%; }
    body { margin:0; background: var(--bg); color: var(--text); font-family: system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial, "Apple Color Emoji","Segoe UI Emoji"; }
    a { color: var(--text); text-decoration: none; }
    a:hover { opacity: .9; }
    .container { max-width: 1100px; margin: 0 auto; padding: 1.25rem; }

    /* -------- Top Nav -------- */
    .nav-wrap { background: var(--panel); border-bottom: 1px solid var(--line); }
    .nav { display:flex; align-items:center; justify-content:space-between; gap:1rem; padding:.8rem 1rem; max-width: 1100px; margin:0 auto; }
    .brand { font-weight: 800; }
    .nav-links { display:flex; align-items:center; gap:1rem; }
    .btn, button, .link-btn {
      display:inline-flex; align-items:center; gap:.5rem; padding:.45rem .65rem;
      background:var(--btn); border:1px solid var(--line); color:var(--text); border-radius:10px; cursor:pointer;
    }
    .btn:hover, button:hover, .link-btn:hover { background: var(--btnH); }
    .accent { background: var(--accent); border-color: var(--accent); color: #fff; }
    .danger { color: var(--red); border-color: rgba(239,68,68,.25); background: transparent; }

    /* Space for page sections */
    .page { padding: 1.25rem; }
  </style>

  @stack('head')
</head>
<body>
  <div class="nav-wrap">
    <div class="nav">
      <div class="brand"><a href="{{ route('dashboard') }}">BattleBotPanel</a></div>
      <div class="nav-links">
        <button class="btn" onclick="__bbpToggleTheme()">Toggle theme</button>
        <a class="btn" href="{{ route('dashboard') }}">Dashboard</a>
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button class="btn danger" type="submit">Logout</button>
        </form>
      </div>
    </div>
  </div>

  <div class="page container">
    @yield('content')
  </div>

  @stack('scripts')
</body>
</html>
