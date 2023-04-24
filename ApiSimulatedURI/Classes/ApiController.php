<?php
namespace ApiSimulatedURI\Classes;

// use Classes\View;
use Classes\Database;
use Classes\Environment;
use ApiSimulatedURI\Classes\ResourceFactory;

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
    public function processRequest(array $requestData, bool $ajax=false)
    {
        // var_dump ($requestData);
        if($ajax){
            // TODO: handle ajax request for home page and
            $result = $this->getAjaxData($requestData);
            return $result;
            exit;
        }
        // var_dump ($requestData);
        // var_dump(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), $_SERVER['REQUEST_METHOD']);
        // Prepare the incoming request and sets the {id} and {resource}
        $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $pathParts = explode('/', $path);
        $id = end($pathParts);
        $resource = prev($pathParts);
        // var_dump($id, $resource);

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
                        break;
                        case 'collection_id': 
                            $collection_id = $this->model->getById($requestData['resource'], $requestData['id']);
                            http_response_code(200);
                            return json_encode($collection_id);
                        break;
                    }
                case 'POST': 
                    // echo 'collection id'; case 'save': 
                            // Create mock resource
                    // $mockResource = new ResourceFactory($requestData['resource']);
                    $mockResource = ResourceFactory::createMockObject($requestData['resource']);
                    // var_dump($mockResource);exit;
                    $this->model->save($mockResource);
                    http_response_code(200);
                    return json_encode([
                        'resource' => $requestData['resource'],
                        'created' => $this->model->save($mockResource)]
                     );
                    break;
                case 'PUT': 
                    // print_r($requestData); exit;
                    // TODO: catch the {$id} only, needs refactoring and server setup based on the DIR of the project
                    // $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH); // remove the query string from the requested url
                    // $parts = explode('/', $path);
                    // print_r($parts);
                    // $id = $parts[4];    
                    // TODO: refactor into model implementation, not DB class
                    $this->model->update($resource, $id);

                    http_response_code(200);
                    return json_encode([
                        'resource' => $requestData['resource'],
                        'updated' => $this->model->update($resource, $id)]
                     );
                    // echo 'update';
                    break;  
                case 'DELETE': 
                    $this->model->delete($resource, $id);
                    http_response_code(200);
                    return json_encode([
                        'resource' => $requestData['resource'],
                        'deleted' => $this->model->update($resource, $id)]
                     );
                    // echo 'delete';
                    break;
             default:
                    throw new \Exception("Action type not allowed");
                }
            }catch(\Exception $ex){
                echo $ex->getMessage();
            }
    }   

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

    protected function getAjaxData($requestData)
    {
        switch ($requestData['ajax']) {
            case 'users': 
                $collection = $this->model->getUsers();
                return $collection;
                // http_response_code(200);
                // return json_encode($collection);
                break;
            case 'movies': 
                $collection = $this->model->getMovies();
                return $collection;
                // http_response_code(200);
                // return json_encode($collection);
                break;
        }
    }
        
        
}
