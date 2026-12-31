<?php

namespace Database\Seeders;

use App\Enums\CommentStatus;
use App\Models\Comment;
use App\Models\Post;
use App\Models\Product;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;

class CommentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach ([
            Post::class => 'sample-post-',
            Product::class => 'sample-product-',
        ] as $modelClass => $slugPrefix) {
            $modelClass::query()
                ->where('slug', 'like', $slugPrefix.'%')
                ->orderBy('id')
                ->limit(5)
                ->get(['id', 'title'])
                ->each(function (Model $model): void {
                    foreach ([CommentStatus::Approved, CommentStatus::Pending] as $index => $status) {
                        $body = 'Sample comment '.($index + 1).' for '.$model->title.'.';

                        if ($model->comments()->where('body', $body)->exists()) {
                            continue;
                        }

                        Comment::factory()
                            ->for($model, 'model')
                            ->create(['body' => $body, 'status' => $status->value]);
                    }
                });
        }
    }
}
