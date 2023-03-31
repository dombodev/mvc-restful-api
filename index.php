<?php
require('config/autoloader.php');

Autoloader::autoloadClasses();

$app = new AppController();
$app->test();

include('partials/header.php');
     
include('partials/content.php');      

include('partials/footer.php');