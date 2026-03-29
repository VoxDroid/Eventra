<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

use App\Models\Attendee;
use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('dashboard requires authentication', function () {
    $response = $this->get('/dashboard');

    $response->assertRedirect('/login');
});

test('authenticated user can view dashboard', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get('/dashboard');

    $response->assertStatus(200);
    $response->assertSee('Welcome back, '.$user->name);
});

test('dashboard displays correct stats', function () {
    $user = User::factory()->create();

    // 2 Pending events
    Event::factory()->count(2)->create([
        'user_id' => $user->id,
        'status' => 'pending',
    ]);

    // 3 Approved events
    Event::factory()->count(3)->create([
        'user_id' => $user->id,
        'status' => 'approved',
    ]);

    // 1 Registration
    $event = Event::factory()->create(['status' => 'approved']);
    Attendee::create([
        'user_id' => $user->id,
        'event_id' => $event->id,
        'status' => 'registered',
    ]);

    $response = $this->actingAs($user)->get('/dashboard');

    $response->assertSee('2'); // Pending count
    $response->assertSee('3'); // Approved count
    $response->assertSee('1'); // Registration count
});

test('dashboard lists pending event submissions', function () {
    $user = User::factory()->create();
    $event = Event::factory()->create([
        'user_id' => $user->id,
        'status' => 'pending',
        'title' => 'My Exclusive Pending Event',
    ]);

    $response = $this->actingAs($user)->get('/dashboard');

    $response->assertSee('My Exclusive Pending Event');
    $response->assertSee('Pending');
});

test('dashboard lists upcoming event registrations', function () {
    $user = User::factory()->create();
    $event = Event::factory()->create([
        'status' => 'approved',
        'title' => 'Upcoming Event I Attend',
        'start_date' => now()->addDays(5),
    ]);

    Attendee::create([
        'user_id' => $user->id,
        'event_id' => $event->id,
        'status' => 'registered',
    ]);

    $response = $this->actingAs($user)->get('/dashboard');

    $response->assertSee('Upcoming Event I Attend');
});

test('dashboard has link to create event', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get('/dashboard');

    $response->assertSee(route('events.create'));
});
