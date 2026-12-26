@extends('admin.layout')
@section('title', 'Mantras & Audio')

@section('content')
  <h1 class="text-2xl font-black text-stone-900 mb-1">Mantras & Sacred Audio</h1>
  <p class="text-sm text-stone-500 mb-6">Upload mantra text and MP3/WAV audio files served straight to the Sanatan Jeevan Expo app.</p>

  <form method="POST" action="{{ route('admin.mantras.store') }}" enctype="multipart/form-data" class="max-w-2xl bg-white border border-orange-100 rounded-2xl p-6 space-y-4 shadow-sm mb-8">
    @csrf
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <div>
        <label class="block text-xs font-bold text-stone-600 mb-1">Mantra Title *</label>
        <input name="title" required placeholder="Om Namah Shivaya" class="w-full rounded-xl border border-orange-200 px-3 py-2 text-sm" />
      </div>
      <div>
        <label class="block text-xs font-bold text-stone-600 mb-1">Deity *</label>
        <input name="deity" required placeholder="Lord Shiva" class="w-full rounded-xl border border-orange-200 px-3 py-2 text-sm" />
      </div>
      <div>
        <label class="block text-xs font-bold text-stone-600 mb-1">Category</label>
        <select name="category" class="w-full rounded-xl border border-orange-200 px-3 py-2 text-sm">
          <option>Peace</option><option>Morning</option><option>Wisdom</option><option>Health</option><option>Strength</option>
        </select>
      </div>
      <div>
        <label class="block text-xs font-bold text-stone-600 mb-1">Duration</label>
        <input name="duration" placeholder="03:20" class="w-full rounded-xl border border-orange-200 px-3 py-2 text-sm" />
      </div>
    </div>
    <div>
      <label class="block text-xs font-bold text-stone-600 mb-1">Sanskrit Shloka / Mantra *</label>
      <textarea name="sanskrit" rows="2" required class="w-full rounded-xl border border-orange-200 px-3 py-2 text-sm"></textarea>
    </div>
    <div>
      <label class="block text-xs font-bold text-stone-600 mb-1">Audio File (MP3 / WAV / M4A)</label>
      <input type="file" name="audio" accept="audio/*" class="w-full text-sm" />
    </div>
    <button type="submit" class="rounded-full bg-gradient-to-r from-red-700 to-orange-500 px-6 py-2.5 text-white font-extrabold text-sm shadow">
      + Upload Mantra & Audio
    </button>
  </form>

  <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    @forelse ($mantras as $m)
      <div class="bg-white border border-orange-100 rounded-2xl p-4 shadow-sm">
        <div class="flex items-start justify-between gap-2">
          <div>
            <h3 class="font-extrabold text-stone-900">{{ $m->title }}</h3>
            <p class="text-xs font-bold text-orange-600">{{ $m->deity }} · {{ $m->category }} · {{ $m->duration }}</p>
          </div>
          <span class="text-xs font-bold bg-red-50 text-red-700 px-2.5 py-1 rounded-full">{{ $m->recommended_count }}x</span>
        </div>
        <p class="text-sm text-red-900 font-semibold mt-2">{{ $m->sanskrit }}</p>
        @if ($m->audio_url)
          <audio controls class="w-full mt-3 h-9">
            <source src="{{ $m->audio_url }}" />
          </audio>
        @endif
      </div>
    @empty
      <div class="text-sm text-stone-400">No mantras uploaded yet.</div>
    @endforelse
  </div>
@endsection
