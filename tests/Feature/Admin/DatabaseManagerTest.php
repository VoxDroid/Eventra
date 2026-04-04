<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace Tests\Feature\Admin;

use App\Filament\Pages\DatabaseManager;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class DatabaseManagerTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    #[\Override]
    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'super_admin']);
        Permission::firstOrCreate(['name' => 'AccessDatabaseManager']);

        $this->admin = User::factory()->create();
        $this->admin->assignRole('super_admin');
        $this->admin->givePermissionTo('AccessDatabaseManager');
    }

    public function test_super_admin_can_access_database_manager_page(): void
    {
        $this->actingAs($this->admin)
            ->get(DatabaseManager::getUrl())
            ->assertStatus(200)
            ->assertSee('Database Health')
            ->assertSee('Safe Operations')
            ->assertDontSee('SQL Query Preview');
    }

    public function test_regular_user_cannot_access_database_manager_page(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(DatabaseManager::getUrl())
            ->assertStatus(403);
    }

    public function test_export_database_generates_sql_file(): void
    {
        Storage::fake('local');

        $component = Livewire::actingAs($this->admin)
            ->test(DatabaseManager::class)
            ->call('exportDatabase');

        $exportPath = $component->get('latestExportPath');

        $this->assertNotNull($exportPath);
        $this->assertStringEndsWith('.sql', $exportPath);
        Storage::disk('local')->assertExists($exportPath);
    }

    public function test_maintenance_command_updates_artisan_output(): void
    {
        Artisan::shouldReceive('call')
            ->once()
            ->with('cache:clear');

        Artisan::shouldReceive('output')
            ->once()
            ->andReturn('Application cache cleared');

        Livewire::actingAs($this->admin)
            ->test(DatabaseManager::class)
            ->call('runMaintenanceCommand', 'cache:clear')
            ->assertSet('artisanOutput', 'Application cache cleared');
    }

    public function test_reset_database_requires_explicit_confirmation(): void
    {
        Artisan::spy();

        Livewire::actingAs($this->admin)
            ->test(DatabaseManager::class)
            ->set('resetConfirmation', 'WRONG')
            ->call('resetDatabase');

        Artisan::shouldNotHaveReceived('call');
    }

    public function test_reset_database_runs_fresh_seed_when_confirmed(): void
    {
        Artisan::spy();

        Livewire::actingAs($this->admin)
            ->test(DatabaseManager::class)
            ->set('resetConfirmation', 'RESET')
            ->call('resetDatabase');

        Artisan::shouldHaveReceived('call')
            ->with('migrate:fresh', [
                '--seed' => true,
                '--force' => true,
            ])
            ->once();

        Artisan::shouldHaveReceived('call')
            ->withArgs(function (string $command, array $arguments = []): bool {
                return in_array($command, ['shield:generate', 'db:seed'], true);
            })
            ->atLeast()
            ->times(1);
    }
}
