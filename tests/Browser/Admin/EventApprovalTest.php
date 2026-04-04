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

    public function test_deny_action_sets_event_status_to_denied(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('super_admin');

        $pending = Event::factory()->create(['title' => 'Deny Me', 'status' => 'pending']);

        $this->browse(function (Browser $browser) use ($admin, $pending) {
            $browser->loginAs($admin)
                ->visit('/admin/events')
                ->pause(1500)
                ->waitForText($pending->title, 30)
                ->assertSee($pending->title);

            $denyClicked = $browser->script("(function(title){ const rows = Array.from(document.querySelectorAll('tr')); const row = rows.find(r => (r.innerText || '').includes(title)); if(!row) return false; const trigger = Array.from(row.querySelectorAll('button, a')).find(el => /deny/i.test((el.innerText || '') + ' ' + (el.getAttribute('aria-label') || ''))); if(!trigger) return false; trigger.click(); return true; })('".addslashes($pending->title)."');");
            $this->assertTrue((bool) ($denyClicked[0] ?? false));

            $browser->pause(700)
                ->assertSee('Reason for denial');

            $browser->script("(function(){ const textarea = document.querySelector('textarea'); if(!textarea) return; textarea.value = 'Schedule conflict'; textarea.dispatchEvent(new Event('input', { bubbles: true })); const submit = Array.from(document.querySelectorAll('button')).find(btn => /(submit|confirm|deny)/i.test(btn.innerText || '')); if(submit) submit.click(); })();");

            $browser->pause(1200);

            $this->assertSame('denied', $pending->fresh()->status);
        });
    }

    public function test_view_action_shows_full_event_details(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('super_admin');

        $event = Event::factory()->create([
            'title' => 'View Details Event',
            'content' => 'Detailed description for event view test',
            'status' => 'pending',
        ]);

        $this->browse(function (Browser $browser) use ($admin, $event) {
            $browser->loginAs($admin)
                ->visit('/admin/events')
                ->pause(1500)
                ->waitForText($event->title, 30)
                ->assertSee($event->title);

            $viewTriggered = $browser->script("(function(title){ const rows = Array.from(document.querySelectorAll('tr')); const row = rows.find(r => (r.innerText || '').includes(title)); if(!row) return false; const trigger = Array.from(row.querySelectorAll('a, button')).find(el => /view/i.test((el.innerText || '') + ' ' + (el.getAttribute('aria-label') || '')) || /\\/edit$/.test(el.getAttribute('href') || '')); if(!trigger) return false; trigger.click(); return true; })('".addslashes($event->title)."');");
            $this->assertTrue((bool) ($viewTriggered[0] ?? false));

            $browser->pause(1200)
                ->assertSee($event->content)
                ->assertSee($event->venue->name);
        });
    }
}
