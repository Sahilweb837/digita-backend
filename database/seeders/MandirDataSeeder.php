<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class MandirDataSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        // 1. Seed Deities
        $deities = [
            [
                'slug' => 'shiva',
                'name' => 'Lord Shiva',
                'sanskrit_name' => 'श्री शिव',
                'mantra' => 'ॐ नमः शिवाय',
                'description' => 'The auspicious Supreme Consciousness embodying stillness, transformation, and compassion.',
                'image_url' => '/storage/gods/shiva.png',
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'slug' => 'krishna',
                'name' => 'Lord Krishna',
                'sanskrit_name' => 'श्री कृष्ण',
                'mantra' => 'हरे कृष्ण हरे कृष्ण',
                'description' => 'Teacher of the Bhagavad Gita and embodiment of divine love, joy, and Dharma.',
                'image_url' => '/storage/gods/krishna.png',
                'sort_order' => 2,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'slug' => 'ganesha',
                'name' => 'Lord Ganesha',
                'sanskrit_name' => 'श्री गणेश',
                'mantra' => 'ॐ गं गणपतये नमः',
                'description' => 'Remover of obstacles and lord of wisdom, auspicious beginnings, and harmony.',
                'image_url' => '/storage/gods/ganesha.png',
                'sort_order' => 3,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'slug' => 'hanuman',
                'name' => 'Lord Hanuman',
                'sanskrit_name' => 'श्री हनुमान',
                'mantra' => 'ॐ हनुमते नमः',
                'description' => 'Paragon of fearless devotion, humility, strength, and selfless service to Lord Rama.',
                'image_url' => '/storage/gods/hanuman.png',
                'sort_order' => 4,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        foreach ($deities as $deity) {
            DB::table('deities')->updateOrInsert(['slug' => $deity['slug']], $deity);
        }

        // 2. Seed Mandirs (Temples) from JSON
        $jsonPath = base_path('data/mandirs.json');
        if (!File::exists($jsonPath)) {
            $this->command?->warn("mandirs.json not found at {$jsonPath}");
            return;
        }

        $temples = json_decode(File::get($jsonPath), true) ?? [];
        foreach ($temples as $index => $t) {
            DB::table('temples')->updateOrInsert(
                ['slug' => $t['slug']],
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
                    'is_featured' => $index < 4,
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }
    }
}
