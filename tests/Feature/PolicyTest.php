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
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->otherUser = User::factory()->create();
    $this->event = Event::factory()->create(['user_id' => $this->user->id]);
    $this->comment = Comment::factory()->create(['user_id' => $this->user->id, 'event_id' => $this->event->id]);
});

test('User can update their own event', function () {
    expect($this->user->can('update', $this->event))->toBeTrue();
});

test('User cannot update other user event', function () {
    expect($this->otherUser->can('update', $this->event))->toBeFalse();
});

test('User can update their own comment', function () {
    expect($this->user->can('update', $this->comment))->toBeTrue();
});

test('User cannot update other user comment', function () {
    expect($this->otherUser->can('update', $this->comment))->toBeFalse();
});

test('Admin can update any event', function () {
    $admin = User::factory()->create();
    $role = Role::firstOrCreate(['name' => 'super_admin']);
    Permission::firstOrCreate(['name' => 'update_event']);
    $role->givePermissionTo('update_event');
    $admin->assignRole('super_admin');

    expect($admin->can('update', $this->event))->toBeTrue();
});
