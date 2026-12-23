<?php

declare(strict_types=1);

namespace Classes;

use ApiSimulatedURI\Classes\Database;

/**
 * The one place that reads settings; every key is explained in .env.example
 */
final class Config
{
    public static function get(string $key): string
    {
        return $_ENV[$key] ?? throw new \RuntimeException("$key is not set. Copy it from .env.example to .env.");
    }

    public static function database(): Database
    {
        return new Database(
            self::get('DB_HOST'),
            self::get('DB_DATABASE'),
            self::get('DB_USER'),
            self::get('DB_PASSWORD')
        );
    }
}
