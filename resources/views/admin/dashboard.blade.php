@extends('admin.layout')
@section('title', 'Dashboard')

@section('content')
  <div class="flex items-center justify-between mb-6">
    <div>
      <h1 class="text-2xl font-black text-stone-900">Dashboard Overview</h1>
      <p class="text-sm text-stone-500">Manage Sanatan Jeevan temples, god images, scriptures & daily content.</p>
    </div>
    <a href="{{ route('admin.temples.create') }}" class="rounded-full bg-gradient-to-r from-red-700 to-orange-500 px-5 py-2.5 text-white text-sm font-extrabold shadow">
      + Upload Mandir
    </a>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-8">
    @foreach (['temples' => 'Mandirs', 'deities' => 'Deities', 'mantras' => 'Mantras', 'festivals' => 'Festivals', 'stories' => 'Stories'] as $key => $label)
      <div class="bg-white border border-orange-100 rounded-2xl p-5 shadow-sm">
        <div class="text-xs font-bold uppercase tracking-wider text-orange-600">{{ $label }}</div>
        <div class="text-3xl font-black text-red-700 mt-1">{{ $stats[$key] ?? 0 }}</div>
      </div>
    @endforeach
  </div>

  <div class="bg-white border border-orange-100 rounded-2xl p-6 shadow-sm">
    <div class="flex items-center justify-between mb-4">
      <h2 class="text-lg font-extrabold">Recently Added Mandirs</h2>
      <a href="{{ route('admin.temples') }}" class="text-sm font-bold text-orange-600">View all →</a>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full text-sm text-left">
        <thead class="text-xs uppercase text-stone-500 border-b border-orange-100">
          <tr>
            <th class="py-2 pr-4">Temple</th>
            <th class="py-2 pr-4">City / State</th>
            <th class="py-2 pr-4">Deity</th>
            <th class="py-2 pr-4">Darshan</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-orange-50">
          @forelse ($recentTemples as $t)
            <tr>
              <td class="py-3 pr-4 font-bold text-stone-900">{{ $t->name }}</td>
              <td class="py-3 pr-4 text-stone-600">{{ $t->city }}, {{ $t->state }}</td>
              <td class="py-3 pr-4 text-red-700 font-semibold">{{ $t->deity }}</td>
              <td class="py-3 pr-4 text-stone-500">{{ $t->darshan_timings }}</td>
            </tr>
          @empty
            <tr><td colspan="4" class="py-6 text-center text-stone-400">No temples yet. Run MandirDataSeeder or upload one.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection
