<?php
// Autoload our classes/namespaces
require('../config/autoloader.php');
Autoloader::autoloadClasses();

// Use definitions list
use Classes\AppController;

$appController = new AppController();
$appController->handleRequest();
// $appController->test();