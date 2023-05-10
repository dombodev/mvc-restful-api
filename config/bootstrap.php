<?php
//TODO:  Bring into the env file
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Autoloader for our classes/namespaces
require('../config/autoloader.php');
Autoloader::autoloadClasses();

// Set the header response type
header('Content-Type: application/json; charset=utf-8');