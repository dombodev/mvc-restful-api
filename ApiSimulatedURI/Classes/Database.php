<?php

namespace ApiSimulatedURI\Classes;

class Database
{
    private string $host;
    private string $database;
    private string $user;
    private string $password;
    private ?\PDO $connection = null;

    public function __construct(
        string $host,
        string $database,
        string $user,
        string $password
    ) {
        $this->host = $host;
        $this->database = $database;
        $this->user = $user;
        $this->password = $password;
    }

    public function getConnection(): ?\PDO
    {
        if ($this->connection === null) {
            $dsn = "mysql:host={$this->host};dbname={$this->database};charset=utf8";

            $this->connection = new \PDO($dsn, $this->user, $this->password, [
                \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
                \PDO::ATTR_EMULATE_PREPARES => false,
                \PDO::ATTR_STRINGIFY_FETCHES => false
            ]);
        }

        return $this->connection;
    }

    /**
     * Perform PDO sql query
     * @param string $sql
     * @return array<mixed>|null
     */
    public function sqlQuery($sql): ?array
    {
        $stmt = $this->getConnection()->query($sql);
        $stmt->execute();

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}
