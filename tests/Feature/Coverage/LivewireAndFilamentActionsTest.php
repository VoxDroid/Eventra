<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

use App\Filament\Resources\ActivityLogResource;
use App\Filament\Resources\ActivityLogResource\Pages\ListActivityLogs;
use App\Filament\Resources\ActivityLogResource\Pages\ViewActivityLog;
use App\Filament\Resources\Organizations\Pages\EditOrganization;
use App\Filament\Widgets\LatestPendingEventsWidget;
use App\Livewire\EventAttendeeList;
use App\Livewire\EventComments;
use App\Livewire\EventReactions;
use App\Livewire\EventSearch;
use App\Livewire\EventSubmissionWizard;
use App\Livewire\NotificationBell;
use App\Models\Attendee;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Event;
use App\Models\Organization;
use App\Models\User;
use App\Models\Venue;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Livewire;
use Spatie\Activitylog\Models\Activity;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

it('covers EventAttendeeList search, status filter, markAsAttended, and markAsNoShow', function () {
    $event = Event::factory()->create(['status' => 'approved']);
    $u1 = User::factory()->create(['name' => 'Alice Attendee', 'email' => 'alice@eventra.test']);
    $u2 = User::factory()->create(['name' => 'Bob NoShow', 'email' => 'bob@eventra.test']);
    $a1 = Attendee::factory()->create(['event_id' => $event->id, 'user_id' => $u1->id, 'status' => 'registered']);
    $a2 = Attendee::factory()->create(['event_id' => $event->id, 'user_id' => $u2->id, 'status' => 'registered']);

    $this->actingAs($event->organizer);

    Livewire::test(EventAttendeeList::class, ['event' => $event])
        ->set('search', 'Alice')
        ->assertSee('Alice Attendee')
        ->set('search', '')
        ->set('status', 'registered')
        ->call('markAsAttended', $a1->id)
        ->assertDispatched('attendee-updated')
        ->call('markAsNoShow', $a2->id)
        ->assertDispatched('attendee-updated');

    expect($a1->fresh()->status)->toBe('attended')
        ->and($a2->fresh()->status)->toBe('no_show');
});

it('covers EventReactions guest redirect, invalid type, and rate limit', function () {
    $event = Event::factory()->create(['status' => 'approved']);

    Livewire::test(EventReactions::class, ['event' => $event])
        ->call('toggleReaction', 'like')
        ->assertRedirect('/login');

    $user = User::factory()->create();
    $this->actingAs($user);

    Livewire::test(EventReactions::class, ['event' => $event])
        ->call('toggleReaction', 'invalid_reaction_type')
        ->assertOk();

    $key = 'reactions:'.$user->id;
    for ($i = 0; $i < 31; $i++) {
        RateLimiter::hit($key);
    }

    Livewire::test(EventReactions::class, ['event' => $event])
        ->call('toggleReaction', 'like')
        ->assertOk();

    RateLimiter::clear($key);
});

it('covers EventSearch all filter hooks, sorts, and clearFilters', function () {
    $cat = Category::factory()->create();
    $venue = Venue::factory()->create(['status' => 'active']);
    Event::factory()->create([
        'status' => 'approved',
        'category_id' => $cat->id,
        'venue_id' => $venue->id,
        'start_date' => now()->addDays(3),
    ]);

    Livewire::test(EventSearch::class)
        ->set('search', 'test')
        ->set('categoryId', $cat->id)
        ->set('venueId', $venue->id)
        ->set('dateFrom', now()->format('Y-m-d'))
        ->set('dateTo', now()->addDays(10)->format('Y-m-d'))
        ->set('sort', 'oldest')
        ->set('sort', 'upcoming')
        ->call('clearFilters')
        ->assertSet('search', '')
        ->assertSet('categoryId', null);
});

it('covers NotificationBell guest refreshNotifications branch', function () {
    Livewire::test(NotificationBell::class)->assertOk();
});

it('covers EventComments guest, rate limit, reply, edit, delete, and unauthorized branches', function () {
    $event = Event::factory()->create(['status' => 'approved']);
    $author = User::factory()->create();
    $other = User::factory()->create();
    $comment = Comment::factory()->create(['event_id' => $event->id, 'user_id' => $author->id]);

    // Guest redirects
    Livewire::test(EventComments::class, ['event' => $event])
        ->call('postComment')->assertRedirect(route('login'))
        ->call('postReply', $comment->id)->assertRedirect(route('login'))
        ->call('deleteComment', $comment->id)->assertRedirect(route('login'))
        ->call('startEditing', $comment->id)->assertRedirect(route('login'))
        ->call('saveEdit')->assertOk();

    // Unauthorized user cannot edit or delete
    $this->actingAs($other);
    Livewire::test(EventComments::class, ['event' => $event])
        ->call('startEditing', $comment->id)
        ->assertSet('editingCommentId', null)
        ->set('editingCommentId', $comment->id)
        ->set('editingContent', 'Unauthorized edit attempt')
        ->call('saveEdit')
        ->call('deleteComment', $comment->id);

    expect($comment->fresh())->not->toBeNull();

    // Author rate limit on postReply
    $this->actingAs($author);
    $key = 'comments:'.$author->id;
    for ($i = 0; $i < 11; $i++) {
        RateLimiter::hit($key);
    }
    Livewire::test(EventComments::class, ['event' => $event])
        ->set('replyContent', 'A valid reply string')
        ->call('postReply', $comment->id)
        ->assertHasErrors(['replyContent']);
    RateLimiter::clear($key);

    // Author starts editing then deletes the comment being edited
    Livewire::test(EventComments::class, ['event' => $event])
        ->call('setReplyingTo', $comment->id)
        ->call('startEditing', $comment->id)
        ->call('deleteComment', $comment->id)
        ->assertSet('editingCommentId', null);
});

it('covers EventSubmissionWizard custom date/time inputs, malformed dates, previousStep, and validation branches', function () {
    $user = User::factory()->create();
    $cat = Category::factory()->create();
    $venue = Venue::factory()->create(['status' => 'active']);
    $this->actingAs($user);

    Livewire::test(EventSubmissionWizard::class)
        ->set('venue_id', $venue->id)
        ->set('start_date_date', now()->addDays(4)->format('Y-m-d'))
        ->set('start_date_time', '14:00')
        ->set('end_date_date', now()->addDays(4)->format('Y-m-d'))
        ->set('end_date_time', '12:00') // end <= start branch
        ->assertSet('hasConflict', false)
        ->set('start_date_date', '') // blank part branch
        ->set('start_date', '2026-02-31T99:99') // invalid Carbon parse catch branch
        ->set('end_date', '2026-02-31T99:99')
        ->assertSet('hasConflict', false)
        ->set('currentStep', 2)
        ->set('venue_id', $venue->id)
        ->set('start_date', 'not-a-date')
        ->set('end_date', 'also-not-a-date')
        ->call('nextStep')
        ->assertHasErrors(['start_date', 'end_date'])
        ->call('previousStep')
        ->assertSet('currentStep', 1);
});

it('covers Filament LatestPendingEventsWidget approve/deny, EditOrganization assign_member, and ActivityLogResource view/filter', function () {
    $role = Role::firstOrCreate(['name' => 'super_admin']);
    $role->givePermissionTo(Permission::firstOrCreate(['name' => 'ManageOrganizationMembers']));
    $admin = User::factory()->create(['status' => 'active']);
    $admin->assignRole($role);
    $this->actingAs($admin);

    $e1 = Event::factory()->create(['status' => 'pending']);
    $e2 = Event::factory()->create(['status' => 'pending']);

    Livewire::test(LatestPendingEventsWidget::class)
        ->callTableAction('approve', $e1)
        ->callTableAction('deny', $e2, data: ['reason' => 'Missing budget']);

    expect($e1->fresh()->status)->toBe('approved')
        ->and($e2->fresh()->status)->toBe('denied');

    $org = Organization::factory()->create(['status' => 'active']);
    $member = User::factory()->create(['status' => 'active']);
    Livewire::test(EditOrganization::class, ['record' => $org->getRouteKey()])
        ->callAction('add_member', data: ['user_id' => $member->id, 'role' => 'admin']);

    expect($org->members()->where('users.id', $member->id)->exists())->toBeTrue();

    $log = Activity::latest()->first();
    Livewire::test(ListActivityLogs::class)
        ->filterTable('created_at', [
            'from' => now()->subDay()->format('Y-m-d'),
            'until' => now()->addDay()->format('Y-m-d'),
        ])
        ->assertOk();
    Livewire::test(ViewActivityLog::class, ['record' => $log->getRouteKey()])->assertOk();
    expect(ActivityLogResource::form(Schema::make()))->not->toBeNull();
});
