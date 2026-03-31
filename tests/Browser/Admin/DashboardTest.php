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
use Tests\DuskTestCase;

class DashboardTest extends DuskTestCase
{
    use DatabaseMigrations;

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
                ->waitForText('Latest Pending Events', 5)
                ->assertSee('Latest Pending Events')
                ->assertSee($pending->title);
        });
    }
}
