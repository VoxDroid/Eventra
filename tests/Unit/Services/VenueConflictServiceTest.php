<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

use App\Models\Event;
use App\Models\Venue;
use App\Services\VenueConflictService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;

uses(RefreshDatabase::class);

beforeEach(function () {
    Carbon::setTestNow(Carbon::parse('2026-06-15 10:00:00'));
    $this->service = new VenueConflictService;
    $this->venue = Venue::factory()->create();
});

it('hasConflict() returns false when no events exist at the venue', function () {
    $hasConflict = $this->service->hasConflict(
        $this->venue->id,
        Carbon::now(),
        Carbon::now()->addHours(2),
    );

    expect($hasConflict)->toBeFalse();
});

it('hasConflict() returns true when an approved event fully overlaps the time slot', function () {
    Event::factory()->create([
        'venue_id' => $this->venue->id,
        'start_date' => Carbon::now(),
        'end_date' => Carbon::now()->addHours(2),
        'status' => 'approved',
    ]);

    $hasConflict = $this->service->hasConflict(
        $this->venue->id,
        Carbon::now()->subHour(),
        Carbon::now()->addHours(3),
    );

    expect($hasConflict)->toBeTrue();
});

it('hasConflict() returns true when a pending event partially overlaps (start inside requested window)', function () {
    Event::factory()->create([
        'venue_id' => $this->venue->id,
        'start_date' => Carbon::now()->addHours(1),
        'end_date' => Carbon::now()->addHours(3),
        'status' => 'pending',
    ]);

    $hasConflict = $this->service->hasConflict(
        $this->venue->id,
        Carbon::now(),
        Carbon::now()->addHours(2),
    );

    expect($hasConflict)->toBeTrue();
});

it('hasConflict() returns true when a pending event partially overlaps (end inside requested window)', function () {
    Event::factory()->create([
        'venue_id' => $this->venue->id,
        'start_date' => Carbon::now()->subHours(1),
        'end_date' => Carbon::now()->addHours(1),
        'status' => 'pending',
    ]);

    $hasConflict = $this->service->hasConflict(
        $this->venue->id,
        Carbon::now(),
        Carbon::now()->addHours(2),
    );

    expect($hasConflict)->toBeTrue();
});

it('hasConflict() returns true when an existing event completely contains the requested window', function () {
    Event::factory()->create([
        'venue_id' => $this->venue->id,
        'start_date' => Carbon::now()->subHours(1),
        'end_date' => Carbon::now()->addHours(3),
        'status' => 'approved',
    ]);

    $hasConflict = $this->service->hasConflict(
        $this->venue->id,
        Carbon::now(),
        Carbon::now()->addHours(2),
    );

    expect($hasConflict)->toBeTrue();
});

it('hasConflict() returns false when an existing event ends exactly when the requested one starts (adjacent, no overlap)', function () {
    Event::factory()->create([
        'venue_id' => $this->venue->id,
        'start_date' => Carbon::now()->subHours(2),
        'end_date' => Carbon::now(),
        'status' => 'approved',
    ]);

    $hasConflict = $this->service->hasConflict(
        $this->venue->id,
        Carbon::now(),
        Carbon::now()->addHours(2),
    );

    expect($hasConflict)->toBeFalse();
});

it('hasConflict() returns false when an existing event starts exactly when the requested one ends (adjacent, no overlap)', function () {
    Event::factory()->create([
        'venue_id' => $this->venue->id,
        'start_date' => Carbon::now()->addHours(2),
        'end_date' => Carbon::now()->addHours(4),
        'status' => 'approved',
    ]);

    $hasConflict = $this->service->hasConflict(
        $this->venue->id,
        Carbon::now(),
        Carbon::now()->addHours(2),
    );

    expect($hasConflict)->toBeFalse();
});

it('hasConflict() excludes cancelled and denied events from conflict check', function () {
    Event::factory()->create([
        'venue_id' => $this->venue->id,
        'start_date' => Carbon::now(),
        'end_date' => Carbon::now()->addHours(2),
        'status' => 'cancelled',
    ]);

    Event::factory()->create([
        'venue_id' => $this->venue->id,
        'start_date' => Carbon::now(),
        'end_date' => Carbon::now()->addHours(2),
        'status' => 'denied',
    ]);

    $hasConflict = $this->service->hasConflict(
        $this->venue->id,
        Carbon::now(),
        Carbon::now()->addHours(2),
    );

    expect($hasConflict)->toBeFalse();
});

it('hasConflict() excludes the event identified by $excludeEventId (self-exclusion for edits)', function () {
    $event = Event::factory()->create([
        'venue_id' => $this->venue->id,
        'start_date' => Carbon::now(),
        'end_date' => Carbon::now()->addHours(2),
        'status' => 'approved',
    ]);

    $hasConflict = $this->service->hasConflict(
        $this->venue->id,
        Carbon::now(),
        Carbon::now()->addHours(2),
        $event->id,
    );

    expect($hasConflict)->toBeFalse();
});

it('hasConflict() returns false when the same venue is used for a different non-overlapping time on the same day', function () {
    Event::factory()->create([
        'venue_id' => $this->venue->id,
        'start_date' => Carbon::now()->startOfDay()->addHours(9),
        'end_date' => Carbon::now()->startOfDay()->addHours(11),
        'status' => 'approved',
    ]);

    $hasConflict = $this->service->hasConflict(
        $this->venue->id,
        Carbon::now()->startOfDay()->addHours(13),
        Carbon::now()->startOfDay()->addHours(15),
    );

    expect($hasConflict)->toBeFalse();
});

afterEach(function () {
    Carbon::setTestNow();
});
