<?php

session_start([
    'cookie_httponly' => true, // scripts can't read it
    'cookie_samesite' => 'Lax', // other sites can't post with it
    'cookie_secure' => ($_SERVER['HTTPS'] ?? 'off') !== 'off',
    'use_strict_mode' => true, // an ID the server didn't create is replaced
]);

require __DIR__ . '/../vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->safeLoad(); // under Docker the values already come from Compose

// Report everything, but show it in the browser only in development
$isDevelopment = ($_ENV['APP_ENV'] ?? 'production') === 'development';
error_reporting(E_ALL);
ini_set('display_errors', $isDevelopment ? '1' : '0');
ini_set('display_startup_errors', $isDevelopment ? '1' : '0');
