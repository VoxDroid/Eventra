<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace App\Filament\Pages;

use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class DatabaseManager extends Page
{
    /**
     * @var array<int, array{email: string, role: string, password: string}>
     */
    private const DEFAULT_ACCOUNTS = [
        [
            'email' => 'admin@eventra.local',
            'role' => 'super_admin',
            'password' => 'password',
        ],
        [
            'email' => 'organizer@eventra.local',
            'role' => 'organizer',
            'password' => 'password',
        ],
        [
            'email' => 'attendee@eventra.local',
            'role' => 'member',
            'password' => 'password',
        ],
    ];

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-circle-stack';

    protected static string|\UnitEnum|null $navigationGroup = 'System';

    protected string $view = 'filament.pages.database-manager';

    public string $artisanOutput = '';

    public ?string $latestExportPath = null;

    public ?string $resetConfirmation = null;

    public ?string $importConfirmation = null;

    public bool $importWithReset = false;

    public ?string $importFile = null;

    public function mount(): void
    {
        if (!Auth::check()) {
            abort(403);
        }

        $user = Auth::user();
        $adminPanel = Filament::getPanel('admin');
        $canOpenDatabaseManager = $user->can('AccessDatabaseManager')
            || $user->canAccessPanel($adminPanel);

        if (!$canOpenDatabaseManager) {
            abort(403);
        }

        $this->latestExportPath = $this->findLatestExportPath();
    }

    /**
     * @return array<int, array{email: string, role: string, password: string}>
     */
    public function getDefaultAccounts(): array
    {
        return self::DEFAULT_ACCOUNTS;
    }

    public function getConnectionStatus(): array
    {
        try {
            $pdo = DB::connection()->getPdo();
            $version = $pdo->getAttribute(\PDO::ATTR_SERVER_VERSION);

            return [
                'connection' => config('database.default'),
                'host' => config('database.connections.'.config('database.default').'.host'),
                'database' => config('database.connections.'.config('database.default').'.database'),
                'version' => $version,
                'status' => 'connected',
            ];
        } catch (\Exception $e) {
            return [
                'status' => 'disconnected',
                'error' => $e->getMessage(),
            ];
        }
    }

    public function getTableData(): array
    {
        try {
            $dbName = config('database.connections.'.config('database.default').'.database');

            return DB::select('
                SELECT
                    TABLE_NAME as name,
                    TABLE_ROWS as row_count,
                    ROUND((DATA_LENGTH) / 1024 / 1024, 2) as data_size,
                    ROUND((INDEX_LENGTH) / 1024 / 1024, 2) as index_size
                FROM information_schema.TABLES
                WHERE TABLE_SCHEMA = ?
                ORDER BY DATA_LENGTH DESC
            ', [$dbName]);
        } catch (\Exception $e) {
            Log::error('DatabaseManager@getTableData: '.$e->getMessage());

            return [];
        }
    }

    public function getDatabaseOverview(): array
    {
        $tableCount = 0;
        $estimatedRows = 0;

        foreach ($this->getTableData() as $table) {
            $tableCount++;
            $estimatedRows += (int) ($table->row_count ?? 0);
        }

        return [
            'table_count' => $tableCount,
            'estimated_rows' => $estimatedRows,
            'latest_export' => $this->latestExportPath ? basename($this->latestExportPath) : null,
        ];
    }

    public function runMaintenanceCommand(string $command): void
    {
        $allowedCommands = [
            'cache:clear',
            'config:clear',
            'view:clear',
            'route:clear',
            'queue:restart',
        ];

        if (!in_array($command, $allowedCommands)) {
            Notification::make()
                ->title('Command Not Allowed')
                ->danger()
                ->send();

            return;
        }

        try {
            Artisan::call($command);
            $this->artisanOutput = (string) Artisan::output();

            Notification::make()
                ->title('Maintenance command completed')
                ->success()
                ->body("Successfully ran: {$command}")
                ->send();
        } catch (\Exception $e) {
            $this->artisanOutput = $e->getMessage();

            Notification::make()
                ->title('Maintenance command failed')
                ->danger()
                ->body($e->getMessage())
                ->send();
        }
    }

    public function exportDatabase(): void
    {
        try {
            $directory = 'database-exports';
            $filename = 'eventra-database-export-'.now()->format('Ymd-His').'.sql';
            $path = $directory.'/'.$filename;

            $disk = Storage::disk('local');
            $disk->makeDirectory($directory);

            $pdo = DB::connection()->getPdo();
            $database = DB::getDatabaseName();

            $dump = [
                '-- Eventra Database Export',
                '-- Generated at: '.now()->toDateTimeString(),
                '-- Database: '.$database,
                '',
                'SET FOREIGN_KEY_CHECKS=0;',
                '',
            ];

            $driver = DB::getDriverName();
            $tables = $this->listExportableTables($driver, $database);

            foreach ($tables as $table) {
                if ($driver === 'sqlite' && $table === 'sqlite_sequence') {
                    continue;
                }

                $createTableStatement = $this->getCreateTableStatement($table, $driver);
                if ($createTableStatement === null) {
                    continue;
                }

                $dump[] = 'DROP TABLE IF EXISTS `'.$table.'`;';
                $dump[] = $createTableStatement.';';
                $dump[] = '';

                $columns = Schema::getColumnListing($table);
                $columnSql = '`'.implode('`, `', $columns).'`';

                foreach (DB::table($table)->cursor() as $row) {
                    $values = [];

                    foreach ($columns as $column) {
                        $values[] = $this->sqlEncodeValue($row->{$column} ?? null, $pdo);
                    }

                    $dump[] = 'INSERT INTO `'.$table.'` ('.$columnSql.') VALUES ('.implode(', ', $values).');';
                }

                $dump[] = '';
            }

            $dump[] = 'SET FOREIGN_KEY_CHECKS=1;';

            $disk->put($path, implode(PHP_EOL, $dump));

            $this->latestExportPath = $path;

            Notification::make()
                ->title('Database export generated')
                ->success()
                ->body('A downloadable SQL export has been generated.')
                ->send();
        } catch (\Throwable $e) {
            Log::error('DatabaseManager@exportDatabase: '.$e->getMessage());

            Notification::make()
                ->title('Export failed')
                ->danger()
                ->body('Could not generate the database export. Check logs for details.')
                ->send();
        }
    }

    public function downloadLatestExport(): BinaryFileResponse
    {
        if (!$this->latestExportPath || !Storage::disk('local')->exists($this->latestExportPath)) {
            Notification::make()
                ->title('No export available')
                ->warning()
                ->body('Generate an export first before downloading.')
                ->send();

            abort(404);
        }

        return response()->download(
            Storage::disk('local')->path($this->latestExportPath),
            basename($this->latestExportPath),
            ['Content-Type' => 'application/sql'],
        );
    }

    public function importDatabase(): void
    {
        if (!$this->importFile || !Storage::disk('local')->exists($this->importFile)) {
            Notification::make()
                ->title('Import file is required')
                ->warning()
                ->body('Please select an SQL file to import.')
                ->send();

            return;
        }

        $extension = strtolower(pathinfo($this->importFile, PATHINFO_EXTENSION));

        if (!in_array($extension, ['sql', 'txt'])) {
            Notification::make()
                ->title('Invalid file type')
                ->danger()
                ->body('Only .sql files are supported for import.')
                ->send();

            return;
        }

        try {
            $sql = Storage::disk('local')->get($this->importFile);

            if (!is_string($sql) || trim($sql) === '') {
                Notification::make()
                    ->title('Import file is empty')
                    ->warning()
                    ->body('The selected file does not contain SQL statements.')
                    ->send();

                return;
            }

            if ($this->importWithReset) {
                if ($this->importConfirmation !== 'IMPORT') {
                    Notification::make()
                        ->title('Confirmation required')
                        ->warning()
                        ->body('Type IMPORT in the confirmation field to continue with reset + import.')
                        ->send();

                    return;
                }

                Artisan::call('migrate:fresh', ['--force' => true]);
            }

            $this->setForeignKeyChecks(false);
            DB::unprepared($sql);
            $this->setForeignKeyChecks(true);

            Storage::disk('local')->delete($this->importFile);
            $this->importFile = null;
            $this->importWithReset = false;
            $this->importConfirmation = null;

            Notification::make()
                ->title('Import completed')
                ->success()
                ->body('Database import finished successfully.')
                ->send();
        } catch (\Throwable $e) {
            Log::error('DatabaseManager@importDatabase: '.$e->getMessage());

            $this->setForeignKeyChecks(true);

            Notification::make()
                ->title('Import failed')
                ->danger()
                ->body('Could not import the database file. Check logs for details.')
                ->send();
        }
    }

    public function resetDatabase(): void
    {
        if ($this->resetConfirmation !== 'RESET') {
            Notification::make()
                ->title('Confirmation required')
                ->warning()
                ->body('Type RESET in the confirmation field before resetting the database.')
                ->send();

            return;
        }

        try {
            Artisan::call('migrate:fresh', [
                '--seed' => true,
                '--force' => true,
            ]);

            try {
                Artisan::call('shield:generate', [
                    '--all' => true,
                    '--option' => 'permissions',
                    '--panel' => 'admin',
                ]);
            } catch (\Throwable $e) {
                Log::warning('DatabaseManager@resetDatabase permissions sync warning: '.$e->getMessage());
            }

            // Always reseed baseline roles/permissions/accounts even if shield generation fails.
            Artisan::call('db:seed', [
                '--class' => RolesAndPermissionsSeeder::class,
                '--force' => true,
            ]);

            $this->ensureDefaultAdminAccess();

            Artisan::call('optimize:clear');

            $this->artisanOutput = (string) Artisan::output();

            $this->resetConfirmation = null;

            Notification::make()
                ->title('Database reset completed')
                ->success()
                ->body('The database was rebuilt and seeded successfully.')
                ->send();
        } catch (\Throwable $e) {
            Log::error('DatabaseManager@resetDatabase: '.$e->getMessage());

            try {
                $this->ensureDefaultAdminAccess();
                Artisan::call('optimize:clear');
            } catch (\Throwable $fallbackException) {
                Log::warning('DatabaseManager@resetDatabase fallback recovery failed: '.$fallbackException->getMessage());
            }

            Notification::make()
                ->title('Database reset failed')
                ->danger()
                ->body('Could not reset the database. Check logs for details.')
                ->send();
        }
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('export')
                ->label('Export Database')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('primary')
                ->action('exportDatabase'),
            Action::make('download_latest')
                ->label('Download Latest Export')
                ->icon('heroicon-o-document-arrow-down')
                ->color('gray')
                ->visible(fn (): bool => (bool) ($this->latestExportPath && Storage::disk('local')->exists($this->latestExportPath)))
                ->action('downloadLatestExport'),
            Action::make('import')
                ->label('Import Database')
                ->icon('heroicon-o-arrow-up-tray')
                ->color('warning')
                ->form([
                    FileUpload::make('importFile')
                        ->label('SQL File')
                        ->acceptedFileTypes(['text/plain', 'application/sql', 'text/x-sql', 'application/octet-stream'])
                        ->directory('database-imports-temp')
                        ->disk('local')
                        ->preserveFilenames()
                        ->required(),
                    Toggle::make('importWithReset')
                        ->label('Reset database before import')
                        ->helperText('Use this for full database restore scenarios.'),
                    TextInput::make('importConfirmation')
                        ->label('Type IMPORT to confirm reset + import')
                        ->placeholder('IMPORT')
                        ->visible(fn (callable $get) => (bool) $get('importWithReset')),
                ])
                ->action(function (array $data): void {
                    $uploadedPath = $data['importFile'] ?? null;
                    $this->importFile = is_string($uploadedPath) ? $uploadedPath : null;
                    $this->importWithReset = (bool) ($data['importWithReset'] ?? false);
                    $this->importConfirmation = $data['importConfirmation'] ?? null;

                    $this->importDatabase();
                }),
            Action::make('reset')
                ->label('Reset Database')
                ->icon('heroicon-o-exclamation-triangle')
                ->color('danger')
                ->requiresConfirmation()
                ->form([
                    TextInput::make('resetConfirmation')
                        ->label('Type RESET to confirm')
                        ->placeholder('RESET')
                        ->required(),
                ])
                ->action(function (array $data): void {
                    $this->resetConfirmation = $data['resetConfirmation'] ?? null;
                    $this->resetDatabase();
                }),
        ];
    }

    private function findLatestExportPath(): ?string
    {
        $directory = 'database-exports';
        $disk = Storage::disk('local');

        if (!$disk->exists($directory)) {
            return null;
        }

        $files = $disk->files($directory);
        if (empty($files)) {
            return null;
        }

        usort($files, function (string $a, string $b) use ($disk): int {
            return $disk->lastModified($b) <=> $disk->lastModified($a);
        });

        return $files[0] ?? null;
    }

    private function sqlEncodeValue(mixed $value, \PDO $pdo): string
    {
        if ($value === null) {
            return 'NULL';
        }

        if (is_bool($value)) {
            return $value ? '1' : '0';
        }

        if (is_int($value) || is_float($value)) {
            return (string) $value;
        }

        if ($value instanceof \DateTimeInterface) {
            return $pdo->quote($value->format('Y-m-d H:i:s'));
        }

        if (is_array($value) || is_object($value)) {
            $json = json_encode($value);

            return $pdo->quote($json === false ? '' : $json);
        }

        return $pdo->quote((string) $value);
    }

    private function getCreateTableStatement(string $table, string $driver): ?string
    {
        if ($driver === 'mysql') {
            $createTableRaw = DB::selectOne('SHOW CREATE TABLE `'.$table.'`');
            $createTablePayload = (array) $createTableRaw;

            return $createTablePayload['Create Table'] ?? array_values($createTablePayload)[1] ?? null;
        }

        if ($driver === 'sqlite') {
            $createTableRaw = DB::selectOne(
                'SELECT sql FROM sqlite_master WHERE type = ? AND name = ?',
                ['table', $table],
            );

            return $createTableRaw?->sql;
        }

        return null;
    }

    /**
     * @return array<int, string>
     */
    private function listExportableTables(string $driver, string $database): array
    {
        if ($driver === 'mysql') {
            $tableRows = DB::select('SHOW TABLES');
            $tableKey = 'Tables_in_'.$database;
            $tables = [];

            foreach ($tableRows as $tableRow) {
                $table = $tableRow->{$tableKey} ?? array_values((array) $tableRow)[0] ?? null;

                if (!is_string($table) || $table === '') {
                    continue;
                }

                $tables[] = $table;
            }

            return $tables;
        }

        return array_values(array_filter(
            Schema::getTableListing(),
            fn (string $table): bool => $table !== '',
        ));
    }

    private function setForeignKeyChecks(bool $enabled): void
    {
        try {
            $driver = DB::getDriverName();

            if ($driver === 'mysql') {
                DB::statement('SET FOREIGN_KEY_CHECKS='.(int) $enabled);

                return;
            }

            if ($driver === 'sqlite') {
                DB::statement('PRAGMA foreign_keys = '.($enabled ? 'ON' : 'OFF'));
            }
        } catch (\Throwable $e) {
            Log::warning('DatabaseManager@setForeignKeyChecks: '.$e->getMessage());
        }
    }

    private function ensureDefaultAdminAccess(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $superAdminRole = Role::firstOrCreate([
            'name' => 'super_admin',
            'guard_name' => 'web',
        ]);

        Permission::firstOrCreate([
            'name' => 'AccessDatabaseManager',
            'guard_name' => 'web',
        ]);

        $adminUser = User::updateOrCreate(
            ['email' => 'admin@eventra.local'],
            [
                'name' => 'Super Admin',
                'username' => 'admin',
                'password' => 'password',
                'email_verified_at' => now(),
                'status' => 'active',
            ],
        );

        $adminUser->syncRoles([$superAdminRole->name]);

        if (!$adminUser->can('AccessDatabaseManager')) {
            $adminUser->givePermissionTo('AccessDatabaseManager');
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
