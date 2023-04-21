<?php
namespace ApiSimulatedURI\Models;
class Movie
{
    private $name;
    private $country;
    private $info;
    private $year;

    public function mocker()
    {        
        $this->name ='Movie Dummy name';
        $this->country = 'Movie Dummy country';
        $this->info = '{"actors": "Silvester Stalone", "boxoffice": "99000"}';
        $this->year = 'Movie Dummy year';
        
        return $this;
    }

    public function getMockedMovie(): array
    {
        // $this->mocker();
        return array('name' => $this->name,
                    'country' => $this->country,
                    'info' => $this->info,
                    'year' => $this->year
                );
    }

}