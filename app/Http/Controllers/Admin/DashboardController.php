<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'temples' => DB::table('temples')->count(),
            'deities' => DB::table('deities')->count(),
            'mantras' => DB::table('mantras')->count(),
            'festivals' => DB::table('festivals')->count(),
            'stories' => DB::table('stories')->count(),
        ];

        $recentTemples = DB::table('temples')->orderByDesc('created_at')->limit(6)->get();
        $deities = DB::table('deities')->orderBy('sort_order')->get();

        return view('admin.dashboard', compact('stats', 'recentTemples', 'deities'));
    }

    public function temples()
    {
        $temples = DB::table('temples')->orderByDesc('is_featured')->orderBy('name')->get();
        return view('admin.temples.index', compact('temples'));
    }

    public function createTemple()
    {
        return view('admin.temples.create');
    }

    public function storeTemple(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:180',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'deity' => 'required|string|max:140',
            'category' => 'required|string|max:80',
            'darshan_timings' => 'nullable|string|max:180',
            'aarti_timings' => 'nullable|string|max:240',
            'architecture' => 'nullable|string|max:240',
            'history' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $imageUrl = null;
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('temples', 'public');
            $imageUrl = Storage::url($path);
        }

        DB::table('temples')->insert([
            'slug' => Str::slug($validated['name'] . '-' . $validated['city'] . '-' . Str::random(4)),
            'name' => $validated['name'],
            'city' => $validated['city'],
            'state' => $validated['state'],
            'deity' => $validated['deity'],
            'category' => $validated['category'],
            'darshan_timings' => $validated['darshan_timings'] ?? null,
            'aarti_timings' => $validated['aarti_timings'] ?? null,
            'architecture' => $validated['architecture'] ?? null,
            'history' => $validated['history'] ?? null,
            'highlights' => json_encode([]),
            'image_url' => $imageUrl,
            'rating' => 4.8,
            'is_featured' => false,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.temples')->with('success', 'Mandir uploaded successfully!');
    }

    public function deleteTemple(int $id)
    {
        DB::table('temples')->where('id', $id)->delete();
        return back()->with('success', 'Mandir deleted.');
    }

    public function deities()
    {
        $deities = DB::table('deities')->orderBy('sort_order')->get();
        return view('admin.deities.index', compact('deities'));
    }

    public function uploadDeityImage(Request $request, int $id)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $path = $request->file('image')->store('gods', 'public');
        DB::table('deities')->where('id', $id)->update([
            'image_url' => Storage::url($path),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'God image updated successfully!');
    }

    public function mantras()
    {
        $mantras = DB::table('mantras')->orderByDesc('id')->get();
        return view('admin.mantras.index', compact('mantras'));
    }

    public function storeMantra(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:160',
            'deity' => 'required|string|max:120',
            'category' => 'nullable|string|max:60',
            'sanskrit' => 'required|string',
            'duration' => 'nullable|string|max:20',
            'audio' => 'nullable|file|mimes:mp3,wav,m4a,aac|max:20480',
        ]);

        $audioUrl = null;
        if ($request->hasFile('audio')) {
            $audioUrl = Storage::url($request->file('audio')->store('audio/mantras', 'public'));
        }

        DB::table('mantras')->insert([
            'title' => strip_tags(trim($validated['title'])),
            'deity' => strip_tags(trim($validated['deity'])),
            'category' => $validated['category'] ?? 'Peace',
            'sanskrit' => trim($validated['sanskrit']),
            'duration' => $validated['duration'] ?? '03:00',
            'recommended_count' => 108,
            'audio_url' => $audioUrl,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Mantra & audio uploaded successfully!');
    }
}
