<?php

declare(strict_types=1);

namespace Tests\Integration;

use ApiSimulatedURI\Classes\ApiController;
use ApiSimulatedURI\Classes\Authentication;
use Classes\Login;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * The real token check in front of the real database, read-only
 */
class ApiAuthenticationTest extends TestCase
{
    private const USER = ['id' => 1, 'email' => 'demo@example.test'];

    protected function tearDown(): void
    {
        unset($_SERVER['HTTP_AUTHORIZATION']);
    }

    public function testAccessTokenIsAccepted(): void
    {
        $this->assertSame(200, $this->requestWith((new Login())->generateUserJWT(self::USER)['jwt_token']));
    }

    public function testRefreshTokenIsNotAnAccessToken(): void
    {
        $this->assertSame(401, $this->requestWith((new Login())->generateUserJWTRefresh(self::USER)));
    }

    /**
     * @return array<string, array{string}>
     */
    public static function brokenTokens(): array
    {
        return [
            'no dots' => ['not-a-token'],
            'two parts' => ['header.payload'],
            'wrong signature' => ['a.b.c'],
        ];
    }

    #[DataProvider('brokenTokens')]
    public function testBrokenTokenIsRefused(string $token): void
    {
        $this->assertSame(401, $this->requestWith($token));
    }

    public function testHomePageTableHidesPersonalData(): void
    {
        $_SERVER['HTTP_AUTHORIZATION'] = '';
        $json = (new ApiController(new Authentication()))
            ->processRequest(['ajax_rest_form_resource' => 'users'], true);
        $rows = json_decode($json, true, 512, JSON_THROW_ON_ERROR)['responseData'];

        $this->assertArrayHasKey('first_name', $rows[0]);
        $this->assertArrayNotHasKey('email', $rows[0]);
        $this->assertArrayNotHasKey('ip_address', $rows[0]);
    }

    private function requestWith(string $token): int
    {
        $_SERVER['HTTP_AUTHORIZATION'] = 'Bearer ' . $token;
        $json = (new ApiController(new Authentication()))
            ->processRequest(['method' => 'GET', 'resource' => 'movies', 'id' => null]);

        return json_decode($json, true, 512, JSON_THROW_ON_ERROR)['status_code'];
    }
}
