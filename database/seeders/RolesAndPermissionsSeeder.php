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
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        // Create basic roles
        $superAdmin = Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);
        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $moderator = Role::firstOrCreate(['name' => 'moderator', 'guard_name' => 'web']);
        $organizer = Role::firstOrCreate(['name' => 'organizer', 'guard_name' => 'web']);
        $member = Role::firstOrCreate(['name' => 'member', 'guard_name' => 'web']);

        if ((bool) config('filament-shield.panel_user.enabled', false)) {
            Role::firstOrCreate([
                'name' => (string) config('filament-shield.panel_user.name', 'panel_user'),
                'guard_name' => 'web',
            ]);
        }

        Role::firstOrCreate(['name' => 'restricted', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'banned', 'guard_name' => 'web']);

        $customPermissions = [
            'ApproveEvent',
            'DenyEvent',
            'BanUser',
            'RestrictUser',
            'ModerateComment',
            'AccessDatabaseManager',
            'ManageOrganizationMembers',
            'ExportReports',
            'ManageSettings',
        ];

        foreach ($customPermissions as $permissionName) {
            Permission::firstOrCreate(['name' => $permissionName, 'guard_name' => 'web']);
        }

        // Keep role defaults predictable after reset.
        $admin->syncPermissions([
            'ApproveEvent',
            'DenyEvent',
            'ModerateComment',
            'AccessDatabaseManager',
            'ManageOrganizationMembers',
            'ExportReports',
            'ManageSettings',
        ]);

        $moderator->syncPermissions([
            'ModerateComment',
            'ApproveEvent',
            'DenyEvent',
        ]);

        $organizer->syncPermissions([]);
        $member->syncPermissions([]);

        // Super admin should always start with every available permission selected.
        $superAdmin->syncPermissions(Permission::query()->pluck('name')->all());

        // Keep baseline login accounts deterministic on every run.
        $adminUser = User::updateOrCreate(
            ['email' => 'admin@eventra.local'],
            [
                'name' => 'Super Admin',
                'username' => 'admin',
                'password' => 'password',
                'email_verified_at' => now(),
                'status' => 'active',
            ],
        );

        $adminUser->syncRoles([$superAdmin]);

        $organizerUser = User::updateOrCreate(
            ['email' => 'organizer@eventra.local'],
            [
                'name' => 'Test Organizer',
                'username' => 'organizer',
                'password' => 'password',
                'email_verified_at' => now(),
                'status' => 'active',
            ],
        );

        $organizerUser->syncRoles([$organizer]);

        $attendeeUser = User::updateOrCreate(
            ['email' => 'attendee@eventra.local'],
            [
                'name' => 'Test Attendee',
                'username' => 'attendee',
                'password' => 'password',
                'email_verified_at' => now(),
                'status' => 'active',
            ],
        );

        $attendeeUser->syncRoles([$member]);

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
