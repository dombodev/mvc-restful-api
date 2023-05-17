<?php
namespace ApiSimulatedURI\Models;

// Uses Class|Namespace 
use ApiSimulatedURI\Classes\Database;

class Movie
{
    private $name;
    private $country;
    private $info;
    private $year;
    private $created_at;
    private $updated_at;
    private $database;

    public function __construct(Database $database)
    {
        $this->database = $database->getConnection();
    }

     /**
     * Get all movies
     * @return array
     */
    public function getAll(): ?array
    {
        $sql = "SELECT id, name, country, info, year, created_at, updated_at
                FROM movies
                ";

        // $result = $this->database->sqlQuery($sql); // refactor to move logic into the db?
        $stmt = $this->database->query($sql, \PDO::FETCH_ASSOC);
        $result = $stmt->fetchAll();
        
        return $result;
    }

    /**
     * Get user by ID
     * @return array
     */
    public function getByID(int $id): ?array
    {
        $sql = "SELECT id, name, country, info, year, created_at, updated_at 
                FROM movies 
                WHERE id=:id
                ";
        
        $stmt = $this->database->prepare($sql);
        $stmt->bindParam(':id', $id, \PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function save($movieMocker)
    {
        $sql = "INSERT into movies
                 (name, country, info, year, created_at)
                 VALUES 
                 (:name, :country, :info, :year, :created_at)";
        $stmt = $this->database->prepare($sql);

        $stmt->bindParam(':name', $movieMocker['name'], \PDO::PARAM_STR);
        $stmt->bindParam(':country', $movieMocker['country'], \PDO::PARAM_STR);
        $stmt->bindParam(':info', $movieMocker['info'], \PDO::PARAM_STR);
        $stmt->bindParam(':year', $movieMocker['year'], \PDO::PARAM_STR);
        $stmt->bindParam(':created_at', $movieMocker['created_at'], \PDO::PARAM_STR);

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
        $sql = "SELECT id, name, country, info, year, created_at, updated_at 
                FROM movies 
                WHERE id = :id";
        
        $stmt = $this->database->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        $resourceId = $stmt->fetch(\PDO::FETCH_ASSOC);
        // var_dump($resourceId);
        if(!empty($resourceId)){
            $updatedObj = $this->mockerUpdate();            
            
            list('name' => $name, 'country' => $country, 'info' => $info, 'year' => $year, 'updated_at' => $updated_at
                 ) = $updatedObj;

            
            $sql = "UPDATE movies 
                    SET name = :name,
                        country = :country,
                        info = :info,
                        year = :year,
                        updated_at = :updated_at
                    WHERE id= :id";

            $stmt = $this->database->prepare($sql);
            $stmt->bindParam(':name', $name, \PDO::PARAM_STR);
            $stmt->bindParam(':country', $country, \PDO::PARAM_STR);
            $stmt->bindParam(':info', $info, \PDO::PARAM_STR);
            $stmt->bindParam(':year', $year, \PDO::PARAM_STR);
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
        $sql = "SELECT id, name, country, info, year, created_at, updated_at
                FROM movies 
                WHERE id = :id";
                
        $stmt = $this->database->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        $resourceId = $stmt->fetch(\PDO::FETCH_ASSOC);        
        if(!empty($resourceId)){
            $sql = "DELETE FROM movies 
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
     * Get the last record from movies table
     * @return array|null
     */
    private function getLastRow(): ?array
    {
        $sql = "SELECT id, name, country, info, year, created_at, updated_at
                FROM movies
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
            'name' => 'Movie Dummy name',
            'country' =>  'Movie Dummy country',
            'info' =>  '{"actors": "Silvester Stalone", "boxoffice": "99000"}',
            'year' =>  'Movie Dummy year',
            'created_at' =>  $date->format("Y-m-d H:i:s")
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
            'name' => 'new X User Dummy first name',
            'country' => 'new X User Dummy last name',
            'info' => '{"actors": "Sun Swan", "boxoffice": "199833"}',
            'year' => 'newXuser@example.com',
            'updated_at' => $date->format("Y-m-d H:i:s")
        ];
    }
}