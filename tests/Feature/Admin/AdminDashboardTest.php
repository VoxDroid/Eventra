<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

use function Pest\Laravel\actingAs;

uses(RefreshDatabase::class);

beforeEach(function () {
    $role = Role::firstOrCreate(['name' => 'super_admin']);

    // Create specific permissions if intercept_gate doesn't work as expected in tests
    Permission::firstOrCreate(['name' => 'view_any_event']);
    Permission::firstOrCreate(['name' => 'view_any_user']);
    $role->givePermissionTo(['view_any_event', 'view_any_user']);

    $this->admin = User::factory()->create();
    $this->admin->assignRole('super_admin');

    $this->user = User::factory()->create();
});

test('GET /admin returns 200 for admin user', function () {
    $response = actingAs($this->admin)->get('/admin');
    $response->assertStatus(200);
});

test('GET /admin returns 403 for member', function () {
    $response = actingAs($this->user)->get('/admin');
    // Filament returns 403 for unauthorized users by default
    $response->assertStatus(403);
});

test('Admin can access event management in Filament', function () {
    $response = actingAs($this->admin)->get('/admin/events');
    $response->assertStatus(200);
});

test('Admin can access user management in Filament', function () {
    $response = actingAs($this->admin)->get('/admin/users');
    $response->assertStatus(200);
});
