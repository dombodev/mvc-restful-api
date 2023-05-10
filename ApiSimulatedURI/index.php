<?php
// Custom ini settings
declare(strict_types=1);
require('../config/bootstrap.php');

// Autoloader for our classes/namespaces
require('../config/autoloader.php');
Autoloader::autoloadClasses();

// Use API objects list
use ApiSimulatedURI\Classes\ApiController;

// Instantiate the front controller
$apiController = new ApiController();

// Handle detected ajax requests to the script, returning json encoded response
if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
    $requestData['ajax_rest_form_resource'] = $_POST['ajax_rest_form_resource'];

    $responseData = $apiController->processRequest($requestData, $ajax = true);
    echo $responseData;
    exit;
}

// Handle curl request
// Collect data for the incoming request and sets the {id} and {resource} 
// $requestData['payload'] = (array) json_decode(file_get_contents('php://input'), true);
$requestData['method'] = $_SERVER['REQUEST_METHOD'];
$requestURI = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

$pathParts = explode('/', $requestURI);
$requestData['id'] = end($pathParts) == '' ? null : end($pathParts);
$requestData['resource'] = prev($pathParts);

// print_r($requestData); exit;
$responseData = $apiController->processRequest($requestData);
// var_dump($reponseData);
// Return the response
echo $responseData;