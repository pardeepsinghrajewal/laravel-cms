<?php

use App\Models\User;
use Database\Seeders\RolesSeeder;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    $this->seed(RolesSeeder::class);
    $admin = User::factory()->create();
    $adminRoleId = DB::table('roles')->where('slug', 'admin')->value('id');

    DB::table('role_user')->insert([
        'user_id' => $admin->id,
        'role_id' => $adminRoleId,
    ]);

    $this->admin = $admin;
});

test('administrators can view the user creation form', function () {
    $this
        ->actingAs($this->admin)
        ->get(route('dashboard.users.create'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('dashboard/users/create'));
});

test('an administrator can create a user', function () {
    Notification::fake();

    $response = $this
        ->actingAs($this->admin)
        ->post(route('dashboard.users.store'), [
            'name' => 'New User',
            'email' => 'new-user@example.com',
            'status' => 'active',
            'password' => 'StrongPassword123!',
            'password_confirmation' => 'StrongPassword123!',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('dashboard.users.index'));

    $user = User::where('email', 'new-user@example.com')->firstOrFail();

    expect($user->name)->toBe('New User')
        ->and($user->status)->toBe('active')
        ->and($user->email_verified_at)->toBeNull()
        ->and(Hash::check('StrongPassword123!', $user->password))->toBeTrue();

    Notification::assertSentTo($user, VerifyEmail::class);
});

test('an administrator can delete a user', function () {
    $user = User::factory()->create();

    $this
        ->actingAs($this->admin)
        ->delete(route('dashboard.users.destroy', $user))
        ->assertRedirect(route('dashboard.users.index'));

    $this->assertDatabaseMissing('users', ['id' => $user->id]);
});

test('an administrator cannot delete their own account', function () {
    $this
        ->actingAs($this->admin)
        ->delete(route('dashboard.users.destroy', $this->admin))
        ->assertRedirect(route('dashboard.users.index'));

    $this->assertDatabaseHas('users', ['id' => $this->admin->id]);
});

test('a user with authored content cannot be deleted', function () {
    $user = User::factory()->create();

    DB::table('posts')->insert([
        'user_id' => $user->id,
        'title' => 'Authored post',
        'slug' => 'authored-post',
        'status' => 'draft',
        'order' => 0,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this
        ->actingAs($this->admin)
        ->delete(route('dashboard.users.destroy', $user))
        ->assertRedirect(route('dashboard.users.index'));

    $this->assertDatabaseHas('users', ['id' => $user->id]);
});

test('administrators can view the user edit form', function () {
    $user = User::factory()->create(['status' => 'active']);

    $response = $this
        ->actingAs($this->admin)
        ->get(route('dashboard.users.edit', $user));

    $response
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('dashboard/users/edit')
            ->where('user.id', $user->id)
            ->where('user.name', $user->name)
            ->where('user.status', 'active'));
});

test('a user can be updated from the dashboard', function () {
    $user = User::factory()->create(['status' => 'inactive']);

    $response = $this
        ->actingAs($this->admin)
        ->put(route('dashboard.users.update', $user), [
            'name' => 'Updated User',
            'email' => 'updated@example.com',
            'status' => 'active',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('dashboard.users.index'));

    expect($user->refresh()->only(['name', 'email', 'status', 'email_verified_at']))
        ->toMatchArray([
            'name' => 'Updated User',
            'email' => 'updated@example.com',
            'status' => 'active',
            'email_verified_at' => null,
        ]);
});

test('dashboard user update rejects an email already in use', function () {
    $user = User::factory()->create();
    $existingUser = User::factory()->create();

    $response = $this
        ->actingAs($this->admin)
        ->from(route('dashboard.users.edit', $user))
        ->put(route('dashboard.users.update', $user), [
            'name' => 'Updated User',
            'email' => $existingUser->email,
            'status' => 'active',
        ]);

    $response
        ->assertSessionHasErrors('email')
        ->assertRedirect(route('dashboard.users.edit', $user));

    expect($user->refresh()->name)->not->toBe('Updated User');
});

test('users without the admin role cannot edit users', function () {
    $user = User::factory()->create();
    $target = User::factory()->create();

    $this
        ->actingAs($user)
        ->get(route('dashboard.users.edit', $target))
        ->assertForbidden();
});
