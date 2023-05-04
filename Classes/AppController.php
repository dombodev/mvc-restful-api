<?php
namespace Classes;

use Classes\View;
use Classes\Request;

use ApiSimulatedURI\Classes\Validator;

session_start(); // Session start
class AppController
{
    private View $view;    
    private Request $request;
    public function __construct()
    {   
        $this->view = new View();
        $this->request = new Request;

        Validator::setCSRFToken();
    }

    /**
     * Handle the incoming form request and processing it to the API
     * @param string $uri
     * @return 
     */

    public function handleRequest()
    {
        // var_dump($_SESSION, $requestData, $this->validator);
        if ( $_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit']) && $_POST['submit'] == 'submit') {
            // Validate the form before sending to the API
            $validatedForm = Validator::validateForm($_POST);            
            if( $validatedForm === null){
                echo $this->view->render('error');
                exit();
            }

            ### API request to ApiSimulatedURI/indeex, via the Request object => then use the ApiController for routing ? 
            $apiResponse = $this->request->execute($validatedForm);
            // var_dump($apiResponse, json_decode($apiResponse, true));
            // var_dump(http_response_code(), $apiResponse, get_headers("http://training.local/api2/public/index.php"));

            // $this->view->renderTemplate('table', json_decode($apiResponse, true));
            $this->view->render('response', 
                // compact('result')
                //'status' => 'success',
                json_decode($apiResponse, true)
            );
        }else{
            echo $this->view->render('home');
        }        
    }

}