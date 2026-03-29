<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

use App\Models\Event;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('cleanup expired events command soft-deletes events older than 30 days', function () {
    $oldEvent = Event::factory()->create([
        'end_date' => now()->subDays(31),
        'status' => 'approved',
        'approved_at' => now()->subDays(31),
    ]);

    $newEvent = Event::factory()->create([
        'end_date' => now()->subDays(29),
        'status' => 'approved',
        'approved_at' => now()->subDays(29),
    ]);

    $this->artisan('app:cleanup-expired-events')
        ->expectsOutput('Starting cleanup of expired events...')
        ->expectsOutput('Cleaned up 1 events.')
        ->assertExitCode(0);

    $this->assertSoftDeleted('events', ['id' => $oldEvent->id]);
    $this->assertDatabaseHas('events', ['id' => $newEvent->id, 'deleted_at' => null]);
});
