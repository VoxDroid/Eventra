<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace App\Filament\Pages;

use App\Models\Setting;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Filament\Actions\Action;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema as SchemaFacade;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class Settings extends Page implements HasActions, HasSchemas
{
    use InteractsWithActions;
    use InteractsWithSchemas;
    use WithFileUploads;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static string|\UnitEnum|null $navigationGroup = 'System';

    protected string $view = 'filament.pages.settings';

    public ?array $data = [];

    public string $artisanOutput = '';

    public ?string $latestExportPath = null;

    public ?string $resetConfirmation = null;

    public ?string $importConfirmation = null;

    public bool $importWithReset = false;

    public ?TemporaryUploadedFile $importUpload = null;

    public static function canAccess(): bool
    {
        return auth()->user()?->can('ManageSettings') ?? false;
    }

    public function mount(): void
    {
        abort_unless(auth()->user()?->can('ManageSettings'), 403);

        $this->fillForm();
        $this->latestExportPath = $this->findLatestExportPath();
    }

    protected function fillForm(): void
    {
        $this->data = [
            'system_name' => Setting::get('system_name', 'Eventra'),
            'contact_email' => Setting::get('contact_email', 'izeno.contact@gmail.com'),
            'allow_submissions' => (bool) Setting::get('allow_submissions', true),
            'require_email_verification' => (bool) Setting::get('require_email_verification', true),
            'max_event_duration' => (int) Setting::get('max_event_duration', 48),
            'maintenance_mode' => app()->isDownForMaintenance(),
        ];
    }

    public function settingsSchema(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                Section::make('General Configuration')
                    ->description('Universal system settings')
                    ->schema([
                        TextInput::make('system_name')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('contact_email')
                            ->email()
                            ->required(),
                        TextInput::make('max_event_duration')
                            ->numeric()
                            ->label('Max Event Duration (Hours)')
                            ->default(48),
                    ])->columns(2),

                Section::make('Security & Permissions')
                    ->description('Access control and workflow settings')
                    ->schema([
                        Toggle::make('allow_submissions')
                            ->label('Allow Event Submissions')
                            ->helperText('If disabled, the submission form will be hidden from users.'),
                        Toggle::make('require_email_verification')
                            ->label('Require Email Verification')
                            ->helperText('Restrict submission and commenting to verified users.'),
                    ])->columns(2),

                Section::make('System Maintenance')
                    ->description('Control system accessibility')
                    ->schema([
                        Toggle::make('maintenance_mode')
                            ->label('Maintenance Mode')
                            ->helperText('Turn on to pause public traffic while keeping the admin panel available for recovery actions.')
                            ->reactive(),
                    ]),
            ]);
    }

    protected function getSchemas(): array
    {
        return [
            'settingsSchema',
        ];
    }

    public function save(): void
    {
        abort_unless(auth()->user()?->can('ManageSettings'), 403);

        $data = Validator::make($this->data, [
            'system_name' => ['required', 'string', 'max:255'],
            'contact_email' => ['required', 'email', 'max:255'],
            'allow_submissions' => ['boolean'],
            'require_email_verification' => ['boolean'],
            'max_event_duration' => ['required', 'integer', 'min:1', 'max:720'],
            'maintenance_mode' => ['nullable', 'boolean'],
        ])->validate();

        Setting::set('system_name', $data['system_name']);
        Setting::set('contact_email', $data['contact_email']);
        Setting::set('allow_submissions', $data['allow_submissions'], 'boolean');
        Setting::set('require_email_verification', $data['require_email_verification'], 'boolean');
        Setting::set('max_event_duration', $data['max_event_duration'], 'integer');

        if ($data['maintenance_mode']) {
            Artisan::call('down', [
                '--render' => 'errors.503',
                '--retry' => 60,
            ]);
        } else {
            Artisan::call('up');
        }

        Notification::make()
            ->title('Settings Saved')
            ->success()
            ->send();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('saveChanges')
                ->label('Save Changes')
                ->icon('heroicon-o-check')
                ->color('primary')
                ->action('save'),
        ];
    }

    public function runMaintenanceCommand(string $command): void
    {
        abort_unless(auth()->user()?->can('ManageSettings'), 403);

        $allowedCommands = [
            'cache:clear',
            'config:clear',
            'view:clear',
            'route:clear',
            'queue:restart',
        ];

        if (!\in_array($command, $allowedCommands, true)) {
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
        } catch (\Throwable $e) {
            Log::error('Settings@runMaintenanceCommand: '.$e->getMessage());
            $this->artisanOutput = 'Maintenance command failed. Check application logs for details.';

            Notification::make()
                ->title('Maintenance command failed')
                ->danger()
                ->body('Could not complete the maintenance command. Check logs for details.')
                ->send();
        }
    }

    public function exportDatabase(): void
    {
        abort_unless(auth()->user()?->can('ManageSettings'), 403);

        try {
            $directory = 'database-exports';
            $filename = 'eventra-database-export-'.now()->format('Ymd-His').'-'.Str::uuid().'.sql';
            $path = $directory.'/'.$filename;

            $disk = Storage::disk('local');
            $disk->makeDirectory($directory);

            $pdo = DB::connection()->getPdo();
            $database = DB::getDatabaseName();
            $driver = DB::getDriverName();
            $fkDisable = $driver === 'sqlite' ? 'PRAGMA foreign_keys = OFF;' : 'SET FOREIGN_KEY_CHECKS=0;';
            $fkEnable = $driver === 'sqlite' ? 'PRAGMA foreign_keys = ON;' : 'SET FOREIGN_KEY_CHECKS=1;';

            $dump = [
                '-- Eventra Database Export',
                '-- Generated at: '.now()->toDateTimeString(),
                '-- Database: '.$database,
                '',
                $fkDisable,
                '',
            ];
            $tables = $this->listExportableTables($driver, $database);

            foreach ($tables as $table) {
                $createTableStatement = $this->getCreateTableStatement($table, $driver);
                if ($createTableStatement === null) {
                    continue;
                }

                $dump[] = 'DROP TABLE IF EXISTS `'.$table.'`;';
                $dump[] = $createTableStatement.';';
                $dump[] = '';

                $columns = SchemaFacade::getColumnListing($table);
                $columnSql = '`'.\implode('`, `', $columns).'`';

                foreach (DB::table($table)->cursor() as $row) {
                    $values = [];

                    foreach ($columns as $column) {
                        $values[] = $this->sqlEncodeValue($row->{$column} ?? null, $pdo);
                    }

                    $dump[] = 'INSERT INTO `'.$table.'` ('.$columnSql.') VALUES ('.\implode(', ', $values).');';
                }

                $dump[] = '';
            }

            $dump[] = $fkEnable;

            $disk->put($path, \implode(PHP_EOL, $dump));
            $this->latestExportPath = $path;

            Notification::make()
                ->title('Database export generated')
                ->success()
                ->body('A downloadable SQL export has been generated.')
                ->send();
        } catch (\Throwable $e) {
            Log::error('Settings@exportDatabase: '.$e->getMessage());

            Notification::make()
                ->title('Export failed')
                ->danger()
                ->body('Could not generate the database export. Check logs for details.')
                ->send();
        }
    }

    public function downloadLatestExport(): ?BinaryFileResponse
    {
        abort_unless(auth()->user()?->can('ManageSettings'), 403);

        if (
            !$this->latestExportPath
            || !\str_starts_with($this->latestExportPath, 'database-exports/')
            || !\str_ends_with($this->latestExportPath, '.sql')
            || \str_contains($this->latestExportPath, '..')
            || \str_contains($this->latestExportPath, '\\')
            || !Storage::disk('local')->exists($this->latestExportPath)
        ) {
            Notification::make()
                ->title('No export available')
                ->warning()
                ->body('Generate an export first before downloading.')
                ->send();

            return null;
        }

        return response()->download(
            Storage::disk('local')->path($this->latestExportPath),
            \basename($this->latestExportPath),
            ['Content-Type' => 'application/sql'],
        );
    }

    public function importDatabase(): void
    {
        abort_unless(auth()->user()?->can('ManageSettings'), 403);

        if (!$this->importUpload instanceof TemporaryUploadedFile) {
            Notification::make()
                ->title('Import file is required')
                ->warning()
                ->body('Please select an SQL file to import.')
                ->send();

            return;
        }

        $extension = \strtolower($this->importUpload->getClientOriginalExtension());

        if (!\in_array($extension, ['sql', 'txt'], true) || $this->importUpload->getSize() > 10 * 1024 * 1024) {
            Notification::make()
                ->title('Invalid file type')
                ->danger()
                ->body('Only .sql files are supported for import.')
                ->send();

            return;
        }

        $storedPath = $this->importUpload->storeAs(
            'database-imports-temp',
            'eventra-import-'.now()->format('Ymd-His').'-'.Str::uuid().'.'.$extension,
            'local',
        );

        if (!\is_string($storedPath) || $storedPath === '') {
            Notification::make()
                ->title('Import failed')
                ->danger()
                ->body('Could not store the uploaded SQL file.')
                ->send();

            return;
        }

        try {
            $sql = Storage::disk('local')->get($storedPath);

            if (!\is_string($sql) || \trim($sql) === '') {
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

            Storage::disk('local')->delete($storedPath);
            $this->importUpload = null;
            $this->importWithReset = false;
            $this->importConfirmation = null;
            $this->latestExportPath = $this->findLatestExportPath();

            Notification::make()
                ->title('Import completed')
                ->success()
                ->body('Database import finished successfully.')
                ->send();
        } catch (\Throwable $e) {
            Log::error('Settings@importDatabase: '.$e->getMessage());
            $this->setForeignKeyChecks(true);

            Notification::make()
                ->title('Import failed')
                ->danger()
                ->body('Could not import the database file. Check logs for details.')
                ->send();
        } finally {
            Storage::disk('local')->delete($storedPath);
        }
    }

    public function resetDatabase(): void
    {
        abort_unless(auth()->user()?->can('ManageSettings'), 403);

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
                Log::warning('Settings@resetDatabase permissions sync warning: '.$e->getMessage());
            }

            Artisan::call('db:seed', [
                '--class' => RolesAndPermissionsSeeder::class,
                '--force' => true,
            ]);

            $this->ensureDefaultAdminAccess();

            Artisan::call('optimize:clear');

            $this->artisanOutput = (string) Artisan::output();
            $this->resetConfirmation = null;
            $this->latestExportPath = $this->findLatestExportPath();

            Notification::make()
                ->title('Database reset completed')
                ->success()
                ->body('The database was rebuilt and seeded successfully.')
                ->send();
        } catch (\Throwable $e) {
            Log::error('Settings@resetDatabase: '.$e->getMessage());

            try {
                $this->ensureDefaultAdminAccess();
                Artisan::call('optimize:clear');
            } catch (\Throwable $fallbackException) {
                Log::warning('Settings@resetDatabase fallback recovery failed: '.$fallbackException->getMessage());
            }

            Notification::make()
                ->title('Database reset failed')
                ->danger()
                ->body('Could not reset the database. Check logs for details.')
                ->send();
        }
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

        \usort($files, function (string $a, string $b) use ($disk): int {
            return $disk->lastModified($b) <=> $disk->lastModified($a);
        });

        return $files[0];
    }

    private function sqlEncodeValue(mixed $value, \PDO $pdo): string
    {
        if ($value === null) {
            return 'NULL';
        }

        if (\is_bool($value)) {
            return $value ? '1' : '0';
        }

        if (\is_int($value) || \is_float($value)) {
            return (string) $value;
        }

        if ($value instanceof \DateTimeInterface) {
            return $pdo->quote($value->format('Y-m-d H:i:s'));
        }

        if (\is_array($value) || \is_object($value)) {
            $json = \json_encode($value);

            return $pdo->quote($json === false ? '' : $json);
        }

        return $pdo->quote((string) $value);
    }

    private function getCreateTableStatement(string $table, string $driver): ?string
    {
        if ($driver === 'mysql') {
            $createTableRaw = DB::selectOne('SHOW CREATE TABLE `'.$table.'`');
            $createTablePayload = (array) $createTableRaw;

            return $createTablePayload['Create Table'] ?? \array_values($createTablePayload)[1] ?? null;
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
                $table = $tableRow->{$tableKey} ?? \array_values((array) $tableRow)[0] ?? null;

                if (!\is_string($table) || $table === '') {
                    continue;
                }

                $tables[] = $table;
            }

            return $tables;
        }

        return \array_values(\array_filter(
            SchemaFacade::getTableListing(schemaQualified: false),
            fn (string $table): bool => $table !== '' && $table !== 'sqlite_sequence',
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
            Log::warning('Settings@setForeignKeyChecks: '.$e->getMessage());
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
                'password' => \is_string($configuredPassword = config('app.default_admin_password')) && $configuredPassword !== '' ? $configuredPassword : Str::password(24),
                'email_verified_at' => now(),
                'status' => 'active',
            ],
        );

        $adminUser->syncRoles([$superAdminRole->name]);

        $adminUser->givePermissionTo('AccessDatabaseManager');

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
