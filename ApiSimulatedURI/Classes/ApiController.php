<?php
// Custom ini settings
declare(strict_types=1);

namespace ApiSimulatedURI\Classes;

// Uses Class|Namespace 
use ApiSimulatedURI\Classes\Database;
use Classes\Environment;
use ApiSimulatedURI\Classes\Authentication;
use ApiSimulatedURI\Models\User;
use ApiSimulatedURI\Models\Movie;

class ApiController
{
    private Database $database;    
    private Environment $environment;
    private User $user;
    private Movie $movie;
    private Authentication $authentication;

    public function __construct(Authentication $authentication)
    {
        $this->environment = new Environment();
        $env = $this->environment->getEnvAsArray();

        $this->database = new Database($env['DB_HOST'], $env['DB_DATABASE'], $env['DB_USERNAME'], $env['DB_PASSWORD']);

        $this->user = new User($this->database);
        $this->movie = new Movie($this->database);

        $this->authentication = $authentication;
    }

    /**
     * Http request validation for api token & email
     * @return mixed
     */
    protected function apiCredentialsAuth()
    {
        // return $this->authentication->authHttpRequest(); // #1 using http-x-headers
        // return $this->authentication->authBearerHttpAuthorization(); // #2  using bearer authentication headers
        return $this->authentication->authJWToken(); // #3  using bearer authentication headers jwt token
    }

    /**
     * Process the form resource change request, and return the json encoded (array) response from the API Database
     * @param array $requestData 
     * @param bool $ajax
     * @return mixed
     */
    public function processRequest(array $requestData, bool $ajax=false)
    {
        // Authentication for the request
        $authenticated = $this->apiCredentialsAuth();
        
        
        // Allow ajax request to make GET request for the data unauthenticated !
        if (is_null($authenticated) && $ajax === false) {
            return $this->failedAuthentication('The request is not authenticated');
            exit();
        }
        if ($authenticated === false && $ajax === false) {
            return $this->failedAuthentication('The credentials are not valid');
            exit();
        }
        if ($authenticated === -1 && $ajax === false) {
            return $this->failedAuthentication('The token has expired, please logout/login again');
            exit();
        }
        
    return json_encode([
        'records' => $authenticated
    ]);

        // Dynamic home page table data loading via ajax
        if($ajax){
            $result = $this->getAjaxData($requestData);            
            return json_encode([
                'responseData' => $result
            ]);
            exit;
        }

        ### Process the HTTP request, routing, querying will goes here when APIURL index.php is hit - as a Front Controller of the API         
        switch ($requestData['method']) {
            case 'GET':
                //  return  file_get_contents('php://input'); exit;  
                //  return json_encode($_SERVER);  
                if (is_null($requestData['id'])) {
                    switch ($requestData['resource']) {
                        case 'users': 
                            $users = $this->user->getAll();
                            return $this->successfullGetResponse($requestData['resource'], $users);
                        break;
                        case 'movies': 
                            $movies = $this->movie->getAll();
                            return $this->successfullGetResponse($requestData['resource'], $movies);
                        break;
                        default:
                            return $this->failedGetResponse($requestData['resource'], 'Resource not found');
                        break;
                    }
                }
                // Got request ID
                switch ($requestData['resource']) {
                    case 'users':
                        $user = $this->user->getByID($requestData['id']);
                        if (!empty($user)) {
                            return $this->successfullGetResponse($requestData['resource'], $user);
                        }
                        return $this->failedGetResponse($requestData['resource'], 'Resource id not found');
                    break;
                    case 'movies':
                        $movie = $this->movie->getByID($requestData['id']);
                        if (!empty($movie)) {
                            return $this->successfullGetResponse($requestData['resource'], $movie);
                        }
                        return $this->failedGetResponse($requestData['resource'], 'Resource id not found');
                    break;
                }
            case 'POST':
                if (is_null($requestData['id'])) {
                    switch ($requestData['resource']) {
                        case 'users':
                            $userMocker = $this->user->mocker();
                            $result = $this->user->save($userMocker);

                            return $this->successfulPostResponse($requestData['resource'], $result);
                        break;
                        case 'movies':
                            $movieMocker = $this->movie->mocker();
                            $result = $this->movie->save($movieMocker);

                            return $this->successfulPostResponse($requestData['resource'], $result);
                        break;
                    }
                } 
                return $this->failedPostResponse($requestData['resource'], 'Invalid POST request');
                break;
            case 'PUT': 
                if (!is_null($requestData['id'])) {
                    switch ($requestData['resource']) {                            
                        case 'users':
                            $result = $this->user->update($requestData['id']);                                   
                            if (!$result) {
                                return $this->failedPutResponse($requestData['resource'], 'Resource id not found');
                            }
                            return $this->successfulPutResponse($requestData['resource'], $result);
                        break;
                        case 'movies':
                            $result = $this->movie->update($requestData['id']);                                   
                            if (!$result) {
                                return $this->failedPutResponse($requestData['resource'], 'Resource id not found');
                            }
                            return $this->successfulPutResponse($requestData['resource'], $result);
                        break;
                    }
                }
                return $this->invalidPutResponse($requestData['resource'], 'Invalid PUT request');
                break; 
            case 'DELETE': 
                if (!is_null($requestData['id'])) {
                    switch ($requestData['resource']) {
                        case 'users':
                            $result = $this->user->delete($requestData['id']);

                            if (!$result) {
                                return $this->failedDeleteResponse($requestData['resource'], 'Resource id not found');
                            }
                            return $this->successfulDeleteResponse($requestData['resource'], $result);
                        break;
                        case 'movies':
                            $result = $this->movie->delete($requestData['id']);

                            if (!$result) {
                                return $this->failedDeleteResponse($requestData['resource'], 'Resource id not found');
                            }
                            return $this->successfulDeleteResponse($requestData['resource'], $result);
                        break;
                    }                    
                }
                return $this->invalidDeleteRequest($requestData['resource'], 'Invalid DELETE request');
            break;
            default:
                return $this->invalidRequestType();
            break;
        }
    }       

    /**
     * Return the collection of $resource data for the form index page
     * @param array $requestData - input data for the form index page
     * @return ?array
     */
    protected function getAjaxData($requestData): ?array
    {
        switch ($requestData['ajax_rest_form_resource']) {
            case 'users': 
                $users = $this->user->getAll();
                return $users;
            break;
            case 'movies': 
                $movie = $this->movie->getAll();
                return $movie;
            break;
            default:
                return [
                    'error' => "Invalid data requested"
                ];
            break;
        }
    }

    /**
     * Self explanatory returns for the different types of requests
     * 
     */
    protected function successfullGetResponse($resource, $data)
    {
        http_response_code(200);        
        return json_encode([
            'status_code' => http_response_code(),
            'request' => 'GET',
            'resource' => $resource,
            'records' => $data
        ]);
    }

    protected function failedGetResponse($resource, $message)
    {
        http_response_code(404);
        return json_encode([
            'status_code' => http_response_code(),
            'request' => 'GET',
            'resource' => $resource,
            'error' => $message
        ]);
    }

    protected function successfulPostResponse($resource, $data)
    {
        http_response_code(201);
        return json_encode([
            'status_code' => http_response_code(),
            'request' => 'POST',
            'resource' => $resource,
            'created' => $data['created'],
            'records' => $data['last_record']
        ]);
    }

    protected function failedPostResponse($resource, $message)
    {
        http_response_code(400);
        return json_encode([
            'status_code' => http_response_code(),
            'request' => 'POST',
            'resource' => $resource,
            'error' => $message
        ]);
    }

    protected function successfulPutResponse($resource, $data)
    {
        http_response_code(201);
        return json_encode([
            'status_code' => http_response_code(),
            'request' => 'PUT',
            'resource' => $resource,
            'updated' => $data['id'],
            'records' => $data['updated']
        ]);
    }

    protected function failedPutResponse($resource, $message)
    {
        http_response_code(404);
        return json_encode([
            'status_code' => http_response_code(),
            'request' => 'PUT',
            'resource' => $resource,
            'error' => $message
        ]);   
    }

    protected function invalidPutResponse($resource, $message)
    {
        http_response_code(400);
        return json_encode([
            'status_code' => http_response_code(),
            'request' => 'PUT',
            'resource' => $resource,
            'error' => $message
        ]);
    }
     
    protected function failedDeleteResponse($resource, $message)
    {
        http_response_code(404);
        return json_encode([
            'status_code' => http_response_code(),
            'request' => 'DELETE',
            'resource' => $resource,
            'error' => $message
        ]); 
    }

    protected function successfulDeleteResponse($resource, $data)
    {
        http_response_code(200);
        return json_encode([
            'status_code' => http_response_code(),
            'request' => 'DELETE',
            'resource' => $resource,
            'updated' => $data['id'],
            'records' => $data['updated']
        ]);
    }

    protected function invalidDeleteRequest($resource, $message)
    {
        http_response_code(400);
        return json_encode([
            'status_code' => http_response_code(),
            'request' => 'DELETE',
            'resource' => $resource,
            'error' => $message
        ]);
    }

    protected function invalidRequestType()
    {
        http_response_code(405);
        header('Allow: GET, POST, PUT, DELETE');
    }

    protected function failedAuthentication($message)
    {
        http_response_code(401);
        return json_encode([
            'status_code' => http_response_code(),
            'error' => $message
        ]);
    }
        
}
