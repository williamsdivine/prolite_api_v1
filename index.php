<?php
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/config/database.php';

// Get route and method
$path = $_SERVER['PATH_INFO'] ?? '';
$route = trim($path, '/');
$method = $_SERVER['REQUEST_METHOD'];

// Include routes
require_once __DIR__ . '/routes/auth.route.php';

// Dispatch to correct controller function
switch ($route) {
    case 'auth/register':
        if ($method === 'POST') {
            $auth->register();
        }
        break;

    case 'auth/verify-otp':
        if ($method === 'POST') {
            $auth->verifyOtp();
        }
        break;

    case 'auth/login':
        if ($method === 'POST') {
            $auth->login();
        }
        break;

    case 'auth/logout':
        if ($method === 'POST') {
            $auth->logout();
        }
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Route not found']);
        break;
}
