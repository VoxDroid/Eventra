<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

use App\Livewire\EventComments;
use App\Livewire\EventSubmissionWizard;
use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Livewire;

uses(RefreshDatabase::class);

test('commenting is rate limited to 10 per minute', function () {
    $user = User::factory()->create();
    $event = Event::factory()->create(['status' => 'approved']);

    // Hit the limit
    for ($i = 0; $i < 10; $i++) {
        RateLimiter::hit('comments:'.$user->id);
    }

    Livewire::actingAs($user)
        ->test(EventComments::class, ['event' => $event])
        ->set('content', 'This should fail')
        ->call('postComment')
        ->assertHasErrors(['content']);
});

test('event submission is rate limited to 20 per hour', function () {
    $user = User::factory()->create();

    // Hit the limit
    for ($i = 0; $i < 20; $i++) {
        RateLimiter::hit('submissions:'.$user->id, 3600);
    }

    Livewire::actingAs($user)
        ->test(EventSubmissionWizard::class)
        ->call('submit')
        ->assertHasErrors(['title']);
});
