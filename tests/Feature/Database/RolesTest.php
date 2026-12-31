<?php

use Database\Seeders\RolesSeeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

test('roles table contains the default roles', function () {
    expect(Schema::getColumnListing('roles'))->toBe([
        'id',
        'name',
        'slug',
        'description',
        'created_at',
        'updated_at',
    ]);

    $this->seed(RolesSeeder::class);

    expect(DB::table('roles')->orderBy('slug')->pluck('name', 'slug')->all())->toBe([
        'admin' => 'Administrator',
        'author' => 'Author',
        'editor' => 'Editor',
    ]);
});
