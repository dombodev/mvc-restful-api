<?php
namespace ApiSimulatedURI\Models;

// Uses Class|Namespace 
use ApiSimulatedURI\Classes\Database;

class User
{
    private $first_name;
    private $last_name;
    private $email;
    private $gender;
    private $ip_address;
    private $created_at;
    private $updated_at;    
    private $database;

    public function __construct(Database $database)
    {
        $this->database = $database->getConnection();
    }

    /**
     * Get all users rows
     * @return array
     */
    public function getAll(): ?array
    {
        $sql = "SELECT id, first_name, last_name, email, gender, ip_address, created_at
                FROM users";

        // $result = $this->database->sqlQuery($sql); // refactor to move logic into the db?
        $stmt = $this->database->query($sql, \PDO::FETCH_ASSOC);
        $result = $stmt->fetchAll();
        
        return $result;
    }
    
    /**
     * Get user by ID
     * @param int $id
     * @return array
     */
    public function getByID(int $id): ?array
    {
        $sql = "SELECT first_name, last_name, email, gender, ip_address, created_at
                FROM users
                WHERE id=:id";
        
        $stmt = $this->database->prepare($sql);
        $stmt->bindParam(':id', $id, \PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Save mocked user to database
     * @param array $userMocker
     * @return array
     */
    public function save(array $userMocker): array
    {
        $sql = "INSERT into users
                    (first_name, last_name, email, gender, ip_address, created_at)
                    VALUES 
                    (:first_name, :last_name, :email, :gender, :ip_address, :created_at)
                ";
        $stmt = $this->database->prepare($sql);

        $stmt->bindParam(':first_name', $userMocker['first_name'], \PDO::PARAM_STR);
        $stmt->bindParam(':last_name', $userMocker['last_name'], \PDO::PARAM_STR);
        $stmt->bindParam(':email', $userMocker['email'], \PDO::PARAM_STR);
        $stmt->bindParam(':gender', $userMocker['gender'], \PDO::PARAM_STR);
        $stmt->bindParam(':ip_address', $userMocker['ip_address'], \PDO::PARAM_STR);
        $stmt->bindParam(':created_at', $userMocker['created_at'], \PDO::PARAM_STR);
        $stmt->execute();

        $rowCount = $stmt->rowCount();
        if ($rowCount > 0) {
            return [
                'created' => $stmt->rowCount(),
                'last_record' => $this->getLastRow()
            ];
        }            

        return [
            'created' => $rowCount,
            'last_record' => null
        ];
    }

    /**
     * Update row with mocker data
     * @param int $id
     * @return array|null
     */
    public function update($id): ?array
    {
        $sql = "SELECT first_name, last_name, email, gender, ip_address, created_at
                FROM users 
                WHERE id = :id";
        
        $stmt = $this->database->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        $resourceId = $stmt->fetch(\PDO::FETCH_ASSOC);        
        if(!empty($resourceId)){
            $updatedObj = $this->mockerUpdate();            
            list('first_name' => $first_name, 'last_name' => $last_name, 'email' => $email, 'gender' => $gender,
                 'ip_address' => $ip_address, 'updated_at' => $updated_at
                 ) = $updatedObj;

                $sql = "UPDATE users 
                        SET first_name = :first_name,
                            last_name = :last_name,
                            email = :email,
                            gender = :gender,
                            ip_address = :ip_address,
                            updated_at = :updated_at
                        WHERE id= :id";

                $stmt = $this->database->prepare($sql);
                $stmt->bindParam(':first_name', $first_name, \PDO::PARAM_STR);
                $stmt->bindParam(':last_name', $last_name, \PDO::PARAM_STR);
                $stmt->bindParam(':email', $email, \PDO::PARAM_STR);
                $stmt->bindParam(':gender', $gender, \PDO::PARAM_STR);
                $stmt->bindParam(':ip_address', $ip_address, \PDO::PARAM_STR);
                $stmt->bindParam(':updated_at', $updated_at, \PDO::PARAM_STR);
                $stmt->bindParam(':id', $id);
                $stmt->execute();

                return [
                    'updated' => [$resourceId],
                    'id' => $id,
                ];
        }
        return null;
    }

    /**
     * Delete row
     * @param string $id
     * @return array|null
     */
    public function delete($id): ?array
    {
        $sql = "SELECT id, first_name, last_name, email, gender, ip_address, created_at 
                FROM users 
                WHERE id = :id";
                
        $stmt = $this->database->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        $resourceId = $stmt->fetch(\PDO::FETCH_ASSOC);        
        if (!empty($resourceId)) {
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
        $sql = "SELECT id, first_name, last_name, email, gender, ip_address, created_at
                FROM users
                ORDER BY id DESC
                LIMIT 1";
                
        $stmt = $this->database->prepare($sql);

        $stmt->execute();
        $result = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        return $result;
    }

    /**
     * Create mock data for new movie creation, used for POST/create requests
     * @return array
     */
    public function mocker(): array
    {        
        $date = new \DateTime("now", new \DateTimeZone('Europe/Sofia')); 

        return [
            'first_name' => 'User Dummy first name',
            'last_name' => 'User Dummy last name',
            'email' => 'user@example.com',
            'gender' => 'User dummy gender',
            'ip_address' => 'User dummy ip 1212',
            'created_at' => $date->format("Y-m-d H:i:s")
        ];
    }

    /**
     * Return mock data, used with PUT/update requests
     * @return array
     */
    public function mockerUpdate(): array
    {        
        $date = new \DateTime("now", new \DateTimeZone('Europe/Sofia')); 
        
        return [
            'first_name' => 'Updated User Dummy first name',
            'last_name' =>  'Updated User Dummy last name',
            'email' =>  'updateduser@example.com',
            'gender' =>  'Updated User dummy gender',
            'ip_address' =>  'updated.12.123.1234.2',
            'updated_at' =>  $date->format("Y-m-d H:i:s")
        ];
    }     

}