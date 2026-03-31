<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace Tests\Browser\UX;

use App\Models\Category;
use App\Models\User;
use App\Models\Venue;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Dusk\Browser;
use Spatie\Permission\Models\Role;
use Tests\DuskTestCase;

class SpinnerTest extends DuskTestCase
{
    use DatabaseMigrations;

    public function test_loading_overlay_shows_and_hides_on_submission(): void
    {
        // Prepare data
        Role::firstOrCreate(['name' => 'member']);
        Category::factory()->create(['id' => 1, 'name' => 'Conference']);
        Venue::factory()->create(['id' => 1, 'name' => 'Grand Ballroom', 'status' => 'active', 'capacity' => 500]);

        $user = User::factory()->create(['email_verified_at' => now()]);
        $user->assignRole('member');

        $this->browse(function (Browser $browser) use ($user) {
            $browser->loginAs($user)
                ->visit('/events/create')
                ->waitUntilMissing('#splash-overlay', 10)
                ->pause(1000)
                ->type('#title', 'Spinner Test Event')
                ->select('#category_id', '1')
                ->type('#description', 'This is a long description for spinner test that passes validation requirements.')
                ->scrollIntoView('#next-step-button')
                ->click('#next-step-button')
                ->waitForText('When & Where?', 10);

            // Set Livewire dates via component API
            $browser->script("(function() {\n                const component = window.Livewire.find(document.getElementById('event-submission-wizard').getAttribute('wire:id'));\n                component.set('start_date', '2026-06-01T10:00');\n                component.set('end_date', '2026-06-01T17:00');\n            })();");

            $browser->pause(500)
                ->select('#venue_id', '1')
                ->pause(1500)
                ->scrollIntoView('#next-step-button')
                ->click('#next-step-button')
                ->waitForText('Final Details.', 10)
                ->type('#max_attendees', '50')
                ->scrollIntoView('#next-step-button')
                ->click('#next-step-button')
                ->waitForText('Review & Submit.', 10)
                ->scrollIntoView('#submit-button');

            // Click submit and assert overlay presence and disappearance
            $browser->click('#submit-button')
                ->waitFor('.fixed.inset-0', 10)
                ->assertPresent('.fixed.inset-0')
                ->waitUntilMissing('.fixed.inset-0', 25)
                ->assertMissing('.fixed.inset-0');
        });
    }
}
