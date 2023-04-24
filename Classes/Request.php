<?php
namespace Classes;

class Request
{
    private $curl;

    public function __construct(){
        // $this->curl = self::makeCurlRequest();
    }

    // public function test()
    // {
    //     return 'Success';
    // }

    public function execute(array $requestData)
    {
        // Normalize the parameters
        list('rest_form_method' => $method,
             'rest_form_action' => $action, 
             'rest_form_resource' => $resource, 
             'rest_form_resource_id' => $resourceID
             ) = $requestData;
        $parameters = array('method' => $method,
            'action' => $action,
            'resource' => $resource,
            'id' => $resourceID
        );

        // Make the request to the api
        $result = self::makeCurlRequest($parameters);
        // var_dump($result);
        return $result;
    }

    /**
     * Prepare the cURL object
     */
    private static function makeCurlRequest(array $parameters)
    {
        // var_dump($parameters);
        $curlHandle = curl_init();

        //INFO:  use env variable & set .htaccess?
        $apiUrl = 'http://training.local/api2/ApiSimulatedURI/index.php';

        // TODO: handle the {/$id} included requests to modify the url endpoint
        // TODO: modify the endpoint based on the resource and the id 
        // Add the {$resource} to thr uri
        $apiUrl .= '/'.$parameters['resource']; 

        // Add the {$id} to the uri
        if($parameters['id'] != null){
            $apiUrl .= '/'. $parameters['id'];
        }

        // optional cURL header to send with our request
        $headers = array(
            // "Authorization: Client-ID bqOW0iZCklYbfAEm-hB1w7IYuXwV2jGgbxAXVJlurn8", // unsplash
            // "User-Agent: doychin",
            "Accept: application/json",
            // "Authorization: Bearer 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",
        );

        // body which may be attached to the curl setopt command
        // $payload = json_encode([
        //     'name' => 'New Test Api Repo Creation',
        //     'description' => 'Dummy Description',
        // ]);
        $payload = json_encode($parameters);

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
            CURLOPT_USERAGENT => 'doychin', // user agent,
            CURLOPT_CUSTOMREQUEST => $parameters['method'], // set custom request method
            CURLOPT_POSTFIELDS  => $payload
        ]);

        $result = curl_exec($curlHandle);

        // Get the response header http status code
        // $statusCode = curl_getinfo($curlHandle, CURLINFO_HTTP_CODE); // only status code
        // $statusCode = curl_getinfo($curlHandle, CURLINFO_CONTENT_LENGTH_DOWNLOAD); // only response content length
        $statusCode = curl_getinfo($curlHandle); // partial response header - content_type, url etc...

        // echo curl_getinfo($curlHandle, CURLINFO_RESPONSE_CODE);
        // print_r(curl_getinfo($curlHandle));
        curl_close($curlHandle); // close the curl handle
        // var_dump($responseHeaders, $statusCode);
        
        // $result = json_decode($result);
        // var_dump($result);
        return $result;
    }






}