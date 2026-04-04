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
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('calendar events endpoint returns json', function () {
    $category = Category::factory()->create();
    $event = Event::factory()->create([
        'status' => 'approved',
        'category_id' => $category->id,
        'start_date' => now()->addDay(),
        'end_date' => now()->addDay()->addHours(2),
    ]);

    $response = $this->getJson('/calendar/events?start='.now()->subDays(5)->toDateString().'&end='.now()->addDays(5)->toDateString());

    $response->assertStatus(200);
    $response->assertJsonStructure([
        '*' => ['id', 'title', 'start', 'end', 'url', 'color', 'allDay', 'extendedProps'],
    ]);
});

test('calendar endpoint requires start and end dates', function () {
    $response = $this->getJson('/calendar/events');

    $response->assertStatus(422);
    $response->assertJsonValidationErrors(['start', 'end']);
});

test('calendar output includes only approved events for guests', function () {
    $start = now()->startOfDay();
    $end = now()->addDays(7)->endOfDay();

    $approvedEvent = Event::factory()->create([
        'status' => 'approved',
        'title' => 'Approved Event',
        'start_date' => now()->addDay(),
        'end_date' => now()->addDay()->addHour(),
    ]);
    $pendingEvent = Event::factory()->create([
        'status' => 'pending',
        'title' => 'Pending Event',
        'start_date' => now()->addDay(),
        'end_date' => now()->addDay()->addHour(),
    ]);

    $response = $this->getJson("/calendar/events?start={$start->toDateString()}&end={$end->toDateString()}");

    $response->assertJsonFragment(['title' => 'Approved Event']);
    $response->assertJsonMissing(['title' => 'Pending Event']);
});

test('calendar output includes pending events for the organizer', function () {
    $organizer = User::factory()->create();
    $start = now()->startOfDay();
    $end = now()->addDays(7)->endOfDay();

    $pendingEvent = Event::factory()->create([
        'user_id' => $organizer->id,
        'status' => 'pending',
        'title' => 'My Pending Event',
        'start_date' => now()->addDay(),
        'end_date' => now()->addDay()->addHour(),
    ]);

    $response = $this->actingAs($organizer)->getJson("/calendar/events?start={$start->toDateString()}&end={$end->toDateString()}");

    $response->assertJsonFragment(['title' => '[PENDING] My Pending Event']);
});

test('calendar event url links correctly to event show page', function () {
    $start = now()->startOfDay();
    $end = now()->addDays(7)->endOfDay();

    $event = Event::factory()->create([
        'status' => 'approved',
        'slug' => 'test-event-slug',
        'start_date' => now()->addDay(),
        'end_date' => now()->addDay()->addHour(),
    ]);

    $response = $this->getJson("/calendar/events?start={$start->toDateString()}&end={$end->toDateString()}");

    $response->assertJsonFragment([
        'url' => route('events.show', 'test-event-slug'),
    ]);
});

test('calendar view page returns 200', function () {
    $response = $this->get('/calendar');

    $response->assertStatus(200);
});

test('calendar events have correct hex color based on category', function () {
    $category = Category::factory()->create(['color_code' => '#FF5733']);
    $event = Event::factory()->create([
        'status' => 'approved',
        'category_id' => $category->id,
        'start_date' => now()->addDay(),
        'end_date' => now()->addDay()->addHour(),
        'approved_at' => now(),
    ]);

    $start = now()->startOfDay();
    $end = now()->addDays(7)->endOfDay();

    $response = $this->getJson("/calendar/events?start={$start->toDateString()}&end={$end->toDateString()}");

    $response->assertJsonFragment([
        'color' => '#FF5733',
    ]);
});

test('calendar includes events that overlap the requested date window', function () {
    $windowStart = now()->addDays(5)->startOfDay();
    $windowEnd = now()->addDays(6)->endOfDay();

    Event::factory()->approved()->create([
        'title' => 'Overlapping Multi-day Event',
        'start_date' => $windowStart->copy()->subDay(),
        'end_date' => $windowEnd->copy()->addDay(),
    ]);

    $response = $this->getJson("/calendar/events?start={$windowStart->toDateString()}&end={$windowEnd->toDateString()}");

    $response->assertJsonFragment(['title' => 'Overlapping Multi-day Event']);
});

test('calendar view uses public event endpoint and guest redirect preview mode', function () {
    $response = $this->get('/calendar');

    $response->assertOk()
        ->assertSee('data-events-url="'.route('calendar.events').'"', false)
        ->assertSee('data-preview-mode="redirect"', false);
});

test('calendar view uses modal preview mode for authenticated users', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get('/calendar');

    $response->assertOk()
        ->assertSee('data-preview-mode="modal"', false)
        ->assertSee('Event Preview Modal', false);
});
