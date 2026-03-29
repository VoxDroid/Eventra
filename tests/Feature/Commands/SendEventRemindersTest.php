<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

use App\Models\Event;
use App\Models\User;
use App\Notifications\EventReminderNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;

uses(RefreshDatabase::class);

test('send event reminders command sends notifications to attendees', function () {
    Notification::fake();

    $event = Event::factory()->create([
        'status' => 'approved',
        'start_date' => now()->addHours(24),
        'approved_at' => now(),
    ]);

    $user = User::factory()->create();
    $attendee = $event->attendees()->create([
        'user_id' => $user->id,
        'status' => 'registered',
    ]);

    $this->artisan('app:send-event-reminders')
        ->expectsOutput('Finding upcoming events for reminders...')
        ->expectsOutput('Sent 1 reminders.')
        ->assertExitCode(0);

    Notification::assertSentTo($user, EventReminderNotification::class);
    $this->assertNotNull($attendee->fresh()->reminder_sent_at);
});

test('send event reminders command does not send duplicate notifications', function () {
    Notification::fake();

    $event = Event::factory()->create([
        'status' => 'approved',
        'start_date' => now()->addHours(24),
        'approved_at' => now(),
    ]);

    $user = User::factory()->create();
    $event->attendees()->create([
        'user_id' => $user->id,
        'status' => 'registered',
        'reminder_sent_at' => now()->subHour(),
    ]);

    $this->artisan('app:send-event-reminders')
        ->expectsOutput('Finding upcoming events for reminders...')
        ->expectsOutput('Sent 0 reminders.')
        ->assertExitCode(0);

    Notification::assertNothingSent();
});
