<?php

namespace Database\Seeders;

use App\Models\ProductCategory;
use Illuminate\Database\Seeder;

class ProductCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach ([
            ['name' => 'Electronics', 'slug' => 'electronics', 'description' => 'Devices, gadgets, and electronic accessories.'],
            ['name' => 'Clothing', 'slug' => 'clothing', 'description' => 'Apparel for every occasion.'],
            ['name' => 'Home & Living', 'slug' => 'home-living', 'description' => 'Furniture and items for the home.'],
            ['name' => 'Sports', 'slug' => 'sports', 'description' => 'Sports equipment and activewear.'],
            ['name' => 'Books', 'slug' => 'books', 'description' => 'Books and reading materials.'],
            ['name' => 'Beauty', 'slug' => 'beauty', 'description' => 'Beauty and personal care products.'],
        ] as $category) {
            ProductCategory::query()->updateOrCreate(
                ['slug' => $category['slug']],
                [
                    'name' => $category['name'],
                    'description' => $category['description'],
                    'parent_id' => null,
                ],
            );
        }
    }
}
