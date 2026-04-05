<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

use App\Models\Attendee;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Event;
use App\Models\Organization;
use App\Models\Reaction;
use App\Models\User;
use App\Models\Venue;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('generates a unique slug from the title on creation', function () {
    $event = Event::factory()->create(['title' => 'My Awesome Event']);
    expect($event->slug)->toBe('my-awesome-event');
});

it('appends -2, -3, etc. when a slug already exists', function () {
    $event1 = Event::factory()->create(['title' => 'Annual Meetup']);
    expect($event1->slug)->toBe('annual-meetup');

    $event2 = Event::factory()->create(['title' => 'Annual Meetup']);
    expect($event2->slug)->toBe('annual-meetup-2');

    $event3 = Event::factory()->create(['title' => 'Annual Meetup']);
    expect($event3->slug)->toBe('annual-meetup-3');
});

it('scopeApproved() returns only events with status = approved', function () {
    $approved = Event::factory()->approved()->create();
    $pending = Event::factory()->pending()->create();

    $events = Event::approved()->get();
    expect($events)->toHaveCount(1)
        ->and($events->first()->id)->toBe($approved->id);
});

it('scopePending() returns only events with status = pending', function () {
    Event::factory()->approved()->create();
    $pending = Event::factory()->pending()->create();

    $events = Event::pending()->get();
    expect($events)->toHaveCount(1)
        ->and($events->first()->id)->toBe($pending->id);
});

it('scopeDenied() returns only events with status = denied', function () {
    Event::factory()->approved()->create();
    $denied = Event::factory()->denied()->create();

    $events = Event::denied()->get();
    expect($events)->toHaveCount(1)
        ->and($events->first()->id)->toBe($denied->id);
});

it('scopeFeatured() returns only events with is_featured = true', function () {
    $featured = Event::factory()->featured()->create();
    Event::factory()->create(['is_featured' => false]);

    $events = Event::featured()->get();
    expect($events)->toHaveCount(1)
        ->and($events->first()->id)->toBe($featured->id);
});

it('scopeUpcoming() returns only events with start_date in the future', function () {
    $upcoming = Event::factory()->create(['start_date' => now()->addDays(2)]);
    $past = Event::factory()->create(['start_date' => now()->subDays(2)]);

    $events = Event::upcoming()->get();
    expect($events)->toHaveCount(1)
        ->and($events->first()->id)->toBe($upcoming->id);
});

it('scopeSearch() returns events matching title or content', function () {
    $event1 = Event::factory()->create(['title' => 'Super Secret AI Keyword Meetup', 'content' => 'A cool event']);
    $event2 = Event::factory()->create(['title' => 'Normal Event', 'content' => 'Discussing the AI Keyword in detail']);
    $event3 = Event::factory()->create(['title' => 'Unrelated Event', 'content' => 'Nothing to see here']);

    $events = Event::search('AI Keyword')->get();
    expect($events)->toHaveCount(2)
        ->and($events->pluck('id')->toArray())->toContain($event1->id, $event2->id);
});

it('isFullyBooked() returns true when attendee count equals capacity', function () {
    $event = Event::factory()->create(['capacity' => 2]);
    Attendee::factory()->count(2)->create(['event_id' => $event->id]);

    expect($event->isFullyBooked())->toBeTrue();
});

it('isFullyBooked() returns false when capacity is 0 (unlimited)', function () {
    $event = Event::factory()->create(['capacity' => 0]);
    Attendee::factory()->count(5)->create(['event_id' => $event->id]);

    expect($event->isFullyBooked())->toBeFalse();
});

it('isFullyBooked() returns false when attendee count is below capacity', function () {
    $event = Event::factory()->create(['capacity' => 5]);
    Attendee::factory()->count(2)->create(['event_id' => $event->id]);

    expect($event->isFullyBooked())->toBeFalse();
});

it('getStatusColorAttribute() returns correct color class for each status', function () {
    $pending = Event::factory()->make(['status' => 'pending']);
    expect($pending->status_color)->toBe('warning');

    $approved = Event::factory()->make(['status' => 'approved']);
    expect($approved->status_color)->toBe('success');

    $denied = Event::factory()->make(['status' => 'denied']);
    expect($denied->status_color)->toBe('danger');

    $cancelled = Event::factory()->make(['status' => 'cancelled']);
    expect($cancelled->status_color)->toBe('gray');
});

it('getLikesCountAttribute() returns correct count of like reactions', function () {
    $event = Event::factory()->create();
    Reaction::factory()->count(3)->create([
        'target_type' => Event::class,
        'target_id' => $event->id,
        'type' => 'like',
    ]);
    Reaction::factory()->create([
        'target_type' => Event::class,
        'target_id' => $event->id,
        'type' => 'heart',
    ]);

    expect($event->likes_count)->toBe(3);
});

it('getHeartsCountAttribute() returns correct count of heart reactions', function () {
    $event = Event::factory()->create();
    Reaction::factory()->count(2)->create([
        'target_type' => Event::class,
        'target_id' => $event->id,
        'type' => 'heart',
    ]);
    Reaction::factory()->create([
        'target_type' => Event::class,
        'target_id' => $event->id,
        'type' => 'like',
    ]);

    expect($event->hearts_count)->toBe(2);
});

it('soft-deleted event is excluded from default queries', function () {
    $event = Event::factory()->create();
    $event->delete();

    expect(Event::count())->toBe(0);
});

it('soft-deleted event is included when using withTrashed()', function () {
    $event = Event::factory()->create();
    $event->delete();

    expect(Event::withTrashed()->count())->toBe(1);
});

it('belongsTo relationship to User resolves correctly', function () {
    $user = User::factory()->create();
    $event = Event::factory()->create(['user_id' => $user->id]);

    expect($event->organizer->id)->toBe($user->id)
        ->and($event->organizer)->toBeInstanceOf(User::class);
});

it('belongsTo relationship to Category resolves correctly', function () {
    $category = Category::factory()->create();
    $event = Event::factory()->create(['category_id' => $category->id]);

    expect($event->category->id)->toBe($category->id)
        ->and($event->category)->toBeInstanceOf(Category::class);
});

it('auto-assigns organization_id from organizer membership on create', function () {
    $organization = Organization::factory()->create(['status' => 'active']);
    $user = User::factory()->create();
    $organization->members()->attach($user->id, ['role' => 'owner']);

    $event = Event::factory()->create([
        'user_id' => $user->id,
        'organization_id' => null,
    ]);

    expect($event->organization_id)->toBe($organization->id)
        ->and($event->organization)->toBeInstanceOf(Organization::class);
});

it('belongsTo relationship to Venue resolves correctly', function () {
    $venue = Venue::factory()->create();
    $event = Event::factory()->create(['venue_id' => $venue->id]);

    expect($event->venue->id)->toBe($venue->id)
        ->and($event->venue)->toBeInstanceOf(Venue::class);
});

it('hasMany relationship to Comment resolves correctly', function () {
    $event = Event::factory()->create();
    Comment::factory()->count(2)->create(['event_id' => $event->id]);

    expect($event->comments)->toHaveCount(2)
        ->and($event->comments->first())->toBeInstanceOf(Comment::class);
});

it('morphMany relationship to Reaction resolves correctly', function () {
    $event = Event::factory()->create();
    Reaction::factory()->count(2)->create([
        'target_type' => Event::class,
        'target_id' => $event->id,
    ]);

    expect($event->reactions)->toHaveCount(2)
        ->and($event->reactions->first())->toBeInstanceOf(Reaction::class);
});
