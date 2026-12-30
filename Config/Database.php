<?php

class Database
{
    private static function loadEnv(): array
    {
        $envPath = dirname(__DIR__) . '/.env';
        if (!is_file($envPath)) {
            return [];
        }

        return parse_ini_file($envPath) ?: [];
    }

    public static function getConnection(): mysqli
    {
        $env = self::loadEnv();
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

        $conn = new mysqli(
            $env['DB_HOST'] ?? '127.0.0.1',
            $env['DB_USER'] ?? 'root',
            $env['DB_PASS'] ?? '',
            $env['DB_NAME'] ?? 'library_management',
            (int) ($env['DB_PORT'] ?? 3306)
        );
        $conn->set_charset('utf8mb4');

        return $conn;
    }

    public static function connect(): PDO
    {
        $env = self::loadEnv();
        $host = $env['DB_HOST'] ?? '127.0.0.1';
        $port = $env['DB_PORT'] ?? '3306';
        $name = $env['DB_NAME'] ?? 'library_management';
        $user = $env['DB_USER'] ?? 'root';
        $pass = $env['DB_PASS'] ?? '';

        return new PDO(
            "mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4",
            $user,
            $pass,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]
        );
    }
}
