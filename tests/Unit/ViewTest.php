<?php

declare(strict_types=1);

namespace Tests\Unit;

use ApiSimulatedURI\Classes\JWTCodec;
use ApiSimulatedURI\Classes\Validator;
use Classes\ResponseConsole;
use Classes\View;
use PHPUnit\Framework\TestCase;

class ViewTest extends TestCase
{
    protected function tearDown(): void
    {
        unset($_SESSION['user']);
    }

    public function testEveryPageSharesOneLayout(): void
    {
        $this->logIn('demo@example.test');
        $console = new ResponseConsole('GET', 'movies', '1', '{"status_code":200,"records":[{"id":1}]}');

        foreach (['home', 'response', 'token', 'account', 'error'] as $view) {
            $html = $this->render($view, ['console' => $console]);

            $this->assertSame(1, substr_count($html, '<!DOCTYPE html>'), $view);
            $this->assertSame(1, substr_count($html, 'css/app.css'), $view);
            $this->assertStringContainsString('</html>', $html, $view);
        }
    }

    public function testLoggedOutVisitorIsToldTheApiWillRefuse(): void
    {
        $html = $this->render('home');

        $this->assertStringContainsString('You are not logged in', $html);
        $this->assertStringNotContainsString('Log out', $html);
    }

    public function testEveryLogoutControlSubmitsTheProtectedForm(): void
    {
        $this->logIn('demo@example.test');
        $body = '{"status_code":401,"error":"The credentials are not valid"}';
        $refused = new ResponseConsole('GET', 'movies', '1', $body);

        $html = $this->render('response', ['console' => $refused]);

        $this->assertStringContainsString('<form id="logout_form" action="logout.php" method="POST">', $html);
        $this->assertStringContainsString('value="' . $_SESSION['csrf_token'] . '"', $html);
        $this->assertStringContainsString('form="logout_form"', $html);
        $this->assertStringNotContainsString('href="logout.php"', $html);
    }

    public function testExpiredTokenIsAnnouncedBeforeSending(): void
    {
        $this->logIn('demo@example.test');
        $this->assertStringNotContainsString('Your token has expired', $this->render('home'));

        $_SESSION['user']['jwt_token_expire'] = time() - 1;
        $this->assertStringContainsString('Your token has expired', $this->render('home'));
    }

    public function testUserDataIsEscaped(): void
    {
        $this->logIn('"><script>alert(1)</script>@example.test');

        foreach (['home', 'token'] as $view) {
            $this->assertStringNotContainsString('<script>alert(1)', $this->render($view), $view);
        }
    }

    public function testTokensStayOutOfThePages(): void
    {
        $this->logIn('demo@example.test');

        $this->assertStringNotContainsString($_SESSION['user']['jwt_token'], $this->render('home'));
        $this->assertStringNotContainsString('refresh-token-value', $this->render('token'));
    }

    public function testInvalidFormPrintsNothingItself(): void
    {
        $this->expectOutputString('');

        $this->assertNull(Validator::validateForm(['rest_form_method' => 'PATCH']));
    }

    /**
     * @param array<string, mixed> $data
     */
    private function render(string $view, array $data = []): string
    {
        ob_start();
        (new View())->render($view, $data);

        return (string) ob_get_clean();
    }

    private function logIn(string $email): void
    {
        $expires = time() + 300;
        $_SESSION['user'] = [
            'id' => 1,
            'email' => $email,
            'registered' => '2024-06-05 12:00:00',
            'jwt_token' => (new JWTCodec('test-key'))->encode(['sub' => 1, 'email' => $email, 'exp' => $expires]),
            'jwt_token_expire' => $expires,
            'jwt_token_refresh' => 'refresh-token-value',
        ];
    }
}
