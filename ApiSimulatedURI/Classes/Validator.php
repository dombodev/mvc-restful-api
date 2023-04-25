<?php
namespace ApiSimulatedURI\Classes;

// session_start(); // Start the session
class Validator
{
    public static function validateForm(array $request) : ?array
    {
        unset($request['submit']);
        $validated = [];
        // var_dump($request);
        foreach($request as $input => $value){
            // TODO: validate filter_var
            $value = htmlspecialchars($value);

            try{
                if($input == 'rest_form_method'){
                    $legalMethod = in_array($value, ['GET', 'POST', 'PUT', 'PATCH', 'DELETE']);
                    if (!$legalMethod){
                        throw new \Exception("Invalid value for $input");
                    }
                    $validated[$input] = $value;
                // }else if ($input == 'rest_form_action'){
                //     $legalAction = in_array($value, ['collection', 'collection_id', 'save', 'update', 'delete']);
                //     if (!$legalAction){
                //         throw new \Exception("Invalid value for $input");
                //     }
                //     $validated[$input] = $value;
                }else if ($input == 'rest_form_resource'){
                    $legalResource = in_array($value, ['users', 'movies']);
                    if (!$legalResource){
                        throw new \Exception("Invalid value for $input");
                    }
                    $validated[$input] = $value;
                }else if ($input == 'rest_form_resource_id'){
                    $legalResourceId = filter_var($value, FILTER_VALIDATE_INT);
                    if (!$legalResourceId){
                        throw new \Exception("Invalid value for $input");
                    }
                    $validated[$input] = $value;
                }else if ($input == 'csrf_token'){
                    $legalCSRFToken = self::checkCSRFToken($value);
                    if (!$legalCSRFToken){
                        throw new \Exception("Invalid value for $input");
                    }
                    $validated[$input] = $value;
                }
            }catch(\Exception $ex){
                echo $ex->getMessage();
                return null;
            }                        
            // $validated[$input] = $value;
        }
        return $validated;
    }

    /**
     * Set the csrf bin2hex token value for the current user session
     * @return mixed
     */
    public static function setCSRFToken()
    {        
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    /**
     * Check the CSRF token validity
     */
    public static function checkCSRFToken($token)
    {
        if (!isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token) ){
            return false;
        }
        return $_SESSION['csrf_token'];
    }
}
