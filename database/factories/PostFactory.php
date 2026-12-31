<?php

namespace Database\Factories;

use App\Enums\PostStatus;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->sentence(6);
        $status = fake()->randomElement(array_column(PostStatus::cases(), 'value'));

        return [
            'user_id' => User::factory(),
            'title' => rtrim($title, '.'),
            'slug' => Str::slug($title),
            'excerpt' => fake()->paragraph(),
            'content' => fake()->paragraphs(5, true),
            'featured_media_id' => null,
            'status' => $status,
            'order' => fake()->numberBetween(0, 20),
            'published_at' => match ($status) {
                PostStatus::Published->value => fake()->dateTimeBetween('-1 year', 'now'),
                PostStatus::Scheduled->value => fake()->dateTimeBetween('+1 day', '+1 year'),
                default => null,
            },
        ];
    }

    public function published(): static
    {
        return $this->state(fn (): array => [
            'status' => PostStatus::Published->value,
            'published_at' => fake()->dateTimeBetween('-1 year', 'now'),
        ]);
    }

    public function draft(): static
    {
        return $this->state(fn (): array => [
            'status' => PostStatus::Draft->value,
            'published_at' => null,
        ]);
    }
}
