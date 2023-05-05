<?php
namespace ApiSimulatedURI\Classes;

// use Classes\View;
use ApiSimulatedURI\Classes\Database;
use Classes\Environment;
use ApiSimulatedURI\Classes\ResourceFactory;

use ApiSimulatedURI\Models\User;
use ApiSimulatedURI\Models\Movie;

class ApiController
{
    private Database $model;    
    private Environment $environment;
    private User $user;
    private Movie $movie;

    public function __construct()
    {
        $this->environment = new Environment();
        $env = $this->environment->getEnvAsArray();

        $this->model = new Database($env['DB_HOST'], $env['DB_DATABASE'], $env['DB_USERNAME'], $env['DB_PASSWORD']);

        $this->user = new User($this->model);
        $this->movie = new Movie($this->model);
    }

    /**
     * Process the form resource change request, and return the json encoded (array) response from the API Database
     * @param array $requestData 
     * @param bool $ajax
     * @return mixed
     */
    public function processRequest(array $requestData, bool $ajax=false)
    {
        // Dynamic home page table data loading
        if($ajax){
            $result = $this->getAjaxData($requestData);            
            return json_encode([
                'responseData' => $result
            ]);
            exit;
        }

        ### Process the HTTP request, routing, querying will goes here when APIURL index.php is hit - as a Front Controller of the API
         try {
            switch ($requestData['method']) {
                case 'GET':
                    if (is_null($requestData['id'])) {
                        switch ($requestData['resource']) {
                            case 'users': 
                                // $collection = $this->model->getUsers();
                                $users = $this->user->getAll();
                                // var_dump($collection);
                                http_response_code(200);
                                // return json_encode($users);
                                return json_encode([
                                    'status_code' => http_response_code(),
                                    'request' => 'GET',
                                    'resource' => $requestData['resource'],
                                    'records' => $users
                                 ]);
                            break;
                            case 'movies': 
                                // $collection = $this->model->getMovies();
                                $movies = $this->movie->getAll();

                                http_response_code(200);
                                // return json_encode($movies);
                                return json_encode([
                                    'status_code' => http_response_code(),
                                    'request' => 'GET',
                                    'resource' => $requestData['resource'],
                                    'records' => $movies
                                 ]);
                            break;
                            default:
                                http_response_code(404);
                                // return json_encode([
                                //     'error' => 'Resource not found'
                                // ]);
                                return json_encode([
                                    'status_code' => http_response_code(),
                                    'request' => 'GET',
                                    'resource' => $requestData['resource'],
                                    'error' => 'Resource not found'
                                 ]);
                            break;
                        }

                    }
                    $resourceID = $this->model->getById($requestData['resource'], $requestData['id']);
                    if (empty($resourceID)) {
                        http_response_code(404);
                        // return json_encode([
                        //     'error' => 'Resource id not found'
                        // ]);
                        return json_encode([
                            'status_code' => http_response_code(),
                            'request' => 'GET',
                            'resource' => $requestData['resource'],
                            'error' => 'Resource id not found'
                         ]);
                    }
                    http_response_code(200);
                    // return json_encode($resourceID);
                    return json_encode([
                        'status_code' => http_response_code(),
                        'request' => 'GET',
                        'resource' => $requestData['resource'],
                        'records' => $resourceID
                     ]);
                    break;
                case 'POST':
                    if (is_null($requestData['id'])) {
                        $mockResource = ResourceFactory::createMockObject($requestData['resource']);
                        // var_dump($mockResource);exit;
                        $result = $this->model->save($mockResource);
                        http_response_code(201);
                        return json_encode([
                            'status_code' => http_response_code(),
                            'request' => 'POST',
                            'resource' => $requestData['resource'],
                            'created' => $result['created'],
                            'records' => $result['last_record']
                         ]);
                        exit();
                    } 
                    http_response_code(400);
                    return json_encode([
                        'status_code' => http_response_code(),
                        'request' => 'POST',
                        'resource' => $requestData['resource'],
                        'error' => 'Invalid POST request'
                     ]);
                     break;
                case 'PUT':  
                    if (!is_null($requestData['id'])) {
                        $result = $this->model->update($requestData['resource'], $requestData['id']);
                        if ( !$result) {
                            http_response_code(404);
                            return json_encode([
                                'status_code' => http_response_code(),
                                'request' => 'PUT',
                                'resource' => $requestData['resource'],
                                'error' => 'Resource id not found'
                             ]); 
                             exit();   
                        }
                        http_response_code(201);
                        return json_encode([
                            'status_code' => http_response_code(),
                            'request' => 'GET',
                            'resource' => $requestData['resource'],
                            'updated' => $result['id'],
                            'records' => $result['updated']
                         ]);
                         exit();
                    }
                    http_response_code(400);
                    return json_encode([
                        'status_code' => http_response_code(),
                        'request' => 'PUT',
                        'resource' => $requestData['resource'],
                        'error' => 'Invalid PUT request'
                     ]);
                     break; 
                     exit();
                case 'DELETE': 
                    if (!is_null($requestData['id'])) {
                        $result = $this->model->delete($requestData['resource'], $requestData['id']);

                        if (!$result) {
                            http_response_code(404);
                            return json_encode([
                                'status_code' => http_response_code(),
                                'request' => 'DELETE',
                                'resource' => $requestData['resource'],
                                'error' => 'Resource id not found'
                             ]); 
                             exit(); 
                        }
                        http_response_code(200);
                        return json_encode([
                            'status_code' => http_response_code(),
                            'request' => 'DELETE',
                            'resource' => $requestData['resource'],
                            'updated' => $result['id'],
                            'records' => $result['updated']
                         ]);
                    }
                    http_response_code(400);
                    return json_encode([
                        'status_code' => http_response_code(),
                        'request' => 'DELETE',
                        'resource' => $requestData['resource'],
                        'error' => 'Invalid DELETE request'
                     ]);
                     break;
                     exit(); 
             default:
                    throw new \Exception(json_encode([
                        'error' => "Request type not allowed"
                    ]));
                }
            }catch(\Exception $ex){
                echo $ex->getMessage();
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
                $collection = $this->model->getUsers();
                // http_response_code(200);
                return $collection;
                exit();
            break;
            case 'movies': 
                $collection = $this->model->getMovies();
                // http_response_code(200);
                return $collection;
                exit();
            break;
        }
    }
        
        
}
