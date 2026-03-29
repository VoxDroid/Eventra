<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

use App\Models\Category;
use App\Models\Event;
use App\Models\User;
use App\Models\Venue;
use Illuminate\Foundation\Testing\RefreshDatabase;

use function Pest\Laravel\actingAs;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->category = Category::factory()->create();
    $this->venue = Venue::factory()->create();
});

test('GET /events/create returns 200 for verified user', function () {
    $response = actingAs($this->user)->get('/events/create');
    $response->assertStatus(200);
});

test('GET /events/create redirects for unverified user', function () {
    $unverifiedUser = User::factory()->unverified()->create();
    $response = actingAs($unverifiedUser)->get('/events/create');
    $response->assertRedirect('/verify-email');
});

test('GET /events/{slug}/manage returns 200 for owner', function () {
    $event = Event::factory()->create(['user_id' => $this->user->id]);
    $response = actingAs($this->user)->get(route('events.manage', $event->slug));
    $response->assertStatus(200);
});

test('GET /events/{slug}/manage returns 404 for non-owner', function () {
    $otherUser = User::factory()->create();
    $event = Event::factory()->create(['user_id' => $this->user->id]);

    // Note: The controller uses firstOrFail with user_id check, so it returns 404
    $response = actingAs($otherUser)->get(route('events.manage', $event->slug));
    $response->assertStatus(404);
});

test('PATCH /events/{slug} updates event', function () {
    $event = Event::factory()->create(['user_id' => $this->user->id]);

    $response = actingAs($this->user)->patch(route('events.update', $event->slug), [
        'title' => 'Updated Title',
        'category_id' => $this->category->id,
        'venue_id' => $this->venue->id,
        'content' => 'Updated content description that is long enough.',
        'start_date' => now()->addDays(2)->toDateTimeString(),
        'end_date' => now()->addDays(2)->addHours(2)->toDateTimeString(),
        'capacity' => 100,
    ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('events', [
        'id' => $event->id,
        'title' => 'Updated Title',
    ]);
});

test('DELETE /events/{slug} cancels event', function () {
    $event = Event::factory()->create(['user_id' => $this->user->id, 'status' => 'approved']);

    $response = actingAs($this->user)->delete(route('events.destroy', $event->slug));

    $response->assertRedirect();
    $this->assertDatabaseHas('events', [
        'id' => $event->id,
        'status' => 'cancelled',
    ]);
});
