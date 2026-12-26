<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TempleController extends Controller
{
    /**
     * GET /api/v1/temples?q=...&category=...
     */
    public function index(Request $request)
    {
        $query = DB::table('temples')->where('is_active', true);

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($sub) use ($search) {
                $sub->where('name', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%")
                    ->orWhere('state', 'like', "%{$search}%")
                    ->orWhere('deity', 'like', "%{$search}%");
            });
        }

        if ($category = $request->query('category')) {
            if ($category !== 'All') {
                $query->where('category', $category);
            }
        }

        $temples = $query->orderByDesc('is_featured')->orderBy('name')->get()->map(function ($t) {
            $t->highlights = json_decode($t->highlights ?? '[]', true);
            $t->image_full_url = $t->image_url ? url($t->image_url) : null;
            return $t;
        });

        return response()->json([
            'status' => true,
            'count' => $temples->count(),
            'data' => $temples,
        ]);
    }

    /**
     * GET /api/v1/temples/{idOrSlug}
     */
    public function show(string $idOrSlug)
    {
        $temple = DB::table('temples')
            ->where('id', $idOrSlug)
            ->orWhere('slug', $idOrSlug)
            ->first();

        if (!$temple) {
            return response()->json(['status' => false, 'message' => 'Temple not found'], 404);
        }

        $temple->highlights = json_decode($temple->highlights ?? '[]', true);
        $temple->image_full_url = $temple->image_url ? url($temple->image_url) : null;

        return response()->json(['status' => true, 'data' => $temple]);
    }

    /**
     * POST /api/v1/admin/temples (Create or upload new Mandir record with optional image)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:180',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'deity' => 'required|string|max:140',
            'category' => 'nullable|string|max:80',
            'darshan_timings' => 'nullable|string|max:180',
            'aarti_timings' => 'nullable|string|max:240',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'architecture' => 'nullable|string|max:240',
            'history' => 'nullable|string',
            'highlights' => 'nullable|array',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $imageUrl = null;
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('temples', 'public');
            $imageUrl = Storage::url($path);
        }

        $slug = Str::slug($validated['name'] . '-' . $validated['city']);

        $id = DB::table('temples')->insertGetId([
            'slug' => $slug,
            'name' => $validated['name'],
            'city' => $validated['city'],
            'state' => $validated['state'],
            'deity' => $validated['deity'],
            'category' => $validated['category'] ?? 'General',
            'darshan_timings' => $validated['darshan_timings'] ?? null,
            'aarti_timings' => $validated['aarti_timings'] ?? null,
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
            'rating' => 4.8,
            'architecture' => $validated['architecture'] ?? null,
            'history' => $validated['history'] ?? null,
            'highlights' => json_encode($validated['highlights'] ?? []),
            'image_url' => $imageUrl,
            'is_featured' => false,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Mandir added successfully',
            'id' => $id,
            'image_url' => $imageUrl ? url($imageUrl) : null,
        ], 201);
    }

    /**
     * POST /api/v1/admin/temples/bulk-import (Upload JSON array of temples)
     */
    public function bulkImport(Request $request)
    {
        $request->validate([
            'temples' => 'required|array|min:1',
            'temples.*.name' => 'required|string',
            'temples.*.city' => 'required|string',
            'temples.*.state' => 'required|string',
            'temples.*.deity' => 'required|string',
        ]);

        $imported = 0;
        $now = now();

        foreach ($request->input('temples') as $t) {
            $slug = $t['slug'] ?? Str::slug($t['name'] . '-' . $t['city']);
            DB::table('temples')->updateOrInsert(
                ['slug' => $slug],
                [
                    'name' => $t['name'],
                    'city' => $t['city'],
                    'state' => $t['state'],
                    'deity' => $t['deity'],
                    'category' => $t['category'] ?? 'General',
                    'darshan_timings' => $t['darshan_timings'] ?? null,
                    'aarti_timings' => $t['aarti_timings'] ?? null,
                    'latitude' => $t['latitude'] ?? null,
                    'longitude' => $t['longitude'] ?? null,
                    'rating' => $t['rating'] ?? 4.8,
                    'architecture' => $t['architecture'] ?? null,
                    'history' => $t['history'] ?? null,
                    'highlights' => json_encode($t['highlights'] ?? []),
                    'image_url' => $t['image_url'] ?? null,
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
            $imported++;
        }

        return response()->json([
            'status' => true,
            'message' => "Imported {$imported} temples successfully",
        ]);
    }
}
