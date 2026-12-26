@extends('admin.layout')
@section('title', 'Deities & God Images')

@section('content')
  <h1 class="text-2xl font-black text-stone-900 mb-1">Deities & God Images</h1>
  <p class="text-sm text-stone-500 mb-6">Upload high-quality devotional images displayed in the Sanatan Jeevan mobile app.</p>

  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
    @foreach ($deities as $d)
      <div class="bg-white border border-orange-100 rounded-2xl overflow-hidden shadow-sm">
        <div class="h-44 bg-gradient-to-br from-red-100 to-orange-100 flex items-center justify-center">
          @if ($d->image_url)
            <img src="{{ $d->image_url }}" alt="{{ $d->name }}" class="w-full h-full object-cover" />
          @else
            <span class="text-red-700 text-3xl font-black">ॐ</span>
          @endif
        </div>
        <div class="p-4">
          <h3 class="font-extrabold text-stone-900">{{ $d->name }}</h3>
          <p class="text-xs font-bold text-orange-600">{{ $d->sanskrit_name }}</p>
          <form method="POST" action="{{ route('admin.deities.image', $d->id) }}" enctype="multipart/form-data" class="mt-3 space-y-2">
            @csrf
            <input type="file" name="image" accept="image/*" required class="w-full text-xs" />
            <button type="submit" class="w-full rounded-full bg-red-700 text-white py-1.5 text-xs font-bold">
              Upload Image
            </button>
          </form>
        </div>
      </div>
    @endforeach
  </div>
@endsection
