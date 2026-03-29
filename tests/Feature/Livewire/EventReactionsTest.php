<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

use App\Livewire\EventReactions;
use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->event = Event::factory()->create(['status' => 'approved']);
});

test('it can toggle a reaction', function () {
    Livewire::actingAs($this->user)
        ->test(EventReactions::class, ['event' => $this->event])
        ->call('toggleReaction', 'like')
        ->assertSee('1'); // Assuming it shows count

    $this->assertDatabaseHas('reactions', [
        'user_id' => $this->user->id,
        'target_id' => $this->event->id,
        'target_type' => 'App\Models\Event',
        'type' => 'like',
    ]);

    Livewire::actingAs($this->user)
        ->test(EventReactions::class, ['event' => $this->event])
        ->call('toggleReaction', 'like')
        ->assertSee('0');

    $this->assertDatabaseMissing('reactions', [
        'user_id' => $this->user->id,
        'target_id' => $this->event->id,
        'type' => 'like',
    ]);
});
