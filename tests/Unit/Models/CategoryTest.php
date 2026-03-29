<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

use App\Models\Category;
use App\Models\Event;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('hasMany relationship to Event resolves correctly', function () {
    $category = Category::factory()->create();
    Event::factory()->count(2)->create(['category_id' => $category->id]);

    expect($category->events)->toHaveCount(2)
        ->and($category->events->first())->toBeInstanceOf(Event::class);
});

it('slug is unique per category', function () {
    $category1 = Category::factory()->create(['slug' => 'testing-slug']);
    expect($category1->slug)->toBe('testing-slug');

    $this->expectException(QueryException::class);
    Category::factory()->create(['slug' => 'testing-slug']);
});
