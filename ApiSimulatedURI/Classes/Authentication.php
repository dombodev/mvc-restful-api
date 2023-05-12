<?php
declare(strict_types=1);
namespace ApiSimulatedURI\Classes;

// use Classes\View;
use ApiSimulatedURI\Classes\Database;
use Classes\Environment;
// use ApiSimulatedURI\Classes\ResourceFactory;

// use ApiSimulatedURI\Models\User;
// use ApiSimulatedURI\Models\Movie;
use ApiSimulatedURI\Models\Login;
class Authentication
{
    private Database $model;    
    private Environment $environment;
    private Login $login;
    // private User $user;
    // private Movie $movie;

    public function __construct()
    {
        $this->environment = new Environment();
        $env = $this->environment->getEnvAsArray();

        $this->model = new Database($env['DB_HOST'], $env['DB_DATABASE'], $env['DB_USERNAME'], $env['DB_PASSWORD']);

        $this->login = new Login($this->model);
        // $this->user = new User($this->model);
        // $this->movie = new Movie($this->model);
    }

    public function checkApiToken()
    {
        // return $_SERVER;
        // return getallheaders();
        // return true;
        // return print_r($_SERVER);
        // Failing some cases? 
        if (!isset($_SERVER['HTTP_X_API_KEY']) || !isset($_SERVER['HTTP_X_USER_EMAIL'])) {
            return null;
            exit();
        }
        
        list($apiToken, $email) = array($_SERVER['HTTP_X_API_KEY'], $_SERVER['HTTP_X_USER_EMAIL']);
        $record = $this->login->apiTokenCompare($apiToken, $email);

        if ($record == 0) {
            return false;
            exit();
        }
    }

}

