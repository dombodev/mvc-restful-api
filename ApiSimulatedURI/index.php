<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Autoload our classes/namespaces
require('../config/autoloader.php');
Autoloader::autoloadClasses();

// Use API objects list
use ApiSimulatedURI\Classes\ApiController;

// Accept the request
$requestData = (array) json_decode(file_get_contents('php://input'), true);
// print_r($requestData);

// Handle the request
$apiController = new ApiController();
$responseData = $apiController->processRequest($requestData);

// Return the response
echo $responseData;
// echo "API Receiving Endpoint";
// echo json_encode(["api" => "API Receiving Endpoint"]);