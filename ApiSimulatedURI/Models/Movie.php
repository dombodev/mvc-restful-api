<?php
namespace ApiSimulatedURI\Models;
class Movie
{
    private $name;
    private $country;
    private $info;
    private $year;
    private $created_at;
    private $updated_at;

    public function mocker()
    {
        $date = new \DateTime("now", new \DateTimeZone('Europe/Sofia')); 

        $this->name ='Movie Dummy name';
        $this->country = 'Movie Dummy country';
        $this->info = '{"actors": "Silvester Stalone", "boxoffice": "99000"}';
        $this->year = 'Movie Dummy year';

        $this->created_at = $date->format("Y-m-d H:i:s");
        // $this->updated_at = date("1970-01-01 00:00:01");
        
        return $this;
    }

    public function getMockedMovie(): array
    {
        // $this->mocker();
        return array('name' => $this->name,
                    'country' => $this->country,
                    'info' => $this->info,
                    'year' => $this->year,
                    'created_at' => $this->created_at
                );
    }

    public function mockerUpdate()
    {        
        $date = new \DateTime("now", new \DateTimeZone('Europe/Sofia')); 

        $this->name ='new X User Dummy first name';
        $this->country = 'new X User Dummy last name';
        $this->info = 'new X User dummy gender';
        $this->year = 'newXuser@example.com';
        $this->updated_at = $date->format("Y-m-d H:i:s");
        
        return $this;
    }

    public function getMockedUpdatedMovie(): array
    {
        // $this->mocker();

        return array('name' => $this->name,
                    'country' => $this->country,
                    'info' => $this->info,
                    'year' => $this->year,
                    'created_at' => $this->created_at,
                    'updated_at' => $this->updated_at
                );
    }

}