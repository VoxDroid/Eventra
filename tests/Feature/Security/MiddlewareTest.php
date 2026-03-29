<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('auth middleware protects private routes', function () {
    $this->get('/dashboard')->assertRedirect('/login');
    $this->get('/profile/edit')->assertRedirect('/login');
    $this->get('/events/create')->assertRedirect('/login');
});

test('not.banned middleware redirects banned users', function () {
    $user = User::factory()->create(['status' => 'banned']);

    $this->actingAs($user)->get('/dashboard')->assertRedirect('/login');
});

test('not.restricted middleware blocks restricted users from event creation', function () {
    $user = User::factory()->create(['status' => 'restricted']);

    // Check if the route uses the middleware or the wizard mount logic
    // The wizard mount logic aborts with 403
    $this->actingAs($user)->get('/events/create')->assertStatus(403);
});

test('admin panel is restricted to authorized users', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->get('/admin')->assertStatus(403);
});
