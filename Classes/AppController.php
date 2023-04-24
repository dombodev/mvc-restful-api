<?php
namespace Classes;

use Classes\View;
use Classes\Request;

use ApiSimulatedURI\Classes\ApiController;
use ApiSimulatedURI\Classes\Validator;

session_start(); // Session start
class AppController
{
    private View $view;    
    private ApiController $apiController;
    private Request $request;
    public function __construct()
    {   
        $this->view = new View();
        $this->apiController = new ApiController();
        $this->request = new Request;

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

            ### API request to ApiSimulatedURI/indeex, via the Request object => then use the ApiController for routing ? 
            $apiResponse = $this->request->execute($validatedForm);
            // var_dump($apiResponse);

            // $apiResponse = $this->apiController->processRequest($validatedForm);
            // var_dump(http_response_code(), $apiResponse, get_headers("http://training.local/api2/public/index.php"));

            // TODO: based on the response make dynamic view rendering
            $this->view->renderTemplate('table', json_decode($apiResponse, true));
        }else{
            // TODO: create table to view the data fromn the Resource Data Type based on <select>
            echo $this->view->render('home');
        }        
    }

    protected function getHome()
    {

    }
       


}