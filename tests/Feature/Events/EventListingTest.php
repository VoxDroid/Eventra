<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

use App\Models\Category;
use App\Models\Event;
use Illuminate\Foundation\Testing\RefreshDatabase;

use function Pest\Laravel\get;

uses(RefreshDatabase::class);

test('GET /events returns 200 for guests', function () {
    $response = get('/events');
    $response->assertStatus(200);
});

test('GET /events returns only approved events', function () {
    $approvedEvent = Event::factory()->create(['status' => 'approved', 'title' => 'Approved Event']);
    $pendingEvent = Event::factory()->create(['status' => 'pending', 'title' => 'Pending Event']);
    $deniedEvent = Event::factory()->create(['status' => 'denied', 'title' => 'Denied Event']);

    $response = get('/events');

    $response->assertSee('Approved Event');
    $response->assertDontSee('Pending Event');
    $response->assertDontSee('Denied Event');
});

test('GET /events?category={id} filters results', function () {
    $category1 = Category::factory()->create();
    $category2 = Category::factory()->create();

    $event1 = Event::factory()->create(['category_id' => $category1->id, 'status' => 'approved', 'title' => 'Match']);
    $event2 = Event::factory()->create(['category_id' => $category2->id, 'status' => 'approved', 'title' => 'No Match']);

    $response = get('/events?category='.$category1->id);

    $response->assertSee('Match');
    $response->assertDontSee('No Match');
});

test('GET /events?q=keyword searches title and description', function () {
    $matchTitle = Event::factory()->create(['title' => 'UniqueTitle', 'status' => 'approved']);
    $matchDesc = Event::factory()->create(['content' => 'UniqueDescription', 'status' => 'approved']);
    $noMatch = Event::factory()->create(['title' => 'Other', 'content' => 'Other', 'status' => 'approved']);

    $response = get('/events?q=UniqueTitle');
    $response->assertSee('UniqueTitle');
    $response->assertDontSee('Other');

    $response = get('/events?q=UniqueDescription');
    $response->assertSee('UniqueDescription');
    $response->assertDontSee('Other');
});

test('featured events appear in listing', function () {
    $featured = Event::factory()->create(['is_featured' => true, 'status' => 'approved', 'title' => 'Featured Star']);

    $response = get('/events');

    $response->assertSee('Featured Star');
});

test('empty result set returns 200 with empty state', function () {
    $response = get('/events?q=nonexistent');

    $response->assertStatus(200);
    $response->assertSee('No events found');
});
