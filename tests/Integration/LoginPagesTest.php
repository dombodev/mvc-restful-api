<?php

declare(strict_types=1);

namespace Tests\Integration;

use Classes\Config;
use Classes\LoginAttempts;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Logs in to the running app over HTTP, because the session ID only shows in
 * the cookie. Uses the demo account; the only rows it adds are counted login
 * attempts, which it removes again.
 */
class LoginPagesTest extends TestCase
{
    private const DEMO = ['email' => 'demo@example.test', 'password' => 'demo-password'];

    private const NOBODY = 'nobody@example.test';

    private string $cookie = '';
    private string $setCookie = '';

    protected function tearDown(): void
    {
        $attempts = new LoginAttempts(Config::database()->getConnection());
        $attempts->clear(self::DEMO['email']);
        $attempts->clear(self::NOBODY);
    }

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

    public function testSessionCookieIsOutOfReachForScriptsAndOtherSites(): void
    {
        $this->openForms();

        $this->assertMatchesRegularExpression('/; HttpOnly/i', $this->setCookie);
        $this->assertMatchesRegularExpression('/; SameSite=Lax/i', $this->setCookie);
        // The tests use plain HTTP, where a Secure cookie would never come back
        $this->assertDoesNotMatchRegularExpression('/; Secure/i', $this->setCookie);
    }

    public function testInventedSessionIdIsNotAccepted(): void
    {
        $invented = 'PHPSESSID=' . bin2hex(random_bytes(16));
        $this->cookie = $invented;
        $this->openForms();

        $this->assertNotSame($invented, $this->cookie);
    }

    public function testSentRequestShowsTheAnswerAndNoPhpMessage(): void
    {
        $this->request('login.php', self::DEMO + ['csrf_token' => $this->openForms()]);

        $body = $this->request('index.php', [
            'rest_form_method' => 'GET',
            'rest_form_resource' => 'movies',
            'rest_form_resource_id' => '',
            'submit' => 'submit',
            'csrf_token' => $this->openForms(),
        ])['body'];

        $this->assertStringContainsString('200 OK', $body);
        // How PHP prints a warning or a deprecation when APP_ENV is development
        $this->assertDoesNotMatchRegularExpression('~<b>[A-Z][a-z ]+</b>:.* on line <b>~', $body);
    }

    public function testLogoutEndsTheSession(): void
    {
        $this->request('login.php', self::DEMO + ['csrf_token' => $this->openForms()]);
        $loggedIn = $this->cookie;

        $answer = $this->request('logout.php', ['csrf_token' => $this->openForms()]);
        $this->assertSame('index.php?action=logout', $answer['location']);

        $this->cookie = $loggedIn;
        $this->assertSame('register.php', $this->request('login.php')['location']);
        $this->assertNotSame($loggedIn, $this->cookie, 'The old session must be gone, not just emptied');
    }

    public function testLogoutNeedsItsOwnForm(): void
    {
        $this->request('login.php', self::DEMO + ['csrf_token' => $this->openForms()]);

        foreach ([null, [], ['csrf_token' => 'wrong']] as $form) {
            $this->assertSame('index.php', $this->request('logout.php', $form)['location']);
            $this->assertStringContainsString('Your access token', $this->request('login.php')['body']);
        }
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function guessedForms(): array
    {
        return [
            'login' => ['login.php', self::DEMO['email']],
            'login without an account' => ['login.php', self::NOBODY],
            // It logs in when the account exists, so it could be used for guessing too
            'sign-up' => ['register.php', self::DEMO['email']],
        ];
    }

    #[DataProvider('guessedForms')]
    public function testGuessingIsBlockedEvenOnceThePasswordIsRight(string $page, string $email): void
    {
        $form = ['username' => 'demo', 'email' => $email, 'csrf_token' => $this->openForms()];

        for ($attempt = 1; $attempt <= 5; $attempt++) {
            $this->request($page, $form + ['password' => 'wrong']);
            $this->assertStringNotContainsString('Too many tries', $this->request('register.php')['body']);
        }

        $answer = $this->request($page, $form + ['password' => self::DEMO['password']]);

        $this->assertSame('register.php', $answer['location']);
        $this->assertStringContainsString('Too many tries', $this->request('register.php')['body']);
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

        // A logged-in page has a third one, for logging out
        $this->assertGreaterThanOrEqual(2, $found, 'Both forms must carry the token');
        $this->assertCount(1, array_unique($matches[1]));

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
                    $this->setCookie = trim($header);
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
