<?php
namespace ApiSimulatedURI\Classes;

use ApiSimulatedURI\Classes\User;

//TODO: use Faker?
class ResourceFactory
{
    protected static array $resourceObject;
    // public function __construct(string $resource)
    // {        
    //     $this->getResourceFactoryObject($resource);
    // }
    protected static function generateUsers()
    {
        $user = new User();
        return $user->mocker();        
    }

    protected static function generateMovies()
    {
        $movieObj = array(
            'name' => 'Movie Dummy name',
            'country' => 'Movie Dummy country',
            'info' => 'Movie Dummy info',
            'year' => 'Movie Dummy year'
        );
        return $movieObj;
    }

    // protected function getResourceFactoryObject($resource)    
    // {
    //     $classMethod = "generate".ucfirst($resource);

    //     if ( method_exists(ResourceFactory::class, $classMethod) ) {
    //         // $this->resourceObject[$resource] = self::$classMethod();       
    //         $this->data = self::$classMethod();
    //         // return $this->resourceObject;     
    //         $this->getResourceObject();
    //     }        
    // }

    // public function getResourceObject()
    // {
    //     // return $this->resourceObject;
    //     // $x = $this->test;
    //     // return $x;
    //     return $this->data;
    // }

    public static function createMockObject($resource)
    {
        $classMethod = "generate".ucfirst($resource);

        if ( method_exists(ResourceFactory::class, $classMethod) ) {
            return self::$classMethod();
        } 
    }
}
