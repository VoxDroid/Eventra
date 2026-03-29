<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

use App\Livewire\EventSearch;
use App\Models\Category;
use App\Models\Event;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

test('it can search events by title', function () {
    Event::factory()->create(['title' => 'Laravel Meetup', 'status' => 'approved']);
    Event::factory()->create(['title' => 'React Workshop', 'status' => 'approved']);

    Livewire::test(EventSearch::class)
        ->set('search', 'Laravel')
        ->assertSee('Laravel Meetup')
        ->assertDontSee('React Workshop');
});

test('it can filter events by category', function () {
    $category1 = Category::factory()->create();
    $category2 = Category::factory()->create();

    Event::factory()->create(['category_id' => $category1->id, 'title' => 'Cat 1 Event', 'status' => 'approved']);
    Event::factory()->create(['category_id' => $category2->id, 'title' => 'Cat 2 Event', 'status' => 'approved']);

    Livewire::test(EventSearch::class)
        ->set('categoryId', $category1->id)
        ->assertSee('Cat 1 Event')
        ->assertDontSee('Cat 2 Event');
});

test('it only shows approved events', function () {
    Event::factory()->create(['title' => 'Approved Event', 'status' => 'approved']);
    Event::factory()->create(['title' => 'Pending Event', 'status' => 'pending']);

    Livewire::test(EventSearch::class)
        ->assertSee('Approved Event')
        ->assertDontSee('Pending Event');
});
