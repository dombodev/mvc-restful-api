<?php
namespace ApiSimulatedURI\Classes;

//TODO: use Faker?
class ResourceFactory
{
    protected array $resourceObject;
    protected $test;
    public function __construct(string $resource)
    {        
        $this->getResourceFactoryObject($resource);
    }
    protected static function generateUsers()
    {
        $userObj = array(
            'first_name' => 'User Dummy first name',
            'last_name' => 'User Dummy last name',
            'email' => ' user@example.com',
            'gender' => 'User dummy gender',
            'ip_address' => 'User dummy ip 1212'
        );
        return $userObj;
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

    protected function getResourceFactoryObject($resource)    
    {
        $classMethod = "generate".ucfirst($resource);

        if ( method_exists(ResourceFactory::class, $classMethod) ) {
            $this->resourceObject[$resource] = self::$classMethod();       
            $this->test =      self::$classMethod();
            // return $this->resourceObject;     
            $this->getResourceObject();

        }        
    }

    public function getResourceObject()
    {
        // return $this->resourceObject;
        return $this->test;
    }
}
