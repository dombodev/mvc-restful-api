<?php
// Autoload our classes/namespaces
require('../config/autoloader.php');
Autoloader::autoloadClasses();

// Use definitions list
use Classes\AppController;
use Classes\Database;
use Classes\Environment;

$environment = new Environment();
$env = $environment->getEnvAsArray();
// $db = new Database($env['DB_HOST'], $env['DB_DATABASE'], $env['DB_USERNAME'], $env['DB_PASSWORD']);
// var_dump(class_exists('Classes\Database', true));

$appController = new AppController();
$appController->handleRequest();
// $appController->test();