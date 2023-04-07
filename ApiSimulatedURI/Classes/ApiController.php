<?php
namespace ApiSimulatedURI\Classes;

// use Classes\View;
use Classes\Database;
use Classes\Environment;

use ApiSimulatedURI\Classes\Validator;

class ApiController
{
    private Database $model;    
    private Environment $environment;
    // private Validator $validator;

    public function __construct()
    {
        $this->environment = new Environment();
        $env = $this->environment->getEnvAsArray();

        $this->model = new Database($env['DB_HOST'], $env['DB_DATABASE'], $env['DB_USERNAME'], $env['DB_PASSWORD']);
        
        // $this->validator = new Validator();        
    }

    /**
     * Process the form request and return the response from the api request
     * @param array $requestData 
     * @return 
     */
    public function processFormRequest(array $requestData)
    {
        // var_dump($requestData, $this->validator);
        $validatedForm = Validator::validateForm($requestData);
        var_dump($validatedForm);
        // TODO: Sanitize and validate the request data
        // TODO: Filter the input data based on the request type GET - list only, POST - save data etc...
        if($validatedForm === null){
            return http_response_code(405);            
        }

        // switch($)
        // {

        // }

         try {
            switch($requestData['rest_form_action']){
                case 'list':
                    echo 'list';
                    $movies = $this->model->getMovies();
                    return $movies;
                    // $this->view->renderTemplate($movies);
                    break;
                case 'list_id': 
                    echo 'list id';
                    break;                
                default:
                    throw new \Exception("Action type not allowed");
                }
            }catch(\Exception $ex){
                echo $ex->getMessage();
            }
            
            // var_dump($requestData);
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
    }


        
        
}
