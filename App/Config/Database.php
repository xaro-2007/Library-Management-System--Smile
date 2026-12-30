<?php

require_once __DIR__ . '/../../Config/Database.php';
class Database
{
    public static function connect(): PDO
    {
        return new PDO(
            'mysql:host=localhost;dbname=library_management;charset=utf8mb4',
            'root',
            '',
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]
        );
    }
}