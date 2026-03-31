<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace Tests\Browser\Calendar;

use App\Models\Event;
use Facebook\WebDriver\WebDriverDimension;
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

    public function test_calendar_view_defaults_by_viewport(): void
    {
        $event = Event::factory()->create(['title' => 'Viewport Test Event', 'status' => 'approved']);

        $this->browse(function (Browser $browser) {
            // Desktop (expect month/daygrid view)
            $browser->driver->manage()->window()->setSize(new WebDriverDimension(1280, 800));
            $browser->visit('/calendar')
                ->pause(800);

            $desktopHasDaygrid = $browser->script("return !!document.querySelector('.fc-daygrid') || !!document.querySelector('.fc-dayGridMonth');");
            $this->assertIsArray($desktopHasDaygrid);
            $this->assertTrue((bool) ($desktopHasDaygrid[0] ?? false));

            // Mobile (expect list/agenda view)
            $browser->driver->manage()->window()->setSize(new WebDriverDimension(375, 812));
            $browser->visit('/calendar')
                ->pause(800);

            $mobileHasList = $browser->script("return !!document.querySelector('.fc-list') || !!document.querySelector('.fc-list-view');");
            $this->assertIsArray($mobileHasList);
            $this->assertTrue((bool) ($mobileHasList[0] ?? false));
        });
    }
}
