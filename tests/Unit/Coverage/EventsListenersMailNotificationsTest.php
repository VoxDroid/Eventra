<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

use App\Events\EventApproved;
use App\Events\EventDenied;
use App\Listeners\NotifyOrganizerOfApproval;
use App\Listeners\NotifyOrganizerOfDenial;
use App\Mail\EventApprovedMail;
use App\Mail\EventDeniedMail;
use App\Mail\EventReminderMail;
use App\Models\Event;
use App\Models\User;
use App\Notifications\EventDeniedNotification;
use App\Notifications\EventReminderNotification;
use App\Notifications\EventStatusChangedNotification;
use Illuminate\Support\Facades\Mail;

it('dispatches and handles EventApproved and EventDenied listeners and mailables', function () {
    Mail::fake();

    $organizer = User::factory()->create();
    $event = Event::factory()->create(['user_id' => $organizer->id]);

    $approved = new EventApproved($event);
    (new NotifyOrganizerOfApproval)->handle($approved);
    Mail::assertSent(EventApprovedMail::class, fn ($m) => $m->hasTo($organizer->email));

    $approvedMail = new EventApprovedMail($event);
    expect($approvedMail->envelope()->subject)->toBe('Your Event Has Been Approved!')
        ->and($approvedMail->content()->markdown)->toBe('emails.events.approved');

    $denied = new EventDenied($event, 'Venue unavailable');
    (new NotifyOrganizerOfDenial)->handle($denied);
    Mail::assertSent(EventDeniedMail::class, fn ($m) => $m->hasTo($organizer->email));

    $deniedMail = new EventDeniedMail($event, 'Venue unavailable');
    expect($deniedMail->envelope()->subject)->toBe('Regarding Your Event Submission')
        ->and($deniedMail->content()->markdown)->toBe('emails.events.denied');

    $reminderMail = new EventReminderMail($event);
    expect($reminderMail->envelope()->subject)->toContain($event->title)
        ->and($reminderMail->content()->markdown)->toBe('emails.events.reminder');
});

it('builds EventDenied, EventReminder, and EventStatusChanged notifications across all branches', function () {
    $user = User::factory()->create();
    $event = Event::factory()->create(['user_id' => $user->id]);

    $denied = new EventDeniedNotification($event, 'Incomplete schedule');
    expect($denied->via($user))->toBe(['mail', 'database'])
        ->and($denied->toMail($user)->subject)->toContain($event->title)
        ->and($denied->toArray($user)['type'])->toBe('danger');

    $reminder = new EventReminderNotification($event);
    expect($reminder->via($user))->toBe(['mail', 'database'])
        ->and($reminder->toMail($user))->toBeInstanceOf(EventReminderMail::class)
        ->and($reminder->toArray($user)['type'])->toBe('info');

    $approvedStatus = new EventStatusChangedNotification($event, 'approved');
    expect($approvedStatus->via($user))->toBe(['mail', 'database'])
        ->and($approvedStatus->toMail($user)->subject)->toContain($event->title)
        ->and($approvedStatus->toArray($user)['type'])->toBe('success');

    $deniedStatus = new EventStatusChangedNotification($event, 'denied', 'Missing permit');
    expect($deniedStatus->toMail($user)->introLines)->toContain('Reason: Missing permit')
        ->and($deniedStatus->toArray($user)['type'])->toBe('danger');

    $pendingStatus = new EventStatusChangedNotification($event, 'pending');
    expect($pendingStatus->toArray($user)['type'])->toBe('warning');
});
