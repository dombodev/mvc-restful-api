<?php
// Autoload our classes/namespaces
require('../config/autoloader.php');
Autoloader::autoloadClasses();

// Use definitions list
use Classes\AppController;

// Instantiating the AppController form managing routes|requests
$appController = new AppController();
$appController->handleRequest();