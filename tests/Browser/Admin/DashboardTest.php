<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace Tests\Browser\Admin;

use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Dusk\Browser;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\DuskTestCase;

class DashboardTest extends DuskTestCase
{
    use DatabaseMigrations;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'admin']);
        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }

    public function test_guest_is_redirected_to_admin_login(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/admin')
                ->pause(2000);

            $href = $browser->script('return window.location.href;');
            $this->assertIsArray($href);
            // Filament typically redirects guests to /admin/login
            $this->assertStringContainsString('admin/login', $href[0]);
        });
    }

    public function test_admin_user_can_access_dashboard(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $this->browse(function (Browser $browser) use ($admin) {
            $browser->loginAs($admin)
                ->visit('/admin')
                ->pause(2000);

            $href = $browser->script('return window.location.href;');
            $this->assertIsArray($href);
            $this->assertStringContainsString('/admin', $href[0]);

            // Ensure the dashboard text exists in the page body
            $body = $browser->script('return document.body.innerText || "";');
            $this->assertIsArray($body);
            // Filament dashboards may not use the literal word "Dashboard" —
            // assert presence of a known admin indicator instead.
            $this->assertStringContainsString('EVENTRA', strtoupper($body[0] ?? ''));
        });
    }

    public function test_admin_dashboard_shows_pending_events_widget(): void
    {
        if (!Role::where('name', 'super_admin')->exists()) {
            Role::create(['name' => 'super_admin']);
        }

        $admin = User::factory()->create();
        $admin->assignRole('super_admin');

        $pending = Event::factory()->create(['title' => 'Admin Pending Event', 'status' => 'pending']);

        $this->browse(function (Browser $browser) use ($admin, $pending) {
            $browser->loginAs($admin)
                ->visit('/admin')
                ->pause(2000)
                ->waitForText('Latest Pending Events', 15)
                ->assertSee('Latest Pending Events')
                ->assertSee($pending->title);
        });
    }
}
