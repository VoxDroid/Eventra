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

    public function test_event_detail_hides_self_registration_controls(): void
    {
        $event = Event::factory()->approved()->create(['capacity' => 10]);
        $user = User::factory()->create();

        $this->browse(function (Browser $browser) use ($event, $user) {
            $browser->loginAs($user)
                ->visit(route('events.show', $event))
                ->waitUntilMissing('#splash-overlay', 8)
                ->assertDontSee('Register for Event')
                ->assertSee('Attendance is coordinated by event organizers.');
        });
    }
}
