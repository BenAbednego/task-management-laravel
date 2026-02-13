<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>{{ $title ?? 'Task Manager' }}</title>
  <link rel="stylesheet" href="{{ asset('css/app.css') }}" />
 <script src="https://cdn.tailwindcss.com"></script>
 
</head>
<body>
  <header class="bg-white border-b border-gray-200">
    <div class="max-w-5xl mx-auto px-4 py-3 flex items-center justify-between">
      <span class="font-bold text-xl text-gray-900">Task Manager</span>

      @auth
      <div class="flex items-center gap-3">
        <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-gray-200 text-gray-700">{{ strtoupper(auth()->user()->role) }}</span>
        <span class="text-sm text-gray-600">{{ auth()->user()->name }}</span>
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button class="text-sm font-semibold text-red-600 hover:text-red-700 transition-colors" type="submit">Logout</button>
        </form>
      </div>
      @endauth
    </div>
  </header>

  <main class="max-w-5xl mx-auto px-4 py-6">
    @if(session('success'))
      <div class="mb-4 px-4 py-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">{{ session('success') }}</div>
    @endif

    @yield('content')
  </main>
</body>
</html>
