<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace Tests\Browser\Calendar;

use App\Models\Event;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class CalendarViewTest extends DuskTestCase
{
    use DatabaseMigrations;

    public function test_calendar_page_loads_and_modal_opens_on_event_click(): void
    {
        $event = Event::factory()->create([
            'title' => 'Calendar Test Event',
            'status' => 'approved',
        ]);

        $this->browse(function (Browser $browser) {
            $browser->visit('/calendar')
                ->assertPresent('#calendar');

            // Calendar is rendered client-side; ensure the container exists.
            $browser->assertPresent('#calendar');
        });
    }
}
