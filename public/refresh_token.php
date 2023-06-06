<?php
require (__DIR__.'/../config/autoloader.php');

// Required | Included
use Classes\Login;
// use ApiSimulatedURI\Classes\JWTCodec;
use Classes\Traits\SessionHandlerTrait;
// use Classes\RefreshToken;


session_start(); // session start

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(401);
    header('Location: index.php?not_allowed');
    exit();
}

// $JWTRefreshTokenObj = new RefreshToken();
// var_dump($refreshToken->checkUserSession($_POST['id']));
// echo json_encode(['result' => $JWTRefreshTokenObj->getUserSession($_POST['id']) ]);exit();
$login = new Login();

// var_dump(['result' => $_POST['userSession']]); exit();

// Normalize the post params
list('jwt_token_refresh' => $JWTRefreshToken,
'id' => $id,
'email' => $email
) = $_POST['userSession'];


// $user = $login->get((int) $id);
// var_dump(json_encode(['result' => $user])); exit();

// $JWTRefreshTokenStatus = $JWTRefreshTokenObj->getJWTCodec()->decode($JWTRefreshToken); // #1
// $JWTRefreshTokenStatus = $login->checkRefreshToken($_POST['userSession']); // #2 needs to change multiple Login methods 
$JWTRefreshTokenStatus = $login->getJWC()->decode($JWTRefreshToken); // #3
// var_dump(['result' => $JWTRefreshTokenStatus]); exit();


// Check refresh token validity
if ($JWTRefreshTokenStatus === 'Signature mismatch') {
    echo json_encode([
        'result' => $JWTRefreshTokenStatus
    ]);
    exit();
}

if ($JWTRefreshTokenStatus === 'Signature expired') {
    echo json_encode([
        'result' => $JWTRefreshTokenStatus,
        'id' => $id,
        'email' => $email
    ]);
    exit();
}

// Refresh token is valid & not expired => generate a new access-token
//  $JWTokenPayload = [
//     'sub' => $id,
//     'email' => $email,
//     'exp' => time() + 120
// ];

// Create new access JWT Token
// $JWToken = $JWTRefreshTokenObj->getJWTCodec()->encode($JWTokenPayload);
$JWToken = $login->generateUserJWT($_POST['userSession']);  // 2 

// Update the session
$_SESSION['user']['jwt_token'] = $JWToken['jwt_token'];
$_SESSION['user']['jwt_token_expire'] =  $JWToken['jwt_token_expire'];


echo json_encode(['result' => $JWToken['jwt_token'], 'exp' => $JWToken['jwt_token_expire']]);
