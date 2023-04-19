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

    // TODO: SPLIT LOGIC into both models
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
        // var_dump($resource instanceof \ApiSimulatedURI\Classes\User); exit;
        // var_dump($resource->getMockedUser());exit;
        if($resource instanceof \ApiSimulatedURI\Classes\User){
            $userArr = $resource->getMockedUser();
            $sql = "INSERT into users
                     (first_name, last_name, email, gender, ip_address)
                     VALUES (:first_name, :last_name, :email, :gender, :ip_address
                     )";
            $stmt = $this->getConnection()->prepare($sql);

            $stmt->bindParam(':first_name', $userArr['first_name'], \PDO::PARAM_STR);
            $stmt->bindParam(':last_name', $userArr['last_name'], \PDO::PARAM_STR);
            $stmt->bindParam(':email', $userArr['email'], \PDO::PARAM_STR);
            $stmt->bindParam(':gender', $userArr['gender'], \PDO::PARAM_STR);
            $stmt->bindParam(':ip_address', $userArr['ip_address'], \PDO::PARAM_STR);

            $stmt->execute();
            return $stmt->rowCount();
        }
        // else if($resource instanceof \ApiSimulatedURI\Classes\Movies){
    }
}

