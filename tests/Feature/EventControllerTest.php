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

use function Pest\Laravel\get;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->category = Category::factory()->create();
    $this->venue = Venue::factory()->create();
});

test('home page shows featured events', function () {
    $featuredEvent = Event::factory()->create([
        'status' => 'approved',
        'is_featured' => true,
    ]);

    $normalEvent = Event::factory()->create([
        'status' => 'approved',
        'is_featured' => false,
    ]);

    $response = get('/');

    $response->assertStatus(200);
    $response->assertSee($featuredEvent->title);
});

test('events list shows approved events', function () {
    $approvedEvent = Event::factory()->create(['status' => 'approved']);
    $pendingEvent = Event::factory()->create(['status' => 'pending']);

    $response = get('/events');

    $response->assertStatus(200);
    $response->assertSee($approvedEvent->title);
    $response->assertDontSee($pendingEvent->title);
});

test('events list can be searched', function () {
    $match = Event::factory()->create(['title' => 'Specific Keyword Event', 'status' => 'approved']);
    $noMatch = Event::factory()->create(['title' => 'Other Event', 'status' => 'approved']);

    $response = get('/events?q=Keyword');

    $response->assertSee($match->title);
    $response->assertDontSee($noMatch->title);
});

test('events list can be filtered by category', function () {
    $otherCategory = Category::factory()->create();
    $match = Event::factory()->create(['category_id' => $this->category->id, 'status' => 'approved']);
    $noMatch = Event::factory()->create(['category_id' => $otherCategory->id, 'status' => 'approved']);

    $response = get('/events?category='.$this->category->id);

    $response->assertSee($match->title);
    $response->assertDontSee($noMatch->title);
});

test('event details page can be rendered', function () {
    $event = Event::factory()->create(['status' => 'approved']);

    $response = get('/events/'.$event->slug);

    $response->assertStatus(200);
    $response->assertSee($event->title);
});

test('unapproved events return 404 for guests', function () {
    $event = Event::factory()->create(['status' => 'pending']);

    $response = get('/events/'.$event->slug);

    $response->assertStatus(404);
});

test('calendar page can be rendered', function () {
    $response = get('/calendar');

    $response->assertStatus(200);
});

test('calendar events endpoint returns JSON', function () {
    $event = Event::factory()->create([
        'status' => 'approved',
        'start_date' => now()->addDay(),
        'end_date' => now()->addDay()->addHours(2),
    ]);

    $response = get('/calendar/events?start='.now()->startOfMonth()->toDateString().'&end='.now()->endOfMonth()->toDateString());

    $response->assertStatus(200);
    $response->assertJsonFragment(['title' => $event->title]);
});
