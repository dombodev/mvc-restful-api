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

    public function base()
    {
        // return '1111';
        return print_r($_SERVER);
    }

}

