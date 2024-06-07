<?php
namespace ApiSimulatedURI\Classes;

class JWTCodec
{
    private string $key;

    public function __construct(string $key)
    {
        $this->key = $key;
    }

    /*
    * Encode the 3 parts of the jwt {header.payload.signature} where signature is hashed header and payload
    * @param array $payload - our custom payload data 
    */
    public function encode(array $payload): string
    {
        // Standard definition for the jwt header: type and algorithm
        $header = json_encode([
            'typ' => "JWT",
            'alg' => "HS256"
        ]);
        
        // encoded header part
        $header = $this->base64UrlEncode($header);

        // encoded payload part
        $payload = json_encode($payload);
        $payload = $this->base64UrlEncode($payload);

        // the hardcoded key-parameter is generated via online 256 HEX generator
        $signature = hash_hmac("sha256",
                                 $header. "." . $payload,
                                 $this->key,
                                 true
                                );        
        // encoded signature
        $signature = $this->base64UrlEncode($signature);

        return $header . "." . $payload . "." . $signature;
    }

    /**
     * Decode the jwt token
     */
    public function decode(string $token): array|string
    {
        // Check if we got the correct structure of the jwt token
        if(preg_match("/^(?<header>.+)\.(?<payload>.+)\.(?<signature>.+)$/",
                                    $token,
                                    $matches) !== 1){
            throw new \Exception("Invalid token format");
        }

        // 
        $signature = hash_hmac("sha256",
                                 $matches['header']. "." . $matches['payload'],
                                 $this->key,
                                 true
                                );     
        
        $signatureFromToken = $this->base64UrlDecode($matches['signature']);

        // Compare the hashes
        if( !hash_equals($signature, $signatureFromToken) ){
            // throw new \Exception("Signature mismatch");
            // throw new InvalidSignatureException();
            return 'Signature mismatch';
        }

        // We got correct signature
        $payload = json_decode($this->base64UrlDecode($matches['payload']), true);

        // Check for the exp-claim in the payload. If we got expired token
        if( $payload['exp'] < time() ){
            // throw new \Exception("Signature expired");
            // throw new TokenExpiredException();
            return 'Signature expired';
        }

        return $payload;
    }

    /**
     * Custom method to url encode the needed chars as the standard on the base64encoded text
     */
    private function base64UrlEncode(string $text): string
    {
        return str_replace(
            ['+', '/', '='],
            ['-', '_', ''],
            base64_encode($text)
        );
    }

    private function base64UrlDecode(string $text): string 
    {
        return base64_decode(str_replace(
            ['-', '_'], 
            ['+', '/'], 
            $text
            )
        );
    }

}

