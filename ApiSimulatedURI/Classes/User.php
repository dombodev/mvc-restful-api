<?php
namespace ApiSimulatedURI\Classes;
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

     

}