@extends('admin.layout')
@section('title', 'Mandir Directory')

@section('content')
  <div class="flex items-center justify-between mb-6">
    <div>
      <h1 class="text-2xl font-black text-stone-900">Mandir Directory</h1>
      <p class="text-sm text-stone-500">Upload & manage Hindu temples served to the Expo app.</p>
    </div>
    <a href="{{ route('admin.temples.create') }}" class="rounded-full bg-gradient-to-r from-red-700 to-orange-500 px-5 py-2.5 text-white text-sm font-extrabold shadow">
      + Add New Mandir
    </a>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
    @foreach ($temples as $t)
      <div class="bg-white border border-orange-100 rounded-2xl overflow-hidden shadow-sm">
        <div class="h-36 bg-gradient-to-r from-red-800 to-orange-500 flex items-center justify-center">
          @if ($t->image_url)
            <img src="{{ $t->image_url }}" alt="{{ $t->name }}" class="w-full h-full object-cover" />
          @else
            <span class="text-white/90 text-sm font-bold">No Image Uploaded</span>
          @endif
        </div>
        <div class="p-4">
          <h3 class="font-extrabold text-stone-900">{{ $t->name }}</h3>
          <p class="text-xs font-bold text-red-700 mt-0.5">{{ $t->deity }}</p>
          <p class="text-xs text-stone-500 mt-1">{{ $t->city }}, {{ $t->state }} · {{ $t->category }}</p>
          <form method="POST" action="{{ route('admin.temples.delete', $t->id) }}" class="mt-3" onsubmit="return confirm('Delete this mandir?')">
            @csrf
            @method('DELETE')
            <button class="text-xs font-bold text-red-600 hover:underline">Delete</button>
          </form>
        </div>
      </div>
    @endforeach
  </div>
@endsection
