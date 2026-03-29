<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

use App\Models\User;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\URL;

use function Pest\Laravel\actingAs;

uses(RefreshDatabase::class);

test('GET /verify-email returns 200 for unverified user', function () {
    $user = User::factory()->unverified()->create();

    $response = actingAs($user)->get('/verify-email');

    $response->assertStatus(200);
});

test('verified users are redirected from /verify-email', function () {
    $user = User::factory()->create();

    $response = actingAs($user)->get('/verify-email');

    $response->assertRedirect('/');
});

test('email can be verified', function () {
    $user = User::factory()->unverified()->create();

    Event::fake();

    $verificationUrl = URL::temporarySignedRoute(
        'verification.verify',
        now()->addMinutes(60),
        ['id' => $user->id, 'hash' => sha1($user->email)],
    );

    $response = actingAs($user)->get($verificationUrl);

    Event::assertDispatched(Verified::class);
    expect($user->fresh()->hasVerifiedEmail())->toBeTrue();
    $response->assertRedirect('/?verified=1');
});

test('email verification link with invalid hash is rejected', function () {
    $user = User::factory()->unverified()->create();

    $verificationUrl = URL::temporarySignedRoute(
        'verification.verify',
        now()->addMinutes(60),
        ['id' => $user->id, 'hash' => sha1('wrong-email')],
    );

    $response = actingAs($user)->get($verificationUrl);

    $response->assertStatus(403);
    expect($user->fresh()->hasVerifiedEmail())->toBeFalse();
});

test('POST /email/verification-notification resends verification email', function () {
    $user = User::factory()->unverified()->create();

    $response = actingAs($user)->post('/email/verification-notification');

    $response->assertSessionHas('status', 'verification-link-sent');
});

test('resend verification is rate limited', function () {
    $user = User::factory()->unverified()->create();
    // Inline throtles don't easily clear by name in Pest like this without knowing the key.
    // We'll just hit it until it fails 429.

    for ($i = 0; $i < 6; $i++) {
        actingAs($user)->post('/email/verification-notification');
    }

    $response = actingAs($user)->post('/email/verification-notification');

    $response->assertStatus(429);
});

test('unverified user cannot access protected routes', function () {
    $user = User::factory()->unverified()->create();

    $response = actingAs($user)->get('/profile/edit');

    $response->assertRedirect('/verify-email');
});
