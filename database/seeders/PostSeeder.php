<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    /**
     * Seed dummy posts and attach categories and tags.
     */
    public function run(): void
    {
        $this->call(CategorySeeder::class);
        $this->call(TagSeeder::class);

        if (Post::query()->where('slug', 'like', 'sample-post-%')->exists()) {
            return;
        }

        $author = User::query()
            ->whereHas('roles', fn ($query) => $query->where('slug', 'author'))
            ->first() ?? User::query()->first() ?? User::factory()->create();

        $categories = Category::query()->pluck('id');
        $tags = Tag::query()->pluck('id');

        Post::factory(24)
            ->sequence(fn (Sequence $sequence): array => [
                'slug' => 'sample-post-'.str_pad((string) ($sequence->index + 1), 2, '0', STR_PAD_LEFT),
            ])
            ->for($author, 'user')
            ->create()
            ->each(function (Post $post) use ($categories, $tags): void {
                $post->categories()->sync($categories->shuffle()->take(rand(1, min(3, $categories->count()))));
                $post->tags()->sync($tags->shuffle()->take(rand(1, min(3, $tags->count()))));
            });
    }
}
