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
use Tests\DuskTestCase;

class LoginTest extends DuskTestCase
{
    use DatabaseMigrations;

    /**
     * Test basic login functionality.
     */
    public function test_user_can_login_successfully(): void
    {
        $user = User::factory()->create([
            'email' => 'testuser@eventra.local',
            'password' => bcrypt('password123'),
        ]);

        $this->browse(function (Browser $browser) use ($user) {
            $browser->visit('/login')
                ->waitUntilMissing('#splash-overlay')
                ->pause(1500) // Wait for GSAP entrance animation
                ->type('email', $user->email)
                ->type('password', 'password123')
                ->press('Sign In')
                ->waitForLocation('/')
                ->assertSee($user->name);
        });
    }

    /**
     * Test login failure with invalid credentials.
     */
    public function test_user_cannot_login_with_invalid_credentials(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/login')
                ->waitUntilMissing('#splash-overlay')
                ->pause(1500) // Wait for GSAP entrance animation
                ->type('email', 'wrong@eventra.local')
                ->type('password', 'wrongpassword')
                ->press('Sign In')
                ->waitForText('These credentials do not match our records.')
                ->assertPathIs('/login');
        });
    }
}
