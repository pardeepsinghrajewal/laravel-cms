<?php

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

test('posts table has the requested columns and defaults new posts to draft', function () {
    expect(Schema::getColumnListing('posts'))->toBe([
        'id',
        'user_id',
        'title',
        'slug',
        'excerpt',
        'content',
        'featured_media_id',
        'status',
        'published_at',
        'created_at',
        'updated_at',
        'deleted_at',
    ]);

    $user = User::factory()->create();
    $postId = DB::table('posts')->insertGetId([
        'user_id' => $user->id,
        'title' => 'Draft post',
        'slug' => 'draft-post',
    ]);
    $post = DB::table('posts')->find($postId);

    expect($post->status)->toBe('draft')
        ->and($post->excerpt)->toBeNull()
        ->and($post->content)->toBeNull()
        ->and($post->featured_media_id)->toBeNull()
        ->and($post->published_at)->toBeNull()
        ->and($post->deleted_at)->toBeNull();
});
