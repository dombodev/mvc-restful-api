<?php

// Custom ini settings
declare(strict_types=1);

// Required | Included
require(__DIR__ . '/../config/bootstrap.php');

// header('Content-Type: application/json; charset=utf-8');

// Uses Class|Namespace
use ApiSimulatedURI\Classes\ApiController;
use ApiSimulatedURI\Classes\Authentication;

// Instantiate the Authentication class
$auth = new Authentication();

// Instantiate the front controller
$apiController = new ApiController($auth);

// Handle detected ajax requests to the script, returning json encoded response
if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
    $requestData['ajax_rest_form_resource'] = $_POST['ajax_rest_form_resource'];

    $responseData = $apiController->processRequest($requestData, $ajax = true);
    // var_dump($responseData); die;
    // header('Content-Type: application/json; charset=utf-8');

    echo $responseData;
    exit;
}

// Handle curl request
// Collect data for the incoming request and sets the {id} and {resource}
// $requestData['payload'] = (array) json_decode(file_get_contents('php://input'), true); // .. custom put data
$requestData['method'] = $_SERVER['REQUEST_METHOD'];
$requestURI = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

$pathParts = explode('/', $requestURI);
$requestData['id'] = end($pathParts) == '' ? null : (int) end($pathParts);
$requestData['resource'] = prev($pathParts);

// Return the response
$responseData = $apiController->processRequest($requestData);
echo $responseData;
