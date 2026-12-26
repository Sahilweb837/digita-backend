<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ContentController extends Controller
{
    /**
     * GET /api/v1/home
     * Combined bootstrap payload for the Expo Home screen.
     */
    public function home()
    {
        $deities = DB::table('deities')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->map(function ($d) {
                $d->image_full_url = $d->image_url ? url($d->image_url) : null;
                return $d;
            });

        $featuredTemples = DB::table('temples')
            ->where('is_active', true)
            ->where('is_featured', true)
            ->limit(4)
            ->get()
            ->map(function ($t) {
                $t->highlights = json_decode($t->highlights ?? '[]', true);
                $t->image_full_url = $t->image_url ? url($t->image_url) : null;
                return $t;
            });

        $mantras = DB::table('mantras')->limit(6)->get()->map(function ($m) {
            $m->audio_full_url = $m->audio_url ? url($m->audio_url) : null;
            $m->image_full_url = $m->image_url ? url($m->image_url) : null;
            return $m;
        });

        $festivals = DB::table('festivals')
            ->orderBy('festival_date')
            ->limit(4)
            ->get();

        return response()->json([
            'status' => true,
            'data' => [
                'deities' => $deities,
                'featured_temples' => $featuredTemples,
                'mantras' => $mantras,
                'upcoming_festivals' => $festivals,
            ],
        ]);
    }

    /**
     * GET /api/v1/mantras
     */
    public function mantras()
    {
        $mantras = DB::table('mantras')->get()->map(function ($m) {
            $m->audio_full_url = $m->audio_url ? url($m->audio_url) : null;
            $m->image_full_url = $m->image_url ? url($m->image_url) : null;
            return $m;
        });

        return response()->json(['status' => true, 'data' => $mantras]);
    }

    /**
     * POST /api/v1/admin/mantras (Create mantra with audio MP3 & image upload)
     */
    public function storeMantra(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:160',
            'deity' => 'required|string|max:120',
            'category' => 'nullable|string|max:60',
            'sanskrit' => 'required|string',
            'transliteration' => 'nullable|string',
            'meaning' => 'nullable|string',
            'benefit' => 'nullable|string',
            'duration' => 'nullable|string|max:20',
            'recommended_count' => 'nullable|integer|min:1',
            'audio' => 'nullable|file|mimes:mp3,wav,m4a,aac|max:20480',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $audioUrl = null;
        if ($request->hasFile('audio')) {
            $audioUrl = Storage::url($request->file('audio')->store('audio/mantras', 'public'));
        }

        $imageUrl = null;
        if ($request->hasFile('image')) {
            $imageUrl = Storage::url($request->file('image')->store('mantras', 'public'));
        }

        $id = DB::table('mantras')->insertGetId([
            'title' => $validated['title'],
            'deity' => $validated['deity'],
            'category' => $validated['category'] ?? 'Peace',
            'sanskrit' => $validated['sanskrit'],
            'transliteration' => $validated['transliteration'] ?? null,
            'meaning' => $validated['meaning'] ?? null,
            'benefit' => $validated['benefit'] ?? null,
            'duration' => $validated['duration'] ?? '03:00',
            'recommended_count' => $validated['recommended_count'] ?? 108,
            'audio_url' => $audioUrl,
            'image_url' => $imageUrl,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Mantra uploaded successfully',
            'id' => $id,
            'audio_url' => $audioUrl ? url($audioUrl) : null,
            'image_url' => $imageUrl ? url($imageUrl) : null,
        ], 201);
    }

    public function festivals()
    {
        return response()->json([
            'status' => true,
            'data' => DB::table('festivals')->orderBy('festival_date')->get(),
        ]);
    }

    public function stories()
    {
        $stories = DB::table('stories')->get()->map(function ($s) {
            $s->content = json_decode($s->content ?? '[]', true);
            $s->image_full_url = $s->image_url ? url($s->image_url) : null;
            return $s;
        });

        return response()->json(['status' => true, 'data' => $stories]);
    }

    public function pujaGuides()
    {
        $guides = DB::table('puja_guides')->get()->map(function ($g) {
            $g->samagri = json_decode($g->samagri ?? '[]', true);
            $g->steps = json_decode($g->steps ?? '[]', true);
            return $g;
        });

        return response()->json(['status' => true, 'data' => $guides]);
    }
}
