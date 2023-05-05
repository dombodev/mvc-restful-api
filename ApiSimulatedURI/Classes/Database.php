<?php
namespace ApiSimulatedURI\Classes;

use ApiSimulatedURI\Models\User;

// TODO: Move to the model implementation into each model class
class Database
{
    private $host;
    private $database;
    private $user;
    private $password;
    private ?\PDO $connection = null;

    // Using the constructor property promotion 8.0 and above 
    public function __construct(
        $host,
        $database,
        $user,
        $password
    ){
        $this->host = $host;
        $this->database = $database;
        $this->user = $user;
        $this->password = $password;
    }

    public function getConnection(): ?\PDO
    {
        if( $this->connection === null ){
            $dsn = "mysql:host={$this->host};dbname={$this->database};charset=utf8";
    
            $this->connection = new \PDO($dsn, $this->user, $this->password, [
                \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
                \PDO::ATTR_EMULATE_PREPARES => false,
                \PDO::ATTR_STRINGIFY_FETCHES => false
            ]);
        }
        
        // $this->connection->exec("SET time_zone='+03:00';");
        // $this->connection->exec("SET GLOBAL time_zone = 'Europe/Sofia';");

        return $this->connection;
    }

    // TODO: SPLIT LOGIC into both models
    public function getUsers()
    {
        // $userModel = new User();
        // var_dump($userModel);

        $sql = "SELECT * FROM users";

        $stmt = $this->getConnection()->query($sql);
        $stmt->execute();

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);

    }

    public function sqlQuery($sql)
    {
        $stmt = $this->getConnection()->query($sql);
        $stmt->execute();

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }





    public function getMovies()
    {
        $sql = "SELECT * FROM movies";
        
        $stmt = $this->getConnection()->query($sql);
        $stmt->execute();

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getById($resource, int $id)
    {
        $sql = "SELECT * FROM $resource WHERE id=:id";

        $stmt = $this->getConnection()->prepare($sql);
        $stmt->bindParam(':id', $id, \PDO::PARAM_INT);

        $stmt->execute();

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function save($resource)
    {
        // TODO: Implement the logic into the models, check for the $resource to search into the Model dir 
        // var_dump($resource instanceof \ApiSimulatedURI\Classes\User); exit;
        // var_dump($resource);exit;
        if($resource instanceof \ApiSimulatedURI\Models\User){
            $userArr = $resource->getMockedUser();
            $sql = "INSERT into users
                     (first_name, last_name, email, gender, ip_address, created_at)
                     VALUES 
                     (:first_name, :last_name, :email, :gender, :ip_address, :created_at)
                   ";
            $stmt = $this->getConnection()->prepare($sql);

            $stmt->bindParam(':first_name', $userArr['first_name'], \PDO::PARAM_STR);
            $stmt->bindParam(':last_name', $userArr['last_name'], \PDO::PARAM_STR);
            $stmt->bindParam(':email', $userArr['email'], \PDO::PARAM_STR);
            $stmt->bindParam(':gender', $userArr['gender'], \PDO::PARAM_STR);
            $stmt->bindParam(':ip_address', $userArr['ip_address'], \PDO::PARAM_STR);
            $stmt->bindParam(':created_at', $userArr['created_at'], \PDO::PARAM_STR);
            // $stmt->bindParam(':updated_at', $userArr['updated_at']);

            $stmt->execute();

            $rowCount = $stmt->rowCount();
            if ($rowCount > 0) {
                return [
                    'created' => $stmt->rowCount(),
                    'last_record' => $this->getLastRecord('users')
                ];
            }            

            return [
                'created' => $rowCount,
                'last_record' => null
            ];
            // return $stmt->rowCount();
        }else if($resource instanceof \ApiSimulatedURI\Models\Movie){
            $movieArr = $resource->getMockedMovie();
            $sql = "INSERT into movies
                     (name, country, info, year, created_at)
                     VALUES 
                     (:name, :country, :info, :year, :created_at)";
            $stmt = $this->getConnection()->prepare($sql);

            $stmt->bindParam(':name', $movieArr['name'], \PDO::PARAM_STR);
            $stmt->bindParam(':country', $movieArr['country'], \PDO::PARAM_STR);
            $stmt->bindParam(':info', $movieArr['info'], \PDO::PARAM_STR);
            $stmt->bindParam(':year', $movieArr['year'], \PDO::PARAM_STR);
            $stmt->bindParam(':created_at', $movieArr['created_at'], \PDO::PARAM_STR);

            $stmt->execute();

            $rowCount = $stmt->rowCount();
            if ($rowCount > 0) {
                return [
                    'created' => $stmt->rowCount(),
                    'last_record' => $this->getLastRecord('movies')
                ];
            }            
            
            return [
                'created' => $rowCount,
                'last_record' => null
            ];
            // return $stmt->rowCount();
        }
    }

    public function update($resource, $id)
    {
        // var_dump($resource, $id);
        $sql = "SELECT * FROM $resource WHERE id = :id";
        
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        $resourceId = $stmt->fetch(\PDO::FETCH_ASSOC);
        // var_dump($resourceId);exit;
        if(!empty($resourceId)){
            // Based on the request $resource get instance of the class
            $updateResourceObj = ucfirst(substr($resource, 0, -1));
            $updateResourceObj = '\ApiSimulatedURI\Models\\'.$updateResourceObj; //TODO: fix loading dymamically all models
            $obj = new $updateResourceObj();
            $obj->mockerUpdate();
            $updatedObj = $obj->getMockedUpdatedUser();
            // var_dump($updatedObj);
            list('first_name' => $first_name, 'last_name' => $last_name, 'email' => $email, 'gender' => $gender,
                 'ip_address' => $ip_address, 'created_at' => $created_at, 'updated_at' => $updated_at
                 ) = $updatedObj;

            // TODO: separate the logic into the models
            if(!empty($updatedObj)){
                $sql = "UPDATE $resource 
                        SET first_name = :first_name,
                            last_name = :last_name,
                            email = :email,
                            gender = :gender,
                            ip_address = :ip_address,
                            updated_at = :updated_at
                        WHERE id= :id";

                $stmt = $this->getConnection()->prepare($sql);
                $stmt->bindParam(':first_name', $first_name, \PDO::PARAM_STR);
                $stmt->bindParam(':last_name', $last_name, \PDO::PARAM_STR);
                $stmt->bindParam(':email', $email, \PDO::PARAM_STR);
                $stmt->bindParam(':gender', $gender, \PDO::PARAM_STR);
                $stmt->bindParam(':ip_address', $ip_address, \PDO::PARAM_STR);
                $stmt->bindParam(':updated_at', $updated_at, \PDO::PARAM_STR);
                $stmt->bindParam(':id', $id);
                $stmt->execute();

                // $rowCount = $stmt->rowCount();
                // var_dump($rowCount);
                return [
                    'updated' => [$resourceId],
                    'id' => $id,
                ];
            }

            // print_r($updatedObj);exit;
        }
    }

    public function delete($resource, $id)
    {
        // var_dump($resource, $id);
        $sql = "SELECT * FROM $resource WHERE id = :id";
                
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        $resourceId = $stmt->fetch(\PDO::FETCH_ASSOC);
        // print_r($id);
        if(!empty($resourceId)){
            // Based on the request $resource get instance of the class
            $deleteResourceObj = ucfirst(substr($resource, 0, -1));
            $deleteResourceObj = '\ApiSimulatedURI\Models\\'.$deleteResourceObj; //TODO: fix loading dymamically
            // var_dump($resourceId);exit;
            // $obj = new $updateResourceObj();
            // $obj->mockerUpdate();
            // $updatedObj = $obj->getMockedUpdatedUser();
            
            // list('first_name' => $first_name, 'last_name' => $last_name, 'email' => $email, 'gender' => $gender, 'ip_address' => $ip_address) = $updatedObj;
            // var_dump($gender);exit;

            // TODO: separate the logic into the models
            // if(!empty($deleteResourceObj)){
                $sql = "DELETE FROM $resource 
                        WHERE id= :id";

                $stmt = $this->getConnection()->prepare($sql);
                // $stmt->bindParam(':first_name', $first_name, \PDO::PARAM_STR);
                $stmt->bindParam(':id', $id);
                $stmt->execute();

                // $rowCount = $stmt->rowCount();
                // var_dump($rowCount);
                return [
                    'delete' => true,
                    'id' => $id,
                    'updated' => [$resourceId]
                ];
            // }

            // print_r($updatedObj);exit;
        }
    }

    private function getLastRecord(string $resource)
    {
        $sql = "SELECT * FROM $resource
                 ORDER BY id DESC
                 LIMIT 1
                 ";
        $stmt = $this->getConnection()->prepare($sql);

        $stmt->execute();
        $result = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        return $result;
    }
}

