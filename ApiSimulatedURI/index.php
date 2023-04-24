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

// Accept the request
// Handle ajax requests
if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
    // This is an AJAX request
    $requestData['ajax'] = $_POST['rest_form_resource'];
    // echo json_encode(['server' => $_SERVER]);
    $responseData = $apiController->processRequest($requestData, $ajax = true);
    echo json_encode(['responseData' => $responseData ]);
    exit;
}

$requestData = (array) json_decode(file_get_contents('php://input'), true);

// Handle the request
// $apiController = new ApiController();
$responseData = $apiController->processRequest($requestData);
// var_dump($reponseData);
// Return the response
echo $responseData;
// echo "API Receiving Endpoint";
// echo json_encode(["api" => "API Receiving Endpoint"]);