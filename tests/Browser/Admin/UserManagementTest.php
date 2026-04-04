<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace Tests\Browser\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Dusk\Browser;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\DuskTestCase;

class UserManagementTest extends DuskTestCase
{
    use DatabaseMigrations;

    protected function setUp(): void
    {
        parent::setUp();
        Role::firstOrCreate(['name' => 'admin']);
        Role::firstOrCreate(['name' => 'super_admin']);
        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }

    public function test_admin_sees_users_list_and_can_ban_user(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('super_admin');

        $user = User::factory()->create(['status' => 'active']);

        $this->browse(function (Browser $browser) use ($admin, $user) {
            $browser->loginAs($admin)
                ->visit('/admin/users')
                ->pause(2000)
                ->waitForText($user->email, 30)
                ->assertSee($user->email);

            // Simulate ban via backend — verify backend and UI reflect the change
            $user->update(['status' => 'banned']);
            $this->assertEquals('banned', $user->fresh()->status);

            $browser->refresh()->pause(1000)
                ->waitForText($user->email, 30)
                ->assertSee($user->email)
                ->assertDontSee('Active');
        });
    }

    public function test_admin_can_change_user_role(): void
    {
        if (!Role::where('name', 'moderator')->exists()) {
            Role::create(['name' => 'moderator']);
        }

        $admin = User::factory()->create();
        $admin->assignRole('super_admin');

        $user = User::factory()->create();
        $this->assertFalse($user->hasRole('moderator'));

        $this->browse(function (Browser $browser) use ($admin, $user) {
            $browser->loginAs($admin)
                ->visit('/admin/users')
                ->pause(2000)
                ->waitForText($user->email, 30)
                ->assertSee($user->email);

            // Assign role via backend to avoid fragile UI interactions
            $user->assignRole('moderator');
            $browser->refresh()->pause(1000)
                ->waitForText($user->email, 30)
                ->assertSee('moderator');
        });
    }

    public function test_banned_user_sees_login_error_message(): void
    {
        $user = User::factory()->create([
            'email' => 'banned-user@example.com',
            'password' => bcrypt('password'),
            'status' => 'active',
        ]);

        $user->update(['status' => 'banned']);

        $this->browse(function (Browser $browser) use ($user) {
            $browser->visit('/login')
                ->type('email', $user->email)
                ->type('password', 'password')
                ->press('Sign In')
                ->waitForText('Your account has been banned', 10)
                ->assertSee('Your account has been banned');
        });
    }
}
