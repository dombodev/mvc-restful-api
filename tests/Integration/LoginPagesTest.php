<?php

declare(strict_types=1);

namespace Tests\Integration;

use Classes\Config;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Logs in to the running app over HTTP, because the session ID only shows in
 * the cookie. Uses the demo account and creates no rows.
 */
class LoginPagesTest extends TestCase
{
    private const DEMO = ['email' => 'demo@example.test', 'password' => 'demo-password'];

    private string $cookie = '';

    public function testLoginChangesTheSessionId(): void
    {
        $csrfToken = $this->openForms();
        $before = $this->cookie;

        $location = $this->request('login.php', self::DEMO + ['csrf_token' => $csrfToken])['location'];

        $this->assertSame('login.php', $location);
        $this->assertNotSame($before, $this->cookie);
        $this->assertStringContainsString('Your access token', $this->request('login.php')['body']);

        // The session from before the login must not be logged in
        $this->cookie = $before;
        $this->assertSame('register.php', $this->request('login.php')['location']);
    }

    public function testCsrfTokenFromBeforeTheLoginIsNotReused(): void
    {
        $before = $this->openForms();
        $this->request('login.php', self::DEMO + ['csrf_token' => $before]);

        $this->assertNotSame($before, $this->openForms());
    }

    public function testSigningUpWithAnExistingAccountChangesTheSessionId(): void
    {
        $csrfToken = $this->openForms();
        $before = $this->cookie;

        $form = self::DEMO + ['username' => 'demo', 'csrf_token' => $csrfToken];

        $this->assertSame('login.php', $this->request('register.php', $form)['location']);
        $this->assertNotSame($before, $this->cookie);
    }

    /**
     * @return array<string, array{string, array<string, mixed>}>
     */
    public static function untrustedForms(): array
    {
        return [
            'login without token' => ['login.php', []],
            'login with wrong token' => ['login.php', ['csrf_token' => 'wrong']],
            'login with array token' => ['login.php', ['csrf_token' => ['wrong']]],
            'sign-up without token' => ['register.php', []],
            'sign-up with wrong token' => ['register.php', ['csrf_token' => 'wrong']],
        ];
    }

    /**
     * @param array<string, mixed> $token
     */
    #[DataProvider('untrustedForms')]
    public function testFormWithoutItsCsrfTokenIsRefused(string $page, array $token): void
    {
        $this->openForms();

        $answer = $this->request($page, self::DEMO + ['username' => 'demo'] + $token);

        $this->assertSame('register.php', $answer['location']);
        $this->assertStringContainsString('Your session had ended', $this->request('register.php')['body']);
    }

    /**
     * Load the login and sign-up forms, and return the CSRF token both carry
     */
    private function openForms(): string
    {
        $found = preg_match_all('/name="csrf_token" value="(\w+)"/', $this->request('register.php')['body'], $matches);

        $this->assertSame(2, $found, 'Both forms must carry the token');
        $this->assertSame($matches[1][0], $matches[1][1]);

        return $matches[1][0];
    }

    /**
     * @param array<string, mixed>|null $form sent as a POST when given
     * @return array{location: string, body: string}
     */
    private function request(string $page, ?array $form = null): array
    {
        $location = '';
        $curl = curl_init(dirname(Config::get('API_URI')) . '/public/' . $page);
        curl_setopt_array($curl, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => $this->cookie === '' ? [] : ['Cookie: ' . $this->cookie],
            CURLOPT_HEADERFUNCTION => function ($curl, string $header) use (&$location): int {
                if (preg_match('/^Set-Cookie: (PHPSESSID=[^;]+)/i', $header, $match) === 1) {
                    $this->cookie = $match[1];
                }
                if (preg_match('/^Location: (\S+)/i', $header, $match) === 1) {
                    $location = $match[1];
                }

                return strlen($header);
            },
        ]);

        if ($form !== null) {
            curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($form));
        }

        return ['body' => (string) curl_exec($curl), 'location' => $location];
    }
}
