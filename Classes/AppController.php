<?php
namespace Classes;

use Classes\View;
use Classes\Database;
use Classes\Environment;

class AppController
{
    private Database $model;
    private View $view;
    private Environment $environment;
    public function __construct()
    {   
        $this->environment = new Environment();
        $env = $this->environment->getEnvAsArray();

        $this->model = new Database($env['DB_HOST'], $env['DB_DATABASE'], $env['DB_USERNAME'], $env['DB_PASSWORD']);        
        $this->view = new View();
    }

    /**
     * Handle the request
     * @param string $uri
     * @return 
     */

    public function handleRequest($uri = '')
    {
        // Sanitize and validate
        switch($uri){
            case '':
                echo $this->view->render('home');
            break;
            // default:
            //     echo $this->view->render('error');
            // break;

        }
        
    }

    // private function getQueryString($request)
    // {
    //     $queryString = $_SERVER['']
    // }

    public function test()
    {
        // echo 'App controller is working';
        echo $this->model->test();
        
    }
    


}