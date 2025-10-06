<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Battle Hosting Solutions — BattlePanel</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-950 text-slate-100">
  <header class="border-b border-slate-800">
    <div class="max-w-5xl mx-auto flex items-center justify-between py-4 px-4">
      <div class="font-bold text-lg">⚔️ BattlePanel</div>
      <div class="space-x-3">
        @auth
          <form method="POST" action="{{ route('logout') }}" class="inline">
            @csrf
            <button class="px-3 py-1 rounded bg-slate-800 hover:bg-slate-700">Logout</button>
          </form>
        @else
          <a href="{{ route('login') }}" class="px-3 py-1 rounded bg-blue-600 hover:bg-blue-500">Login with Discord</a>
        @endauth
      </div>
    </div>
  </header>
  <main class="max-w-5xl mx-auto py-8 px-4">
    @yield('content')
  </main>
</body>
</html>
