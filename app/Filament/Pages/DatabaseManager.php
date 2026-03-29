<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace App\Filament\Pages;

use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DatabaseManager extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-circle-stack';

    protected static string|\UnitEnum|null $navigationGroup = 'System';

    protected string $view = 'filament.pages.database-manager';

    public $artisanOutput = '';

    public $sqlQuery = '';

    public $sqlResults = [];

    public $sqlError = null;

    public function mount()
    {
        // Only super_admin or users with AccessDatabaseManager permission
        // This should be handled by policy/shield, but as a fallback:
        if (!auth()->user()->can('AccessDatabaseManager')) {
            abort(403);
        }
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
                    TABLE_ROWS as rows,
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

    public function getMigrationData(): array
    {
        try {
            return DB::table('migrations')
                ->orderBy('batch', 'desc')
                ->orderBy('id', 'desc')
                ->get()
                ->toArray();
        } catch (\Exception $e) {
            return [];
        }
    }

    public function runArtisanCommand(string $command)
    {
        $allowedCommands = [
            'cache:clear',
            'config:clear',
            'view:clear',
            'route:clear',
            'queue:restart',
            'migrate:status',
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
            $this->artisanOutput = Artisan::output();
            Notification::make()
                ->title('Command Executed')
                ->success()
                ->body("Successfully ran: {$command}")
                ->send();
        } catch (\Exception $e) {
            $this->artisanOutput = $e->getMessage();
            Notification::make()
                ->title('Command Failed')
                ->danger()
                ->body($e->getMessage())
                ->send();
        }
    }

    public function executeSql()
    {
        $this->sqlError = null;
        $this->sqlResults = [];

        $query = trim($this->sqlQuery);

        if (empty($query)) {
            return;
        }

        // Security check: Only SELECT queries allowed
        if (!preg_match('/^select\b/i', $query)) {
            $this->sqlError = 'Only SELECT queries are allowed for security reasons.';

            return;
        }

        try {
            $results = DB::select($query);

            if (empty($results)) {
                $this->sqlResults = [];

                return;
            }

            // Convert objects to arrays for easier manipulation in blade
            $this->sqlResults = array_map(function ($item) {
                return (array) $item;
            }, array_slice($results, 0, 100)); // Limit to first 100 rows

        } catch (\Exception $e) {
            $this->sqlError = $e->getMessage();
        }
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('clear_output')
                ->label('Clear Log')
                ->color('gray')
                ->action(fn () => $this->artisanOutput = ''),
        ];
    }
}
