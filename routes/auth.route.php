<?php
require_once __DIR__ . '/../controller/authController.php';
require_once __DIR__ . '/../config/database.php'; // MongoDB connection

$auth = new authController($db);

// Get request data (JSON from Postman)
$input = json_decode(file_get_contents("php://input"), true);

// Map routes
if ($route === 'auth/register' && $method === 'POST') {
    echo json_encode(
        $auth->register(
            $input['fullname'] ?? null,
            $input['email'] ?? null,
            $input['password'] ?? null
        )
    );
} elseif ($route === 'auth/verify-otp' && $method === 'POST') {
    echo json_encode(
        $auth->verifyOtp(
            $input['email'] ?? null,
            $input['otp_code'] ?? null
        )
    );
} elseif ($route === 'auth/login' && $method === 'POST') {
    echo json_encode(
        $auth->login(
            $input['email'] ?? null,
            $input['password'] ?? null
        )
    );
} elseif ($route === 'auth/logout' && $method === 'POST') {
    echo json_encode($auth->logout());
}
