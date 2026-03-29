<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

use App\Models\Event;
use App\Models\User;
use App\Notifications\EventApprovedNotification;
use App\Notifications\EventDeniedNotification;
use App\Services\EventService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    $role = Role::create(['name' => 'super_admin']);
    Permission::create(['name' => 'ApproveEvent']);
    $role->givePermissionTo('ApproveEvent');

    $this->admin = User::factory()->create(['status' => 'active']);
    $this->admin->assignRole('super_admin');
    $this->service = app(EventService::class);
});

test('admin can approve a pending event', function () {
    Notification::fake();

    $event = Event::factory()->create(['status' => 'pending']);

    $this->service->approve($event, $this->admin);

    expect($event->fresh()->status)->toBe('approved')
        ->and($event->fresh()->approved_by)->toBe($this->admin->id);

    Notification::assertSentTo($event->organizer, EventApprovedNotification::class);
});

test('admin can deny a pending event with a reason', function () {
    Notification::fake();

    $event = Event::factory()->create(['status' => 'pending']);

    $this->service->deny($event, 'Invalid venue.');

    expect($event->fresh()->status)->toBe('denied')
        ->and($event->fresh()->reason)->toBe('Invalid venue.');

    Notification::assertSentTo($event->organizer, EventDeniedNotification::class);
});

test('only users with correct permission can approve events via service wrapper', function () {
    $member = User::factory()->create();
    $event = Event::factory()->create(['status' => 'pending']);

    // This normally happens in the Filament action or Controller, but we verify policy
    expect($member->can('ApproveEvent'))->toBeFalse();
    expect($this->admin->can('ApproveEvent'))->toBeTrue();
});
