<?php
function connectDB(): mysqli
{
    $env = parse_ini_file(__DIR__ . '/../../.env') ?: [];
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $conn = new mysqli(
        $env['DB_HOST'] ?? 'localhost',
        $env['DB_USER'] ?? 'root',
        $env['DB_PASS'] ?? '',
        $env['DB_NAME'] ?? 'library_management'
    );
    $conn->set_charset('utf8mb4');
    return $conn;
}