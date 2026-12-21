<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

use App\Filament\Pages\Settings;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;

beforeEach(function () {
    $role = Role::firstOrCreate(['name' => 'super_admin']);
    $this->admin = User::factory()->create(['status' => 'active']);
    $this->admin->assignRole($role);
});

it('forbids non-super-admins from mounting Settings page', function () {
    $user = User::factory()->create(['status' => 'active']);
    $this->actingAs($user);

    Livewire::test(Settings::class)->assertForbidden();
});

it('saves settings, runs maintenance commands, exports, downloads, and imports SQLite database dumps', function () {
    $this->actingAs($this->admin);
    Storage::fake('local');

    $component = Livewire::test(Settings::class)->assertOk();

    // Save settings (maintenance_mode = false)
    $component->set('data.system_name', 'Eventra Revamped')
        ->set('data.contact_email', 'ops@eventra.test')
        ->set('data.max_event_duration', 72)
        ->set('data.allow_submissions', true)
        ->set('data.require_email_verification', false)
        ->set('data.maintenance_mode', false)
        ->call('save')
        ->assertHasNoErrors();

    expect(Setting::get('system_name'))->toBe('Eventra Revamped');

    // Run maintenance commands (allowed + disallowed)
    $component->call('runMaintenanceCommand', 'cache:clear')
        ->call('runMaintenanceCommand', 'view:clear')
        ->call('runMaintenanceCommand', 'config:clear')
        ->call('runMaintenanceCommand', 'disallowed:command');

    // Download when no export exists
    $page = new Settings;
    expect($page->downloadLatestExport())->toBeNull();

    // Export database (SQLite in-memory)
    $page->exportDatabase();
    $files = Storage::disk('local')->files('database-exports');
    expect($files)->not->toBeEmpty();

    // Download latest export
    $download = $page->downloadLatestExport();
    expect($download)->not->toBeNull();

    // Import database from latest export
    $page->importDatabase();
});
