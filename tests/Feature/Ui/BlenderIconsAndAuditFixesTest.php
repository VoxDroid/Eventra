<?php

declare(strict_types=1);

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

use App\Filament\Pages\Reports;
use App\Filament\Pages\Settings;
use App\Filament\Widgets\EventsSummaryChart;
use App\Livewire\EventAttendeeList;
use App\Livewire\EventComments;
use App\Livewire\EventReactions;
use App\Livewire\EventRegistration;
use App\Models\Attendee;
use App\Models\Category;
use App\Models\Event;
use App\Models\User;
use Illuminate\Support\Facades\Blade;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Symfony\Component\HttpKernel\Exception\HttpException;

it('renders the blender-icon Blade component with accessible attributes and ships all 10 128x128 PNGs', function () {
    $icons = [
        'approval',
        'attendees',
        'bell',
        'calendar',
        'events',
        'export',
        'organizations',
        'pending',
        'submit',
        'venues',
    ];

    foreach ($icons as $name) {
        $publicPath = public_path("images/icons/{$name}.png");
        expect(file_exists($publicPath))->toBeTrue();
        $info = getimagesize($publicPath);
        expect($info)->not->toBeFalse()
            ->and($info[0])->toBe(128)
            ->and($info[1])->toBe(128);
    }

    $decorative = Blade::render('<x-blender-icon name="calendar" class="w-5 h-5" />');
    expect($decorative)
        ->toContain('/images/icons/calendar.png')
        ->toContain('ev-icon-2d')
        ->toContain('decoding="async"')
        ->toContain('alt=""')
        ->toContain('aria-hidden="true"')
        ->toContain('width="128"')
        ->toContain('height="128"')
        ->toContain('loading="lazy"');

    $eager = Blade::render('<x-blender-icon name="approval" alt="Approved" :eager="true" />');
    expect($eager)
        ->toContain('alt="Approved"')
        ->toContain('loading="eager"')
        ->not->toContain('aria-hidden="true"');
});

it('renders EventsSummaryChart without querying a missing color column', function () {
    $category = Category::factory()->create(['color_code' => '#C2410C']);
    Event::factory()->create([
        'category_id' => $category->id,
        'status' => 'approved',
        'start_date' => now()->addDays(2),
    ]);

    $widget = new class extends EventsSummaryChart
    {
        public function exposedData(): array
        {
            return $this->getData();
        }
    };

    $data = $widget->exposedData();
    expect($data['datasets'][0]['backgroundColor'])->toContain('#C2410C');
});

it('returns 422 JSON for invalid /calendar/events parameters and includes CSP header', function () {
    $response = $this->get('/calendar/events?category=not-an-int&start=invalid-date');

    $response->assertStatus(422)
        ->assertJsonStructure(['errors'])
        ->assertHeader('Content-Security-Policy');
});

it('enforces RBAC 403 guards on Reports, Settings, EventAttendeeList, and inactive Livewire actions', function () {
    $regular = User::factory()->create(['status' => 'active']);
    $banned = User::factory()->create(['status' => 'banned']);
    $organizer = User::factory()->create(['status' => 'active']);
    $event = Event::factory()->create([
        'user_id' => $organizer->id,
        'status' => 'approved',
        'start_date' => now()->addDays(5),
    ]);

    // Non-admin blocked from Reports and Settings
    $this->actingAs($regular);
    expect(Reports::canAccess())->toBeFalse();
    expect(fn () => (new Reports)->exportEvents())->toThrow(HttpException::class);
    expect(fn () => (new Settings)->save())->toThrow(HttpException::class);

    // Non-owner blocked from EventAttendeeList
    Livewire::actingAs($regular)
        ->test(EventAttendeeList::class, ['event' => $event])
        ->assertForbidden();

    // Banned user blocked from Livewire mutations
    Livewire::actingAs($banned)
        ->test(EventComments::class, ['event' => $event])
        ->set('content', 'Unauthorized comment attempt')
        ->call('postComment')
        ->assertForbidden();

    Livewire::actingAs($banned)
        ->test(EventComments::class, ['event' => $event])
        ->set('replyContent', 'Unauthorized reply attempt')
        ->call('postReply', 1)
        ->assertForbidden();

    Livewire::actingAs($banned)
        ->test(EventRegistration::class, ['event' => $event])
        ->call('register')
        ->assertForbidden();

    Livewire::actingAs($banned)
        ->test(EventReactions::class, ['event' => $event])
        ->call('toggleReaction', 'like')
        ->assertForbidden();

    // Guest cancel is a safe no-op
    auth()->logout();
    Livewire::test(EventRegistration::class, ['event' => $event])
        ->call('cancel')
        ->assertOk();

    // Super admin has Reports access
    $adminRole = Role::firstOrCreate(['name' => 'super_admin']);
    $admin = User::factory()->create();
    $admin->assignRole($adminRole);
    $this->actingAs($admin);
    expect(Reports::canAccess())->toBeTrue();
});

it('maintains byte-for-byte parity for icons, subsetted fonts, and logo between public and docs', function () {
    $icons = [
        'approval',
        'attendees',
        'bell',
        'calendar',
        'events',
        'export',
        'organizations',
        'pending',
        'submit',
        'venues',
    ];

    foreach ($icons as $name) {
        $pub = public_path("images/icons/{$name}.png");
        $doc = base_path("docs/assets/icons/{$name}.png");
        expect(file_exists($doc))->toBeTrue()
            ->and(hash_file('sha256', $pub))->toBe(hash_file('sha256', $doc));
    }

    $fonts = [
        'JetBrainsMonoNerdFont-Regular.woff2',
        'JetBrainsMonoNerdFont-Medium.woff2',
        'JetBrainsMonoNerdFont-SemiBold.woff2',
        'JetBrainsMonoNerdFont-Bold.woff2',
    ];

    foreach ($fonts as $font) {
        $pub = public_path("fonts/jetbrains-mono/{$font}");
        $doc = base_path("docs/assets/fonts/{$font}");
        expect(file_exists($pub))->toBeTrue()
            ->and(file_exists($doc))->toBeTrue()
            ->and(filesize($pub))->toBeLessThan(65536)
            ->and(hash_file('sha256', $pub))->toBe(hash_file('sha256', $doc));
    }

    expect(hash_file('sha256', public_path('logo.png')))
        ->toBe(hash_file('sha256', base_path('docs/assets/logo.png')));
});

it('serves inline SVG Filament avatars with no external ui-avatars CSP dependency', function () {
    $user = User::factory()->create(['name' => 'Vox Admin']);
    expect($user->getFilamentAvatarUrl())->toStartWith('data:image/svg+xml;base64,');

    $response = $this->get('/');
    $csp = (string) $response->headers->get('Content-Security-Policy');
    expect($csp)->not->toContain('ui-avatars.com')
        ->and($csp)->toContain("img-src 'self' data: blob:;");
});

it('rejects traversal, backslash, and non-sql export paths and escapes LIKE wildcards in EventAttendeeList', function () {
    $perm = Permission::firstOrCreate(['name' => 'ManageSettings']);
    $admin = User::factory()->create(['status' => 'active']);
    $admin->givePermissionTo($perm);
    $this->actingAs($admin);

    $page = new Settings;
    foreach ([
        'database-exports/evil.txt',
        'database-exports/sub\\evil.sql',
        'database-exports/../secret.sql',
        'other/export.sql',
    ] as $badPath) {
        $page->latestExportPath = $badPath;
        expect($page->downloadLatestExport())->toBeNull();
    }

    $organizer = User::factory()->create(['status' => 'active']);
    $event = Event::factory()->create([
        'user_id' => $organizer->id,
        'status' => 'approved',
        'start_date' => now()->addDays(4),
    ]);
    $literalUser = User::factory()->create(['name' => '100%_Match', 'email' => 'literal@example.test']);
    $otherUser = User::factory()->create(['name' => 'Regular Attendee', 'email' => 'regular@example.test']);
    Attendee::factory()->create(['event_id' => $event->id, 'user_id' => $literalUser->id]);
    Attendee::factory()->create(['event_id' => $event->id, 'user_id' => $otherUser->id]);

    Livewire::actingAs($organizer)
        ->test(EventAttendeeList::class, ['event' => $event])
        ->set('search', '100%_')
        ->assertSee('100%_Match')
        ->assertDontSee('Regular Attendee');
});
