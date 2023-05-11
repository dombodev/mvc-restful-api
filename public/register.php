<?php
// Autoloader
// var_dump(__DIR__.'../config');
require '../config/autoloader.php';
Autoloader::autoloadClasses();

session_start();

// Class|Namespace uses
use ApiSimulatedURI\Classes\Database;
use Classes\Environment;

class Registration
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
     * Check if email is registered
     * @return int
     */
    public function check(): int
    {
        $email = $_POST['email'];
        $sql = "SELECT email FROM login
                WHERE email LIKE '%".$email."%' 
                ";
        
        $stmt = $this->databaseConnection->prepare($sql);
        $stmt->execute();
        
        $result = (int) $stmt->rowCount();

        return $result;
    }

    /**
     * Save registered user to login table
     */
    public function save()
    {
        $sql = "INSERT INTO login (username, email, password, api_key, created_at)
            VALUES (:username, :email, :password, :api_key, :created_at)";
            
        $stmt = $this->databaseConnection->prepare($sql);
        
        $password_hash = password_hash($_POST["password"], PASSWORD_DEFAULT); // Generate password hash
        $api_key = bin2hex(random_bytes(16)); // Generate API key

        $date = new \DateTime("now", new \DateTimeZone('Europe/Sofia')); 
        $date = $date->format("Y-m-d H:i:s");

        $stmt->bindValue(":username", $_POST["username"], PDO::PARAM_STR);
        $stmt->bindValue(":email", $_POST["email"], PDO::PARAM_STR);
        $stmt->bindValue(":password", $password_hash, PDO::PARAM_STR);
        $stmt->bindValue(":api_key", $api_key, PDO::PARAM_STR);
        $stmt->bindValue(":created_at", $date, PDO::PARAM_STR);
        
        // Set the session
        $user = [
            'username' => $_POST["username"],
            'email' => $_POST["email"],
            'api_key' => $api_key,
            'registered' => $date
        ];
        $this->initUserSessionCookie($user);

        $result = $stmt->execute();

        return $result;       
    }

    /**
     * Initializes the session | cookie for the registered user
     */
    public function initUserSessionCookie($user)
    {
        $_SESSION['user'] = [
            'username' => $user['username'],
            'email' => $user['email'],
            'registered' => $user['registered'],
            'api_key' => $user['api_key']
        ];
        // setcookie('user', json_encode($_SESSION['user']));
    }
}
// Handle the registration form
if ($_SERVER["REQUEST_METHOD"] === "POST") {                    
    $registration = new Registration();
    
    $registered = $registration->check();

    if ($registered == 0) {
        // Save the user to login table
        $userSaved = $registration->save();
        if ($userSaved) {
            header("Location: login.php"); // ? non secure, check for the user's session cookie
            // echo "Thank you for registering. Your API key is ", $api_key;
            exit;
        }
        echo "Saving to db failed"; 
        exit();
    }
    header("Location: register.php?action=email_not_available"); // ? non secure, check for the user's session cookie
    exit();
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
        
        