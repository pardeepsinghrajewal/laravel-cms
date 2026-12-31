<?php

use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

test('permission role pivot references permissions and roles with a composite primary key', function () {
    expect(Schema::getColumnListing('permission_role'))->toBe(['permission_id', 'role_id']);

    $permissionId = DB::table('permissions')->insertGetId([
        'name' => 'Create Posts',
        'slug' => 'posts.create',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    $roleId = DB::table('roles')->insertGetId([
        'name' => 'Administrator',
        'slug' => 'admin',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    DB::table('permission_role')->insert([
        'permission_id' => $permissionId,
        'role_id' => $roleId,
    ]);

    $this->expectException(QueryException::class);

    DB::table('permission_role')->insert([
        'permission_id' => $permissionId,
        'role_id' => $roleId,
    ]);
});
