<?php

use App\Models\Permission;
use App\Models\Post;
use App\Models\Role;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('users with the posts.view permission can see all posts', function () {
    $user = User::factory()->create();
    $role = Role::create(['name' => 'Editor', 'slug' => 'editor']);
    $permission = Permission::create(['name' => 'View all posts', 'slug' => 'posts.view']);
    $role->permissions()->attach($permission);
    $user->roles()->attach($role);

    Post::factory()->for($user)->create();
    Post::factory()->create();

    $this->actingAs($user)
        ->get(route('dashboard.posts.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('dashboard/posts/index')
            ->has('posts.data', 2));
});

test('users with the posts.view_own permission can see only their own posts', function () {
    $user = User::factory()->create();
    $role = Role::create(['name' => 'Author', 'slug' => 'author']);
    $permission = Permission::create(['name' => 'View own posts', 'slug' => 'posts.view_own']);
    $role->permissions()->attach($permission);
    $user->roles()->attach($role);

    $ownPost = Post::factory()->for($user)->create();
    Post::factory()->create();

    $this->actingAs($user)
        ->get(route('dashboard.posts.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('dashboard/posts/index')
            ->has('posts.data', 1)
            ->where('posts.data.0.id', $ownPost->id));
});

test('users without a post viewing permission cannot view the posts index', function () {
    $user = User::factory()->create();
    $role = Role::create(['name' => 'Author', 'slug' => 'author']);
    $user->roles()->attach($role);

    $this->actingAs($user)
        ->get(route('dashboard.posts.index'))
        ->assertForbidden();
});

test('own-post permissions authorize only posts owned by the user', function () {
    $user = User::factory()->create();
    $role = Role::create(['name' => 'Author', 'slug' => 'author']);
    $permissions = collect([
        ['name' => 'View own posts', 'slug' => 'posts.view_own'],
        ['name' => 'Edit own posts', 'slug' => 'posts.edit_own'],
        ['name' => 'Delete own posts', 'slug' => 'posts.delete_own'],
    ])->map(fn (array $attributes) => Permission::create($attributes));
    $role->permissions()->attach($permissions->pluck('id')->all());
    $user->roles()->attach($role);

    $ownPost = Post::factory()->for($user)->create();
    $otherPost = Post::factory()->create();

    expect($user->can('viewAny', Post::class))->toBeTrue()
        ->and($user->can('view', $ownPost))->toBeTrue()
        ->and($user->can('update', $ownPost))->toBeTrue()
        ->and($user->can('delete', $ownPost))->toBeTrue()
        ->and($user->can('view', $otherPost))->toBeFalse()
        ->and($user->can('update', $otherPost))->toBeFalse()
        ->and($user->can('delete', $otherPost))->toBeFalse();
});
