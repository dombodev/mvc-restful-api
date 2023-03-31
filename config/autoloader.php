<?php
/**
* Autoload app classes
*/

class Autoloader
{
    public static function autoloadClasses()    
    {    
        spl_autoload_register(function ($class) {
            // Set accordingly to your server configuration
            $rootPath = $_SERVER['DOCUMENT_ROOT'] .  'api2/';
                    
            $dirs =  array(
                $rootPath.'classes/',
                // $rootPath.'api/',
                // $rootPath.'classes/interfaces/'
            );
            var_dump($dirs);
        
        
            foreach ($dirs as $dir) {
                if (file_exists($dir.$class.'.php')){ // no-namespaces        
                    require_once($dir . $class .  '.php');
                    var_dump($dir . ' - ' . $class . ' - '. '.php');
                }else{ // namespaces    
                    $namespaceAsArray =  explode('\\', $class);
            
                    $theClass =  end($namespaceAsArray) .  '.php';
            
                    // var_dump($dir . ' - ' . $class . ' - '. '.php');
            
                    if( file_exists( $dir . $theClass ) ){    
                        require_once($dir . $theClass);
                    }    
                }
            }
        });
    }
}
