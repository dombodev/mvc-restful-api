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
        // var_dump($_SERVER['REQUEST_METHOD'], $_SERVER['QUERY_STRING'], $_REQUEST); exit;
        if ( isset($_POST['submit']) ) {
            // var_dump($_POST);exit;
            $requestData = $_POST;
            switch ($requestData['rest_form_method']) {
                // INFO : 1/ We send POST from the form!!! 2.process all the data and => make the REQUEST to the API with all the props assigned accordingly and making the correct request via curl etc
                case 'POST':
                    var_dump('$_POST');
                    break;
                case 'GET':
                    // var_dump('$_GET');
                    $movies = $this->model->getMovies();
                    // var_dump($movies);
                    $this->view->renderTemplate('table', $movies);
                    break;
                default:
                    $this->view->render('error');
                    break;
            }
        }else{
            echo $this->view->render('home');
        }

        
        // if (isset($_GET['action'])) {
        //     var_dump('asssssssssss'); exit;
        //     switch ($_GET['action']) {
        //         case 'list':
        //             $movies = $this->model->getMovies();
        //             $this->view->renderTemplate($movies);
        //             break;
        //         case 'create':
        //             // if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        //             //     $name = $_POST['name'];
        //             //     $description = $_POST['description'];
        //             //     $this->model->createTask($name, $description);
        //             //     header('Location: index.php?action=list');
        //             // } else {
        //             //     $this->view->showCreateForm();
        //             // }
        //             // break;
        //         default:
        //             $this->view->render('error');
        //             //showError('Invalid action');
        //     }
        // } else {
        //     // var_dump('elsse case'); exit;
        //     // $this->view->showHome();
        //     echo $this->view->render('home');

        // }
        //


        // Sanitize and validate
        // switch($uri){
        //     case '':
        //         echo $this->view->render('home');
        //     break;
        //     // default:
        //     //     echo $this->view->render('error');
        //     // break;

        // }
        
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