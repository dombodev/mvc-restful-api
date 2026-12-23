<?php

declare(strict_types=1);

namespace Tests\Unit;

use Classes\AccountNotice;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class AccountNoticeTest extends TestCase
{
    /**
     * @return array<string, array{string, string, bool}>
     */
    public static function codes(): array
    {
        return [
            'no_session' => ['no_session', 'login', true],
            'no_such_user' => ['no_such_user', 'login', true],
            'email_not_exist' => ['email_not_exist', 'login', true],
            'wrong_notvalid_credentials' => ['wrong_notvalid_credentials', 'login', true],
            'no_valid_refresh_token' => ['no_valid_refresh_token', 'login', true],
            'registered' => ['registered', 'login', false],
            'email_taken' => ['email_taken', 'signup', true],
            'login_form_expired' => ['login_form_expired', 'login', true],
            'signup_form_expired' => ['signup_form_expired', 'signup', true],
            'invalid_username' => ['invalid_username', 'signup', true],
            'invalid_email' => ['invalid_email', 'signup', true],
            'empty_password' => ['empty_password', 'signup', true],
            'db_error' => ['db_error', 'signup', true],
        ];
    }

    #[DataProvider('codes')]
    public function testEveryRedirectCodeHasAMessageNextToItsForm(string $code, string $form, bool $isError): void
    {
        $notice = $this->pull($code);

        $this->assertNotNull($notice);
        $this->assertSame($form, $notice['form']);
        $this->assertSame($isError, $notice['isError']);
        $this->assertNotSame('', $notice['text']);
    }

    public function testUnknownEmailAndWrongPasswordReadTheSame(): void
    {
        $this->assertSame(
            $this->pull('email_not_exist'),
            $this->pull('wrong_notvalid_credentials')
        );
    }

    public function testUnknownCodeShowsNothing(): void
    {
        $this->assertNull($this->pull('<script>'));
    }

    public function testMessageIsShownOnce(): void
    {
        $this->assertNotNull($this->pull('registered'));
        $this->assertNull(AccountNotice::pull());
    }

    /**
     * @return array{form: string, isError: bool, text: string}|null
     */
    private function pull(string $code): ?array
    {
        AccountNotice::flash($code);

        return AccountNotice::pull();
    }
}
