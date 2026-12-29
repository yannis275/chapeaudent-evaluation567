<?php

declare(strict_types=1);

class Connection
{
    public static function connect(): PDO
    {
        $config = parse_ini_file(__DIR__ . '/../../.env');

        return new PDO(
            "mysql:host={$config['DB_HOST']};dbname={$config['DB_NAME']};charset=utf8mb4",
            $config['DB_USER'],
            $config['DB_PASSWORD'],
            [
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]
        );
    }
}
