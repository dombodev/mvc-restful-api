<?php
namespace Classes;

// Uses Class|Namespace 
use ApiSimulatedURI\Classes\Database;
use Classes\Environment;
use Classes\Traits\SessionHandlerTrait;

class Registration
{
    use SessionHandlerTrait;
    private $environment;
    private $databaseConnection;
    public function __construct()
    {
        $environment = new Environment();
        $env = $environment->getEnvAsArray();

        $database = new Database($env['DB_HOST'], $env['DB_DATABASE'], $env['DB_USERNAME'], $env['DB_PASSWORD']);
        $this->databaseConnection = $database->getConnection();
    }

    // /**
    //  * Check if email is registered
    //  * @return int
    //  */
    // public function check(): int
    // {
    //     $email = $_POST['email'];
    //     $sql = "SELECT email FROM login
    //             WHERE email LIKE '%".$email."%' 
    //             ";
        
    //     $stmt = $this->databaseConnection->prepare($sql);
    //     $stmt->execute();
        
    //     $result = (int) $stmt->rowCount();

    //     return $result;
    // }

    // /**
    //  * Save registered user to login table
    //  */
    // public function save()
    // {
    //     $sql = "INSERT INTO login (username, email, password, api_key, created_at)
    //         VALUES (:username, :email, :password, :api_key, :created_at)";
            
    //     $stmt = $this->databaseConnection->prepare($sql);
        
    //     $password_hash = password_hash($_POST["password"], PASSWORD_DEFAULT); // Generate password hash
    //     $api_key = bin2hex(random_bytes(16)); // Generate API key

    //     $date = new \DateTime("now", new \DateTimeZone('Europe/Sofia')); 
    //     $date = $date->format("Y-m-d H:i:s");

    //     $stmt->bindValue(":username", $_POST["username"], \PDO::PARAM_STR);
    //     $stmt->bindValue(":email", $_POST["email"], \PDO::PARAM_STR);
    //     $stmt->bindValue(":password", $password_hash, \PDO::PARAM_STR);
    //     $stmt->bindValue(":api_key", $api_key, \PDO::PARAM_STR);
    //     $stmt->bindValue(":created_at", $date, \PDO::PARAM_STR);
        
    //     // Set the session
    //     $user = [
    //         'username' => $_POST["username"],
    //         'email' => $_POST["email"],
    //         'api_key' => $api_key,
    //         'registered' => $date
    //     ];
        
    //     $this->initUserSession($user); // handle session

    //     $result = $stmt->execute();

    //     return $result;       
    // }

}
