<?php
/**
* Autoload app classes
*/

class Autoloader
{
    public static function autoloadClasses()    
    {    
        // Front Controller location. Adjust accordingly to your server configurantion in /www (ex: project/public/index)
        spl_autoload_register(function ($class) {  
            $file = str_replace('\\', '/', $class).'.php';  // class | namespace                   
            // var_dump(dirname(__DIR__) . '/' . $file, $class, $file);
            if (file_exists(dirname(__DIR__) . '/' . $file)) {
                require_once(dirname(__DIR__) . '/' . $file);
            }
        });
    }
}

// Self trigger the spl_autoload_register
Autoloader::autoloadClasses();

