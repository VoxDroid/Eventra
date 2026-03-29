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
use function Pest\Laravel\get;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->category = Category::factory()->create();
    $this->venue = Venue::factory()->create();
});

test('GET /events/create requires authenticated, verified user', function () {
    $unverified = User::factory()->unverified()->create();

    get('/events/create')->assertRedirect('/login');
    actingAs($unverified)->get('/events/create')->assertRedirect('/verify-email');
    actingAs($this->user)->get('/events/create')->assertStatus(200);
});

test('restricted user cannot access event submission', function () {
    $restricted = User::factory()->create(['status' => 'restricted']);

    actingAs($restricted)->get('/events/create')->assertStatus(403);
});

test('GET /events/{slug}/manage returns 200 for owner', function () {
    $event = Event::factory()->create(['user_id' => $this->user->id]);

    actingAs($this->user)->get(route('events.manage', $event->slug))->assertStatus(200);
});

test('PATCH /events/{slug} updates own event', function () {
    $event = Event::factory()->create(['user_id' => $this->user->id]);

    actingAs($this->user)->patch(route('events.update', $event->slug), [
        'title' => 'UPDATED TITLE',
        'category_id' => $this->category->id,
        'venue_id' => $this->venue->id,
        'content' => 'Updated content description that is long enough.',
        'start_date' => now()->addDays(3)->format('Y-m-d H:i:s'),
        'end_date' => now()->addDays(3)->addHours(2)->format('Y-m-d H:i:s'),
    ])->assertRedirect();

    expect($event->fresh()->title)->toBe('UPDATED TITLE');
});

test('DELETE /events/{slug} cancels own event', function () {
    $event = Event::factory()->create(['user_id' => $this->user->id, 'status' => 'approved']);

    actingAs($this->user)->delete(route('events.destroy', $event->slug))->assertRedirect();

    expect($event->fresh()->status)->toBe('cancelled');
});

test('cannot manage event that user does not own', function () {
    $other = User::factory()->create();
    $event = Event::factory()->create(['user_id' => $other->id]);

    actingAs($this->user)->get(route('events.manage', $event->slug))->assertStatus(404);
});
