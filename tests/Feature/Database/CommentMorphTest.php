<?php

use App\Models\Comment;
use App\Models\Post;
use App\Models\Product;
use Database\Seeders\CommentSeeder;

test('comments can belong to posts and products through the morph relation', function () {
    $post = Post::factory()->create();
    $product = Product::factory()->create();

    $postComment = Comment::factory()->for($post, 'model')->create();
    $productComment = Comment::factory()->for($product, 'model')->create();

    expect($postComment->fresh()->model)->toBeInstanceOf(Post::class)
        ->and($postComment->model_id)->toBe($post->id)
        ->and($productComment->fresh()->model)->toBeInstanceOf(Product::class)
        ->and($productComment->model_id)->toBe($product->id)
        ->and(Comment::query()->count())->toBe(2);
});

test('comment seeder seeds posts and products without duplicating comments', function () {
    Post::factory()->create(['slug' => 'sample-post-01']);
    Product::factory()->create(['slug' => 'sample-product-01']);

    $this->seed(CommentSeeder::class);
    $this->seed(CommentSeeder::class);

    expect(Comment::query()->count())->toBe(4)
        ->and(Post::query()->firstOrFail()->comments()->count())->toBe(2)
        ->and(Product::query()->firstOrFail()->comments()->count())->toBe(2);
});
