<?php
// Required | Included
require_once __DIR__.'/../config/autoloader.php';

Autoloader::autoloadClasses(); // autoloader
session_start(); // session

// Uses Class|Namespace 
use Classes\Login;

// Handle the registration form
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $login = new Login();
    
    $userStatus = $login->checkUser(); // check if user registered @return ? true, false, null

    if ($userStatus === null) {
        // Save the user to login table
        $userSaved = $login->save();
        if ($userSaved) {
            header("Location: login.php");
            exit();
        }
        // echo "Saving to db failed"; 
        header('Location: register.php?db_error');
        exit();
    }

    if ($userStatus === false) {
        header('Location: register.php?wrong_credentials');
        exit();
    }
    
    // If registered true ...
    // header("Location: register.php?action=email_not_available"); // ? non secure, check for the user's session cookie
    // exit();
}

?>
    <!-- Login | Register form -->
    <!DOCTYPE html>
<html>
<head>
	<title>Login | Register</title>
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@500&display=swap" rel="stylesheet">
	<link rel="stylesheet" type="text/css" href="../assets/css/register.css">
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
        
        