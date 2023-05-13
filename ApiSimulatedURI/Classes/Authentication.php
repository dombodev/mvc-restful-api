<?php
declare(strict_types=1);
namespace ApiSimulatedURI\Classes;

use ApiSimulatedURI\Classes\Database;
use Classes\Environment;
use ApiSimulatedURI\Models\Login;
class Authentication
{
    private Database $model;    
    private Environment $environment;
    private Login $login;

    public function __construct()
    {
        $this->environment = new Environment();
        $env = $this->environment->getEnvAsArray();

        $this->model = new Database($env['DB_HOST'], $env['DB_DATABASE'], $env['DB_USERNAME'], $env['DB_PASSWORD']);

        $this->login = new Login($this->model);
    }

    /**
     * Authenticate the user based on the http request parameters
     * @return bool
     */
    public function authHttpRequest(): ?bool
    {
        if ( !isset($_SERVER['HTTP_X_API_KEY']) || !isset($_SERVER['HTTP_X_USER_EMAIL']) ) {
            return null;
            exit();
        }
        
        // Check db credentials
        list($apiToken, $email) = array($_SERVER['HTTP_X_API_KEY'], $_SERVER['HTTP_X_USER_EMAIL']);
        $record = $this->login->apiTokenCompare($apiToken, $email);
        
        if ($record == 0) {
            return false;
            exit();
        }

        return true;
    }

}

