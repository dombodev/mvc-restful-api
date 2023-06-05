<?php
use Classes\Login;
use ApiSimulatedURI\Classes\JWTCodec;
// Required | Included
require (__DIR__.'/../config/autoloader.php');

/**
 * Create new class for the Refresh token functionality, so the Autoloader detects that
 * Decouple the JWT codec from the other classes
 * Implement the functionality required to check, regenarate the new access token via the refresh token and logout if the refresh token is expired
 */
$jwtCodec = new JWTCodec('c2VjcmV0X2FwcGxpY2F0aW9u');

$JWTRefreshToken = $_POST['refreshToken'];
$id = $_POST['id'];
$email = $_POST['email'];

// var_dump( json_decode($_POST['login']));
// $login = $_POST['login'];
// $login = json_decode($login, true);
// // var_dump( json_decode($login, true));
// var_dump ($JWTRefreshToken);

$result = $jwtCodec->decode($JWTRefreshToken);


//? Refresh token not ok, please logout => and generate new refresh token func()
if ($result === 'Signature mismatch') {
    echo json_encode(['result' => $result]);
    exit();
}

if ($result === 'Signature expired') {
    echo json_encode(['result' => $result, 'id' => $id, 'email' => $email]);
    exit();
}

// All good with the validity of the refresh token => generate a new access-token
 // Refresh token is valid & not expired
 $JWTokenPayload = [
    'sub' => $id,
    'email' => $email,
    'exp' => time() + 120
];

// Create new access JWT Token
$JWToken = $jwtCodec->encode($JWTokenPayload);

// Update user session with new JWT token
// $this->setUserSession('jwt_token', $JWToken);
// $this->setUserSession('jwt_token_expire', $JWTokenPayload['exp']);

// return true;

echo json_encode(['result' => $JWToken, 'exp' => $JWTokenPayload['exp']]);
// var_dump($result);