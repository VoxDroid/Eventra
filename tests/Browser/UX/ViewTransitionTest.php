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

class ViewTransitionTest extends DuskTestCase
{
    use DatabaseMigrations;

    public function test_view_transitions_api_availability_or_skip(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/');

            $res = $browser->script('return typeof document.startViewTransition === "function";');
            $this->assertIsArray($res);

            if (!($res[0] ?? false)) {
                $this->markTestSkipped('View Transitions API not available in this browser.');
            }

            $this->assertTrue((bool) $res[0]);
        });
    }
}
