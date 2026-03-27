<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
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
        $organizer = Role::firstOrCreate(['name' => 'organizer', 'guard_name' => 'web']);
        $attendee = Role::firstOrCreate(['name' => 'attendee', 'guard_name' => 'web']);

        // Create Super Admin User
        $adminUser = User::firstOrCreate(
            ['email' => 'admin@eventra.local'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ],
        );

        $adminUser->assignRole($superAdmin);

        // Create Test Organizer User
        $organizerUser = User::firstOrCreate(
            ['email' => 'organizer@eventra.local'],
            [
                'name' => 'Test Organizer',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ],
        );

        $organizerUser->assignRole($organizer);

        // Create Test Attendee User
        $attendeeUser = User::firstOrCreate(
            ['email' => 'attendee@eventra.local'],
            [
                'name' => 'Test Attendee',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ],
        );

        $attendeeUser->assignRole($attendee);
    }
}
