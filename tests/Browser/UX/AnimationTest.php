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
            $browser->visit('/')
                ->script("sessionStorage.removeItem('eventra_splash_shown');")
                ->visit('/')
                ->assertPresent('#splash-overlay')
                ->pause(3000)
                ->assertMissing('#splash-overlay')
                // second visit should not render splash again
                ->visit('/')
                ->pause(300)
                ->assertMissing('#splash-overlay');
        });
    }
}
