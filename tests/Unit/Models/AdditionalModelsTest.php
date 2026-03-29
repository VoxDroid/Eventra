<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

use App\Models\Attendee;
use App\Models\Event;
use App\Models\Organization;
use App\Models\User;
use App\Models\Venue;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('Organization hasMany and belongsToMany relationships', function () {
    $org = Organization::factory()->create();
    $user = User::factory()->create();
    $org->members()->attach($user->id, ['role' => 'admin']);

    $event = Event::factory()->create(['organization_id' => $org->id]);

    expect($org->members)->toHaveCount(1)
        ->and($org->events)->toHaveCount(1);
});

test('Attendee belongsTo relationships', function () {
    $user = User::factory()->create();
    $event = Event::factory()->create();
    $attendee = Attendee::factory()->create([
        'user_id' => $user->id,
        'event_id' => $event->id,
    ]);

    expect($attendee->user->id)->toBe($user->id)
        ->and($attendee->event->id)->toBe($event->id);
});

test('Venue scopeActive', function () {
    Venue::factory()->create(['status' => 'active']);
    Venue::factory()->create(['status' => 'inactive']);

    expect(Venue::active()->count())->toBe(1);
});
