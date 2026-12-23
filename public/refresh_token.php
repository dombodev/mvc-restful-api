<?php

require(__DIR__ . '/../config/bootstrap.php');

use Classes\Login;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(401);
    header('Location: index.php?not_allowed');
    exit();
}

if (!isset($_SESSION['user'])) {
    http_response_code(401);
    echo json_encode(['result' => 'No session']);
    exit();
}

// Who is asking comes from the session only; nothing posted is trusted
$token = (new Login())->refreshUserJWT($_SESSION['user']);

if (is_string($token)) {
    echo json_encode(['result' => $token]);
    exit();
}

$_SESSION['user']['jwt_token'] = $token['jwt_token'];
$_SESSION['user']['jwt_token_expire'] = $token['jwt_token_expire'];

echo json_encode(['result' => $token['jwt_token'], 'exp' => $token['jwt_token_expire']]);
