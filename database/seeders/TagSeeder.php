<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Seeder;

class TagSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach ([
            ['name' => 'Featured', 'slug' => 'featured'],
            ['name' => 'How-to', 'slug' => 'how-to'],
            ['name' => 'Opinion', 'slug' => 'opinion'],
            ['name' => 'Tips', 'slug' => 'tips'],
            ['name' => 'Announcement', 'slug' => 'announcement'],
            ['name' => 'Review', 'slug' => 'review'],
        ] as $tag) {
            Tag::query()->updateOrCreate(
                ['slug' => $tag['slug']],
                ['name' => $tag['name'], 'description' => null],
            );
        }
    }
}
