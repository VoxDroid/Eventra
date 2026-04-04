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

    public function test_admin_dashboard_shows_stats_overview_widget_labels(): void
    {
        if (!Role::where('name', 'super_admin')->exists()) {
            Role::create(['name' => 'super_admin']);
        }

        $admin = User::factory()->create();
        $admin->assignRole('super_admin');

        Event::factory()->create(['status' => 'pending']);

        $this->browse(function (Browser $browser) use ($admin) {
            $browser->loginAs($admin)
                ->visit('/admin')
                ->pause(2000)
                ->waitForText('Total Users', 20)
                ->assertSee('Total Users')
                ->assertSee('Total Events')
                ->assertSee('Pending Events');
        });
    }

    public function test_pending_widget_approve_action_updates_status_and_removes_row(): void
    {
        if (!Role::where('name', 'super_admin')->exists()) {
            Role::create(['name' => 'super_admin']);
        }

        $admin = User::factory()->create();
        $admin->assignRole('super_admin');

        $pending = Event::factory()->create(['title' => 'Widget Approve Target', 'status' => 'pending']);

        $this->browse(function (Browser $browser) use ($admin, $pending) {
            $browser->loginAs($admin)
                ->visit('/admin')
                ->pause(2000)
                ->waitForText($pending->title, 20)
                ->assertSee($pending->title);

            $approveClicked = $browser->script("(function(title){ const rows = Array.from(document.querySelectorAll('tr')); const row = rows.find(r => (r.innerText || '').includes(title)); if(!row) return false; const trigger = Array.from(row.querySelectorAll('button, a')).find(el => /approve/i.test((el.innerText || '') + ' ' + (el.getAttribute('aria-label') || ''))); if(!trigger) return false; trigger.click(); return true; })('".addslashes($pending->title)."');");
            $this->assertTrue((bool) ($approveClicked[0] ?? false));

            $browser->pause(700);
            $browser->script("(function(){ const confirm = Array.from(document.querySelectorAll('button')).find(btn => /(confirm|approve)/i.test(btn.innerText || '')); if(confirm) confirm.click(); })();");

            $browser->pause(1200);

            $this->assertSame('approved', $pending->fresh()->status);
            $browser->assertDontSee($pending->title);
        });
    }

    public function test_pending_widget_deny_action_requires_reason_and_denies_event(): void
    {
        if (!Role::where('name', 'super_admin')->exists()) {
            Role::create(['name' => 'super_admin']);
        }

        $admin = User::factory()->create();
        $admin->assignRole('super_admin');

        $pending = Event::factory()->create(['title' => 'Widget Deny Target', 'status' => 'pending']);

        $this->browse(function (Browser $browser) use ($admin, $pending) {
            $browser->loginAs($admin)
                ->visit('/admin')
                ->pause(2000)
                ->waitForText($pending->title, 20)
                ->assertSee($pending->title);

            $denyClicked = $browser->script("(function(title){ const rows = Array.from(document.querySelectorAll('tr')); const row = rows.find(r => (r.innerText || '').includes(title)); if(!row) return false; const trigger = Array.from(row.querySelectorAll('button, a')).find(el => /deny/i.test((el.innerText || '') + ' ' + (el.getAttribute('aria-label') || ''))); if(!trigger) return false; trigger.click(); return true; })('".addslashes($pending->title)."');");
            $this->assertTrue((bool) ($denyClicked[0] ?? false));

            $browser->pause(700)
                ->assertSee('Please provide a reason for denial');

            $browser->script("(function(){ const textarea = document.querySelector('textarea'); if(!textarea) return; textarea.value = 'Insufficient event details'; textarea.dispatchEvent(new Event('input', { bubbles: true })); const submit = Array.from(document.querySelectorAll('button')).find(btn => /(submit|confirm|deny)/i.test(btn.innerText || '')); if(submit) submit.click(); })();");

            $browser->pause(1200);

            $this->assertSame('denied', $pending->fresh()->status);
        });
    }
}
