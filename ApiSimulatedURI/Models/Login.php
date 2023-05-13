<?php
namespace ApiSimulatedURI\Models;

use ApiSimulatedURI\Classes\Database;
class Login
{
    private $username;
    private $email;
    private $password;
    private $apiKey;
    private $created_at;
    private $database;

    public function __construct(Database $database)
    {
        $this->database = $database->getConnection();
    }

    /**
     * Get login user based on api_token and email
     * @return int
     */
    public function apiTokenCompare($apiToken, $email): int
    {
        $sql = "SELECT id FROM login
                WHERE api_key=:api_key 
                AND email=:email
                LIMIT 1
                ";
        $stmt = $this->database->prepare($sql);
        $stmt->bindValue(':api_key', $apiToken, \PDO::PARAM_STR);
        $stmt->bindValue(':email', $email, \PDO::PARAM_STR);
        $stmt->execute();

        $result = $stmt->rowCount();
        return $result;
    }
    

}