<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace Tests\Feature\Admin;

use App\Filament\Pages\Settings;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class SettingsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Permission::findOrCreate('ManageSettings', 'web');
    }

    public function test_settings_page_requires_manage_settings_permission(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        Livewire::test(Settings::class)
            ->assertForbidden();
    }

    public function test_authorized_user_can_access_settings_page(): void
    {
        $user = User::factory()->create();
        $user->givePermissionTo('ManageSettings');

        $this->actingAs($user);

        Livewire::test(Settings::class)
            ->assertOk();
    }

    public function test_settings_can_be_saved(): void
    {
        $user = User::factory()->create();
        $user->givePermissionTo('ManageSettings');

        $this->actingAs($user);

        Livewire::test(Settings::class)
            ->set('data.system_name', 'New Eventra Name')
            ->set('data.contact_email', 'new@eventra.local')
            ->set('data.allow_submissions', false)
            ->set('data.require_email_verification', false)
            ->set('data.max_event_duration', 72)
            ->call('save')
            ->assertHasNoErrors();

        $this->assertEquals('New Eventra Name', Setting::get('system_name'));
        $this->assertEquals('new@eventra.local', Setting::get('contact_email'));
        $this->assertFalse(Setting::get('allow_submissions', true));
        $this->assertFalse(Setting::get('require_email_verification', true));
        $this->assertEquals(72, Setting::get('max_event_duration'));
    }

    public function test_maintenance_mode_toggle_works(): void
    {
        Artisan::spy();

        $user = User::factory()->create();
        $user->givePermissionTo('ManageSettings');

        $this->actingAs($user);

        // Turn ON
        Livewire::test(Settings::class)
            ->set('data.maintenance_mode', true)
            ->call('save');

        Artisan::shouldHaveReceived('call')
            ->atLeast()->once()
            ->with('down', \Mockery::on(function ($args) {
                return isset($args['--secret']) && $args['--secret'] === 'eventra-secret';
            }));

        // Turn OFF
        Livewire::test(Settings::class)
            ->set('data.maintenance_mode', false)
            ->call('save');

        Artisan::shouldHaveReceived('call')
            ->atLeast()->once()
            ->with('up');
    }
}
