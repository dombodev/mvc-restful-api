<?php
// Custom ini settiongs
declare(strict_types=1);

namespace ApiSimulatedURI\Classes;

// Uses Class|Namespace 
use ApiSimulatedURI\Classes\Database;
use Classes\Environment;
use Classes\Login;
class Authentication
{
    private Database $database;    
    private Environment $environment;
    private Login $login;

    public function __construct()
    {
        $this->environment = new Environment();
        $env = $this->environment->getEnvAsArray();

        $this->database = new Database($env['DB_HOST'], $env['DB_DATABASE'], $env['DB_USERNAME'], $env['DB_PASSWORD']);

        $this->login = new Login();
    }

    /**
     * Authenticate the user based on the http request parameters
     * @return bool
     */
    public function authHttpRequest(): ?bool
    {
        if ( !isset($_SERVER['HTTP_X_API_KEY']) || !isset($_SERVER['HTTP_X_USER_EMAIL']) ) {
            return null;
        }
        
        // Check db credentials
        list($apiToken, $email) = array($_SERVER['HTTP_X_API_KEY'], $_SERVER['HTTP_X_USER_EMAIL']);
        $record = $this->login->apiTokenCompare($apiToken, $email);
        
        if ($record == 0) {
            return false;
        }

        return true;
    }

    /**
     * Compare the Http Authorization header with the data from the database
     * @return bool|null
     */
    public function authBearerHttpAuthorization()
    {
        // Retrieve the Authorization header value
        $authorizationHeader = $_SERVER['HTTP_AUTHORIZATION'];

        // Check if the Authorization header exists and starts with "Bearer"
        if ($authorizationHeader && strpos($authorizationHeader, 'Bearer ') === 0) {
            // Extract the token from the header
            $token = substr($authorizationHeader, 7);

            $requestAuthData = json_decode(base64_decode($token), true); // decode the user data

            // Check db credentials
            list('api_key' => $apiToken, 'email' => $email) = $requestAuthData;
            $record = $this->login->apiTokenCompare($apiToken, $email);
            
            // Not authenticated
            if ($record == 0) {
                return false;
            }

            // Authenticated
            return true;
        } else {
            // Authorization header is missing or malformed
            return null;
        }
    }

}

