<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

use App\Models\Comment;
use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    // Ensure roles exist for testing via Spatie
    Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
    Role::firstOrCreate(['name' => 'member', 'guard_name' => 'web']);
});

it('isBanned() returns true when status is banned', function () {
    $user = User::factory()->make(['status' => 'banned']);
    expect($user->isBanned())->toBeTrue();
});

it('isBanned() returns false when status is active or restricted', function () {
    $userActive = User::factory()->make(['status' => 'active']);
    expect($userActive->isBanned())->toBeFalse();

    $userRestricted = User::factory()->make(['status' => 'restricted']);
    expect($userRestricted->isBanned())->toBeFalse();
});

it('isRestricted() returns true when status is restricted', function () {
    $user = User::factory()->make(['status' => 'restricted']);
    expect($user->isRestricted())->toBeTrue();
});

it('isActive() returns true when status is active', function () {
    $user = User::factory()->make(['status' => 'active']);
    expect($user->isActive())->toBeTrue();
});

it('scopeActive() returns only users with status = active', function () {
    $activeUser = User::factory()->create(['status' => 'active']);
    User::factory()->create(['status' => 'banned']);

    $users = User::active()->get();
    expect($users)->toHaveCount(1)
        ->and($users->first()->id)->toBe($activeUser->id);
});

it('scopeBanned() returns only users with status = banned', function () {
    $bannedUser = User::factory()->create(['status' => 'banned']);
    User::factory()->create(['status' => 'active']);

    $users = User::banned()->get();
    expect($users)->toHaveCount(1)
        ->and($users->first()->id)->toBe($bannedUser->id);
});

it('scopeRestricted() returns only users with status = restricted', function () {
    $restrictedUser = User::factory()->create(['status' => 'restricted']);
    User::factory()->create(['status' => 'active']);

    $users = User::restricted()->get();
    expect($users)->toHaveCount(1)
        ->and($users->first()->id)->toBe($restrictedUser->id);
});

it('soft-deleted user is excluded from default queries', function () {
    $user = User::factory()->create();
    $user->delete();

    expect(User::count())->toBe(0);
});

it('hasMany relationship to Event resolves correctly', function () {
    $user = User::factory()->create();
    Event::factory()->count(2)->create(['user_id' => $user->id]);

    expect($user->events)->toHaveCount(2)
        ->and($user->events->first())->toBeInstanceOf(Event::class);
});

it('hasMany relationship to Comment resolves correctly', function () {
    $user = User::factory()->create();
    Comment::factory()->count(2)->create(['user_id' => $user->id]);

    expect($user->comments)->toHaveCount(2)
        ->and($user->comments->first())->toBeInstanceOf(Comment::class);
});

it('user with admin role has the admin role (Spatie)', function () {
    $user = User::factory()->create();
    $user->assignRole('admin');

    expect($user->hasRole('admin'))->toBeTrue();
});

it('user with member role does NOT have the admin role', function () {
    $user = User::factory()->create();
    $user->assignRole('member');

    expect($user->hasRole('admin'))->toBeFalse()
        ->and($user->hasRole('member'))->toBeTrue();
});
