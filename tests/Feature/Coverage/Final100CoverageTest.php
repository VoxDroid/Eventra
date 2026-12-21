<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

use App\Filament\Pages\Settings;
use App\Filament\Resources\Organizations\Pages\EditOrganization;
use App\Models\Organization;
use App\Models\User;
use App\Providers\TelescopeServiceProvider;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Laravel\Telescope\IncomingEntry;
use Laravel\Telescope\Telescope;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Spatie\Permission\Models\Role;

it('executes TelescopeServiceProvider filter closure across local and production environments', function () {
    $originalEnv = app()->environment();
    $originalFilters = Telescope::$filterUsing;

    try {
        // Production branch
        app()['env'] = 'production';
        Telescope::$filterUsing = [];
        $provider = new TelescopeServiceProvider(app());
        $provider->register();

        expect(Telescope::$filterUsing)->not->toBeEmpty();
        $filter = end(Telescope::$filterUsing);

        $entryFalse = IncomingEntry::make(['foo' => 'bar']);
        expect($filter($entryFalse))->toBeFalse();

        $entryFailedReq = IncomingEntry::make(['response_status' => 500])->type('request');
        expect($filter($entryFailedReq))->toBeTrue();

        $entryScheduled = IncomingEntry::make(['command' => 'test'])->type('schedule');
        expect($filter($entryScheduled))->toBeTrue();

        // Local branch
        app()['env'] = 'local';
        Telescope::$filterUsing = [];
        $providerLocal = new TelescopeServiceProvider(app());
        $providerLocal->register();
        $localFilter = end(Telescope::$filterUsing);
        expect($localFilter($entryFalse))->toBeTrue();
    } finally {
        app()['env'] = $originalEnv;
        Telescope::$filterUsing = $originalFilters;
    }
});

it('covers EditOrganization add_member invalid user_id branch', function () {
    $org = Organization::factory()->create();
    $page = new EditOrganization;
    $page->record = $org;

    $ref = new ReflectionMethod($page, 'getHeaderActions');
    $ref->setAccessible(true);
    $actions = $ref->invoke($page);

    $addMember = $actions[0];
    $actionClosure = $addMember->getActionFunction();
    $actionClosure(['user_id' => 0, 'role' => 'member']);

    expect($org->members()->count())->toBe(0);
});

it('covers Settings getSchemas, SQLite full export, empty export dir, and helper branches', function () {
    $adminRole = Role::firstOrCreate(['name' => 'super_admin']);
    $admin = User::factory()->create();
    $admin->assignRole($adminRole);
    $this->actingAs($admin);
    Storage::fake('local');
    Storage::disk('local')->makeDirectory('database-exports');

    $page = new Settings;

    // getSchemas()
    $getSchemas = new ReflectionMethod($page, 'getSchemas');
    $getSchemas->setAccessible(true);
    expect($getSchemas->invoke($page))->toBe(['settingsSchema']);

    // findLatestExportPath() on empty directory
    $findLatest = new ReflectionMethod($page, 'findLatestExportPath');
    $findLatest->setAccessible(true);
    expect($findLatest->invoke($page))->toBeNull();

    // Full SQLite export (exercises table loop, DROP/CREATE/INSERT, sqlite_sequence skip)
    User::factory()->create();
    $page->exportDatabase();
    expect($page->latestExportPath)->not->toBeNull();
    $exportedSql = Storage::disk('local')->get($page->latestExportPath);
    expect($exportedSql)->toContain('PRAGMA foreign_keys = OFF;')
        ->and($exportedSql)->toContain('PRAGMA foreign_keys = ON;')
        ->and($exportedSql)->toContain('INSERT INTO `users`');

    // sqlEncodeValue DateTimeInterface, array/object, and JSON failure fallback
    $pdo = DB::connection()->getPdo();
    $encode = new ReflectionMethod($page, 'sqlEncodeValue');
    $encode->setAccessible(true);
    expect($encode->invoke($page, new DateTimeImmutable('2026-06-01 12:00:00'), $pdo))->toContain('2026-06-01 12:00:00');
    expect($encode->invoke($page, ['a' => 1], $pdo))->toContain('{"a":1}');
    expect($encode->invoke($page, ["\xB1\x31"], $pdo))->toBe("''");
});

it('covers Settings exportDatabase exception branch', function () {
    $adminRole = Role::firstOrCreate(['name' => 'super_admin']);
    $admin = User::factory()->create();
    $admin->assignRole($adminRole);
    $this->actingAs($admin);
    $page = new Settings;
    Storage::shouldReceive('disk')->with('local')->once()->andThrow(new RuntimeException('disk error'));
    $page->exportDatabase();
    expect($page->latestExportPath)->toBeNull();
});

it('covers Settings importDatabase store failure and importWithReset', function () {
    $adminRole = Role::firstOrCreate(['name' => 'super_admin']);
    $admin = User::factory()->create();
    $admin->assignRole($adminRole);
    $this->actingAs($admin);
    Storage::fake('local');
    $page = new Settings;

    // importDatabase storeAs returning empty string
    $badUpload = Mockery::mock(TemporaryUploadedFile::class);
    $badUpload->shouldReceive('getClientOriginalExtension')->andReturn('sql');
    $badUpload->shouldReceive('getSize')->andReturn(1024);
    $badUpload->shouldReceive('storeAs')->andReturn('');
    $page->importUpload = $badUpload;
    $page->importDatabase();

    // importDatabase with reset=true and confirmation=IMPORT
    $goodUpload = Mockery::mock(TemporaryUploadedFile::class);
    $goodUpload->shouldReceive('getClientOriginalExtension')->andReturn('sql');
    $goodUpload->shouldReceive('getSize')->andReturn(1024);
    $goodUpload->shouldReceive('storeAs')->andReturnUsing(function ($dir, $name, $disk) {
        Storage::disk($disk)->put($dir.'/'.$name, 'SELECT 1;');

        return $dir.'/'.$name;
    });
    Artisan::shouldReceive('call')->with('migrate:fresh', ['--force' => true])->once()->andReturn(0);
    $page->importUpload = $goodUpload;
    $page->importWithReset = true;
    $page->importConfirmation = 'IMPORT';
    $page->importDatabase();
    expect($page->importUpload)->toBeNull();
});

it('covers Settings resetDatabase success, shield warning, failure fallback, and ensureDefaultAdminAccess', function () {
    $adminRole = Role::firstOrCreate(['name' => 'super_admin']);
    $admin = User::factory()->create();
    $admin->assignRole($adminRole);
    $this->actingAs($admin);
    Storage::fake('local');
    $page = new Settings;

    // Success path (with shield:generate throwing warning)
    Artisan::shouldReceive('call')->with('migrate:fresh', ['--seed' => true, '--force' => true])->once()->andReturn(0);
    Artisan::shouldReceive('call')->with('shield:generate', [
        '--all' => true,
        '--option' => 'permissions',
        '--panel' => 'admin',
    ])->once()->andThrow(new RuntimeException('shield warning'));
    Artisan::shouldReceive('call')->with('db:seed', [
        '--class' => RolesAndPermissionsSeeder::class,
        '--force' => true,
    ])->once()->andReturn(0);
    Artisan::shouldReceive('call')->with('optimize:clear')->once()->andReturn(0);
    Artisan::shouldReceive('output')->once()->andReturn('Cleared');

    $page->resetConfirmation = 'RESET';
    $page->resetDatabase();
    expect($page->resetConfirmation)->toBeNull()
        ->and(User::where('email', 'admin@eventra.local')->exists())->toBeTrue();

    // Failure path where outer fails AND fallback optimize:clear throws
    Artisan::shouldReceive('call')->with('migrate:fresh', ['--seed' => true, '--force' => true])->once()->andThrow(new RuntimeException('boom'));
    Artisan::shouldReceive('call')->with('optimize:clear')->once()->andThrow(new RuntimeException('fallback fail'));

    $page->resetConfirmation = 'RESET';
    $page->resetDatabase();
    expect($page->resetConfirmation)->toBe('RESET');
});

it('covers Settings MySQL helper branches and setForeignKeyChecks error handling', function () {
    $adminRole = Role::firstOrCreate(['name' => 'super_admin']);
    $admin = User::factory()->create();
    $admin->assignRole($adminRole);
    $this->actingAs($admin);
    $page = new Settings;

    $getCreate = new ReflectionMethod($page, 'getCreateTableStatement');
    $getCreate->setAccessible(true);

    $listTables = new ReflectionMethod($page, 'listExportableTables');
    $listTables->setAccessible(true);

    $setFk = new ReflectionMethod($page, 'setForeignKeyChecks');
    $setFk->setAccessible(true);

    // Mock DB for mysql driver branches
    DB::shouldReceive('selectOne')
        ->with('SHOW CREATE TABLE `events`')
        ->once()
        ->andReturn((object) ['Table' => 'events', 'Create Table' => 'CREATE TABLE `events` (id INT)']);
    expect($getCreate->invoke($page, 'events', 'mysql'))->toBe('CREATE TABLE `events` (id INT)');

    DB::shouldReceive('select')
        ->with('SHOW TABLES')
        ->once()
        ->andReturn([
            (object) ['Tables_in_eventra' => 'events'],
            (object) ['Tables_in_eventra' => ''],
        ]);
    expect($listTables->invoke($page, 'mysql', 'eventra'))->toBe(['events']);

    DB::shouldReceive('getDriverName')->once()->andReturn('mysql');
    DB::shouldReceive('statement')->with('SET FOREIGN_KEY_CHECKS=0')->once()->andReturn(true);
    $setFk->invoke($page, false);

    DB::shouldReceive('getDriverName')->once()->andThrow(new RuntimeException('db down'));
    $setFk->invoke($page, true);
});

it('skips tables with null create statement during exportDatabase', function () {
    $adminRole = Role::firstOrCreate(['name' => 'super_admin']);
    $admin = User::factory()->create();
    $admin->assignRole($adminRole);
    $this->actingAs($admin);
    Storage::fake('local');
    $page = new Settings;

    Schema::shouldReceive('getTableListing')
        ->with(schemaQualified: false)
        ->once()
        ->andReturn(['nonexistent_table_xyz']);

    $page->exportDatabase();
    expect($page->latestExportPath)->not->toBeNull();
});
