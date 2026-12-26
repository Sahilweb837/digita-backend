<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DeityController extends Controller
{
    public function index()
    {
        $deities = DB::table('deities')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->map(function ($d) {
                $d->image_full_url = $d->image_url ? url($d->image_url) : null;
                return $d;
            });

        return response()->json([
            'status' => true,
            'data' => $deities,
        ]);
    }

    public function uploadImage(Request $request, string $slug)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $path = $request->file('image')->store('gods', 'public');
        $url = Storage::url($path);

        DB::table('deities')
            ->where('slug', Str::slug($slug))
            ->update(['image_url' => $url, 'updated_at' => now()]);

        return response()->json([
            'status' => true,
            'message' => 'Deity image uploaded successfully',
            'image_url' => url($url),
        ]);
    }
}
