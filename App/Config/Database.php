<?php

class Database
{
    public static function getConnection(): mysqli
    {
        $envPath = dirname(__DIR__, 2) . '/.env';
        $env = is_file($envPath) ? (parse_ini_file($envPath, false, INI_SCANNER_RAW) ?: []) : [];

        $host = $env['DB_HOST'] ?? '127.0.0.1';
        $port = (int) ($env['DB_PORT'] ?? 3306);
        $dbName = $env['DB_NAME'] ?? 'library_management';
        $user = $env['DB_USER'] ?? 'root';
        $pass = $env['DB_PASS'] ?? '';

        $conn = new mysqli($host, $user, $pass, $dbName, $port);

        if ($conn->connect_error) {
            die('Lỗi kết nối MySQL: ' . $conn->connect_error);
        }

        $conn->set_charset($env['DB_CHARSET'] ?? 'utf8mb4');
        return $conn;
    }
}
