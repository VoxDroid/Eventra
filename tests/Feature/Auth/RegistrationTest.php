<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\RateLimiter;
use Spatie\Permission\Models\Role;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertAuthenticated;
use function Pest\Laravel\get;
use function Pest\Laravel\post;

uses(RefreshDatabase::class);

beforeEach(function () {
    Role::create(['name' => 'member']);
});

test('GET /register returns 200 for guests', function () {
    $response = get('/register');
    $response->assertStatus(200);
});

test('GET /register redirects to dashboard for authenticated users', function () {
    $user = User::factory()->create();
    $response = actingAs($user)->get('/register');
    $response->assertRedirect('/dashboard');
});

test('POST /register with valid data creates a new user and assigns member role', function () {
    Notification::fake();

    $response = post('/register', [
        'name' => 'Test User',
        'username' => 'testuser',
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    assertAuthenticated();
    $user = User::where('email', 'test@example.com')->first();
    expect($user)->not->toBeNull()
        ->and($user->hasRole('member'))->toBeTrue();

    $response->assertRedirect('/');
    Notification::assertSentTo($user, VerifyEmail::class);
});

test('POST /register with duplicate email returns validation error', function () {
    User::factory()->create(['email' => 'duplicate@example.com']);

    $response = post('/register', [
        'name' => 'Test',
        'username' => 'test',
        'email' => 'duplicate@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $response->assertSessionHasErrors('email');
});

test('POST /register with duplicate username returns validation error', function () {
    User::factory()->create(['username' => 'duplicateuser']);

    $response = post('/register', [
        'name' => 'Test',
        'username' => 'duplicateuser',
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $response->assertSessionHasErrors('username');
});

test('POST /register with password mismatch returns validation error', function () {
    $response = post('/register', [
        'name' => 'Test',
        'username' => 'test',
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'different',
    ]);

    $response->assertSessionHasErrors('password');
});

test('POST /register with short password returns validation error', function () {
    $response = post('/register', [
        'name' => 'Test',
        'username' => 'test',
        'email' => 'test@example.com',
        'password' => 'short',
        'password_confirmation' => 'short',
    ]);

    $response->assertSessionHasErrors('password');
});

test('POST /register is rate limited', function () {
    RateLimiter::clear('registration:'.request()->ip());

    for ($i = 0; $i < 3; $i++) {
        post('/register', [
            'name' => 'Test',
            'username' => 'test'.$i,
            'email' => 'test'.$i.'@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);
    }

    $response = post('/register', [
        'name' => 'Test',
        'username' => 'test-last',
        'email' => 'test-last@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $response->assertStatus(429);
});
