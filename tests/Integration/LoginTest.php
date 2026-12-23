<?php

declare(strict_types=1);

namespace Tests\Integration;

use ApiSimulatedURI\Classes\JWTCodec;
use Classes\Config;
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

    /**
     * @return array<string, array{string}>
     */
    public static function unusableRefreshTokens(): array
    {
        $payload = ['sub' => 1, 'type' => 'refresh', 'exp' => time() + 1800];

        return [
            'signed before SECRET_KEY changed' => [(new JWTCodec('the-previous-key'))->encode($payload)],
            'not a token at all' => ['garbage'],
        ];
    }

    #[DataProvider('unusableRefreshTokens')]
    public function testLoginReplacesAnUnusableRefreshToken(string $stored): void
    {
        $_POST = ['username' => 'test', 'email' => 'key@example.test', 'password' => 'simple-password'];
        $this->login->save();
        $this->connection
            ->prepare('UPDATE login SET jwt_token_refresh = ? WHERE email = ?')
            ->execute([$stored, $_POST['email']]);

        $this->assertTrue($this->login->checkUser());

        $payload = (new JWTCodec(Config::get('SECRET_KEY')))->decode($_SESSION['user']['jwt_token_refresh']);
        $this->assertIsArray($payload);
        $this->assertSame($_SESSION['user']['id'], $payload['sub']);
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
