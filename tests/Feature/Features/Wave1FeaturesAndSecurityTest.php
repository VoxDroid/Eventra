<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

use App\Filament\Pages\Reports;
use App\Livewire\NotificationBell;
use App\Models\Attendee;
use App\Models\Category;
use App\Models\Event;
use App\Models\Organization;
use App\Models\User;
use App\Models\Venue;
use App\Services\IcsExportService;
use App\Services\VenueConflictService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);
    Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
    Role::firstOrCreate(['name' => 'member', 'guard_name' => 'web']);
});

it('builds RFC 5545 iCalendar output and escapes reserved characters', function () {
    $ics = app(IcsExportService::class);
    $escaped = $ics->escapeText("Line 1\r\nLine 2; a, b\\c");
    expect($escaped)->toBe('Line 1\nLine 2\; a\, b\\\\c');

    $organizer = User::factory()->create();
    $venue = Venue::factory()->create(['name' => 'Hall A, North']);
    $category = Category::factory()->create();
    $event = Event::factory()->create([
        'user_id' => $organizer->id,
        'venue_id' => $venue->id,
        'category_id' => $category->id,
        'title' => 'Summit; 2026',
        'content' => '<p>Details here</p>',
        'status' => 'approved',
        'start_date' => now()->addDays(2),
        'end_date' => null,
    ]);

    $calendar = $ics->buildCalendar(collect([$event]), 'Eventra Feed');
    expect($calendar)
        ->toContain('BEGIN:VCALENDAR')
        ->toContain('X-WR-CALNAME:Eventra Feed')
        ->toContain('SUMMARY:Summit\; 2026')
        ->toContain('LOCATION:Hall A\, North')
        ->toContain('END:VCALENDAR');
});

it('serves single event .ics download and public calendar .ics feed', function () {
    $organizer = User::factory()->create();
    $venue = Venue::factory()->create();
    $category = Category::factory()->create();
    $approved = Event::factory()->create([
        'user_id' => $organizer->id,
        'venue_id' => $venue->id,
        'category_id' => $category->id,
        'title' => 'Approved Event',
        'status' => 'approved',
        'start_date' => now()->addDays(3),
        'end_date' => now()->addDays(3)->addHours(2),
    ]);
    $pending = Event::factory()->create([
        'user_id' => $organizer->id,
        'venue_id' => $venue->id,
        'category_id' => $category->id,
        'title' => 'Pending Secret Event',
        'status' => 'pending',
        'start_date' => now()->addDays(4),
        'end_date' => now()->addDays(4)->addHours(2),
    ]);

    $this->get(route('events.ics', $approved->slug))
        ->assertOk()
        ->assertHeader('content-type', 'text/calendar; charset=UTF-8')
        ->assertSee('SUMMARY:Approved Event', false);

    $this->get(route('events.ics', $pending->slug))->assertNotFound();
    $other = User::factory()->create(['email_verified_at' => now()]);
    $this->actingAs($other)->get(route('events.ics', $pending->slug))->assertNotFound();
    $this->actingAs($organizer)->get(route('events.ics', $pending->slug))->assertOk();
    $admin = User::factory()->create(['email_verified_at' => now()]);
    $admin->assignRole('admin');
    $this->actingAs($admin)->get(route('events.ics', $pending->slug))->assertOk();

    $this->get(route('calendar.feed', ['category_id' => $category->id, 'venue_id' => $venue->id]))
        ->assertOk()
        ->assertHeader('content-type', 'text/calendar; charset=UTF-8')
        ->assertSee('SUMMARY:Approved Event', false)
        ->assertDontSee('Pending Secret Event', false);
});

it('exports attendee CSV with authorization and formula neutralization', function () {
    $owner = User::factory()->create(['email_verified_at' => now()]);
    $other = User::factory()->create(['email_verified_at' => now()]);
    $attendeeUser = User::factory()->create(['name' => '=HYPERLINK("http://evil")', 'email' => '+bad@example.com']);
    $venue = Venue::factory()->create();
    $category = Category::factory()->create();
    $event = Event::factory()->create([
        'user_id' => $owner->id,
        'venue_id' => $venue->id,
        'category_id' => $category->id,
        'status' => 'approved',
    ]);
    Attendee::create([
        'event_id' => $event->id,
        'user_id' => $attendeeUser->id,
        'status' => 'registered',
    ]);

    $this->actingAs($other)
        ->get(route('events.attendees.export', $event->slug))
        ->assertForbidden();

    $response = $this->actingAs($owner)
        ->get(route('events.attendees.export', ['event' => $event->slug, 'status' => 'registered']))
        ->assertOk()
        ->assertHeader('x-content-type-options', 'nosniff');

    $csv = $response->streamedContent();
    expect($csv)->toContain("'=HYPERLINK");
    expect($csv)->toContain("'+bad@example.com");
});

it('applies SecurityHeaders middleware and blocks inactive organizations', function () {
    $this->get('/')
        ->assertOk()
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('X-Frame-Options', 'DENY')
        ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');

    $inactiveOrg = Organization::factory()->create(['status' => 'pending']);
    $this->get(route('organizations.show', $inactiveOrg->slug))->assertNotFound();
});

it('prevents venue conflict when updating an event to overlap another booking', function () {
    $owner = User::factory()->create(['email_verified_at' => now()]);
    $venue = Venue::factory()->create();
    $category = Category::factory()->create();

    Event::factory()->create([
        'user_id' => $owner->id,
        'venue_id' => $venue->id,
        'category_id' => $category->id,
        'status' => 'approved',
        'start_date' => now()->addDays(10)->setTime(10, 0),
        'end_date' => now()->addDays(10)->setTime(12, 0),
    ]);

    $second = Event::factory()->create([
        'user_id' => $owner->id,
        'venue_id' => $venue->id,
        'category_id' => $category->id,
        'status' => 'approved',
        'start_date' => now()->addDays(11)->setTime(10, 0),
        'end_date' => now()->addDays(11)->setTime(12, 0),
    ]);

    $this->actingAs($owner)
        ->patch(route('events.update', $second->slug), [
            'title' => $second->title,
            'start_date' => now()->addDays(10)->setTime(11, 0)->toDateTimeString(),
            'end_date' => now()->addDays(10)->setTime(13, 0)->toDateTimeString(),
        ])
        ->assertSessionHasErrors('venue_id');

    $service = app(VenueConflictService::class);
    $openEnded = Event::factory()->create([
        'user_id' => $owner->id,
        'venue_id' => $venue->id,
        'category_id' => $category->id,
        'status' => 'approved',
        'start_date' => now()->addDays(15)->setTime(9, 0),
        'end_date' => null,
    ]);
    expect($service->hasConflict(
        $venue->id,
        now()->addDays(15)->setTime(10, 0),
        now()->addDays(15)->setTime(11, 0),
    ))->toBeTrue();
    expect($openEnded->id)->toBeGreaterThan(0);
});

it('handles multi-word UTF-8 avatar initials and calendar filters', function () {
    $user = User::factory()->create(['name' => 'Élodie Marie Dupont']);
    $svg = base64_decode(str_replace('data:image/svg+xml;base64,', '', $user->getAvatarUrl()));
    expect($svg)->toContain('ÉM');

    $this->getJson(route('calendar.events', [
        'start' => now()->toDateString(),
        'end' => now()->addYears(2)->toDateString(),
    ]))->assertOk();

    $admin = User::factory()->create(['email_verified_at' => now()]);
    $admin->assignRole('admin');
    $this->actingAs($admin)
        ->getJson(route('calendar.events', [
            'start' => now()->toDateString(),
            'end' => now()->addDays(30)->toDateString(),
        ]))
        ->assertOk();
});

it('covers remaining Wave 1 branches across reports, calendar, reactions, notifications, security headers, and user helpers', function () {
    // 1. Reports CSV formula neutralization branch
    $superAdminRole = Role::firstOrCreate(['name' => 'super_admin']);
    $reportAdmin = User::factory()->create();
    $reportAdmin->assignRole($superAdminRole);
    $this->actingAs($reportAdmin);
    $superAdmin = User::factory()->create(['name' => '=CMD', 'email_verified_at' => now()]);
    $superAdmin->assignRole('super_admin');
    $reports = new Reports;
    ob_start();
    $reports->exportUsers()->sendContent();
    $csv = (string) ob_get_clean();
    expect($csv)->toContain("'=CMD");

    // 2. CalendarController::events() category_id and venue_id filters
    $category = Category::factory()->create();
    $venue = Venue::factory()->create();
    $this->getJson(route('calendar.events', [
        'start' => now()->toDateString(),
        'end' => now()->addDays(30)->toDateString(),
        'category_id' => $category->id,
        'venue_id' => $venue->id,
    ]))->assertOk();

    // 3. EventController::update() conflict redirect branch (all required fields)
    $owner = User::factory()->create(['email_verified_at' => now()]);
    Event::factory()->create([
        'user_id' => $owner->id,
        'venue_id' => $venue->id,
        'category_id' => $category->id,
        'status' => 'approved',
        'start_date' => now()->addDays(20)->setTime(10, 0),
        'end_date' => now()->addDays(20)->setTime(12, 0),
    ]);
    $second = Event::factory()->create([
        'user_id' => $owner->id,
        'venue_id' => $venue->id,
        'category_id' => $category->id,
        'status' => 'approved',
        'start_date' => now()->addDays(21)->setTime(10, 0),
        'end_date' => now()->addDays(21)->setTime(12, 0),
    ]);
    $this->actingAs($owner)
        ->patch(route('events.update', $second->slug), [
            'title' => $second->title,
            'category_id' => $category->id,
            'venue_id' => $venue->id,
            'content' => 'Updated event body',
            'start_date' => now()->addDays(20)->setTime(11, 0)->toDateTimeString(),
            'end_date' => now()->addDays(20)->setTime(13, 0)->toDateTimeString(),
        ])
        ->assertSessionHasErrors('start_date');

    // 4. OrganizationController::show() pending org visible to member
    $pendingOrg = Organization::factory()->create(['status' => 'pending']);
    $pendingOrg->members()->attach($owner->id, ['role' => 'owner']);
    $this->actingAs($owner)
        ->get(route('organizations.show', $pendingOrg->slug))
        ->assertOk();

    // 5. ReactionController 429 rate-limit branch
    $key = 'reactions:'.$owner->id;
    RateLimiter::clear($key);
    for ($i = 0; $i < 35; $i++) {
        RateLimiter::hit($key, 60);
    }
    $this->actingAs($owner)
        ->postJson(route('events.reactions.toggle', $second->slug), ['type' => 'like'])
        ->assertStatus(429);
    RateLimiter::clear($key);

    // 6. SecurityHeaders HSTS branch on HTTPS request
    $this->get('https://localhost/')
        ->assertOk()
        ->assertHeader('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');

    // 7. NotificationBell guest markAsRead / markAllAsRead early return
    Auth::logout();
    $bell = new NotificationBell;
    $bell->markAsRead('non-existent');
    $bell->markAllAsRead();

    // 8. User impersonation helpers + getAvatarUrl() whitespace/media branches
    expect($superAdmin->canImpersonate())->toBeTrue();
    expect($superAdmin->canBeImpersonated())->toBeFalse();
    expect($owner->canImpersonate())->toBeFalse();
    expect($owner->canBeImpersonated())->toBeTrue();

    $blankUser = User::factory()->create(['name' => '   ']);
    $blankSvg = base64_decode(str_replace('data:image/svg+xml;base64,', '', $blankUser->getAvatarUrl()));
    expect($blankSvg)->toContain('EV');

    Storage::fake('public');
    $mediaUser = User::factory()->create(['name' => 'Media User']);
    $mediaUser->addMedia(UploadedFile::fake()->image('avatar.png', 100, 100))
        ->toMediaCollection('avatars', 'public');
    expect($mediaUser->getAvatarUrl())->toBeString()->not->toStartWith('data:image/svg+xml');
});
