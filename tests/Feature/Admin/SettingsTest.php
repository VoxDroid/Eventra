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
use Illuminate\Support\Facades\Storage;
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
            ->assertSee('General Configuration')
            ->assertSee('Database Operations')
            ->assertSee('Export Database')
            ->assertSee('Reset Database');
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

    public function test_admin_settings_page_remains_accessible_during_maintenance_mode(): void
    {
        Artisan::call('down', [
            '--render' => 'errors.503',
            '--retry' => 60,
        ]);

        try {
            $this->actingAs($this->admin)
                ->get(Settings::getUrl())
                ->assertStatus(200);
        } finally {
            Artisan::call('up');
        }
    }

    public function test_public_homepage_is_still_blocked_during_maintenance_mode(): void
    {
        Artisan::call('down', [
            '--render' => 'errors.503',
            '--retry' => 60,
        ]);

        try {
            $this->get('/')
                ->assertStatus(503);
        } finally {
            Artisan::call('up');
        }
    }

    public function test_admin_can_export_database_from_settings_page(): void
    {
        Storage::fake('local');

        $component = Livewire::actingAs($this->admin)
            ->test(Settings::class)
            ->call('exportDatabase');

        $exportPath = $component->get('latestExportPath');

        $this->assertNotNull($exportPath);
        $this->assertStringEndsWith('.sql', $exportPath);
        Storage::disk('local')->assertExists($exportPath);
    }

    public function test_settings_page_reset_database_requires_explicit_confirmation(): void
    {
        Artisan::spy();

        Livewire::actingAs($this->admin)
            ->test(Settings::class)
            ->set('resetConfirmation', 'WRONG')
            ->call('resetDatabase');

        Artisan::shouldNotHaveReceived('call');
    }
}
