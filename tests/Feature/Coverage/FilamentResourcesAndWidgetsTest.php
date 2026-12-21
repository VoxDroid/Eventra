<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

use App\Filament\Pages\Reports;
use App\Filament\Resources\ActivityLogResource;
use App\Filament\Resources\ActivityLogResource\Pages\ListActivityLogs;
use App\Filament\Resources\Categories\CategoryResource;
use App\Filament\Resources\Categories\Pages\CreateCategory;
use App\Filament\Resources\Categories\Pages\EditCategory;
use App\Filament\Resources\Categories\Pages\ListCategories;
use App\Filament\Resources\Comments\CommentResource;
use App\Filament\Resources\Comments\Pages\EditComment;
use App\Filament\Resources\Comments\Pages\ListComments;
use App\Filament\Resources\Events\EventResource;
use App\Filament\Resources\Events\Pages\EditEvent;
use App\Filament\Resources\Organizations\OrganizationResource;
use App\Filament\Resources\Organizations\Pages\EditOrganization;
use App\Filament\Resources\Organizations\Pages\ListOrganizations;
use App\Filament\Resources\Users\Pages\EditUser;
use App\Filament\Resources\Users\Pages\ViewUser;
use App\Filament\Resources\Users\UserResource;
use App\Filament\Resources\Venues\Pages\EditVenue;
use App\Filament\Resources\Venues\Pages\ListVenues;
use App\Filament\Resources\Venues\VenueResource;
use App\Filament\Widgets\EventsSummaryChart;
use App\Filament\Widgets\EventTrendChartWidget;
use App\Filament\Widgets\LatestPendingEventsWidget;
use App\Filament\Widgets\StatsOverviewWidget;
use App\Filament\Widgets\UserActivityChart;
use App\Filament\Widgets\UserRegistrationsWidget;
use App\Filament\Widgets\VenueUsageChart;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Event;
use App\Models\Organization;
use App\Models\User;
use App\Models\Venue;
use Livewire\Livewire;
use Spatie\Activitylog\Models\Activity;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

beforeEach(function () {
    $role = Role::firstOrCreate(['name' => 'super_admin']);
    $perm = Permission::firstOrCreate(['name' => 'ExportReports']);
    $role->givePermissionTo($perm);

    $this->admin = User::factory()->create(['status' => 'active']);
    $this->admin->assignRole($role);
    $this->actingAs($this->admin);
});

it('renders all 7 Filament dashboard and analytics widgets', function () {
    $venue = Venue::factory()->create(['status' => 'active']);
    $category = Category::factory()->create();
    $pending = Event::factory()->create([
        'status' => 'pending',
        'venue_id' => $venue->id,
        'category_id' => $category->id,
    ]);
    Event::factory()->create([
        'status' => 'approved',
        'venue_id' => $venue->id,
        'category_id' => $category->id,
    ]);

    Livewire::test(StatsOverviewWidget::class)->assertOk();
    Livewire::test(EventTrendChartWidget::class)->assertOk();
    Livewire::test(EventsSummaryChart::class)->assertOk();
    Livewire::test(UserActivityChart::class)->assertOk();
    Livewire::test(UserRegistrationsWidget::class)->assertOk();
    Livewire::test(VenueUsageChart::class)->assertOk();

    Livewire::test(LatestPendingEventsWidget::class)
        ->assertOk()
        ->assertCanSeeTableRecords([$pending]);
});

it('enforces Reports page authorization and streams CSV exports for events and users', function () {
    $regular = User::factory()->create(['status' => 'active']);
    $this->actingAs($regular);
    Livewire::test(Reports::class)->assertForbidden();

    $this->actingAs($this->admin);
    Event::factory()->create(['status' => 'approved']);

    $component = Livewire::test(Reports::class)->assertOk();
    $component->callAction('export_events')->assertOk();
    $component->callAction('export_users')->assertOk();

    // Execute stream callbacks directly to cover every fputcsv line
    $page = new Reports;
    ob_start();
    $page->exportEvents()->sendContent();
    $eventsCsv = ob_get_clean();
    expect($eventsCsv)->toContain('ID,Title,Organizer');

    ob_start();
    $page->exportUsers()->sendContent();
    $usersCsv = ob_get_clean();
    expect($usersCsv)->toContain('ID,Name,Email');
});

it('renders and exercises all Filament resource list, edit, and view pages', function () {
    $category = Category::factory()->create();
    $venue = Venue::factory()->create(['status' => 'active']);
    $org = Organization::factory()->create(['status' => 'active']);
    $event = Event::factory()->create([
        'category_id' => $category->id,
        'venue_id' => $venue->id,
        'organization_id' => $org->id,
        'status' => 'pending',
    ]);
    $comment = Comment::factory()->create(['event_id' => $event->id, 'is_hidden' => true]);
    $targetUser = User::factory()->create(['status' => 'active']);
    activity()->performedOn($event)->causedBy($this->admin)->log('tested');

    // Categories
    Livewire::test(ListCategories::class)->assertOk()->assertCanSeeTableRecords([$category]);
    Livewire::test(CreateCategory::class)->assertOk();
    Livewire::test(EditCategory::class, ['record' => $category->getRouteKey()])->assertOk();
    expect(CategoryResource::getRelations())->toBeArray();

    // Venues
    Livewire::test(ListVenues::class)->assertOk()->assertCanSeeTableRecords([$venue]);
    Livewire::test(EditVenue::class, ['record' => $venue->getRouteKey()])->assertOk();
    expect(VenueResource::getRelations())->toBeArray();

    // Organizations
    Livewire::test(ListOrganizations::class)->assertOk()->assertCanSeeTableRecords([$org]);
    Livewire::test(EditOrganization::class, ['record' => $org->getRouteKey()])->assertOk();
    expect(OrganizationResource::getRelations())->toBeArray();

    // Events
    Livewire::test(EditEvent::class, ['record' => $event->getRouteKey()])->assertOk();
    expect(EventResource::getRelations())->toBeArray()
        ->and(EventResource::getRecordRouteBindingEloquentQuery())->not->toBeNull();

    // Comments
    Livewire::test(ListComments::class)->assertOk()->assertCanSeeTableRecords([$comment]);
    Livewire::test(EditComment::class, ['record' => $comment->getRouteKey()])->assertOk();
    expect(CommentResource::getRelations())->toBeArray()
        ->and(CommentResource::getRecordRouteBindingEloquentQuery())->not->toBeNull();

    // Users
    Livewire::test(ViewUser::class, ['record' => $targetUser->getRouteKey()])->assertOk();
    Livewire::test(EditUser::class, ['record' => $targetUser->getRouteKey()])->assertOk();
    expect(UserResource::getRelations())->toBeArray();

    // Activity Logs
    Livewire::test(ListActivityLogs::class)->assertOk();
    expect(ActivityLogResource::getPages())->toHaveKeys(['index', 'view']);
});
