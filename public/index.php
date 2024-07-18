<?php

require __DIR__ . '/../config/bootstrap.php';

use Classes\AppController;

// Instantiating the AppController form managing routes|requests
$appController = new AppController();
$appController->handleRequest();
