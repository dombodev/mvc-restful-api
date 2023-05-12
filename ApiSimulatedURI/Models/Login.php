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
     * Get api token and email from the HTTP request
     */
    public function apiTokenCompare($apiToken, $email)
    {        
        // return json_encode(['records' => [$apiToken, $email]]);
        // echo json_encode(['records' => $_SERVER]);
        // Compare server api key vs database api key for the user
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

    /**
     * Delete row
     * @param string $id
     * @return array|null
     */
    public function delete($id): ?array
    {
        $sql = "SELECT * FROM users WHERE id = :id";
                
        $stmt = $this->database->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        $resourceId = $stmt->fetch(\PDO::FETCH_ASSOC);        
        if(!empty($resourceId)){
            $sql = "DELETE FROM users 
                    WHERE id= :id
                    ";

            $stmt = $this->database->prepare($sql);
            $stmt->bindParam(':id', $id);
            $stmt->execute();

            return [
                'delete' => true,
                'id' => $id,
                'updated' => [$resourceId]
            ];
        }
        // Not found
        return null;
    }


    /**
     * Get the last record from users table
     * @return array|null
     */
    private function getLastRow(): ?array
    {
        $sql = "SELECT * FROM users
                 ORDER BY id DESC
                 LIMIT 1
                 ";
        $stmt = $this->database->prepare($sql);

        $stmt->execute();
        $result = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        return $result;
    }

}