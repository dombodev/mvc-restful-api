<?php

require_once __DIR__ . '/../config/bootstrap.php';

use ApiSimulatedURI\Classes\Validator;
use Classes\AccountNotice;
use Classes\Login;
use Classes\View;

// Handle the registration form
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!Validator::checkCSRFToken($_POST['csrf_token'] ?? null)) {
        AccountNotice::flash('signup_form_expired');
        header('Location: register.php');
        exit();
    }

    $formError = Login::registrationError($_POST);
    if ($formError !== null) {
        AccountNotice::flash($formError);
        header('Location: register.php');
        exit();
    }

    $login = new Login();

    // With an existing account this form logs in, so guessing is limited here too
    if ($login->isRegistered() && !$login->countAttempt()) {
        AccountNotice::flash('signup_blocked');
        header('Location: register.php');
        exit();
    }

    $userStatus = $login->checkUser();

    if ($userStatus === null) {
        // Save the user to login table
        $userSaved = $login->save();
        if ($userSaved) {
             // require to login to initialize the session and populate with the user data
            unset($_SESSION['user']);
            AccountNotice::flash('registered');
            header('Location: register.php');
            exit();
        }

        AccountNotice::flash('email_taken');
        header('Location: register.php');
        exit();
    }

    if ($userStatus === false) {
        AccountNotice::flash('email_taken');
        header('Location: register.php');
        exit();
    }

    // Registered & validated: checkUser() has started the session
    $login->renewSession();
    header('Location: login.php');
    exit();
}

Validator::setCSRFToken();
(new View())->render('account', ['notice' => AccountNotice::pull()]);
