<?php

require_once 'config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}



$origin = $_SERVER['HTTP_ORIGIN'] ?? '';

if (isTrustedOrigin($origin)) 
    {
    header('Access-Control-Allow-Origin: ' . $origin);
    header('Access-Control-Allow-Credentials: true');
}

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'not logged in']);
    exit;
}


$user = currentUser($pdo);

echo json_encode([
    'username' => $user['username'],
    'api_key' => $user['api_key'],
]);




