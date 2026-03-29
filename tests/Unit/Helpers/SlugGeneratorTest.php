<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

use App\Helpers\SlugGenerator;
use App\Models\Category;
use App\Models\Event;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->generator = new SlugGenerator;
});

it('generates a basic slug', function () {
    $slug = $this->generator->generate('Hello World', Event::class);
    expect($slug)->toBe('hello-world');
});

it('strips special characters', function () {
    $slug = $this->generator->generate('Event! @ #2025', Event::class);
    expect($slug)->toBe('event-at-2025');
});

it('handles Unicode characters', function () {
    $slug = $this->generator->generate('Fiësta Événement', Event::class);
    expect($slug)->toBe('fiesta-evenement');
});

it('generates a unique slug when one exists', function () {
    Event::factory()->create(['slug' => 'test-event']);

    $slug = $this->generator->generate('Test Event', Event::class);
    expect($slug)->toBe('test-event-2');
});

it('generates a unique slug when multiple exist', function () {
    Event::factory()->create(['slug' => 'test-event']);
    Event::factory()->create(['slug' => 'test-event-2']);

    $slug = $this->generator->generate('Test Event', Event::class);
    expect($slug)->toBe('test-event-3');
});

it('works for different models', function () {
    Category::factory()->create(['slug' => 'test-category']);

    $slug = $this->generator->generate('Test Category', Category::class);
    expect($slug)->toBe('test-category-2');
});

it('handles empty titles gracefully', function () {
    $slug = $this->generator->generate('', Event::class);
    expect($slug)->toBe('unnamed');
});

it('truncates very long titles', function () {
    $longTitle = str_repeat('a', 300);
    $slug = $this->generator->generate($longTitle, Event::class);

    expect(strlen($slug))->toBeLessThanOrEqual(255);
});
