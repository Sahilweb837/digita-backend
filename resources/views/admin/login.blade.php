<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Login — Sanatan Jeevan</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gradient-to-br from-white via-orange-50 to-red-50 flex items-center justify-center p-4">
  <div class="w-full max-w-md bg-white border border-orange-100 rounded-3xl shadow-xl overflow-hidden">
    <div class="bg-gradient-to-r from-red-800 via-red-600 to-orange-500 px-8 py-7 text-center">
      <div class="mx-auto w-16 h-16 rounded-2xl bg-white flex items-center justify-center shadow-md mb-3">
        <span class="text-3xl font-black text-red-700">ॐ</span>
      </div>
      <h1 class="text-2xl font-black text-white tracking-tight">Sanatan Jeevan</h1>
      <p class="text-orange-100 text-sm mt-1">Admin CMS & Mandir Management</p>
    </div>

    <form method="POST" action="{{ route('admin.login.submit') }}" class="p-8 space-y-5">
      @csrf
      @if ($errors->any())
        <div class="rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700 font-medium">
          {{ $errors->first() }}
        </div>
      @endif

      <div>
        <label class="block text-sm font-bold text-stone-700 mb-1.5">Admin Email</label>
        <input
          type="email"
          name="email"
          value="{{ old('email') }}"
          required
          autofocus
          placeholder="admin@sanatanjeevan.com"
          class="w-full rounded-xl border border-orange-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-500"
        />
      </div>

      <div>
        <label class="block text-sm font-bold text-stone-700 mb-1.5">Password</label>
        <input
          type="password"
          name="password"
          required
          placeholder="••••••••"
          class="w-full rounded-xl border border-orange-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-500"
        />
      </div>

      <label class="flex items-center gap-2 text-sm text-stone-600">
        <input type="checkbox" name="remember" class="rounded border-orange-300 text-red-600" />
        Remember me
      </label>

      <button
        type="submit"
        class="w-full rounded-full bg-gradient-to-r from-red-700 to-orange-500 py-3 text-white font-extrabold text-sm shadow-lg hover:opacity-95 transition"
      >
        Sign In to Admin Panel
      </button>
    </form>
  </div>
</body>
</html>
