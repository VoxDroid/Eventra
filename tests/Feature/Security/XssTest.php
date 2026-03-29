<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->event = Event::factory()->create(['status' => 'approved']);
});

test('XSS payload in event title is escaped when rendered', function () {
    $xssTitle = '<script>alert("XSS")</script>Secure Event';
    $event = Event::factory()->create(['title' => $xssTitle, 'status' => 'approved']);

    $response = get(route('events.show', $event->slug));

    $response->assertStatus(200);
    // Assert that the raw script tag is NOT present as an unescaped element
    // but rather as escaped entities or simply not executing.
    // assertDontSee(..., false) checks for unescaped content.
    $response->assertDontSee('<script>alert("XSS")</script>', false);
    $response->assertSee(e($xssTitle), false);
});

test('XSS payload in comment content is escaped when rendered', function () {
    $xssContent = '<img src=x onerror=alert("XSS")> Nice event!';

    actingAs($this->user)->post(route('events.comments.store', $this->event->slug), [
        'content' => $xssContent,
    ]);

    $response = get(route('events.show', $this->event->slug));

    $response->assertStatus(200);
    $response->assertDontSee($xssContent, false);
    $response->assertSee(e($xssContent), false);
});

test('XSS payload in user bio is escaped on profile page', function () {
    $xssBio = '<svg/onload=alert(1)> Developer Bio';
    $userWithXss = User::factory()->create(['bio' => $xssBio]);

    $response = get(route('profile.show', $userWithXss->username));

    $response->assertStatus(200);
    $response->assertDontSee($xssBio, false);
    $response->assertSee(e($xssBio), false);
});
