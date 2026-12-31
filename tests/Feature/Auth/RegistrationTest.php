<?php

use App\Actions\Fortify\CreateNewUser;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Schema;
use Laravel\Fortify\Features;

beforeEach(function () {
    $this->skipUnlessFortifyHas(Features::registration());
});

test('registration screen can be rendered', function () {
    $response = $this->get(route('register'));

    $response->assertOk();
});

test('new users can register', function () {
    $response = $this->post(route('register.store'), [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('dashboard', absolute: false));
});

test('new users default to inactive status', function () {
    expect(Schema::hasColumn('users', 'status'))->toBeTrue();

    $user = User::factory()->create();

    expect($user->refresh()->status)->toBe('inactive');
});

test('new users are automatically verified in the local environment', function () {
    $this->app['env'] = 'local';
    Notification::fake();

    $user = app(CreateNewUser::class)->create([
        'name' => 'Local User',
        'email' => 'local@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    event(new Registered($user));

    expect($user->refresh()->hasVerifiedEmail())->toBeTrue();
    Notification::assertNotSentTo($user, VerifyEmail::class);
});
