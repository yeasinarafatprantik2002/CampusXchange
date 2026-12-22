<?php

class Database
{
    public static function connect(): PDO
    {
        $host = getenv('CAMPUS_DB_HOST') ?: '127.0.0.1';
        $username = getenv('CAMPUS_DB_USER') ?: 'root';
        $password = getenv('CAMPUS_DB_PASSWORD') ?: '';
        $database = getenv('CAMPUS_DB_NAME') ?: 'campusxchange';
        $dsn = "mysql:host={$host};dbname={$database};charset=utf8mb4";

        return new PDO($dsn, $username, $password, array(
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ));
    }
}
