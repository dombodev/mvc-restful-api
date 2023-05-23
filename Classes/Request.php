<?php
namespace Classes;

class Request
{
    public function execute(array $requestData)
    {
        // Normalize the parameters
        list('rest_form_method' => $method,
             'rest_form_resource' => $resource, 
             'rest_form_resource_id' => $resourceID,
             'api_key' => $apiKey,
             'email' => $email,
            //  'bearer_token' => $bearerToken
            'jwt_token' => $jwtToken
             ) = $requestData;
        $parameters = array('method' => $method,
            'resource' => $resource,
            'id' => $resourceID,
            'api_key' => $apiKey,
            'email' => $email,
            // 'bearerToken' => $bearerToken
            'jwtToken' => $jwtToken
        );

        // Make the request to the api and return the response
        $result = self::makeCurlRequest($parameters);
        return $result;
    }

    /**
     * Prepare the cURL object
     */
    private static function makeCurlRequest(array $parameters)
    {
        // var_dump($parameters);
        $curlHandle = curl_init();

        //NOTE: Base dir path to our API. Setted up apache server .htaccess to funnel the requests into index.php | $path
        $apiUrl = 'http://training.local/api2/ApiSimulatedURI/';

        // Add the {$resource} to the uri
        $apiUrl .= $parameters['resource'].'/'; 

        // Add the {$id} to the uri
        if($parameters['id'] != null){
            $apiUrl .= $parameters['id'];
        }
        
        // optional cURL header to send with our request
        $headers = array(
            "Accept: application/json",
            // #1 Http X Key 
            // "X-API-KEY: ".$parameters['api_key'],
            // "X-USER-EMAIL: ".$parameters['email'],

            // #2 Http Authorization Header Bearer token
            "Authorization: Bearer ". $parameters['jwtToken'],
        );

        // body which may be attached to the curl setopt command
        // $payload = json_encode([
        //     'name' => 'New Test Api Repo Creation',
        //     'description' => 'Dummy Description',
        // ]);
        // $payload = json_encode($parameters); //INFO: later stage we can include the user custom data for patch requests

        // callback function triggered with curl_setopt_array => CURLOPT_HEADERFUNCTION with passed headerResponse received....
        // $responseHeaders[] - will receive full response headers
        $responseHeaders = [];
        $headerCallback = function($curlHandle, $headerResponse) use(&$responseHeaders) {
            $length = strlen($headerResponse);
            $responseHeaders[] = $headerResponse;
            return $length;
        };

        // set the defalt options for the curl as an array
        curl_setopt_array($curlHandle, [
            CURLOPT_URL => $apiUrl,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => $headers,
            // CURLOPT_HEADER => true // add header to the reponse body ; FAIL if setted up,  the response => null
            CURLOPT_HEADERFUNCTION => $headerCallback,
            CURLOPT_USERAGENT => 'user-demo', // user agent,
            CURLOPT_CUSTOMREQUEST => $parameters['method'], // set custom request method
            // CURLOPT_POSTFIELDS  => $payload
        ]);

        $result = curl_exec($curlHandle);

        // Get the response header http status code
        // $statusCode = curl_getinfo($curlHandle, CURLINFO_HTTP_CODE); // only status code
        // $statusCode = curl_getinfo($curlHandle, CURLINFO_CONTENT_LENGTH_DOWNLOAD); // only response content length
        $statusCode = curl_getinfo($curlHandle); // partial response header - content_type, url etc...

        // echo curl_getinfo($curlHandle, CURLINFO_RESPONSE_CODE);
        // print_r(curl_getinfo($curlHandle));
        curl_close($curlHandle); // close the curl handle
        // var_dump($responseHeaders, $statusCode);exit;
        
        // $result = json_decode($result);
        // var_dump($result);
        return $result;
    }






}