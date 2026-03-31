<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace Tests\Browser\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Dusk\Browser;
use Spatie\Permission\Models\Role;
use Tests\DuskTestCase;

class RegistrationTest extends DuskTestCase
{
    use DatabaseMigrations;

    protected function setUp(): void
    {
        parent::setUp();
        Role::create(['name' => 'member', 'guard_name' => 'web']);
    }

    /**
     * Test successful registration.
     */
    public function test_user_can_register_successfully(): void
    {

        $this->browse(function (Browser $browser) {
            $browser->driver->manage()->deleteAllCookies();
            $browser->visit('/register')
                ->waitUntilMissing('#splash-overlay')
                ->pause(1500) // Wait for GSAP entrance animation
                ->type('name', 'New Browser User')
                ->type('username', 'browseruser')
                ->type('email', 'browseruser@eventra.local')
                ->type('password', 'password123')
                ->type('password_confirmation', 'password123')
                ->press('Create Account')
                ->waitForLocation('/')
                ->assertSee('New Browser User');
        });
    }

    /**
     * Test registration failure with duplicate data.
     */
    public function test_user_cannot_register_with_duplicate_email(): void
    {
        $existingUser = User::factory()->create(['email' => 'duplicate@eventra.local']);

        $this->browse(function (Browser $browser) use ($existingUser) {
            $browser->driver->manage()->deleteAllCookies();
            $browser->visit('/register')
                ->waitUntilMissing('#splash-overlay')
                ->pause(1500) // Wait for GSAP entrance animation
                ->type('name', 'Duplicate User')
                ->type('username', 'duplicateuser')
                ->type('email', $existingUser->email)
                ->type('password', 'password123')
                ->type('password_confirmation', 'password123')
                ->press('Create Account')
                ->waitForText('The email has already been taken.')
                ->assertPathIs('/register');
        });
    }
}
