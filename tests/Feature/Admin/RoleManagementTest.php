<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace Tests\Feature\Admin;

use App\Models\User;
use BezhanSalleh\FilamentShield\Resources\Roles\Pages\CreateRole;
use BezhanSalleh\FilamentShield\Resources\Roles\Pages\EditRole;
use BezhanSalleh\FilamentShield\Resources\Roles\Pages\ListRoles;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class RoleManagementTest extends TestCase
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

    public function test_admin_can_view_roles_list(): void
    {
        Livewire::actingAs($this->admin)
            ->test(ListRoles::class)
            ->assertStatus(200)
            ->assertSee('Super Admin');
    }

    public function test_admin_can_create_new_role(): void
    {
        Livewire::actingAs($this->admin)
            ->test(CreateRole::class)
            ->fillForm([
                'name' => 'moderator',
                'guard_name' => 'web',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('roles', ['name' => 'moderator']);
    }

    public function test_admin_can_update_role_name(): void
    {
        $role = Role::create(['name' => 'editor', 'guard_name' => 'web']);

        Livewire::actingAs($this->admin)
            ->test(EditRole::class, ['record' => $role->id])
            ->fillForm([
                'name' => 'senior_editor',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertEquals('senior_editor', $role->refresh()->name);
    }

    public function test_admin_can_delete_role(): void
    {
        $role = Role::create(['name' => 'temp_role', 'guard_name' => 'web']);

        Livewire::actingAs($this->admin)
            ->test(ListRoles::class)
            ->callTableAction('delete', $role)
            ->assertHasNoTableActionErrors();

        $this->assertModelMissing($role);
    }
}
