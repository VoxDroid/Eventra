<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

use Database\Seeders\RolesAndPermissionsSeeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

it('seeds default accounts and core permissions', function () {
    $this->seed(RolesAndPermissionsSeeder::class);

    expect(Role::where('name', 'super_admin')->exists())->toBeTrue()
        ->and(Role::where('name', 'admin')->exists())->toBeTrue()
        ->and(Role::where('name', 'organizer')->exists())->toBeTrue()
        ->and(Role::where('name', 'member')->exists())->toBeTrue()
        ->and(Role::where('name', 'moderator')->exists())->toBeTrue();

    expect(Permission::where('name', 'AccessDatabaseManager')->exists())->toBeTrue()
        ->and(Permission::where('name', 'ManageSettings')->exists())->toBeTrue()
        ->and(Permission::where('name', 'ExportReports')->exists())->toBeTrue();

    $this->assertDatabaseHas('users', ['email' => 'admin@eventra.local']);
    $this->assertDatabaseHas('users', ['email' => 'organizer@eventra.local']);
    $this->assertDatabaseHas('users', ['email' => 'attendee@eventra.local']);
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
