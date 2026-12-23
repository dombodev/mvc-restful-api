<?php

namespace Tests\Integration;

use PHPUnit\Framework\TestCase;
use ApiSimulatedURI\Classes\Database;

class DatabaseTest extends TestCase
{
    private Database $database;

    public function setUp(): void
    {
        $this->database = new Database($_ENV['DB_HOST'], $_ENV['DB_DATABASE'], $_ENV['DB_USER'], $_ENV['DB_PASSWORD']);
    }
    public function testGetConnection(): void
    {
        $this->assertInstanceOf(
            \PDO::class,
            $this->database->getConnection(),
            'The Database class is not returning a PDO object'
        );
    }
}
