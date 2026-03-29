<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

use App\Livewire\EventRegistration;
use App\Models\Event;
use App\Models\User;
use App\Notifications\EventRegisteredNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;

uses(RefreshDatabase::class);

test('guest cannot register for event and is redirected to login', function () {
    $event = Event::factory()->create(['status' => 'approved']);

    Livewire::test(EventRegistration::class, ['event' => $event])
        ->call('register')
        ->assertRedirect('/login');
});

test('authenticated user can register for an approved event', function () {
    Notification::fake();
    $user = User::factory()->create();
    $event = Event::factory()->create(['status' => 'approved', 'capacity' => 10, 'approved_at' => now()]);

    Livewire::actingAs($user)
        ->test(EventRegistration::class, ['event' => $event])
        ->call('register')
        ->assertHasNoErrors()
        ->assertSet('isRegistered', true);

    $this->assertDatabaseHas('attendees', [
        'event_id' => $event->id,
        'user_id' => $user->id,
        'status' => 'registered',
    ]);

    Notification::assertSentTo($user, EventRegisteredNotification::class);
});

test('user can unregister from an event', function () {
    $user = User::factory()->create();
    $event = Event::factory()->create(['status' => 'approved']);

    // Manually register
    $user->attendance()->create([
        'event_id' => $event->id,
        'status' => 'registered',
    ]);

    Livewire::actingAs($user)
        ->test(EventRegistration::class, ['event' => $event])
        ->assertSet('isRegistered', true)
        ->call('cancel')
        ->assertSet('isRegistered', false);

    $this->assertDatabaseMissing('attendees', [
        'event_id' => $event->id,
        'user_id' => $user->id,
    ]);
});

test('cannot register for an event that is full', function () {
    $user = User::factory()->create();
    $event = Event::factory()->create([
        'status' => 'approved',
        'capacity' => 1,
        'approved_at' => now(),
    ]);

    // Fill the event
    User::factory()->create()->attendance()->create([
        'event_id' => $event->id,
        'status' => 'registered',
    ]);

    Livewire::actingAs($user)
        ->test(EventRegistration::class, ['event' => $event])
        ->call('register')
        ->assertHasErrors(['registration']);

    $this->assertDatabaseMissing('attendees', [
        'event_id' => $event->id,
        'user_id' => $user->id,
    ]);
});

test('cannot register for a non-approved event', function () {
    $user = User::factory()->create();

    $statuses = ['pending', 'denied', 'cancelled'];

    foreach ($statuses as $status) {
        $event = Event::factory()->create(['status' => $status]);

        Livewire::actingAs($user)
            ->test(EventRegistration::class, ['event' => $event])
            ->call('register')
            ->assertForbidden(); // Assuming we implement a check or it fails some validation

        $this->assertDatabaseMissing('attendees', [
            'event_id' => $event->id,
            'user_id' => $user->id,
        ]);
    }
});

test('user cannot register for the same event twice', function () {
    $user = User::factory()->create();
    $event = Event::factory()->create(['status' => 'approved']);

    // First registration
    Livewire::actingAs($user)
        ->test(EventRegistration::class, ['event' => $event])
        ->call('register')
        ->assertHasNoErrors();

    // Second registration attempt
    Livewire::actingAs($user)
        ->test(EventRegistration::class, ['event' => $event])
        ->call('register');

    $this->assertEquals(1, $user->attendance()->where('event_id', $event->id)->count());
});

test('registering for an event with null capacity always succeeds', function () {
    $user = User::factory()->create();
    $event = Event::factory()->create([
        'status' => 'approved',
        'capacity' => 0,
        'approved_at' => now(),
    ]);

    Livewire::actingAs($user)
        ->test(EventRegistration::class, ['event' => $event])
        ->call('register')
        ->assertHasNoErrors()
        ->assertSet('isRegistered', true);
});

test('user cannot register for their own event', function () {
    $user = User::factory()->create();
    $event = Event::factory()->create([
        'user_id' => $user->id,
        'status' => 'approved',
        'approved_at' => now(),
    ]);

    Livewire::actingAs($user)
        ->test(EventRegistration::class, ['event' => $event])
        ->call('register')
        ->assertForbidden();
});

test('registering for a denied event is not allowed', function () {
    $user = User::factory()->create();
    $event = Event::factory()->create(['status' => 'denied']);

    Livewire::actingAs($user)
        ->test(EventRegistration::class, ['event' => $event])
        ->call('register')
        ->assertForbidden();
});
