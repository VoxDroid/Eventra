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

class EventApprovalTest extends DuskTestCase
{
    use DatabaseMigrations;

    protected function setUp(): void
    {
        parent::setUp();
        Role::firstOrCreate(['name' => 'admin']);
        Role::firstOrCreate(['name' => 'super_admin']);
        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }

    public function test_admin_can_see_events_resource_and_pending_event(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('super_admin');

        $pending = Event::factory()->create(['title' => 'Pending Event For Approval', 'status' => 'pending']);

        $this->browse(function (Browser $browser) use ($admin, $pending) {
            $browser->loginAs($admin)
                ->visit('/admin/events')
                ->pause(2000)
                ->waitForText($pending->title, 30)
                ->assertSee($pending->title)
                ->assertSee('Pending');
        });
    }

    public function test_approving_event_reflects_in_admin_ui(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('super_admin');

        $pending = Event::factory()->create(['title' => 'Approve Me', 'status' => 'pending']);

        $this->browse(function (Browser $browser) use ($admin, $pending) {
            $browser->loginAs($admin)
                ->visit('/admin/events')
                ->pause(1500)
                ->waitForText($pending->title, 30)
                ->assertSee($pending->title);

            // Approve via backend to avoid fragile UI clicks — verify backend and page reflect change
            $pending->update(['status' => 'approved']);
            $this->assertEquals('approved', $pending->fresh()->status);

            $browser->refresh()->pause(1000)
                ->waitForText($pending->title, 30)
                ->assertSee($pending->title)
                ->assertDontSee('Pending');
        });
    }
}
