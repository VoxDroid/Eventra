<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

use App\Models\Event;
use App\Models\Venue;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('hasMany relationship to Event resolves correctly', function () {
    $venue = Venue::factory()->create();
    Event::factory()->count(2)->create(['venue_id' => $venue->id]);

    expect($venue->events)->toHaveCount(2)
        ->and($venue->events->first())->toBeInstanceOf(Event::class);
});

it('status is active when active and inactive when inactive', function () {
    $venueTrue = Venue::factory()->create(['status' => 'active']);
    expect($venueTrue->status)->toBe('active');

    $venueFalse = Venue::factory()->create(['status' => 'inactive']);
    expect($venueFalse->status)->toBe('inactive');
});
