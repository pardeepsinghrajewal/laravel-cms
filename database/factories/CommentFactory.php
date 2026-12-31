<?php

namespace Database\Factories;

use App\Enums\CommentStatus;
use App\Models\Comment;
use App\Models\Post;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Comment>
 */
class CommentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'model_type' => Post::class,
            'model_id' => Post::factory(),
            'user_id' => null,
            'parent_id' => null,
            'body' => fake()->paragraph(),
            'status' => fake()->randomElement(array_column(CommentStatus::cases(), 'value')),
        ];
    }
}
