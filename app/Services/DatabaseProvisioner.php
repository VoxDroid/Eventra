<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace App\Services;

use Illuminate\Support\Facades\File;
use PDO;
use PDOException;
use RuntimeException;

class DatabaseProvisioner
{
    protected static bool $hasBootstrapped = false;

    public static function resetBootstrapState(): void
    {
        self::$hasBootstrapped = false;
    }

    /**
     * Ensure the default connection's database exists before migration commands run.
     */
    public function ensureDefaultDatabaseExists(): void
    {
        if (self::$hasBootstrapped) {
            return;
        }

        self::$hasBootstrapped = true;

        $defaultConnection = config('database.default');

        if (!\is_string($defaultConnection) || $defaultConnection === '') {
            return;
        }

        $connection = config("database.connections.{$defaultConnection}");

        if (!\is_array($connection)) {
            return;
        }

        $driver = (string) ($connection['driver'] ?? '');

        match ($driver) {
            'sqlite' => $this->ensureSqliteDatabaseExists($connection),
            'mysql', 'mariadb' => $this->ensureMysqlDatabaseExists($connection),
            'pgsql' => $this->ensurePostgresDatabaseExists($connection),
            default => null,
        };
    }

    /**
     * Create a PDO instance for server-level provisioning.
     */
    protected function createPdo(string $dsn, string $username, string $password): PDO
    {
        return new PDO($dsn, $username, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ]);
    }

    /**
     * Create the SQLite file if it does not exist yet.
     *
     * @param  array<string, mixed>  $connection
     */
    protected function ensureSqliteDatabaseExists(array $connection): void
    {
        $database = (string) ($connection['database'] ?? '');

        if ($database === '' || $database === ':memory:') {
            return;
        }

        if (!\str_starts_with($database, '/')) {
            $database = base_path($database);
        }

        $directory = \dirname($database);

        if (!File::isDirectory($directory)) {
            File::ensureDirectoryExists($directory);
        }

        if (!File::exists($database)) {
            File::put($database, '');
        }
    }

    /**
     * Create the MySQL/MariaDB database if it does not exist.
     *
     * @param  array<string, mixed>  $connection
     */
    protected function ensureMysqlDatabaseExists(array $connection): void
    {
        $database = (string) ($connection['database'] ?? '');

        if ($database === '') {
            return;
        }

        $charset = (string) ($connection['charset'] ?? 'utf8mb4');
        $collation = (string) ($connection['collation'] ?? 'utf8mb4_unicode_ci');
        $username = (string) ($connection['username'] ?? '');
        $password = (string) ($connection['password'] ?? '');
        $socket = (string) ($connection['unix_socket'] ?? '');

        if ($socket !== '') {
            $dsn = "mysql:unix_socket={$socket};charset={$charset}";
        } else {
            $host = (string) ($connection['host'] ?? '127.0.0.1');
            $port = (string) ($connection['port'] ?? '3306');
            $dsn = "mysql:host={$host};port={$port};charset={$charset}";
        }

        try {
            $pdo = $this->createPdo($dsn, $username, $password);
        } catch (PDOException $exception) {
            throw new RuntimeException('Unable to connect to the MySQL server to provision the database.', previous: $exception);
        }

        $safeDatabase = \str_replace('`', '``', $database);
        $statement = "CREATE DATABASE IF NOT EXISTS `{$safeDatabase}`";

        if ($this->isSafeMysqlToken($charset) && $this->isSafeMysqlToken($collation)) {
            $statement .= " CHARACTER SET {$charset} COLLATE {$collation}";
        }

        $pdo->exec($statement);
    }

    /**
     * Create the PostgreSQL database if it does not exist.
     *
     * @param  array<string, mixed>  $connection
     */
    protected function ensurePostgresDatabaseExists(array $connection): void
    {
        $database = (string) ($connection['database'] ?? '');

        if ($database === '') {
            return;
        }

        $host = (string) ($connection['host'] ?? '127.0.0.1');
        $port = (string) ($connection['port'] ?? '5432');
        $username = (string) ($connection['username'] ?? '');
        $password = (string) ($connection['password'] ?? '');
        $maintenanceDatabase = (string) ($connection['maintenance_database'] ?? 'postgres');

        $dsn = "pgsql:host={$host};port={$port};dbname={$maintenanceDatabase}";

        try {
            $pdo = $this->createPdo($dsn, $username, $password);
        } catch (PDOException $exception) {
            throw new RuntimeException('Unable to connect to the PostgreSQL server to provision the database.', previous: $exception);
        }

        $check = $pdo->prepare('SELECT 1 FROM pg_database WHERE datname = :database');
        $check->execute(['database' => $database]);

        if ($check->fetchColumn()) {
            return;
        }

        $safeDatabase = \str_replace('"', '""', $database);
        $pdo->exec("CREATE DATABASE \"{$safeDatabase}\"");
    }

    protected function isSafeMysqlToken(string $token): bool
    {
        return (bool) \preg_match('/^[a-zA-Z0-9_]+$/', $token);
    }
}
