<?php

use App\Models\Permission;
use App\Models\Post;
use App\Models\Role;
use App\Models\User;
use Laravel\Sanctum\PersonalAccessToken;

test('post API requires a Sanctum token and supports post CRUD', function () {
    $user = User::factory()->create(['status' => 'active']);
    $role = Role::create(['name' => 'API Editor', 'slug' => 'api-editor']);
    $permissions = collect([
        ['name' => 'View all posts', 'slug' => 'posts.view'],
        ['name' => 'Create posts', 'slug' => 'posts.create'],
        ['name' => 'Edit any post', 'slug' => 'posts.edit'],
        ['name' => 'Delete any post', 'slug' => 'posts.delete'],
    ])->map(fn (array $permission) => Permission::create($permission));
    $role->permissions()->attach($permissions->pluck('id')->all());
    $user->roles()->attach($role);

    $this->getJson('/api/v1/posts')->assertUnauthorized();
    $this->postJson('/api/v1/posts', [
        'title' => 'Unauthenticated post',
        'status' => 'draft',
        'order' => 0,
    ])->assertUnauthorized();

    $tokenResponse = $this->postJson('/api/v1/auth/token', [
        'email' => $user->email,
        'password' => 'password',
        'device_name' => 'API test',
    ])->assertOk()
        ->assertJsonStructure(['token', 'token_type']);

    $token = $tokenResponse->json('token');

    $this->withToken($token)->postJson('/api/v1/posts', [
        'title' => 'Invalid status post',
        'status' => 'invalid',
    ])->assertUnprocessable()
        ->assertJsonPath(
            'errors.status.0',
            'The selected status is invalid. Available options are: published, draft, pending, scheduled.',
        );

    $this->withToken($token)->postJson('/api/v1/posts', [
        'title' => 'API created post',
        'slug' => 'api-created-post',
        'status' => 'draft',
    ])->assertCreated()
        ->assertJsonPath('data.title', 'API created post')
        ->assertJsonPath('data.status', 'draft')
        ->assertJsonPath('data.order', 0);

    $this->withToken($token)->getJson('/api/v1/posts')
        ->assertOk()
        ->assertJsonFragment(['title' => 'API created post']);
    $postId = Post::query()->where('slug', 'api-created-post')->value('id');

    $this->withToken($token)->getJson("/api/v1/posts/{$postId}")
        ->assertOk()
        ->assertJsonPath('data.id', $postId);

    $this->withToken($token)->putJson("/api/v1/posts/{$postId}", [
        'title' => 'Updated API post',
        'slug' => 'updated-api-post',
        'status' => 'draft',
        'order' => 0,
    ])->assertOk()
        ->assertJsonPath('data.title', 'Updated API post');

    $this->withToken($token)->deleteJson("/api/v1/posts/{$postId}")
        ->assertNoContent();

    $this->withToken($token)->deleteJson('/api/v1/auth/token')
        ->assertOk()
        ->assertJsonPath('message', 'Token revoked.');

    expect(PersonalAccessToken::findToken($token))->toBeNull();
});
