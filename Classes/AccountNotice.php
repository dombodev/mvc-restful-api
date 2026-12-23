<?php

declare(strict_types=1);

namespace Classes;

/**
 * Messages for the codes that login.php and register.php redirect with
 */
class AccountNotice
{
    // Used for both causes, so logging in doesn't reveal which emails have an account
    private const NO_MATCH = "That email and password don't match. Check both and try again.";

    private const NOTICES = [
        'no_session' => ['login', true, 'Log in first to see your token.'],
        'no_such_user' => ['login', true, 'That account no longer exists. Log in with another one.'],
        'email_not_exist' => ['login', true, self::NO_MATCH],
        'wrong_notvalid_credentials' => ['login', true, self::NO_MATCH],
        'no_valid_refresh_token' => [
            'login',
            true,
            "The refresh token saved for this account was signed with a different key, so it can't be used here.",
        ],
        'registered' => ['login', false, 'Your account is ready. Log in to get a token.'],
        'email_taken' => ['signup', true, 'That email already has an account. Log in instead.'],
        'db_error' => ['signup', true, "The account couldn't be saved. Try again."],
    ];

    /**
     * @param array<mixed> $query
     * @return array{form: string, isError: bool, text: string}|null
     */
    public static function fromQuery(array $query): ?array
    {
        foreach (self::NOTICES as $code => [$form, $isError, $text]) {
            if (isset($query[$code])) {
                return ['form' => $form, 'isError' => $isError, 'text' => $text];
            }
        }

        return null;
    }
}
