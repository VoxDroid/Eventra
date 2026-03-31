<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace Tests\Browser\Events;

use App\Models\Category;
use App\Models\Event;
use App\Models\User;
use App\Models\Venue;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Dusk\Browser;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\DuskTestCase;

class EventSubmitTest extends DuskTestCase
{
    use DatabaseMigrations;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        // Setup base data
        Role::create(['name' => 'member', 'guard_name' => 'web']);
        Category::factory()->create(['id' => 1, 'name' => 'Conference']);
        Venue::factory()->create(['id' => 1, 'name' => 'Grand Ballroom', 'status' => 'active', 'capacity' => 500]);
    }

    /**
     * Test the full event submission wizard flow.
     */
    public function test_user_can_submit_event_via_wizard(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $user->assignRole('member');

        $this->browse(function (Browser $browser) use ($user) {
            $browser->loginAs($user)
                ->visit('/events/create')
                ->waitUntilMissing('#splash-overlay')
                ->pause(1500) // Wait for GSAP entrance animation
                ->assertSee('Submit Your Event')
                // Step 1: Basic Info
                ->type('#title', 'Annual Tech Conference 2026')
                ->select('#category_id', '1')
                ->type('#description', 'This is a very long description that meets the minimum length requirement of fifty characters for the event submission wizard.')
                ->scrollIntoView('#next-step-button')
                ->click('#next-step-button')
                // Step 2: Time & Location
                ->waitForText('When & Where?')
                ->script("
                    (function() {
                        const component = window.Livewire.find(document.getElementById('event-submission-wizard').getAttribute('wire:id'));
                        component.set('start_date', '2026-06-01T10:00');
                        component.set('end_date', '2026-06-01T17:00');
                    })();
                ");

            $browser->pause(1000)
                ->select('#venue_id', '1')
                ->pause(2000) // Wait for conflict check
                ->scrollIntoView('#next-step-button')
                ->click('#next-step-button')
                // Step 3: Banner & Capacity
                ->waitForText('Final Details.')
                ->type('#max_attendees', '250')
                // Skipping file upload for now to ensure flow stability, or use attach()
                ->scrollIntoView('#next-step-button')
                ->click('#next-step-button')
                // Step 4: Review
                ->waitForText('Review & Submit.')
                ->assertSee('Annual Tech Conference 2026')
                ->assertSee('Grand Ballroom')
                ->assertSee('Limited to 250 attendees')
                ->scrollIntoView('#submit-button')
                ->click('#submit-button')
                // Success
                ->waitForLocation('/events/success')
                ->waitForText('Great news!')
                ->assertSee('SUBMISSION RECEIVED!');
        });
    }

    /**
     * Test validation in the wizard.
     */
    public function test_wizard_validation_stops_progression(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $user->assignRole('member');

        $this->browse(function (Browser $browser) use ($user) {
            $browser->loginAs($user)
                ->visit('/events/create')
                ->waitUntilMissing('#splash-overlay')
                ->pause(1500)
                // Try to progress without data
                ->scrollIntoView('#next-step-button')
                ->click('#next-step-button')
                ->pause(1000)
                ->waitForText('title field is required')
                ->assertSee('title field is required')
                ->assertSee('category id field is required')
                ->assertSee('description field is required');
        });
    }

    /**
     * Test conflict warning.
     */
    public function test_wizard_shows_venue_conflict_warning(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $user->assignRole('member');

        // Create an existing conflicting event
        Event::factory()->create([
            'venue_id' => 1,
            'start_date' => '2026-12-25 10:00:00',
            'end_date' => '2026-12-25 15:00:00',
            'status' => 'approved',
        ]);

        $this->browse(function (Browser $browser) use ($user) {
            $browser->loginAs($user)
                ->visit('/events/create')
                ->waitUntilMissing('#splash-overlay')
                ->pause(1500)
                ->type('#title', 'Conflicting Event')
                ->select('#category_id', '1')
                ->type('#description', 'Description for the conflicting event that is long enough to pass validation.')
                ->scrollIntoView('#next-step-button')
                ->click('#next-step-button')
                ->waitForText('When & Where?')
                ->script("
                    (function() {
                        const sd = document.getElementById('start_date');
                        const ed = document.getElementById('end_date');
                        const lw = Livewire.find(sd.closest('[wire\\\\:id]').getAttribute('wire:id'));

                        sd.value = '2026-12-25T11:00';
                        sd.dispatchEvent(new Event('input', { bubbles: true }));
                        sd.dispatchEvent(new Event('change', { bubbles: true }));
                        sd.dispatchEvent(new Event('blur', { bubbles: true }));
                        lw.set('start_date', '2026-12-25T11:00');

                        ed.value = '2026-12-25T14:00';
                        ed.dispatchEvent(new Event('input', { bubbles: true }));
                        ed.dispatchEvent(new Event('change', { bubbles: true }));
                        ed.dispatchEvent(new Event('blur', { bubbles: true }));
                        lw.set('end_date', '2026-12-25T14:00');
                    })();
                ");

            $browser->pause(1000)
                ->select('#venue_id', '1')
                ->pause(3000) // Give more time for the async conflict check
                ->waitForText('VENUE CONFLICT WARNING')
                ->assertSee('VENUE CONFLICT WARNING')
                ->assertSee('This venue might be busy during your selected time.');
        });
    }
}
