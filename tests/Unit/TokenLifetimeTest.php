<?php

declare(strict_types=1);

namespace Tests\Unit;

use ApiSimulatedURI\Classes\JWTCodec;
use Classes\Login;
use PHPUnit\Framework\TestCase;

class TokenLifetimeTest extends TestCase
{
    public function testRefreshTokenOutlivesTheAccessToken(): void
    {
        // Login opens a database connection in its constructor; tokens don't need one
        $codec = new JWTCodec('test-key');
        $login = (new \ReflectionClass(Login::class))->newInstanceWithoutConstructor();
        (new \ReflectionProperty(Login::class, 'jwtCodec'))->setValue($login, $codec);
        $user = ['id' => 1, 'email' => 'demo@example.test'];

        $access = $codec->decode($login->generateUserJWT($user)['jwt_token']);
        $refresh = $codec->decode($login->generateUserJWTRefresh($user));

        $this->assertIsArray($access);
        $this->assertIsArray($refresh);
        $this->assertGreaterThan($access['exp'], $refresh['exp']);
    }
}
