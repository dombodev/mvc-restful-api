s<?php
// Required | Included
require __DIR__.'/../config/autoloader.php';

session_start(); // session

// Uses Class|Namespace 
use Classes\Login;

if($_SERVER['REQUEST_METHOD'] == 'GET'){
    // Check session data for the user
    if( !isset($_SESSION['user'])){
        header('Location: register.php?no_session');
        exit();
    }
    // TODO: make dynamic UI counting with js 
    $remainingTime = $_SESSION['user']['jwt_token_expire'] - time() < 0 ? 'expired' : $_SESSION['user']['jwt_token_expire'] - time();
}

// Handle the login check and display only the Api token, JWT , etc.
if ($_SERVER["REQUEST_METHOD"] === "POST") {        
    // New Login instance
    $login = new Login();

    $userStatus = $login->checkUser();
    if ($userStatus === false) { // check user credentials, and init session 
        header('Location: register.php?wrong_credentials');
        exit();
    }

    if ($userStatus === 'token_issue') { // check user credentials, and init session 
        header('Location: register.php?token_issue');
        exit();
    }
}

?>

<?php //var_dump($_SESSION, time()); exit(); ?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Login Profile</title>
    <!-- Styles -->
    <link rel="stylesheet" href="../assets/css/login.css">
    <!-- Scripts -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.3/jquery.min.js"></script>
</head>
<body>
    <div class="card">
        <p>Use that key to proceed and make request to the API endpoints : <strong><?php echo isset($_SESSION['user']) ? $_SESSION['user']['api_key'] : '0'; ?></strong></p>
        <hr>
        <p>Use that JWT to the API endpoints : <strong><?php echo isset($_SESSION['user']) ? $_SESSION['user']['jwt_token'] : '0'; ?></strong></p>
        <p id="counter">Your token is valid : <strong><?php echo isset($_SESSION['user']) ? $remainingTime : '0'; ?></strong>s</p>
        
        <p class="card-footer"><a href="index.php">Home </a></p>
    </div>
    <!-- JS -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js" integrity="sha384-oBqDVmMz9ATKxIep9tiCxS/Z9fNfEXiDAYTujMAeBAsjFuCZSmKbSSUnQlmh/jp3" crossorigin="anonymous"></script>
    <script>
         var session = <?php echo json_encode($_SESSION); ?>    

         var session_jwt_token_expire = <?php echo json_encode($_SESSION['user']['jwt_token_expire']); ?>    
    </script>
    <script src="../assets/js/login.js"></script>
</body>
</html>
        
        