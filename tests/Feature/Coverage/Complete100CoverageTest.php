<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

use App\Filament\Pages\Settings;
use App\Livewire\EventSubmissionWizard;
use App\Models\Event;
use App\Models\User;
use App\Models\Venue;
use App\Observers\EventObserver;
use App\Providers\AppServiceProvider;
use App\Providers\TelescopeServiceProvider;
use App\Services\DatabaseProvisioner;
use App\Services\EventService;
use App\Services\VenueConflictService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;

it('covers EventObserver empty slug, AppServiceProvider & TelescopeServiceProvider non-test env, DatabaseProvisioner match arms, and EventSubmissionWizard rate limit', function () {
    // EventObserver empty slug directly
    $venue = Venue::factory()->create(['status' => 'active']);
    $observer = new EventObserver(new VenueConflictService);
    $unsaved = Event::factory()->make(['slug' => '', 'venue_id' => $venue->id]);
    $observer->creating($unsaved);
    expect($unsaved->slug)->not->toBeEmpty();

    // DatabaseProvisioner match arms for mysql and pgsql + default createPdo failure
    DatabaseProvisioner::resetBootstrapState();
    config()->set('database.default', 'mysql_test_cov');
    config()->set('database.connections.mysql_test_cov', ['driver' => 'mysql', 'database' => '']);
    (new DatabaseProvisioner)->ensureDefaultDatabaseExists();

    DatabaseProvisioner::resetBootstrapState();
    config()->set('database.default', 'pgsql_test_cov');
    config()->set('database.connections.pgsql_test_cov', ['driver' => 'pgsql', 'database' => '']);
    (new DatabaseProvisioner)->ensureDefaultDatabaseExists();

    // Trigger real createPdo exception on unreachable host
    DatabaseProvisioner::resetBootstrapState();
    config()->set('database.default', 'mysql_fail_cov');
    config()->set('database.connections.mysql_fail_cov', [
        'driver' => 'mysql',
        'host' => '127.0.0.1',
        'port' => '1',
        'database' => 'nope',
        'username' => 'nope',
        'password' => 'nope',
    ]);
    expect(fn () => (new DatabaseProvisioner)->ensureDefaultDatabaseExists())->toThrow(RuntimeException::class);
    DatabaseProvisioner::resetBootstrapState();
    config()->set('database.default', 'sqlite');

    // AppServiceProvider & TelescopeServiceProvider in 'local' and 'production' environments
    $origEnv = app()->environment();
    try {
        app()->detectEnvironment(fn () => 'local');
        (new AppServiceProvider(app()))->register();
        $tp = new class(app()) extends TelescopeServiceProvider
        {
            public function callHide(): void
            {
                $this->hideSensitiveRequestDetails();
            }
        };
        $tp->register();
        $tp->callHide();

        app()->detectEnvironment(fn () => 'production');
        $tp->register();
        $tp->callHide();

        // EventSubmissionWizard rate limit branch in production env
        $user = User::factory()->create(['status' => 'active']);
        $this->actingAs($user);
        $key = 'submissions:'.$user->id;
        for ($i = 0; $i < 21; $i++) {
            RateLimiter::hit($key);
        }
        Livewire::test(EventSubmissionWizard::class)
            ->call('submit', app(EventService::class))
            ->assertHasErrors(['title']);
        RateLimiter::clear($key);
    } finally {
        app()->detectEnvironment(fn () => $origEnv);
    }
});

it('covers Settings page import, export error, maintenance error, and reset branches', function () {
    $role = Role::firstOrCreate(['name' => 'super_admin']);
    $admin = User::factory()->create(['status' => 'active']);
    $admin->assignRole($role);
    $this->actingAs($admin);

    Storage::fake('local');
    $page = new Settings;

    // runMaintenanceCommand catch branch (exception thrown by Artisan::call)
    Artisan::shouldReceive('call')->with('cache:clear')->once()->andThrow(new RuntimeException('Simulated Artisan error'));
    $page->runMaintenanceCommand('cache:clear');
    expect($page->artisanOutput)->toBe('Maintenance command failed. Check application logs for details.');
    Mockery::close();
    Artisan::clearResolvedInstances();

    Livewire::test(Settings::class)
        ->set('importUpload', UploadedFile::fake()->create('bad.exe', 1))
        ->call('importDatabase')
        ->set('importUpload', UploadedFile::fake()->createWithContent('empty.sql', '   '))
        ->call('importDatabase')
        ->set('importUpload', UploadedFile::fake()->createWithContent('valid.sql', 'SELECT 1;'))
        ->set('importWithReset', true)
        ->set('importConfirmation', 'WRONG')
        ->call('importDatabase')
        ->set('importWithReset', false)
        ->set('importUpload', UploadedFile::fake()->createWithContent('valid.sql', 'SELECT 1;'))
        ->call('importDatabase')
        ->assertSet('importUpload', null)
        ->set('importUpload', UploadedFile::fake()->createWithContent('broken.sql', 'THIS IS NOT VALID SQL;;;'))
        ->call('importDatabase')
        ->set('resetConfirmation', 'NOPE')
        ->call('resetDatabase');
});
