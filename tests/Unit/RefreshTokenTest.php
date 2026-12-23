<?php

declare(strict_types=1);

namespace Tests\Unit;

use ApiSimulatedURI\Classes\JWTCodec;
use Classes\Login;
use PHPUnit\Framework\TestCase;

class RefreshTokenTest extends TestCase
{
    private const USER = ['id' => 1, 'email' => 'demo@example.test'];

    private JWTCodec $codec;
    private Login $login;

    protected function setUp(): void
    {
        // Login opens a database connection in its constructor; tokens don't need one
        $this->codec = new JWTCodec('test-key');
        $this->login = (new \ReflectionClass(Login::class))->newInstanceWithoutConstructor();
        (new \ReflectionProperty(Login::class, 'jwtCodec'))->setValue($this->login, $this->codec);
    }

    public function testRefreshTokenGivesAnAccessTokenForItsOwner(): void
    {
        $token = $this->refreshWith($this->login->generateUserJWTRefresh(self::USER));

        $this->assertIsArray($token);
        $payload = $this->codec->decode($token['jwt_token']);
        $this->assertIsArray($payload);
        $this->assertSame(1, $payload['sub']);
        $this->assertSame('demo@example.test', $payload['email']);
    }

    public function testAccessTokenCannotRefresh(): void
    {
        $this->assertSame(
            'Signature mismatch',
            $this->refreshWith($this->login->generateUserJWT(self::USER)['jwt_token'])
        );
    }

    public function testAnotherUsersRefreshTokenIsRefused(): void
    {
        $this->assertSame(
            'Signature mismatch',
            $this->refreshWith($this->login->generateUserJWTRefresh(['id' => 2]))
        );
    }

    public function testExpiredRefreshTokenIsRefused(): void
    {
        $this->assertSame(
            'Signature expired',
            $this->refreshWith($this->codec->encode(['sub' => 1, 'type' => 'refresh', 'exp' => time() - 1]))
        );
    }

    public function testMalformedRefreshTokenIsRefused(): void
    {
        $this->assertSame('Signature mismatch', $this->refreshWith('not-a-token'));
    }

    /**
     * @return array{jwt_token: string, jwt_token_expire: int}|string
     */
    private function refreshWith(string $token): array|string
    {
        return $this->login->refreshUserJWT(self::USER + ['jwt_token_refresh' => $token]);
    }
}
