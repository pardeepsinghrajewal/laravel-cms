<?php

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

test('category post pivot stores post and category associations', function () {
    expect(Schema::getColumnListing('category_post'))->toBe([
        'id',
        'post_id',
        'category_id',
    ]);

    $user = User::factory()->create();
    $postId = DB::table('posts')->insertGetId([
        'user_id' => $user->id,
        'title' => 'A post',
        'slug' => 'a-post',
    ]);
    $categoryId = DB::table('categories')->insertGetId([
        'name' => 'News',
        'slug' => 'news',
    ]);

    $pivotId = DB::table('category_post')->insertGetId([
        'post_id' => $postId,
        'category_id' => $categoryId,
    ]);

    expect(DB::table('category_post')->find($pivotId))
        ->post_id->toBe($postId)
        ->category_id->toBe($categoryId);
});
