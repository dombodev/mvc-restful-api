<?php
namespace Classes;

use Classes\View;
use ApiSimulatedURI\Classes\ApiController;

class AppController
{
    private View $view;    
    private ApiController $apiController;
    public function __construct()
    {   
        $this->view = new View();
        $this->apiController = new ApiController();
    }

    /**
     * Handle the incoming form request and processing it to the API
     * @param string $uri
     * @return 
     */

    public function handleRequest(string $uri = '')
    {
        if ( $_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit']) && $_POST['submit'] == 'submit') {
            // API request
            $apiResponse = $this->apiController->processFormRequest($_POST);
            if( http_response_code() == 405){
                echo $this->view->render('error');

            }
            // var_dump($apiResponse);
            $this->view->renderTemplate('table', $apiResponse);
        }else{
            echo $this->view->render('home');
        }        
    }
       


}