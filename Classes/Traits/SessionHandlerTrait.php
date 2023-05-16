<?php
namespace Classes\Traits;
/**
 * Handling server sessions
 */
trait SessionHandlerTrait
{
    public function startSession()
    {
        session_start();
    }
    /**
     * Initializes the session | cookie for the registered user
     * @return void
     */
    public function initUserSession($user): void
    {
        $this->startSession();
        $_SESSION['user'] = [
            'username' => $user['username'],
            'email' => $user['email'],
            'registered' => $user['registered'],
            'api_key' => $user['api_key']
        ];
        // setcookie('user', json_encode($_SESSION['user']));
    }

    /**
     * Remove session based on key
     * @return void
     */
    public function unsetSession($key): void
    {
        $this->startSession();
        if (isset($_SESSION[$key])) {
            unset($_SESSION[$key]);
        }        
    }
}
