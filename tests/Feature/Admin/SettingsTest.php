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
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class SettingsTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    #[\Override]
    protected function setUp(): void
    {
        parent::setUp();

        if (!Role::where('name', 'super_admin')->exists()) {
            Role::create(['name' => 'super_admin']);
        }

        if (!Permission::where('name', 'ManageSettings')->exists()) {
            Permission::create(['name' => 'ManageSettings']);
        }

        $this->admin = User::factory()->create();
        $this->admin->assignRole('super_admin');
        $this->admin->givePermissionTo('ManageSettings');
    }

    public function test_admin_can_access_settings_page(): void
    {
        $this->actingAs($this->admin)
            ->get(Settings::getUrl())
            ->assertStatus(200)
            ->assertSee('General Configuration');
    }

    public function test_admin_can_update_settings(): void
    {
        Livewire::actingAs($this->admin)
            ->test(Settings::class)
            ->set('data.system_name', 'Eventra Pro')
            ->set('data.contact_email', 'pro@eventra.local')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertEquals('Eventra Pro', Setting::get('system_name'));
        $this->assertEquals('pro@eventra.local', Setting::get('contact_email'));
    }

    public function test_non_admin_cannot_access_settings_page(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(Settings::getUrl())
            ->assertStatus(403);
    }
}
