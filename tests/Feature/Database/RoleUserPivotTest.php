<?php

use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

test('role user pivot references users and roles with a composite primary key', function () {
    expect(Schema::getColumnListing('role_user'))->toBe(['user_id', 'role_id']);

    $user = User::factory()->create();
    $roleId = DB::table('roles')->insertGetId([
        'name' => 'Administrator',
        'slug' => 'admin',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    DB::table('role_user')->insert([
        'user_id' => $user->id,
        'role_id' => $roleId,
    ]);

    $this->expectException(QueryException::class);

    DB::table('role_user')->insert([
        'user_id' => $user->id,
        'role_id' => $roleId,
    ]);
});
