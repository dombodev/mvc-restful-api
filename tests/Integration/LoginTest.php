<?php

declare(strict_types=1);

namespace Tests\Integration;

use Classes\Login;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Registers and logs in against the database from the environment, inside a
 * transaction that is rolled back.
 */
class LoginTest extends TestCase
{
    private Login $login;
    private \PDO $connection;

    protected function setUp(): void
    {
        $this->login = new Login();
        $this->connection = (new \ReflectionProperty(Login::class, 'databaseConnection'))->getValue($this->login);
        $this->connection->beginTransaction();
    }

    protected function tearDown(): void
    {
        $this->connection->rollBack();
        $_POST = [];
        unset($_SESSION['user']);
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function accounts(): array
    {
        return [
            'plain' => ['plain@example.test', 'simple-password'],
            'password with HTML characters' => ['chars@example.test', 'p&ss<w>"o\'rd'],
            'email with an apostrophe' => ["o'brien@example.test", 'simple-password'],
        ];
    }

    #[DataProvider('accounts')]
    public function testRegisteredAccountCanLogIn(string $email, string $password): void
    {
        $_POST = ['username' => 'test', 'email' => $email, 'password' => $password];

        $this->assertNull($this->login->checkUser());
        $this->assertTrue($this->login->save());
        $this->assertTrue($this->login->checkUser());
        $this->assertSame($email, $_SESSION['user']['email']);
    }

    public function testWrongPasswordIsRefused(): void
    {
        $_POST = ['email' => 'demo@example.test', 'password' => 'wrong'];

        $this->assertFalse($this->login->checkUser());
    }

    public function testMissingFieldsAreRefusedWithoutAnError(): void
    {
        $_POST = [];
        $this->assertNull($this->login->checkUser());

        $_POST = ['email' => ['demo@example.test'], 'password' => ['x']];
        $this->assertNull($this->login->checkUser());
    }
}
