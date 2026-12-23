<?php

namespace Tests\Integration;

use PHPUnit\Framework\TestCase;
use ApiSimulatedURI\Classes\Database;
use Classes\Config;

class DatabaseTest extends TestCase
{
    private Database $database;

    public function setUp(): void
    {
        $this->database = Config::database();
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
