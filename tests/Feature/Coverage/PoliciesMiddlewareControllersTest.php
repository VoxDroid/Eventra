<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

use App\Http\Middleware\EnsureUserIsNotRestricted;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\Comment;
use App\Models\Event;
use App\Models\Organization;
use App\Models\User;
use App\Models\Venue;
use App\Policies\CommentPolicy;
use App\Policies\EventPolicy;
use App\Policies\RolePolicy;
use App\Policies\UserPolicy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Symfony\Component\HttpFoundation\Response;

it('covers RolePolicy, UserPolicy, EventPolicy, and CommentPolicy across all methods and branches', function () {
    $superAdminRole = Role::firstOrCreate(['name' => 'super_admin']);
    $perms = [
        'ViewAny:Role', 'View:Role', 'Create:Role', 'Update:Role', 'Delete:Role',
        'DeleteAny:Role', 'Restore:Role', 'ForceDelete:Role', 'ForceDeleteAny:Role',
        'RestoreAny:Role', 'Replicate:Role', 'Reorder:Role',
        'view_any_user', 'view_user', 'create_user', 'update_user', 'delete_user',
        'view_any_event', 'view_event', 'create_event', 'update_event', 'delete_event',
        'restore_event', 'force_delete_event',
        'update_comment', 'delete_comment',
    ];
    foreach ($perms as $p) {
        Permission::firstOrCreate(['name' => $p]);
    }
    $superAdminRole->syncPermissions($perms);

    $admin = User::factory()->create();
    $admin->assignRole($superAdminRole);
    $member = User::factory()->create();
    $other = User::factory()->create();

    $rolePolicy = new RolePolicy;
    expect($rolePolicy->viewAny($admin))->toBeTrue()
        ->and($rolePolicy->view($admin, $superAdminRole))->toBeTrue()
        ->and($rolePolicy->create($admin))->toBeTrue()
        ->and($rolePolicy->update($admin, $superAdminRole))->toBeTrue()
        ->and($rolePolicy->delete($admin, $superAdminRole))->toBeTrue()
        ->and($rolePolicy->deleteAny($admin))->toBeTrue()
        ->and($rolePolicy->restore($admin, $superAdminRole))->toBeTrue()
        ->and($rolePolicy->forceDelete($admin, $superAdminRole))->toBeTrue()
        ->and($rolePolicy->forceDeleteAny($admin))->toBeTrue()
        ->and($rolePolicy->restoreAny($admin))->toBeTrue()
        ->and($rolePolicy->replicate($admin, $superAdminRole))->toBeTrue()
        ->and($rolePolicy->reorder($admin))->toBeTrue()
        ->and($rolePolicy->viewAny($member))->toBeFalse();

    $userPolicy = new UserPolicy;
    expect($userPolicy->viewAny($admin))->toBeTrue()
        ->and($userPolicy->viewAny($member))->toBeFalse()
        ->and($userPolicy->view($admin, $other))->toBeTrue()
        ->and($userPolicy->view($member, $member))->toBeTrue()
        ->and($userPolicy->view($member, $other))->toBeFalse()
        ->and($userPolicy->create($admin))->toBeTrue()
        ->and($userPolicy->update($admin, $other))->toBeTrue()
        ->and($userPolicy->update($member, $member))->toBeTrue()
        ->and($userPolicy->update($member, $other))->toBeFalse()
        ->and($userPolicy->delete($admin, $admin))->toBeFalse()
        ->and($userPolicy->delete($admin, $other))->toBeTrue()
        ->and($userPolicy->delete($member, $other))->toBeFalse()
        ->and($userPolicy->canImpersonate($admin))->toBeTrue()
        ->and($userPolicy->canImpersonate($member))->toBeFalse()
        ->and($userPolicy->canBeImpersonated($admin))->toBeFalse()
        ->and($userPolicy->canBeImpersonated($member))->toBeTrue();

    $event = Event::factory()->create(['user_id' => $member->id]);
    $eventPolicy = new EventPolicy;
    expect($eventPolicy->viewAny($admin))->toBeTrue()
        ->and($eventPolicy->view($admin, $event))->toBeTrue()
        ->and($eventPolicy->view($member, $event))->toBeTrue()
        ->and($eventPolicy->view($other, $event))->toBeFalse()
        ->and($eventPolicy->create($admin))->toBeTrue()
        ->and($eventPolicy->update($admin, $event))->toBeTrue()
        ->and($eventPolicy->update($member, $event))->toBeTrue()
        ->and($eventPolicy->update($other, $event))->toBeFalse()
        ->and($eventPolicy->delete($admin, $event))->toBeTrue()
        ->and($eventPolicy->delete($member, $event))->toBeTrue()
        ->and($eventPolicy->delete($other, $event))->toBeFalse()
        ->and($eventPolicy->restore($admin, $event))->toBeTrue()
        ->and($eventPolicy->forceDelete($admin, $event))->toBeTrue();

    $comment = Comment::factory()->create(['user_id' => $member->id, 'event_id' => $event->id]);
    $commentPolicy = new CommentPolicy;
    expect($commentPolicy->viewAny($member))->toBeTrue()
        ->and($commentPolicy->view($member, $comment))->toBeTrue()
        ->and($commentPolicy->create($member))->toBeTrue()
        ->and($commentPolicy->update($admin, $comment))->toBeTrue()
        ->and($commentPolicy->update($member, $comment))->toBeTrue()
        ->and($commentPolicy->update($other, $comment))->toBeFalse()
        ->and($commentPolicy->delete($admin, $comment))->toBeTrue()
        ->and($commentPolicy->delete($member, $comment))->toBeTrue()
        ->and($commentPolicy->delete($other, $comment))->toBeFalse();
});

it('covers EnsureUserIsNotRestricted middleware and VenueController routes', function () {
    $middleware = new EnsureUserIsNotRestricted;
    $active = User::factory()->create(['status' => 'active']);
    Auth::login($active);
    $res = $middleware->handle(Request::create('/events/create'), fn () => new Response('ok', 200));
    expect($res->getStatusCode())->toBe(200);

    $restricted = User::factory()->create(['status' => 'restricted']);
    Auth::login($restricted);
    $res2 = $middleware->handle(Request::create('/events/create'), fn () => new Response('ok', 200));
    expect($res2->getStatusCode())->toBe(302);

    Auth::logout();

    $venue = Venue::factory()->create(['status' => 'active']);
    Event::factory()->create(['venue_id' => $venue->id, 'status' => 'approved']);

    $this->get(route('venues.index'))->assertOk()->assertSee($venue->name);
    $this->get(route('venues.show', $venue->slug))->assertOk()->assertSee($venue->name);
});

it('covers LoginRequest lockout and OrganizationController show and request branches', function () {
    $req = LoginRequest::create('/login', 'POST', ['email' => 'locked@example.com', 'password' => 'wrong']);
    $key = $req->throttleKey();
    for ($i = 0; $i < 16; $i++) {
        RateLimiter::hit($key);
    }

    expect(fn () => $req->ensureIsNotRateLimited())->toThrow(ValidationException::class);
    RateLimiter::clear($key);

    $org = Organization::factory()->create(['status' => 'active']);
    Event::factory()->create(['organization_id' => $org->id, 'status' => 'approved']);
    $this->get(route('organizations.show', $org->slug))->assertOk()->assertSee($org->name);
});
