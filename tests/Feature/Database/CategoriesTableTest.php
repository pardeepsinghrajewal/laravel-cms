<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

test('categories table has the requested columns and supports nullable parent and description', function () {
    expect(Schema::getColumnListing('categories'))->toBe([
        'id',
        'parent_id',
        'name',
        'slug',
        'description',
        'created_at',
        'updated_at',
        'deleted_at',
    ]);

    $categoryId = DB::table('categories')->insertGetId([
        'name' => 'News',
        'slug' => 'news',
    ]);
    $category = DB::table('categories')->find($categoryId);

    expect($category->parent_id)->toBeNull()
        ->and($category->description)->toBeNull()
        ->and($category->created_at)->not->toBeNull()
        ->and($category->updated_at)->not->toBeNull()
        ->and($category->deleted_at)->toBeNull();
});
