<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace Tests\Browser\Responsiveness;

use App\Models\Event;
use App\Models\User;
use Facebook\WebDriver\WebDriverDimension;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Dusk\Browser;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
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

            $browser->click('nav .-mr-2 button')
                ->pause(400)
                ->assertVisible('a[href="/calendar"]');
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

    public function test_event_listing_grid_columns_change_with_viewport(): void
    {
        // Create some events to populate the grid
        Event::factory()->count(6)->create(['status' => 'approved']);

        $this->browse(function (Browser $browser) {
            // Mobile: expect 1 column
            $browser->driver->manage()->window()->setSize(new WebDriverDimension(375, 800));
            $browser->visit('/events')
                ->pause(800);

            $mobileClass = $browser->script("return document.querySelector('main .grid') ? document.querySelector('main .grid').className : ''; ");
            $this->assertIsArray($mobileClass);
            $this->assertStringContainsString('grid-cols-1', $mobileClass[0] ?? '');

            // Tablet: expect 2 columns
            $browser->driver->manage()->window()->setSize(new WebDriverDimension(768, 1024));
            $browser->visit('/events')
                ->pause(800);

            $tabletClass = $browser->script("return document.querySelector('main .grid') ? document.querySelector('main .grid').className : ''; ");
            $this->assertIsArray($tabletClass);
            $this->assertStringContainsString('md:grid-cols-2', $tabletClass[0] ?? '');

            // Desktop: expect 3 columns
            $browser->driver->manage()->window()->setSize(new WebDriverDimension(1280, 1024));
            $browser->visit('/events')
                ->pause(800);

            $desktopClass = $browser->script("return document.querySelector('main .grid') ? document.querySelector('main .grid').className : ''; ");
            $this->assertIsArray($desktopClass);
            $this->assertStringContainsString('xl:grid-cols-3', $desktopClass[0] ?? '');
        });
    }

    public function test_event_detail_layout_and_no_horizontal_scroll_on_key_viewports(): void
    {
        $event = Event::factory()->create(['status' => 'approved']);

        $this->browse(function (Browser $browser) use ($event) {
            $viewports = [
                [375, 812],
                [768, 1024],
                [1280, 1024],
            ];

            foreach ($viewports as [$width, $height]) {
                $browser->driver->manage()->window()->setSize(new WebDriverDimension($width, $height));
                $browser->visit('/events')
                    ->pause(600);

                $noHorizontalScroll = $browser->script('return document.body.scrollWidth <= window.innerWidth;');
                $this->assertTrue((bool) ($noHorizontalScroll[0] ?? false));
            }

            $browser->driver->manage()->window()->setSize(new WebDriverDimension(1280, 1024));
            $browser->visit(route('events.show', $event))
                ->pause(600);

            $hasDesktopTwoColumnLayout = $browser->script("const grid = document.querySelector('div.mt-12.grid'); return !!grid && grid.className.includes('lg:grid-cols-3');");
            $this->assertTrue((bool) ($hasDesktopTwoColumnLayout[0] ?? false));
        });
    }

    public function test_mobile_submission_form_is_full_width_and_fields_are_accessible(): void
    {
        $user = User::factory()->create([
            'email_verified_at' => now(),
            'status' => 'active',
        ]);

        $this->browse(function (Browser $browser) use ($user) {
            $browser->driver->manage()->window()->setSize(new WebDriverDimension(375, 812));
            $browser->loginAs($user)
                ->visit('/events/create')
                ->pause(1200)
                ->assertSee('Submit Your Event')
                ->assertPresent('#title')
                ->assertPresent('#category_id')
                ->assertPresent('#description');

            $formNearFullWidth = $browser->script("const wrapper = document.querySelector('#event-submission-wizard .max-w-4xl'); if(!wrapper) return false; const rect = wrapper.getBoundingClientRect(); return rect.width >= (window.innerWidth * 0.88);");
            $this->assertTrue((bool) ($formNearFullWidth[0] ?? false));
        });
    }

    public function test_tablet_filter_bar_is_inline_on_event_listing(): void
    {
        Event::factory()->count(3)->create(['status' => 'approved']);

        $this->browse(function (Browser $browser) {
            $browser->driver->manage()->window()->setSize(new WebDriverDimension(768, 1024));
            $browser->visit('/events')
                ->pause(800);

            $isInline = $browser->script("const aside = document.querySelector('aside'); if(!aside || !aside.parentElement) return false; return getComputedStyle(aside.parentElement).flexDirection === 'row';");
            $this->assertTrue((bool) ($isInline[0] ?? false));
        });
    }

    public function test_admin_sidebar_mobile_toggle_and_tablet_visibility(): void
    {
        Role::firstOrCreate(['name' => 'super_admin']);
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $admin = User::factory()->create();
        $admin->assignRole('super_admin');

        $this->browse(function (Browser $browser) use ($admin) {
            // Mobile: sidebar should be hidden/collapsed until toggled.
            $browser->driver->manage()->window()->setSize(new WebDriverDimension(375, 812));
            $browser->loginAs($admin)
                ->visit('/admin')
                ->pause(1500);

            $mobileHasToggle = $browser->script("return !!Array.from(document.querySelectorAll('button')).find(btn => /(menu|sidebar)/i.test(btn.getAttribute('aria-label') || '')); ");
            $this->assertTrue((bool) ($mobileHasToggle[0] ?? false));

            $browser->script("const btn = Array.from(document.querySelectorAll('button')).find(button => /(menu|sidebar)/i.test(button.getAttribute('aria-label') || '')); if (btn) btn.click();");
            $browser->pause(500);

            // Tablet: sidebar should be visible.
            $browser->driver->manage()->window()->setSize(new WebDriverDimension(768, 1024));
            $browser->visit('/admin')
                ->pause(1200);

            $tabletSidebarVisible = $browser->script("const sidebar = document.querySelector('aside.fi-sidebar, aside[class*=\"fi-sidebar\"]'); if(!sidebar) return false; const style = getComputedStyle(sidebar); return style.display !== 'none' && style.visibility !== 'hidden';");
            $this->assertTrue((bool) ($tabletSidebarVisible[0] ?? false));
        });
    }
}
