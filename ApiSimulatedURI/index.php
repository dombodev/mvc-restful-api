<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Autoload our classes/namespaces
require('../config/autoloader.php');
Autoloader::autoloadClasses();

// Use API objects list
use ApiSimulatedURI\Classes\ApiController;

// Instantiate the front controller
$apiController = new ApiController();

// Handle ajax requests
if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
    // This is an AJAX request
    $requestData['ajax'] = $_POST['rest_form_resource'];
    // echo json_encode(['server' => $_SERVER]);
    $responseData = $apiController->processRequest($requestData, $ajax = true);
    echo json_encode(['responseData' => $responseData ]);
    exit;
}

// Handle curl request
// Collect data for the incoming request and sets the {id} and {resource} 
// $requestData['payload'] = (array) json_decode(file_get_contents('php://input'), true);
$requestData['method'] = $_SERVER['REQUEST_METHOD'];
$requestURI = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

$pathParts = explode('/', $requestURI);
$requestData['id'] = end($pathParts) == '' ? null : $requestData['id'];
$requestData['resource'] = prev($pathParts);

// var_dump($requestData); exit;
// var_dump($requestData, $pathParts, $requestURI); exit;

if (!in_array($requestData['resource'], ['users', 'movies'])) {
    http_response_code(404);
    echo json_encode([
        'error' => 'Invalid resource'
    ]);
    exit();
}

$responseData = $apiController->processRequest($requestData);
// var_dump($reponseData);
// Return the response
echo $responseData;
// echo "API Receiving Endpoint";
// echo json_encode(["api" => "API Receiving Endpoint"]);