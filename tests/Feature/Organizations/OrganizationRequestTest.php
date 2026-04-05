<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

use App\Models\Organization;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;
use function Pest\Laravel\post;

uses(RefreshDatabase::class);

test('guest cannot access organization request routes', function () {
    get(route('organizations.request'))->assertRedirect('/login');
    post(route('organizations.request.store'), [])->assertRedirect('/login');
});

test('unverified users are redirected from organization request form', function () {
    $unverified = User::factory()->unverified()->create();

    actingAs($unverified)
        ->get(route('organizations.request'))
        ->assertRedirect('/verify-email');
});

test('authenticated user can view organization request form', function () {
    $user = User::factory()->create();

    actingAs($user)
        ->get(route('organizations.request'))
        ->assertOk()
        ->assertSee('Request Organization');
});

test('organization request creates pending organization and owner membership', function () {
    $user = User::factory()->create();

    $payload = [
        'name' => 'Computer Science Society',
        'description' => 'We organize technical workshops, hackathons, and learning sessions for students.',
        'website' => 'https://cs-society.test',
        'email' => 'team@cs-society.test',
    ];

    actingAs($user)
        ->post(route('organizations.request.store'), $payload)
        ->assertRedirect(route('organizations.index'))
        ->assertSessionHas('status', 'Organization request submitted. An admin will review it shortly.');

    $organization = Organization::query()->where('name', $payload['name'])->first();

    expect($organization)->not->toBeNull()
        ->and($organization?->status)->toBe('pending')
        ->and($organization?->slug)->toBe('computer-science-society');

    $this->assertDatabaseHas('organization_user', [
        'organization_id' => $organization?->id,
        'user_id' => $user->id,
        'role' => 'owner',
    ]);
});

test('organization request requires unique organization name', function () {
    $user = User::factory()->create();

    Organization::factory()->create(['name' => 'Already Existing Org']);

    actingAs($user)
        ->post(route('organizations.request.store'), [
            'name' => 'Already Existing Org',
            'description' => 'This description is long enough to satisfy validation requirements.',
            'website' => 'https://example.test',
            'email' => 'existing@example.test',
        ])
        ->assertSessionHasErrors(['name']);
});
