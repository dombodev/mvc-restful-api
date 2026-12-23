<?php

require(__DIR__ . '/../config/bootstrap.php');

use Classes\Login;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(401);
    header('Location: index.php?not_allowed');
    exit();
}

// New Login instance
$login = new Login();

// Normalize the post params
list(
    'jwt_token_refresh' => $JWTRefreshToken,
    'id' => $id,
    'email' => $email
) = $_POST['userSession'];

$JWTRefreshTokenStatus = $login->getJWC()->decode($JWTRefreshToken);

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
// Posted values are strings; the ID stays a number in the token
$JWToken = $login->generateUserJWT(['id' => (int) $id, 'email' => $email]);

// Update the session
if ($id == $_SESSION['user']['id']) {
    $_SESSION['user']['jwt_token'] = $JWToken['jwt_token'];
    $_SESSION['user']['jwt_token_expire'] =  $JWToken['jwt_token_expire'];
}

echo json_encode(['result' => $JWToken['jwt_token'], 'exp' => $JWToken['jwt_token_expire']]);
