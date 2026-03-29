<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace Tests\Feature\Admin;

use App\Filament\Resources\Users\Pages\ListUsers;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class UserManagementTest extends TestCase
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

        $this->admin = User::factory()->create();
        $this->admin->assignRole('super_admin');
    }

    public function test_admin_can_ban_user(): void
    {
        $user = User::factory()->create(['status' => 'active']);

        Livewire::actingAs($this->admin)
            ->test(ListUsers::class)
            ->callTableAction('ban', $user)
            ->assertHasNoTableActionErrors();

        $this->assertEquals('banned', $user->refresh()->status);
    }

    public function test_admin_can_unban_user(): void
    {
        $user = User::factory()->create(['status' => 'banned']);

        Livewire::actingAs($this->admin)
            ->test(ListUsers::class)
            ->callTableAction('unban', $user)
            ->assertHasNoTableActionErrors();

        $this->assertEquals('active', $user->refresh()->status);
    }

    public function test_admin_can_restrict_user(): void
    {
        $user = User::factory()->create(['status' => 'active']);

        Livewire::actingAs($this->admin)
            ->test(ListUsers::class)
            ->callTableAction('restrict', $user)
            ->assertHasNoTableActionErrors();

        $this->assertEquals('restricted', $user->refresh()->status);
    }

    public function test_admin_can_unrestrict_user(): void
    {
        $user = User::factory()->create(['status' => 'restricted']);

        Livewire::actingAs($this->admin)
            ->test(ListUsers::class)
            ->callTableAction('unrestrict', $user)
            ->assertHasNoTableActionErrors();

        $this->assertEquals('active', $user->refresh()->status);
    }
}
