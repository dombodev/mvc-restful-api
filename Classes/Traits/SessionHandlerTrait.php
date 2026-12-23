<?php

namespace Classes\Traits;

/**
 * Handling server sessions
 */
trait SessionHandlerTrait
{
    /**
     * Initializes the session | cookie for the registered user
     * @param array<mixed> $user
     * @return void
     */
    public function initUserSession(array $user): void
    {
        $_SESSION['user'] = [
            'id' => $user['id'],
            'email' => $user['email'],
            'registered' => $user['created_at'],
            'jwt_token' => $user['jwt_token'],
            'jwt_token_expire' => $user['jwt_token_expire'],
            'jwt_token_refresh' => $user['jwt_token_refresh']
        ];
    }

    /**
     * Move a fresh login to a new session ID, so an ID someone planted or saw before it is worthless
     * @return void
     */
    public function renewSession(): void
    {
        session_regenerate_id(true);
        unset($_SESSION['csrf_token']); // known to whoever knew the old session
    }

    /**
     * Check if user session is active
     * @param array<mixed> $user
     * @return array<mixed>|bool
     */
    public function checkUserSession(array $user): array|bool
    {
        if (
            !isset($_SESSION['user']) ||
            $_SESSION['user']['id'] != $user['id']
        ) {
            return false;
        }

        return $_SESSION['user'];
    }
}
