<?php
namespace ApiSimulatedURI\Models;
class User
{
    private $first_name;
    private $last_name;
    private $email;
    private $gender;
    private $ip_address;

    public function mocker()
    {        
        $this->first_name ='User Dummy first name';
        $this->last_name = 'User Dummy last name';
        $this->email = 'user@example.com';
        $this->gender = 'User dummy gender';
        $this->ip_address = 'User dummy ip 1212';
        
        return $this;
    }

    public function getMockedUser(): array
    {
        // $this->mocker();

        return array('first_name' => $this->first_name,
                    'last_name' => $this->last_name,
                    'email' => $this->email,
                    'gender' => $this->gender,
                    'ip_address' => $this->ip_address
                );
    }

    public function mockerUpdate()
    {        
        $this->first_name ='new X User Dummy first name';
        $this->last_name = 'new X User Dummy last name';
        $this->email = 'newXuser@example.com';
        $this->gender = 'new X User dummy gender';
        $this->ip_address = 'new X User dummy ip 1212';
        
        return $this;
    }

    public function getMockedUpdatedUser(): array
    {
        // $this->mocker();

        return array('first_name' => $this->first_name,
                    'last_name' => $this->last_name,
                    'email' => $this->email,
                    'gender' => $this->gender,
                    'ip_address' => $this->ip_address
                );
    }

     

}