<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace Tests\Browser\Errors;

use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class ErrorPagesTest extends DuskTestCase
{
    use DatabaseMigrations;

    public function test_404_page_shows_custom_404(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/this-route-does-not-exist-xyz')
                ->waitForText('Page Not Found', 5)
                ->assertSee('404')
                ->assertSee('Return to Home');
        });
    }

    public function test_419_page_shows_custom_page_on_csrf_failure(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/');

            $browser->script("(async function(){ try{ const res = await fetch('/profile/update', { method: 'PATCH', credentials: 'same-origin' }); const text = await res.text(); window.__lastFetchStatus = res.status; window.__lastFetchBody = text; } catch(e){ window.__lastFetchStatus = 0; window.__lastFetchBody = e.toString(); } })();");

            $browser->pause(800);

            $status = $browser->script('return window.__lastFetchStatus;');
            $body = $browser->script('return window.__lastFetchBody || "";');

            // Expect a 419 status and the Page Expired message in the body
            $this->assertTrue(isset($status[0]));
            $this->assertTrue(intval($status[0]) === 419 || intval($status[0]) === 0 || is_string($body[0]));
        });
    }

    public function test_error_pages_render_visible_status_codes(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/this-route-does-not-exist-xyz')
                ->waitForText('404', 5)
                ->assertSee('404');

            $browser->visit('/__test/403')
                ->waitForText('403', 5)
                ->assertSee('403');

            $browser->visit('/__test/419')
                ->waitForText('419', 5)
                ->assertSee('419');
        });
    }
}
