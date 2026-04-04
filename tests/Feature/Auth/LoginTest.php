<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertAuthenticated;
use function Pest\Laravel\assertGuest;
use function Pest\Laravel\get;
use function Pest\Laravel\post;

uses(RefreshDatabase::class);

test('GET /login returns 200 for guests', function () {
    $response = get('/login');
    $response->assertStatus(200);
});

test('GET /login redirects to dashboard for authenticated users', function () {
    $user = User::factory()->create();
    $response = actingAs($user)->get('/login');
    $response->assertRedirect('/dashboard');
});

test('POST /login with valid credentials authenticates user', function () {
    $user = User::factory()->create([
        'password' => Hash::make('password'),
    ]);

    $response = post('/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);

    assertAuthenticated();
    $response->assertRedirect('/');
});

test('POST /login with remember_me sets cookie', function () {
    $user = User::factory()->create([
        'password' => Hash::make('password'),
    ]);

    $response = post('/login', [
        'email' => $user->email,
        'password' => 'password',
        'remember' => 'on',
    ]);

    assertAuthenticated();
    $response->assertCookie(Auth::guard()->getRecallerName());
});

test('POST /login with invalid password returns error', function () {
    $user = User::factory()->create();

    $response = post('/login', [
        'email' => $user->email,
        'password' => 'wrong-password',
    ]);

    assertGuest();
    $response->assertSessionHasErrors('email');
});

test('POST /login with non-existent email returns error', function () {
    $response = post('/login', [
        'email' => 'nobody@example.com',
        'password' => 'password',
    ]);

    assertGuest();
    $response->assertSessionHasErrors('email');
});

test('POST /login for banned user fails', function () {
    $user = User::factory()->create([
        'status' => 'banned',
        'password' => Hash::make('password'),
    ]);

    $response = post('/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);

    assertGuest();
    $response->assertSessionHasErrors('email');
    $response->assertSessionHas('errors', function ($errors) {
        return str_contains($errors->first('email'), 'banned');
    });
});

test('POST /logout redirects to login', function () {
    $user = User::factory()->create();

    $response = actingAs($user)->post('/logout');

    assertGuest();
    $response->assertRedirect('/login');
});

test('POST /login is rate limited', function () {
    RateLimiter::clear('login:'.request()->ip());
    $user = User::factory()->create();
    $maxAttempts = 15;

    for ($i = 0; $i < $maxAttempts; $i++) {
        post('/login', [
            'email' => $user->email,
            'password' => 'wrong',
        ]);
    }

    $response = post('/login', [
        'email' => $user->email,
        'password' => 'wrong',
    ]);

    $response->assertStatus(429);
});
