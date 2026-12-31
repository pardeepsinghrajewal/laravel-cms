<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $status = fake()->randomElement(['draft', 'published']);
        $title = fake()->unique()->words(3, true);

        return [
            'user_id' => User::factory(),
            'title' => Str::title($title),
            'slug' => Str::slug($title),
            'sku' => fake()->unique()->bothify('SKU-####??'),
            'description' => fake()->paragraphs(3, true),
            'short_description' => fake()->sentence(),
            'product_type' => fake()->randomElement(['simple', 'variable']),
            'price' => fake()->randomFloat(2, 1, 5000),
            'sale_price' => null,
            'stock_quantity' => fake()->numberBetween(0, 250),
            'stock_status' => fake()->randomElement(['in_stock', 'out_of_stock', 'backorder']),
            'featured_media_id' => null,
            'status' => $status,
            'published_at' => $status === 'published' ? fake()->dateTimeBetween('-1 year', 'now') : null,
        ];
    }
}
