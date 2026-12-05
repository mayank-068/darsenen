<?php
declare(strict_types=1);

namespace Darsenne;

use PDO;
use PDOException;

final class Database
{
    private array $config;
    private ?PDO $pdo = null;
    private bool $attempted = false;
    private ?string $lastError = null;

    public function __construct(array $dbConfig)
    {
        $this->config = $dbConfig;
    }

    public function getPdo(): ?PDO
    {
        if ($this->attempted) {
            return $this->pdo;
        }
        $this->attempted = true;

        $driver = (string) ($this->config['driver'] ?? 'mysql');

        try {
            if ($driver === 'sqlite') {
                $path = (string) ($this->config['sqlite_path'] ?? '');
                if ($path === '') {
                    $this->lastError = 'SQLite path not configured.';
                    return null;
                }
                $dir = dirname($path);
                if (!is_dir($dir)) {
                    @mkdir($dir, 0750, true);
                }
                $pdo = new PDO('sqlite:' . $path, null, null, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]);
                $this->ensureSqliteSchema($pdo);
                $this->pdo = $pdo;
                return $this->pdo;
            }

            $host = (string) ($this->config['host'] ?? 'localhost');
            $port = (int) ($this->config['port'] ?? 3306);
            $name = (string) ($this->config['name'] ?? '');
            $user = (string) ($this->config['user'] ?? '');
            $pass = (string) ($this->config['pass'] ?? '');
            $charset = (string) ($this->config['charset'] ?? 'utf8mb4');

            if ($name === '' || $user === '' || str_starts_with($pass, 'CHANGE_ME_')) {
                $this->lastError = 'Database credentials are not configured.';
                return null;
            }

            $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=%s', $host, $port, $name, $charset);
            $this->pdo = new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::ATTR_TIMEOUT => 5,
            ]);
            return $this->pdo;
        } catch (PDOException $e) {
            $this->lastError = 'Database connection unavailable.';
            error_log('[Darsenne DB] Connection failed: ' . $e->getCode());
            return null;
        }
    }

    public function isAvailable(): bool
    {
        return $this->getPdo() !== null;
    }

    public function getLastError(): ?string
    {
        return $this->lastError;
    }

    private function ensureSqliteSchema(PDO $pdo): void
    {
        $pdo->exec(
            'CREATE TABLE IF NOT EXISTS inquiries (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                reference_code TEXT NOT NULL UNIQUE,
                inquiry_type TEXT NOT NULL,
                idempotency_key TEXT NOT NULL UNIQUE,
                service_slug TEXT NULL,
                industry_slug TEXT NULL,
                project_ref TEXT NULL,
                full_name TEXT NOT NULL,
                email TEXT NOT NULL,
                company TEXT NULL,
                message TEXT NOT NULL,
                source_page TEXT NULL,
                submission_status TEXT NOT NULL DEFAULT \'accepted\',
                notification_status TEXT NOT NULL DEFAULT \'pending\',
                notification_recipient TEXT NULL,
                notification_error TEXT NULL,
                notification_attempts INTEGER NOT NULL DEFAULT 0,
                notified_at TEXT NULL,
                created_at TEXT NOT NULL DEFAULT (datetime(\'now\')),
                updated_at TEXT NOT NULL DEFAULT (datetime(\'now\'))
            )'
        );
    }
}
