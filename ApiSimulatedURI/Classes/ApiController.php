<?php
namespace ApiSimulatedURI\Classes;

// use Classes\View;
use Classes\Database;
use Classes\Environment;

// use ApiSimulatedURI\Classes\Validator;
// use ApiSimulatedURI\Classes\Request;

class ApiController
{
    private Database $model;    
    private Environment $environment;
    // private Validator $validator;
    // private Request $request;

    public function __construct()
    {
        $this->environment = new Environment();
        $env = $this->environment->getEnvAsArray();

        $this->model = new Database($env['DB_HOST'], $env['DB_DATABASE'], $env['DB_USERNAME'], $env['DB_PASSWORD']);
        // $this->request = new Request();
    }

    // public function test()
    // {
    //     echo "Testing";
    // }
    /**
     * Process the form request and return the response from the api request
     * @param array $requestData 
     * @return 
     */
    public function processRequest(array $requestData)
    {
        // return ($_SERVER['REQUEST_METHOD']);
        // echo 'processing';
        // print_r($requestData);
        
        // $result = $this->request->execute($requestData);
        // var_dump($result);

        ### Process the HTTP request, routing, querying will goes here when APIURL index.php is hit - as a Front Controller of the API
         try {
            switch ($_SERVER['REQUEST_METHOD']) {
                case 'GET':
                    switch ($requestData['action']) {
                        case 'collection': 
                            switch ($requestData['resource']) {
                                case 'users': 
                                    $collection = $this->model->getUsers();
                                    http_response_code(200);
                                    return json_encode($collection);
                                    break;
                                case 'movies': 
                                    $collection = $this->model->getMovies();
                                    http_response_code(200);
                                    return json_encode($collection);
                                    break;
                            }
                            echo 'collection id';
                            break;
                        case 'collection_id': 
                            echo 'collection id';
                            break;
                        case 'save': 
                            echo 'collection id';
                            break;
                        case 'update': 
                            echo 'collection id';
                            break;
                        case 'delete': 
                            echo 'collection id';
                            break;
                            
                    }
                    $collection = $this->model->getMovies();
                    if($requestData['rest_form_resource'] == 'users'){
                        $collection = $this->model->getUsers();                        
                    }
                    // TODO: here continue with the Request class implementation
                    // var_dump($this->request);
                    http_response_code(200);
                    return $collection;
                    // $this->view->renderTemplate($movies);
                    break;
                case 'POST': 
                    echo 'collection id';
                    break;
                case 'PUT': 
                    echo 'save';
                    break;  
                case 'DELETE': 
                    echo 'update';
                    break;  
                case 'delete': 
                    echo 'delete';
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

    /**
     * Check the form input for request type
     */
    // private function checkRequestType(string $requestType)
    // {
    //     $allowedTypes = array('GET', 'POST', 'DELETE', 'PUT');
    //     if (!in_array($requestType, $allowedTypes)){
    //         return null;
    //     }

    //     return $requestType;
    // }

    /**
     * Prepare the cURL handler
     * 
     */
    private function prepareCurlRequest()
    {
        $curlHandle = curl_init();

        //INFO:  use env variable?
        $apiUrl = 'http://www.training.local/api2/ApiSumulatedURI/index.php';

        // optional cURL header to send with our request
        $headers = array(
            // "Authorization: Client-ID bqOW0iZCklYbfAEm-hB1w7IYuXwV2jGgbxAXVJlurn8", // unsplash
            // "User-Agent: doychin",
            "Accept: application/json",
            // "Authorization: Bearer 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",
        );

        // body which may be attached to the curl setopt command
        $payload = json_encode([
            'name' => 'New Test Api Repo Creation',
            'description' => 'Dummy Description',
        ]);

        // callback function triggered with curl_setopt_array => CURLOPT_HEADERFUNCTION with passed headerResponse received....
        // $responseHeaders[] - will receive full response headers
        $responseHeaders = [];
        $headerCallback = function($curlHandle, $headerResponse) use(&$responseHeaders) {
            $length = strlen($headerResponse);

            $responseHeaders[] = $headerResponse;

            return $length;
        };

        // set the defalt options for the curl as an array
        curl_setopt_array($curlHandle, [
            CURLOPT_URL => $apiUrl,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => $headers,
            // CURLOPT_HEADER => true // add header to the reponse body ; FAIL if setted up,  the response => null
            // CURLOPT_HEADERFUNCTION => $headerCallback,
            CURLOPT_USERAGENT => 'doychin', // user agent,
            CURLOPT_CUSTOMREQUEST => "POST", // set custom request method
            CURLOPT_POSTFIELDS  => $payload
        ]);

        $result = curl_exec($curlHandle);

    }


        
        
}
