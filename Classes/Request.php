<?php

namespace Classes;

class Request
{
    /**
     * Execute the request
     * @param array<mixed> $requestData
     * @return string|bool
     */
    public function execute(array $requestData): string|bool
    {
        // Normalize the parameters
        list('rest_form_method' => $method,
             'rest_form_resource' => $resource,
             'rest_form_resource_id' => $resourceID,
             'api_key' => $apiKey,
             'email' => $email,
            'jwt_token' => $jwtToken
             ) = $requestData;
        $parameters = array('method' => $method,
            'resource' => $resource,
            'id' => $resourceID,
            'api_key' => $apiKey,
            'email' => $email,
            'jwtToken' => $jwtToken
        );

        // Make the request to the api and return the response
        $result = self::makeCurlRequest($parameters);
        return $result;
    }

    /**
     * Prepare the cURL object
     * @param array<mixed> $parameters
     * @return mixed
     */
    private static function makeCurlRequest(array $parameters): mixed
    {
        $curlHandle = curl_init();

        $apiUrl = Config::get('API_URI');
        // Add the {$resource} to the uri
        $apiUrl .= $parameters['resource'] . '/';

        // Add the {$id} to the uri
        if ($parameters['id'] != null) {
            $apiUrl .= $parameters['id'];
        }

        // optional cURL header to send with our request
        $headers = array(
            "Accept: application/json",
            // Http Authorization Header Bearer token
            "Authorization: Bearer " . $parameters['jwtToken'],
        );

        // callback fn triggered with curl_setopt_array => CURLOPT_HEADERFUNCTION passed headerResponse
        // $responseHeaders[] - will receive full response headers
        $responseHeaders = [];
        $headerCallback = function ($curlHandle, $headerResponse) use (&$responseHeaders) {
            $length = strlen($headerResponse);
            $responseHeaders[] = $headerResponse;
            return $length;
        };

        // set the defalt options for the curl as an array
        curl_setopt_array($curlHandle, [
            CURLOPT_URL => $apiUrl,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_HEADERFUNCTION => $headerCallback,
            CURLOPT_USERAGENT => 'user-demo', // user agent,
            CURLOPT_CUSTOMREQUEST => $parameters['method'], // set custom request method
        ]);

        $result = curl_exec($curlHandle);

        // Get the response header http status code
        $statusCode = curl_getinfo($curlHandle); // partial response header - content_type, url etc...

        curl_close($curlHandle); // close the curl handle

        return $result;
    }
}
