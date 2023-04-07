<?php
namespace ApiSimulatedURI\Classes;

class Validator
{
    public function __construct()
    {

    }    

    public static function validateForm(array $request) : ?array
    {
        unset($request['submit']);
        $validated = [];

        foreach($request as $input => $value){
            $value = htmlspecialchars($value);

            try{
                if($input == 'rest_form_method'){
                    $legalMethod = in_array($value, ['GET', 'POST', 'PUT', 'PATCH', 'DELETE']);
                    if (!$legalMethod){
                        throw new \Exception("Invalid value for $input");
                    }
                    $validated[$input] = $value;
                }else if ($input == 'rest_form_action'){
                    $legalAction = in_array($value, ['list', 'list_id', 'save', 'update', 'delete']);
                    if (!$legalAction){
                        throw new \Exception("Invalid value for $input");
                    }
                    $validated[$input] = $value;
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
                }
            }catch(\Exception $ex){
                echo $ex->getMessage();
                return null;
            }            
            
            // $validated[$input] = $value;
        }

        return $validated;
    }
}
