@extends('admin.layout')
@section('title', 'Upload Mandir')

@section('content')
  <div class="max-w-2xl">
    <h1 class="text-2xl font-black text-stone-900 mb-1">Upload New Mandir</h1>
    <p class="text-sm text-stone-500 mb-6">Add temple details, Darshan timings, and an image for the Sanatan Jeevan mobile app.</p>

    <form method="POST" action="{{ route('admin.temples.store') }}" enctype="multipart/form-data" class="bg-white border border-orange-100 rounded-2xl p-6 space-y-4 shadow-sm">
      @csrf
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-bold text-stone-600 mb-1">Temple Name *</label>
          <input name="name" required class="w-full rounded-xl border border-orange-200 px-3 py-2 text-sm" />
        </div>
        <div>
          <label class="block text-xs font-bold text-stone-600 mb-1">Main Deity *</label>
          <input name="deity" required class="w-full rounded-xl border border-orange-200 px-3 py-2 text-sm" />
        </div>
        <div>
          <label class="block text-xs font-bold text-stone-600 mb-1">City *</label>
          <input name="city" required class="w-full rounded-xl border border-orange-200 px-3 py-2 text-sm" />
        </div>
        <div>
          <label class="block text-xs font-bold text-stone-600 mb-1">State *</label>
          <input name="state" required class="w-full rounded-xl border border-orange-200 px-3 py-2 text-sm" />
        </div>
        <div>
          <label class="block text-xs font-bold text-stone-600 mb-1">Category *</label>
          <select name="category" class="w-full rounded-xl border border-orange-200 px-3 py-2 text-sm">
            <option>Jyotirlinga</option>
            <option>Vaishnava</option>
            <option>Shakti</option>
            <option>Swaminarayan</option>
            <option>General</option>
          </select>
        </div>
        <div>
          <label class="block text-xs font-bold text-stone-600 mb-1">Darshan Timings</label>
          <input name="darshan_timings" placeholder="05:00 AM – 09:00 PM" class="w-full rounded-xl border border-orange-200 px-3 py-2 text-sm" />
        </div>
      </div>

      <div>
        <label class="block text-xs font-bold text-stone-600 mb-1">Aarti Timings</label>
        <input name="aarti_timings" class="w-full rounded-xl border border-orange-200 px-3 py-2 text-sm" />
      </div>

      <div>
        <label class="block text-xs font-bold text-stone-600 mb-1">Architecture</label>
        <input name="architecture" class="w-full rounded-xl border border-orange-200 px-3 py-2 text-sm" />
      </div>

      <div>
        <label class="block text-xs font-bold text-stone-600 mb-1">History</label>
        <textarea name="history" rows="3" class="w-full rounded-xl border border-orange-200 px-3 py-2 text-sm"></textarea>
      </div>

      <div>
        <label class="block text-xs font-bold text-stone-600 mb-1">Mandir Image (JPG/PNG/WebP)</label>
        <input type="file" name="image" accept="image/*" class="w-full text-sm" />
      </div>

      <button type="submit" class="rounded-full bg-gradient-to-r from-red-700 to-orange-500 px-6 py-3 text-white font-extrabold text-sm shadow">
        Save & Publish Mandir
      </button>
    </form>
  </div>
@endsection
