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

    /**
     * Perform PDO sql query
     * @param string $sql
     * @return array|null
     */
    public function sqlQuery($sql): ?array
    {
        $stmt = $this->getConnection()->query($sql);
        $stmt->execute();
        
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }


}

