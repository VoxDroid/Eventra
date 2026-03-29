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
use Spatie\Permission\Models\Role;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;

uses(RefreshDatabase::class);

beforeEach(function () {
    Role::firstOrCreate(['name' => 'super_admin']);
    Role::firstOrCreate(['name' => 'admin']);
});

test('GET /events/{slug} returns 200 for approved event', function () {
    $event = Event::factory()->create(['status' => 'approved', 'title' => 'Approved Title']);

    $response = get('/events/'.$event->slug);

    $response->assertStatus(200);
    $response->assertSee('Approved Title');
});

test('GET /events/{slug} returns 404 for non-existent slug', function () {
    $response = get('/events/non-existent-event-slug');

    $response->assertStatus(404);
});

test('GET /events/{slug} returns 404 for unapproved event when accessed by guest', function () {
    $event = Event::factory()->create(['status' => 'pending']);

    $response = get('/events/'.$event->slug);

    $response->assertStatus(404);
});

test('GET /events/{slug} returns 200 for unapproved event when accessed by owner', function () {
    $user = User::factory()->create();
    $event = Event::factory()->create(['status' => 'pending', 'user_id' => $user->id, 'title' => 'My Pending Event']);

    $response = actingAs($user)->get('/events/'.$event->slug);

    $response->assertStatus(200);
    $response->assertSee('My Pending Event');
});

test('GET /events/{slug} returns 200 for unapproved event when accessed by admin', function () {
    $admin = User::factory()->create(['status' => 'active']);
    $admin->assignRole('super_admin');
    $event = Event::factory()->create(['status' => 'pending', 'title' => 'Other Pending Event']);

    $response = actingAs($admin)->get('/events/'.$event->slug);

    $response->assertStatus(200);
    $response->assertSee('Other Pending Event');
});

test('detail side bar contains category, venue, and organizer', function () {
    $event = Event::factory()->create(['status' => 'approved']);

    $response = get('/events/'.$event->slug);

    $response->assertSee($event->category->name);
    $response->assertSee($event->venue->name);
    $response->assertSee($event->organizer->name);
});
