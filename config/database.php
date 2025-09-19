<?php
require_once __DIR__ . '/../vendor/autoload.php';

use MongoDB\Client;

$host = 'localhost';
$port = '27017';
$dbName = 'prolite_api_db';

try {
    $client = new Client("mongodb://$host:$port");
    $db = $client->$dbName;

    // ✅ Make $db available globally
    $GLOBALS['db'] = $db;

} catch (Exception $e) {
    die(json_encode([
        'success' => false,
        'message' => 'MongoDB connection failed: ' . $e->getMessage()
    ]));
}
