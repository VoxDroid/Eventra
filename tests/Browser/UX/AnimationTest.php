<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace Tests\Browser\UX;

use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class AnimationTest extends DuskTestCase
{
    use DatabaseMigrations;

    public function test_splash_overlay_runs_once_and_removes(): void
    {
        $this->browse(function (Browser $browser) {
            // Ensure sessionStorage flag is cleared so splash shows
            $browser->visit('/');
            $browser->script("sessionStorage.removeItem('eventra_splash_shown');");
            $browser->visit('/')
                ->assertPresent('#splash-overlay')
                ->waitUntilMissing('#splash-overlay', 12);

            // second visit should not render splash again
            $browser->visit('/')
                ->waitUntilMissing('#splash-overlay', 5);
        });
    }
}
