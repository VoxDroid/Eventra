<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create basic roles
        $superAdmin = Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);

        // Ensure ManageSettings permission exists
        Permission::firstOrCreate(['name' => 'ManageSettings', 'guard_name' => 'web']);
        $superAdmin->givePermissionTo('ManageSettings');
        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'moderator', 'guard_name' => 'web']);
        $organizer = Role::firstOrCreate(['name' => 'organizer', 'guard_name' => 'web']);
        $member = Role::firstOrCreate(['name' => 'member', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'restricted', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'banned', 'guard_name' => 'web']);

        // Create Super Admin User
        $adminUser = User::firstOrCreate(
            ['email' => 'admin@eventra.local'],
            [
                'name' => 'Super Admin',
                'username' => 'admin',
                'password' => 'password',
                'email_verified_at' => now(),
                'status' => 'active',
            ],
        );

        $adminUser->assignRole($superAdmin);

        // Create Test Organizer User
        $organizerUser = User::firstOrCreate(
            ['email' => 'organizer@eventra.local'],
            [
                'name' => 'Test Organizer',
                'username' => 'organizer',
                'password' => 'password',
                'email_verified_at' => now(),
                'status' => 'active',
            ],
        );

        $organizerUser->assignRole($organizer);

        // Create Test Attendee User
        $attendeeUser = User::firstOrCreate(
            ['email' => 'attendee@eventra.local'],
            [
                'name' => 'Test Attendee',
                'username' => 'attendee',
                'password' => 'password',
                'email_verified_at' => now(),
                'status' => 'active',
            ],
        );

        $attendeeUser->assignRole($member);
    }
}
