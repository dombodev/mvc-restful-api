<?php
namespace Classes;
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

    private function getConnection(): ?\PDO
    {
        if( $this->connection === null ){
            $dsn = "mysql:host={$this->host};dbname={$this->database};charset=utf8";
    
            $this->connection = new \PDO($dsn, $this->user, $this->password, [
                \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
                \PDO::ATTR_EMULATE_PREPARES => false,
                \PDO::ATTR_STRINGIFY_FETCHES => false
            ]);
        }

        return $this->connection;

    }

    public function getUsers()
    {
        $sql = "SELECT * FROM users";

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
}

