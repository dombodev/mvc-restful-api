<?php
namespace Classes;

use Classes\View;

use ApiSimulatedURI\Classes\ApiController;
use ApiSimulatedURI\Classes\Validator;

session_start(); // Session start
class AppController
{
    private View $view;    
    private ApiController $apiController;
    public function __construct()
    {   
        $this->view = new View();
        $this->apiController = new ApiController();
        Validator::setCSRFToken();
    }

    /**
     * Handle the incoming form request and processing it to the API
     * @param string $uri
     * @return 
     */

    public function handleRequest(string $uri = '')
    {
        // var_dump($_SESSION, $requestData, $this->validator);
        if ( $_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit']) && $_POST['submit'] == 'submit') {
            // Validate the form before sending to the API
            $validatedForm = Validator::validateForm($_POST);
            // var_dump($validatedForm);
            if( $validatedForm === null){
                echo $this->view->render('error');
                exit();
            }
            // API request to ApiSimulatedURI/indeex, via the Request object => then use the ApiController for routing ? 
            $apiResponse = $this->apiController->processRequest($validatedForm);
            // var_dump(http_response_code(), $apiResponse, get_headers("http://training.local/api2/public/index.php"));
            // TODO: based on the response make dynamic view rendering
            $this->view->renderTemplate('table', $apiResponse);
        }else{
            echo $this->view->render('home');
        }        
    }
       


}