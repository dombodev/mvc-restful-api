<?php
namespace ApiSimulatedURI\Classes;

use ApiSimulatedURI\Models\User;
use ApiSimulatedURI\Models\Movie;
use ApiSimulatedURI\Classes\Database;

//TODO: use Faker lib?
class ResourceFactory
{
    protected static function generateUsers()
    {
        $user = new User();
        return $user->mocker();        
    }

    // protected static function updateUsers()
    // {
    //     $user = new User();
    //     return $user->mockerUpdate();
    // }

    protected static function generateMovies()
    {
        $movie = new Movie();
        return $movie->mocker();
    }

    public static function createMockObject($resource)
    {
        $classMethod = "generate".ucfirst($resource);

        if ( method_exists(ResourceFactory::class, $classMethod) ) {
            return self::$classMethod();
        } 
    }

    // HERE
    public static function updateMockObject($resource, $id)
    {
        $classMethod = "generate".ucfirst($resource);

        if ( method_exists(ResourceFactory::class, $classMethod) ) {
            return self::$classMethod();
        } 
    }
}
