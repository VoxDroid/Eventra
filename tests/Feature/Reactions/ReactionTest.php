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
use Illuminate\Support\Facades\RateLimiter;

use function Pest\Laravel\actingAs;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->event = Event::factory()->create(['status' => 'approved']);
});

test('POST /events/{slug}/reactions toggles a reaction', function () {
    $response = actingAs($this->user)->postJson(route('events.reactions.toggle', $this->event->slug), [
        'type' => 'like',
    ]);

    $response->assertStatus(200);
    $response->assertJson(['status' => 'added', 'count' => 1]);
    $this->assertDatabaseHas('reactions', [
        'target_type' => Event::class,
        'target_id' => $this->event->id,
        'user_id' => $this->user->id,
        'type' => 'like',
    ]);

    // Toggle off
    $response = actingAs($this->user)->postJson(route('events.reactions.toggle', $this->event->slug), [
        'type' => 'like',
    ]);

    $response->assertStatus(200);
    $response->assertJson(['status' => 'removed', 'count' => 0]);
    $this->assertDatabaseMissing('reactions', [
        'target_type' => Event::class,
        'target_id' => $this->event->id,
        'user_id' => $this->user->id,
        'type' => 'like',
    ]);
});

test('POST /events/{slug}/reactions handles different types', function () {
    $response = actingAs($this->user)->postJson(route('events.reactions.toggle', $this->event->slug), [
        'type' => 'heart',
    ]);

    $response->assertStatus(200);
    $response->assertJson(['status' => 'added', 'count' => 1]);
    $this->assertDatabaseHas('reactions', [
        'type' => 'heart',
    ]);
});

test('POST /events/{slug}/reactions rejects unsupported types', function () {
    $response = actingAs($this->user)->postJson(route('events.reactions.toggle', $this->event->slug), [
        'type' => 'invalid-reaction',
    ]);

    $response->assertStatus(422);
    $response->assertJsonValidationErrors(['type']);
});

test('POST /events/{slug}/reactions is rate limited', function () {
    RateLimiter::clear('reactions:'.$this->user->id);

    for ($i = 0; $i < 30; $i++) {
        actingAs($this->user)->postJson(route('events.reactions.toggle', $this->event->slug), [
            'type' => 'like',
        ]);
    }

    $response = actingAs($this->user)->postJson(route('events.reactions.toggle', $this->event->slug), [
        'type' => 'like',
    ]);

    $response->assertStatus(429);
});
