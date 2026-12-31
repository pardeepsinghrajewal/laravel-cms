<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach ([
            ['name' => 'News', 'slug' => 'news', 'description' => 'News and announcements.'],
            ['name' => 'Guides', 'slug' => 'guides', 'description' => 'Practical guides and tutorials.'],
            ['name' => 'Technology', 'slug' => 'technology', 'description' => 'Technology updates and insights.'],
            ['name' => 'Business', 'slug' => 'business', 'description' => 'Business news and advice.'],
            ['name' => 'Lifestyle', 'slug' => 'lifestyle', 'description' => 'Lifestyle stories and ideas.'],
            ['name' => 'Reviews', 'slug' => 'reviews', 'description' => 'Product and service reviews.'],
        ] as $category) {
            Category::query()->updateOrCreate(
                ['slug' => $category['slug']],
                [
                    'name' => $category['name'],
                    'description' => $category['description'],
                ],
            );
        }
    }
}
