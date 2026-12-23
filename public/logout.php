<?php

require __DIR__ . '/../config/bootstrap.php';

use ApiSimulatedURI\Classes\Validator;

if (!isset($_SESSION['user'])) {
    header('Location: register.php');
    exit();
}

// A link or a form on another site must not be able to log anyone out
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !Validator::checkCSRFToken($_POST['csrf_token'] ?? null)) {
    header('Location: index.php');
    exit();
}

$_SESSION = [];
session_destroy();

header('Location: index.php?action=logout');
exit();
