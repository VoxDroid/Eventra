<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace Tests\Browser\Events;

use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Dusk\Browser;
use Laravel\Telescope\Telescope;
use Tests\DuskTestCase;

class EventDetailTest extends DuskTestCase
{
    use DatabaseMigrations;

    protected function setUp(): void
    {
        parent::setUp();

        // Ensure Telescope is silent for this test instance.
        if (class_exists(Telescope::class)) {
            Telescope::stopRecording();
        }
    }

    /**
     * Combined test for event detail experience to prevent race conditions
     * between multiple migrate:fresh calls and background requests.
     */
    public function test_comprehensive_event_detail_workflow(): void
    {
        $event = Event::factory()->create(['status' => 'approved', 'capacity' => 10]);
        $member = User::factory()->create();

        $this->browse(function (Browser $browser) use ($event, $member) {
            // 1. Details Display
            $browser->visit(route('events.show', $event))
                ->assertSee($event->title)
                ->assertSee($event->venue->name);

            // 2. Reaction Toggling (requires login)
            $browser->loginAs($member)
                ->visit(route('events.show', $event))
                ->waitFor('@reaction-like')
                ->scrollTo('@reaction-like')
                ->pause(500)
                ->script("document.querySelector('[dusk=\"reaction-like\"]').click()");

            $browser->pause(1500)
                ->assertSeeIn('@reaction-count-like', '1')
                ->script("document.querySelector('[dusk=\"reaction-love\"]').click()");

            $browser->waitFor('@reaction-count-love', 5)
                ->assertSeeIn('@reaction-count-love', '1');

            // 3. Registration
            $browser->scrollTo('@register-button')
                ->pause(500)
                ->script("document.querySelector('[dusk=\"register-button\"]').click()");

            $browser->pause(1000)
                ->waitForText('REGISTRATION CONFIRMED')
                ->assertSee('REGISTRATION CONFIRMED')
                ->script("document.querySelector('[dusk=\"cancel-button\"]').click()");

            $browser->pause(1000)
                ->acceptDialog()
                ->pause(1500)
                ->waitForText('CLAIM MY SPOT')
                ->assertSee('CLAIM MY SPOT');

            // 4. Guest Experience
            $browser->logout()
                ->visit(route('events.show', $event))
                ->scrollTo('@guest-login-to-register')
                ->pause(1000)
                ->assertSee('SIGN IN TO REGISTER');
        });
    }
}
