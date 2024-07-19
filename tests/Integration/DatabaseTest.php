<?php

namespace Tests\Integration;

use PHPUnit\Framework\TestCase;
use ApiSimulatedURI\Classes\Database;

class DatabaseTest extends TestCase
{
    private $database;
    public function setUp(): void
    {
        $this->database = new Database('localhost', 'database', 'user', 'password');
    }
    public function testGetConnection()
    {
        $this->assertInstanceOf(
            \PDO::class,
            $this->database->getConnection(),
            'The Database class is not returning a PDO object'
        );
    }
}
