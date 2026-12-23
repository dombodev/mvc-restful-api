<?php

declare(strict_types=1);

namespace Tests\Unit;

use Classes\Login;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class RegistrationTest extends TestCase
{
    private const FORM = ['username' => 'demo', 'email' => 'new@example.test', 'password' => 'secret'];

    public function testCompleteFormIsAccepted(): void
    {
        $this->assertNull(Login::registrationError(self::FORM));
    }

    /**
     * @return array<string, array{array<string, mixed>, string}>
     */
    public static function badFields(): array
    {
        return [
            'not an email' => [['email' => 'nope'], 'invalid_email'],
            'empty email' => [['email' => ''], 'invalid_email'],
            'email as array' => [['email' => ['a@example.test']], 'invalid_email'],
            'blank name' => [['username' => '  '], 'invalid_username'],
            'name longer than the column' => [['username' => str_repeat('a', 256)], 'invalid_username'],
            'empty password' => [['password' => ''], 'empty_password'],
        ];
    }

    /**
     * @param array<string, mixed> $field
     */
    #[DataProvider('badFields')]
    public function testBadFieldIsNamed(array $field, string $code): void
    {
        $this->assertSame($code, Login::registrationError(array_merge(self::FORM, $field)));
    }

    public function testMissingFieldsAreNamed(): void
    {
        $this->assertNotNull(Login::registrationError([]));
    }
}
