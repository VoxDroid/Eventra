<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

use App\Helpers\SlugGenerator;
use App\Models\Category;
use App\Models\Event;
use App\Models\Organization;
use App\Models\User;
use App\Models\Venue;
use App\Notifications\EventApprovedNotification;
use App\Notifications\EventDeniedNotification;
use App\Notifications\EventSubmittedNotification;
use App\Services\EventService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->slugGenerator = new SlugGenerator;
    $this->service = new EventService($this->slugGenerator);
    $this->user = User::factory()->create();
    $this->category = Category::factory()->create();
    $this->venue = Venue::factory()->create();
});

it('submit() creates an event with status = pending', function () {
    Notification::fake();

    // Ensure admin role exists for notification test
    Role::create(['name' => 'admin']);
    $admin = User::factory()->create();
    $admin->assignRole('admin');

    $data = [
        'title' => 'Test Event',
        'content' => 'Test Content',
        'category_id' => $this->category->id,
        'venue_id' => $this->venue->id,
        'start_date' => now()->addDays(1),
        'end_date' => now()->addDays(1)->addHours(2),
        'capacity' => 100,
    ];

    $event = $this->service->submit($data, $this->user);

    expect($event)->toBeInstanceOf(Event::class)
        ->and($event->status)->toBe('pending')
        ->and($event->user_id)->toBe($this->user->id)
        ->and($event->slug)->toBe('test-event');

    Notification::assertSentTo($this->user, EventSubmittedNotification::class);
    Notification::assertSentTo($admin, EventSubmittedNotification::class);
});

it('submit() assigns organization_id from organizer membership', function () {
    Notification::fake();

    Role::create(['name' => 'admin']);
    $admin = User::factory()->create();
    $admin->assignRole('admin');

    $organization = Organization::factory()->create(['status' => 'active']);
    $organization->members()->attach($this->user->id, ['role' => 'owner']);

    $data = [
        'title' => 'Org Owned Event',
        'content' => 'Event should be attributed to the organizer organization.',
        'category_id' => $this->category->id,
        'venue_id' => $this->venue->id,
        'start_date' => now()->addDays(1),
        'end_date' => now()->addDays(1)->addHours(2),
        'capacity' => 100,
    ];

    $event = $this->service->submit($data, $this->user);

    expect($event->organization_id)->toBe($organization->id);
});

it('approve() sets status = approved and records admin details', function () {
    Notification::fake();
    $admin = User::factory()->create();
    $event = Event::factory()->create(['status' => 'pending', 'user_id' => $this->user->id]);

    $this->service->approve($event, $admin);

    expect($event->fresh())
        ->status->toBe('approved')
        ->approved_by->toBe($admin->id)
        ->approved_at->not->toBeNull();

    Notification::assertSentTo($this->user, EventApprovedNotification::class);
});

it('deny() sets status = denied and records reason', function () {
    Notification::fake();
    $event = Event::factory()->create(['status' => 'pending', 'user_id' => $this->user->id]);
    $reason = 'Inappropriate content';

    $this->service->deny($event, $reason);

    expect($event->fresh())
        ->status->toBe('denied')
        ->reason->toBe($reason);

    Notification::assertSentTo($this->user, EventDeniedNotification::class);
});

it('cancel() sets status = cancelled', function () {
    $event = Event::factory()->create(['status' => 'approved']);

    $this->service->cancel($event);

    expect($event->fresh()->status)->toBe('cancelled');
});

it('generateSlug() returns a URL-safe unique slug', function () {
    Event::factory()->create(['slug' => 'existing-event']);

    $slug = $this->service->generateSlug('Existing Event');

    expect($slug)->toBe('existing-event-2');
});
