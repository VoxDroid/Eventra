<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

it('seeds default accounts and core permissions', function () {
    $this->seed(RolesAndPermissionsSeeder::class);

    expect(Role::where('name', 'super_admin')->exists())->toBeTrue()
        ->and(Role::where('name', 'admin')->exists())->toBeTrue()
        ->and(Role::where('name', 'organizer')->exists())->toBeTrue()
        ->and(Role::where('name', 'member')->exists())->toBeTrue()
        ->and(Role::where('name', 'moderator')->exists())->toBeTrue();

    if ((bool) config('filament-shield.panel_user.enabled', false)) {
        expect(Role::where('name', config('filament-shield.panel_user.name', 'panel_user'))->exists())->toBeTrue();
    }

    expect(Permission::where('name', 'AccessDatabaseManager')->exists())->toBeTrue()
        ->and(Permission::where('name', 'ManageOrganizationMembers')->exists())->toBeTrue()
        ->and(Permission::where('name', 'ManageSettings')->exists())->toBeTrue()
        ->and(Permission::where('name', 'ExportReports')->exists())->toBeTrue();

    $this->assertDatabaseHas('users', ['email' => 'admin@eventra.local']);
    $this->assertDatabaseHas('users', ['email' => 'organizer@eventra.local']);
    $this->assertDatabaseHas('users', ['email' => 'attendee@eventra.local']);

    $adminUser = User::query()->where('email', 'admin@eventra.local')->first();
    $organizerUser = User::query()->where('email', 'organizer@eventra.local')->first();
    $attendeeUser = User::query()->where('email', 'attendee@eventra.local')->first();

    expect($adminUser)->not->toBeNull();
    expect($organizerUser)->not->toBeNull();
    expect($attendeeUser)->not->toBeNull();

    expect(Hash::check('password', $adminUser->password))->toBeTrue();
    expect(Hash::check('password', $organizerUser->password))->toBeTrue();
    expect(Hash::check('password', $attendeeUser->password))->toBeTrue();

    expect($adminUser->hasRole('super_admin'))->toBeTrue();
    expect($organizerUser->hasRole('organizer'))->toBeTrue();
    expect($attendeeUser->hasRole('member'))->toBeTrue();

    expect($adminUser->status)->toBe('active');
    expect($organizerUser->status)->toBe('active');
    expect($attendeeUser->status)->toBe('active');
});

it('assigns all existing permissions to super admin by default', function () {
    $this->seed(RolesAndPermissionsSeeder::class);

    Permission::firstOrCreate(['name' => 'CustomAuditPermission', 'guard_name' => 'web']);

    $this->seed(RolesAndPermissionsSeeder::class);

    $superAdmin = Role::where('name', 'super_admin')->first();

    expect($superAdmin)->not->toBeNull();
    /** @var Role $superAdmin */
    expect($superAdmin->hasPermissionTo('CustomAuditPermission'))->toBeTrue();
});

it('assigns organization member management permission to admin role', function () {
    $this->seed(RolesAndPermissionsSeeder::class);

    $adminRole = Role::where('name', 'admin')->first();

    expect($adminRole)->not->toBeNull();
    /** @var Role $adminRole */
    expect($adminRole->hasPermissionTo('ManageOrganizationMembers'))->toBeTrue();
});
