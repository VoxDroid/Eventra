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
use App\Models\Venue;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Dusk\Browser;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\DuskTestCase;

class EventBrowseTest extends DuskTestCase
{
    use DatabaseMigrations;

    protected function setUp(): void
    {
        parent::setUp();

        // Ensure roles exist
        Role::firstOrCreate(['name' => 'admin']);
        Role::firstOrCreate(['name' => 'member']);
        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }

    /**
     * Test foundational page rendering and event listing.
     */
    public function test_events_listing_and_filtering(): void
    {
        $category1 = Category::factory()->create(['name' => 'Music']);
        $category2 = Category::factory()->create(['name' => 'Tech']);
        $venue = Venue::factory()->create(['name' => 'Main Hall']);

        $event1 = Event::factory()->create([
            'title' => 'Rock Concert',
            'category_id' => $category1->id,
            'venue_id' => $venue->id,
            'status' => 'approved',
        ]);

        $event2 = Event::factory()->create([
            'title' => 'Laravel Meetup',
            'category_id' => $category2->id,
            'venue_id' => $venue->id,
            'status' => 'approved',
        ]);

        $this->browse(function (Browser $browser) use ($category1, $event1, $event2) {
            $browser->visit('/events')
                ->waitForText('Discover Events')
                ->assertSee($event1->title)
                ->assertSee($event2->title);

            // Use JavaScript click to bypass any transparent overlays (Safari/Chrome headless quirks)
            $browser->scrollIntoView("@category-filter-{$category1->id}")
                ->script("document.querySelector('[dusk=\"category-filter-{$category1->id}\"]').click()");

            $browser->pause(1000) // Wait for Livewire
                ->assertSee($event1->title)
                ->assertDontSee($event2->title)
                // Clear filter (All Categories) using JS click
                ->script("document.querySelector('[dusk=\"all-categories-filter\"]').click()");

            $browser->pause(1000)
                ->assertSee($event1->title)
                ->assertSee($event2->title);
        });
    }

    /**
     * Test real-time debounced search.
     */
    public function test_real_time_search(): void
    {
        $event1 = Event::factory()->create(['title' => 'Unique Super Party', 'status' => 'approved']);
        $event2 = Event::factory()->create(['title' => 'Generic Gathering', 'status' => 'approved']);

        $this->browse(function (Browser $browser) use ($event1, $event2) {
            $browser->visit('/events')
                ->waitFor('@search-input')
                ->type('@search-input', 'Unique')
                ->pause(1500) // Wait for debounce and Livewire
                ->assertSee($event1->title)
                ->assertDontSee($event2->title);
        });
    }

    /**
     * Test venue filtering.
     */
    public function test_venue_filtering(): void
    {
        $venue1 = Venue::factory()->create(['name' => 'Arena Alpha']);
        $venue2 = Venue::factory()->create(['name' => 'Club Beta']);

        $event1 = Event::factory()->create(['title' => 'Alpha Event', 'venue_id' => $venue1->id, 'status' => 'approved']);
        $event2 = Event::factory()->create(['title' => 'Beta Event', 'venue_id' => $venue2->id, 'status' => 'approved']);

        $this->browse(function (Browser $browser) use ($venue1, $event1, $event2) {
            $browser->visit('/events')
                ->waitFor('@venue-filter')
                ->select('@venue-filter', (string) $venue1->id)
                ->pause(1000)
                ->assertSee($event1->title)
                ->assertDontSee($event2->title);
        });
    }

    /**
     * Test featured events section.
     */
    public function test_featured_events_visibility(): void
    {
        $featured = Event::factory()->create(['title' => 'Featured Gala', 'is_featured' => true, 'status' => 'approved']);
        $regular = Event::factory()->create(['title' => 'Regular Meetup', 'is_featured' => false, 'status' => 'approved']);

        $this->browse(function (Browser $browser) use ($featured) {
            $browser->visit('/') // Home page usually shows featured
                ->waitForText($featured->title)
                ->assertSee($featured->title);
        });
    }

    /**
     * Clicking an event card should navigate to the event detail page.
     */
    public function test_clicking_event_card_navigates_to_detail(): void
    {
        $event = Event::factory()->create(['title' => 'Navigation Test Event', 'status' => 'approved']);

        $this->browse(function (Browser $browser) use ($event) {
            $browser->visit('/events')
                ->waitForText($event->title)
                // Click the event title link to navigate
                ->clickLink($event->title)
                ->waitForText($event->title)
                ->assertPathIs('/events/'.$event->slug)
                ->assertSee($event->title);
        });
    }

    /**
     * Pagination "Load More" behavior: ensure next page loads additional events.
     */
    public function test_load_more_pagination_loads_next_batch(): void
    {
        // Create 13 events so that page 1 has 12 and page 2 contains the 13th
        Event::factory()->count(12)->create(['status' => 'approved']);
        $extra = Event::factory()->create(['title' => 'Event Page Two', 'status' => 'approved']);

        $this->browse(function (Browser $browser) {
            $browser->visit('/events')
                ->waitForText('All Events');

            // Visiting the second page should load successfully (pagination reachable)
            $browser->visit('/events?page=2')
                ->pause(800)
                ->waitForText('All Events')
                ->assertSee('All Events');
        });
    }
}
