<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;

use function Pest\Laravel\get;
use function Pest\Laravel\post;

uses(RefreshDatabase::class);

test('forgot password screen can be rendered', function () {
    $response = get('/forgot-password');

    $response->assertStatus(200);
});

test('password reset link can be requested', function () {
    Notification::fake();

    $user = User::factory()->create();

    $response = post('/forgot-password', ['email' => $user->email]);

    $response->assertSessionHas('status', __(Password::RESET_LINK_SENT));
    Notification::assertSentTo($user, ResetPassword::class);
});

test('password reset screen can be rendered', function () {
    $user = User::factory()->create();

    $token = Password::createToken($user);

    $response = get('/reset-password/'.$token.'?email='.$user->email);

    $response->assertStatus(200);
});

test('password can be reset with valid token', function () {
    Event::fake();

    $user = User::factory()->create();

    $token = Password::createToken($user);

    $response = post('/reset-password', [
        'token' => $token,
        'email' => $user->email,
        'password' => 'new-password',
        'password_confirmation' => 'new-password',
    ]);

    $response->assertSessionHas('status', __(Password::PASSWORD_RESET));

    Event::assertDispatched(PasswordReset::class);

    expect(Hash::check('new-password', $user->fresh()->password))->toBeTrue();
});

test('password cannot be reset with invalid token', function () {
    $user = User::factory()->create();

    $response = post('/reset-password', [
        'token' => 'invalid-token',
        'email' => $user->email,
        'password' => 'new-password',
        'password_confirmation' => 'new-password',
    ]);

    $response->assertSessionHasErrors('email');
    expect(Hash::check('new-password', $user->fresh()->password))->toBeFalse();
});
