<?php
namespace Classes\Traits;

session_start();

/**
 * Handling server sessions
 */
trait SessionHandlerTrait
{
    public function startSession()
    {
        if (session_status() !== 2) {
            session_start();
        }
    }
    /**
     * Initializes the session | cookie for the registered user
     * @return void
     */
    public function initUserSession($user): void
    {   
        // $this->startSession();

        $_SESSION['user'] = [
            'id' => $user['id'],
            'username' => $user['username'],
            'email' => $user['email'],
            'registered' => $user['created_at'],
            'jwt_token' => $user['jwt_token'],
            'jwt_token_expire' => $user['jwt_token_expire'],
            'jwt_token_refresh' => $user['jwt_token_refresh'], // no needed, in the session to be kept in


            // 'api_key' => $user['api_key'],
            // 'bearer_token' => $user['bearer_token'],
        ];
        // setcookie('user', json_encode($_SESSION['user']));
    }

    /**
     * Get the session | cookie for the registered user
     * @return array
     * ? add id part of the session array
     */
    public function getUserSession($user): array
    {   
        return $_SESSION['user'];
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
     * @return ??
     */
    public function checkUserSession($user)
    {
        // var_dump($user, $_SESSION); exit;
        // $this->startSession();

        if ( !isset($_SESSION['user']) && 
            $_SESSION['user']['id'] != $user['id']
        ) {
            return false;
        }

        return $_SESSION['user'];
        // return true;
    }

    /**
     * Set user session key
     */
    public function setUserSession($key, $value)
    {
        // $this->startSession();
        // return $_SESSION;
        // TODO fix the indexing
        $_SESSION['user'][$key] = $value;
        // if (isset($_SESSION[$key])) {
        //     unset($_SESSION[$key]);
        // }    
    }
}
