<?php

declare(strict_types=1);

namespace Classes;

/**
 * Flash messages: login.php and register.php store a code before redirecting,
 * and the next page shows its message once
 */
class AccountNotice
{
    // Used for both causes, so logging in doesn't reveal which emails have an account
    private const NO_MATCH = "That email and password don't match. Check both and try again.";

    private const FORM_EXPIRED = 'Your session had ended, so nothing was sent. Try again.';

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
        'login_form_expired' => ['login', true, self::FORM_EXPIRED],
        'signup_form_expired' => ['signup', true, self::FORM_EXPIRED],
        'invalid_username' => ['signup', true, 'Enter a user name of up to 255 characters.'],
        'invalid_email' => ['signup', true, "That isn't a valid email address."],
        'empty_password' => ['signup', true, 'Enter a password.'],
        'db_error' => ['signup', true, "The account couldn't be saved. Try again."],
    ];

    public static function flash(string $code): void
    {
        $_SESSION['notice'] = $code;
    }

    /**
     * Take the stored message, so a reload doesn't show it again
     * @return array{form: string, isError: bool, text: string}|null
     */
    public static function pull(): ?array
    {
        $code = $_SESSION['notice'] ?? '';
        unset($_SESSION['notice']);

        if (!isset(self::NOTICES[$code])) {
            return null;
        }

        [$form, $isError, $text] = self::NOTICES[$code];

        return ['form' => $form, 'isError' => $isError, 'text' => $text];
    }
}
