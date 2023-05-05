<?php
namespace ApiSimulatedURI\Models;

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
    // private $date = new \Datetime();
    private $database;

    public function __construct(Database $database)
    {
        $this->database = $database;
    }

    public function getAll()
    {
        $sql = "SELECT * FROM users";

        $result = $this->database->sqlQuery($sql);
        return $result;
    }

    public function mocker()
    {        
        $date = new \DateTime("now", new \DateTimeZone('Europe/Sofia')); 

        $this->first_name ='User Dummy first name';
        $this->last_name = 'User Dummy last name';
        $this->email = 'user@example.com';
        $this->gender = 'User dummy gender';
        $this->ip_address = 'User dummy ip 1212';
        $this->created_at = $date->format("Y-m-d H:i:s");
        // $this->updated_at = date("1970-01-01 00:00:01");
        return $this;
    }

    public function getMockedUser(): array
    {
        // $this->mocker();

        return array('first_name' => $this->first_name,
                    'last_name' => $this->last_name,
                    'email' => $this->email,
                    'gender' => $this->gender,
                    'ip_address' => $this->ip_address,
                    'created_at' => $this->created_at,
                    // 'updated_at' => $this->updated_at
                );
    }

    public function mockerUpdate()
    {        
        $date = new \DateTime("now", new \DateTimeZone('Europe/Sofia')); 
        
        $this->first_name ='new X User Dummy first name';
        $this->last_name = 'new X User Dummy last name';
        $this->email = 'newXuser@example.com';
        $this->gender = 'new X User dummy gender';
        $this->ip_address = 'new 12.123.1234.2';
        $this->updated_at = $date->format("Y-m-d H:i:s");
        
        return $this;
    }

    public function getMockedUpdatedUser(): array
    {
        // $this->mocker();

        return array('first_name' => $this->first_name,
                    'last_name' => $this->last_name,
                    'email' => $this->email,
                    'gender' => $this->gender,
                    'ip_address' => $this->ip_address,
                    'created_at' => $this->created_at,
                    'updated_at' => $this->updated_at
                );
    }

    

     

}