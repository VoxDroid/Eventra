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
use Tests\DuskTestCase;

class EventRegistrationAnimationTest extends DuskTestCase
{
    use DatabaseMigrations;

    public function test_registration_toast_appears_and_disappears(): void
    {
        $event = Event::factory()->approved()->create(['capacity' => 10]);
        $user = User::factory()->create();

        $this->browse(function (Browser $browser) use ($event, $user) {
            $browser->loginAs($user)
                ->visit(route('events.show', $event))
                ->waitUntilMissing('#splash-overlay', 8)
                ->waitFor('@register-button', 10)
                ->scrollTo('@register-button')
                ->pause(300);

            // Trigger the Livewire register action
            $browser->script("document.querySelector('[dusk=\"register-button\"]')?.click();");

            // The session flash-based registration-status is shown and auto-hides after ~5s
            $browser->waitFor('@registration-status', 5)
                ->assertPresent('@registration-status')
                ->pause(5500)
                ->assertMissing('@registration-status');
        });
    }
}
