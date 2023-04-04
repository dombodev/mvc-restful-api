<?php
namespace Classes;

class Environment
{
    private $envData;

    public function __construct()
    {
        $this->envData = $this->loadEnv();
    }

    private function loadEnv()
    {
        $envFile = dirname(__FILE__, 2) . '/.env';
        if (!file_exists($envFile)) {
            throw new \Exception('.env file not found');
        }
        $envData = array();
        $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            if (strpos(trim($line), '#') === 0) {
                continue;
            }
            list($name, $value) = explode('=', $line, 2);
            $envData[$name] = $value;
        }
        return $envData;
    }

    public function get($key)
    {
        if (!isset($this->envData[$key])) {
            throw new \Exception("{$key} not found in .env file");
        }
        return $this->envData[$key];
    }

    public function getEnvAsArray()
    {
        return $this->envData;
    }
}
