<?php

// Custom ini settings
declare(strict_types=1);

namespace ApiSimulatedURI\Classes;

// Uses Class|Namespace
use ApiSimulatedURI\Classes\Database;
// use Classes\Environment;
use ApiSimulatedURI\Classes\Authentication;
use ApiSimulatedURI\Models\User;
use ApiSimulatedURI\Models\Movie;

class ApiController
{
    private Database $database;
    // private Environment $environment;
    private User $user;
    private Movie $movie;
    private Authentication $authentication;

    public function __construct(Authentication $authentication)
    {
        $this->database = new Database($_ENV['DB_HOST'], $_ENV['DB_DATABASE'], $_ENV['DB_USER'], $_ENV['DB_PASSWORD']);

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

        // #3  using bearer authentication headers jwt token
        try {
            $token = $this->authentication->authJWToken();
        } catch (\Exception) {
            return false; // not even shaped like a JWT
        }

        // A refresh token has a valid signature too, but it only buys a new access token
        if (is_array($token) && ($token['type'] ?? null) !== 'access') {
            return false;
        }

        return $token;
    }

    /**
     * Process the form resource change request, and return the json encoded (array) response from the API Database
     * @param array<mixed> $requestData
     * @param bool $ajax
     * @return mixed
     */
    public function processRequest(array $requestData, bool $ajax = false)
    {
        // Authentication for the request
        $authenticated = $this->apiCredentialsAuth();

        // return json_encode([
        //     'authenticated'   => $authenticated,
        //     'ajax'      => $ajax,
        //     'requestData'   => $requestData
        // ]);
        // var_dump($requestData, $authenticated, $ajax);
        // die;

        // Allow ajax request to make GET request for the data unauthenticated !
        if (is_null($authenticated) && $ajax === false) {
            return $this->failedAuthentication('The request is not authenticated');
        }

        if ($authenticated === false && $ajax === false) {
            return $this->failedAuthentication('The credentials are not valid');
        }

        if ($authenticated === -1 && $ajax === false) {
            return $this->failedAuthentication('The token has expired, please logout/login again');
        }

        // Dynamic home page table data loading via ajax
        if ($ajax) {
            $result = $this->getAjaxData($requestData);
            return json_encode([
                'responseData' => $result
            ]);
        }

        # Process the HTTP request, routing, querying when index.php is hit - as a Front Controller of the API
        switch ($requestData['method']) {
            case 'GET':
                //  return  file_get_contents('php://input'); exit;
                //  return json_encode($_SERVER);
                if (is_null($requestData['id'])) {
                    switch ($requestData['resource']) {
                        case 'users':
                            $users = $this->user->getAll();
                            return $this->successfullGetResponse($requestData['resource'], $users);
                        case 'movies':
                            $movies = $this->movie->getAll();
                            return $this->successfullGetResponse($requestData['resource'], $movies);
                        default:
                            return $this->failedGetResponse($requestData['resource'], 'Resource not found');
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
                    case 'movies':
                        $movie = $this->movie->getByID($requestData['id']);
                        if (!empty($movie)) {
                            return $this->successfullGetResponse($requestData['resource'], $movie);
                        }
                        return $this->failedGetResponse($requestData['resource'], 'Resource id not found');
                    default:
                        return $this->failedGetResponse($requestData['resource'], 'Resource not found');
                }

            case 'POST':
                if (is_null($requestData['id'])) {
                    switch ($requestData['resource']) {
                        case 'users':
                            $userMocker = $this->user->mocker();
                            $result = $this->user->save($userMocker);

                            return $this->successfulPostResponse($requestData['resource'], $result);
                        case 'movies':
                            $movieMocker = $this->movie->mocker();
                            $result = $this->movie->save($movieMocker);

                            return $this->successfulPostResponse($requestData['resource'], $result);
                    }
                }
                return $this->failedPostResponse($requestData['resource'], 'Invalid POST request');

            case 'PUT':
                if (!is_null($requestData['id'])) {
                    switch ($requestData['resource']) {
                        case 'users':
                            $result = $this->user->update($requestData['id']);
                            if (!$result) {
                                return $this->failedPutResponse($requestData['resource'], 'Resource id not found');
                            }
                            return $this->successfulPutResponse($requestData['resource'], $result);
                        case 'movies':
                            $result = $this->movie->update($requestData['id']);
                            if (!$result) {
                                return $this->failedPutResponse($requestData['resource'], 'Resource id not found');
                            }
                            return $this->successfulPutResponse($requestData['resource'], $result);
                    }
                }
                return $this->invalidPutResponse($requestData['resource'], 'Invalid PUT request');

            case 'DELETE':
                if (!is_null($requestData['id'])) {
                    switch ($requestData['resource']) {
                        case 'users':
                            $result = $this->user->delete($requestData['id']);

                            if (!$result) {
                                return $this->failedDeleteResponse($requestData['resource'], 'Resource id not found');
                            }
                            return $this->successfulDeleteResponse($requestData['resource'], $result);
                        case 'movies':
                            $result = $this->movie->delete($requestData['id']);

                            if (!$result) {
                                return $this->failedDeleteResponse($requestData['resource'], 'Resource id not found');
                            }
                            return $this->successfulDeleteResponse($requestData['resource'], $result);
                    }
                }
                return $this->invalidDeleteRequest($requestData['resource'], 'Invalid DELETE request');

            default:
                return $this->invalidRequestType();
        }
    }

    /**
     * Return the collection of $resource data for the form index page
     * @param array<mixed> $requestData - input data for the form index page
     * @return ?array<mixed>
     */
    public function getAjaxData(array $requestData): ?array
    {
        switch ($requestData['ajax_rest_form_resource']) {
            case 'users':
                // Anyone can read this table without a token, so no contact data in it
                $hidden = ['email' => true, 'ip_address' => true];

                return array_map(
                    static fn(array $user): array => array_diff_key($user, $hidden),
                    $this->user->getAll()
                );
            case 'movies':
                $movie = $this->movie->getAll();
                return $movie;
            default:
                return [
                    'error' => "Invalid data requested"
                ];
        }
    }

    /**
     * Self explanatory returns for the different types of requests
     * @param string $resource
     * @param array<mixed> $data
     * @return string JSON
     *
     */
    protected function successfullGetResponse(string $resource, array $data): string
    {
        http_response_code(200);
        return json_encode([
            'status_code' => http_response_code(),
            'request' => 'GET',
            'resource' => $resource,
            'records' => $data
        ]);
    }

    /**
     * Summary of failedGetResponse
     * @param string $resource
     * @param string $message
     * @return string JSON
     */
    protected function failedGetResponse(string $resource, string $message): string
    {
        http_response_code(404);
        return json_encode([
            'status_code' => http_response_code(),
            'request' => 'GET',
            'resource' => $resource,
            'error' => $message
        ]);
    }

    /**
     * Summary of successfulPostResponse
     * @param string $resource
     * @param array<mixed> $data
     * @return string JSON
     */
    protected function successfulPostResponse(string $resource, array $data): string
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

    /**
     * @param string $resource
     * @param string $message
     * @return string JSON
     */
    protected function failedPostResponse(string $resource, string $message): string
    {
        http_response_code(400);
        return json_encode([
            'status_code' => http_response_code(),
            'request' => 'POST',
            'resource' => $resource,
            'error' => $message
        ]);
    }

    /**
     * @param string $resource
     * @param array<mixed> $data
     * @return string JSON
     */
    protected function successfulPutResponse(string $resource, array $data): string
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

    /**
     * @param string $resource
     * @param string $message
     * @return string JSON
     */
    protected function failedPutResponse(string $resource, string $message): string
    {
        http_response_code(404);
        return json_encode([
            'status_code' => http_response_code(),
            'request' => 'PUT',
            'resource' => $resource,
            'error' => $message
        ]);
    }

    /**
     * @param string $resource
     * @param string $message
     * @return string JSON
     */
    protected function invalidPutResponse(string $resource, string $message): string
    {
        http_response_code(400);
        return json_encode([
            'status_code' => http_response_code(),
            'request' => 'PUT',
            'resource' => $resource,
            'error' => $message
        ]);
    }

    /**
     * @param string $resource
     * @param string $message
     * @return string JSON
     */
    protected function failedDeleteResponse(string $resource, string $message): string
    {
        http_response_code(404);
        return json_encode([
            'status_code' => http_response_code(),
            'request' => 'DELETE',
            'resource' => $resource,
            'error' => $message
        ]);
    }

    /**
     * @param string $resource
     * @param array<mixed> $data
     * @return string JSON
     */
    protected function successfulDeleteResponse(string $resource, array $data): string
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

    /**
     * Summary of invalidDeleteRequest
     * @param string $resource
     * @param string $message
     * @return string JSON
     */
    protected function invalidDeleteRequest(string $resource, string $message): string
    {
        http_response_code(400);
        return json_encode([
            'status_code' => http_response_code(),
            'request' => 'DELETE',
            'resource' => $resource,
            'error' => $message
        ]);
    }

    /**
     * Summary of invalidRequestType
     * @return string - empty body, the answer is in the status and the Allow header
     */
    protected function invalidRequestType(): string
    {
        http_response_code(405);
        header('Allow: GET, POST, PUT, DELETE');

        return '';
    }

    /**
     * Summary of failedAuthentication
     * @param string $message
     * @return string JSON
     */
    protected function failedAuthentication(string $message): string
    {
        http_response_code(401);
        return json_encode([
            'status_code' => http_response_code(),
            'request' => 'Unknown',
            'resource' => 'Unknown',
            'error' => $message,
        ]);
    }
}
