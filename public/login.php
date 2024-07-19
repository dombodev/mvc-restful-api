<?php

require(__DIR__ . '/../config/bootstrap.php');

use Classes\Login;

 // New Login instance
 $login = new Login();

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    // Check session data for the user
    if (!isset($_SESSION['user'])) {
        header('Location: register.php?no_session');
        exit();
    }

    $user = $login->getUser($_SESSION['user']['id']);

    if ($user['id'] == '') {
        header('Location: register.php?no_such_user');
        exit();
    }

    // $user = $user[0];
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
}
?>

<!DOCTYPE html>
<html>
<head>
<head>
    <meta charset="utf-8">
    <link rel="icon" type="image/x-icon" href="../public/images/api.png">
    <title>Login Profile</title>
    <!-- Styles -->
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css"
        integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm"
        crossorigin="anonymous"
    >
    <link rel="stylesheet" href="../public/css/login.css">
    <!-- Javascript -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.3/jquery.min.js"></script>
</head>
<body>
    <div class="card">
        <p>Use that JWT to the API endpoints:
            <strong id="jwt_token">
                <?php echo isset($_SESSION['user']) ? $_SESSION['user']['jwt_token'] : '0'; ?>
            </strong>
        </p>
        <!-- Small modal trigger -->
        <button type="button"
            class="btn btn-primary"
            data-toggle="modal"
            data-target=".bd-example-modal-sm"
            id="jwt_token_copy"
        >
        Copy JWT
        </button>

        <!-- The refresh token -->
        <input type="hidden"
            class="form-control resource my-2"
            id="refresh_token"
            name="refresh_token"
            value='<?php echo $_SESSION['user']['jwt_token_refresh']; ?>'
        >
        <button type="submit" class="btn btn-danger mb-2" id="refresh_token_button">Generate new token</button>

        <p id="counter">Your token is valid : <strong></strong></p>

        <p class="card-footer-custom"><a href="index.php">Home</a></p>
    </div>

    <!-- Small modal content -->
    <div class="modal fade bd-example-modal-sm"
        tabindex="-1"
        role="dialog"
        aria-labelledby="mySmallModalLabel"
        aria-hidden="true"
    >
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                Copied !
            </div>
        </div>
    </div>

    <!-- Javascript -->
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"
        integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q"
        crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"
        integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl"
        crossorigin="anonymous">
    </script>
    <script>
        var user = <?php echo json_encode($_SESSION['user']); ?>
    </script>
    <script src="../public/js/login.js"></script>
</body>
</html>

