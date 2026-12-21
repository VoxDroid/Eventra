<?php

declare(strict_types=1);

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

use App\Filament\Pages\Settings;
use App\Filament\Resources\Categories\Pages\CreateCategory;
use App\Filament\Resources\Comments\Pages\ListComments;
use App\Filament\Resources\Events\Pages\CreateEvent;
use App\Filament\Resources\Events\Pages\ListEvents;
use App\Filament\Resources\Organizations\Pages\CreateOrganization;
use App\Filament\Resources\Organizations\Pages\ListOrganizations;
use App\Filament\Resources\Users\Pages\CreateUser;
use App\Filament\Resources\Users\Pages\EditUser;
use App\Filament\Resources\Users\Pages\ListUsers;
use App\Filament\Resources\Users\Pages\ViewUser;
use App\Filament\Resources\Venues\Pages\CreateVenue;
use App\Filament\Resources\Venues\Pages\ListVenues;
use App\Models\Comment;
use App\Models\Event;
use App\Models\Organization;
use App\Models\User;
use App\Models\Venue;
use App\Providers\TelescopeServiceProvider;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;

it('covers Filament form slug closures, table actions, filters, status colors, and Horizon/Telescope gates', function () {
    $role = Role::firstOrCreate(['name' => 'super_admin']);
    $admin = User::factory()->create(['status' => 'active']);
    $admin->assignRole($role);
    $this->actingAs($admin);

    // Horizon & Telescope gates (invoke gate() explicitly so closure registers in testing env too)
    $telescopeProvider = new class(app()) extends TelescopeServiceProvider
    {
        public function registerGate(): void
        {
            $this->gate();
        }
    };
    $telescopeProvider->registerGate();

    $regular = User::factory()->create(['status' => 'active']);
    expect(Gate::forUser($regular)->allows('viewHorizon'))->toBeFalse();
    expect(Gate::forUser($regular)->allows('viewTelescope'))->toBeFalse();

    // Form live afterStateUpdated slug closures
    Livewire::test(CreateCategory::class)
        ->fillForm(['name' => 'Closure Category'])
        ->assertFormSet(['slug' => 'closure-category']);

    Livewire::test(CreateEvent::class)
        ->fillForm(['title' => 'Closure Event Title'])
        ->assertFormSet(['slug' => 'closure-event-title']);

    Livewire::test(CreateOrganization::class)
        ->fillForm(['name' => 'Closure Org'])
        ->assertFormSet(['slug' => 'closure-org']);

    Livewire::test(CreateVenue::class)
        ->fillForm(['name' => 'Closure Venue'])
        ->assertFormSet(['slug' => 'closure-venue']);

    // UserForm password dehydrated / dehydrateStateUsing closures
    Livewire::test(CreateUser::class)
        ->fillForm([
            'name' => 'Created Closure User',
            'username' => 'created_closure_user',
            'email' => 'created_closure@example.com',
            'password' => 'SecretPass123!',
            'status' => 'active',
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $createdUser = User::where('email', 'created_closure@example.com')->firstOrFail();
    Livewire::test(EditUser::class, ['record' => $createdUser->getRouteKey()])
        ->fillForm([
            'name' => 'Updated Closure User',
            'password' => '',
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    // CommentsTable parent_id (top-level + reply) and is_hidden true/false filters
    $event = Event::factory()->create([
        'status' => 'approved',
        'is_featured' => true,
        'end_date' => null,
    ]);
    $parentComment = Comment::factory()->create([
        'event_id' => $event->id,
        'parent_id' => null,
        'is_hidden' => false,
    ]);
    Comment::factory()->create([
        'event_id' => $event->id,
        'parent_id' => $parentComment->id,
        'is_hidden' => true,
    ]);

    Livewire::test(ListComments::class)
        ->assertOk()
        ->filterTable('is_hidden', true)
        ->assertOk()
        ->filterTable('is_hidden', false)
        ->assertOk();

    // EventsTable unfeature action + all status colors including null end_date
    foreach (['approved', 'pending', 'denied', 'cancelled'] as $status) {
        Event::factory()->create(['status' => $status]);
    }
    Livewire::test(ListEvents::class)
        ->callTableAction('unfeature', $event)
        ->assertOk();
    expect($event->fresh()->is_featured)->toBeFalse();

    // OrganizationsTable approve action
    $pendingOrg = Organization::factory()->create(['status' => 'pending']);
    Livewire::test(ListOrganizations::class)
        ->callTableAction('approve', $pendingOrg)
        ->assertOk();
    expect($pendingOrg->fresh()->status)->toBe('active');

    // UsersTable & UserInfolist status colors
    $restricted = User::factory()->create(['status' => 'restricted']);
    $banned = User::factory()->create(['status' => 'banned']);
    Livewire::test(ListUsers::class)->assertOk();
    Livewire::test(ViewUser::class, ['record' => $restricted->getRouteKey()])->assertOk();
    Livewire::test(ViewUser::class, ['record' => $banned->getRouteKey()])->assertOk();

    // VenuesTable status colors
    Venue::factory()->create(['status' => 'active']);
    Venue::factory()->create(['status' => 'inactive']);
    Venue::factory()->create(['status' => 'maintenance']);
    Livewire::test(ListVenues::class)->assertOk();
});

it('covers ensureDefaultAdminAccess configured and fallback password branches', function () {
    $page = new Settings;
    $ref = new ReflectionMethod($page, 'ensureDefaultAdminAccess');
    $ref->setAccessible(true);

    config(['app.default_admin_password' => 'ConfiguredSecret123!']);
    $ref->invoke($page);
    $admin = User::where('email', 'admin@eventra.local')->firstOrFail();
    expect(Hash::check('ConfiguredSecret123!', $admin->password))->toBeTrue();

    config(['app.default_admin_password' => '']);
    $ref->invoke($page);
    $admin->refresh();
    expect(Hash::check('ConfiguredSecret123!', $admin->password))->toBeFalse();

    config(['app.default_admin_password' => null]);
    $ref->invoke($page);
    expect(User::where('email', 'admin@eventra.local')->exists())->toBeTrue();
});
