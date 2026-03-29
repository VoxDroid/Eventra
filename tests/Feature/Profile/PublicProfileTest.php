<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('public profile page can be viewed by anyone', function () {
    $user = User::factory()->create();

    $response = $this->get("/users/{$user->username}");

    $response->assertStatus(200);
    $response->assertSee($user->name);
    $response->assertSee($user->username);
});

test('public profile page returns 404 for non-existent user', function () {
    $response = $this->get('/users/nonexistentuser');

    $response->assertStatus(404);
});

test('public profile displays user bio', function () {
    $user = User::factory()->create([
        'bio' => 'This is my test bio.',
    ]);

    $response = $this->get("/users/{$user->username}");

    $response->assertSee('This is my test bio.');
});

test('public profile lists only approved events', function () {
    $user = User::factory()->create();

    $approvedEvent = Event::factory()->create([
        'user_id' => $user->id,
        'status' => 'approved',
        'title' => 'Approved Event Title',
    ]);

    $pendingEvent = Event::factory()->create([
        'user_id' => $user->id,
        'status' => 'pending',
        'title' => 'Pending Event Title',
    ]);

    $deniedEvent = Event::factory()->create([
        'user_id' => $user->id,
        'status' => 'denied',
        'title' => 'Denied Event Title',
    ]);

    $response = $this->get("/users/{$user->username}");

    $response->assertSee('Approved Event Title');
    $response->assertDontSee('Pending Event Title');
    $response->assertDontSee('Denied Event Title');
});

test('public profile does not expose user email to guests', function () {
    $user = User::factory()->create([
        'email' => 'private@example.com',
    ]);

    $response = $this->get("/users/{$user->username}");

    $response->assertDontSee('private@example.com');
});
