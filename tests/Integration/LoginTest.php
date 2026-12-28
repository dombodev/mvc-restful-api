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

    public function testSecondAccountWithTheSameEmailIsRefused(): void
    {
        $_POST = ['username' => 'first', 'email' => 'twice@example.test', 'password' => 'simple-password'];
        $this->assertTrue($this->login->save());

        // Both sign-ups had passed the "is it taken" check before either one saved
        $_POST = ['username' => 'second', 'email' => 'Twice@example.test', 'password' => 'other-password'];
        $this->assertFalse($this->login->save());

        $saved = $this->connection->query("SELECT username FROM login WHERE email = 'twice@example.test'");
        $this->assertSame(['first'], $saved->fetchAll(\PDO::FETCH_COLUMN));
    }

    public function testSixthAttemptIsBlockedForThatEmailOnly(): void
    {
        $_POST = ['email' => 'demo@example.test', 'password' => 'wrong'];
        for ($attempt = 1; $attempt <= 5; $attempt++) {
            $this->assertTrue($this->login->countAttempt(), "Attempt $attempt");
        }

        $this->assertFalse($this->login->countAttempt());

        $_POST['email'] = 'DEMO@example.test';
        $this->assertFalse($this->login->countAttempt(), 'Other capitals are the same account');

        $_POST['email'] = 'someone-else@example.test';
        $this->assertTrue($this->login->countAttempt());
    }

    public function testBlockEndsFifteenMinutesAfterTheLastCountedAttempt(): void
    {
        $_POST = ['email' => 'demo@example.test', 'password' => 'wrong'];
        for ($attempt = 1; $attempt <= 5; $attempt++) {
            $this->login->countAttempt();
        }

        $this->ageAttempts(14);
        $this->assertFalse($this->login->countAttempt());

        // The refused attempt above must not have started the wait again
        $this->ageAttempts(2);
        $this->assertTrue($this->login->countAttempt());
        $this->assertTrue($this->login->countAttempt(), 'The count starts over');
    }

    public function testRightPasswordStartsTheCountOver(): void
    {
        $_POST = ['email' => 'demo@example.test', 'password' => 'demo-password'];
        for ($attempt = 1; $attempt <= 5; $attempt++) {
            $this->login->countAttempt();
        }
        $this->assertTrue($this->login->checkUser());

        $this->assertTrue($this->login->countAttempt());
    }

    public function testAttemptsAreStoredWithoutTheEmail(): void
    {
        $_POST = ['email' => 'demo@example.test', 'password' => 'wrong'];
        $this->login->countAttempt();

        $stored = $this->connection->query('SELECT * FROM login_attempts')->fetchAll(\PDO::FETCH_ASSOC);
        $this->assertNotEmpty($stored);
        $this->assertStringNotContainsString('demo', (string) json_encode($stored));
    }

    private function ageAttempts(int $minutes): void
    {
        $this->connection->exec(
            "UPDATE login_attempts SET last_attempt_at = last_attempt_at - INTERVAL $minutes MINUTE"
        );
    }
}
