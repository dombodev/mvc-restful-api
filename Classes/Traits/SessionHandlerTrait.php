<?php
namespace Classes\Traits;

session_start();

/**
 * Handling server sessions
 */
trait SessionHandlerTrait
{
    /**
     * Initializes the session | cookie for the registered user
     * @return void
     */
    public function initUserSession($user): void
    {   
        $_SESSION['user'] = [
            'id' => $user['id'],
            'email' => $user['email'],
            'registered' => $user['created_at'],
            'jwt_token' => $user['jwt_token'],
            'jwt_token_expire' => $user['jwt_token_expire'],
            'jwt_token_refresh' => $user['jwt_token_refresh']
        ];
        // setcookie('user', json_encode($_SESSION['user']));
    }
    
    /**
     * Remove session based on key
     * @return void
     */
    public function unsetSession($key): void
    {
        // $this->startSession();

        if (isset($_SESSION[$key])) {
            unset($_SESSION[$key]);
        }        
    }

    /**
     * Check if user session is active
     * @return array|bool
     */
    public function checkUserSession($user): array|bool
    {
        if ( !isset($_SESSION['user']) && 
            $_SESSION['user']['id'] != $user['id']
        ) {
            return false;
        }

        return $_SESSION['user'];
    }

    /**
     * Set user session key
     * @param string $key for [user] sessio, @param string $value
     */
    public function setUserSession(string $key, string $value): void
    {
        $_SESSION['user'][$key] = $value;
    }
}
