<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>{{ $title ?? 'Task Manager' }}</title>
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
  <div class="topbar">
    <div class="container topbar-inner">
      <div class="brand">Task Manager</div>

      @auth
      <div class="topbar-right">
        <span class="chip">{{ strtoupper(auth()->user()->role) }}</span>
        <span class="muted">{{ auth()->user()->name }}</span>

        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button class="btn btn-ghost" type="submit">Logout</button>
        </form>
      </div>
      @endauth
    </div>
  </div>

  <main class="container">
    @if(session('success'))
      <div class="alert success">{{ session('success') }}</div>
    @endif

    @yield('content')
  </main>
</body>
</html>
