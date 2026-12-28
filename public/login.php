<?php

require(__DIR__ . '/../config/bootstrap.php');

use ApiSimulatedURI\Classes\Validator;
use Classes\AccountNotice;
use Classes\Login;
use Classes\View;

 // New Login instance
 $login = new Login();

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    // Check session data for the user
    if (!isset($_SESSION['user'])) {
        AccountNotice::flash('no_session');
        header('Location: register.php');
        exit();
    }

    $user = $login->getUser($_SESSION['user']['id']);

    if ($user === []) {
        unset($_SESSION['user']);
        AccountNotice::flash('no_such_user');
        header('Location: register.php');
        exit();
    }
}

// Handle the login check and display only the Api token, JWT , etc.
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!Validator::checkCSRFToken($_POST['csrf_token'] ?? null)) {
        AccountNotice::flash('login_form_expired');
        header('Location: register.php');
        exit();
    }

    if (!$login->countAttempt()) {
        AccountNotice::flash('login_blocked');
        header('Location: register.php');
        exit();
    }

    $userStatus = $login->checkUser();

    $refusal = match ($userStatus) {
        null => 'email_not_exist',
        false => 'wrong_notvalid_credentials',
        default => null,
    };

    if ($refusal !== null) {
        AccountNotice::flash($refusal);
        header('Location: register.php');
        exit();
    }

    $login->renewSession();

    // Load the page with GET, so a refresh doesn't send the password again
    header('Location: login.php');
    exit();
}

(new View())->render('token');
