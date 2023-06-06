<?php
namespace Classes;

use Classes\Traits\SessionHandlerTrait;
use Classes\Environment;
use ApiSimulatedURI\Classes\JWTCodec;

session_start();

class RefreshToken
{
    use SessionHandlerTrait;

    private JWTCodec $jwtCodec;
    private Environment $environment;

    public function __construct()
    {
        $environment = new Environment();
        $env = $environment->getEnvAsArray();

        $this->jwtCodec = new JWTCodec($env['SECRET_KEY']);
    }
    
    /**
     * Get the JWTCodec instance
     * @return JWTCodec instance
     */
    public function getJWTCodec(): JWTCodec
    {
        return $this->jwtCodec;
    }

    public function getUserSession($id)
    {
        return $this->checkUserSession($id);
    }
    
}
