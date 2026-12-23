<?php

require_once __DIR__ . '/../config/bootstrap.php';

use Classes\AccountNotice;
use Classes\Login;
use Classes\View;

// Handle the registration form
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $login = new Login();

    $userStatus = $login->checkUser();

    if ($userStatus === null) {
        // Save the user to login table
        $userSaved = $login->save();
        if ($userSaved) {
             // require to login to initialize the session and populate with the user data
            unset($_SESSION['user']);
            header('Location: register.php?registered');
            exit();
        }

        header('Location: register.php?db_error');
        exit();
    }

    if ($userStatus === false) {
        header('Location: register.php?email_taken');
        exit();
    }

    if ($userStatus === -1) {
        header('Location: register.php?no_valid_refresh_token');
        exit();
    }

    // Registered & validated: checkUser() has started the session
    header('Location: login.php');
    exit();
}

(new View())->render('account', ['notice' => AccountNotice::fromQuery($_GET)]);
