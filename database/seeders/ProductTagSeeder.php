<?php

namespace Database\Seeders;

use App\Models\ProductTag;
use Illuminate\Database\Seeder;

class ProductTagSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach ([
            ['name' => 'Featured', 'slug' => 'featured', 'description' => 'Featured product.'],
            ['name' => 'New Arrival', 'slug' => 'new-arrival', 'description' => 'Recently added product.'],
            ['name' => 'Bestseller', 'slug' => 'bestseller', 'description' => 'A popular and frequently purchased product.'],
            ['name' => 'On Sale', 'slug' => 'on-sale', 'description' => 'Currently available at a discounted price.'],
            ['name' => 'Limited Edition', 'slug' => 'limited-edition', 'description' => 'Available for a limited time.'],
            ['name' => 'Eco Friendly', 'slug' => 'eco-friendly', 'description' => 'Made with environmental impact in mind.'],
        ] as $tag) {
            ProductTag::query()->updateOrCreate(
                ['slug' => $tag['slug']],
                [
                    'name' => $tag['name'],
                    'description' => $tag['description'],
                ],
            );
        }
    }
}
