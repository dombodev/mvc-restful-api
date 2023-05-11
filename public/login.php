<?php
// var_dump('aaa');exit;
// var_dump(__DIR__.'../config');
require '../config/autoloader.php';
Autoloader::autoloadClasses();

// Session start
session_start();

use ApiSimulatedURI\Classes\Database;
use Classes\Environment;

class Login
{
    private $environment;
    private $databaseConnection;
    public function __construct()
    {
        $environment = new Environment();
        $env = $environment->getEnvAsArray();
    
        $database = new Database($env['DB_HOST'], $env['DB_DATABASE'], $env['DB_USERNAME'], $env['DB_PASSWORD']);
        $this->databaseConnection = $database->getConnection();
    }

    /**
     * Initializes the session | cookie for the registered user
     */
    public function initUserSessionCookie($user)
    {
        $_SESSION['user'] = [
            'username' => $user['username'],
            'email' => $user['email'],
            'registered' => $user['created_at'],
            'api_key' => $user['api_key']
        ];
        // setcookie('user', json_encode($_SESSION['user']['username']));
    }

    /**
     * Check if email is registered
     * @return
     */
    public function checkUser()
    {
        $email = $_POST['email']; // secure the post params!
        $password = $_POST['password'];
        
        $sql = "SELECT * FROM login
                WHERE email=:email
                LIMIT 1 
                ";
        
        $stmt = $this->databaseConnection->prepare($sql);
        $stmt->bindValue(':email', $email, PDO::PARAM_STR);
        $stmt->execute();

        $user = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (!empty($user)) {
            if (password_verify($password, $user[0]['password'])) { // ? indexed
                // echo 'Password verified';
                $this->initUserSessionCookie( $user[0] );
            }else{
                // echo 'Password not verified';
                header('Location: register.php?wrong_password');
                exit();
            }
        }else{
            // no user
            header('Location: register.php?unknown=true');
        }
    }
}
// New Login instance
$login = new Login();

if($_SERVER['REQUEST_METHOD'] == 'GET'){
    // Check session data for the user
    if( !isset($_SESSION['user'])){
        header('Location: register.php?no_session');
        exit();
    }
    // var_dump($_SESSION, $_COOKIE);
    // $login->checkUser();
}

// Handle the login check and display only the Api token, JWT , etc.
if ($_SERVER["REQUEST_METHOD"] === "POST") {        
    $login->checkUser();
    // var_dump($_SESSION, $_COOKIE);
    // exit;   
}

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Login Profile</title>
    <link rel="stylesheet" href="../assets/css/login.css">

</head>
<body>    

<div class="card">
  <p>Use that key to proceed and make request to the API endpoints : <strong><?php echo isset($_SESSION['user']) ? $_SESSION['user']['api_key'] : '0'; ?></strong></p>
  <p class="card-footer"><a href="index.php"> Home </a></p>
</div>
</body>
</html>
        
        