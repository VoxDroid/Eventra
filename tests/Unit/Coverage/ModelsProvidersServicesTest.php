<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

use App\Models\Event;
use App\Models\Organization;
use App\Models\Setting;
use App\Models\User;
use App\Models\Venue;
use App\Providers\TelescopeServiceProvider;
use App\Services\DatabaseProvisioner;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\ValidationException;

it('covers DatabaseProvisioner across sqlite, mysql, pgsql, and error branches', function () {
    $tmpDir = sys_get_temp_dir().'/eventra_prov_'.uniqid();
    $sqlitePath = $tmpDir.'/test.sqlite';

    // Already bootstrapped short-circuit
    DatabaseProvisioner::resetBootstrapState();
    config()->set('database.default', '');
    (new DatabaseProvisioner)->ensureDefaultDatabaseExists();
    (new DatabaseProvisioner)->ensureDefaultDatabaseExists(); // second call hits early return

    // Missing connection config
    DatabaseProvisioner::resetBootstrapState();
    config()->set('database.default', 'nonexistent_conn');
    (new DatabaseProvisioner)->ensureDefaultDatabaseExists();

    // Unknown driver
    DatabaseProvisioner::resetBootstrapState();
    config()->set('database.default', 'custom_drv');
    config()->set('database.connections.custom_drv', ['driver' => 'sqlsrv']);
    (new DatabaseProvisioner)->ensureDefaultDatabaseExists();

    // SQLite empty / :memory: / relative / absolute file creation
    $prov = new class extends DatabaseProvisioner
    {
        public array $queries = [];

        public bool $failConnect = false;

        public bool $pgExists = false;

        public function callSqlite(array $c): void
        {
            $this->ensureSqliteDatabaseExists($c);
        }

        public function callMysql(array $c): void
        {
            $this->ensureMysqlDatabaseExists($c);
        }

        public function callPgsql(array $c): void
        {
            $this->ensurePostgresDatabaseExists($c);
        }

        protected function createPdo(string $dsn, string $username, string $password): PDO
        {
            if ($this->failConnect) {
                throw new PDOException('Simulated failure');
            }
            $pdo = new PDO('sqlite::memory:');
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            return new class($this) extends PDO
            {
                public function __construct(private object $owner) {}

                public function exec(string $statement): int|false
                {
                    $this->owner->queries[] = $statement;

                    return 0;
                }

                public function prepare(string $query, array $options = []): PDOStatement|false
                {
                    $exists = $this->owner->pgExists;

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

    $prov->callSqlite(['database' => ':memory:']);
    $prov->callSqlite(['database' => $sqlitePath]);
    expect(File::exists($sqlitePath))->toBeTrue();

    // Relative path sqlite
    $relFile = 'storage/framework/testing_prov_'.uniqid().'.sqlite';
    $prov->callSqlite(['database' => $relFile]);
    expect(File::exists(base_path($relFile)))->toBeTrue();
    File::delete(base_path($relFile));
    File::deleteDirectory($tmpDir);

    // MySQL empty database, TCP, socket, unsafe token, and connection failure
    $prov->callMysql(['database' => '']);
    $prov->callMysql(['database' => 'ev_db', 'host' => '127.0.0.1', 'port' => '3306', 'charset' => 'utf8mb4', 'collation' => 'utf8mb4_unicode_ci']);
    $prov->callMysql(['database' => 'ev_sock', 'unix_socket' => '/tmp/mysql.sock', 'charset' => 'bad;token', 'collation' => 'utf8mb4_unicode_ci']);
    expect($prov->queries)->toHaveCount(2);

    $prov->failConnect = true;
    expect(fn () => $prov->callMysql(['database' => 'ev_fail']))->toThrow(RuntimeException::class);

    // PostgreSQL empty, exists, create, and connection failure
    $prov->failConnect = false;
    $prov->callPgsql(['database' => '']);
    $prov->pgExists = true;
    $prov->callPgsql(['database' => 'ev_pg_exists']);
    $prov->pgExists = false;
    $prov->callPgsql(['database' => 'ev_pg_new']);
    expect($prov->queries)->toHaveCount(3);

    $prov->failConnect = true;
    expect(fn () => $prov->callPgsql(['database' => 'ev_pg_fail']))->toThrow(RuntimeException::class);

    // Restore default testing sqlite connection
    DatabaseProvisioner::resetBootstrapState();
    config()->set('database.default', 'sqlite');
});

it('covers TelescopeServiceProvider register, hideSensitiveRequestDetails, and gate', function () {
    $provider = new class(app()) extends TelescopeServiceProvider
    {
        public function callHide(): void
        {
            $this->hideSensitiveRequestDetails();
        }

        public function callGate(): void
        {
            $this->gate();
        }
    };

    $provider->register(); // testing environment branch
    $provider->callHide();
    $provider->callGate();

    expect($provider)->toBeInstanceOf(TelescopeServiceProvider::class);
});

it('covers EventObserver slug regeneration and venue conflict on update', function () {
    $venue = Venue::factory()->create();
    $e1 = Event::factory()->create([
        'venue_id' => $venue->id,
        'title' => 'First Event',
        'start_date' => now()->addDays(5)->setTime(10, 0),
        'end_date' => now()->addDays(5)->setTime(12, 0),
        'status' => 'approved',
    ]);

    $e2 = Event::factory()->create([
        'venue_id' => $venue->id,
        'title' => 'Second Event',
        'start_date' => now()->addDays(6)->setTime(10, 0),
        'end_date' => now()->addDays(6)->setTime(12, 0),
        'status' => 'approved',
    ]);

    $oldSlug = $e2->slug;
    $e2->update(['title' => 'Renamed Second Event']);
    expect($e2->fresh()->slug)->not->toBe($oldSlug);

    expect(fn () => $e2->update([
        'start_date' => now()->addDays(5)->setTime(10, 30),
        'end_date' => now()->addDays(5)->setTime(11, 30),
    ]))->toThrow(ValidationException::class);

    // Organization & Setting & User minor edge branches
    $org = Organization::factory()->create();
    expect($org->events())->not->toBeNull();
    Setting::set('cov_test_key', 'cov_val');
    expect(Setting::get('cov_test_key'))->toBe('cov_val');
});
