<?php

require(__DIR__ . '/../config/bootstrap.php');

use Classes\Login;
use Classes\View;

 // New Login instance
 $login = new Login();

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    // Check session data for the user
    if (!isset($_SESSION['user'])) {
        header('Location: register.php?no_session');
        exit();
    }

    $user = $login->getUser($_SESSION['user']['id']);

    if ($user === []) {
        unset($_SESSION['user']);
        header('Location: register.php?no_such_user');
        exit();
    }
}

// Handle the login check and display only the Api token, JWT , etc.
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $userStatus = $login->checkUser();

    if ($userStatus === null) {
        header('Location: register.php?email_not_exist');
        exit();
    }

    if ($userStatus === false) { // check user credentials, and init session
        header('Location: register.php?wrong_notvalid_credentials');
        exit();
    }

    if ($userStatus === -1) { // check user credentials, and init session
        header('Location: register.php?no_valid_refresh_token');
        exit();
    }

    // Load the page with GET, so a refresh doesn't send the password again
    header('Location: login.php');
    exit();
}

(new View())->render('token');
