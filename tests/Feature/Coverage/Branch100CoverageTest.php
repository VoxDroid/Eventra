<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

use App\Filament\Pages\Settings;
use App\Filament\Widgets\StatsOverviewWidget;
use App\Helpers\SlugGenerator;
use App\Livewire\EventReactions;
use App\Livewire\EventSubmissionWizard;
use App\Models\Category;
use App\Models\Event;
use App\Models\Organization;
use App\Models\User;
use App\Models\Venue;
use App\Services\DatabaseProvisioner;
use Illuminate\Console\Events\CommandStarting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Symfony\Component\Console\Input\ArrayInput;
use Symfony\Component\Console\Output\NullOutput;

it('covers StatsOverviewWidget zero pending events branch', function () {
    Event::query()->delete();
    $widget = new StatsOverviewWidget;
    $ref = new ReflectionMethod($widget, 'getStats');
    $ref->setAccessible(true);
    $stats = $ref->invoke($widget);
    expect($stats)->toHaveCount(5);
});

it('covers SlugGenerator empty and non-colliding branches', function () {
    $gen = new SlugGenerator;
    expect($gen->generate('!!!', Category::class))->toBe('unnamed');
    expect($gen->generate('Unique Brand New Title', Category::class))->toBe('unique-brand-new-title');
});

it('covers PasswordResetController store error branch for unknown email', function () {
    $response = $this->post('/forgot-password', ['email' => 'does-not-exist@example.com']);
    $response->assertSessionHasErrors('email');
});

it('covers EventReactions non-string type guard branch', function () {
    $user = User::factory()->create();
    $event = Event::factory()->create(['status' => 'approved']);
    $this->actingAs($user);

    $component = new EventReactions;
    $component->event = $event;
    $component->mount($event);
    $component->toggleReaction(12345);
    expect($event->reactions()->count())->toBe(0);
});

it('covers EventSubmissionWizard checkConflicts and date validator branches', function () {
    $user = User::factory()->create(['email_verified_at' => now()]);
    $venue = Venue::factory()->create(['status' => 'active']);
    $category = Category::factory()->create();

    $this->actingAs($user);

    // Valid start_date, invalid end_date regex -> second operand of ||
    Livewire::test(EventSubmissionWizard::class)
        ->set('venue_id', $venue->id)
        ->set('start_date', '2027-05-01T10:00')
        ->set('end_date', 'bad-end')
        ->assertSet('hasConflict', false);

    // Invalid calendar date matching regex -> Carbon::parse exception catch
    Livewire::test(EventSubmissionWizard::class)
        ->set('venue_id', $venue->id)
        ->set('start_date', '2027-99-99T99:99')
        ->set('end_date', '2027-99-99T99:99')
        ->assertSet('hasConflict', false);

    // Past start_date & end_date before start_date in step 2 validation
    Livewire::test(EventSubmissionWizard::class)
        ->set('currentStep', 2)
        ->set('venue_id', $venue->id)
        ->set('start_date', '2020-01-01T10:00')
        ->set('end_date', '2019-12-31T10:00')
        ->call('nextStep')
        ->assertHasErrors(['start_date', 'end_date']);

    // Malformed dates in step 2 validation catch blocks
    Livewire::test(EventSubmissionWizard::class)
        ->set('currentStep', 2)
        ->set('venue_id', $venue->id)
        ->set('start_date', 'not-a-date')
        ->set('end_date', 'still-not-a-date')
        ->call('nextStep')
        ->assertHasErrors(['start_date', 'end_date']);
});

it('covers Event default status color and User null organization resolution', function () {
    $event = new Event;
    $event->status = 'custom_status';
    expect($event->status_color)->toBe('primary');

    $user = User::factory()->create();
    expect($user->resolveOrganizationIdForEventSubmission())->toBeNull();
});

it('covers AppServiceProvider boot console listener and dusk rate limiters', function () {
    $originalEnv = app()->environment();
    try {
        // Trigger CommandStarting with migrate command
        event(new CommandStarting('migrate:status', new ArrayInput([]), new NullOutput));

        // Exercise all rate limiters in dusk and production environments (guest + auth)
        $user = User::factory()->create();
        $authReq = Request::create('/test', 'POST');
        $authReq->setUserResolver(fn () => $user);
        $guestReq = Request::create('/test', 'POST');

        foreach (['dusk', 'production'] as $env) {
            app()['env'] = $env;
            foreach (['login', 'registration', 'submissions', 'comments', 'reactions'] as $name) {
                $limiter = RateLimiter::limiter($name);
                expect($limiter)->not->toBeNull();
                $limiter($authReq);
                $limiter($guestReq);
            }
        }
    } finally {
        app()['env'] = $originalEnv;
    }
});

it('covers DatabaseProvisioner remaining SQLite, MySQL, and Postgres branches', function () {
    $tmpSqlite = sys_get_temp_dir().'/eventra_existing_'.uniqid().'.sqlite';
    File::put($tmpSqlite, '');

    $provisioner = new class extends DatabaseProvisioner
    {
        public array $executedSql = [];

        public bool $pgExists = true;

        public function callSqlite(array $conn): void
        {
            $this->ensureSqliteDatabaseExists($conn);
        }

        public function callMysql(array $conn): void
        {
            $this->ensureMysqlDatabaseExists($conn);
        }

        public function callPostgres(array $conn): void
        {
            $this->ensurePostgresDatabaseExists($conn);
        }

        protected function createPdo(string $dsn, string $username, string $password): PDO
        {
            $outer = $this;

            return new class($outer) extends PDO
            {
                public function __construct(private $outer) {}

                public function exec(string $statement): int|false
                {
                    $this->outer->executedSql[] = $statement;

                    return 0;
                }

                public function prepare(string $query, array $options = []): PDOStatement|false
                {
                    $exists = $this->outer->pgExists;

                    return new class($exists) extends PDOStatement
                    {
                        public function __construct(private bool $exists) {}

                        public function execute(?array $params = null): bool
                        {
                            return true;
                        }

                        public function fetchColumn(int $column = 0): mixed
                        {
                            return $this->exists ? 1 : false;
                        }
                    };
                }
            };
        }
    };

    try {
        // Existing sqlite file (directory exists, file exists -> false branches of both ifs)
        $provisioner->callSqlite(['database' => $tmpSqlite]);

        // MySQL with unsafe charset token -> isSafeMysqlToken returns false
        $provisioner->callMysql([
            'database' => 'eventra_test',
            'charset' => 'utf8mb4;DROP',
            'collation' => 'utf8mb4_unicode_ci',
        ]);
        expect(end($provisioner->executedSql))->toBe('CREATE DATABASE IF NOT EXISTS `eventra_test`');

        // Postgres when database does not exist yet
        $provisioner->pgExists = false;
        $provisioner->callPostgres(['database' => 'eventra_pg']);
        expect(end($provisioner->executedSql))->toBe('CREATE DATABASE "eventra_pg"');
    } finally {
        @unlink($tmpSqlite);
    }
});

it('covers Settings exportDatabase mysql driver and importDatabase false storeAs branches', function () {
    $adminRole = Role::firstOrCreate(['name' => 'super_admin']);
    $admin = User::factory()->create();
    $admin->assignRole($adminRole);
    $this->actingAs($admin);
    Storage::fake('local');
    $page = new Settings;

    // storeAs returning false (not string)
    $falseUpload = Mockery::mock(TemporaryUploadedFile::class);
    $falseUpload->shouldReceive('getClientOriginalExtension')->andReturn('sql');
    $falseUpload->shouldReceive('getSize')->andReturn(1024);
    $falseUpload->shouldReceive('storeAs')->andReturn(false);
    $page->importUpload = $falseUpload;
    $page->importDatabase();

    // runMaintenanceCommand when Artisan::call succeeds with empty output
    Artisan::shouldReceive('call')->with('cache:clear')->once()->andReturn(0);
    Artisan::shouldReceive('output')->once()->andReturn('');
    $page->runMaintenanceCommand('cache:clear');
    expect($page->artisanOutput)->toBe('');
});

it('covers User resolveOrganizationIdForEventSubmission with pending-only organization', function () {
    $user = User::factory()->create();
    $pendingOrg = Organization::factory()->create(['status' => 'pending']);
    $pendingOrg->members()->attach($user->id, ['role' => 'owner']);

    expect($user->resolveOrganizationIdForEventSubmission())->toBe($pendingOrg->id);
});

it('covers Settings exportDatabase mysql foreign key syntax branch', function () {
    $adminRole = Role::firstOrCreate(['name' => 'super_admin']);
    $admin = User::factory()->create();
    $admin->assignRole($adminRole);
    $this->actingAs($admin);
    Storage::fake('local');
    $page = new Settings;

    $pdo = new PDO('sqlite::memory:');
    DB::shouldReceive('connection')->andReturnSelf();
    DB::shouldReceive('getPdo')->andReturn($pdo);
    DB::shouldReceive('getDatabaseName')->andReturn('eventra_mysql');
    DB::shouldReceive('getDriverName')->andReturn('mysql');
    DB::shouldReceive('select')->with('SHOW TABLES')->once()->andReturn([]);

    $page->exportDatabase();
    $sql = Storage::disk('local')->get($page->latestExportPath);
    expect($sql)->toContain('SET FOREIGN_KEY_CHECKS=0;')
        ->and($sql)->toContain('SET FOREIGN_KEY_CHECKS=1;');

    DB::clearResolvedInstances();
});
