<?php

use App\Models\Category;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;

test('category API requires a Sanctum token and supports category CRUD', function () {
    $this->getJson('/api/v1/categories')->assertUnauthorized();

    $user = User::factory()->create(['status' => 'active']);
    $role = Role::create(['name' => 'Category API Manager', 'slug' => 'category-api-manager']);
    $permissions = collect([
        ['name' => 'View categories', 'slug' => 'categories.view'],
        ['name' => 'Create categories', 'slug' => 'categories.create'],
        ['name' => 'Edit categories', 'slug' => 'categories.edit'],
        ['name' => 'Delete categories', 'slug' => 'categories.delete'],
    ])->map(fn (array $permission) => Permission::create($permission));
    $role->permissions()->attach($permissions->pluck('id')->all());
    $user->roles()->attach($role);
    $token = $user->createToken('Category API test')->plainTextToken;

    $this->withToken($token)->postJson('/api/v1/categories', [
        'name' => 'API category',
        'description' => 'Created over the API',
    ])->assertCreated()
        ->assertJsonPath('data.name', 'API category')
        ->assertJsonPath('data.slug', 'api-category');

    $category = Category::query()->where('slug', 'api-category')->firstOrFail();

    $this->withToken($token)->getJson('/api/v1/categories')
        ->assertOk()
        ->assertJsonFragment(['id' => $category->id, 'name' => 'API category']);

    $this->withToken($token)->getJson("/api/v1/categories/{$category->id}")
        ->assertOk()
        ->assertJsonPath('data.id', $category->id);

    $this->withToken($token)->putJson("/api/v1/categories/{$category->id}", [
        'name' => 'Updated API category',
        'description' => 'Updated through the API',
    ])->assertOk()
        ->assertJsonPath('data.name', 'Updated API category')
        ->assertJsonPath('data.slug', 'updated-api-category');

    $this->withToken($token)->deleteJson("/api/v1/categories/{$category->id}")
        ->assertNoContent();
});
