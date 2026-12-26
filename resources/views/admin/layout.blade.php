<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@yield('title', 'Dashboard') — Sanatan Jeevan Admin</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white text-stone-900 min-h-screen flex">
  <!-- Sidebar -->
  <aside class="w-64 shrink-0 bg-gradient-to-b from-red-900 via-red-800 to-orange-700 text-white p-5 flex flex-col">
    <div class="flex items-center gap-3 pb-6 border-b border-white/20">
      <div class="w-10 h-10 rounded-xl bg-white text-red-700 flex items-center justify-center text-xl font-black">ॐ</div>
      <div>
        <div class="font-black text-base leading-tight">Sanatan Jeevan</div>
        <div class="text-xs text-orange-200">Admin Dashboard</div>
      </div>
    </div>

    <nav class="mt-6 space-y-2 flex-1">
      <a href="{{ route('admin.dashboard') }}" class="block rounded-xl px-4 py-2.5 text-sm font-bold {{ request()->routeIs('admin.dashboard') ? 'bg-white text-red-800' : 'text-white/90 hover:bg-white/10' }}">
        Overview
      </a>
      <a href="{{ route('admin.temples') }}" class="block rounded-xl px-4 py-2.5 text-sm font-bold {{ request()->routeIs('admin.temples*') ? 'bg-white text-red-800' : 'text-white/90 hover:bg-white/10' }}">
        Mandir Directory
      </a>
      <a href="{{ route('admin.deities') }}" class="block rounded-xl px-4 py-2.5 text-sm font-bold {{ request()->routeIs('admin.deities*') ? 'bg-white text-red-800' : 'text-white/90 hover:bg-white/10' }}">
        Deities & God Images
      </a>
      <a href="{{ route('admin.mantras') }}" class="block rounded-xl px-4 py-2.5 text-sm font-bold {{ request()->routeIs('admin.mantras*') ? 'bg-white text-red-800' : 'text-white/90 hover:bg-white/10' }}">
        Mantras & Audio
      </a>
    </nav>

    <form method="POST" action="{{ route('admin.logout') }}" class="pt-4 border-t border-white/20">
      @csrf
      <button type="submit" class="w-full rounded-xl bg-white/15 hover:bg-white/25 py-2.5 text-sm font-bold">
        Logout
      </button>
    </form>
  </aside>

  <!-- Main Content -->
  <main class="flex-1 bg-orange-50/30 p-8 overflow-auto">
    @if (session('success'))
      <div class="mb-5 rounded-xl bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-800 font-semibold">
        {{ session('success') }}
      </div>
    @endif
    @yield('content')
  </main>
</body>
</html>
