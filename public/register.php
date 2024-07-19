<?php

require_once __DIR__ . '/../config/bootstrap.php';

use Classes\Login;

// Handle the registration form
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $login = new Login();

    $userStatus = $login->checkUser();

    if ($userStatus === null) {
        // Save the user to login table
        $userSaved = $login->save();
        if ($userSaved) {
             // require to login to initialize the session and populate with the user data
            header("Location: logout.php");
            exit();
        }

        // echo "Saving to db failed";
        header('Location: register.php?db_error');
        exit();
    }

    if ($userStatus === false) {
        header('Location: register.php?wrong_notvalid_credentials');
        exit();
    }

    // Registered & validated
}

?>
    <!-- Login | Register form -->
    <!DOCTYPE html>
<html>
<head>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/x-icon" href="../public/images/api.png">
    <title>Login | Register</title>
    <!-- <link href="https://fonts.googleapis.com/css2?family=Jost:wght@500&display=swap" rel="stylesheet"> -->
    <link rel="stylesheet" type="text/css" href="../public/css/register.css">
</head>
<body>
    <div class="main">
        <h2><a href="index.php" class="home">Home</a></h2>
        <input type="checkbox" id="chk" aria-hidden="true">
        <div class="signup">
                <form action="" method="POST" name="signup">
                    <label for="chk" aria-hidden="true">Sign up</label>
                    <input type="text" name="username" placeholder="User name" required="">
                    <input type="email" name="email" placeholder="Email" required="">
                    <input type="password" name="password" placeholder="Password" required="">
                    <button>Sign up</button>
                </form>
            </div>

            <div class="login">
                <form action="login.php" method="POST" name="login">
                    <label for="login" aria-hidden="true">Login</label>
                    <input type="email" name="email" placeholder="Email" required="">
                    <input type="password" name="password" placeholder="Password" required="">
                    <button>Login</button>
                </form>
            </div>
    </div>
</body>
</html>
</body>
</html>

