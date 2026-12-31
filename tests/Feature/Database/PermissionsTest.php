<?php

use Database\Seeders\PermissionsSeeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

test('permissions table contains the default permissions', function () {
    expect(Schema::getColumnListing('permissions'))->toBe([
        'id',
        'name',
        'slug',
        'description',
        'created_at',
        'updated_at',
    ]);

    $this->seed(PermissionsSeeder::class);

    expect(DB::table('permissions')->orderBy('slug')->pluck('name', 'slug')->all())->toBe([
        'posts.create' => 'Create Posts',
        'posts.edit' => 'Edit Posts',
    ]);
});
