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

class ForbiddenTest extends DuskTestCase
{
    use DatabaseMigrations;

    public function test_403_page_shows_custom_403_and_back_button(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/__test/403');

            $body = $browser->script('return (document.body.innerText || "").toLowerCase();');
            $this->assertIsArray($body);

            $found = false;
            $text = $body[0] ?? '';
            foreach (['403', 'forbidden', 'access denied', 'return to home', 'back to home'] as $token) {
                if (str_contains($text, $token)) {
                    $found = true;
                    break;
                }
            }

            $this->assertTrue($found, '403 page did not contain expected 403/forbidden text.');
        });
    }

    public function test_error_pages_do_not_show_stack_trace_or_raw_exception(): void
    {
        $this->browse(function (Browser $browser) {
            // 404
            $browser->visit('/this-route-does-not-exist-xyz');
            $body = $browser->script('return (document.body.innerText || "").toLowerCase();');
            $this->assertIsArray($body);
            $this->assertStringNotContainsString('stack trace', $body[0]);
            $this->assertStringNotContainsString('exception', $body[0]);

            // 403
            $browser->visit('/__test/403');
            $body2 = $browser->script('return (document.body.innerText || "").toLowerCase();');
            $this->assertIsArray($body2);
            $this->assertStringNotContainsString('stack trace', $body2[0]);
            $this->assertStringNotContainsString('exception', $body2[0]);
        });
    }
}
