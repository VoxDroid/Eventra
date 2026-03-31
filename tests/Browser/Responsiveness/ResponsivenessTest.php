<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace Tests\Browser\Responsiveness;

use Facebook\WebDriver\WebDriverDimension;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class ResponsivenessTest extends DuskTestCase
{
    use DatabaseMigrations;

    public function test_mobile_navigation_shows_hamburger(): void
    {
        $this->browse(function (Browser $browser) {
            // Mobile viewport
            $browser->driver->manage()->window()->setSize(new WebDriverDimension(375, 812));
            $browser->visit('/')
                ->pause(300)
                ->assertPresent('nav')
                ->script('return !!document.querySelector("nav .-mr-2 button")');

            $visible = $browser->script('return getComputedStyle(document.querySelector("nav .-mr-2 button")).display;');
            $this->assertNotEquals('none', $visible[0]);
        });
    }

    public function test_tablet_and_desktop_navigation_layouts(): void
    {
        $this->browse(function (Browser $browser) {
            // Tablet
            $browser->driver->manage()->window()->setSize(new WebDriverDimension(768, 1024));
            $browser->visit('/')
                ->pause(300);

            $browser->assertVisible('nav [class*="md:block"]');

            // Desktop
            $browser->driver->manage()->window()->setSize(new WebDriverDimension(1280, 1024));
            $browser->visit('/')
                ->pause(300);

            $browser->assertVisible('nav [class*="md:block"]');
        });
    }
}
