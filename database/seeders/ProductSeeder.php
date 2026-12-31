<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductTag;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->call(ProductCategorySeeder::class);
        $this->call(ProductTagSeeder::class);

        if (Product::query()->where('slug', 'like', 'sample-product-%')->exists()) {
            return;
        }

        $author = User::query()
            ->whereHas('roles', fn ($query) => $query->where('slug', 'author'))
            ->first() ?? User::query()->first() ?? User::factory()->create();

        $categories = ProductCategory::query()->pluck('id');
        $tags = ProductTag::query()->pluck('id');

        Product::factory(24)
            ->sequence(fn (Sequence $sequence): array => [
                'slug' => 'sample-product-'.str_pad((string) ($sequence->index + 1), 2, '0', STR_PAD_LEFT),
            ])
            ->for($author, 'user')
            ->create()
            ->each(function (Product $product) use ($categories, $tags): void {
                $product->categories()->sync(
                    $categories->shuffle()->take(rand(1, min(3, $categories->count()))),
                );
                $product->tags()->sync(
                    $tags->shuffle()->take(rand(1, min(3, $tags->count()))),
                );
            });
    }
}
