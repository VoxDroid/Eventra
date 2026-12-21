<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

use App\Filament\Pages\Settings;
use App\Filament\Resources\Users\Pages\ListUsers;
use App\Filament\Resources\Users\Pages\ViewUser;
use App\Filament\Resources\Venues\Pages\ListVenues;
use App\Models\Event;
use App\Models\Organization;
use App\Models\Setting;
use App\Models\User;
use App\Models\Venue;
use App\Providers\AppServiceProvider;
use App\Services\DatabaseProvisioner;
use Filament\Panel;
use Illuminate\Console\Events\CommandStarting;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Symfony\Component\Console\Input\ArrayInput;
use Symfony\Component\Console\Output\BufferedOutput;

it('covers remaining tiny controller, model, observer, and Filament table/infolist branches', function () {
    $role = Role::firstOrCreate(['name' => 'super_admin']);
    $admin = User::factory()->create(['status' => 'active']);
    $admin->assignRole($role);
    $this->actingAs($admin);

    // UserInfolist status colors (restricted, banned) & UsersTable impersonate action
    $restricted = User::factory()->create(['status' => 'restricted']);
    $banned = User::factory()->create(['status' => 'banned']);
    Livewire::test(ViewUser::class, ['record' => $restricted->getRouteKey()])->assertOk();
    Livewire::test(ViewUser::class, ['record' => $banned->getRouteKey()])->assertOk();
    Livewire::test(ListUsers::class)->callTableAction('impersonate', $restricted);
    $admin->leaveImpersonation();
    $this->actingAs($admin);

    // VenuesTable inactive & maintenance status colors
    Venue::factory()->create(['status' => 'inactive']);
    Venue::factory()->create(['status' => 'maintenance']);
    Livewire::test(ListVenues::class)->assertOk();

    // EmailVerificationController already-verified verify & store branches
    $verifiedUser = User::factory()->create(['email_verified_at' => now()]);
    $this->actingAs($verifiedUser);
    $verifyUrl = URL::temporarySignedRoute('verification.verify', now()->addMinutes(60), [
        'id' => $verifiedUser->id,
        'hash' => sha1($verifiedUser->email),
    ]);
    $this->get($verifyUrl)->assertRedirect(route('welcome', absolute: false).'?verified=1');
    $this->post(route('verification.send'))->assertRedirect(route('welcome', absolute: false));

    // LoginController forgot password form & non-active (restricted) login
    auth()->logout();
    $this->get(route('password.request'))->assertOk();
    $restrictedLogin = User::factory()->create(['status' => 'restricted', 'password' => bcrypt('password123')]);
    $this->post('/login', ['email' => $restrictedLogin->email, 'password' => 'password123'])
        ->assertSessionHasErrors('email');

    // EventController banner SEO branch + 403 update/destroy
    $owner = User::factory()->create(['status' => 'active']);
    $other = User::factory()->create(['status' => 'active']);
    $event = Event::factory()->create(['user_id' => $owner->id, 'status' => 'approved']);
    Storage::fake('public');
    $event->addMedia(UploadedFile::fake()->image('banner.jpg', 800, 400))->toMediaCollection('banner');
    $this->get(route('events.show', $event->slug))->assertOk();

    $this->actingAs($other);
    $this->patch(route('events.update', $event->slug), ['title' => 'Nope'])->assertForbidden();
    $this->delete(route('events.destroy', $event->slug))->assertForbidden();

    // OrganizationController index + duplicate slug collision loop
    $existingOrg = Organization::factory()->create(['name' => 'Alpha Guild', 'slug' => 'alpha-guild', 'status' => 'active']);
    $this->get(route('organizations.index'))->assertOk()->assertSee('Alpha Guild');
    $this->actingAs($owner);
    $this->post('/organizations/request', [
        'name' => 'Alpha-Guild',
        'description' => 'A second guild with the exact same name for slug uniqueness testing.',
        'email' => 'alpha2@eventra.test',
    ])->assertRedirect();
    expect(Organization::where('slug', 'alpha-guild-2')->exists())->toBeTrue();

    // Models tiny lines: Event::cancelled(), Setting::get(integer), User::canAccessPanel(banned) & reactions()
    expect(Event::cancelled()->count())->toBeInt();
    Setting::set('int_setting_test', 42, 'integer');
    expect(Setting::get('int_setting_test'))->toBe(42);
    expect($banned->canAccessPanel(Panel::make()))->toBeFalse();
    expect($owner->reactions())->not->toBeNull();

    // EventObserver empty slug auto-generation
    $noSlugEvent = Event::factory()->create(['slug' => '']);
    expect($noSlugEvent->slug)->not->toBeEmpty();

    // AppServiceProvider CommandStarting migrate & non-migrate listener
    DatabaseProvisioner::resetBootstrapState();
    event(new CommandStarting('about', new ArrayInput([]), new BufferedOutput));
    event(new CommandStarting('migrate:status', new ArrayInput([]), new BufferedOutput));
});

it('covers Settings page remaining helper and error branches', function () {
    $role = Role::firstOrCreate(['name' => 'super_admin']);
    $admin = User::factory()->create(['status' => 'active']);
    $admin->assignRole($role);
    $this->actingAs($admin);

    $page = new Settings;

    // Test sqlEncodeValue for null, bool, int/float, string via Reflection
    $pdo = DB::connection()->getPdo();
    $refEncode = new ReflectionMethod($page, 'sqlEncodeValue');
    expect($refEncode->invoke($page, null, $pdo))->toBe('NULL')
        ->and($refEncode->invoke($page, true, $pdo))->toBe('1')
        ->and($refEncode->invoke($page, false, $pdo))->toBe('0')
        ->and($refEncode->invoke($page, 123, $pdo))->toBe('123')
        ->and($refEncode->invoke($page, "O'Reilly", $pdo))->toContain('Reilly');

    // Test listExportableTables & getCreateTableStatement on sqlite + unknown driver
    $refTables = new ReflectionMethod($page, 'listExportableTables');
    $tables = $refTables->invoke($page, 'sqlite', ':memory:');
    expect($tables)->toBeArray()->not->toBeEmpty();
    expect($refTables->invoke($page, 'unknown_driver', 'db'))->toBeArray();

    $refCreate = new ReflectionMethod($page, 'getCreateTableStatement');
    expect($refCreate->invoke($page, 'users', 'sqlite'))->toContain('CREATE TABLE')
        ->and($refCreate->invoke($page, 'users', 'unknown_driver'))->toBeNull();

    // Test setForeignKeyChecks toggle
    $refFk = new ReflectionMethod($page, 'setForeignKeyChecks');
    $refFk->invoke($page, false);
    $refFk->invoke($page, true);

    // Test findLatestExportPath with multiple files (hits usort comparator)
    Storage::fake('local');
    Storage::disk('local')->put('database-exports/export_1.sql', '-- 1');
    Storage::disk('local')->put('database-exports/export_2.sql', '-- 2');
    $refFind = new ReflectionMethod($page, 'findLatestExportPath');
    expect($refFind->invoke($page))->toContain('database-exports/');

    // Test maintenance_mode true then immediately back to false so app stays up
    $page->data = [
        'system_name' => 'Eventra',
        'contact_email' => 'ops@eventra.test',
        'allow_submissions' => true,
        'require_email_verification' => true,
        'max_event_duration' => 48,
        'maintenance_mode' => true,
    ];
    $page->save();
    $page->data['maintenance_mode'] = false;
    $page->save();
    expect(app()->isDownForMaintenance())->toBeFalse();
});
