<?php
// Required | Included
require (__DIR__.'/../config/autoloader.php');

// Uses Class|Namespace 
use Classes\AppController;

// Instantiating the AppController form managing routes|requests
$appController = new AppController();
$appController->handleRequest();