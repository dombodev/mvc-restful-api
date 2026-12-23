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
            'db_error' => ['db_error', 'signup', true],
        ];
    }

    #[DataProvider('codes')]
    public function testEveryRedirectCodeHasAMessageNextToItsForm(string $code, string $form, bool $isError): void
    {
        $notice = AccountNotice::fromQuery([$code => '']);

        $this->assertNotNull($notice);
        $this->assertSame($form, $notice['form']);
        $this->assertSame($isError, $notice['isError']);
        $this->assertNotSame('', $notice['text']);
    }

    public function testUnknownEmailAndWrongPasswordReadTheSame(): void
    {
        $this->assertSame(
            AccountNotice::fromQuery(['email_not_exist' => '']),
            AccountNotice::fromQuery(['wrong_notvalid_credentials' => ''])
        );
    }

    public function testUnknownCodeShowsNothing(): void
    {
        $this->assertNull(AccountNotice::fromQuery(['<script>' => 'x']));
    }
}
