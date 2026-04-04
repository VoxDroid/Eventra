<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

use App\Models\Category;
use App\Models\Event;

it('shows clear empty states when homepage sections have no data', function () {
    $response = $this->get('/');

    $response->assertOk()
        ->assertSee('No featured events yet')
        ->assertSee('No categories available yet')
        ->assertSee('No upcoming events scheduled');
});

it('shows populated sections when homepage has data', function () {
    $category = Category::factory()->create(['name' => 'Showcase Category']);

    Event::factory()->approved()->featured()->create([
        'title' => 'Featured Event Alpha',
        'category_id' => $category->id,
        'start_date' => now()->addDays(4),
        'end_date' => now()->addDays(4)->addHours(2),
    ]);

    Event::factory()->approved()->create([
        'title' => 'Upcoming Event Bravo',
        'is_featured' => false,
        'category_id' => $category->id,
        'start_date' => now()->addDays(6),
        'end_date' => now()->addDays(6)->addHours(2),
    ]);

    $response = $this->get('/');

    $response->assertOk()
        ->assertSee('Featured Event Alpha')
        ->assertSee('Upcoming Event Bravo')
        ->assertDontSee('No featured events yet')
        ->assertDontSee('No categories available yet')
        ->assertDontSee('No upcoming events scheduled');
});
