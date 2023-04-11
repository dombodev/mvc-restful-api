<?php
namespace ApiSimulatedURI\Classes;

class Request
{
    private $curl;

    public function __construct(){
        $this->curl = self::prepareCurlRequest();
    }

    public function execute(array $requestData)
    {
        // Process the request
        list('rest_form_method' => $method,
             'rest_form_action' => $action, 
             'rest_form_resource' => $resource, 
             'rest_form_resource_id' => $resourceID
             ) = $requestData;
        // var_dump($method, $action, $resource, $resourceID, $requestData);
            try {
               switch($requestData['rest_form_action']){
                   case 'collection':
                       // echo 'collection';
                       $collection = $this->model->getMovies();
                       if($requestData['rest_form_resource'] == 'users'){
                           $collection = $this->model->getUsers();                        
                       }
                       // TODO: here continue with the Request class implementation
                       var_dump($this->request);
                       http_response_code(200);
                       return $collection;
                       // $this->view->renderTemplate($movies);
                       break;
                   case 'collection_id': 
                       echo 'collection id';
                       break;
                   case 'save': 
                       echo 'save';
                       break;  
                   case 'update': 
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

    }

    /**
     * Prepare the cURL object
     */
    private static function prepareCurlRequest()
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

        return $result;

    }






}